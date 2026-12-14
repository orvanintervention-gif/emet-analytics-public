<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Document;
use App\Models\Lead;
use App\Models\Task;
use App\Models\TravelRule;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_is_redirected_from_admin_sections(): void
    {
        $this->get('/gestion/prospects')->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_non_admin_is_forbidden_from_admin_sections(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/gestion/prospects')->assertForbidden();
    }

    public function test_administrator_can_open_each_back_office_section(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $sections = [
            'tableau-de-bord', 'prospects', 'entreprises', 'demandes', 'projets', 'estimations', 'devis',
            'rendez-vous', 'calendrier', 'disponibilites', 'zones', 'solutions', 'tarifs',
            'notifications', 'documents', 'parametres', 'activites',
        ];

        $this->actingAs($admin);

        foreach ($sections as $section) {
            $this->get($section === 'tableau-de-bord' ? '/gestion' : '/gestion/'.$section)
                ->assertOk();
        }
    }

    public function test_lead_page_opens_from_the_appointment_list_with_and_without_contact_details(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $company = Company::query()->forceCreate(['name' => 'Atelier Exemple', 'registration_number' => '123 456 789']);
        $withDetails = Lead::create(['company_id' => $company->id, 'name' => 'Alex Exemple', 'email' => 'alex@example.test', 'phone' => '01 23 45 67 89', 'status' => 'rendez_vous_reserve', 'source' => 'rendez_vous']);
        $withoutDetails = Lead::create(['name' => 'Sam Exemple', 'status' => 'appel_a_effectuer', 'source' => 'rappel_site']);
        $start = CarbonImmutable::parse('2030-12-02 10:00', 'Europe/Paris');

        foreach ([$withDetails, $withoutDetails] as $lead) {
            Appointment::create(['lead_id' => $lead->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30), 'status' => 'pending', 'confirmation_mode' => 'manual']);
        }

        $list = $this->actingAs($admin)->get('/gestion/rendez-vous')->assertOk();

        foreach ([$withDetails, $withoutDetails] as $lead) {
            // Le lien de la liste des rendez-vous mène à une fiche qui s'ouvre (200), sans erreur de compilation.
            $url = route('admin.leads.show', ['lead' => $lead, 'rdv' => $lead->appointments()->sole()->id, 'depuis' => 'rendez-vous']);
            $list->assertSee('href="'.e($url).'"', false);
            $this->get($url)->assertOk()->assertSee($lead->name);
        }

        $this->get(route('admin.leads.show', $withDetails))
            ->assertSee('alex@example.test')
            ->assertSee('Atelier Exemple')
            ->assertSee('123 456 789')
            ->assertDontSee('Aucun email fourni');

        $this->get(route('admin.leads.show', $withoutDetails))
            ->assertSee('Aucun email fourni · rappel téléphonique uniquement')
            ->assertSee('Aucun téléphone fourni');
    }

    public function test_task_deadlines_use_the_same_explicit_paris_conversion(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create(['name' => 'Alex Exemple', 'email' => 'client@example.test', 'status' => 'nouveau', 'source' => 'site']);
        $this->actingAs($admin);

        // Heure répétée du 25/10/2026 : première occurrence (heure d'été) ; heure absente du 28/03/2027 : instant du saut.
        $this->post(route('admin.tasks.create', $lead), ['title' => 'Automne', 'due_at' => '2026-10-25T02:30'])->assertSessionHasNoErrors();
        $this->post(route('admin.tasks.create', $lead), ['title' => 'Printemps', 'due_at' => '2027-03-28T02:30'])->assertSessionHasNoErrors();
        $this->assertSame('2026-10-25 00:30:00', DB::table('tasks')->where('title', 'Automne')->value('due_at'));
        $this->assertSame('2027-03-28 01:00:00', DB::table('tasks')->where('title', 'Printemps')->value('due_at'));

        // Une heure impossible reste refusée, sans écriture.
        $this->post(route('admin.tasks.create', $lead), ['title' => 'Impossible', 'due_at' => '2026-12-02T10:60'])->assertSessionHasErrors('due_at');
        $this->assertSame(2, Task::query()->count());
    }

    public function test_admin_can_update_a_lead_and_the_change_is_audited(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'nouveau',
            'source' => 'site',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.leads.status', $lead), ['status' => 'a_qualifier'])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', ['id' => $lead->id, 'status' => 'a_qualifier']);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'entity_type' => 'lead',
            'entity_id' => $lead->id,
            'action' => 'changement_statut',
        ]);
        $this->assertSame(64, strlen((string) AuditLog::query()->sole()->ip_hash));
    }

    public function test_admin_can_save_phone_hours_and_the_contact_page_reports_live_availability(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $schedule = [];

        foreach (range(0, 6) as $weekday) {
            $schedule[$weekday] = ['enabled' => '0', 'start' => '', 'end' => ''];
        }

        $schedule[3] = ['enabled' => '1', 'start' => '09:00', 'end' => '12:00'];
        $this->actingAs($admin)->post(route('admin.settings.save'), [
            'contact_email' => 'contact@emet-analytics.com',
            'phone' => '0600000000',
            'phone_schedule' => $schedule,
        ])->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'phone_schedule',
            'is_public' => true,
        ]);

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-09-30 10:00:00', 'Europe/Paris'));

        try {
            $this->get(route('pages.contact'))->assertOk()->assertSee('Téléphone disponible aujourd’hui jusqu’à 12h00.');
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_admin_can_create_and_complete_a_lead_follow_up_task(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'nouveau',
            'source' => 'site',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tasks.create', $lead), [
                'title' => 'Préparer un premier appel',
                'details' => 'Reprendre les besoins de la demande.',
                'due_at' => now('Europe/Paris')->addDays(2)->setTime(10, 0)->format('Y-m-d\\TH:i'),
            ])
            ->assertRedirect();

        $task = Task::query()->sole();
        $this->assertSame($lead->id, $task->lead_id);
        $this->assertSame($admin->id, $task->assigned_to);
        $this->assertDatabaseHas('audit_logs', ['entity_type' => 'task', 'entity_id' => $task->id, 'action' => 'tache_creee']);

        $this->post(route('admin.tasks.status', $task), ['status' => 'terminee'])->assertRedirect();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'terminee']);
        $this->assertDatabaseHas('audit_logs', ['entity_type' => 'task', 'entity_id' => $task->id, 'action' => 'statut_tache_modifie']);
        $this->get(route('admin.leads.show', $lead))->assertOk()->assertSee('Tâches de suivi')->assertSee('Préparer un premier appel');
    }

    public function test_admin_can_send_a_project_lifecycle_email_and_see_its_delivery_state(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'accepte',
            'source' => 'site',
        ]);
        $this->useInMemorySmtp();

        $this->actingAs($admin)->post(route('admin.leads.email', $lead), [
            'template' => 'validation_etape',
            'summary' => 'La version de test est disponible pour validation.',
        ])->assertRedirect()->assertSessionHas('status', 'Email transmis au transport configuré.');

        $this->assertSame(1, $this->sentMessageCount());
        $this->assertDatabaseHas('outbound_notifications', [
            'lead_id' => $lead->id,
            'recipient' => 'client@example.test',
            'template' => 'validation_etape',
            'status' => 'accepted_by_transport',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'entity_type' => 'lead',
            'entity_id' => $lead->id,
            'action' => 'email_suivi_tente',
        ]);
    }

    public function test_admin_can_manage_internal_travel_rules_without_exposing_a_travel_price(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.travel-rules.save'), [
            'name' => 'Temps de déplacement',
            'unit' => 'minute',
            'rate' => '1.50',
            'free_allowance' => '30',
            'is_active' => '1',
        ])->assertRedirect(route('admin.section', ['section' => 'tarifs']));

        $rule = TravelRule::query()->sole();
        $this->assertTrue($rule->is_active);
        $this->assertSame('minute', $rule->unit);
        $this->assertDatabaseHas('audit_logs', ['entity_type' => 'travel_rule', 'entity_id' => $rule->id, 'action' => 'regle_deplacement_creee']);
        $this->get(route('admin.section', ['section' => 'tarifs']))->assertOk()->assertSee('Aucun prix n’est calculé ou affiché');
    }

    public function test_private_documents_are_only_downloadable_by_an_administrator(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('quotes/devis.pdf', 'contenu privé');
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'nouveau',
            'source' => 'site',
        ]);
        $document = Document::create([
            'lead_id' => $lead->id,
            'category' => 'quote',
            'storage_path' => 'quotes/devis.pdf',
            'original_name' => 'devis.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => 12,
        ]);

        $this->get(route('admin.documents.download', $document))->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get(route('admin.documents.download', $document))->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.documents.download', $document))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=devis.pdf');
    }
}
