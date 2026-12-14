<?php

namespace Tests\Feature;

use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ces tests portent sur la prise de rendez-vous : l'interrupteur est allumé.
        config(['emet.public_booking_enabled' => true]);
    }

    public function test_lab_and_all_subpages_redirect_temporarily_to_orvan_figures(): void
    {
        foreach ([
            '/lab',
            '/lab/a-vos-couleurs',
            '/lab/calculateur',
            '/lab/demande-avec-prix',
            '/lab/devis',
            '/lab/planning',
            '/lab/duel',
            '/lab/diagnostic',
            '/lab/outils/devis-options-marge',
            '/lab/outils/assistant-demande',
            '/lab/inconnue',
            '/lab/sous/page/inconnue',
        ] as $path) {
            $this->get($path)
                ->assertStatus(302)
                ->assertRedirect(route('projects.orvan.figures'))
                ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
    }

    public function test_no_public_page_in_the_sitemap_mentions_the_lab_or_links_to_it(): void
    {
        $this->seed();
        $xml = (string) $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString('/lab', $xml);

        preg_match_all('/<loc>([^<]+)<\/loc>/', $xml, $matches);
        $this->assertNotEmpty($matches[1]);

        foreach ($matches[1] as $url) {
            $path = (string) (parse_url($url, PHP_URL_PATH) ?: '/');
            $html = (string) $this->get($path)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $html, $path.' : aucun lien /lab');
            $visible = html_entity_decode(strip_tags((string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html)), ENT_QUOTES, 'UTF-8');
            $this->assertStringNotContainsString('Lab', $visible, $path.' : aucune mention de Lab');
        }
    }

    public function test_founder_page_installments_add_up_to_the_configured_price(): void
    {
        $now = CarbonImmutable::now('Europe/Paris');
        config(['emet.founder_pricing.stages' => [
            ['price' => 2491, 'starts_at' => $now->subDay()->format('Y-m-d H:i:s'), 'ends_at' => null, 'period_label' => 'période de test'],
        ]]);

        // 30 % = 747,30 ; 40 % = 996,40 ; 30 % = 747,30 : total 2 491 €.
        $this->get('/application-emet')
            ->assertOk()
            ->assertSee('747,30 €')->assertDontSee('€ HT')
            ->assertSee('996,40 €');
    }

    public function test_home_and_header_point_to_public_proofs_and_contact_without_lab(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Voir ORVAN en chiffres')
            ->assertSee('href="'.route('projects.orvan.figures').'"', false)
            ->assertSee('header-cta" href="'.route('appointments.create').'"', false)
            ->assertDontSee('ÉMET Lab')
            ->assertDontSee('>Être rappelé<', false)
            ->assertDontSee('Parler de mon projet <span', false);
        $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', (string) $response->getContent());
    }

    public function test_whatsapp_button_uses_the_published_number_with_a_prefilled_message(): void
    {
        $link = 'https://wa.me/33771468087?text=Bonjour%2C%20je%20viens%20du%20site%20%C3%89MET%20Analytics.';

        foreach (['/', '/application-emet', '/rendez-vous'] as $path) {
            $this->get($path)->assertOk()->assertSee('href="'.$link.'"', false);
        }

        $this->get('/')->assertSee('Écrire sur WhatsApp')->assertSee('rel="noopener"', false);
    }

    public function test_whatsapp_button_can_be_hidden_or_replaced_by_configuration(): void
    {
        config(['emet.whatsapp_number' => '']);
        $this->get('/')->assertOk()->assertDontSee('wa.me/');

        config(['emet.whatsapp_number' => '+33 6 00 00 00 00', 'emet.whatsapp_message' => '']);
        $this->get('/')->assertOk()->assertSee('href="https://wa.me/33600000000"', false);
    }

    public function test_prices_and_increase_count_follow_the_configuration(): void
    {
        $now = CarbonImmutable::now('Europe/Paris');
        config(['emet.founder_pricing.stages' => [
            ['price' => 3000, 'starts_at' => $now->subDay()->format('Y-m-d H:i:s'), 'ends_at' => $now->addDays(10)->format('Y-m-d H:i:s'), 'period_label' => 'période de test 1'],
            ['price' => 3500, 'starts_at' => $now->addDays(10)->format('Y-m-d H:i:s'), 'ends_at' => $now->addDays(20)->format('Y-m-d H:i:s'), 'period_label' => 'période de test 2'],
            ['price' => 4000, 'starts_at' => $now->addDays(20)->format('Y-m-d H:i:s'), 'ends_at' => null, 'period_label' => 'période de test 3'],
        ]]);

        $this->get('/')
            ->assertOk()
            ->assertSee('3 000 € (TVA non applicable, art. 293 B du CGI)')
            ->assertSee('Trois tarifs.')
            ->assertSee('Deux hausses datées à l’avance.')
            ->assertDontSee('2 490 €')
            ->assertDontSee('quatre hausses');

        $this->get('/conditions-commerciales')
            ->assertOk()
            ->assertSee('les échéances sont de 900 €, 1 200 € puis 900 €.')
            ->assertDontSee('747 €');
    }

    public function test_home_and_founder_page_describe_api_connections_the_same_way(): void
    {
        $sentence = 'La mise en place de la connexion nécessaire à l’une des trois fonctions est incluse lorsque le service visé dispose d’une API.';

        $this->get('/')->assertOk()->assertSee($sentence);
        $this->get('/application-emet')
            ->assertOk()
            ->assertSee($sentence)
            ->assertDontSee('Les API sont facturées séparément');
    }

    public function test_appointment_page_offers_slots_from_the_published_hours_when_no_calendar_is_set(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-30 07:00', 'Europe/Paris')); // un lundi

        $this->get('/rendez-vous')
            ->assertOk()
            ->assertSee('Choisissez votre créneau.')
            ->assertDontSee('value="2026-11-30T', false) // rien le jour même : délai minimal de 24 h
            ->assertSee('value="2026-12-01T09:00Z"', false) // mardi 10 h 00 à Paris, plus de 24 h après
            ->assertSee('value="2026-12-04T10:30Z"', false) // vendredi 11 h 30, avant midi
            ->assertDontSee('value="2026-12-04T11:00Z"', false) // vendredi 12 h 00
            ->assertDontSee('value="2026-12-05T', false) // samedi fermé
            ->assertDontSee('value="2026-12-01T05:30Z"', false); // mardi 6 h 30 : hors horaires
    }

    public function test_a_visitor_can_book_a_thirty_minute_appointment(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-30 07:00', 'Europe/Paris'));

        $this->post('/rendez-vous', [
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'appointment_type' => 'remote',
            'duration_minutes' => 30,
            'desired_at' => '2026-12-01T09:30Z', // 10 h 30 à Paris
            'offer_slug' => 'lab-devis',
        ])->assertRedirect(route('requests.thanks', ['type' => 'appointment']));

        $appointment = Appointment::query()->sole();
        $this->assertSame(30, (int) $appointment->duration_minutes);
        $this->assertSame('pending', $appointment->status);

        $this->get('/merci/appointment')->assertOk()->assertSee('Votre demande de rendez-vous est enregistrée.');

        // Le créneau pris disparaît de la page.
        $this->get('/rendez-vous')->assertOk()->assertDontSee('value="2026-12-01T09:30Z"', false);
    }

    public function test_appointment_page_mentions_the_demo_the_visitor_came_from(): void
    {
        $this->get('/rendez-vous?demo=devis')->assertOk()->assertSee('Un devis prêt en quelques clics');
        $this->get('/rendez-vous?demo=%3Cscript%3E')->assertOk()->assertDontSee('Vous venez de la démonstration');
    }

    public function test_lab_views_keep_noindex_metadata_when_rendered_directly(): void
    {
        $controller = new \App\Http\Controllers\LabController();
        foreach ([$controller->index(), $controller->generator(), $controller->calculator(), $controller->duel(), $controller->diagnostic(), $controller->show('devis')] as $view) {
            $this->assertSame('noindex,nofollow', $view->getData()['page']['robots'] ?? null);
        }
    }
}
