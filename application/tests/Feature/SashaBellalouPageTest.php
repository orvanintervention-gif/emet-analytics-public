<?php

namespace Tests\Feature;

use App\Support\FounderProfile;
use App\Support\PublicSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

/**
 * Plan 154 (S2 et S3, 15/12/2026) : la page « Sasha Bellalou », ses données structurées (ProfilePage + Person),
 * le fondateur dans l'Organization, et son nom sur les pages de méthode et de réalisations.
 * Chiffres de la fiche des chiffres vérifiés ; aucun superlatif.
 */
class SashaBellalouPageTest extends TestCase
{
    use RefreshDatabase;

    private const AUTHOR_PAGES = ['/comment-on-travaille', '/environnement-ia', '/martha', '/orvan-en-chiffres', '/realisations/orvalead', '/la-machine', '/qui-sommes-nous'];

    private function html(string $url): string
    {
        return str_replace("\u{00A0}", ' ', html_entity_decode((string) $this->get($url)->assertOk()->getContent(), ENT_QUOTES, 'UTF-8'));
    }

    private function visibleText(string $url): string
    {
        $html = (string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', (string) $this->get($url)->assertOk()->getContent());

        return str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8'));
    }

    /** @return list<array<string, mixed>> */
    private function jsonLd(string $url): array
    {
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', (string) $this->get($url)->assertOk()->getContent(), $matches);

        return array_map(fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $matches[1]);
    }

    public function test_the_page_says_who_he_is_with_the_identity_formula_and_leads_to_emet(): void
    {
        $html = $this->html('/sasha-bellalou');
        $text = $this->visibleText('/sasha-bellalou');

        $this->assertStringContainsString('<title>Sasha Bellalou, architecte de systèmes d’IA · fondateur d’ÉMET Analytics</title>', $html);
        $this->assertStringContainsString('<h1>Sasha Bellalou</h1>', $html);
        $this->assertStringContainsString(FounderProfile::FORMULA, $text);
        $this->assertStringContainsString('<link rel="canonical" href="'.url('/sasha-bellalou').'">', $html);
        $this->assertStringContainsString('équipe d’agents IA de trois fournisseurs (Anthropic, OpenAI, Google)', $text);
        $this->assertStringContainsString('Page mise à jour le 15/12/2026.', $text);
        $this->assertStringContainsString('Un projet ? ÉMET Analytics vous répond.', $text);
        $this->assertStringContainsString('href="'.route('pages.contact').'"', $html);
        $this->assertStringContainsString('lang="en"', $html);
        $this->assertStringContainsString(FounderProfile::FORMULA_EN, $text);
    }

    public function test_the_page_is_indexable_once_the_site_is(): void
    {
        View::share('siteSettings', [...app(PublicSettings::class)->all(), 'public_indexable' => true]);

        $this->assertStringContainsString('<meta name="robots" content="index,follow">', $this->html('/sasha-bellalou'));
    }

    public function test_every_figure_comes_with_its_counting_date_and_every_work_links_to_its_proof(): void
    {
        $text = $this->visibleText('/sasha-bellalou');

        foreach ([
            'Environ 41 500 lignes de code et plus de 1 000 tests automatiques (1 056), au comptage du 14/12/2026.',
            'Environ 299 000 lignes, code et tests compris, au comptage du 13/12/2026, et 4 105 tests automatiques (suite complète du 15/12/2026).',
            'Environ 54 000 lignes de code, environ 10 700 lignes de tests et 401 tests automatiques réussis, au comptage du 14/12/2026.',
            'En production depuis septembre 2026 (dernière mise en ligne le 15/12/2026)',
        ] as $expected) {
            $this->assertStringContainsString($expected, $text, $expected);
        }

        $html = $this->html('/sasha-bellalou');
        foreach ([route('projects.orvan.figures'), route('projects.martha'), route('projects.orvalead'), route('machine'), route('pages.method'), route('pages.environment'), 'https://orvan-intervention.fr/', FounderProfile::PUBLIC_CODE, FounderProfile::PROOFS] as $link) {
            $this->assertStringContainsString('href="'.$link.'"', $html, $link);
        }
    }

    public function test_no_superlative(): void
    {
        $forbidden = '/quatre jours|en \d+ jours|le meilleur|les meilleurs|meilleure|\bexpert|\bleader\b|n° ?1\b|\bformation\b|\bunique\b|\bsenior\b|Qualiopi|certifié/iu';

        $this->assertDoesNotMatchRegularExpression($forbidden, $this->html('/sasha-bellalou'));
        $this->assertDoesNotMatchRegularExpression($forbidden, (string) file_get_contents(resource_path('views/site/sasha-bellalou.blade.php')));
        $this->assertDoesNotMatchRegularExpression($forbidden, (string) file_get_contents(app_path('Support/FounderProfile.php')));
    }

    public function test_the_structured_data_describe_the_person_and_match_the_visible_page(): void
    {
        $blocks = $this->jsonLd('/sasha-bellalou');
        $this->assertCount(1, $blocks);
        $page = $blocks[0];
        $person = $page['mainEntity'];
        $text = $this->visibleText('/sasha-bellalou');
        $html = $this->html('/sasha-bellalou');

        $this->assertSame('https://schema.org', $page['@context']);
        $this->assertSame('ProfilePage', $page['@type']);
        $this->assertSame(url('/sasha-bellalou'), $page['url']);
        $this->assertSame('2026-12-15', $page['dateModified']);
        $this->assertSame('Person', $person['@type']);
        $this->assertSame(url('/sasha-bellalou').'#person', $person['@id']);
        $this->assertSame('Sasha Bellalou', $person['name']);
        $this->assertSame('Architecte de systèmes d’IA', $person['jobTitle']);
        $this->assertSame('Organization', $person['worksFor']['@type']);
        $this->assertSame('ÉMET Analytics', $person['worksFor']['name']);
        $this->assertSame(url('/').'#organization', $person['worksFor']['@id']);
        $this->assertSame($person['@id'], $person['worksFor']['founder']['@id']);
        $this->assertNotEmpty($person['knowsAbout']);

        $this->assertContains('https://github.com/sasha-bellalou', $person['sameAs']);
        $this->assertContains('https://www.malt.fr/profile/sashabellalou', $person['sameAs']);
        $this->assertCount(1, array_filter($person['sameAs'], fn (string $url): bool => str_starts_with($url, 'https://www.linkedin.com/in/')));
        foreach ($person['sameAs'] as $url) {
            $this->assertStringStartsWith('https://', $url);
            $this->assertStringContainsString('href="'.$url.'"', $html, 'chaque profil des données est aussi un lien visible');
        }
        $this->assertStringContainsString('Architecte de systèmes d’IA et fondateur d’ÉMET Analytics.', $person['description']);
        $this->assertStringContainsString('architecte de systèmes d’IA · fondateur d’ÉMET Analytics', $text);
    }

    public function test_the_organization_names_its_founder_with_the_same_identifier(): void
    {
        $organization = $this->jsonLd('/')[0];

        $this->assertSame('Organization', $organization['@type']);
        $this->assertSame(url('/').'#organization', $organization['@id']);
        $this->assertSame('Person', $organization['founder']['@type']);
        $this->assertSame('Sasha Bellalou', $organization['founder']['name']);
        $this->assertSame(url('/sasha-bellalou').'#person', $organization['founder']['@id']);
        $this->assertSame(url('/sasha-bellalou'), $organization['founder']['url']);
        $this->assertSame([FounderProfile::COMPANY_LINKEDIN], $organization['sameAs']);
    }

    public function test_his_name_and_a_link_to_his_page_appear_on_the_method_and_project_pages(): void
    {
        $this->seed();

        foreach (self::AUTHOR_PAGES as $url) {
            $html = $this->html($url);
            $this->assertMatchesRegularExpression('/<p class="author-line">[^<]+<a href="'.preg_quote(route('pages.sasha'), '/').'">Sasha Bellalou<\/a>, architecte de systèmes d’IA · fondateur d’ÉMET Analytics\.<\/p>/u', $html, $url);
        }
    }

    public function test_the_page_is_in_the_sitemap_and_linked_from_every_footer(): void
    {
        $this->seed();

        $this->assertStringContainsString('<loc>'.route('pages.sasha').'</loc>', (string) $this->get('/sitemap.xml')->getContent());
        foreach (['/', '/tarifs', '/contact'] as $url) {
            $this->assertStringContainsString('<a href="'.route('pages.sasha').'">Sasha Bellalou, fondateur</a>', $this->html($url), $url);
        }
    }
}
