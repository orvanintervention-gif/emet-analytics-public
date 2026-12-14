<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Lot 2 (29/11) : la grille du fichier 15 validée par Sasha, la page /tarifs (plan 146, partie 11.D) et sa cohérence.
 */
class PricingPageTest extends TestCase
{
    use RefreshDatabase;

    private function mainText(string $url): string
    {
        $html = (string) $this->get($url)->assertOk()->getContent();
        $main = substr($html, strpos($html, '<main'), strpos($html, '</main>') - strpos($html, '<main'));

        return str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($main), ENT_QUOTES, 'UTF-8'));
    }

    public function test_the_pricing_page_shows_four_tiers_two_doors_and_the_simulator(): void
    {
        $text = $this->mainText('/tarifs');

        foreach (['de 399 à 790 €', '2 190 €', '4 290 €', '7 490 €', 'Diagnostic · 199 €', 'Cadrage d’architecture · 799 €', '490 €', '390 €', '1 290 €', '790 €', '590 €', '1 490 €', '100 € par mois', 'de 14 490 à 23 490 €'] as $price) {
            $this->assertStringContainsString($price, $text, $price);
        }

        $html = (string) $this->get('/tarifs')->getContent();
        $this->assertSame(4, substr_count($html, ' pricing-card"'));
        $this->assertStringContainsString('data-budget-simulator', $html);
        $this->assertStringContainsString('js/budget-simulator.js', $html);
        $this->assertStringContainsString('À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.', $text);
        $this->assertStringContainsString('7 à 15 jours après validation écrite du périmètre', $text);
    }

    public function test_the_pricing_page_never_says_ht_nor_promises_what_is_not_validated(): void
    {
        $text = $this->mainText('/tarifs');

        $this->assertStringContainsString('TVA non applicable, art. 293 B du CGI', $text);
        $this->assertDoesNotMatchRegularExpression('/\bHT\b|propriétaire du code|garantie de recette|crédit|déduit|certifi|Qualiopi|le moins cher du marché|le seul|le meilleur/iu', $text);
    }

    public function test_the_founder_price_is_the_same_everywhere(): void
    {
        $this->seed();

        foreach (['/', '/application-emet', '/tarifs', '/questions-frequentes', '/conditions-commerciales'] as $url) {
            $text = $this->mainText($url);
            $this->assertStringContainsString('2 190 €', $text, $url);
            $this->assertStringNotContainsString('2 490 €', $text, $url);
        }
    }

    public function test_the_founder_calendar_stays_below_the_pro_tier(): void
    {
        $prices = array_column(config('emet.founder_pricing.stages'), 'price');

        // Décision du cerveau (29/11) : 2 190, puis 2 690, 2 990, 3 290 et 3 490 €, aux mêmes dates.
        $this->assertSame([2190, 2690, 2990, 3290, 3490], $prices);
        $this->assertLessThan(4290, max($prices));
        $this->assertStringContainsString('Un devis Édition Fondateur émis avant le 29 novembre 2026 et non encore accepté est ramené à 2 190 €.', $this->mainText('/conditions-commerciales'));
        $this->assertStringContainsString('Version du 29 novembre 2026', $this->mainText('/conditions-commerciales'));
        $terms = $this->mainText('/conditions-commerciales');
        $this->assertStringContainsString('Passation IA de l’Édition Fondateur', $terms);
        $this->assertStringContainsString('sont sous sa responsabilité et sortent de la garantie corrective', $terms);
        $this->assertStringContainsString('sans promettre une autonomie totale', $terms);
    }

    public function test_the_pricing_page_is_reachable_and_listed(): void
    {
        $this->get('/')->assertSee('href="'.route('pages.pricing').'"', false);
        $this->assertStringContainsString('<loc>'.route('pages.pricing').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
        $this->get('/tarifs')->assertSee('<title>Tarifs : de l’outil à la plateforme, prix écrits | ÉMET Analytics</title>', false);
    }
}
