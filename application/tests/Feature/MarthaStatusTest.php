<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Règle du 29/11 : ne jamais mentir, mais ne jamais publier nos faiblesses techniques (lenteur, liste de manques, détails internes). */
class MarthaStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_martha_is_presented_with_a_true_and_positive_status(): void
    {
        $this->get('/martha')->assertOk()
            ->assertSee('Martha est en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026), en développement actif : de nouvelles fonctions arrivent chaque semaine.', false);
    }

    /** Première mise en production IONOS vérifiée le 06/09/2026 (journal de Martha) ; dernière mise en ligne le 15/12/2026 (CHIFFRES_VERIFIES.md, version 004027a). */
    public function test_the_production_date_of_martha_is_the_verified_one_everywhere(): void
    {
        $this->seed();
        $wrong = '/(production|mise en production) (depuis le |du )?(28|29)[\/ ](11|novembre)/iu';
        foreach (['/', '/martha', '/realisations', '/comment-on-travaille'] as $url) {
            $html = html_entity_decode((string) $this->get($url)->assertOk()->getContent(), ENT_QUOTES, 'UTF-8');
            $this->assertDoesNotMatchRegularExpression($wrong, $html, $url);
            $this->assertStringContainsString('production depuis septembre 2026', $html, $url);
        }
        foreach ([...glob(resource_path('views/site/*.blade.php')), ...glob(resource_path('views/site/*/*/*.blade.php')), app_path('Services/EmetAssistant.php'), app_path('Http/Controllers/SiteController.php')] as $file) {
            $this->assertDoesNotMatchRegularExpression($wrong, (string) file_get_contents($file), $file);
        }
    }

    /** Chiffres de Martha : seule source, CHIFFRES_VERIFIES.md (lignes au 13/12/2026, tests au 15/12/2026). Les anciens chiffres ne doivent plus revenir. */
    public function test_martha_figures_are_the_verified_ones_and_old_figures_are_gone(): void
    {
        $this->seed();
        $martha = str_replace("\u{00A0}", ' ', html_entity_decode((string) $this->get('/martha')->assertOk()->getContent(), ENT_QUOTES, 'UTF-8'));
        $this->assertStringContainsString('environ 299 000 lignes, tests compris : environ 133 000 pour le moteur', $martha);
        $this->assertStringContainsString('4 105 tests automatiques : 4 075 réussis, 30 ignorés, aucun échec', $martha);

        $old = '/104[\s\x{00A0}]?259|104[\s\x{00A0}]?000|3[\s\x{00A0}]?650 tests|3[\s\x{00A0}]?700 tests|200 modules|92 modules|en ligne depuis le 30\/11|production depuis le 28\/11/u';
        foreach (['/', '/martha', '/realisations', '/realisations/martha', '/tarifs', '/comment-on-travaille', '/orvan'] as $url) {
            $response = $this->get($url);
            if ($response->status() !== 200) {
                continue; // redirections (ex. /realisations/martha) : la page cible est vérifiée dans la liste.
            }
            $html = html_entity_decode((string) $response->getContent(), ENT_QUOTES, 'UTF-8');
            $this->assertDoesNotMatchRegularExpression($old, $html, $url);
        }
        foreach ([...glob(resource_path('views/site/*.blade.php')), ...glob(resource_path('views/site/*/*/*.blade.php')), app_path('Services/EmetAssistant.php'), app_path('Http/Controllers/SiteController.php')] as $file) {
            $this->assertDoesNotMatchRegularExpression($old, html_entity_decode((string) file_get_contents($file), ENT_QUOTES, 'UTF-8'), $file);
        }
    }

    public function test_no_public_page_lists_our_technical_weaknesses(): void
    {
        $forbidden = ['Ses limites', 'pas finie', 'ne fait pas encore', '13 secondes', 'ne sont pas encore conservés', 'le chat ne fait pas tout', 'connecteurs sont encore', 'autonomie avancée', 'sans équipe de développement'];
        foreach (['/', '/martha', '/realisations', '/application-emet', '/tarifs', '/qui-sommes-nous'] as $url) {
            $html = html_entity_decode((string) $this->get($url)->assertOk()->getContent(), ENT_QUOTES, 'UTF-8');
            foreach ($forbidden as $phrase) {
                $this->assertStringNotContainsString($phrase, $html, $url.' : '.$phrase);
            }
        }

        foreach (['project', 'projects', 'home', 'martha'] as $view) {
            $source = (string) file_get_contents(resource_path('views/site/'.$view.'.blade.php'));
            foreach ($forbidden as $phrase) {
                $this->assertStringNotContainsString($phrase, $source, $view.' : '.$phrase);
            }
        }

        $assistant = (string) file_get_contents(app_path('Services/EmetAssistant.php'));
        $this->assertStringNotContainsString('pas finie', $assistant);
        $this->assertStringNotContainsString('bac à sable', $assistant);
        $this->assertStringNotContainsString('autonomie avancée', $assistant);
    }
}
