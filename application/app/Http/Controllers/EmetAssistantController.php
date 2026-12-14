<?php

namespace App\Http\Controllers;

use App\Actions\SubmitProject;
use App\Http\Requests\SendAssistantMessageRequest;
use App\Http\Requests\TransmitAssistantConversationRequest;
use App\Services\DeliverSubmissionNotifications;
use App\Services\EmetAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmetAssistantController extends Controller
{
    private const SESSION_KEY = 'emet_assistant_history';

    private const MAX_USER_MESSAGES = 12;

    public function historyForVisitor(Request $request): JsonResponse
    {
        if (! config('emet.assistant.enabled')) {
            return $this->error('assistant_unavailable', 'L’assistant ÉMET est momentanément indisponible.', 503);
        }

        return response()->json(['messages' => $this->history($request)])
            ->header('Cache-Control', 'private, no-store');
    }

    public function message(SendAssistantMessageRequest $request, EmetAssistant $assistant): JsonResponse
    {
        if (! config('emet.assistant.enabled')) {
            return $this->error('assistant_unavailable', 'L’assistant ÉMET est momentanément indisponible. Vous pouvez nous écrire depuis le formulaire de contact.', 503);
        }

        $history = $this->history($request);
        $message = $request->validated('message');
        $last = end($history);
        $isRetry = is_array($last) && $last['role'] === 'user' && $last['content'] === $message;
        $userMessageCount = count(array_filter($history, fn (array $item): bool => $item['role'] === 'user'));

        if ($userMessageCount >= self::MAX_USER_MESSAGES && ! $isRetry) {
            return $this->error('conversation_limit', 'Cet échange a atteint sa limite. Vous pouvez transmettre votre demande à l’équipe ou ouvrir le formulaire de contact.', 429);
        }

        if (! $isRetry) {
            $history[] = ['role' => 'user', 'content' => $message];
            $request->session()->put(self::SESSION_KEY, $history);
        }

        $reply = $assistant->answer($history);

        if ($reply === null) {
            return $this->error('assistant_unavailable', 'L’assistant ÉMET ne peut pas répondre pour le moment. Votre message reste dans cet échange ; vous pouvez le transmettre à l’équipe.', 503);
        }

        $history[] = ['role' => 'assistant', 'content' => $reply];
        $request->session()->put(self::SESSION_KEY, $history);

        return response()->json([
            'reply' => $reply,
            'handoff_available' => true,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function transmit(
        TransmitAssistantConversationRequest $request,
        SubmitProject $submitProject,
        DeliverSubmissionNotifications $notifications,
    ): JsonResponse {
        if (! config('emet.assistant.enabled')) {
            return $this->error('assistant_unavailable', 'La transmission depuis l’assistant est momentanément indisponible. Utilisez le formulaire de contact.', 503);
        }

        $history = $this->history($request);
        $userMessages = array_values(array_map(
            fn (array $item): string => $item['content'],
            array_filter($history, fn (array $item): bool => $item['role'] === 'user'),
        ));

        if ($userMessages === []) {
            return $this->error('conversation_empty', 'Écrivez d’abord votre question dans la conversation avant de la transmettre.', 422);
        }

        $data = $request->validated();
        $transcript = implode("\n\n", array_map(
            fn (array $item): string => ($item['role'] === 'assistant' ? 'Assistant ÉMET' : 'Visiteur')." :\n".$item['content'],
            $history,
        ));

        try {
            $projectRequest = $submitProject->handle([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'company_name' => $data['company_name'] ?? null,
                'profile' => filled($data['company_name'] ?? null) ? 'Entreprise' : null,
                'description' => mb_substr(implode("\n\n", $userMessages), 0, 4800),
                'assistant_transcript' => $transcript,
                'preference' => $data['preferred_contact'],
                'solution_type' => 'Question transmise depuis l’assistant ÉMET',
                'consent_contact' => true,
            ], 'assistant', (string) $request->ip());
        } catch (Throwable $exception) {
            Log::error('Enregistrement de la conversation EMET impossible.', ['exception' => $exception::class]);

            return $this->error('request_unavailable', 'Votre demande n’a pas pu être enregistrée. Réessayez ou utilisez le formulaire de contact.', 503);
        }

        $request->session()->forget(self::SESSION_KEY);

        $delivery = ['client' => 'failed', 'team' => 'failed'];
        $deliveryAttempted = false;

        try {
            $delivery = $notifications->forProject($projectRequest);
            $deliveryAttempted = true;
        } catch (Throwable $exception) {
            Log::error('Notification de la conversation EMET impossible.', [
                'lead_id' => $projectRequest->lead_id,
                'exception' => $exception::class,
            ]);
        }

        $message = match (true) {
            $delivery['client'] === 'accepted_by_transport' && $delivery['team'] === 'accepted_by_transport'
                => 'Votre demande est enregistrée. Le serveur mail a accepté l’accusé de réception et la notification de l’équipe ÉMET. Vérifiez aussi vos courriers indésirables.',
            $delivery['team'] === 'accepted_by_transport'
                => 'Votre demande est enregistrée et transmise à l’équipe ÉMET. L’accusé de réception n’a pas pu être remis immédiatement à votre adresse e-mail ; vérifiez-la si besoin, l’équipe peut déjà vous répondre.',
            in_array('not_configured', $delivery, true)
                => 'Votre demande est enregistrée, mais une partie de l’envoi email n’est pas configurée. L’équipe peut consulter la demande dans le dossier ÉMET.',
            $deliveryAttempted
                => 'Votre demande est bien enregistrée dans le dossier ÉMET. L’envoi des e-mails n’a pas abouti immédiatement ; il sera retenté automatiquement et l’équipe peut déjà consulter votre demande.',
            default
                => 'Votre demande est enregistrée dans le dossier ÉMET, mais son email de confirmation n’a pas pu être vérifié. L’équipe pourra consulter et reprendre votre demande.',
        };

        return response()->json([
            'status' => 'received',
            'email_status' => $delivery,
            'message' => $message,
        ])->header('Cache-Control', 'private, no-store');
    }

    /** @return array<int, array{role: 'user'|'assistant', content: string}> */
    private function history(Request $request): array
    {
        $stored = $request->session()->get(self::SESSION_KEY, []);

        if (! is_array($stored)) {
            return [];
        }

        return array_values(array_filter(array_slice($stored, -24), fn (mixed $item): bool => is_array($item)
            && in_array($item['role'] ?? null, ['user', 'assistant'], true)
            && is_string($item['content'] ?? null)
            && trim($item['content']) !== ''
            && mb_strlen($item['content']) <= 2400));
    }

    private function error(string $code, string $message, int $status): JsonResponse
    {
        return response()->json(['error' => ['code' => $code, 'message' => $message]], $status)
            ->header('Cache-Control', 'private, no-store');
    }
}
