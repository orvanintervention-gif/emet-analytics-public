<?php

namespace Tests\Feature;

use App\Support\SprintApps;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

/**
 * Le sprint des 7 micro-applications : en ligne la veille au soir pour le clip, listées et indexées à midi le jour J.
 * Données fictives ; rien de ce que le visiteur saisit n'est gardé.
 */
class SprintAppsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Date::setTestNow();
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    private function at(string $moment): void
    {
        Date::setTestNow($moment);
        CarbonImmutable::setTestNow(CarbonImmutable::parse($moment, 'Europe/Paris'));
    }

    public function test_all_sprint_urls_redirect_temporarily_and_never_appear_in_sitemap(): void
    {
        foreach (['2026-12-02 11:59:00', '2026-12-02 12:00:00'] as $moment) {
            $this->at($moment);
            $this->assertStringNotContainsString('/lab/outils/', (string) $this->get('/sitemap.xml')->getContent());

            foreach ([...array_keys(SprintApps::all()), 'inconnue'] as $slug) {
                $this->get('/lab/outils/'.$slug)
                    ->assertStatus(302)
                    ->assertRedirect(route('projects.orvan.figures'))
                    ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
            }
        }
    }

    public function test_preserved_sprint_scripts_stay_safe(): void
    {
        foreach (array_keys(SprintApps::all()) as $slug) {
            $js = (string) file_get_contents(public_path('js/sprint-'.$slug.'.js'));
            $forbiddenList = ['innerHTML', 'outerHTML', 'insertAdjacentHTML', 'document.write', 'localStorage', 'sessionStorage', 'XMLHttpRequest', 'sendBeacon', 'eval('];
            if ($slug !== 'assistant-demande') {
                $forbiddenList[] = 'fetch(';
            }
            foreach ($forbiddenList as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $js, $slug.' : '.$forbidden);
            }
        }
    }
}
