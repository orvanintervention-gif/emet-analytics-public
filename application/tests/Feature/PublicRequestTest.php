<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\EstimatorRule;
use App\Models\Lead;
use App\Models\ProjectRequest;
use App\Models\QuoteSubmission;
use App\Support\PhoneAvailability;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicRequestTest extends TestCase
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

    public function test_robots_disallows_crawling_while_publication_is_not_ready(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Disallow: /');
    }

    public function test_robots_includes_sitemap_when_publication_is_enabled(): void
    {
        DB::table('settings')->insert([
            'key' => 'public_indexable',
            'value' => json_encode(true, JSON_THROW_ON_ERROR),
            'is_public' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Allow: /')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_project_request_is_saved_with_consent_and_email_status(): void
    {
        $response = $this->post('/demandes/project', $this->projectPayload());

        $response->assertRedirect(route('requests.thanks', ['type' => 'project']));
        $this->assertDatabaseHas('leads', [
            'email' => 'client@example.test',
            'status' => 'nouveau',
            'source' => 'site',
        ]);
        $projectRequest = ProjectRequest::query()->with('lead')->sole();
        $this->assertSame('project', $projectRequest->request_type);
        $this->assertSame('client@example.test', $projectRequest->lead->email);
        // Une simple demande de projet n'enregistre plus de consentement séparé (base : la réponse à la demande).
        $this->assertDatabaseMissing('consents', ['lead_id' => $projectRequest->lead_id]);
        $this->assertDatabaseHas('outbound_notifications', [
            'recipient' => 'client@example.test',
            'status' => 'not_configured',
        ]);
    }

    public function test_atypical_idea_is_saved_without_a_catalogue_category(): void
    {
        $response = $this->post('/demandes/idea', $this->projectPayload([
            'name' => 'Porteur de projet',
            'email' => 'idea@example.test',
        ]));

        $response->assertRedirect(route('requests.thanks', ['type' => 'idea']));
        $this->assertDatabaseHas('project_requests', [
            'request_type' => 'idea',
            'solution_type' => null,
            'description' => 'Je souhaite imaginer un système inédit pour organiser cette activité.',
        ]);
    }

    public function test_business_request_creates_a_company_and_links_its_contact(): void
    {
        $this->post('/demandes/project', $this->projectPayload([
            'company_name' => 'Atelier Exemple',
        ]))->assertRedirect(route('requests.thanks', ['type' => 'project']));

        $company = Company::query()->sole();
        $lead = Lead::query()->sole();

        $this->assertSame('Atelier Exemple', $company->name);
        $this->assertSame($company->id, $lead->company_id);
    }

    public function test_callback_request_is_saved_for_phone_follow_up(): void
    {
        $this->get(route('callback.create'))
            ->assertOk()
            ->assertSee('On vous rappelle.')
            ->assertSee('name="first_name"', false)
            ->assertSee('name="last_name"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="reason"', false)
            ->assertDontSee('name="email"', false)
            ->assertSee('Nous vous rappelons dans la journée ouvrée');

        $this->post(route('callback.store'), [
            'first_name' => 'Camille',
            'last_name' => 'Exemple',
            'phone' => '0600000000',
            'reason' => 'Je souhaite échanger au sujet d’un projet numérique.',
        ])->assertRedirect(route('requests.thanks', ['type' => 'callback']));

        $this->assertDatabaseHas('leads', [
            'name' => 'Camille Exemple',
            'email' => null,
            'phone' => '0600000000',
            'status' => 'appel_a_effectuer',
            'source' => 'rappel_site',
        ]);
        $this->assertDatabaseHas('project_requests', [
            'request_type' => 'callback',
            'problem' => 'Je souhaite échanger au sujet d’un projet numérique.',
            'timing' => 'Rappel le jour ouvré même pendant les horaires d’appel ; au prochain jour ouvré si la demande arrive hors horaires.',
            'preference' => 'Appel',
        ]);
        $this->assertDatabaseHas('outbound_notifications', [
            'recipient' => config('emet.notification_email'),
            'template' => 'nouvelle_demande',
            'status' => 'not_configured',
        ]);
    }

    public function test_phone_hours_report_current_status_without_inventing_opening_times(): void
    {
        $availability = new PhoneAvailability;
        $openNow = CarbonImmutable::parse('2026-09-30 10:00', 'Europe/Paris');
        $closedNow = CarbonImmutable::parse('2026-09-30 18:00', 'Europe/Paris');
        $schedule = [3 => ['enabled' => true, 'start' => '09:00', 'end' => '17:00']];

        $this->assertSame('Téléphone disponible aujourd’hui jusqu’à 17h00.', $availability->statusMessage($schedule, $openNow));
        $this->assertStringContainsString('horaires téléphoniques restent à confirmer', $availability->statusMessage([], $openNow));
        $this->assertStringContainsString('Prochaine ouverture', $availability->statusMessage($schedule, $closedNow));
    }

    public function test_quote_form_exposes_its_four_steps_and_explicit_review_authorization(): void
    {
        $this->get(route('requests.create.quote'))
            ->assertOk()
            ->assertSee('Étape 1 sur 4')
            ->assertSee('4. Vérifier avant l’envoi')
            ->assertSee('name="quote_transmission_consent"', false);
    }

    public function test_request_is_accepted_outside_business_hours_and_shows_the_workday_response_note(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-27 23:15:00', 'Europe/Paris'));

        try {
            $response = $this->post('/demandes/project', $this->projectPayload());
        } finally {
            Carbon::setTestNow();
        }

        $response->assertRedirect(route('requests.thanks', ['type' => 'project']));
        $this->assertDatabaseCount('project_requests', 1);
        $this->get(route('requests.thanks', ['type' => 'project']))
            ->assertOk()
            ->assertSee('jours ouvrés');
    }

    public function test_quote_document_is_stored_privately_and_marked_for_analysis(): void
    {
        Storage::fake('local');

        $response = $this->post('/devis-a-comparer', [
            ...$this->projectPayload(),
            'objective' => 'second_avis',
            'provider' => 'Prestataire exemple',
            'quoted_amount' => '1200.00',
            'quote_date' => now()->subDay()->toDateString(),
            'quote_transmission_consent' => '1',
            'quote_file' => UploadedFile::fake()->create('devis.pdf', 25, 'application/pdf'),
        ]);

        $response->assertRedirect(route('requests.thanks', ['type' => 'quote']));
        $quote = QuoteSubmission::query()->sole();
        $this->assertSame('devis_a_analyser', $quote->status);
        $this->assertSame(now()->subDay()->toDateString(), $quote->quote_date->toDateString());
        $this->assertNotNull($quote->transmission_authorized_at);
        $this->assertNotNull($quote->document_path);
        $this->assertStringStartsWith('quotes/', $quote->document_path);
        Storage::disk('local')->assertExists($quote->document_path);
        $this->assertDatabaseHas('documents', [
            'lead_id' => $quote->lead_id,
            'category' => 'quote',
            'storage_path' => $quote->document_path,
        ]);
        $this->assertDatabaseHas('consents', [
            'lead_id' => $quote->lead_id,
            'purpose' => 'analyse_devis_transmis',
        ]);
        $this->assertSame(1, Document::query()->count());
    }

    public function test_quote_request_requires_explicit_authorization_to_review_the_quote(): void
    {
        $this->post('/devis-a-comparer', [
            ...$this->projectPayload(),
            'objective' => 'second_avis',
            'quote_transmission_consent' => '0',
        ])->assertSessionHasErrors('quote_transmission_consent');

        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('quote_submissions', 0);
    }

    public function test_estimator_preview_returns_human_validated_complexity_without_inventing_a_price(): void
    {
        EstimatorRule::create([
            'name' => 'Options multiples',
            'conditions' => ['min_features' => 2, 'max_features' => 4],
            'complexity' => 'a_cadrer',
            'estimate_min' => null,
            'estimate_max' => null,
            'delivery_hint' => 'Délai à confirmer après étude.',
            'requires_human_validation' => true,
            'is_active' => true,
            'priority' => 10,
        ]);

        $this->postJson('/estimateur/apercu', [
            'estimate_answers' => [
                'type' => 'Application',
                'features' => ['Paiement', 'Espace client'],
            ],
        ])->assertOk()
            ->assertJsonPath('complexity', 'a_cadrer')
            ->assertJsonPath('complexity_label', 'Périmètre à cadrer')
            ->assertJsonPath('estimate_range_available', false)
            ->assertJsonPath('requires_human_validation', true);
    }

    public function test_honeypot_submission_is_rejected_without_creating_a_lead(): void
    {
        $this->post('/demandes/project', $this->projectPayload(['website' => 'spam']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('leads', 0);
    }

    /** @return array<string, mixed> */
    private function projectPayload(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'profile' => 'Entreprise',
            'description' => 'Je souhaite imaginer un système inédit pour organiser cette activité.',
            'problem' => 'Les demandes arrivent de partout et nous ressaisissons tout à la main.',
            'consent' => '1',
        ], $overrides);
    }
}
