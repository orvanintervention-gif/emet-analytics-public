<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Lot 3 (29/11) : les pages « besoin » (sans montant), la passation IA et la grille vide du banc d'essai.
 */
class NeedAndComparisonPagesTest extends TestCase
{
    use RefreshDatabase;

    private const FORMULA = 'À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.';

    private function mainText(string $url): string
    {
        $html = (string) $this->get($url)->assertOk()->getContent();
        $main = substr($html, strpos($html, '<main'), strpos($html, '</main>') - strpos($html, '<main'));

        return str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($main), ENT_QUOTES, 'UTF-8'));
    }

    public function test_need_pages_lead_to_public_proofs_without_any_amount_or_lab_link(): void
    {
        foreach ([
            '/de-la-demande-au-devis' => ['https://orvan-intervention.fr/', route('projects.orvan.figures')],
            '/planning-interventions-sans-conflit' => [route('projects.orvan.figures'), 'https://github.com/orvanintervention-gif/preuves-techniques'],
        ] as $url => $expectedLinks) {
            $html = (string) $this->get($url)->assertOk()->getContent();
            foreach ($expectedLinks as $link) {
                $this->assertStringContainsString('href="'.$link.'"', $html, $url);
            }
            $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $html, $url);
            $text = $this->mainText($url);
            $this->assertStringNotContainsString('Lab', $text, $url);
            $this->assertDoesNotMatchRegularExpression('/\d\s*€/u', $text, $url);
            $this->assertStringContainsString('7 à 15 jours après validation écrite du périmètre', $text, $url);
            $this->assertStringContainsString(self::FORMULA, $text, $url);
            $this->assertStringContainsString('<loc>'.url($url).'</loc>', (string) $this->get('/sitemap.xml')->getContent());
        }
    }

    public function test_the_founder_offer_explains_the_ai_handover_without_promising_full_autonomy(): void
    {
        $text = $this->mainText('/application-emet');

        $this->assertStringContainsString('on ne vous rend pas dépendant.', $text);
        $this->assertStringContainsString('La passation IA, incluse dans l’Édition Fondateur', $text);
        $this->assertStringContainsString('nous ne promettons pas une autonomie totale', $text);
        $this->assertStringContainsString(self::FORMULA, $text);
        $this->assertStringContainsString('Qu’est-ce que la passation IA ?', $this->mainText('/questions-frequentes'));
        $this->assertStringContainsString('La passation IA', $this->mainText('/autonomie'));
    }

    public function test_the_comparison_grid_is_empty_and_names_no_competitor(): void
    {
        $html = (string) $this->get('/comparatif')->assertOk()->getContent();
        $text = $this->mainText('/comparatif');

        $this->assertSame(36, substr_count($html, '<td>À vérifier</td>'));
        foreach (['Démontré', 'Documenté', 'Annoncé', 'À vérifier', 'GESTE 1', 'GESTE 2', 'GESTE 3', 'bac à sable'] as $expected) {
            $this->assertStringContainsString($expected, $text);
        }
        $this->assertDoesNotMatchRegularExpression('/Odoo|HubSpot|Salesforce|Agentforce|Microsoft|Copilot|Notion|Zapier|\bMake\b|Axonaut|Sellsy|Pennylane|plus puissant qu|le meilleur|le seul\b/iu', $text);
        $this->assertStringContainsString('<loc>'.route('pages.comparison').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
    }
}
