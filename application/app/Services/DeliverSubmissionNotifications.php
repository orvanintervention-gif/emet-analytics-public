<?php

namespace App\Services;

use App\Support\ParisTime;
use App\Mail\SubmissionReceived;
use App\Models\Appointment;
use App\Models\Lead;
use App\Models\ProjectRequest;
use App\Models\QuoteSubmission;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class DeliverSubmissionNotifications
{
    private const MAX_ATTEMPTS = 5;

    private const STALE_PROCESSING_MINUTES = 15;

    /** @var list<int>|null Identifiants mis en file pendant queueOnly(), livrés ensuite par deliverQueued(). */
    private ?array $deferred = null;

    /**
     * Exécute $work en mettant les e-mails en file SANS les envoyer, et renvoie [résultat de $work, identifiants].
     *
     * L'appelant fait sa transaction (et tient son verrou) dans $work, puis, une fois le verrou libéré, appelle
     * deliverQueued() : l'envoi SMTP, parfois lent, ne bloque jamais les autres demandes du même jour.
     * Si $work échoue, la transaction est annulée, les lignes disparaissent et rien n'est envoyé.
     *
     * @template T
     * @param  callable(): T  $work
     * @return array{0: T, 1: list<int>}
     */
    public function queueOnly(callable $work): array
    {
        $previous = $this->deferred;
        $this->deferred = [];

        try {
            $result = $work();
            $queued = $this->deferred;
        } finally {
            $this->deferred = $previous;
        }

        return [$result, $queued];
    }

    /**
     * Tente l'envoi des e-mails mis en file par queueOnly(). Une erreur n'annule rien : la ligne reste en file
     * et la reprise automatique (app:retry-outbound-notifications) la renverra.
     *
     * @param  list<int>  $notificationIds
     */
    public function deliverQueued(array $notificationIds): void
    {
        foreach ($notificationIds as $notificationId) {
            try {
                $this->attempt((int) $notificationId);
            } catch (Throwable $exception) {
                Log::warning('Envoi différé d’une notification ÉMET impossible ; la reprise automatique s’en chargera.', ['notification_id' => $notificationId, 'exception' => $exception::class]);
            }
        }
    }

    /** @return array{client: string, team: string} */
    public function forProject(ProjectRequest $projectRequest): array
    {
        $features = $projectRequest->requested_features ?? [];
        $summary = implode("\n", array_filter([
            $projectRequest->request_type === 'callback' ? 'Nom : '.$projectRequest->lead->name : null,
            $projectRequest->request_type === 'callback' && filled($projectRequest->lead->phone) ? 'Téléphone à rappeler : '.$projectRequest->lead->phone : null,
            'Type de demande : '.($projectRequest->request_type === 'apercu' ? 'aperçu à vos couleurs' : str_replace('_', ' ', $projectRequest->request_type)),
            $projectRequest->solution_type ? 'Solution : '.$projectRequest->solution_type : null,
            $projectRequest->description,
            $projectRequest->problem ? ($projectRequest->request_type === 'callback' ? 'Motif de l’appel : ' : 'Problème : ').$projectRequest->problem : null,
            $projectRequest->request_type === 'callback' ? 'Rappel demandé le jour ouvré même pendant les horaires d’appel ; au prochain jour ouvré si reçu hors horaires.' : null,
            $projectRequest->users_context ? 'Utilisateurs : '.$projectRequest->users_context : null,
            $projectRequest->workflow ? match ($projectRequest->request_type) { 'callback' => 'Note laissée : ', 'apercu' => 'Vos indications : ', default => 'Processus et précisions : ' }.$projectRequest->workflow : null,
            $projectRequest->tools ? 'Outils : '.implode(', ', $projectRequest->tools) : null,
            $features !== [] ? 'Fonctions : '.implode(', ', $features) : null,
            $projectRequest->complexity ? 'Complexité indicative : '.str_replace('_', ' ', $projectRequest->complexity) : null,
            $projectRequest->estimate_min !== null && $projectRequest->estimate_max !== null
                ? 'Fourchette indicative : '.number_format((float) $projectRequest->estimate_min, 0, ',', ' ').' € à '.number_format((float) $projectRequest->estimate_max, 0, ',', ' ').' €, à valider ; TVA non applicable, art. 293 B du CGI.'
                : null,
            $projectRequest->request_type === 'founder' ? 'Demande préparatoire Édition Fondateur : aucune commande ferme ni paiement. Le périmètre et les conditions restent à confirmer.' : null,
            $projectRequest->request_type === 'custom' ? 'Demande d’étude et de chiffrage : aucun périmètre ni tarif définitif n’est accepté à ce stade.' : null,
            $projectRequest->preference ? 'Préférence de contact : '.$projectRequest->preference : null,
            $projectRequest->timing ? 'Moment souhaité : '.$projectRequest->timing : null,
            $projectRequest->request_type === 'estimate' ? 'Une personne validera le périmètre avant toute proposition définitive.' : null,
            $projectRequest->request_type === 'apercu' ? 'Aucun paiement n’est demandé et aucune relance ne suivra : nous vous écrivons une seule fois, avec l’aperçu.' : null,
        ]));
        $template = $projectRequest->request_type === 'callback' ? 'rappel_recu' : 'demande_recue';
        $clientStatus = filled($projectRequest->lead->email)
            ? $this->deliver($projectRequest->lead->email, $template, $projectRequest->lead_id, $projectRequest->id, 'client', $summary)
            : 'not_requested';
        $teamSummary = $projectRequest->request_type === 'assistant'
            ? $summary."\n\nConversation complète transmise avec accord du visiteur : elle est dans la fiche du prospect (lien ci-dessous)."
            : $summary;
        $teamStatus = $this->notifyEmet($projectRequest->lead_id, $projectRequest->id, $teamSummary);

        return ['client' => $clientStatus, 'team' => $teamStatus];
    }

    public function forQuote(ProjectRequest $projectRequest, QuoteSubmission $quote): void
    {
        $summary = implode("\n", array_filter([
            'Type de demande : comparaison de devis',
            $quote->provider ? 'Prestataire : '.$quote->provider : null,
            $quote->quote_date ? 'Date du devis : '.$quote->quote_date->format('d/m/Y') : null,
            $quote->quoted_amount !== null ? 'Montant : '.number_format((float) $quote->quoted_amount, 2, ',', ' ').' '.$quote->currency : null,
            'Objectif : '.str_replace('_', ' ', (string) $quote->objective),
            'Date d’autorisation d’examen : '.$quote->transmission_authorized_at?->format('d/m/Y H:i'),
            $projectRequest->description,
        ]));
        $this->deliver($projectRequest->lead->email, 'devis_recu', $projectRequest->lead_id, $quote->id, 'client', $summary);
        $this->notifyEmet($projectRequest->lead_id, $quote->id, $summary);
    }

    public function forAppointment(Appointment $appointment): void
    {
        $this->deliver($appointment->lead->email, 'rendez_vous_recu', $appointment->lead_id, $appointment->id, 'client', $this->appointmentSummary($appointment, withInstruction: true, beforeConfirmation: true));

        // Pour ÉMET : qui demande, et ce qu'il reste à faire dans la gestion.
        $team = implode("\n", array_filter([
            'Nouvelle demande de rendez-vous à confirmer dans la gestion.',
            'Prospect : '.$appointment->lead->name.($appointment->lead->email ? ' · '.$appointment->lead->email : ''),
            filled($appointment->lead->phone) ? 'Téléphone : '.$appointment->lead->phone : null,
            $this->appointmentSummary($appointment, withInstruction: false),
        ]));
        $this->notifyEmet($appointment->lead_id, $appointment->id, $team);
    }

    public function appointmentStatusChanged(Appointment $appointment, string $status): void
    {
        $appointment->loadMissing('lead');
        $template = match ($status) {
            'confirmed' => 'rendez_vous_confirme',
            'declined' => 'rendez_vous_refuse',
            'cancelled' => 'rendez_vous_annule',
            default => null,
        };

        if ($template === null) {
            return;
        }

        // Le rappel de ce qu'il faut prévoir n'a de sens que pour un rendez-vous qui a lieu.
        $summary = $this->appointmentSummary($appointment, withInstruction: $template === 'rendez_vous_confirme');
        $this->deliver($appointment->lead->email, $template, $appointment->lead_id, $appointment->id, 'client', $summary);
    }

    public function forAppointmentReminder(Appointment $appointment): bool
    {
        $appointment->loadMissing('lead');

        return $this->deliver($appointment->lead->email, 'rendez_vous_rappel', $appointment->lead_id, $appointment->id, 'client', $this->appointmentSummary($appointment, withInstruction: true)) === 'accepted_by_transport';
    }

    /**
     * Le détail d'un rendez-vous, commun aux 5 e-mails : la date et l'heure de Paris en toutes lettres (avec
     * l'occurrence si l'heure est répétée), le mode en français, la durée et, si demandé, ce qu'il faut prévoir.
     */
    private function appointmentSummary(Appointment $appointment, bool $withInstruction, bool $beforeConfirmation = false): string
    {
        $instruction = $appointment->modeInstruction();

        // Dans l'accusé de réception, le rendez-vous n'est pas encore confirmé : la consigne le dit.
        if ($instruction !== null && $beforeConfirmation) {
            $instruction = 'Après confirmation, '.mb_strtolower(mb_substr($instruction, 0, 1)).mb_substr($instruction, 1);
        }

        return implode("\n", array_filter([
            'Date : '.ParisTime::longFormat($appointment->starts_at).', heure de Paris',
            'Mode : '.$appointment->modeLabel(),
            'Durée : '.$appointment->duration_minutes.' minutes',
            $withInstruction && $instruction ? 'À prévoir : '.$instruction : null,
        ]));
    }

    public function sendLeadLifecycleMessage(Lead $lead, string $template, string $summary): string
    {
        if (! filled($lead->email)) {
            return 'missing_recipient';
        }

        return $this->deliver(
            $lead->email,
            $template,
            $lead->id,
            $lead->id,
            'client',
            $summary,
        );
    }

    private function notifyEmet(int $leadId, int $referenceId, string $summary): string
    {
        $notificationEmail = config('emet.notification_email');

        if (! is_string($notificationEmail) || $notificationEmail === '') {
            $storedEmail = DB::table('settings')->where('key', 'notification_email')->value('value');
            $notificationEmail = is_string($storedEmail) ? json_decode($storedEmail, true) : null;
        }

        if (is_string($notificationEmail) && $notificationEmail !== '') {
            // Le lien vers la fiche est produit ICI, par le serveur, et voyage à part du texte libre : seul lui est cliquable.
            return $this->deliver($notificationEmail, 'nouvelle_demande', $leadId, $referenceId, 'emet', $summary, route('admin.leads.show', ['lead' => $leadId]));
        }

        return 'not_configured';
    }

    /**
     * @return array{accepted_by_transport: int, failed: int, needs_review: int, skipped: int, recovered: int}
     */
    public function retryDue(int $limit = 100): array
    {
        $recovered = DB::table('outbound_notifications')
            ->where('status', 'processing')
            ->whereNotNull('processing_started_at')
            ->where('processing_started_at', '<=', now()->subMinutes(self::STALE_PROCESSING_MINUTES))
            ->update([
                'status' => 'failed',
                'failure_reason' => 'La tentative d’envoi a été interrompue sans confirmation du serveur mail ; une nouvelle tentative est planifiée.',
                'next_attempt_at' => now(),
                'processing_started_at' => null,
                'updated_at' => now(),
            ]);

        $results = ['accepted_by_transport' => 0, 'failed' => 0, 'needs_review' => 0, 'skipped' => 0, 'recovered' => $recovered];

        if (! $this->transportConfigured()) {
            return $results;
        }

        $notifications = DB::table('outbound_notifications')
            ->whereIn('status', ['pending', 'failed', 'not_configured'])
            ->whereNotNull('next_attempt_at')
            ->where('next_attempt_at', '<=', now())
            ->orderBy('next_attempt_at')
            ->orderBy('id')
            ->limit(max(1, min($limit, 500)))
            ->get();

        foreach ($notifications as $notification) {
            $result = $this->attempt((int) $notification->id);
            $results[$result] = ($results[$result] ?? 0) + 1;
        }

        return $results;
    }

    private function deliver(string $recipient, string $template, int $leadId, int $referenceId, string $audience, string $summary, ?string $adminUrl = null): string
    {
        $notificationId = DB::table('outbound_notifications')->insertGetId([
            'lead_id' => $leadId,
            'recipient' => $recipient,
            'template' => $template,
            'status' => 'pending',
            'payload' => json_encode(['reference_id' => $referenceId, 'audience' => $audience, 'summary' => $summary] + ($adminUrl !== null ? ['admin_url' => $adminUrl] : []), JSON_THROW_ON_ERROR),
            'attempt_count' => 0,
            'next_attempt_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Pendant queueOnly() : mise en file seulement, l'appelant livre après avoir libéré son verrou.
        if ($this->deferred !== null) {
            $this->deferred[] = $notificationId;

            return 'pending';
        }

        // Ailleurs (devis, demandes, assistant, gestion des prospects) : envoi tout de suite, comme avant.
        return $this->attempt($notificationId);
    }

    private function attempt(int $notificationId): string
    {
        $notification = DB::table('outbound_notifications')->where('id', $notificationId)->first();

        if ($notification === null || ! in_array($notification->status, ['pending', 'failed', 'not_configured'], true)) {
            return 'skipped';
        }

        $payload = json_decode((string) $notification->payload, true);

        if (! is_array($payload) || ! isset($payload['reference_id'], $payload['audience'], $payload['summary'])
            || ! is_int($payload['reference_id']) || ! is_string($payload['audience']) || ! is_string($payload['summary'])) {
            return $this->needsReview($notificationId, $notification->status, 'Le contenu de cet ancien email ne peut pas être repris automatiquement.');
        }

        if ((int) $notification->attempt_count >= self::MAX_ATTEMPTS || CarbonImmutable::parse($notification->created_at)->lt(now()->subDay())) {
            return $this->needsReview($notificationId, $notification->status, 'Reprise automatique arrêtée : nombre de tentatives ou délai de 24 heures dépassé.');
        }

        if (! $this->transportConfigured()) {
            DB::table('outbound_notifications')->where('id', $notificationId)->where('status', $notification->status)->update([
                'status' => 'not_configured',
                'failure_reason' => 'Un transport e-mail de production doit être configuré.',
                'updated_at' => now(),
            ]);

            return 'not_configured';
        }

        $claimed = DB::table('outbound_notifications')->where('id', $notificationId)
            ->where('status', $notification->status)
            ->where('attempt_count', $notification->attempt_count)
            ->where('next_attempt_at', '<=', now())
            ->update([
                'status' => 'processing',
                'attempt_count' => (int) $notification->attempt_count + 1,
                'next_attempt_at' => null,
                'processing_started_at' => now(),
                'failure_reason' => null,
                'updated_at' => now(),
            ]);

        if ($claimed !== 1) {
            return 'skipped';
        }

        // Revérifié juste avant chaque tentative, y compris pendant la reprise : statut attendu, et rendez-vous à venir
        // pour les e-mails qui l'annoncent (accusé de réception, confirmation, rappel).
        $blocked = $this->appointmentNotificationBlockReason((string) $notification->template, (int) $payload['reference_id']);

        if ($blocked !== null) {
            return $this->needsReview($notificationId, 'processing', $blocked);
        }

        try {
            $replyTo = $payload['audience'] === 'emet'
                ? Lead::query()->find($notification->lead_id)?->email
                : config('emet.contact_email');

            $sent = Mail::to($notification->recipient)->send(new SubmissionReceived(
                $notification->template,
                $payload['reference_id'],
                $payload['summary'],
                $payload['audience'],
                $replyTo,
                $payload['audience'] === 'emet' && is_string($payload['admin_url'] ?? null) ? $payload['admin_url'] : null,
            ));

            if ($sent === null) {
                throw new RuntimeException('The mail transport returned no sent message.');
            }
        } catch (Throwable $exception) {
            $attemptCount = (int) $notification->attempt_count + 1;
            $retryDelay = match ($attemptCount) {
                1 => 5,
                2 => 15,
                3 => 60,
                default => 180,
            };

            DB::table('outbound_notifications')->where('id', $notificationId)->where('status', 'processing')->update([
                'status' => 'failed',
                'failure_reason' => 'Le transport e-mail a refusé la demande.',
                'next_attempt_at' => $attemptCount < self::MAX_ATTEMPTS ? now()->addMinutes($retryDelay) : null,
                'processing_started_at' => null,
                'updated_at' => now(),
            ]);
            Log::warning('Échec de livraison d’une notification EMET.', ['notification_id' => $notificationId, 'exception' => $exception::class]);

            return 'failed';
        }

        DB::table('outbound_notifications')->where('id', $notificationId)->where('status', 'processing')->update([
            'status' => 'accepted_by_transport',
            'sent_at' => now(),
            'processing_started_at' => null,
            'updated_at' => now(),
        ]);

        if ($notification->template === 'rendez_vous_rappel') {
            Appointment::query()->whereKey((int) $payload['reference_id'])->update(['reminder_sent_at' => now('UTC')]);
        }

        return 'accepted_by_transport';
    }

    /** Null si l'e-mail de rendez-vous peut partir ; sinon la raison, écrite dans la ligne mise de côté. */
    private function appointmentNotificationBlockReason(string $template, int $referenceId): ?string
    {
        $requiredStatus = match ($template) {
            'rendez_vous_recu' => 'pending',
            'rendez_vous_confirme', 'rendez_vous_rappel' => 'confirmed',
            'rendez_vous_refuse' => 'declined',
            'rendez_vous_annule' => 'cancelled',
            default => null,
        };

        if ($requiredStatus === null) {
            return null;
        }

        $appointment = Appointment::query()->find($referenceId);

        // Un refus ou une annulation reste utile au client même tard ; un e-mail qui annonce le rendez-vous, non.
        $announcesTheAppointment = in_array($template, ['rendez_vous_recu', 'rendez_vous_confirme', 'rendez_vous_rappel'], true);

        if ($appointment === null || $appointment->status !== $requiredStatus
            || ($announcesTheAppointment && $appointment->starts_at->lte(CarbonImmutable::now('UTC')))) {
            return 'Le rendez-vous a changé ou a déjà commencé : cet email ne doit plus être envoyé automatiquement.';
        }

        // Fermeture du vendredi 14 h au samedi soir : aucun e-mail n'annonce un rendez-vous pendant ce temps (accusé,
        // confirmation, rappel), même déjà en file. Le refus et l'annulation partent, eux.
        if ($announcesTheAppointment && $appointment->isDuringWeeklyClosure()) {
            return 'Ce rendez-vous tombe pendant la fermeture du vendredi 14 h au samedi soir : cet email n’est pas envoyé. Refusez ou annulez le rendez-vous dans la gestion.';
        }

        return null;
    }

    private function needsReview(int $notificationId, string $status, string $reason): string
    {
        $updated = DB::table('outbound_notifications')->where('id', $notificationId)->where('status', $status)->update([
            'status' => 'failed',
            'next_attempt_at' => null,
            'processing_started_at' => null,
            'failure_reason' => $reason,
            'updated_at' => now(),
        ]);

        return $updated === 1 ? 'needs_review' : 'skipped';
    }

    private function transportConfigured(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array', 'null', null, ''], true);
    }
}
