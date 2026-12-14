<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Le duel des ressaisies et le diagnostic en 3 minutes (publics le 8/12), le widget des partenaires,
 * et la protection contre l'affichage du site dans un autre site.
 */
class DuelAndDiagnosticTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_the_duel_and_the_diagnostic_redirect_temporarily_and_stay_out_of_sitemap(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-08 11:59:00', 'Europe/Paris'));
        $this->get('/lab/duel')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
        $this->get('/lab/diagnostic')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
        $this->assertStringNotContainsString('/lab/', (string) $this->get('/sitemap.xml')->getContent());

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-08 12:00:00', 'Europe/Paris'));
        $this->get('/lab/duel')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
        $this->get('/lab/diagnostic')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
        $this->assertStringNotContainsString('/lab/', (string) $this->get('/sitemap.xml')->getContent());
    }

    public function test_the_preserved_duel_and_diagnostic_scripts_keep_nothing(): void
    {
        foreach (['js/lab-duel.js', 'js/lab-diagnostic.js'] as $file) {
            $js = (string) file_get_contents(public_path($file));
            foreach (['innerHTML', 'localStorage', 'sessionStorage', 'fetch(', 'XMLHttpRequest', 'sendBeacon'] as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $js, $file.' : '.$forbidden);
            }
        }
        $this->assertStringContainsString('manualTime <= 3600', (string) file_get_contents(public_path('js/lab-duel.js')));
    }

    public function test_the_widget_sets_no_cookie_and_may_be_embedded_while_the_site_may_not(): void
    {
        $widget = $this->get('/widget/diagnostic')->assertOk();
        $this->assertSame([], $widget->headers->getCookies());
        $this->assertStringContainsString('frame-ancestors *', (string) $widget->headers->get('Content-Security-Policy'));
        $this->assertFalse($widget->headers->has('X-Frame-Options'));
        $widget->assertSee('Aucune donnée n’est recueillie par ce diagnostic.')->assertSee('utm_source=widget', false)
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false);

        foreach (['/', '/orvan-en-chiffres', '/gestion/connexion'] as $url) {
            $this->assertSame('SAMEORIGIN', $this->get($url)->headers->get('X-Frame-Options'), $url);
        }
    }
}
