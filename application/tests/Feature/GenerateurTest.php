<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Générateur ÉMET : l'annonce du 07/12/2026 a été retirée du site le 09/12/2026 (décision de Sasha : trop loin
 * de la finition pour l'annoncer). /generateur redirige vers l'accueil en 302 (réversible) et l'accueil ne montre
 * plus le bandeau. La vue site/generateur et GenerateurController restent dans le dépôt pour la remise en ligne :
 * le test de la vue vérifie qu'elle reste une annonce et pas une vente — aucun prix, aucune date, aucune commande.
 */
class GenerateurTest extends TestCase
{
    use RefreshDatabase;

    private function visibleText(string $html): string
    {
        $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);

        return html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8');
    }

    public function test_the_announcement_page_redirects_to_the_home_page(): void
    {
        $this->get('/generateur')->assertStatus(302)->assertRedirect('/');
    }

    public function test_the_home_page_no_longer_mentions_the_generator(): void
    {
        $html = (string) $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('generateur-annonce', $html);
        $this->assertStringNotContainsString('css/generateur.css', $html);
        $this->assertStringNotContainsStringIgnoringCase('générateur', $this->visibleText($html));
    }

    public function test_the_kept_announcement_view_still_sells_nothing(): void
    {
        $text = $this->visibleText(view('site.generateur', [
            'metaTitle' => 'Le Générateur ÉMET, en construction | ÉMET Analytics',
            'metaDescription' => 'Annonce conservée pour la remise en ligne.',
        ])->render());

        foreach ([
            'Où nous en sommes, sans enjoliver',
            'Aucune date annoncée',
            'Ce n’est pas la garantie d’un meilleur résultat',
        ] as $phrase) {
            $this->assertStringContainsString($phrase, $text);
        }

        $this->assertStringNotContainsString('€', $text, 'Aucun prix sur l’annonce du Générateur.');
        $this->assertDoesNotMatchRegularExpression('/\bHT\b/u', $text);
        $this->assertDoesNotMatchRegularExpression('/\bLab\b/u', $text);
        $this->assertDoesNotMatchRegularExpression('/\b(Claude|OpenAI|Anthropic|Gemini|GPT)\b/u', $text);
        $this->assertDoesNotMatchRegularExpression('/\b(commander|acheter|payer maintenant)\b/iu', $text);
    }
}
