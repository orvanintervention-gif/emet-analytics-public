<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Retrait du Lab (30/11/2026) : les anciennes URLs d'aperçu du Lab redirigent en 302 vers /orvan-en-chiffres
 * sans enregistrer de demande. Le code d'enregistrement reste conservé dans le dépôt pour la refonte future.
 */
class LabPreviewRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_lab_demo_and_preview_urls_redirect_temporarily_without_creating_leads(): void
    {
        foreach (['/lab/demande-avec-prix', '/lab/devis', '/lab/planning', '/lab/a-vos-couleurs'] as $path) {
            $this->get($path)
                ->assertStatus(302)
                ->assertRedirect(route('projects.orvan.figures'))
                ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }

        $this->post('/lab/a-vos-couleurs', ['demo' => 'devis', 'name' => 'Camille Exemple', 'email' => 'camille@exemple.test'])
            ->assertStatus(302)
            ->assertRedirect(route('projects.orvan.figures'));

        $this->assertSame(0, Lead::query()->count());
        $this->assertSame(0, DB::table('outbound_notifications')->count());
    }

    public function test_the_preview_thanks_page_remains_accessible(): void
    {
        $this->get(route('requests.thanks', ['type' => 'apercu']))
            ->assertOk()
            ->assertSee('Votre demande d’aperçu est enregistrée.');
    }
}
