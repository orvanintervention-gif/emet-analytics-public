<?php

namespace Tests\Feature;

use App\Support\DigitalAids;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Le simulateur d'aides : caché jusqu'au 14/12 à midi, jamais de promesse d'éligibilité, chaque aide avec sa source. */
class AidsSimulatorTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_the_simulator_is_hidden_until_noon_on_december_14(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-14 11:59:00', 'Europe/Paris'));
        $this->get('/aides-numerique/simulateur')->assertOk()->assertSee('<meta name="robots" content="noindex,nofollow">', false);
        $this->get('/aides-numerique')->assertDontSee('href="'.route('pages.digital-aids.simulator').'"', false);
        $this->assertStringNotContainsString('/aides-numerique/simulateur', (string) $this->get('/sitemap.xml')->getContent());

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-14 12:00:00', 'Europe/Paris'));
        $this->get('/aides-numerique')->assertSee('href="'.route('pages.digital-aids.simulator').'"', false);
        $this->assertStringContainsString('<loc>'.route('pages.digital-aids.simulator').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
    }

    public function test_the_simulator_never_promises_and_every_aid_keeps_its_source(): void
    {
        $html = (string) $this->get('/aides-numerique/simulateur')->getContent();
        $this->assertStringContainsString('Ce simulateur ne dit pas si vous êtes éligible : seul l’organisme décide.', $html);
        $this->assertDoesNotMatchRegularExpression('/vous êtes éligible(?! : seul)|garanti(?!ssons)/iu', strip_tags($html));

        foreach (DigitalAids::all() as $aid) {
            $this->assertNotEmpty($aid['sources'], $aid['name']);
            $this->assertArrayHasKey('max_employees', $aid);
        }
        $js = (string) file_get_contents(public_path('js/aids-simulator.js'));
        foreach (['innerHTML', 'localStorage', 'fetch(', 'XMLHttpRequest', 'sendBeacon'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $js, $forbidden);
        }
    }
}
