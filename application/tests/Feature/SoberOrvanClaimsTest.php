<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Sobriété (26/11) : ORVAN est présenté comme « la plateforme de services construite et qui tourne en ligne ».
 * Aucune page publique ne laisse croire à une grosse clientèle.
 */
class SoberOrvanClaimsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_present_orvan_soberly(): void
    {
        $this->seed();

        foreach (['/', '/realisations', '/orvan', '/qui-sommes-nous', '/lab'] as $url) {
            $response = $this->get($url);
            if ($response->isRedirect()) {
                $response = $this->get($response->headers->get('Location'));
            }
            $text = html_entity_decode(strip_tags((string) $response->assertOk()->getContent()), ENT_QUOTES, 'UTF-8');

            $this->assertDoesNotMatchRegularExpression('/vrais? clients|clients? réels|des centaines|des milliers de clients|témoignages?|ils nous font confiance|en activité|(?<!mise )en production(?! depuis septembre 2026 \(dernière mise en ligne le 15\/12\/2026\))/iu', $text, $url);
        }

        $this->get('/')->assertSee('la plateforme de services que nous avons construite et qui tourne en ligne');
        $this->get('/qui-sommes-nous')->assertSee('la plateforme de services que j’ai construite et qui tourne en ligne');
    }
}
