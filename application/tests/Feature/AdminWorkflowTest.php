<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_confirming_from_the_prospect_page_changes_only_the_appointment(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'email' => 'camille@example.test', 'status' => 'rendez_vous_reserve']);
        $appointment = $this->appointment($lead, '2026-12-08 10:00');
        $page = route('admin.leads.show', $lead);
        $action = route('admin.appointments.status', $appointment);

        $this->actingAs($admin)->get($page)->assertOk()
            ->assertSee('Confirmer le rendez-vous')
            ->assertSee('action="'.$action.'"', false)
            ->assertSee('name="status" value="confirmed"', false)
            ->assertSee('Statut commercial du prospect');

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee('action="'.$action.'"', false)
            ->assertSee('name="status" value="confirmed"', false);

        $this->from($page)->post($action, ['status' => 'confirmed'])->assertRedirect($page)->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $appointment->fresh()->status);
        $this->assertSame('rendez_vous_reserve', $lead->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'entity_type' => 'appointment',
            'entity_id' => $appointment->id,
            'action' => 'changement_statut',
        ]);
        $this->assertDatabaseMissing('audit_logs', ['entity_type' => 'lead', 'action' => 'changement_statut']);
        $this->assertDatabaseHas('outbound_notifications', ['lead_id' => $lead->id, 'template' => 'rendez_vous_confirme']);

        $this->get($page)->assertSee('Rendez-vous confirmé')->assertSee('Contact par rendez-vous')->assertDontSee('Confirmer le rendez-vous');
        $this->get(route('admin.dashboard'))->assertDontSee($lead->name);
    }

    public function test_a_pending_appointment_during_closure_can_be_opened_with_the_permitted_actions_only(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'email' => 'camille@example.test', 'status' => 'rendez_vous_reserve']);
        $appointment = $this->appointment($lead, '2026-12-11 13:45');
        $target = route('admin.leads.show', ['lead' => $lead, 'rdv' => $appointment->id, 'depuis' => 'aujourdhui']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSee('href="'.e($target).'#prochaine-action"', false)
            ->assertDontSee('value="confirmed"', false);

        $this->get($target)->assertOk()
            ->assertSee('Pendant la fermeture hebdomadaire.')
            ->assertSee('Refuser le rendez-vous')
            ->assertSee('Annuler le rendez-vous')
            ->assertDontSee('value="confirmed"', false)
            ->assertSee('href="'.route('admin.dashboard').'"', false);
    }

    public function test_a_selected_appointment_must_belong_to_the_open_prospect(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'rendez_vous_reserve']);
        $other = Lead::create(['name' => 'Autre Prospect', 'status' => 'rendez_vous_reserve']);
        $this->appointment($lead, '2026-12-08 10:00');
        $selected = $this->appointment($lead, '2026-12-09 10:00');
        $foreign = $this->appointment($other, '2026-12-10 10:00');

        $this->actingAs($admin)->get(route('admin.leads.show', ['lead' => $lead, 'rdv' => $selected->id]))
            ->assertOk()->assertViewHas('nextAppointment', fn (Appointment $appointment) => $appointment->is($selected));

        $this->get(route('admin.leads.show', ['lead' => $lead, 'rdv' => $foreign->id]))
            ->assertOk()->assertViewHas('nextAppointment', null)
            ->assertSee('Rendez-vous indisponible dans ce dossier')
            ->assertDontSee('value="confirmed"', false)
            ->assertDontSee('action="'.route('admin.appointments.status', $foreign).'"', false);
    }

    public function test_a_new_callback_offers_its_phone_link_and_a_project_opens_the_exact_request(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $callback = Lead::create(['name' => 'Alex à rappeler', 'status' => 'appel_a_effectuer', 'phone' => '+33 1 99 00 71 13']);
        $callback->projectRequests()->create(['request_type' => 'callback', 'description' => 'Un rappel pour revoir le planning.', 'status' => 'appel_a_effectuer']);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'nouveau']);
        $request = $lead->projectRequests()->create(['request_type' => 'custom', 'description' => 'Rassembler les dossiers projets.', 'status' => 'nouveau']);
        $closed = Lead::create(['name' => 'Un dossier clôturé', 'status' => 'perdu']);
        $closed->projectRequests()->create(['request_type' => 'custom', 'description' => 'Dossier traité.', 'status' => 'nouveau']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSee('href="tel:+33199007113"', false)
            ->assertSee('href="'.e(route('admin.leads.show', ['lead' => $lead, 'depuis' => 'aujourdhui'])).'#demande-'.$request->id.'"', false)
            ->assertDontSee($closed->name);

        $this->get(route('admin.leads.show', $callback))->assertOk()->assertSee('Rappel demandé')->assertSee('href="tel:+33199007113"', false);
        $this->get(route('admin.leads.show', ['lead' => $lead, 'depuis' => 'demandes']))->assertOk()
            ->assertSee('Lire la demande')
            ->assertSee('id="demande-'.$request->id.'"', false)
            ->assertSee('href="'.route('admin.section', 'demandes').'"', false);
    }

    public function test_finishing_the_last_task_on_page_two_returns_to_the_remaining_tasks(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $firstDue = CarbonImmutable::parse('2026-12-07 10:00', 'Europe/Paris');

        foreach (range(1, 5) as $index) {
            Task::create(['title' => 'Préparation '.$index, 'status' => 'a_faire', 'due_at' => $firstDue->addMinutes($index)]);
        }

        $sixth = Task::create(['title' => 'Relire le dernier dossier', 'status' => 'en_cours', 'due_at' => $firstDue->addMinutes(30)]);
        $tomorrow = Task::create(['title' => 'Tâche de demain', 'status' => 'a_faire', 'due_at' => $firstDue->addDay()]);
        $page = route('admin.dashboard', ['taches_page' => 2]);

        $this->actingAs($admin)->get($page)->assertOk()
            ->assertSee($sixth->title)
            ->assertSee('action="'.route('admin.tasks.status', $sixth).'"', false)
            ->assertSee('name="status" value="terminee"', false)
            ->assertDontSee('Préparation 1')
            ->assertDontSee($tomorrow->title);

        $this->from($page)->post(route('admin.tasks.status', $sixth), ['status' => 'terminee'])->assertRedirect($page)->assertSessionHasNoErrors();
        $this->assertSame('terminee', $sixth->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['entity_type' => 'task', 'entity_id' => $sixth->id, 'action' => 'statut_tache_modifie']);
        $this->get($page)->assertOk()->assertSee('Préparation 1')->assertDontSee($sixth->title);
    }

    public function test_an_authenticated_non_admin_cannot_use_a_dashboard_action_directly(): void
    {
        $user = User::factory()->create();
        $task = Task::create(['title' => 'Tâche protégée', 'status' => 'a_faire', 'due_at' => now()]);

        $this->actingAs($user)->post(route('admin.tasks.status', $task), ['status' => 'terminee'])->assertForbidden();
        $this->assertSame('a_faire', $task->fresh()->status);
    }

    public function test_the_empty_dashboard_keeps_all_three_work_queues(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Aucun rendez-vous en attente.')
            ->assertSee('Aucune nouvelle demande.')
            ->assertSee('Aucune tâche à échéance aujourd’hui.')
            ->assertDontSee('data-admin-action', false);
    }

    public function test_the_archive_has_its_own_pagination_without_crowding_the_upcoming_list(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'rendez_vous_reserve']);
        $this->appointment($lead, '2026-12-08 10:00');

        foreach (range(1, 16) as $day) {
            $this->appointment($lead, sprintf('2026-11-%02d 10:00', $day));
        }

        $agenda = route('admin.section', ['section' => 'rendez-vous']);
        $this->actingAs($admin)->get($agenda)->assertOk()
            ->assertSee('08/12/2026 10:00')
            ->assertSee('16/11/2026 10:00')
            ->assertDontSee('01/11/2026 10:00')
            ->assertDontSee('Pages des rendez-vous');

        $this->get($agenda.'?vue=historique&page=2')->assertOk()
            ->assertSee('01/11/2026 10:00')
            ->assertDontSee('08/12/2026 10:00')
            ->assertDontSee('data-admin-action', false);
    }

    public function test_the_link_on_each_row_opens_the_same_appointment_even_after_its_status_changes(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'email' => 'camille@example.test', 'status' => 'rendez_vous_reserve']);
        $first = $this->appointment($lead, '2026-12-08 10:00');
        $second = $this->appointment($lead, '2026-12-09 10:00');

        $this->actingAs($admin);
        $origins = [
            '/gestion/rendez-vous' => 'rendez-vous',
            '/gestion/calendrier' => 'calendrier',
            '/gestion' => 'aujourdhui',
        ];

        foreach ($origins as $uri => $origin) {
            $page = $this->get($uri)->assertOk();
            $locator = $origin === 'aujourdhui' ? '//section[@id="rendez-vous-a-traiter"]/article[2]//h3/a' : '//article[@id="rendez-vous-'.$second->id.'"]//h3/a';
            $selectedUrl = $this->href($page->getContent(), $locator);

            $this->get($selectedUrl)->assertOk()
                ->assertSee('action="'.route('admin.appointments.status', $second).'"', false)
                ->assertDontSee('action="'.route('admin.appointments.status', $first).'"', false);
        }

        $agenda = $this->get('/gestion/rendez-vous')->assertOk();
        $firstUrl = $this->href($agenda->getContent(), '//article[@id="rendez-vous-'.$first->id.'"]//h3/a');
        $secondUrl = $this->href($agenda->getContent(), '//article[@id="rendez-vous-'.$second->id.'"]//h3/a');
        $this->travelTo(CarbonImmutable::parse('2026-12-08 10:00', 'Europe/Paris'));
        $this->get($firstUrl)->assertOk()
            ->assertSee('Rendez-vous commencé ou passé')
            ->assertDontSee('Pendant la fermeture hebdomadaire.')
            ->assertDontSee('value="confirmed"', false);

        $first->update(['starts_at' => CarbonImmutable::parse('2026-12-08 11:00', 'Europe/Paris'), 'ends_at' => CarbonImmutable::parse('2026-12-08 11:30', 'Europe/Paris')]);
        $second->update(['status' => 'cancelled']);
        $this->get($secondUrl)->assertOk()
            ->assertSee('Rendez-vous annulé')
            ->assertDontSee('value="confirmed"', false);
    }

    public function test_a_request_without_creation_date_keeps_its_row_and_its_own_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'nouveau']);
        $request = $lead->projectRequests()->create(['request_type' => 'custom', 'description' => 'Une demande sans date.', 'status' => 'devis_a_analyser']);
        DB::table('project_requests')->where('id', $request->id)->update(['created_at' => null]);

        $this->actingAs($admin)->get('/gestion/demandes')->assertOk()
            ->assertSeeText('Une demande sans date.')
            ->assertSeeText('Devis à analyser')
            ->assertSeeText('Date non renseignée');
    }

    public function test_the_prospect_keeps_requests_quotes_and_appointments_without_creation_dates(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'nouveau', 'source' => 'assistant_site']);
        $request = $lead->projectRequests()->create(['request_type' => 'custom', 'description' => 'Une demande sans date.', 'status' => 'nouveau']);
        $quote = $lead->quotes()->create(['provider' => 'Prestataire Exemple']);
        $appointment = $this->appointment($lead, '2026-12-08 10:00');

        foreach (['project_requests' => $request, 'quote_submissions' => $quote, 'appointments' => $appointment] as $table => $model) {
            DB::table($table)->where('id', $model->id)->update(['created_at' => null]);
        }

        $page = $this->actingAs($admin)->get(route('admin.leads.show', $lead))->assertOk()
            ->assertSeeText('Une demande sans date.')
            ->assertSeeText('Prestataire Exemple')
            ->assertSeeText('Rendez-vous demandé')
            ->assertSeeText('Assistant du site');
        $this->assertSame(3, substr_count($page->getContent(), 'Date non renseignée'));
    }

    public function test_missing_email_blocks_appointment_actions_without_writing_a_status_audit_or_notification(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00', 'Europe/Paris'));
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'rendez_vous_reserve']);
        $appointment = $this->appointment($lead, '2026-12-08 10:00');
        $problem = 'Adresse e-mail manquante : ajoutez-la avant de confirmer';
        $profile = route('admin.leads.show', $lead);

        $this->actingAs($admin);
        foreach ([$profile, '/gestion', '/gestion/rendez-vous', '/gestion/calendrier'] as $uri) {
            $this->get($uri)->assertOk()->assertSeeText($problem)->assertDontSee('value="confirmed"', false);
        }

        $this->from($profile)->post(route('admin.appointments.status', $appointment), ['status' => 'confirmed'])
            ->assertRedirect($profile)->assertSessionHasErrors(['status' => $problem]);

        foreach (['declined', 'cancelled'] as $status) {
            $this->from($profile)->post(route('admin.appointments.status', $appointment), ['status' => $status])
                ->assertRedirect($profile)->assertSessionHasErrors(['status' => 'Adresse e-mail manquante : ajoutez-la avant de modifier ce rendez-vous']);
        }

        $this->assertSame('pending', $appointment->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
        $this->assertDatabaseCount('outbound_notifications', 0);
    }

    public function test_the_breadcrumb_returns_to_the_page_opened_in_requests_or_today(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Camille Exemple', 'status' => 'nouveau']);

        foreach (range(1, 16) as $number) {
            $lead->projectRequests()->create(['request_type' => 'custom', 'description' => 'Demande '.$number, 'status' => 'nouveau']);
        }

        $this->actingAs($admin);
        foreach (['/gestion/demandes?page=2', '/gestion?demandes_page=2'] as $origin) {
            $source = $this->get($origin)->assertOk();
            $link = $this->href($source->getContent(), "(//a[contains(@href, '#demande-')])[1]");
            $page = $this->get($link)->assertOk();
            $back = $this->href($page->getContent(), '//a[@class="gestion-return-link"]');
            $this->assertSame($origin, str_replace(config('app.url'), '', $back));
        }
    }

    private function href(string $html, string $locator): string
    {
        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $href = (new DOMXPath($document))->evaluate('string('.$locator.'/@href)');
        $this->assertNotSame('', $href, 'Lien introuvable dans la vue');

        return $href;
    }

    private function appointment(Lead $lead, string $localDate): Appointment
    {
        $start = CarbonImmutable::parse($localDate, 'Europe/Paris');

        return $lead->appointments()->create([
            'appointment_type' => 'remote',
            'starts_at' => $start,
            'ends_at' => $start->addMinutes(30),
            'duration_minutes' => 30,
            'status' => 'pending',
            'confirmation_mode' => 'manual',
        ]);
    }
}
