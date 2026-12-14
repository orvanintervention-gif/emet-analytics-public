<?php

namespace App\Http\Controllers;

use App\Actions\AppointmentConflicts;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\AvailabilityBlock;
use App\Models\AvailabilityRule;
use App\Models\Company;
use App\Models\Document;
use App\Models\EstimatorRule;
use App\Models\EstimatorSubmission;
use App\Models\Lead;
use App\Models\Offer;
use App\Models\Project;
use App\Models\ProjectRequest;
use App\Models\QuoteSubmission;
use App\Models\ServiceZone;
use App\Models\Solution;
use App\Models\SolutionOption;
use App\Models\Task;
use App\Models\TravelRule;
use App\Services\DeliverSubmissionNotifications;
use App\Support\ParisTime;
use App\Support\PublicSettings;
use App\Support\WeeklyClosure;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    /** @var array<string, string> */
    private const SECTIONS = [
        'tableau-de-bord' => 'Tableau de bord', 'prospects' => 'Prospects', 'entreprises' => 'Entreprises', 'demandes' => 'Demandes de projet',
        'projets' => 'Projets', 'estimations' => 'Estimations', 'devis' => 'Devis à analyser',
        'rendez-vous' => 'Rendez-vous', 'calendrier' => 'Calendrier', 'disponibilites' => 'Disponibilités',
        'zones' => 'Zones de déplacement', 'solutions' => 'Solutions et options', 'tarifs' => 'Tarifs et règles',
        'notifications' => 'Emails et notifications', 'documents' => 'Documents', 'parametres' => 'Paramètres commerciaux',
        'activites' => 'Journal d’activité',
    ];

    private const LEAD_STATUS_LABELS = [
        'nouveau' => 'Nouveau',
        'a_qualifier' => 'À qualifier',
        'demande_recue' => 'Demande reçue',
        'appel_a_effectuer' => 'Appel à effectuer',
        'rendez_vous_reserve' => 'Contact par rendez-vous',
        'devis_a_analyser' => 'Devis à analyser',
        'proposition_envoyee' => 'Proposition envoyée',
        'accepte' => 'Accepté',
        'en_production' => 'En production',
        'livre' => 'Livré',
        'garantie' => 'Garantie',
        'perdu' => 'Perdu',
        'refuse' => 'Refusé',
    ];

    private const NEW_REQUEST_STATUSES = ['nouveau', 'devis_a_analyser', 'appel_a_effectuer'];

    private const LEADS_WITH_NEW_REQUESTS = ['nouveau', 'demande_recue', 'appel_a_effectuer', 'devis_a_analyser'];

    public function index(Request $request, string $section = 'tableau-de-bord'): View
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        if ($section === 'tableau-de-bord') {
            return $this->dashboard($request);
        }

        if ($section === 'rendez-vous') {
            return $this->appointmentList($request);
        }

        $items = match ($section) {
            'prospects' => Lead::query()->latest()->paginate(15),
            'entreprises' => Company::query()->withCount('leads')->orderBy('name')->paginate(30),
            'demandes' => ProjectRequest::query()->with(['lead', 'documents'])->latest()->paginate(15),
            'projets' => Project::query()->orderBy('sort_order')->orderBy('name')->paginate(15),
            'estimations' => EstimatorSubmission::query()->with('lead')->latest()->paginate(15),
            'devis' => QuoteSubmission::query()->with(['lead.documents', 'lead.projectRequests'])->latest()->paginate(15),
            // D'abord les rendez-vous à venir (du plus proche au plus lointain), puis les passés (du plus récent au plus ancien).
            'calendrier' => Appointment::query()->with(['lead.company', 'serviceZone'])
                ->orderByRaw('CASE WHEN starts_at > ? THEN 0 ELSE 1 END', [$nowUtc = CarbonImmutable::now('UTC')->format('Y-m-d H:i:s')])
                ->orderByRaw('CASE WHEN starts_at > ? THEN starts_at END ASC', [$nowUtc])
                ->orderByDesc('starts_at')
                ->paginate(15),
            'disponibilites' => AvailabilityRule::query()->orderBy('weekday')->orderBy('starts_at')->paginate(20),
            'zones' => ServiceZone::query()->orderBy('sort_order')->orderBy('name')->paginate(30),
            'solutions' => Solution::query()->withCount('options')->orderBy('sort_order')->paginate(30),
            'tarifs' => Offer::query()->orderBy('name')->paginate(30),
            'notifications' => DB::table('outbound_notifications')->latest()->paginate(20),
            'documents' => Document::query()->with('lead')->latest()->paginate(20),
            'activites' => AuditLog::query()->with('user')->latest()->paginate(30),
            default => collect(),
        };

        return view('admin.section', [
            'section' => $section,
            'activeSection' => $section,
            'leadStatuses' => self::LEAD_STATUS_LABELS,
            'title' => self::SECTIONS[$section],
            'items' => $items,
            'leadLinkQuery' => [
                'depuis' => $section,
                'page' => $items instanceof LengthAwarePaginator && ! $items->onFirstPage() ? $items->currentPage() : null,
            ],
            'settings' => [...app(PublicSettings::class)->all(), 'notification_email' => json_decode((string) DB::table('settings')->where('key', 'notification_email')->value('value'), true)],
            'blocks' => in_array($section, ['calendrier', 'disponibilites'], true) ? AvailabilityBlock::query()->latest('starts_at')->limit(30)->get() : collect(),
            'estimatorRules' => $section === 'tarifs' ? EstimatorRule::query()->orderByDesc('priority')->get() : collect(),
            'editingEstimatorRule' => $section === 'tarifs' && $request->integer('edit') ? EstimatorRule::query()->find($request->integer('edit')) : null,
            'editingSolution' => $section === 'solutions' && $request->integer('edit') ? Solution::query()->with('options')->find($request->integer('edit')) : null,
            'editingZone' => $section === 'zones' && $request->integer('edit') ? ServiceZone::query()->find($request->integer('edit')) : null,
            'editingProject' => $section === 'projets' && $request->integer('edit') ? Project::query()->find($request->integer('edit')) : null,
            'editingProjectPermission' => $section === 'projets' && $request->integer('edit') ? DB::table('publication_permissions')->where('project_id', $request->integer('edit'))->first() : null,
            'editingCompany' => $section === 'entreprises' && $request->integer('edit') ? Company::query()->find($request->integer('edit')) : null,
            'travelRules' => $section === 'tarifs' ? TravelRule::query()->orderBy('name')->get() : collect(),
        ]);
    }

    private function dashboard(Request $request): View
    {
        $today = CarbonImmutable::today(ParisTime::TIMEZONE);
        $appointments = Appointment::query()->with('lead')->awaitingDecision()->orderBy('starts_at')->orderBy('id');
        $requests = ProjectRequest::query()->with('lead')->whereIn('status', self::NEW_REQUEST_STATUSES)
            ->whereHas('lead', fn (Builder $query) => $query->whereIn('status', self::LEADS_WITH_NEW_REQUESTS))
            ->latest()->orderByDesc('id');
        $tasks = Task::query()->with('lead')->whereIn('status', ['a_faire', 'en_cours'])
            ->where('due_at', '<', $today->addDay()->utc())->orderBy('due_at')->orderBy('id');

        $appointments = $this->paginateAdmin($request, $appointments, 5, 'rdv_page')->fragment('rendez-vous-a-traiter');
        $requests = $this->paginateAdmin($request, $requests, 4, 'demandes_page')->fragment('nouvelles-demandes');
        $tasks = $this->paginateAdmin($request, $tasks, 5, 'taches_page')->fragment('taches-du-jour');

        return view('admin.refonte.dashboard', [
            'title' => 'Aujourd’hui',
            'activeSection' => 'tableau-de-bord',
            'today' => $today,
            'emailAttentionCount' => DB::table('outbound_notifications')
                ->whereIn('status', ['not_configured', 'failed'])
                ->orWhere(fn ($query) => $query->whereIn('status', ['pending', 'processing'])->where('updated_at', '<', now()->subMinutes(10)))
                ->count(),
            'appointments' => $appointments,
            'requests' => $requests,
            'tasks' => $tasks,
            'leadLinkQuery' => [
                'depuis' => 'aujourdhui',
                ...array_filter([
                    'rdv_page' => $appointments->currentPage(),
                    'demandes_page' => $requests->currentPage(),
                    'taches_page' => $tasks->currentPage(),
                ], fn (int $page): bool => $page > 1),
            ],
        ]);
    }

    private function appointmentList(Request $request): View
    {
        $view = $request->query('vue') === 'historique' ? 'historique' : 'avenir';
        $now = CarbonImmutable::now('UTC');
        $activeStatuses = array_keys(Appointment::STATUS_TRANSITIONS);
        $perPage = 15;
        $upcoming = Appointment::query()->where('starts_at', '>', $now)->whereIn('status', $activeStatuses)
            ->orderBy('starts_at')->orderBy('id');
        $history = Appointment::query()->where(function (Builder $query) use ($now, $activeStatuses): void {
            $query->where('starts_at', '<=', $now)->orWhereNotIn('status', $activeStatuses);
        })->orderByDesc('starts_at')->orderByDesc('id');
        $upcomingCount = (clone $upcoming)->count();
        $historyCount = (clone $history)->count();
        $relationships = ['lead.company', 'serviceZone'];
        $query = $view === 'avenir' ? $upcoming : clone $history;
        $appointments = $this->paginateAdmin(
            $request,
            $query->with($relationships),
            $perPage,
            total: $view === 'avenir' ? $upcomingCount : $historyCount,
        );
        $remaining = $perPage - $appointments->count();
        $recentHistory = $view === 'avenir' && $appointments->onFirstPage() && $remaining > 0 && $historyCount > 0
            ? $history->with($relationships)->limit($remaining)->get()
            : collect();

        return view('admin.refonte.appointments', [
            'title' => 'Rendez-vous',
            'activeSection' => 'rendez-vous',
            'view' => $view,
            'upcomingCount' => $upcomingCount,
            'historyCount' => $historyCount,
            'appointments' => $appointments,
            'recentHistory' => $recentHistory,
            'leadLinkQuery' => [
                'depuis' => 'rendez-vous',
                'page' => $appointments->onFirstPage() ? null : $appointments->currentPage(),
                'vue' => $view === 'historique' ? 'historique' : null,
            ],
        ]);
    }

    private function paginateAdmin(Request $request, Builder $query, int $perPage, string $pageName = 'page', ?int $total = null): LengthAwarePaginator
    {
        $total ??= (clone $query)->count();
        $requestedPage = filter_var($request->query($pageName), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $lastPage = intdiv(max(0, $total - 1), $perPage) + 1;

        return $query->paginate($perPage, ['*'], $pageName, min($requestedPage, $lastPage), $total)->withQueryString();
    }

    public function lead(Request $request, Lead $lead): View
    {
        $lead->load(['company', 'projectRequests.documents', 'quotes', 'appointments.serviceZone', 'documents', 'tasks.assignee']);
        $hasAppointmentSelection = $request->query->has('rdv');

        if ($hasAppointmentSelection) {
            $id = filter_var($request->query('rdv'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $appointment = $id === false ? null : $lead->appointments->firstWhere('id', $id);
        } else {
            $upcoming = $lead->appointments->filter(fn (Appointment $appointment): bool => ! $appointment->hasStarted())
                ->sortBy('starts_at');
            $appointment = $upcoming->firstWhere('status', 'pending') ?? $upcoming->firstWhere('status', 'confirmed');
        }

        $timeline = $lead->projectRequests->concat($lead->quotes)->concat($lead->appointments)
            ->sortByDesc('created_at');

        $newRequest = in_array($lead->status, self::LEADS_WITH_NEW_REQUESTS, true)
            ? $lead->projectRequests->whereIn('status', self::NEW_REQUEST_STATUSES)->sortByDesc('created_at')->first()
            : null;

        return view('admin.lead', [
            'title' => $lead->name,
            'activeSection' => 'prospects',
            'returnSection' => $this->leadReturnSection($request),
            'hasAppointmentSelection' => $hasAppointmentSelection,
            'lead' => $lead,
            'leadStatuses' => self::LEAD_STATUS_LABELS,
            'nextAppointment' => $appointment,
            'nextCallback' => $newRequest?->request_type === 'callback' ? $newRequest : null,
            'nextRequest' => $newRequest,
            'timeline' => $timeline,
        ]);
    }

    /** @return array{string, string} */
    private function leadReturnSection(Request $request): array
    {
        $origin = $request->query('depuis');
        $pageKeys = $origin === 'aujourdhui' ? ['rdv_page', 'demandes_page', 'taches_page'] : ['page'];
        $pages = [];

        foreach ($pageKeys as $key) {
            $page = filter_var($request->query($key), FILTER_VALIDATE_INT, ['options' => ['min_range' => 2]]);

            if ($page !== false) {
                $pages[$key] = $page;
            }
        }

        if ($origin === 'aujourdhui') {
            return ['Aujourd’hui', route('admin.dashboard', $pages)];
        }

        $section = in_array($origin, ['demandes', 'rendez-vous', 'calendrier', 'prospects'], true) ? $origin : 'prospects';
        $params = ['section' => $section, ...$pages];

        if ($section === 'rendez-vous' && $request->query('vue') === 'historique') {
            $params['vue'] = 'historique';
        }

        return [$section === 'demandes' ? 'Demandes' : self::SECTIONS[$section], route('admin.section', $params)];
    }

    public function saveCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:companies,id'],
            'name' => ['required', 'string', 'max:200'],
            'registration_number' => ['nullable', 'string', 'max:80'],
            'activity' => ['nullable', 'string', 'max:180'],
            'email' => ['nullable', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'string', 'max:35'],
        ]);
        $company = isset($data['id']) ? Company::query()->findOrFail($data['id']) : new Company;
        $wasExisting = $company->exists;
        $company->fill($data)->save();
        $this->audit($request, 'company', $company->id, $wasExisting ? 'entreprise_modifiee' : 'entreprise_creee', ['name' => $company->name]);

        return to_route('admin.section', ['section' => 'entreprises'])->with('status', $wasExisting ? 'La fiche entreprise a été mise à jour.' : 'La fiche entreprise a été créée.');
    }

    public function sendLeadLifecycleEmail(Request $request, Lead $lead, DeliverSubmissionNotifications $notifications): RedirectResponse
    {
        $data = $request->validate([
            'template' => ['required', 'in:demande_informations,confirmation_commande,demande_acompte,validation_etape,livraison,debut_garantie,demande_avis,autorisation_publication'],
            'summary' => ['required', 'string', 'max:4000'],
        ]);
        $status = $notifications->sendLeadLifecycleMessage($lead, $data['template'], $data['summary']);
        $this->audit($request, 'lead', $lead->id, 'email_suivi_tente', ['template' => $data['template'], 'status' => $status]);

        return back()->with('status', match ($status) {
            'accepted_by_transport' => 'Email transmis au transport configuré.',
            'not_configured' => 'Email non envoyé : le transport SMTP doit être configuré dans l’environnement serveur.',
            'missing_recipient' => 'Aucune adresse email n’a été fournie pour ce prospect. Contactez-le par téléphone.',
            default => 'Échec du transport email. Consultez l’historique des notifications.',
        });
    }

    public function saveTravelRule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:travel_rules,id'],
            'name' => ['required', 'string', 'max:160'],
            'unit' => ['required', 'in:minute,kilometre'],
            'rate' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'free_allowance' => ['nullable', 'integer', 'min:0', 'max:5000'],
        ]);
        $rule = isset($data['id']) ? TravelRule::query()->findOrFail($data['id']) : new TravelRule;
        $wasExisting = $rule->exists;
        $rule->fill([
            'name' => $data['name'],
            'unit' => $data['unit'],
            'rate' => $data['rate'] ?? null,
            'free_allowance' => $data['free_allowance'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ])->save();
        $this->audit($request, 'travel_rule', $rule->id, $wasExisting ? 'regle_deplacement_modifiee' : 'regle_deplacement_creee', ['name' => $rule->name, 'unit' => $rule->unit, 'is_active' => $rule->is_active]);

        return to_route('admin.section', ['section' => 'tarifs'])->with('status', 'La règle de déplacement a été enregistrée. Elle ne calcule pas de frais sans méthode de trajet validée.');
    }

    public function toggleTravelRule(Request $request, TravelRule $travelRule): RedirectResponse
    {
        $travelRule->update(['is_active' => ! $travelRule->is_active]);
        $this->audit($request, 'travel_rule', $travelRule->id, 'regle_deplacement_modifiee', ['is_active' => $travelRule->is_active]);

        return back()->with('status', $travelRule->is_active ? 'La règle est active pour référence interne.' : 'La règle est inactive.');
    }

    public function updateLeadStatus(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:nouveau,a_qualifier,demande_recue,appel_a_effectuer,rendez_vous_reserve,devis_a_analyser,proposition_envoyee,accepte,en_production,livre,garantie,perdu,refuse']]);
        $previousStatus = $lead->status;
        $closedStatuses = ['perdu', 'refuse'];
        $wasClosed = in_array($previousStatus, $closedStatuses, true);
        $willBeClosed = in_array($data['status'], $closedStatuses, true);
        $lead->update([
            'status' => $data['status'],
            'closed_at' => $willBeClosed ? ($wasClosed ? $lead->closed_at : now()) : null,
        ]);
        $this->audit($request, 'lead', $lead->id, 'changement_statut', ['status' => [$previousStatus, $lead->status]]);

        return back()->with('status', 'Le statut du prospect a été mis à jour.');
    }

    public function createLeadTask(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'details' => ['nullable', 'string', 'max:2000'],
            'due_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
        ]);
        $task = $lead->tasks()->create([
            'title' => $data['title'],
            'details' => $data['details'] ?? null,
            'status' => 'a_faire',
            // Même conversion explicite que les indisponibilités : première occurrence d'une heure répétée.
            'due_at' => isset($data['due_at']) ? ParisTime::fromLocalInput($data['due_at'], 'first') : null,
            'assigned_to' => $request->user()->id,
        ]);
        $this->audit($request, 'task', $task->id, 'tache_creee', ['lead_id' => $lead->id, 'title' => $task->title]);

        return back()->with('status', 'La tâche de suivi a été ajoutée.');
    }

    public function updateTaskStatus(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:a_faire,en_cours,terminee,annulee']]);
        $previousStatus = $task->status;
        $task->update($data);
        $this->audit($request, 'task', $task->id, 'statut_tache_modifie', ['status' => [$previousStatus, $task->status]]);

        return back()->with('status', 'Le statut de la tâche a été mis à jour.');
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment, DeliverSubmissionNotifications $notifications): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:confirmed,declined,cancelled']]);
        $target = $data['status'];

        // Tous les changements passent sous le même verrou que l'enregistrement public (un verrou par jour de Paris),
        // et le statut est relu sous ce verrou : deux clics ou deux onglets ne peuvent pas agir sur un état périmé.
        $lock = Cache::lock('emet-calendar-'.$appointment->starts_at->setTimezone('Europe/Paris')->toDateString(), 15);

        if (! $lock->get()) {
            throw ValidationException::withMessages(['status' => 'Le calendrier est momentanément occupé. Réessayez.']);
        }

        $queued = [];

        try {
            [, $queued] = $notifications->queueOnly(fn () => DB::transaction(function () use ($request, $appointment, $target, $notifications): void {
                $current = Appointment::query()->whereKey($appointment->id)->lockForUpdate()->firstOrFail();
                $previous = (string) $current->status;

                if (! in_array($target, Appointment::STATUS_TRANSITIONS[$previous] ?? [], true)) {
                    throw ValidationException::withMessages(['status' => $previous === $target
                        ? 'Ce rendez-vous a déjà ce statut : rien n’a été modifié.'
                        : 'Ce changement de statut n’est pas possible pour ce rendez-vous (statut actuel : '.$previous.').']);
                }

                // Un rendez-vous dont le début est atteint ne change plus de statut : ni confirmation, ni refus, ni annulation,
                // et donc aucun e-mail envoyé après coup.
                if ($current->hasStarted()) {
                    throw ValidationException::withMessages(['status' => 'Ce rendez-vous a déjà commencé ou est passé : son statut ne peut plus changer.']);
                }

                // Fermeture du vendredi 14 h au samedi soir : un message clair, avant le calcul de conflit qui l'applique aussi.
                if ($target === 'confirmed' && WeeklyClosure::overlaps($current->starts_at, $current->ends_at)) {
                    throw ValidationException::withMessages(['status' => 'Ce rendez-vous tombe pendant la fermeture du vendredi 14 h au samedi soir : il ne peut pas être confirmé.']);
                }

                if (blank($current->lead?->email)) {
                    throw ValidationException::withMessages(['status' => $target === 'confirmed'
                        ? 'Adresse e-mail manquante : ajoutez-la avant de confirmer'
                        : 'Adresse e-mail manquante : ajoutez-la avant de modifier ce rendez-vous']);
                }

                // Même calcul de conflit que le site public (affichage et enregistrement), sans compter ce rendez-vous.
                if ($target === 'confirmed' && app(AppointmentConflicts::class)->hasConflict(
                    $current->starts_at,
                    $current->ends_at,
                    (string) $current->appointment_type,
                    ignoreAppointmentId: $current->id,
                    lockForUpdate: true,
                )) {
                    throw ValidationException::withMessages(['status' => 'Ce rendez-vous chevauche déjà une autre réservation.']);
                }

                // Statut, audit et e-mail en file : tout ou rien. Si la file des e-mails est indisponible, le statut
                // n'est pas enregistré et un nouvel essai reste possible.
                $current->update(['status' => $target]);
                $this->audit($request, 'appointment', $current->id, 'changement_statut', ['status' => [$previous, $target]]);
                $notifications->appointmentStatusChanged($current, $target);
            }));
        } catch (QueryException $exception) {
            // Une écriture a échoué (par exemple la file des e-mails) : tout est annulé, on invite à réessayer.
            report($exception);

            throw ValidationException::withMessages(['status' => 'Un incident technique a empêché l’enregistrement. Rien n’a été modifié : réessayez dans un instant.']);
        } finally {
            $lock->release();
        }

        // Le verrou du jour est libéré : l'envoi (SMTP, parfois lent) ne bloque plus les réservations du même jour.
        $notifications->deliverQueued($queued);

        return back()->with('status', 'Le rendez-vous a été mis à jour.');
    }

    public function toggleProjectPublication(Request $request, Project $project): RedirectResponse
    {
        $permissionGranted = DB::table('publication_permissions')->where('project_id', $project->id)->where('granted', true)->exists();
        abort_unless($project->publication_allowed && $permissionGranted, 403);
        $project->update(['is_published' => ! $project->is_published]);
        $this->audit($request, 'project', $project->id, 'publication_modifiee', ['is_published' => $project->is_published]);

        return back()->with('status', 'La visibilité du projet a été mise à jour.');
    }

    public function saveProject(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'difficulty' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:production,en_developpement,livre,concept,archive'],
            'features_text' => ['nullable', 'string', 'max:3000'],
            'demonstrates_text' => ['nullable', 'string', 'max:3000'],
            'publication_scope' => ['nullable', 'string', 'max:500'],
            'publication_allowed' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
        ]);
        if (($data['publication_allowed'] ?? false) && blank($data['publication_scope'] ?? null)) {
            throw ValidationException::withMessages(['publication_scope' => 'Décrivez la portée de l’autorisation de publication obtenue.']);
        }
        $project = isset($data['id']) ? Project::query()->findOrFail($data['id']) : new Project;
        $wasExisting = $project->exists;
        $publicationAllowed = (bool) ($data['publication_allowed'] ?? false);
        $project->fill([
            'name' => $data['name'],
            'slug' => $wasExisting ? $project->slug : Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'category' => $data['category'] ?? null,
            'description' => $data['description'],
            'difficulty' => $data['difficulty'] ?? null,
            'status' => $data['status'],
            'features' => $this->lines($data['features_text'] ?? ''),
            'demonstrates' => $this->lines($data['demonstrates_text'] ?? ''),
            'publication_allowed' => $publicationAllowed,
            'is_published' => $publicationAllowed && (bool) ($data['is_published'] ?? false),
            'sort_order' => $data['sort_order'] ?? 0,
        ])->save();

        $previousPermission = DB::table('publication_permissions')->where('project_id', $project->id)->first();
        DB::table('publication_permissions')->updateOrInsert(['project_id' => $project->id], [
            'granted' => $publicationAllowed,
            'scope' => $data['publication_scope'] ?? null,
            'granted_at' => $publicationAllowed ? ($previousPermission?->granted_at ?? now()) : null,
            'withdrawn_at' => $publicationAllowed ? null : now(),
            'created_at' => $previousPermission?->created_at ?? now(),
            'updated_at' => now(),
        ]);
        $this->audit($request, 'project', $project->id, $wasExisting ? 'projet_modifie' : 'projet_cree', [
            'status' => $project->status,
            'publication_allowed' => $publicationAllowed,
            'is_published' => $project->is_published,
        ]);

        return back()->with('status', $wasExisting ? 'La fiche projet a été mise à jour.' : 'La fiche projet a été ajoutée. Elle restera masquée tant que sa publication ne sera pas autorisée.');
    }

    public function saveZone(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:service_zones,id'],
            'name' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
            'fee' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'travel_minutes' => ['nullable', 'integer', 'between:0,2000'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $zone = isset($data['id']) ? ServiceZone::query()->findOrFail($data['id']) : new ServiceZone;
        $wasExisting = $zone->exists;
        $zone->fill([
            'slug' => $wasExisting ? $zone->slug : Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'name' => $data['name'],
            'region' => $data['region'] ?? null,
            'notes' => $data['notes'] ?? null,
            'fee' => $data['fee'] ?? null,
            'travel_minutes' => $data['travel_minutes'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ])->save();
        $this->audit($request, 'service_zone', $zone->id, $wasExisting ? 'zone_modifiee' : 'zone_creee', ['name' => $zone->name, 'is_active' => $zone->is_active]);

        return back()->with('status', $wasExisting ? 'La zone a été mise à jour.' : 'Zone ajoutée; elle reste inactive tant que sa couverture n’est pas confirmée.');
    }

    public function toggleZone(Request $request, ServiceZone $serviceZone): RedirectResponse
    {
        $serviceZone->update(['is_active' => ! $serviceZone->is_active]);
        $this->audit($request, 'service_zone', $serviceZone->id, 'zone_activee_modifiee', ['is_active' => $serviceZone->is_active]);

        return back()->with('status', 'La zone de déplacement a été mise à jour.');
    }

    public function storeAvailability(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'weekday' => ['required', 'integer', 'between:0,6'], 'channel' => ['required', 'in:phone,remote,in_person'],
            'starts_at' => ['required', 'date_format:H:i'], 'ends_at' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'between:15,720'], 'buffer_minutes' => ['required', 'integer', 'between:0,240'],
            'minimum_notice_minutes' => ['required', 'integer', 'between:0,43200'],
        ]);

        if ($data['starts_at'] >= $data['ends_at']) {
            throw ValidationException::withMessages(['ends_at' => 'L’heure de fin doit suivre l’heure de début.']);
        }

        $rule = AvailabilityRule::create([...$data, 'is_active' => true]);
        $this->audit($request, 'availability_rule', $rule->id, 'disponibilite_creee', ['channel' => $rule->channel, 'weekday' => $rule->weekday]);

        return back()->with('status', 'La règle de disponibilité a été ajoutée.');
    }

    public function toggleAvailability(Request $request, AvailabilityRule $availabilityRule): RedirectResponse
    {
        $availabilityRule->update(['is_active' => ! $availabilityRule->is_active]);
        $this->audit($request, 'availability_rule', $availabilityRule->id, 'disponibilite_modifiee', ['is_active' => $availabilityRule->is_active]);

        return back()->with('status', 'La règle de disponibilité a été mise à jour.');
    }

    public function storeBlock(Request $request): RedirectResponse
    {
        // 1. Le format seulement : une date et une heure de Paris, telles que les envoie le champ « datetime-local ».
        //    Date réelle et heure dans ses bornes (secondes 00 à 59…), vérifiées AVANT toute conversion.
        $localInput = ['required', 'string', function (string $attribute, mixed $value, \Closure $fail): void {
            if (! ParisTime::isValidLocalInput($value)) {
                $fail('Indiquez une date et une heure réelles (par exemple 2026-12-02T10:00).');
            }
        }];
        $data = $request->validate(['starts_at' => $localInput, 'ends_at' => $localInput, 'label' => ['nullable', 'string', 'max:160']]);

        // 2. La conversion en UTC. Heure répétée de l'automne : le début retient la première occurrence, la fin la dernière.
        //    Heure inexistante (saut du printemps) : l'instant du saut.
        $startsAt = ParisTime::fromLocalInput($data['starts_at'], 'first');
        $endsAt = ParisTime::fromLocalInput($data['ends_at'], 'last');

        // 3. et 4. Les comparaisons portent sur les instants convertis, jamais sur le texte saisi.
        if ($startsAt->lte(CarbonImmutable::now('UTC'))) {
            throw ValidationException::withMessages(['starts_at' => 'Le début doit être dans le futur. Pendant l’heure répétée de l’automne, le début correspond à la première occurrence (heure d’été).']);
        }

        if ($endsAt->lte($startsAt)) {
            throw ValidationException::withMessages(['ends_at' => 'La fin doit être après le début, une fois l’heure de Paris convertie (une heure qui n’existe pas au passage à l’heure d’été est ramenée à 03 h 00).']);
        }

        $block = AvailabilityBlock::create([
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'label' => $data['label'] ?? null,
            'full_day' => false,
            'created_by' => $request->user()->id,
        ]);
        $this->audit($request, 'availability_block', $block->id, 'indisponibilite_creee', ['starts_at' => $block->starts_at->toISOString(), 'ends_at' => $block->ends_at->toISOString()]);

        return back()->with('status', 'La période d’indisponibilité a été ajoutée.');
    }

    public function deleteBlock(Request $request, AvailabilityBlock $availabilityBlock): RedirectResponse
    {
        $blockId = $availabilityBlock->id;
        $details = ['starts_at' => $availabilityBlock->starts_at->toISOString(), 'ends_at' => $availabilityBlock->ends_at->toISOString()];
        $availabilityBlock->delete();
        $this->audit($request, 'availability_block', $blockId, 'indisponibilite_supprimee', $details);

        return back()->with('status', 'La période bloquée a été retirée du calendrier.');
    }

    public function saveSolution(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:solutions,id'], 'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:120'], 'short_description' => ['required', 'string', 'max:500'],
            'problem' => ['nullable', 'string', 'max:2000'], 'features_text' => ['nullable', 'string', 'max:3000'],
            'tools_text' => ['nullable', 'string', 'max:3000'], 'options_text' => ['nullable', 'string', 'max:3000'],
            'protocol_text' => ['nullable', 'string', 'max:2000'], 'exclusions_text' => ['nullable', 'string', 'max:2000'],
            'customization' => ['nullable', 'string', 'max:1500'], 'delivery_hint' => ['nullable', 'string', 'max:500'],
            'estimate_min' => ['nullable', 'numeric', 'min:0'], 'estimate_max' => ['nullable', 'numeric', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'], 'is_active' => ['nullable', 'boolean'],
        ]);

        if (isset($data['estimate_min'], $data['estimate_max']) && $data['estimate_min'] > $data['estimate_max']) {
            throw ValidationException::withMessages(['estimate_max' => 'La borne haute doit être supérieure ou égale à la borne basse.']);
        }

        $solution = isset($data['id']) ? Solution::query()->findOrFail($data['id']) : new Solution;
        $wasExisting = $solution->exists;
        $optionNames = $this->lines($data['options_text'] ?? '');
        $solution->fill([
            'slug' => $wasExisting ? $solution->slug : Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'name' => $data['name'], 'category' => $data['category'], 'short_description' => $data['short_description'],
            'problem' => $data['problem'] ?? null,
            'features' => array_values(array_filter(array_map('trim', preg_split('/\R/', $data['features_text'] ?? '') ?: []))),
            'tools' => $this->lines($data['tools_text'] ?? ''),
            'customization' => $data['customization'] ?? null, 'delivery_hint' => $data['delivery_hint'] ?? null,
            'protocol' => $this->lines($data['protocol_text'] ?? ''),
            'exclusions' => $this->lines($data['exclusions_text'] ?? ''),
            'estimate_min' => $data['estimate_min'] ?? null, 'estimate_max' => $data['estimate_max'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0, 'is_active' => (bool) ($data['is_active'] ?? false),
        ])->save();
        $solution->options()->whereNotIn('name', $optionNames ?: [''])->delete();

        foreach ($optionNames as $sortOrder => $optionName) {
            SolutionOption::query()->updateOrCreate(
                ['solution_id' => $solution->id, 'name' => $optionName],
                ['is_active' => true, 'sort_order' => $sortOrder + 1],
            );
        }

        $this->audit($request, 'solution', $solution->id, $wasExisting ? 'solution_modifiee' : 'solution_creee', ['name' => $solution->name, 'is_active' => $solution->is_active]);

        return back()->with('status', $wasExisting ? 'La solution a été modifiée.' : 'La solution a été ajoutée.');
    }

    public function toggleSolution(Request $request, Solution $solution): RedirectResponse
    {
        $solution->update(['is_active' => ! $solution->is_active]);
        $this->audit($request, 'solution', $solution->id, 'visibilite_solution_modifiee', ['is_active' => $solution->is_active]);

        return back()->with('status', 'La visibilité de la solution a été mise à jour.');
    }

    /** @return list<string> */
    private function lines(string $text): array
    {
        return array_values(array_unique(array_filter(array_map('trim', preg_split('/\R/', $text) ?: []))));
    }

    public function saveOffer(Request $request, Offer $offer): RedirectResponse
    {
        $data = $request->validate([
            'half_day_price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'full_day_price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'payment_enabled' => ['nullable', 'boolean'], 'is_active' => ['nullable', 'boolean'],
        ]);
        $offer->update([
            ...$data,
            'payment_enabled' => false,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);
        $this->audit($request, 'offer', $offer->id, 'tarif_modifie', ['half_day_price' => $offer->half_day_price, 'full_day_price' => $offer->full_day_price]);

        return back()->with('status', 'Les tarifs de l’offre ont été enregistrés. Le paiement en ligne reste désactivé.');
    }

    public function saveEstimatorRule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:estimator_rules,id'],
            'name' => ['required', 'string', 'max:160'], 'min_features' => ['nullable', 'integer', 'between:0,12'],
            'max_features' => ['nullable', 'integer', 'between:0,12'], 'complexity' => ['required', 'string', 'max:80'],
            'estimate_min' => ['nullable', 'numeric', 'min:0', 'max:1000000'], 'estimate_max' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'delivery_hint' => ['nullable', 'string', 'max:500'], 'priority' => ['required', 'integer', 'between:0,1000'],
        ]);

        if (isset($data['min_features'], $data['max_features']) && $data['min_features'] > $data['max_features']) {
            throw ValidationException::withMessages(['max_features' => 'La borne haute doit être supérieure ou égale à la borne basse.']);
        }

        $rule = isset($data['id']) ? EstimatorRule::query()->findOrFail($data['id']) : new EstimatorRule;
        $wasExisting = $rule->exists;
        $rule->fill([
            'name' => $data['name'], 'conditions' => array_filter(['min_features' => $data['min_features'] ?? null, 'max_features' => $data['max_features'] ?? null], fn ($value) => $value !== null),
            'complexity' => $data['complexity'], 'estimate_min' => $data['estimate_min'] ?? null, 'estimate_max' => $data['estimate_max'] ?? null,
            'delivery_hint' => $data['delivery_hint'] ?? null, 'requires_human_validation' => true, 'is_active' => $wasExisting ? $rule->is_active : true, 'priority' => $data['priority'],
        ])->save();
        $this->audit($request, 'estimator_rule', $rule->id, $wasExisting ? 'regle_estimation_modifiee' : 'regle_estimation_creee', ['name' => $rule->name, 'price_range' => [$rule->estimate_min, $rule->estimate_max]]);

        return back()->with('status', $wasExisting ? 'La règle indicative a été modifiée.' : 'La règle indicative a été ajoutée; les projets gardent une validation humaine obligatoire.');
    }

    public function toggleEstimatorRule(Request $request, EstimatorRule $estimatorRule): RedirectResponse
    {
        $estimatorRule->update(['is_active' => ! $estimatorRule->is_active, 'requires_human_validation' => true]);
        $this->audit($request, 'estimator_rule', $estimatorRule->id, 'regle_estimation_modifiee', ['is_active' => $estimatorRule->is_active]);

        return back()->with('status', 'La règle d’estimation a été mise à jour.');
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'contact_email' => ['nullable', 'email:rfc', 'max:254'], 'phone' => ['nullable', 'string', 'max:35'],
            'response_hours' => ['nullable', 'string', 'max:500'], 'phone_hours' => ['nullable', 'string', 'max:500'],
            'travel_hours' => ['nullable', 'string', 'max:500'], 'notification_email' => ['nullable', 'email:rfc', 'max:254'],
            'phone_schedule' => ['required', 'array', 'size:7'],
            'phone_schedule.*.enabled' => ['nullable', 'boolean'],
            'phone_schedule.*.start' => ['nullable', 'date_format:H:i'],
            'phone_schedule.*.end' => ['nullable', 'date_format:H:i'],
            'legal_publisher' => ['nullable', 'string', 'max:200'], 'legal_address' => ['nullable', 'string', 'max:500'],
            'legal_registration' => ['nullable', 'string', 'max:160'], 'legal_vat' => ['nullable', 'string', 'max:80'],
            'publication_director' => ['nullable', 'string', 'max:200'], 'legal_host' => ['nullable', 'string', 'max:300'],
            'legal_publication_ready' => ['nullable', 'boolean'], 'privacy_publication_ready' => ['nullable', 'boolean'],
            'terms_publication_ready' => ['nullable', 'boolean'], 'public_indexable' => ['nullable', 'boolean'],
        ]);

        $phoneSchedule = [];
        foreach (range(0, 6) as $weekday) {
            $window = $data['phone_schedule'][$weekday] ?? [];
            $enabled = (bool) ($window['enabled'] ?? false);

            if ($enabled && (blank($window['start'] ?? null) || blank($window['end'] ?? null) || $window['start'] >= $window['end'])) {
                throw ValidationException::withMessages([
                    'phone_schedule.'.$weekday.'.end' => 'Indiquez une fermeture après l’heure d’ouverture ou désactivez ce jour.',
                ]);
            }

            $phoneSchedule[$weekday] = [
                'enabled' => $enabled,
                'start' => $enabled ? $window['start'] : null,
                'end' => $enabled ? $window['end'] : null,
            ];
        }
        $data['phone_schedule'] = $phoneSchedule;

        $legalReady = (bool) ($data['legal_publication_ready'] ?? false);
        $privacyReady = (bool) ($data['privacy_publication_ready'] ?? false);
        $termsReady = (bool) ($data['terms_publication_ready'] ?? false);
        $indexable = (bool) ($data['public_indexable'] ?? false);

        if ($legalReady && collect(['legal_publisher', 'legal_address', 'legal_registration', 'publication_director', 'legal_host', 'legal_vat', 'phone'])->contains(fn (string $key): bool => blank($data[$key] ?? null))) {
            throw ValidationException::withMessages(['legal_publication_ready' => 'Renseignez l’identité, le numéro de téléphone, le régime de TVA et l’hébergeur avant de publier les mentions légales.']);
        }

        if ($indexable && (! $legalReady || ! $privacyReady || ! $termsReady)) {
            throw ValidationException::withMessages(['public_indexable' => 'La publication indexable reste désactivée tant que les pages légales, de confidentialité et les conditions ne sont pas validées.']);
        }

        foreach ($data as $key => $value) {
            $isPublic = in_array($key, ['contact_email', 'phone', 'response_hours', 'phone_hours', 'phone_schedule', 'travel_hours', 'legal_publisher', 'legal_address', 'legal_registration', 'legal_vat', 'publication_director', 'legal_host', 'legal_publication_ready', 'privacy_publication_ready', 'terms_publication_ready', 'public_indexable'], true);
            DB::table('settings')->updateOrInsert(['key' => $key], [
                'value' => json_encode($value, JSON_THROW_ON_ERROR), 'is_public' => $isPublic, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        DB::table('settings')->updateOrInsert(['key' => 'legal_publication_ready'], ['value' => json_encode($legalReady), 'is_public' => true, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('settings')->updateOrInsert(['key' => 'privacy_publication_ready'], ['value' => json_encode($privacyReady), 'is_public' => true, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('settings')->updateOrInsert(['key' => 'terms_publication_ready'], ['value' => json_encode($termsReady), 'is_public' => true, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('settings')->updateOrInsert(['key' => 'public_indexable'], ['value' => json_encode($indexable), 'is_public' => true, 'created_at' => now(), 'updated_at' => now()]);
        $this->audit($request, 'settings', null, 'parametres_modifies', ['fields' => array_keys($data)]);

        return back()->with('status', 'Les paramètres commerciaux ont été enregistrés.');
    }

    public function downloadDocument(Request $request, Document $document)
    {
        abort_unless(Storage::disk('local')->exists($document->storage_path), 404);
        $this->audit($request, 'document', $document->id, 'document_consulte');

        return Storage::disk('local')->download($document->storage_path, $document->original_name);
    }

    private function audit(Request $request, string $entityType, ?int $entityId, string $action, ?array $changes = null): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id, 'entity_type' => $entityType, 'entity_id' => $entityId, 'action' => $action,
            'changes' => $changes, 'ip_hash' => hash_hmac('sha256', (string) $request->ip(), (string) config('app.key')),
        ]);
    }
}
