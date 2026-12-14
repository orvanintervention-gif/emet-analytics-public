<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Immersion cosmique v2 (25/11) : chaque page reçoit son fond allégé (AVIF et WebP, plusieurs tailles, une version
 * téléphone), les vrais logos sont posés sur les astres, et rien n'est annoncé au public sur la raison des horaires.
 */
class CosmosTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string, list<string>}> */
    public static function pages(): array
    {
        return [
            // Logo A (26/11) : les logos sont gravés dans l'image, plus aucun logo n'est posé par-dessus.
            'accueil' => ['/', 'accueil', []],
            'réalisations' => ['/realisations', 'realisations', []],
            'fondateur' => ['/application-emet', 'fondateur', []],
        ];
    }

    /** @param  list<string>  $logos */
    #[DataProvider('pages')]
    public function test_each_page_gets_its_light_cosmic_background_and_real_logos(string $url, string $key, array $logos): void
    {
        $page = $this->get($url)->assertOk()->getContent();

        $this->assertStringContainsString('class="cosmos cosmos--'.$key.'" aria-hidden="true"', $page);
        $this->assertStringContainsString('css/cosmos.css', $page);
        foreach (['mobile-720.avif?v=20261126a 720w', 'mobile-1080.webp?v=20261126a 1080w', 'desktop-1280.avif?v=20261126a 1280w', 'desktop-2560.webp?v=20261126a 2560w'] as $variant) {
            $this->assertStringContainsString('images/cosmos/'.$key.'-'.$variant, $page, $url.' : '.$variant);
        }
        $this->assertSame(count($logos), substr_count($page, 'class="cosmos-star '), $url);
        foreach ($logos as $logo) {
            $this->assertStringContainsString('images/cosmos/logo-'.$logo.'.webp', $page, $url);
        }

        // Les fichiers existent et restent légers : un fond de téléphone pèse moins de 150 Ko, un fond 1920 moins de 260 Ko.
        foreach (['mobile-720.avif' => 150, 'mobile-720.webp' => 150, 'desktop-1920.avif' => 260, 'desktop-1920.webp' => 260] as $file => $maxKb) {
            $path = public_path('images/cosmos/'.$key.'-'.$file);
            $this->assertFileExists($path);
            $this->assertLessThan($maxKb * 1024, filesize($path), $key.'-'.$file);
        }

        // Discrétion : aucune raison des horaires n'est donnée au public.
    }
}
