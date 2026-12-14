<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Plan 119 (partie 14) : « ORVAN en chiffres » ne montre que des chiffres vérifiables sur le site public d'ORVAN. */
class OrvanFiguresTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_shows_only_checkable_figures_each_with_its_source(): void
    {
        $html = (string) $this->get('/orvan-en-chiffres')->assertOk()->getContent();

        $this->assertStringContainsString('<title>ORVAN en chiffres : des chiffres vérifiables | ÉMET Analytics</title>', $html);
        $this->assertStringContainsString('la plateforme de services que nous avons construite et qui tourne en ligne', $html);
        $this->assertSame(6, substr_count($html, 'class="content-card orvan-figure"'));
        $this->assertSame(6, substr_count($html, 'class="orvan-figure-check">À vérifier sur <a href="https://orvan-intervention.fr/'));
        $this->assertStringContainsString('href="https://orvan-intervention.fr/" target="_blank" rel="noopener">Voir le site d’ORVAN', $html);
        $this->assertStringContainsString('ce ne sont que des exemples.', $html);
        $this->assertStringContainsString('Chiffres relevés sur le site public d’ORVAN le 27 novembre 2026.', $html);
    }

    public function test_the_build_figures_come_from_the_verified_sheet_each_with_its_date_and_the_mandatory_formula(): void
    {
        $html = html_entity_decode((string) $this->get('/orvan-en-chiffres')->assertOk()->getContent(), ENT_QUOTES, 'UTF-8');

        $this->assertSame(6, substr_count($html, 'class="content-card orvan-figure orvan-figure-build"'));
        foreach (["41\u{00a0}500", 'lignes de code d’application (environ)', 'Comptage du 14/12/2026', "1\u{00a0}056", '>tests automatiques<', "Plus de 1\u{00a0}000 tests automatiques", "24\u{00a0}000", 'lignes de tests (environ)', "5\u{00a0}jours", 'pour valider les premiers modules', 'Le plan d’architecture date du 30/07/2026. Les premiers modules ont été validés du 31/07 au 04/08/2026.', '>09/08<', 'ORVAN tourne depuis juin 2026. Sa version actuelle a remplacé l’ancienne le 09/08/2026, puis ses nouvelles pages publiques ont été mises en ligne le 08/10/2026.', 'Modules validés du 31/07 au 04/08/2026', 'Méthode en place au 29/11/2026', 'fondateur, avec sa machine d’agents IA'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
        $this->assertStringContainsString('<p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>', $html);
        $this->assertStringContainsString('Sécurité du site ÉMET : A+ chez Mozilla Observatory (12 tests réussis sur 12, vérifié le 30/11/2026)', $html);
        $this->assertStringContainsString('href="https://developer.mozilla.org/en-US/observatory/analyze?host=emet-analytics.com" target="_blank" rel="noopener"', $html);
    }

    public function test_the_page_shows_no_weakness_no_revenue_and_no_security_detail(): void
    {
        $main = (string) $this->get('/orvan-en-chiffres')->getContent();
        $main = html_entity_decode(strip_tags(substr($main, strpos($main, '<main'), strpos($main, '</main>') - strpos($main, '<main'))), ENT_QUOTES, 'UTF-8');

        foreach (['/chiffre d.affaires/iu', '/\bignorés?\b/iu', '/\béchecs?\b/iu', '/\bin_progress\b/iu', '/\bpas fini/iu', '/\bdette\b/iu', '/\bsecret/iu', '/\bfaille/iu', '/\bclés?\b/iu', '/\bActionBus\b/u', '/\bWallester\b/iu', '/sans équipe de développement/iu', '/\ble seul\b/iu', '/\ble meilleur\b/iu', '/application complète/iu', '/\bpropriétaire du code\b/iu'] as $forbidden) {
            $this->assertDoesNotMatchRegularExpression($forbidden, $main);
        }
    }

    public function test_the_page_claims_no_clients_reviews_or_unverifiable_activity(): void
    {
        $main = (string) $this->get('/orvan-en-chiffres')->getContent();
        $main = html_entity_decode(strip_tags(substr($main, strpos($main, '<main'), strpos($main, '</main>') - strpos($main, '<main'))), ENT_QUOTES, 'UTF-8');

        foreach (['/\bclients satisfaits\b/iu', '/\bcertifi/iu', '/\bmissions réalisées\b/iu', '/\bprix calculés\b/iu', '/\bvrais clients\b/iu', '/\bcentaines\b/iu', '/\btémoignage/iu', '/\bnote moyenne\b/iu', '/\b\d+ avis\b/iu', '/\bsamedi\b/iu'] as $forbidden) {
            $this->assertDoesNotMatchRegularExpression($forbidden, $main);
        }
    }

    /** Décision du cerveau (14/12/2026, CHIFFRES_VERIFIES.md) : ~41 500 lignes de code, ~24 000 lignes de tests, 1 056 tests
     *  (« plus de 1 000 »). Les anciens chiffres (48 500, 43 000, 1 180, 1 198) et le nombre de domaines ou modules (16, 17) ne reviennent plus. */
    public function test_orvan_figures_are_the_verified_ones_everywhere_and_old_figures_are_gone(): void
    {
        $this->seed();
        $old = '/48[\s\x{00A0}\x{202F}.]?500|43[\s\x{00A0}\x{202F}.]?000 lignes|1[\s\x{00A0}\x{202F}.]?(180|198)\b|\b(16|17|seize|dix-sept)\s+(modules|domaines)|domaines? métier|seize premiers|dix-septième|bilan du 28\/11/iu';
        foreach (['/', '/orvan-en-chiffres', '/realisations', '/realisations/orvan-intervention', '/qui-sommes-nous', '/planning-interventions-sans-conflit', '/de-la-demande-au-devis', '/martha', '/tarifs'] as $url) {
            $html = html_entity_decode((string) $this->get($url)->assertOk()->getContent(), ENT_QUOTES, 'UTF-8');
            $this->assertDoesNotMatchRegularExpression($old, $html, $url);
        }
        foreach ([...glob(resource_path('views/site/*.blade.php')), ...glob(resource_path('views/site/*/*.blade.php')), ...glob(resource_path('views/site/*/*/*.blade.php')), ...glob(app_path('Support/*.php')), app_path('Services/EmetAssistant.php'), app_path('Http/Controllers/SiteController.php')] as $file) {
            $this->assertDoesNotMatchRegularExpression($old, html_entity_decode((string) file_get_contents($file), ENT_QUOTES, 'UTF-8'), $file);
        }

        $home = str_replace("\u{00A0}", ' ', html_entity_decode((string) $this->get('/')->getContent(), ENT_QUOTES, 'UTF-8'));
        $this->assertStringContainsString('plus de 1 000 tests automatiques · environ 41 500 lignes', strip_tags($home));
        $this->assertStringContainsString('ORVAN : comptage du 14/12/2026', $home);
        $about = html_entity_decode((string) $this->get('/qui-sommes-nous')->getContent(), ENT_QUOTES, 'UTF-8');
        $this->assertStringContainsString('Au comptage du 14/12/2026, son code compte environ 41 500 lignes, et plus de 1 000 tests automatiques vérifient l’ensemble', $about);
        $assistant = (string) file_get_contents(app_path('Services/EmetAssistant.php'));
        $this->assertStringContainsString('environ 41 500 lignes de code et plus de 1 000 tests automatiques', $assistant);
    }

    public function test_the_page_is_linked_from_orvan_and_listed_in_the_sitemap(): void
    {
        $this->seed();
        $this->get(route('projects.show', 'orvan-intervention'))->assertOk()->assertSee('href="'.route('projects.orvan.figures').'"', false);
        $this->assertStringContainsString('<loc>'.route('projects.orvan.figures').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
    }
}
