<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Fichier 141, point 4 : la page des aides ne promet rien, cite une source pour chaque aide et mène d'abord aux preuves ORVAN. */
class DigitalAidsTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_aid_has_a_source_and_nothing_is_promised(): void
    {
        $html = (string) $this->get('/aides-numerique')->assertOk()->getContent();

        $this->assertStringContainsString('<title>Aides au numérique en 2026 : ce qui existe | ÉMET Analytics</title>', $html);
        $this->assertStringContainsString('Nous ne garantissons aucune aide.', $html);
        $this->assertStringContainsString('Relevé le 28 novembre 2026', $html);
        $this->assertSame(11, substr_count($html, 'class="content-card digital-aid"'));
        $this->assertSame(11, substr_count($html, 'class="digital-aid-sources">Source :'));
        $this->assertStringContainsString('href="https://www.francenum.gouv.fr/aides-financieres"', $html);
        // ORVAN en chiffres d'abord : c'est la première preuve, avant toute aide.
        $this->assertLessThan(strpos($html, 'digital-aid-sources'), strpos($html, 'href="'.route('projects.orvan.figures').'"'));
        $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $html);
    }

    public function test_the_page_never_overpromises_nor_limits_itself(): void
    {
        $html = (string) $this->get('/aides-numerique')->getContent();
        $main = html_entity_decode(strip_tags(substr($html, strpos($html, '<main'), strpos($html, '</main>') - strpos($html, '<main'))), ENT_QUOTES, 'UTF-8');

        foreach (['/certifi/iu', '/gratuit grâce/iu', '/financé à \d+ ?% par la Région pour votre/iu', '/\bHT\b/u', '/dans le Var/iu', '/uniquement/iu', '/garanti(?!ssons aucune)/iu'] as $forbidden) {
            $this->assertDoesNotMatchRegularExpression($forbidden, $main);
        }
    }

    public function test_the_page_is_linked_from_every_page_and_listed_in_the_sitemap(): void
    {
        $this->get('/')->assertOk()->assertSee('href="'.route('pages.digital-aids').'"', false);
        $this->assertStringContainsString('<loc>'.route('pages.digital-aids').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
    }
}
