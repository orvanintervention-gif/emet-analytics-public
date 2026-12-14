<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Orvalead dans le portfolio (14/12/2026). Décisions du cerveau : code privé (pas de lien de démo), aucun nom de
 * fournisseur de données ni de l'ancien client, chiffres et durée de CHIFFRES_VERIFIES.md (section Orvalead).
 */
class OrvaleadPortfolioTest extends TestCase
{
    use RefreshDatabase;

    private const IMAGES = ['orvalead-leads-du-jour', 'orvalead-discussion-confirmation', 'orvalead-fiche-lead-sources', 'orvalead-controle-avant-export', 'orvalead-journal-mouvements', 'orvalead-mobile'];

    private function page(): string
    {
        return str_replace("\u{00A0}", ' ', html_entity_decode((string) $this->get('/realisations/orvalead')->assertOk()->getContent(), ENT_QUOTES, 'UTF-8'));
    }

    public function test_the_orvalead_page_answers_and_presents_the_tool_with_its_key_texts(): void
    {
        $html = $this->page();

        $this->assertStringContainsString('<title>Orvalead, l’outil de prospection B2B construit par ÉMET | ÉMET Analytics</title>', $html);
        foreach ([
            'Outil de prospection B2B · construit par ÉMET · code privé',
            'L’IA propose, l’humain confirme',
            'vérifie qui les dirige au registre officiel',
            'Le code d’Orvalead n’est pas publié et l’outil n’a pas de démonstration publique.',
            'données entièrement fictives',
            'nous ne publions jamais leurs coordonnées réelles',
            '54 000',
            '10 700',
            '>401<',
            '120 tests de l’interface, 18 parcours dans un vrai navigateur et 263 tests du moteur.',
            'comptage du 14/12/2026',
        ] as $expected) {
            $this->assertStringContainsString($expected, $html, $expected);
        }
    }

    public function test_every_capture_is_shown_with_its_size_and_text_and_exists_with_a_reasonable_weight(): void
    {
        $html = $this->page();

        foreach (self::IMAGES as $name) {
            $this->assertStringContainsString('images/'.$name.'.webp', $html, $name);
            $path = public_path('images/'.$name.'.webp');
            $this->assertFileExists($path);
            $this->assertLessThan(200 * 1024, filesize($path), $name);
        }
        $main = substr($html, strpos($html, '<main'), strpos($html, '</main>') - strpos($html, '<main'));
        $this->assertSame(6, preg_match_all('/<img\b/u', $main));
        $this->assertSame(0, preg_match('/<img(?![^>]*\balt="[^"]{20,}")[^>]*>/u', $main), 'chaque capture a un texte alternatif');
        $this->assertSame(0, preg_match('/<img(?![^>]*\bwidth=)[^>]*>/u', $main), 'chaque capture déclare sa taille');
    }

    public function test_no_private_name_no_hiring_test_and_no_public_demo_link(): void
    {
        $this->seed();
        $forbidden = '/sk-[A-Za-z0-9_-]{16,}|AIza[0-9A-Za-z_-]{20,}/u';

        foreach (['/realisations/orvalead', '/realisations', '/sitemap.xml'] as $url) {
            $html = html_entity_decode((string) $this->get($url)->assertOk()->getContent(), ENT_QUOTES, 'UTF-8');
            $this->assertDoesNotMatchRegularExpression($forbidden, $html, $url);
            $this->assertDoesNotMatchRegularExpression('/Qualiopi|€\s*HT\b/u', $html, $url);
        }
        foreach ([resource_path('views/site/orvalead.blade.php'), resource_path('views/site/projects.blade.php'), app_path('Services/EmetAssistant.php')] as $file) {
            $this->assertDoesNotMatchRegularExpression($forbidden, (string) file_get_contents($file), $file);
        }

        $html = $this->page();
        $this->assertStringNotContainsString('orvalead.orvan-intervention.fr', $html);
        $this->assertDoesNotMatchRegularExpression('/mode=demo|:4180|github\.com\/[^"]*orvalead/iu', $html);
    }

    public function test_orvalead_is_listed_in_the_portfolio_and_the_sitemap(): void
    {
        $this->seed();

        $projects = html_entity_decode((string) $this->get('/realisations')->assertOk()->getContent(), ENT_QUOTES, 'UTF-8');
        $this->assertStringContainsString('<title>Réalisations : ORVAN, Martha et Orvalead | ÉMET Analytics</title>', $projects);
        $this->assertStringContainsString('href="'.route('projects.orvalead').'"', $projects);
        $this->assertStringContainsString('Outil privé · code non publié', $projects);

        $this->assertStringContainsString('<loc>'.route('projects.orvalead').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
        $this->get('/realisations/orvalead')->assertSee('class="nav-link active" href="'.route('projects.index').'"', false);
    }
}
