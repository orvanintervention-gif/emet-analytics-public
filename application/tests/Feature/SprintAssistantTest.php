<?php

namespace Tests\Feature;

use App\Services\SprintRequestAnalyzer;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * Sprint, application 7 : l'IA réelle côté serveur, avec une limite par visiteur et un plafond par jour ;
 * les prix viennent du catalogue ; e-mails et numéros masqués ; simulation annoncée si l'IA n'est pas là.
 */
class SprintAssistantTest extends TestCase
{
    private function aiReply(array $payload): array
    {
        return ['status' => 'completed', 'output' => [['type' => 'message', 'role' => 'assistant', 'content' => [['type' => 'output_text', 'text' => json_encode($payload)]]]]];
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['emet.assistant.openai_api_key' => 'cle-de-test', 'emet.sprint_ai.enabled' => true, 'emet.sprint_ai.model' => 'modele-de-test', 'emet.sprint_ai.daily_limit' => 100]);
        RateLimiter::clear('sprint-ai-global:'.now('Europe/Paris')->toDateString());
    }

    public function test_sprint_assistant_routes_redirect_temporarily_while_lab_is_disabled(): void
    {
        $this->get('/lab/outils/assistant-demande')
            ->assertStatus(302)
            ->assertRedirect(route('projects.orvan.figures'))
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->postJson('/lab/outils/assistant-demande/analyse', ['text' => 'Bonjour, entretien à prévoir.'])
            ->assertStatus(302)
            ->assertRedirect(route('projects.orvan.figures'));
    }

    public function test_the_preserved_analyzer_service_masks_contacts_and_uses_catalogue_prices(): void
    {
        Http::fake(['api.openai.com/*' => Http::response($this->aiReply([
            'besoin' => 'Entretien', 'lieu' => 'Ville B', 'delai' => 'cette semaine', 'urgent' => false, 'manque' => [],
            'lignes' => [['code' => 'entretien', 'quantite' => 1], ['code' => 'main_oeuvre', 'quantite' => 99], ['code' => 'inconnu', 'quantite' => 1], ['code' => 'entretien', 'quantite' => 3]],
        ]))]);

        $result = app(SprintRequestAnalyzer::class)->analyze('Bonjour, entretien à prévoir, écrivez-moi à client@example.test ou au 06 12 34 56 78.', true);

        $this->assertSame('ia', $result['mode']);
        $this->assertCount(2, $result['lines']);
        $this->assertSame(1080, $result['total']);

        Http::assertSent(function (HttpRequest $request): bool {
            $sent = json_encode($request->data(), JSON_UNESCAPED_UNICODE);

            return str_contains($sent, '[e-mail masqué]') && str_contains($sent, '[numéro masqué]')
                && ! str_contains($sent, 'client@example.test') && ! str_contains($sent, '06 12 34 56 78')
                && ($request->data()['store'] ?? null) === false;
        });

        $js = (string) file_get_contents(public_path('js/sprint-assistant-demande.js'));
        $this->assertStringNotContainsString('innerHTML', $js);
        $this->assertStringNotContainsString('localStorage', $js);
        $this->assertSame(1, substr_count($js, 'fetch('));
    }
}
