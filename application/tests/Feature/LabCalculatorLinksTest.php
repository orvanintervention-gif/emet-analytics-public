<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Retrait du Lab (30/11/2026) : /lab et /lab/calculateur sont absents du sitemap et redirigent en 302 vers /orvan-en-chiffres. */
class LabCalculatorLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_sitemap_excludes_all_lab_urls(): void
    {
        $xml = (string) $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringNotContainsString('/lab', $xml);
        $this->assertStringContainsString('<loc>'.route('projects.orvan.figures').'</loc>', $xml);
    }

    public function test_home_links_to_public_proofs_and_calculator_redirects_temporarily(): void
    {
        $home = (string) $this->get('/')->assertOk()->getContent();
        $this->assertDoesNotMatchRegularExpression('~href="[^"]*/lab(?:/|"|\?|#)~i', $home);
        $this->assertStringContainsString('https://orvan-intervention.fr/', $home);
        $this->assertStringContainsString('https://github.com/orvanintervention-gif/preuves-techniques', $home);

        $this->get('/lab')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
        $this->get('/lab/calculateur')->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
    }
}
