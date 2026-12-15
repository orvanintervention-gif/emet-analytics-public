<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Audit qualité du 29/11 (lot 1) : les règles de la fiche 13 et des décisions du cerveau, vérifiées sur les pages publiques.
 */
class SiteQualityAuditTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/', '/tarifs', '/application-emet', '/sur-mesure', '/immersion-emet', '/realisations', '/realisations/orvalead', '/martha', '/orvan-en-chiffres', '/questions-frequentes', '/conditions-commerciales', '/qui-sommes-nous', '/contact', '/autonomie', '/sasha-bellalou'];

    private const FORMULA = 'À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.';

    private function visibleText(string $url): string
    {
        $html = (string) $this->get($url)->assertOk()->getContent();
        $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);

        return html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8');
    }

    public function test_prices_say_vat_not_applicable_never_ht(): void
    {
        $this->seed();

        foreach (self::PAGES as $url) {
            $this->assertDoesNotMatchRegularExpression('/€\s*HT\b|\bHT\s*:|tarifs HT|prix HT/u', $this->visibleText($url), $url);
        }

        $this->assertStringContainsString('TVA non applicable, art. 293 B du CGI', $this->visibleText('/application-emet'));
    }

    public function test_the_delivery_time_always_comes_with_its_condition(): void
    {
        $this->seed();

        foreach (self::PAGES as $url) {
            $html = html_entity_decode((string) $this->get($url)->getContent(), ENT_QUOTES, 'UTF-8');
            preg_match_all('/7 à 15 jours(.{0,45})/u', $html, $matches);
            foreach ($matches[1] as $after) {
                $this->assertStringStartsWith(' après validation écrite du périmètre', $after, $url);
            }
        }
    }

    public function test_the_handover_formula_is_shown_and_ownership_is_never_promised(): void
    {
        $this->seed();

        $this->assertStringContainsString(self::FORMULA, $this->visibleText('/'));
        $this->assertStringContainsString(self::FORMULA, $this->visibleText('/application-emet'));

        foreach (self::PAGES as $url) {
            $text = $this->visibleText($url);
            $this->assertDoesNotMatchRegularExpression('/propriétaire du code|Notre offre arrive sur le marché|largement construit|Martha est finie|certifié|Qualiopi/iu', $text, $url);
        }
    }

    public function test_the_brand_is_written_with_its_accent_in_texts_and_titles(): void
    {
        $this->seed();

        foreach (self::PAGES as $url) {
            $html = (string) $this->get($url)->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $title);
            $this->assertStringContainsString('ÉMET', $title[1] ?? '', $url);
            $this->assertDoesNotMatchRegularExpression('/(?<!É)\bEMET\b/u', $this->visibleText($url), $url);
        }
    }

    public function test_the_home_page_shows_the_studio_positioning_with_dated_figures(): void
    {
        $this->seed();
        $text = $this->visibleText('/');

        $this->assertStringContainsString('STUDIO D’INGÉNIERIE LOGICIELLE IA-NATIVE', $text);
        $this->assertStringContainsString('4 105 tests automatiques · environ 299 000 lignes', str_replace("\u{00A0}", ' ', $text));
        $this->assertStringContainsString('En production depuis septembre 2026 (dernière mise en ligne le 15/12/2026), en développement actif', $text);
        $this->assertStringContainsString('elle tourne depuis juin 2026 ; sa version actuelle depuis le 09/08/2026', $text);
        $this->assertStringContainsString('ORVAN tourne depuis juin 2026 ; sa version actuelle depuis le 09/08/2026', $text);
        $this->assertStringNotContainsString('en ligne depuis le 08/10/2026', $text);
    }

    public function test_the_share_image_is_light_and_declared_with_its_size(): void
    {
        $path = public_path('images/emet-partage-2026.jpg');

        $this->assertFileExists($path);
        $this->assertLessThan(300 * 1024, filesize($path));
        $this->assertSame([1200, 630], array_slice(getimagesize($path), 0, 2));
        $this->get('/')->assertSee('images/emet-partage-2026.jpg')->assertSee('property="og:image:height" content="630"', false);
    }
}
