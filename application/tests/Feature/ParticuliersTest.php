<?php

namespace Tests\Feature;

use App\Support\MachineVideo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ÉMET Particuliers, /cgv-particuliers, /la-machine et l'encart vidéo de l'accueil (consignes de Sasha du 30/11/2026).
 */
class ParticuliersTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/particuliers', '/cgv-particuliers', '/la-machine'];

    private function visibleText(string $url): string
    {
        $html = (string) $this->get($url)->assertOk()->getContent();
        $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);

        return html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8');
    }

    /** @return list<array<string, mixed>> */
    private function jsonLdBlocks(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $matches);

        return array_map(fn (string $json): array => json_decode($json, true, 512, JSON_THROW_ON_ERROR), $matches[1]);
    }

    public function test_the_pages_answer_200_with_their_title_and_description(): void
    {
        $this->get('/particuliers')->assertOk()
            ->assertSee('<title>Votre environnement d’IA, construit autour de votre vie | ÉMET Analytics</title>', false)
            ->assertSee('<meta name="description" content="Votre IA installée avec vous', false)
            ->assertSee('<h1>Votre environnement d’IA, construit autour de votre vie</h1>', false)
            ->assertSee('Le mien s’appelle Le Cerveau. Le vôtre aura le nom que vous choisirez.', false);
        $this->get('/cgv-particuliers')->assertOk()
            ->assertSee('<title>Conditions générales de vente : ÉMET Particuliers</title>', false);
        $this->get('/la-machine')->assertOk()
            ->assertSee('<title>'.e(MachineVideo::TITLE).'</title>', false);
    }

    public function test_a_single_tailored_offer_with_a_capped_range_and_the_launch_price_is_shown(): void
    {
        $text = str_replace("\u{00A0}", ' ', $this->visibleText('/particuliers'));

        foreach ([
            'Une seule offre, sur mesure',
            'De 290 € à 590 €',
            'TVA non applicable, art. 293 B du CGI',
            'Même pour un gros besoin complet avec diverses automatisations, cela ne dépassera pas 590 €.',
            'Que je vous installe simplement ce dont vous avez besoin au quotidien',
            'Ou qu’on construise ensemble votre environnement',
            'et que je vous apprenne à le gérer et à le faire évoluer seul',
            'devis écrit au prix ferme avant tout engagement',
            'Aucun paiement avant votre accord.',
            'Pas de chronomètre, pas de limite d’outils, pas d’abonnement.',
            '30 jours de questions par e-mail inclus',
            'un point ponctuel reste possible sur simple demande, sans abonnement ni relance',
            'ÉMET Analytics vient tout juste de lancer cette offre.',
            'Tarif de lancement, du 1er décembre 2026 au 1er mars 2027',
            'de 190 € à 390 €',
            'témoignage honnête',
            'jamais un avis positif obligatoire',
        ] as $expected) {
            $this->assertStringContainsString($expected, $text, $expected);
        }
        // Aucune ancienne formule, durée, aucun compteur ni abonnement mensuel.
        $this->assertSame(1, substr_count((string) $this->get('/particuliers')->getContent(), 'class="offer-card'));
        preg_match('#<main\b.*?</main>#s', (string) $this->get('/particuliers')->getContent(), $main);
        $mainText = str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($main[0]), ENT_QUOTES, 'UTF-8'));
        $this->assertDoesNotMatchRegularExpression('/Essentiel|Suivi\b|Complet\b|formule Complet|3 formules|39 €|\b1 h 30\b|\b2 h\b|\b45 min\b|\b30 min\b|\d+ à \d+ (IA|automatismes)|\b1 automatisme|places restantes|pas encore de (client|témoignage)|séance 2/u', $mainText);
        $this->assertDoesNotMatchRegularExpression('/abonnement mensuel|€ par mois chez ÉMET|par mois, sans engagement/iu', $mainText);
        // Un échange, pas une promotion : ni prix barré, ni pourcentage, ni minuteur.
        $this->assertDoesNotMatchRegularExpression('/promo|offre limitée|dernière chance|soldes|-\s?\d+\s?%|<del|<s>/iu', (string) $this->get('/particuliers')->getContent());
    }

    public function test_there_is_only_one_le_cerveau_on_the_particuliers_pages(): void
    {
        foreach (['/particuliers', '/cgv-particuliers'] as $url) {
            $text = $this->visibleText($url);
            $this->assertDoesNotMatchRegularExpression('/cerveau IA|second cerveau|votre cerveau|un « cerveau »/iu', $text, $url);
        }
        $this->assertStringContainsString('Une mémoire personnelle', $this->visibleText('/particuliers'));
        $this->assertDoesNotMatchRegularExpression('/cerveau IA|second cerveau/iu', (string) $this->get('/sitemap.xml')->getContent());
    }

    public function test_the_promise_is_wider_and_paperwork_comes_last(): void
    {
        $text = $this->visibleText('/particuliers');

        $this->assertStringContainsString('vos vidéos et vos photos, vos réseaux, vos e-mails, votre agenda, vos projets, vos voyages, ce que vous voulez apprendre', $text);
        $this->assertStringNotContainsString('vos e-mails, vos papiers, votre agenda', $text);
        $html = (string) $this->get('/particuliers')->getContent();
        $this->assertGreaterThanOrEqual(5, substr_count($html, 'class="content-card part-example-group"'));
        preg_match('#id="part-examples-title".*?</section>#s', $html, $examples);
        $count = substr_count($examples[0], '<li>');
        $this->assertGreaterThanOrEqual(9, $count);
        $this->assertLessThanOrEqual(12, $count);
        $this->assertGreaterThanOrEqual(5, substr_count($examples[0], 'class="part-icon"'));
        $this->assertLessThan(strpos($examples[0], 'les papiers'), strpos($examples[0], 'Création'));
        $this->assertLessThan(strpos($examples[0], 'les papiers'), strpos($examples[0], 'Projets perso, voyages'));
    }

    public function test_the_guards_and_faq_never_promise_the_tax_credit(): void
    {
        $text = $this->visibleText('/particuliers');

        $this->assertStringContainsString('Nos garde-fous', $text);
        $this->assertStringContainsString('Pas de promesse sur le crédit d’impôt', $text);
        $this->assertStringContainsString('Nous ne le promettons pas.', $text);
        $this->assertStringContainsString('Ne comptez donc pas dessus pour décider.', $text);
        $this->assertStringContainsString('ÉMET Analytics vient tout juste de lancer cette offre', $text);
        $this->assertDoesNotMatchRegularExpression('/n’avons pas (encore )?de (client|témoignage)/iu', $text);
        foreach (self::PAGES as $url) {
            $this->assertDoesNotMatchRegularExpression('/\bfinie?s?\b|\bparfaite?s?\b|crédit d’impôt garanti|éligible au crédit/iu', $this->visibleText($url), $url);
        }
    }

    public function test_the_terms_contain_the_mediator_text_the_company_and_the_withdrawal_form(): void
    {
        $text = $this->visibleText('/cgv-particuliers');

        $this->assertStringContainsString('Médiateur de la consommation : en cours de désignation, ses coordonnées seront indiquées ici. En attendant, toute réclamation est traitée sous 48 h à contact@emet-analytics.com.', $text);
        $this->assertStringContainsString('ORVAN INTERVENTION, SASU au capital de 100 €', $text);
        $this->assertStringContainsString('TVA non applicable, art. 293 B du CGI', $text);
        $this->assertStringContainsString('Annexe · Modèle de formulaire de rétractation', $text);
        $this->assertStringContainsString('Je vous notifie par la présente ma rétractation du contrat', $text);
        $this->assertStringContainsString('Prestation : installation sur mesure ÉMET Particuliers, devis n°', $text);
        $this->assertStringContainsString('14 jours calendaires', $text);
        $this->assertStringContainsString('demande expresse', $text);
        $this->assertStringContainsString('Je demande que la prestation commence avant la fin du délai de rétractation de 14 jours.', $text);
        foreach (['une seule offre, sur mesure', 'entre 290 € et 590 €', 'devis écrit au prix ferme', 'aucun abonnement', 'Article 3 bis · Tarif de lancement', '1er décembre 2026 au 1er mars 2027', 'entre 190 € et 390 €', 'témoignage honnête', 'aucun avis positif n’est exigé', '30 jours de questions par e-mail'] as $expected) {
            $this->assertStringContainsString($expected, $text, $expected);
        }
        // Plus aucune formule ni abonnement mensuel.
        $this->assertDoesNotMatchRegularExpression('/Essentiel|Suivi mensuel|\bSuivi\b|39 €|par mois|Formule :|formule Complet|pionnier|séance 2|2e séance/u', $text);
        // Aucun crochet « à vérifier » du brouillon n'est publié.
        $this->assertDoesNotMatchRegularExpression('/\[(À|à) (vérifier|valider|confirmer|faire)|MÉDIATEUR À CHOISIR|\[_+\]/u', $text);
        $this->assertStringContainsString('id="formulaire-retractation"', (string) $this->get('/cgv-particuliers')->getContent());
    }

    public function test_remote_control_is_the_default_and_on_site_near_tourves_is_an_option(): void
    {
        $text = str_replace("\u{00A0}", ' ', $this->visibleText('/particuliers'));

        foreach ([
            'À distance par défaut',
            'Par défaut, partout en France (Var compris) : prise en main à distance sécurisée, sous vos yeux',
            'En option, sur demande : sur place près de Tourves (Var)',
            'je peux me déplacer à proximité de Tourves (Var, base d’ÉMET Analytics)',
            'Les conditions sont précisées sur le devis.',
            'Assistance rapide Windows (déjà intégré dans Windows 10 et 11)',
            'RustDesk (Windows et Mac)',
            'C’est moi qui configure tout sur votre ordinateur',
            'vous voyez chaque geste en direct sur votre écran',
            'vous tapez vous-même vos mots de passe (aucun identifiant ne m’est communiqué)',
            'dès la fin de la session, l’accès est coupé et révoqué : je ne conserve aucun accès à votre machine',
        ] as $expected) {
            $this->assertStringContainsString($expected, $text, $expected);
        }

        $terms = str_replace("\u{00A0}", ' ', $this->visibleText('/cgv-particuliers'));
        foreach ([
            'Article 6.1 · Prise en main à distance sécurisée (par défaut, partout en France)',
            'Article 6.2 · Intervention sur place (en option, sur demande, à proximité de Tourves)',
            'précisées sur le devis',
            'recommandé de sauvegarder vos données',
            'droit de rétractation de 14 jours (article L221-18',
            'Assistance rapide Windows',
            'RustDesk',
            'consentement exprès',
            'révoquer à tout moment',
            'présence devant votre écran est obligatoire pendant toute la session',
            'mots de passe sont saisis par vous seul',
            'aucune copie de vos données personnelles',
            'l’accès est coupé définitivement',
            'Version du 1er décembre 2026',
        ] as $expected) {
            $this->assertStringContainsString($expected, $terms, $expected);
        }

        // Plus aucune installation « en visio » où le client clique lui-même.
        foreach (['/particuliers', '/cgv-particuliers', '/la-machine'] as $url) {
            $visible = $this->visibleText($url);
            $this->assertDoesNotMatchRegularExpression('/vous cliquez vous-même|qui vous connectez et qui cliquez|en visio uniquement|installé en visio|installons avec vous, en visio|en visioconférence, sur votre propre matériel|Elles ont lieu en visioconférence/iu', $visible, $url);
        }
        $this->assertStringNotContainsString('installée avec vous, en visio', (string) $this->get('/particuliers')->getContent());
    }

    public function test_the_video_block_has_its_recap_its_files_and_plays_only_on_click(): void
    {
        foreach (['/particuliers', '/la-machine'] as $url) {
            $html = (string) $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString(e(MachineVideo::TITLE), $html, $url);
            $this->assertStringContainsString(e(MachineVideo::DESCRIPTION), $html, $url);
            $this->assertMatchesRegularExpression('#<video controls preload="metadata" playsinline poster="[^"]+/images/la-machine-du-cerveau-emet-analytics\.jpg\?v=\d{8}"#', $html, $url);
            $this->assertStringNotContainsString('autoplay', $html, $url);
            $this->assertStringContainsString('/videos/la-machine-du-cerveau-emet-analytics.mp4?v='.MachineVideo::VERSION.'" type="video/mp4"', $html, $url);
            $this->assertStringContainsString('/videos/la-machine-du-cerveau-emet-analytics.webm?v='.MachineVideo::VERSION.'" type="video/webm"', $html, $url);
            $this->assertStringContainsString('<track kind="subtitles" src="', $html, $url);
            $this->assertStringContainsString('<details class="machine-video-recap" open>', $html, $url);
            $this->assertStringContainsString('<summary>Lire le récapitulatif de la vidéo</summary>', $html, $url);
            foreach (['Néon', 'Codex', 'ChatGPT', 'agent Claude', 'Chrome', 'Mozilla', 'Security Headers', 'Martha', '347 tests réussis', 'Oui, fusionne'] as $fact) {
                $this->assertStringContainsString(e($fact), $html, $url.' : '.$fact);
            }
            preg_match('#<figure class="machine-video".*?</figure>#s', $html, $block);
            $this->assertDoesNotMatchRegularExpression('/d[ée]mo|\bv6\b|\btest\b|\bLab\b/iu', $block[0], $url);
        }
        $this->assertSame(12, count(MachineVideo::scenes()));
    }

    public function test_the_video_files_have_clean_public_names_and_a_light_mp4(): void
    {
        foreach (['videos/la-machine-du-cerveau-emet-analytics.mp4', 'videos/la-machine-du-cerveau-emet-analytics.webm', 'videos/la-machine-du-cerveau-emet-analytics.vtt', 'images/la-machine-du-cerveau-emet-analytics.jpg', 'images/la-machine-du-cerveau-emet-analytics.webp'] as $file) {
            $this->assertFileExists(public_path($file));
        }
        // 4 min 54 depuis le 15/12/2026 (3 min 02 avant) : la limite suit la durée, à débit égal.
        $this->assertLessThan(40 * 1024 * 1024, filesize(public_path('videos/la-machine-du-cerveau-emet-analytics.mp4')));
        $this->assertStringStartsWith('WEBVTT', (string) file_get_contents(public_path('videos/la-machine-du-cerveau-emet-analytics.vtt')));
        // Lecture progressive : l'index (moov) est placé avant les données (faststart).
        $head = (string) file_get_contents(public_path('videos/la-machine-du-cerveau-emet-analytics.mp4'), false, null, 0, 4096);
        $this->assertNotFalse(strpos($head, 'moov'));
        foreach (array_merge(glob(public_path('videos/*')) ?: [], glob(public_path('images/la-machine*')) ?: []) as $path) {
            $this->assertDoesNotMatchRegularExpression('/d[ée]mo|v6|test/i', basename($path));
        }
    }

    public function test_the_video_object_is_a_json_data_block_with_the_recap(): void
    {
        foreach (['/particuliers', '/la-machine'] as $url) {
            $response = $this->get($url)->assertOk();
            $html = (string) $response->getContent();
            $video = collect($this->jsonLdBlocks($html))->firstWhere('@type', 'VideoObject');
            $this->assertNotNull($video, $url);
            $this->assertSame(MachineVideo::TITLE, $video['name']);
            $this->assertSame(MachineVideo::DESCRIPTION, $video['description']);
            $this->assertSame('2026-12-15', $video['uploadDate']);
            $this->assertSame('PT4M54S', $video['duration']);
            $this->assertStringEndsWith('/videos/la-machine-du-cerveau-emet-analytics.mp4?v='.MachineVideo::VERSION, $video['contentUrl']);
            $this->assertStringEndsWith('/images/la-machine-du-cerveau-emet-analytics.jpg?v='.MachineVideo::VERSION, $video['thumbnailUrl'][0]);
            $this->assertStringContainsString('Codex audite et corrige', $video['transcript']);
            $this->assertDoesNotMatchRegularExpression('/d[ée]mo|\bv6\b|\bLab\b/iu', json_encode($video, JSON_UNESCAPED_UNICODE));
            // Même jeton CSP que la page : le bloc est autorisé par la politique stricte, comme les scripts du site.
            preg_match("/'nonce-([^']+)'/", (string) $response->headers->get('Content-Security-Policy'), $nonce);
            $this->assertStringContainsString('<script type="application/ld+json" nonce="'.$nonce[1].'">', $html);
        }
    }

    public function test_the_word_lab_never_appears_on_the_new_or_modified_pages(): void
    {
        $this->seed();

        foreach ([...self::PAGES, '/', '/tarifs'] as $url) {
            $this->assertDoesNotMatchRegularExpression('/\bLab\b/u', $this->visibleText($url), $url);
        }
    }

    public function test_menu_footer_pricing_and_home_link_to_the_new_pages(): void
    {
        $this->seed();

        $home = (string) $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#<a class="nav-link\s*" href="'.preg_quote(route('particuliers'), '#').'">Particuliers</a>#', $home);
        $this->assertStringContainsString('<a href="'.route('particuliers').'">Particuliers</a>', $home);
        $this->assertStringContainsString('<a href="'.route('particuliers.terms').'">Conditions de vente Particuliers</a>', $home);
        $this->assertStringContainsString('id="la-machine"', $home);
        $this->assertStringContainsString('href="'.route('machine').'"', $home);
        $this->assertStringContainsString(e(MachineVideo::TITLE), $home);
        $this->assertStringContainsString('href="'.route('particuliers').'"', (string) $this->get('/tarifs')->getContent());
        $this->get('/particuliers')->assertSee('class="nav-link active" href="'.route('particuliers').'"', false);
    }

    public function test_the_sitemap_lists_the_new_pages(): void
    {
        $xml = (string) $this->get('/sitemap.xml')->assertOk()->getContent();

        foreach (['particuliers', 'particuliers.terms', 'machine'] as $name) {
            $this->assertStringContainsString('<loc>'.route($name).'</loc>', $xml, $name);
        }
    }

    public function test_the_callback_form_reuses_the_existing_route_and_is_tagged_particuliers(): void
    {
        $html = (string) $this->get('/particuliers')->assertOk()->getContent();
        $this->assertStringContainsString('action="'.route('callback.store').'"', $html);
        $this->assertStringContainsString('<input type="hidden" name="origin" value="particuliers">', $html);
        $this->assertStringContainsString('name="preferred_slot"', $html);
        $this->assertStringContainsString('J’accepte d’être rappelé(e) par ÉMET Analytics.', $html);

        $this->post(route('callback.store'), [
            'origin' => 'particuliers',
            'first_name' => 'Camille',
            'phone' => '0600000000',
            'preferred_slot' => 'soir',
            'reason' => 'Monter mes vidéos de vacances.',
            'consent_callback' => '1',
        ])->assertRedirect(route('requests.thanks', ['type' => 'callback']));

        $this->assertDatabaseHas('leads', ['name' => 'Camille', 'phone' => '0600000000', 'profile' => 'Particulier', 'source' => 'rappel_site']);
        $this->assertDatabaseHas('project_requests', [
            'request_type' => 'callback',
            'description' => 'Particuliers · demande de rappel (ÉMET Particuliers, appel gratuit de 15 minutes).',
            'problem' => 'Monter mes vidéos de vacances.',
            'timing' => 'Créneau préféré : soir.',
        ]);
    }

    public function test_the_particuliers_callback_requires_the_consent_and_keeps_the_usual_form_unchanged(): void
    {
        $this->post(route('callback.store'), [
            'origin' => 'particuliers',
            'first_name' => 'Camille',
            'phone' => '0600000000',
            'preferred_slot' => 'matin',
        ])->assertSessionHasErrors('consent_callback');
        $this->assertDatabaseCount('project_requests', 0);

        // Le formulaire habituel de rappel garde ses champs obligatoires (nom, motif).
        $this->post(route('callback.store'), ['first_name' => 'Camille', 'phone' => '0600000000'])
            ->assertSessionHasErrors(['last_name', 'reason']);
    }
}
