<?php

namespace Tests\Feature;

use App\Support\PlayablePages;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Les pages « jouables » : un scénario unique par page, jamais de texte dupliqué (règle de Google), une mini-démo chacune. */
class PlayablePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_every_page_has_its_own_scenario_and_no_duplicated_text(): void
    {
        $pages = PlayablePages::all();
        foreach (['title', 'meta_description', 'answer', 'rule', 'enough', 'real_world'] as $field) {
            $values = array_column($pages, $field);
            $this->assertSame(count($values), count(array_unique($values)), $field);
        }

        foreach ($pages as $slug => $page) {
            $html = (string) $this->get('/exemples/'.$slug)->assertOk()->getContent();
            $this->assertStringContainsString('data-playable-demo="'.$slug.'"', $html, $slug);
            $this->assertStringContainsString($page['rule'], html_entity_decode($html, ENT_QUOTES, 'UTF-8'), $slug);
            $this->assertStringContainsString('href="https://github.com/orvanintervention-gif/preuves-techniques"', $html, $slug);
            $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $html, $slug);
        }
        $sitemap = (string) $this->get('/sitemap.xml')->getContent();
        foreach (array_keys(PlayablePages::published()) as $slug) {
            $this->assertStringContainsString('<loc>'.route('playables.show', $slug).'</loc>', $sitemap, $slug);
        }
        $this->get('/exemples/inconnu')->assertNotFound();
        $this->get('/')->assertSee('href="'.route('playables.index').'"', false);
    }

    public function test_hidden_pages_wait_for_their_monday(): void
    {
        \Illuminate\Support\Facades\DB::table('settings')->insert(['key' => 'public_indexable', 'value' => json_encode(true), 'is_public' => true, 'created_at' => now(), 'updated_at' => now()]);
        \Illuminate\Support\Facades\View::share('siteSettings', app(\App\Support\PublicSettings::class)->all());
        $this->assertCount(30, PlayablePages::all());
        $waves = array_count_values(array_map(fn ($page) => $page['releases_at'] ?? 'déjà publiée', PlayablePages::all()));
        $this->assertSame(['déjà publiée' => 6, '2026-12-07 06:00:00' => 8, '2026-12-14 06:00:00' => 8, '2026-12-21 06:00:00' => 8], $waves);

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-07 05:59:00', 'Europe/Paris'));
        $this->assertCount(6, PlayablePages::published());
        $hidden = 'demande-incomplete-la-bonne-question';
        $this->get('/exemples/'.$hidden)->assertOk()->assertSee('<meta name="robots" content="noindex,nofollow">', false);
        $this->get('/exemples')->assertDontSee(route('playables.show', $hidden), false);
        $this->get('/sitemap.xml')->assertDontSee(route('playables.show', $hidden), false);
        $this->get('/exemples/tarif-par-zone-et-urgence')->assertSee('<meta name="robots" content="index,follow">', false)->assertDontSee(route('playables.show', $hidden), false);

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-07 06:00:00', 'Europe/Paris'));
        $this->assertCount(14, PlayablePages::published());
        $this->get('/exemples/'.$hidden)->assertSee('<meta name="robots" content="index,follow">', false);
        $this->get('/exemples')->assertSee(route('playables.show', $hidden), false);
        $this->get('/sitemap.xml')->assertSee(route('playables.show', $hidden), false);
        $this->get('/exemples/tarif-par-zone-et-urgence')->assertSee('Dans la même famille', false)->assertSee('href="'.route('playables.show', $hidden).'"', false);

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-21 06:00:00', 'Europe/Paris'));
        $this->assertCount(30, PlayablePages::published());
    }

    public function test_the_related_link_never_links_to_the_disabled_lab(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01 20:00:00', 'Europe/Paris'));
        $before = (string) $this->get('/exemples/remise-sans-perdre-sa-marge')
            ->assertSee('href="'.route('projects.orvan.figures').'"', false)
            ->getContent();
        $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $before);

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-02 12:00:00', 'Europe/Paris'));
        $after = (string) $this->get('/exemples/remise-sans-perdre-sa-marge')
            ->assertSee('href="'.route('projects.orvan.figures').'"', false)
            ->getContent();
        $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $after);
    }

    public function test_the_demos_keep_nothing_and_inject_nothing(): void
    {
        $js = (string) file_get_contents(public_path('js/playable-demos.js'));
        foreach (['innerHTML', 'localStorage', 'sessionStorage', 'fetch(', 'XMLHttpRequest', 'sendBeacon'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $js, $forbidden);
        }
        foreach (array_keys(PlayablePages::all()) as $slug) {
            $this->assertStringContainsString("'".$slug."'", $js, $slug);
        }
    }
}
