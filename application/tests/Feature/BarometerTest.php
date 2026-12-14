<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Le baromètre « Anatomie d'une ressaisie », numéro 0 : chiffres publics cités avec leur source, aucune enquête inventée. */
class BarometerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_the_barometer_is_hidden_until_december_17_and_never_listed_in_the_lab(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-17 11:59:00', 'Europe/Paris'));
        $this->get('/barometre-ressaisie')->assertOk()->assertSee('<meta name="robots" content="noindex,nofollow">', false);
        $this->assertStringNotContainsString('barometre-ressaisie', (string) $this->get('/sitemap.xml')->getContent());

        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-17 12:00:00', 'Europe/Paris'));
        $this->assertStringContainsString('<loc>'.route('pages.barometer').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
        $this->get('/lab')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
    }

    public function test_every_public_figure_is_quoted_with_its_source_and_nothing_is_invented(): void
    {
        $html = html_entity_decode((string) $this->get('/barometre-ressaisie')->getContent(), ENT_QUOTES, 'UTF-8');

        $this->assertStringContainsString('https://www.entreprises.gouv.fr/espace-presse/barometre-france-num-2026-quatre-tpe-pme-sur-dix-utilisent-desormais-lintelligence', $html);
        $this->assertStringContainsString('Aucune enquête n’a été menée par ÉMET.', $html);
        $this->assertStringContainsString('https://www.francenum.gouv.fr/files/2026-09/Barom%C3%A8tre%20France%20Num%202026%20-%20Rapport.pdf', $html);
        $this->assertStringContainsString('« 39 % des TPE PME utilisent des solutions d’intelligence artificielle soit trois fois plus qu’en 2024 (+26 points). Ce taux est de 53 % pour les PME. »', $html);
        $this->assertStringContainsString('Rapport, page 53 · base : échantillon total, 9 655 répondants', $html);
        $this->assertStringContainsString('l’automatisation des tâches y est à 9 % (page 54)', $html);
        $this->assertStringNotContainsString('« 40 % des TPE PME', $html);
        $this->assertStringContainsString('Nous n’enregistrons aucune réponse de visiteurs', $html);
        $this->assertStringNotContainsString('Lab', strip_tags($html));
        $this->assertDoesNotMatchRegularExpression('/heures perdues par|vous perdez \d|notre enquête|nos répondants/iu', strip_tags($html));
    }
}
