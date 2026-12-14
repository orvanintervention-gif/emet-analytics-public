<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Chantier Google (27/11) : titres et descriptions trouvables, données structurées honnêtes, plan du site complet. */
class GoogleSearchBasicsTest extends TestCase
{
    use RefreshDatabase;

    private function pageHead(string $url): string
    {
        $html = (string) $this->get($url)->assertOk()->getContent();

        return substr($html, 0, strpos($html, '</head>'));
    }

    public function test_home_title_and_description_use_the_words_clients_type(): void
    {
        $head = $this->pageHead('/');

        $this->assertStringContainsString('<title>Application de gestion sur mesure pour TPE | ÉMET Analytics</title>', $head);
        $this->assertStringContainsString('partout en France, à distance', $head);
        $this->assertStringNotContainsString('lance une nouvelle offre', $head);
    }

    public function test_main_pages_never_say_ht_nor_limit_themselves_to_the_var(): void
    {
        foreach (['/', '/orvan-en-chiffres', '/realisations', '/application-emet', '/sur-mesure', '/tarifs'] as $url) {
            $head = $this->pageHead($url);
            preg_match('/<title>(.*?)<\/title>/s', $head, $title);
            preg_match('/<meta name="description" content="([^"]*)"/', $head, $description);

            $this->assertStringContainsString('ÉMET', $title[1] ?? '', $url);
            $this->assertDoesNotMatchRegularExpression('/\bHT\b|dans le Var|uniquement/u', ($title[1] ?? '').' '.($description[1] ?? ''), $url);
        }
    }

    public function test_the_organization_is_described_on_the_home_page_only(): void
    {
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $this->pageHead('/'), $match);
        $data = json_decode($match[1] ?? '', true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Organization', $data['@type']);
        $this->assertSame('ÉMET Analytics', $data['name']);
        $this->assertSame('contact@emet-analytics.com', $data['email']);
        $this->assertSame('France', $data['areaServed']['name']);
        $this->assertStringNotContainsString('ld+json', $this->pageHead('/orvan-en-chiffres'));
    }

    public function test_the_faq_markup_repeats_exactly_the_visible_questions(): void
    {
        $html = (string) $this->get('/questions-frequentes')->assertOk()->getContent();
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $match);
        $data = json_decode($match[1] ?? '', true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('FAQPage', $data['@type']);
        $this->assertGreaterThanOrEqual(10, count($data['mainEntity']));
        $body = html_entity_decode(strip_tags(substr($html, strpos($html, '<body'))), ENT_QUOTES, 'UTF-8');
        foreach ($data['mainEntity'] as $question) {
            $this->assertStringContainsString($question['name'], $body);
            $this->assertStringContainsString($question['acceptedAnswer']['text'], $body);
        }
    }

    public function test_the_sitemap_lists_every_main_public_page_and_robots_points_to_it(): void
    {
        $xml = (string) $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach (['home', 'offers.founder', 'offers.custom', 'projects.index', 'projects.orvan.figures', 'pages.faq', 'pages.about', 'pages.pricing', 'pages.method'] as $name) {
            $this->assertStringContainsString('<loc>'.route($name).'</loc>', $xml, $name);
        }
        $this->assertStringNotContainsString('/lab', $xml);
    }
}
