<?php

namespace App\Http\Controllers;

use App\Actions\BookAppointment;
use App\Actions\EstimateProject;
use App\Actions\SubmitProject;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\StoreCallbackRequest;
use App\Http\Requests\StorePreviewRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\StoreQuoteRequest;
use App\Services\DeliverSubmissionNotifications;
use App\Support\FounderPricing;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PublicRequestController extends Controller
{
    public function storeCallback(StoreCallbackRequest $request, SubmitProject $submitProject, DeliverSubmissionNotifications $notifications): RedirectResponse
    {
        $data = $request->validated();

        if ($request->isParticuliers()) {
            // Étiquette « Particuliers » : on sait d'où vient la demande, dans la fiche et dans la notification interne.
            $projectRequest = $submitProject->handle([
                'name' => trim($data['first_name']),
                'email' => null,
                'phone' => trim($data['phone']),
                'profile' => 'Particulier',
                'description' => 'Particuliers · demande de rappel (ÉMET Particuliers, appel gratuit de 15 minutes).',
                'problem' => filled($data['reason'] ?? null) ? trim($data['reason']) : 'Particuliers · aucun détail indiqué.',
                'workflow' => $this->withSourceLine(
                    'Origine : page /particuliers. Accord donné pour être rappelé(e) ; données supprimées sous 3 mois sans suite.',
                    $this->sourceSummary($request),
                    1000,
                ),
                'timing' => 'Créneau préféré : '.$data['preferred_slot'].'.',
                'preference' => 'Appel',
            ], 'callback', (string) $request->ip());
            $notifications->forProject($projectRequest);

            return redirect()->route('requests.thanks', ['type' => 'callback'])
                ->with('lead_conversion', ['type' => 'callback', 'token' => bin2hex(random_bytes(16))]);
        }

        $isDemo = $request->input('demo') === '1';
        $workflow = $this->withSourceLine(
            filled($data['note'] ?? null) ? trim($data['note']) : null,
            $this->sourceSummary($request),
            1000,
        );
        $projectRequest = $submitProject->handle([
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'email' => null,
            'phone' => trim($data['phone']),
            'description' => $isDemo ? 'Demande de démonstration (rappel téléphonique).' : 'Demande de rappel téléphonique.',
            'problem' => trim($data['reason']),
            'workflow' => $workflow !== '' ? mb_substr($workflow, 0, 1000) : null,
            'timing' => 'Rappel le jour ouvré même pendant les horaires d’appel ; au prochain jour ouvré si la demande arrive hors horaires.',
            'preference' => 'Appel',
        ], 'callback', (string) $request->ip());
        $notifications->forProject($projectRequest);

        return redirect()->route('requests.thanks', ['type' => 'callback'])
            ->with('lead_conversion', ['type' => 'callback', 'token' => bin2hex(random_bytes(16))]);
    }

    /** « La recevoir à vos couleurs » : une demande d'aperçu, traitée à la main, sans relance. */
    public function storePreview(StorePreviewRequest $request, SubmitProject $submitProject, DeliverSubmissionNotifications $notifications): RedirectResponse
    {
        $data = $request->validated();
        $demoTitles = ['demande-avec-prix' => 'Demande avec prix', 'devis' => 'Devis', 'planning' => 'Planning'];
        $brandName = filled($data['brand_name'] ?? null) ? trim($data['brand_name']) : null;
        $details = $this->withSourceLine(implode("\n", array_filter([
            filled($data['site_url'] ?? null) ? 'Votre site : '.trim($data['site_url']) : 'Votre site : non indiqué',
            $brandName ? 'Nom de l’entreprise : '.$brandName : null,
            filled($data['brand_color'] ?? null) ? 'Couleur souhaitée : '.mb_strtolower($data['brand_color']) : null,
            'Le logo essayé dans la démonstration n’a pas été transmis : il est resté dans votre navigateur.',
        ])), $this->sourceSummary($request), 1000);

        $projectRequest = $submitProject->handle([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'activity' => trim($data['activity']),
            'profile' => $brandName ? 'Entreprise' : null,
            'company_name' => $brandName,
            'description' => 'Aperçu à vos couleurs demandé depuis la démonstration « '.$demoTitles[$data['demo']].' » du Lab.',
            'workflow' => $details,
            'timing' => 'Aperçu préparé et vérifié par notre équipe, envoyé par e-mail sous un jour ouvré.',
            'preference' => 'E-mail',
            'consent_preview' => true,
        ], 'apercu', (string) $request->ip());
        $notifications->forProject($projectRequest);

        return redirect()->route('requests.thanks', ['type' => 'apercu'])
            ->with('lead_conversion', ['type' => 'apercu', 'token' => bin2hex(random_bytes(16))]);
    }

    public function storeProject(StoreProjectRequest $request, string $type, SubmitProject $submitProject, EstimateProject $estimateProject, DeliverSubmissionNotifications $notifications): RedirectResponse
    {
        abort_unless(in_array($type, ['project', 'idea', 'estimate', 'founder', 'custom', 'environment', 'other'], true), 404);

        $validated = $request->validated();

        if (in_array($type, ['project', 'idea', 'custom', 'environment', 'other'], true)
            && blank($validated['description'] ?? null)) {
            $validated['description'] = $validated['problem'];
        }

        if ($type === 'founder') {
            $founderPricing = FounderPricing::data();
            $priceStatus = $founderPricing['is_prelaunch']
                ? 'tarif d’ouverture proposé dès maintenant ; ouverture officielle le '.$founderPricing['launch_label']
                : 'palier en vigueur du '.$founderPricing['current']['period_label'];
            $validated['solution_type'] = 'Application ÉMET — Édition Fondateur';
            $validated['budget'] = $founderPricing['current']['price_label'].' € — '.$priceStatus.' ; périmètre et éventuels éléments hors cadre confirmés par proposition écrite. TVA non applicable, art. 293 B du CGI (franchise en base). Demande non ferme.';
            $validated['workflow'] = mb_substr(implode("\n", array_filter([
                $validated['workflow'] ?? null,
                filled($validated['application_name'] ?? null) ? 'Nom envisagé : '.$validated['application_name'] : null,
                filled($validated['brand_colors'] ?? null) ? 'Identité souhaitée : '.$validated['brand_colors'] : null,
                filled($validated['routine_description'] ?? null) ? 'Routines envisagées : '.$validated['routine_description'] : null,
                filled($validated['import_description'] ?? null) ? 'Données à reprendre : '.$validated['import_description'] : null,
                filled($validated['hosting_mode'] ?? null) ? 'Mode d’hébergement à étudier : '.$validated['hosting_mode'] : null,
            ])), 0, 2000);
            $validated['tools'] = mb_substr(implode("\n", array_filter([
                $validated['tools'] ?? null,
                filled($validated['integration'] ?? null) ? 'Intégration souhaitée : '.$validated['integration'] : null,
            ])), 0, 1000);
        } elseif ($type === 'custom') {
            $validated['solution_type'] = 'Application métier sur mesure';
        } elseif ($type === 'environment') {
            $validated['solution_type'] = 'Environnement IA professionnel';
        } elseif ($type === 'other') {
            $validated['solution_type'] = 'Autre projet numérique';
        }

        $sourceSummary = $this->sourceSummary($request);
        if ($sourceSummary !== null) {
            $validated['workflow'] = $this->withSourceLine($validated['workflow'] ?? null, $sourceSummary, 2000);
        }

        $projectRequest = $submitProject->handle($validated, $type, (string) $request->ip());
        $notifications->forProject($projectRequest);

        $redirect = redirect()->route('requests.thanks', ['type' => $type]);

        if ($type !== 'estimate') {
            $redirect->with('lead_conversion', ['type' => $type, 'token' => bin2hex(random_bytes(16))]);
        }

        if ($type === 'estimate') {
            $redirect->with('estimate_result', $estimateProject->evaluate($validated['estimate_answers'] ?? []));
        }

        return $redirect;
    }

    /**
     * A5 : source déclarée par le visiteur et paramètres UTM de la page du formulaire.
     * Ajoutée en texte à la demande (aucune nouvelle colonne), jamais envoyée à GA4.
     */
    /**
     * Ajoute la ligne de source sans jamais la couper : seule la précision
     * saisie par le visiteur est raccourcie si la limite est atteinte.
     */
    private function withSourceLine(?string $text, ?string $sourceLine, int $limit): string
    {
        if ($sourceLine === null) {
            return mb_substr((string) $text, 0, $limit);
        }
        $room = $limit - mb_strlen($sourceLine) - 1;
        $text = filled($text) && $room > 0 ? mb_substr($text, 0, $room) : null;

        return mb_substr(implode("\n", array_filter([$text, $sourceLine])), 0, $limit);
    }

    private function sourceSummary(Request $request): ?string
    {
        $allowedSources = ['LinkedIn', 'ComeUp', 'Codeur', 'Google', 'Les Foliweb', 'Malt', 'Réseau local ou événement', 'Recommandation', 'Autre'];
        $heardFrom = $request->input('heard_from');
        $parts = [];

        if (is_string($heardFrom) && in_array($heardFrom, $allowedSources, true)) {
            $parts[] = 'Source déclarée : '.$heardFrom;
        }

        $utm = [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $key) {
            $value = $request->input($key);
            if (is_string($value) && preg_match('/^[A-Za-z0-9._-]{1,60}$/', $value)) {
                $utm[] = $key.'='.$value;
            }
        }
        if ($utm !== []) {
            $parts[] = 'UTM : '.implode(' · ', $utm);
        }

        return $parts === [] ? null : implode(' — ', $parts);
    }

    public function previewEstimate(Request $request, EstimateProject $estimateProject): JsonResponse
    {
        $data = $request->validate([
            'estimate_answers' => ['required', 'array'],
            'estimate_answers.type' => ['nullable', 'string', 'max:120'],
            'estimate_answers.activity' => ['nullable', 'string', 'max:180'],
            'estimate_answers.users' => ['nullable', 'string', 'max:120'],
            'estimate_answers.user_count' => ['nullable', 'string', 'max:120'],
            'estimate_answers.existing' => ['nullable', 'string', 'max:120'],
            'estimate_answers.tools' => ['nullable', 'string', 'max:1000'],
            'estimate_answers.unusual' => ['nullable', 'string', 'max:120'],
            'estimate_answers.preference' => ['nullable', 'string', 'in:Appel,Email,Rendez-vous dans le Var,Visioconférence,Déplacement en PACA,À discuter'],
            'estimate_answers.features' => ['nullable', 'array', 'max:12'],
            'estimate_answers.features.*' => ['string', 'max:120'],
        ]);
        $result = $estimateProject->evaluate($data['estimate_answers']);
        $result['complexity_label'] = match ($result['complexity']) {
            'étude_technique' => 'Étude technique à prévoir',
            'a_cadrer', 'à_cadrer' => 'Périmètre à cadrer',
            default => str_replace('_', ' ', ucfirst($result['complexity'])),
        };
        $result['estimate_range_available'] = $result['estimate_min'] !== null && $result['estimate_max'] !== null;

        return response()->json($result)->header('Cache-Control', 'no-store');
    }

    public function storeQuote(StoreQuoteRequest $request, SubmitProject $submitProject, DeliverSubmissionNotifications $notifications): RedirectResponse
    {
        $projectRequest = $submitProject->handle($request->validated(), 'quote', (string) $request->ip());
        $quote = $projectRequest->lead->quotes()->latest()->firstOrFail();
        $notifications->forQuote($projectRequest, $quote);

        return redirect()->route('requests.thanks', ['type' => 'quote'])
            ->with('lead_conversion', ['type' => 'quote', 'token' => bin2hex(random_bytes(16))]);
    }

    public function storeAppointment(StoreAppointmentRequest $request, BookAppointment $bookAppointment): RedirectResponse
    {
        // Prise de rendez-vous publique éteinte : aucune demande n'est enregistrée.
        abort_unless((bool) config('emet.public_booking_enabled'), 404);

        try {
            $appointment = $bookAppointment->handle($request->validated(), (string) $request->ip());
        } catch (QueryException $exception) {
            // Une écriture a échoué (par exemple la file des e-mails) : la transaction est annulée, rien n'est gardé.
            report($exception);

            throw ValidationException::withMessages([
                'desired_at' => 'Un incident technique nous a empêchés d’enregistrer votre demande. Rien n’a été enregistré : réessayez dans un instant.',
            ]);
        }

        if ($appointment === null) {
            throw ValidationException::withMessages([
                'desired_at' => 'Ce créneau entre en conflit avec une indisponibilité ou une autre demande. Choisissez un autre moment.',
            ]);
        }

        // Les e-mails ont été mis en file dans la transaction de BookAppointment, et partent après sa validation.
        return redirect()->route('requests.thanks', ['type' => 'appointment'])
            ->with('lead_conversion', ['type' => 'appointment', 'token' => bin2hex(random_bytes(16))]);
    }
}
