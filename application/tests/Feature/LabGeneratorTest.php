<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Retrait du Lab (30/11/2026) : /lab/a-vos-couleurs redirige temporairement (302) vers /orvan-en-chiffres,
 * n'apparaît plus dans le sitemap, et le code du générateur reste conservé et sain dans le dépôt.
 */
class LabGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_generator_url_redirects_temporarily_and_is_excluded_from_sitemap(): void
    {
        $this->get('/lab/a-vos-couleurs')
            ->assertStatus(302)
            ->assertRedirect(route('projects.orvan.figures'))
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->assertStringNotContainsString('/lab/a-vos-couleurs', (string) $this->get('/sitemap.xml')->getContent());
    }

    public function test_preserved_generator_and_studio_scripts_keep_security_guardrails(): void
    {
        foreach (['js/lab-generator.js', 'js/lab-martha-studio.js'] as $file) {
            $js = (string) file_get_contents(public_path($file));
            foreach (['innerHTML', 'outerHTML', 'insertAdjacentHTML', 'document.write', 'localStorage', 'sessionStorage', 'fetch(', 'XMLHttpRequest', 'sendBeacon', 'eval(', 'replaceState', 'pushState'] as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $js, $file.' : '.$forbidden);
            }
        }

        $genJs = (string) file_get_contents(public_path('js/lab-generator.js'));
        $this->assertStringContainsString('textContent', $genJs);
        $this->assertStringContainsString('normalizeHexColor', $genJs);
        $this->assertStringContainsString("normalize('NFKC')", $genJs);
        $this->assertStringContainsString("canvas.toDataURL('image/png')", $genJs);
        $this->assertStringNotContainsString("params.set('logo'", $genJs);
    }
}
