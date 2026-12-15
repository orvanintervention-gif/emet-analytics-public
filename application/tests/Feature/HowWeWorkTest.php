<?php

namespace Tests\Feature;

use App\Support\FounderPricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Recherche 150 (29/11) : la page « Comment on travaille », validée par le cerveau ; elle remplace « Méthode et protocole ». */
class HowWeWorkTest extends TestCase
{
    use RefreshDatabase;

    private const FORMULA = 'À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.';

    private function text(string $html): string
    {
        $main = substr($html, strpos($html, '<main'), strpos($html, '</main>') - strpos($html, '<main'));

        return str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($main), ENT_QUOTES, 'UTF-8'));
    }

    public function test_the_six_steps_each_say_what_the_client_receives_and_how_long_it_takes(): void
    {
        $html = (string) $this->get('/comment-on-travaille')->assertOk()->getContent();

        $this->assertStringContainsString('<title>Comment on travaille : six étapes, des délais écrits | ÉMET Analytics</title>', $html);
        $this->assertSame(6, substr_count($html, 'class="how-step"'));
        $this->assertSame(6, substr_count($html, '<h4>Ce que vous recevez</h4>'));
        $this->assertSame(6, substr_count($html, '<span>Durée</span>'));
        foreach (['Diagnostic : comprendre avant de proposer', 'Cadrage écrit : fixer ce qui sera construit', 'Essai : voir avant de construire', 'Réalisation : construire, tester, relire', 'Mise en production : la remise', 'Maintenance : à votre rythme'] as $step) {
            $this->assertStringContainsString($step, $html);
        }
        $this->assertStringNotContainsString('Prototype', $html);
    }

    public function test_prices_and_delays_match_the_pricing_grid(): void
    {
        $page = $this->text((string) $this->get('/comment-on-travaille')->getContent());
        $pricing = $this->text((string) $this->get('/tarifs')->getContent());
        $founder = FounderPricing::data()['current']['price_label'].' €';

        foreach (['de 399 à 790 €', $founder, 'à partir de 4 290 €', 'à partir de 7 490 €', '5 à 7 jours après validation écrite du périmètre', '7 à 15 jours après validation écrite du périmètre', '3 à 5 semaines après le cadrage d’architecture', 'une démonstration toutes les 2 semaines', 'de 14 490 à 23 490 €', '199 €', '799 €', '100 € par mois', '490 € par mois', 'En 1 à 2 semaines', 'Sous 48 h ouvrées après réception des éléments'] as $fact) {
            $this->assertStringContainsString(mb_strtolower($fact), mb_strtolower($pricing), 'grille : '.$fact);
            $this->assertStringContainsString(mb_strtolower(str_replace(['En 1 à 2 semaines', 'Sous 48 h'], ['1 à 2 semaines', 'sous 48 h'], $fact)), mb_strtolower($page), 'page : '.$fact);
        }
    }

    public function test_the_page_keeps_our_rules(): void
    {
        $page = $this->text((string) $this->get('/comment-on-travaille')->getContent());

        $this->assertGreaterThanOrEqual(3, substr_count($page, self::FORMULA));
        $this->assertStringContainsString('Votre première question reçoit une réponse écrite sans frais', $page);
        $this->assertStringContainsString('Une sauvegarde et un retour arrière sont prêts avant chaque mise en service.', $page);
        $this->assertStringContainsString('un contrôleur indépendant le relit', $page);
        $this->assertStringContainsString('Martha, en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026)', $page);
        $this->assertStringContainsString('ORVAN, qui tourne depuis juin 2026', $page);
        $this->assertStringContainsString('plateforme agréée par l’administration fiscale', $page);
        $this->assertSame(8, substr_count((string) $this->get('/comment-on-travaille')->getContent(), '<details class="how-faq-item">'));
        foreach (['/propriétaire du code/iu', '/\bcertifi/iu', '/\ble seul\b/iu', '/\ble meilleur\b/iu', '/autonomie totale/iu', '/Martha est finie/iu', '/\bpas encore\b/iu', '/vrais? clients/iu', '/plus puissant/iu'] as $forbidden) {
            $this->assertDoesNotMatchRegularExpression($forbidden, $page);
        }
        $this->assertStringNotContainsString('<script', substr((string) $this->get('/comment-on-travaille')->getContent(), strpos((string) $this->get('/comment-on-travaille')->getContent(), '<main')));
    }

    public function test_the_old_method_page_redirects_and_links_point_to_the_new_page(): void
    {
        $this->seed();
        $this->get('/methode-et-protocole')->assertStatus(301)->assertRedirect('/comment-on-travaille');

        $new = 'href="'.route('pages.method').'"';
        $this->assertStringEndsWith('/comment-on-travaille', route('pages.method'));
        $this->get('/')->assertSee($new, false)->assertSee('>Comment on travaille</a>', false);
        $this->get('/tarifs')->assertSee($new, false);
        $this->assertStringContainsString('<loc>'.route('pages.method').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
        $this->assertStringNotContainsString('methode-et-protocole', (string) $this->get('/sitemap.xml')->getContent());
    }
}
