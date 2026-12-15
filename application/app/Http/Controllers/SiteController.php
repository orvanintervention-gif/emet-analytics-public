<?php

namespace App\Http\Controllers;

use App\Actions\PublicAppointmentSlots;
use App\Models\EstimatorQuestion;
use App\Models\Project;
use App\Models\Solution;
use App\Support\FounderPricing;
use App\Support\FounderProfile;
use App\Support\LabTools;
use App\Support\NeedPages;
use App\Support\PhoneAvailability;
use App\Support\PlayablePages;
use App\Support\PublicSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'projects' => Project::query()->where('is_published', true)->where('slug', '!=', 'martha')->orderBy('sort_order')->orderBy('name')->get(),
            'solutions' => Solution::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'founderPricing' => FounderPricing::data(),
            // Les mots que tapent les dirigeants (140_STRAT_08) : jamais limité au Var, jamais « HT » (franchise de TVA).
            'metaTitle' => 'Application de gestion sur mesure pour TPE | ÉMET Analytics',
            'metaDescription' => 'Application de gestion à votre nom, partout en France, à distance : demandes, devis, planning. Livrée en 7 à 15 jours après validation écrite du périmètre.',
            'organizationJsonLd' => true,
        ]);
    }

    public function founderApplication(): View
    {
        return view('site.application-founder', ['founderPricing' => FounderPricing::data()]);
    }

    public function customApplication(): View
    {
        return view('site.custom-application', ['catalogue' => $this->customCatalogue()]);
    }

    public function capabilities(): View
    {
        return view('site.capabilities', [
            'solutions' => Solution::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function solution(Solution $solution): View
    {
        abort_unless($solution->is_active, 404);

        return view('site.solution', ['solution' => $solution->load('options')]);
    }

    public function projects(): View
    {
        return view('site.projects', [
            'projects' => Project::query()->where('is_published', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function project(Request $request, string $slug): View|RedirectResponse
    {
        if ($slug === 'martha') {
            return redirect()->route('projects.martha', status: 301);
        }

        if ($request->path() === 'orvan') {
            $destination = route('projects.show', 'orvan-intervention');
            if (str_starts_with($destination, 'http://')) {
                $destination = 'https:'.substr($destination, 5);
            }

            $query = $request->getQueryString();
            if ($query !== null && $query !== '') {
                $destination .= '?'.$query;
            }

            return redirect()->to($destination, 301);
        }

        $project = Project::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('site.project', ['project' => $project]);
    }

    /** Plan 119 (partie 14) : seulement des chiffres vérifiables sur le site public d'ORVAN, relevés le 27/11/2026. */
    public function orvanFigures(): View
    {
        return view('site.orvan-figures', [
            'metaTitle' => 'ORVAN en chiffres : des chiffres vérifiables | ÉMET Analytics',
            'metaDescription' => 'ORVAN, la plateforme de services construite par ÉMET : environ 41 500 lignes de code, plus de 1 000 tests automatiques, 0 € débité à la commande. Chiffres vérifiables sur son site, ou datés.',
        ]);
    }

    /** Fichier 141, point 4 : les aides au numérique, chacune avec sa source, relevées le 28/11/2026. Aucune aide n'est garantie. */
    public function digitalAids(): View
    {
        return view('site.digital-aids', [
            'metaTitle' => 'Aides au numérique en 2026 : ce qui existe | ÉMET Analytics',
            'metaDescription' => 'Les aides régionales et nationales au numérique relevées en 2026, chacune avec sa source officielle. Aucune aide n’est garantie : seule la source fait foi.',
        ]);
    }

    /** Recherche 150 (29/11) : « Comment on travaille », six étapes, délais de la grille et FAQ ; remplace « Méthode et protocole ». */
    public function howWeWork(): View
    {
        return view('site.how-we-work', [
            'founderPricing' => FounderPricing::data(),
            'metaTitle' => 'Comment on travaille : six étapes, des délais écrits | ÉMET Analytics',
            'metaDescription' => 'Diagnostic, cadrage écrit, essai, réalisation, mise en production, maintenance : ce que vous recevez à chaque étape, et les délais selon la taille du projet.',
        ]);
    }

    /** Lot 2 (29/11) : la grille du fichier 15, validée par Sasha ; le Fondateur suit la configuration (emet.founder_pricing). */
    public function pricing(): View
    {
        return view('site.tarifs', [
            'founderPricing' => FounderPricing::data(),
            'metaTitle' => 'Tarifs : de l’outil à la plateforme, prix écrits | ÉMET Analytics',
            'metaDescription' => 'Outil dès 399 €, Édition Fondateur, Application Pro, Plateforme : des prix écrits d’avance et un simulateur de budget. TVA non applicable.',
        ]);
    }

    /** Lot 3 (29/11) : les pages « besoin », sans montant. */
    public function need(Request $request): View
    {
        $need = NeedPages::all()[(string) $request->route('slug')] ?? abort(404);

        return view('site.need', ['need' => $need, 'metaTitle' => $need['meta_title'], 'metaDescription' => $need['meta_description']]);
    }

    /** Lot 3 (29/11) : la grille vide du banc d'essai ÉMET (plan 146, 12.C). Aucun résultat sur un concurrent. */
    public function comparison(): View
    {
        return view('site.comparison', [
            'metaTitle' => 'Comparer des logiciels sur le même dossier | ÉMET Analytics',
            'metaDescription' => 'La grille vide du banc d’essai ÉMET : trois gestes, la même définition de « réussi », quatre niveaux de preuve. Gratuite, pour comparer vos propres outils.',
        ]);
    }

    /** Le simulateur d'aides (public le 14/12 à midi) : il trie les aides relevées, sans jamais conclure à l'éligibilité. */
    public function digitalAidsSimulator(): View
    {
        return view('site.digital-aids-simulator', [
            'page' => LabTools::isReleased('aides') ? [] : ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'Simulateur d’aides au numérique : par où commencer | ÉMET Analytics',
            'metaDescription' => 'Trois questions pour voir les aides au numérique relevées dans votre Région, chacune avec sa source officielle. Seul l’organisme décide.',
        ]);
    }

    /** Le baromètre « Anatomie d'une ressaisie », numéro 0 (public le 17/12 à midi). */
    public function barometer(): View
    {
        return view('site.barometer', [
            'page' => LabTools::isReleased('barometre') ? [] : ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'Anatomie d’une ressaisie : le baromètre, numéro 0 | ÉMET Analytics',
            'metaDescription' => 'Les chiffres publics de France Num cités avec leur source, nos comptages sur trois scénarios, et la méthode pour les refaire. Aucune enquête inventée.',
        ]);
    }

    /** Les pages « jouables » : une règle, une mini-démo, la solution simple quand elle suffit. */
    public function playables(): View
    {
        return view('site.playables', [
            'playables' => PlayablePages::published(),
            'metaTitle' => 'Exemples à essayer : une règle, un essai | ÉMET Analytics',
            'metaDescription' => 'Des règles de travail précises, à essayer sans inscription : tarif par zone, remise et marge, compétences, clôture, relance, reprise d’une application.',
        ]);
    }

    public function playable(string $slug): View
    {
        $playable = PlayablePages::find($slug) ?? abort(404);

        return view('site.playable', [
            'playable' => $playable,
            'slug' => $slug,
            'page' => PlayablePages::isPublished($playable) ? [] : ['robots' => 'noindex,nofollow'],
            'metaTitle' => $playable['title'].' | ÉMET Analytics',
            'metaDescription' => $playable['meta_description'],
        ]);
    }

    public function martha(): View
    {
        return view('site.martha');
    }

    /** Plan 154 (S2, 15/12/2026) : qui est Sasha Bellalou, ce qu'il a construit et comment le vérifier. Chiffres de CHIFFRES_VERIFIES.md. */
    public function sashaBellalou(): View
    {
        return view('site.sasha-bellalou', [
            'metaTitle' => FounderProfile::FORMULA,
            'metaDescription' => 'Sasha Bellalou conçoit des systèmes d’IA pour les entreprises et les fait construire par une équipe d’agents IA de trois fournisseurs. Réalisations : ORVAN et Martha, en ligne, et Orvalead.',
        ]);
    }

    /** Orvalead, outil de prospection B2B construit par ÉMET : code privé, captures du mode démo, chiffres de CHIFFRES_VERIFIES.md. */
    public function orvalead(): View
    {
        return view('site.orvalead');
    }

    public function requestForm(Request $request): View
    {
        $type = (string) $request->route('type');
        abort_unless(in_array($type, ['project', 'idea', 'quote', 'founder', 'custom', 'environment', 'other'], true), 404);
        $founderPricing = FounderPricing::data();
        $founderDescription = $founderPricing['is_prelaunch']
            ? 'L’ouverture officielle de l’Édition Fondateur aura lieu le '.$founderPricing['launch_label'].' au tarif de '.$founderPricing['current']['price_label'].' € (TVA non applicable, art. 293 B du CGI). Les échanges et devis sont possibles dès maintenant ; une commande peut être passée après acceptation du devis. Elle reprend en marque blanche la base de l’interface chat de Martha, reliée à une IA et à trois fonctions métier définies avec vous.'
            : 'Le tarif en vigueur de l’Édition Fondateur est de '.$founderPricing['current']['price_label'].' € (TVA non applicable, art. 293 B du CGI). L’offre reprend en marque blanche la base de l’interface chat de Martha, reliée à une IA et à trois fonctions métier définies avec vous.';

        return view('site.request', [
            'type' => $type,
            'founderPricing' => $founderPricing,
            'title' => match ($type) {
                'founder' => 'Préparons votre Édition Fondateur.',
                'custom' => 'Décrivons votre application métier sur mesure.',
                'environment' => 'Étudions votre environnement IA professionnel.',
                'other' => 'Parlons de votre autre projet numérique.',
                'idea' => 'J’ai une idée, mais je ne sais pas si elle est possible.',
                'quote' => 'Comparons le périmètre de ce devis.',
                default => 'Décrivons le projet que vous souhaitez construire.',
            },
            'description' => match ($type) {
                'founder' => $founderDescription.' Racontez-nous le travail à simplifier : nous préciserons les fonctions, les accès et les coûts dans une proposition écrite avant tout engagement.',
                'custom' => 'Présentez le résultat attendu, les personnes concernées, les fonctions utiles, les données et les outils à prendre en compte. Le formulaire constitue une demande de chiffrage.',
                'environment' => 'Décrivez les outils, les utilisateurs, les règles d’accès et les usages IA que vous souhaitez étudier. Les actions et validations seront cadrées ensemble.',
                'other' => 'Décrivez la situation actuelle, le résultat attendu, les outils existants et les contraintes du projet.',
                'idea' => 'Vous n’avez pas besoin de connaître la technologie. Expliquez ce que vous aimeriez rendre possible.',
                'quote' => 'Nous vérifions d’abord que les besoins, les accès, les garanties, les délais et les exclusions sont comparables.',
                default => 'Présentez le besoin, les personnes concernées et ce que la solution devrait rendre possible.',
            },
        ]);
    }

    public function estimator(): View
    {
        return view('site.estimator', [
            'questions' => EstimatorQuestion::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function appointment(Request $request, PublicAppointmentSlots $slots): View|RedirectResponse
    {
        // Prise de rendez-vous publique éteinte : on propose la demande de rappel en ligne.
        if (! config('emet.public_booking_enabled')) {
            return redirect()->route('callback.create');
        }

        $demoSlug = $request->query('demo');
        $demo = is_string($demoSlug) ? (LabController::demos()[$demoSlug] ?? null) : null;

        $daysByChannel = [];
        foreach (PublicAppointmentSlots::publicChannels() as $channel) {
            $daysByChannel[$channel] = $slots->upcoming($channel);
        }

        return view('site.appointment', [
            'daysByChannel' => $daysByChannel,
            // Sans horaires propres à chaque mode, les deux listes sont identiques : on n'en affiche qu'une.
            'sameSlotsForAllChannels' => count(array_unique(array_map('serialize', $daysByChannel))) === 1,
            'durationMinutes' => PublicAppointmentSlots::DURATION_MINUTES,
            'demo' => $demo,
            'metaTitle' => 'Prendre rendez-vous — ÉMET Analytics',
            'metaDescription' => count($daysByChannel) > 1
                ? 'Choisissez un créneau de 30 minutes, en visioconférence ou par téléphone. Le rendez-vous est confirmé par e-mail ; aucun paiement n’est demandé.'
                : 'Choisissez un créneau de 30 minutes : nous vous appelons. Le rendez-vous est confirmé par e-mail ; aucun paiement n’est demandé.',
        ]);
    }

    public function callback(PublicSettings $publicSettings): View
    {
        $settings = $publicSettings->all();

        return view('site.callback', [
            'phone' => $settings['phone'],
            'demoRequested' => request()->query('demo') === '1',
            'metaTitle' => 'Demander un rappel — ÉMET Analytics',
            'metaDescription' => 'Laissez votre nom, votre numéro et le motif de votre appel. ÉMET vous rappelle dans la journée ouvrée, ou le prochain jour ouvré hors horaires.',
        ]);
    }

    public function page(Request $request): View
    {
        $slug = (string) $request->route('slug');
        $pages = $this->pageContent();
        abort_unless(isset($pages[$slug]), 404);

        $settings = app(PublicSettings::class)->all();

        if ($slug === 'contact') {
            $contactSections = [
                ['title' => 'Écrire à ÉMET', 'text' => 'Présentez votre activité et le résultat que vous souhaitez obtenir.', 'email' => $settings['contact_email'] ?: 'contact@emet-analytics.com'],
                ['title' => 'Notre réponse', 'text' => 'Après le dépôt du formulaire, votre demande est enregistrée. Première réponse écrite sous 24 h ouvrées.'],
                ['title' => 'Où nous intervenons', 'text' => 'Nous accompagnons les professionnels partout en France par téléphone et visioconférence. Les immersions sur place sont proposées principalement en PACA, après un premier échange.'],
            ];

            if (filled($settings['phone'])) {
                $contactSections[] = ['title' => 'Téléphone', 'text' => app(PhoneAvailability::class)->statusMessage($settings['phone_schedule']), 'phone' => $settings['phone']];
                $contactSections[] = ['title' => 'Horaires téléphoniques', 'items' => app(PhoneAvailability::class)->hours($settings['phone_schedule'])];
            }

            $pages[$slug]['sections'] = $contactSections;
            $pages[$slug]['phone_available'] = filled($settings['phone']);
        }

        if ($slug === 'mentions-legales') {
            $contactDetails = ['E-mail : '.$settings['contact_email']];
            $hostingDetails = $settings['legal_host'] ?: 'À compléter après vérification de l’hébergement ÉMET.';

            if (filled($settings['phone'])) {
                $contactDetails[] = 'Téléphone : '.$settings['phone'];
            } else {
                $contactDetails[] = 'Demande de rappel : formulaire en ligne « Être rappelé »';
            }

            $vatInformation = filled($settings['legal_vat'])
                ? (string) $settings['legal_vat']
                : (string) config('emet.legal.vat');

            $publisherDetails = array_filter([$settings['legal_publisher'], $settings['legal_address']]);

            if (filled($settings['legal_registration']) && ! str_contains((string) $settings['legal_publisher'], 'SIREN')) {
                $publisherDetails[] = $settings['legal_registration'];
            }

            $pages[$slug]['sections'] = [
                ['title' => 'Éditeur', 'text' => implode(' · ', $publisherDetails) ?: 'À compléter avec les informations exactes de l’éditeur.'],
                ['title' => 'Directeur de publication', 'text' => $settings['publication_director'] ?: 'À compléter avant publication.'],
                ['title' => 'Hébergement', 'text' => $hostingDetails],
                ['title' => 'Contact', 'text' => implode(' · ', $contactDetails)],
                ['title' => 'TVA', 'text' => $vatInformation],
            ];
            $pages[$slug]['phone_available'] = filled($settings['phone']);
        }

        if ($slug === 'confidentialite' && $settings['privacy_publication_ready']) {
            $pages[$slug]['description'] = 'Les informations sur le traitement des demandes, les pièces jointes et les droits des personnes sont présentées ci-dessous.';
            $pages[$slug]['sections'][] = ['title' => 'Coordonnées', 'text' => $settings['legal_publisher'].' · '.$settings['legal_address'].' · '.$settings['contact_email']];
        }

        $pages[$slug]['draft'] = match ($slug) {
            'mentions-legales' => ! $settings['legal_publication_ready'],
            'confidentialite' => ! $settings['privacy_publication_ready'],
            'conditions-commerciales' => ! $settings['terms_publication_ready'],
            default => false,
        };

        return view('site.page', ['page' => $pages[$slug], 'slug' => $slug]);
    }

    public function thanks(string $type): Response
    {
        abort_unless(in_array($type, ['project', 'idea', 'quote', 'estimate', 'callback', 'founder', 'custom', 'environment', 'other', 'appointment', 'apercu'], true), 404);

        $leadConversion = session('lead_conversion');

        return response()->view('site.thanks', [
            'type' => $type,
            'estimateResult' => $type === 'estimate' ? session('estimate_result') : null,
            'conversionToken' => is_array($leadConversion) && ($leadConversion['type'] ?? null) === $type ? ($leadConversion['token'] ?? null) : null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function sitemap(PublicSettings $publicSettings): Response
    {
        $settings = $publicSettings->all();

        return response()->view('sitemap', [
            'solutions' => collect(),
            'projects' => Project::query()->where('is_published', true)->where('slug', '!=', 'martha')->orderBy('slug')->get(['slug', 'updated_at']),
            'legalPages' => array_filter([
                $settings['legal_publication_ready'] ? route('pages.legal') : null,
                $settings['privacy_publication_ready'] ? route('pages.privacy') : null,
                $settings['terms_publication_ready'] ? route('pages.terms') : null,
            ]),
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(PublicSettings $publicSettings): Response
    {
        if (! $publicSettings->all()['public_indexable']) {
            return response("User-agent: AdsBot-Google\nAllow: /\n\nUser-agent: AdsBot-Google-Mobile\nAllow: /\n\nUser-agent: *\nDisallow: /\n")->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        return response("User-agent: *\nDisallow: /gestion\nDisallow: /merci/\nDisallow: /assistant-emet/\nAllow: /\nSitemap: ".route('sitemap')."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** @return array<string, array<string, mixed>> */
    private function pageContent(): array
    {
        $founderPricing = FounderPricing::data();
        $founderSchedule = implode(' ; ', array_map(
            fn (array $stage): string => $stage['price_label'].' € : '.$stage['period_label'],
            $founderPricing['stages'],
        ));

        return [
            'construire' => [
                'title' => 'Ce que nous pouvons construire', 'eyebrow' => 'Création numérique sur mesure',
                'description' => 'Sites, applications, plateformes, outils métier ou intégrations : décrivez le résultat attendu, même si votre idée ne correspond à aucune offre existante.',
                'sections' => [
                    ['title' => 'Partir de votre activité', 'text' => 'ÉMET étudie vos utilisateurs, vos outils et vos contraintes avant de proposer les fonctions à construire. Le périmètre et les choix sont expliqués avant le développement.'],
                    ['title' => 'Étudier les idées qui sortent du cadre', 'text' => 'Les exemples du catalogue sont des points de départ. Vous pouvez aussi nous présenter une combinaison de besoins ou un projet inédit.'],
                ],
                'cta' => 'Décrire mon projet', 'cta_route' => 'requests.create.project',
            ],
            'immersion-emet' => [
                'title' => 'Immersion ÉMET', 'eyebrow' => 'Comprendre avant de construire', 'meta_title' => 'Immersion ÉMET : comprendre avant de construire', 'meta_description' => 'Une demi-journée ou une journée dans votre activité pour repérer les blocages et repartir avec des priorités claires. Surtout en PACA.',
                'description' => 'Une demi-journée ou une journée dans votre activité pour comprendre comment circulent les demandes, les informations et les décisions. Vous repartez avec une carte du processus, des priorités et une recommandation concrète. Les immersions sont proposées principalement en PACA.',
                'sections' => [
                    ['title' => 'Demi-journée : à partir de 150 €', 'items' => ['Observation d’un processus principal.', 'Repérage des informations, outils, tâches répétées et blocages.', 'Carte simple du flux, restitution et recommandation.']],
                    ['title' => 'Journée : à partir de 300 €', 'items' => ['Analyse de plusieurs processus liés.', 'Revue des outils et ruptures d’information.', 'Identification des pertes de temps, priorisation et restitution structurée.']],
                    ['title' => 'Une prochaine étape éclairée', 'text' => 'L’Immersion donne une lecture concrète d’un processus et des pistes prioritaires. La meilleure suite peut être de construire, de simplifier l’existant ou de ne rien développer. Un audit réglementaire ou un cahier des charges complet relève d’une mission distincte.'],
                    ['title' => 'Lieu et frais de déplacement', 'text' => 'Le premier échange peut se faire par téléphone ou visioconférence partout en France. Pour une immersion, le lieu, la durée et les éventuels frais de déplacement sont confirmés dans la proposition avant votre accord. Hors PACA, nous étudions la faisabilité au cas par cas. Les tarifs annoncés sont des prix nets : TVA non applicable, art. 293 B du CGI (franchise en base).'],
                ],
                'cta' => 'Étudier une Immersion', 'cta_route' => 'requests.create.project',
            ],
            'mission-sur-mesure' => [
                'title' => 'Mission sur mesure', 'eyebrow' => 'De l’idée à la livraison',
                'description' => 'Conception et développement d’un site, d’une application, d’une plateforme, d’un outil métier, d’un portail, d’un agent IA, d’une intégration ou d’un système inédit.',
                'sections' => [
                    ['title' => 'Un périmètre défini ensemble', 'items' => ['Étude de faisabilité et cadrage', 'Conception et développement', 'Tests et validation', 'Documentation et transmission des accès']],
                    ['title' => 'Tarif', 'text' => 'Le prix dépend du périmètre, des dépendances et des validations. Une proposition est préparée après le cadrage.'],
                ],
                'cta' => 'Décrire le projet', 'cta_route' => 'requests.create.project',
            ],
            'agent-entreprise' => [
                'title' => 'Agent Entreprise', 'eyebrow' => 'Un environnement de travail augmenté',
                'description' => 'Une mission de configuration et d’intégration autour de comptes, permissions, mémoire, scripts, règles, sécurité, validation humaine, formation et documentation.',
                'sections' => [
                    ['title' => 'Un cadre vérifiable', 'text' => 'Les accès, actions permises et validations humaines sont définis avant toute automatisation. Le périmètre et les outils sont choisis avec l’entreprise.'],
                ],
                'cta' => 'Parler de vos outils', 'cta_route' => 'requests.create.project',
            ],
            'environnement-ia' => [
                'title' => 'Environnement IA professionnel', 'eyebrow' => 'Des outils IA encadrés pour votre équipe', 'author' => 'Environnements conçus par', 'meta_description' => 'Vos outils IA encadrés : comptes, accès, règles et validations humaines adaptés à votre équipe. ÉMET définit avec vous les outils et les usages.',
                'description' => 'Mettez vos outils IA au service du travail quotidien, avec des comptes, des accès, des règles et des validations adaptés à votre équipe. ÉMET définit avec vous les outils concernés et les usages à mettre en place.',
                'sections' => [
                    ['title' => 'Ce qui peut être étudié', 'items' => ['Configuration des comptes et de l’espace de travail', 'Gestion des accès et permissions', 'Connexion aux outils de l’entreprise', 'Paramétrage d’assistants spécialisés', 'Scripts et automatisations bornées', 'Règles de validation humaine', 'Tests, formation et documentation']],
                    ['title' => 'Périmètre et tarif', 'text' => 'Le devis porte sur les outils retenus et les usages définis ensemble. Les fonctions IA et leur niveau d’autonomie sont précisés avant engagement. Le développement d’une application métier fait l’objet d’une proposition distincte.'],
                ],
                'cta' => 'Décrire mon environnement IA', 'cta_route' => 'requests.create.environment',
            ],
            'autre-projet' => [
                'title' => 'Vous avez un autre projet ? Décrivons-le.', 'eyebrow' => 'Autres projets numériques', 'meta_title' => 'Un autre projet numérique | ÉMET Analytics', 'meta_description' => 'Site, refonte, prototype, intégration ou outil interne : décrivez ce que vous voulez rendre possible. Nous étudions aussi les projets hors de nos offres.',
                'description' => 'Site, refonte, prototype, intégration, migration ou outil interne : présentez-nous ce que vous voulez rendre possible. Nous étudions aussi les projets qui sortent des offres d’application.',
                'sections' => [
                    ['title' => 'Une demande étudiée séparément', 'text' => 'Décrivez le résultat souhaité, les utilisateurs, les outils existants et les contraintes. Si une autre offre ÉMET correspond mieux, nous vous orienterons vers celle-ci.'],
                    ['title' => 'Tarif', 'text' => 'Sur devis, après clarification du besoin. Le formulaire constitue une demande d’étude et non une commande.'],
                ],
                'cta' => 'Décrire mon autre projet', 'cta_route' => 'requests.create.other',
            ],
            'autonomie' => [
                'title' => 'Hébergement et transmission', 'eyebrow' => 'Accès, données et suite du projet',
                'description' => 'Le mode de fonctionnement et le niveau de transmission sont définis pour chaque application avant sa réalisation.',
                'sections' => [
                    ['title' => 'Hébergement sur vos comptes', 'text' => 'Vous utilisez vos propres comptes d’hébergement, de domaine et de fournisseurs IA. ÉMET précise les accès, données, éléments documentés et conditions d’usage dans la proposition acceptée.'],
                    ['title' => 'Exploitation gérée par ÉMET', 'text' => 'Une exploitation standard peut être étudiée en option. Son périmètre, ses limites, les sauvegardes, les coûts externes et les modalités de sortie doivent être précisés avant tout engagement.'],
                    ['title' => 'Données et droits d’usage', 'text' => 'Les modalités de récupération des données, les droits sur les éléments livrés et les conditions d’utilisation du socle ÉMET dépendent de l’offre et du contrat retenus. Elles sont détaillées avant le démarrage.'],
                    ['title' => 'Une transmission prévue au cadrage', 'text' => 'La proposition indique la documentation, les accès et les consignes qui seront remis à la livraison.'],
                    ['title' => 'La passation IA', 'text' => 'À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA. Pour l’Édition Fondateur, la passation IA est incluse : un outil d’IA installé chez vous, son fichier d’instructions, une première séance guidée. Une sauvegarde et un retour arrière sont mis en place avant toute modification, et les accès et les secrets restent chez vous.'],
                ],
                'cta' => 'Parler de mon projet', 'cta_route' => 'requests.create.project',
            ],
            'var' => [
                'title' => 'Dans le Var, en PACA et partout en France', 'eyebrow' => 'France entière · présence en PACA', 'meta_description' => 'ÉMET travaille avec les professionnels partout en France, à distance. Première réponse écrite sous 24 h ouvrées ; immersions sur place surtout en PACA.',
                'description' => 'ÉMET échange avec les professionnels partout en France par téléphone et visioconférence. La première réponse écrite intervient sous 24 h ouvrées. Pour comprendre un travail sur le terrain, une immersion sur place peut être organisée principalement en PACA après un premier échange.',
                'sections' => [
                    ['title' => 'Premier échange à distance', 'text' => 'Présentez votre besoin par formulaire ou par e-mail. La première réponse écrite intervient sous 24 h ouvrées ; nous convenons ensuite d’un échange par téléphone ou visioconférence si nécessaire.'],
                    ['title' => 'Immersion sur place', 'text' => 'Les déplacements sont organisés principalement en PACA. Ailleurs en France, leur faisabilité, leur durée et leurs frais éventuels sont étudiés et confirmés avant votre accord.'],
                ],
                'cta' => 'Décrire mon projet', 'cta_route' => 'requests.create.project',
            ],
            'contact' => [
                'title' => 'Parlons de votre projet', 'eyebrow' => 'Un premier échange professionnel', 'meta_title' => 'Contact : parlons de votre projet | ÉMET Analytics', 'meta_description' => 'Décrivez votre besoin depuis toute la France : première réponse écrite sous 24 h ouvrées, puis un appel ou une visio si c’est utile.',
                'description' => 'Décrivez votre besoin depuis toute la France. La première réponse écrite intervient sous 24 h ouvrées. Si un échange oral est utile, nous convenons d’un appel ou d’une visioconférence.',
                'sections' => [
                    ['title' => 'Email', 'text' => 'contact@emet-analytics.com'],
                    ['title' => 'Échanges', 'text' => 'Nous travaillons à distance partout en France. Si une immersion est utile, nous étudions un déplacement, principalement en PACA.'],
                ],
                'cta' => 'Écrire un message', 'cta_route' => 'requests.create.project',
            ],
            'questions-frequentes' => [
                'title' => 'Questions fréquentes', 'eyebrow' => 'Avant de commencer',
                'description' => 'Les offres sont cadrées selon les fonctions, les accès, les données et les conditions qui seront définies avec vous.',
                'sections' => [
                    ['title' => 'Est-ce seulement un chatbot personnalisé ?', 'text' => 'Non. L’Édition Fondateur est une application métier privée organisée autour de l’interface chat de Martha. Cette base conversationnelle déjà développée est reprise en marque blanche et reliée à trois fonctions métier choisies et adaptées avec vous. L’assistant travaille selon les données et les droits prévus pour chaque utilisateur.'],
                    ['title' => 'L’Édition Fondateur est-elle adaptée à mon entreprise ?', 'text' => 'Oui, lorsque votre besoin s’organise autour du chat et de trois fonctions métier ; sinon, le sur-mesure. Pour nos propres activités, ÉMET a déjà conçu et perfectionné des applications métier réelles. L’offre partage une partie de ce travail : vous choisissez jusqu’à trois familles comme repères, puis nous définissons trois fonctions essentielles et adaptons les parcours, les données, les accès, l’interface et le vocabulaire à votre entreprise. Ce socle déjà développé nous permet de consacrer le prix à votre adaptation métier plutôt qu’à la recréation de l’interface, ce qui explique un tarif d’ouverture avantageux pour ce périmètre.'],
                    ['title' => 'Comment comparer cette offre aux autres ?', 'text' => 'Dans notre recherche de novembre 2026, nous n’avons pas identifié d’offre réunissant le même périmètre dans les offres consultées. Cela ne prouve pas qu’aucune offre comparable n’existe : comparez les fonctions, les limites, les connexions et les conditions de livraison.'],
                    ['title' => 'Combien coûte une application avec ÉMET ?', 'text' => 'Nos prix sont écrits d’avance, TVA non applicable (art. 293 B du CGI) : diagnostic ou reprise d’une application faite avec une IA : 199 € ; outil ciblé : de 399 à 790 € ; Édition Fondateur : '.$founderPricing['current']['price_label'].' € ; Application Pro : à partir de 4 290 € ; Plateforme : à partir de 7 490 € ; plateforme de la taille d’ORVAN : de 14 490 à 23 490 €, à titre indicatif, après cadrage ; cadrage d’architecture : 799 € ; marque blanche pour les agences : 1 490 € ; modules : une fonction en plus 490 €, une intégration standard 390 €, le paiement intégré 1 290 €, un portail client 790 €, une application installable sur téléphone 590 € ; maintenance : 100 € par mois ; Atelier continu : 490 € par mois. Les prix « à partir de » et les fourchettes sont des repères : le prix ferme figure dans le devis écrit, après le cadrage. Ils sont bas parce que le socle de Martha et les briques d’ORVAN existent déjà et sont testés : vous ne payez que ce qui vous est propre. Le simulateur de la page Tarifs donne une première estimation.'],
                    ['title' => 'L’application peut-elle reprendre mes couleurs ?', 'text' => 'Oui. Le nom, le logo, les couleurs, l’icône, l’accueil et le menu sont adaptés à votre identité. Une identité entièrement redessinée fait l’objet d’un chiffrage spécifique.'],
                    ['title' => 'Que peut faire l’assistant IA ?', 'text' => 'Selon les droits et les fonctions installées, il peut répondre, rechercher, résumer, préparer des documents, créer ou modifier des éléments et lancer les actions prévues. Les actions sensibles peuvent nécessiter une validation humaine.'],
                    ['title' => 'Mes outils actuels peuvent-ils être reliés ?', 'text' => 'Oui, si l’une de vos trois fonctions en a besoin et que le service dispose d’une API : e-mail, agenda, SMS, paiement en ligne ou liaison bancaire via un prestataire agréé et sur votre compte. La connexion est incluse dans le périmètre de la fonction ; les abonnements, commissions et consommations du service tiers restent à votre charge. Nous vérifions les accès et la faisabilité avant le devis. La téléphonie n’est pas comprise. Les services sans API et les reprises complexes sont étudiés séparément.'],
                    ['title' => 'Puis-je demander une fonction hors du premier cadre ?', 'text' => 'Oui. Les fonctions supplémentaires, les services sans API, les intégrations entre plusieurs logiciels et les parcours particulièrement complexes sont étudiés et chiffrés séparément. Le fait de regrouper les besoins par familles ne limite pas l’application à des blocs figés.'],
                    ['title' => 'L’application dépend-elle de Martha ?', 'text' => 'Martha est un produit ÉMET distinct, avec ses propres données et son propre cycle d’évolution. L’Édition Fondateur en réutilise uniquement la base d’interface conversationnelle, adaptée en marque blanche ; elle ne comprend ni l’ensemble des pages et fonctions de Martha, ni son produit complet. Votre application, ses données et ses accès sont définis séparément dans le périmètre convenu.'],
                    ['title' => 'Puis-je voir une démonstration avant de décider ?', 'text' => 'Oui. Vous pouvez demander une démonstration de l’interface et du principe de l’offre avant tout accord ou paiement. La demande de démonstration ne vous engage pas.'],
                    ['title' => 'Une maintenance mensuelle est-elle obligatoire ?', 'text' => 'Non. La maintenance ÉMET est facultative et coûte 100 € par mois (TVA non applicable, art. 293 B du CGI). Elle comprend l’hébergement et la maintenance, mais pas les modifications de l’application. Les API sont facturées séparément au prix du fournisseur. Les droits sur le socle réutilisable ÉMET sont précisés dans les conditions du devis.'],
                    ['title' => 'Que recevez-vous à la livraison sans maintenance ÉMET ?', 'text' => 'À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA. Les accès comprennent notamment les comptes d’hébergement et les fournisseurs d’API. Vous gérez ensuite son exploitation et ses modifications. Les droits liés au socle réutilisable sont précisés dans les conditions du devis.'],
                    ['title' => 'Qu’est-ce que la passation IA ?', 'text' => 'Elle est incluse dans l’Édition Fondateur. Nous installons chez vous un outil d’IA (Claude Code, Codex ou Antigravity) avec une session réservée à la maintenance de votre application, nous écrivons son fichier d’instructions (la construction de l’application, les règles, les tests, le retour arrière) et nous faisons une première séance guidée en visio, partout en France ; sur place en PACA, en plus. Ensuite, vous demandez en français courant une petite fonction ou une amélioration, l’outil la prépare et vous la vérifiez. L’abonnement à l’outil d’IA est à votre charge, au prix de son éditeur. Elle convient aux petites évolutions, pas aux refontes : nous vous guidons et vous formons, sans promettre une autonomie totale.'],
                    ['title' => 'Combien coûte l’IA ?', 'text' => 'Les appels aux modèles sont facturés selon l’usage réel ou sur votre propre compte fournisseur. Pour des tâches répétitives avec un modèle économique, comptez de l’ordre de 20 à 50 € par mois ; un modèle plus performant coûte davantage. Cette estimation est ajustée avec vous selon l’usage prévu avant engagement.'],
                    ['title' => 'Combien de temps faut-il pour livrer ?', 'text' => 'Pour l’Édition Fondateur, la livraison est prévue en 7 à 15 jours après validation écrite du périmètre. Le calendrier exact figure au devis et suppose la remise des éléments et accès nécessaires.'],
                    ['title' => 'Comment se répartit le paiement de l’Édition Fondateur ?', 'text' => 'Le règlement suit trois étapes : 30 % à la commande, 40 % à la présentation d’une version fonctionnelle en environnement de test et 30 % à la livraison finale après la recette prévue. Les montants exacts figurent dans le devis accepté. En cas d’arrêt du projet, les travaux réalisés et les dépenses externes non annulables prévues au devis sont décomptés ; un éventuel trop-perçu pour les prestations non réalisées est remboursé. Les droits de rétractation restent applicables lorsqu’ils s’appliquent.'],
                    ['title' => 'Puis-je récupérer mes données et changer de prestataire ?', 'text' => 'Les modalités de récupération, les droits d’usage et les accès dépendent de l’offre et du contrat retenus. Ils sont détaillés dans la proposition avant le démarrage.'],
                    ['title' => 'Quelle est la garantie ?', 'text' => 'La garantie corrective proposée pour l’Édition Fondateur est de 30 jours sur les éléments livrés. Ses modalités et exclusions figurent dans les conditions commerciales, à la rubrique « Garantie corrective ».'],
                ],
                'cta' => 'Parler de mon projet', 'cta_route' => 'requests.create.project',
            ],
            'confidentialite' => [
                'title' => 'Confidentialité', 'eyebrow' => 'Données et traceurs', 'draft' => true, 'meta_description' => 'Les données utilisées pour répondre aux demandes adressées à ÉMET, les prestataires concernés, les durées de conservation et vos choix de traceurs.',
                'description' => 'Cette notice décrit les données utilisées pour répondre aux demandes adressées à ÉMET, les prestataires concernés, les durées de conservation et les choix de traceurs.',
                'sections' => [
                    ['title' => 'Responsable du traitement', 'text' => 'ORVAN INTERVENTION, qui exploite l’activité ÉMET Analytics, reçoit et traite les demandes envoyées depuis ce site. Vous pouvez écrire à contact@emet-analytics.com pour toute question sur vos données.'],
                    ['title' => 'Données, finalités et bases utilisées', 'items' => ['Coordonnées, activité et informations professionnelles fournies pour répondre à une question, préparer un rappel ou étudier un projet. Ces échanges sont traités à votre demande pour prendre des mesures précontractuelles.', 'Description du besoin, contexte, outils, budget, délais, préférences de contact, devis comparatifs et pièces jointes nécessaires à l’étude de la demande.', 'Historique de la demande et étapes de suivi pour la traiter et préparer une proposition commerciale ; le suivi professionnel repose sur la gestion de la relation demandée et, le cas échéant, sur l’intérêt légitime à assurer le suivi de la relation commerciale. Un assistant interne peut également être utilisé, à la demande d’un administrateur autorisé, pour retrouver ou résumer les dossiers utiles au suivi des demandes.', 'Données techniques de sécurité, dont une empreinte HMAC de l’adresse IP, utilisées pour prévenir les abus et protéger le service sur la base de l’intérêt légitime.', 'Origine de la demande : votre réponse facultative à « Comment nous avez-vous connus ? » et, s’ils figurent dans l’adresse de la page du formulaire, les paramètres de campagne (utm_source, utm_medium, utm_campaign). Ils sont enregistrés avec la demande pour savoir par quel canal elle nous est parvenue et mesurer l’efficacité de notre prospection, sur la base de notre intérêt légitime. Aucun cookie ni stockage dans votre navigateur n’est utilisé pour cela, et ces informations ne sont pas transmises aux services de mesure. Elles sont conservées et supprimées avec la demande, selon les durées indiquées plus bas.', 'Les traceurs facultatifs ne sont utilisés qu’après votre choix.']],
                    ['title' => 'Assistant IA et transmission de la conversation', 'text' => 'Lorsque vous utilisez l’assistant ÉMET, les messages que vous lui adressez ainsi que le contexte récent de cette conversation sont transmis à OpenAI, notre prestataire d’intelligence artificielle, afin de produire une réponse. L’appel est configuré pour ne pas conserver l’état de réponse auprès du prestataire ; celui-ci peut néanmoins conserver des journaux de sécurité contenant les requêtes pendant une durée pouvant aller jusqu’à 30 jours, sauf prolongation nécessaire pour des raisons légales ou de sécurité. Les données envoyées par l’API ne sont pas utilisées par défaut pour entraîner les modèles. Le prestataire peut traiter certaines données hors de l’Espace économique européen ; les transferts concernés sont encadrés par les garanties contractuelles applicables, notamment les clauses contractuelles types ou une décision d’adéquation. N’indiquez pas de mot de passe, de donnée de santé ou d’autre information sensible dans le chat. Les messages ne sont pas ajoutés au dossier transmis à l’équipe tant que vous ne relisez pas le récapitulatif et ne demandez pas explicitement sa transmission.'],
                    ['title' => 'Assistant de recherche interne', 'text' => 'Les administrateurs autorisés peuvent demander à l’assistant interne de retrouver ou de résumer des dossiers ÉMET. Lorsqu’une question porte sur le contenu d’une demande, seuls les dossiers pertinents et des extraits de leur texte sont transmis au prestataire d’IA pour produire une réponse. Le nom, l’adresse e-mail et le téléphone enregistrés pour le prospect sont masqués avant l’envoi ; les questions qui portent uniquement sur les coordonnées sont traitées dans l’application et ne sont pas envoyées au prestataire. Ce masquage ne garantit pas l’anonymat : le texte libre peut encore contenir des détails permettant d’identifier une personne. Les appels ne conservent pas l’état de réponse ; des journaux de sécurité peuvent contenir les requêtes et réponses pendant une durée pouvant aller jusqu’à 30 jours, selon les modalités décrites ci-dessus. L’assistant est en lecture seule : il ne modifie pas de dossier, n’envoie pas de message et ne prend pas de décision automatisée. Toute réponse doit être vérifiée par une personne de l’équipe.'],
                    ['title' => 'Applications réalisées pour nos clients', 'text' => 'Le fournisseur d’IA d’une application réalisée pour un client est choisi avec lui, dans sa proposition. Pour les clients qui le souhaitent, une configuration utilisant un modèle d’IA traité sur une infrastructure européenne peut être étudiée, par exemple avec Mistral AI (France), selon les besoins techniques, les services retenus et les garanties contractuelles disponibles. Selon les tâches, ses performances peuvent être différentes, et nous en parlons avec vous avant de choisir.'],
                    ['title' => 'Personnes et prestataires pouvant accéder aux données', 'text' => 'Les demandes sont enregistrées dans l’application et la base de données dédiées à ÉMET. Elles sont accessibles aux personnes habilitées par ORVAN INTERVENTION qui en ont besoin pour répondre et assurer le suivi. Les prestataires concernés sont IONOS pour l’hébergement, le service de messagerie pour les notifications et OpenAI, notre prestataire d’IA, lorsque vous échangez avec l’assistant public ou lorsqu’un administrateur utilise l’assistant de recherche interne décrit ci-dessus. Les formulaires ordinaires ne sont pas transmis automatiquement au prestataire d’IA. Les services de mesure et de publicité effectivement configurés sont indiqués plus bas et ne se chargent qu’après votre choix.'],
                    ['title' => 'Sécurité du site', 'text' => 'Les échanges avec le site passent par HTTPS. Les pièces jointes des demandes sont conservées dans l’espace privé de l’application ÉMET, hors de la racine publique du site, et leur consultation est réservée aux comptes administrateurs autorisés. L’hébergement du site est fourni par IONOS. L’hébergement d’une application réalisée pour un client fait l’objet d’un choix distinct dans sa proposition.'],
                    ['title' => 'Durées de conservation et suppression', 'text' => 'Les messages de l’assistant non transmis à l’équipe restent dans la session technique du site pendant au plus deux heures d’inactivité ; les sessions expirées sont supprimées lors de la purge quotidienne. Une demande perdue ou refusée est supprimée automatiquement 12 mois après sa clôture. Une demande de prospect non convertie et restée ouverte est supprimée automatiquement après trois ans sans nouveau contact entrant. Les pièces jointes d’une demande close sont retirées après 90 jours ; elles sont également supprimées lorsqu’un dossier arrivé à son échéance est purgé. Lorsqu’un contrat est conclu, les données nécessaires à son exécution restent accessibles pendant la relation contractuelle. Les contrats et échanges commerciaux nécessaires à la preuve sont ensuite archivés de façon restreinte pendant cinq ans ; les factures et pièces comptables sont conservées pendant dix ans à partir de la clôture de l’exercice concerné. Ces archives contractuelles ne sont pas effacées par la purge automatique des demandes sans suite : elles sont examinées et supprimées séparément à l’échéance applicable. Le prestataire d’IA applique séparément les durées de journaux de sécurité décrites ci-dessus.'],
                    ['title' => 'Vos droits et l’exercice de vos choix', 'text' => 'Vous pouvez demander l’accès à vos données, leur rectification ou leur effacement, la limitation du traitement et, lorsque le droit s’applique, leur portabilité ou vous opposer à un traitement fondé sur l’intérêt légitime. Vous pouvez retirer à tout moment un accord donné pour une finalité reposant sur le consentement. Écrivez à contact@emet-analytics.com ou à ORVAN INTERVENTION, 16 rue Paul Rougiers, 83170 Tourves. Vous pouvez également adresser une réclamation à la CNIL.'],
                    ['title' => 'Traceurs et campagnes', 'text' => 'Les traceurs facultatifs de mesure d’audience ou de publicité sont désactivés avant votre accord. Vous pouvez accepter, refuser ou personnaliser votre choix, puis le modifier depuis le lien « Préférences cookies » en bas de page. Si ces services sont activés, ils peuvent recevoir des informations de navigation et des événements de parcours : consultation d’une offre ou d’un projet, ouverture de l’assistant, début d’un formulaire, clic sur un bouton ou un moyen de contact, puis demande effectivement transmise. Le site ne leur envoie pas le texte des formulaires, le contenu du chat, votre e-mail ou votre numéro de téléphone dans ses événements de mesure. Les services configurés sont nommés ci-dessous.'],
                ],
                'cta' => 'Poser une question', 'cta_route' => 'requests.create.project',
            ],
            'mentions-legales' => [
                'title' => 'Mentions légales', 'eyebrow' => 'Informations sur l’éditeur', 'draft' => true,
                'description' => 'ÉMET Analytics est une activité numérique conçue et exploitée par ORVAN INTERVENTION. Les informations ci-dessous identifient l’éditeur et l’hébergeur du site.',
                'sections' => [
                    ['title' => 'Éditeur', 'text' => 'ORVAN INTERVENTION, qui exploite l’activité numérique ÉMET Analytics.'],
                    ['title' => 'Directeur de publication', 'text' => 'Sasha Bellalou.'],
                    ['title' => 'Hébergeur', 'text' => '1&1 IONOS SARL · 7 place de la Gare · BP 70109 · 57201 Sarreguemines Cedex · France · Tél. 0970 808 911.'],
                    ['title' => 'Contact', 'text' => 'contact@emet-analytics.com. Le numéro téléphonique d’ÉMET sera ajouté dès qu’il sera choisi.'],
                    ['title' => 'TVA', 'text' => 'TVA non applicable, article 293 B du CGI.'],
                ],
                'cta' => 'Contacter ÉMET', 'cta_route' => 'pages.contact',
            ],
            'qui-sommes-nous' => [
                'title' => 'Qui est derrière ÉMET', 'eyebrow' => 'Le fondateur', 'author' => 'Écrit par', 'meta_title' => 'Qui est derrière ÉMET : le fondateur | ÉMET Analytics', 'meta_description' => 'ÉMET Analytics a été fondé à Tourves, dans le Var, par Sasha Bellalou. Avant de construire pour d’autres entreprises, ÉMET a construit ORVAN et Martha.',
                'description' => 'Je m’appelle Sasha Bellalou. ÉMET Analytics, c’est moi, à Tourves, dans le Var. Avant de construire des applications pour d’autres entreprises, j’en ai construit pour la mienne.',
                'sections' => [
                    ['title' => 'ORVAN Intervention : l’entreprise qui a tout déclenché', 'text' => 'J’ai créé ORVAN Intervention, une entreprise de missions locales dans le Var : nettoyage, courses, livraisons, transport. Pour la faire tourner, j’ai construit le système qui la pilote de bout en bout.', 'items' => [
                        'La prise de commande, sur trois canaux : un assistant IA qui pose les bonnes questions et prépare un récapitulatif, un parcours guidé qui collecte les mêmes informations étape par étape, et un standard téléphonique qui gère le menu, les horaires, le transfert d’appel et le suivi des messages.',
                        'Un prix calculé avant toute confirmation, selon le service, l’adresse, la durée et le trajet, avec un vrai calcul de distance. Quand le prix n’est pas certain, la demande devient une « mission à étudier », et aucune carte bancaire n’est sollicitée.',
                        'Un paiement en quatre temps : préparation, autorisation de la carte, encaissement, puis rapprochement. Les événements de paiement sont signés et contrôlés contre les doublons.',
                        'Les intervenants : candidatures, validation, compétences, zones et disponibilités. Chaque mission est proposée aux bons profils, et leurs réponses sont suivies.',
                        'Le suivi de la mission : un lien personnel pour le client, des statuts qui ne changent que par des transitions contrôlées, les photos et les documents, la lecture automatique des tickets de caisse, et une facture PDF à la clôture.',
                        'Le pilotage : un assistant interne retrouve les dossiers et prépare des actions dans une file de validation, et rien ne part sans mon accord. S’y ajoutent les relances, les rapports quotidiens et la surveillance de l’état du système.',
                    ]],
                    ['title' => 'Une reconstruction complète, module par module', 'items' => [
                        'La première version, je l’ai écrite vite, pour faire tourner l’entreprise. Puis je l’ai entièrement reconstruite sur Laravel, module par module : intervenants, clients, missions et documents, attribution, finance et paiements, communications, téléphonie, planification et surveillance, API… Le plan d’architecture date du 30/07/2026. Les premiers modules ont été validés du 31/07 au 04/08, et la bascule vers la nouvelle version a commencé le 09/08/2026. ORVAN tourne depuis juin 2026 ; sa version actuelle depuis le 09/08/2026, et ses nouvelles pages publiques sont en ligne depuis le 08/10/2026.',
                        'Toutes les opérations passent par un point d’entrée unique. Chaque action est contrôlée par des droits selon le rôle et inscrite dans un historique.',
                        'L’agent IA de pilotage a ses propres limites : il ne peut ni s’attribuer des droits, ni toucher au code.',
                        'Au comptage du 14/12/2026, son code compte environ 41 500 lignes, et plus de 1 000 tests automatiques vérifient l’ensemble ; pendant la bascule, des tests ont aussi comparé la nouvelle version au comportement exact de l’ancienne.',
                    ]],
                    ['title' => 'Martha : piloter toute une entreprise depuis une conversation', 'items' => [
                        'Martha est née du même besoin, en plus large. C’est une application de gestion agentique, en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026) et en développement actif : environ 299 000 lignes, code et tests compris, dont environ 133 000 pour le moteur (comptage du 13/12/2026), et 4 105 tests automatiques (suite complète du 15/12/2026). Elle est construite sur Node.js, TypeScript et PostgreSQL.',
                        'Elle compte six espaces métier : pilotage et décisions ; clients, ventes et commandes ; projets ; finance ; équipe et calendrier ; documents et connaissances. Des modules spécialisés s’y ajoutent selon les besoins : achats, stock, fabrication, qualité, logistique, maintenance, ressources humaines.',
                        'L’IA de Martha ne fait pas n’importe quoi. Elle retrouve seulement le contexte auquel elle a droit, appelle une fonction définie, et passe par les droits, les budgets et les confirmations. Chaque opération est enregistrée dans un journal qu’on ne peut pas effacer.',
                        'Elle distingue toujours une réponse, une proposition et une action réellement faite.',
                    ]],
                    ['title' => 'ÉMET : ce savoir-faire, pour votre entreprise', 'text' => 'Ces systèmes ont été construits pour mes propres activités : ORVAN est la plateforme de services que j’ai construite et qui tourne en ligne. ÉMET les met au service d’autres entreprises. L’Édition Fondateur reprend l’interface de discussion de Martha, à votre nom, reliée à trois fonctions de votre métier.'],
                    ['title' => 'Me joindre', 'text' => 'Tourves (Var). Du lundi au jeudi de 10 h à 18 h, le vendredi de 8 h à 12 h.', 'phone' => '07 71 46 80 87'],
                ],
                'cta' => 'Parler d’un projet', 'cta_route' => 'requests.create.project',
            ],
            'conditions-commerciales' => [
                'title' => 'Conditions commerciales', 'eyebrow' => 'Prestations aux professionnels', 'draft' => true, 'meta_description' => 'Les conditions commerciales d’ÉMET : devis, paiement en trois étapes, livraison, droits sur les créations, garantie et responsabilité.',
                'description' => 'Version du 29 novembre 2026 (mise à jour : la passation IA), applicable aux devis émis à partir de sa publication. Les offres ÉMET sont conçues principalement pour les professionnels. Avant toute commande, le devis expose le périmètre, le calendrier, les paiements, la livraison et les conditions d’arrêt du projet. Le formulaire du site reste une prise de contact.',
                'sections' => [
                    ['title' => 'À qui s’adressent ces conditions ?', 'text' => 'Les offres ÉMET sont actuellement proposées aux entreprises, indépendants et organisations qui demandent une solution pour leur activité. Un particulier peut nous présenter son besoin, mais le formulaire du site ne conclut pas de contrat à titre personnel et ne déclenche ni commande ni paiement. Le devis identifie le client et la qualité dans laquelle il contracte. Si un contrat relève du droit de la consommation, ses informations et protections sont communiquées avant sa conclusion.'],
                    ['title' => 'Droit de rétractation de certains professionnels', 'text' => 'Lorsqu’un contrat est conclu hors établissement avec un professionnel employant cinq salariés au plus, et que son objet n’entre pas dans le champ de son activité principale, certaines règles du droit de la consommation, dont le droit de rétractation, peuvent s’appliquer. Si cette situation se présente, les informations et modalités correspondantes sont fournies avant l’acceptation du devis.'],
                    ['title' => 'Demande, devis et commande', 'text' => 'L’envoi d’un formulaire, d’un devis à comparer ou d’une demande de rappel ne vaut ni devis accepté, ni commande ferme, ni paiement. Avant tout démarrage, la proposition acceptée précise le client, le périmètre, les livrables, les exclusions, les dépendances, le calendrier, le prix et les conditions de règlement. Toute modification de périmètre fait l’objet d’un accord écrit et peut modifier le prix ou le délai.'],
                    ['title' => 'Premier périmètre de l’Édition Fondateur', 'items' => ['Le socle comprend une application web privée, la base d’interface chat de Martha adaptée en marque blanche, une IA reliée aux fonctions convenues, des comptes et droits d’accès ainsi qu’un tableau de bord.', 'Trois fonctions métier essentielles sont définies avec le client à partir des familles choisies. Ces familles ne sont pas des modules standard : ÉMET adapte les données, étapes, accès et règles au processus décrit dans la proposition.', 'Martha reste un produit ÉMET distinct. L’offre ne transfère pas son produit complet, toutes ses pages, ses fonctions, ses données ou son architecture ; le périmètre réutilisable et les droits applicables aux éléments préexistants sont précisés au devis et au contrat.', 'Le nombre de comptes, les rôles, les volumes, les routines simples, les données et les actions autorisées à l’IA sont précisés dans le devis.', 'Si l’une des trois fonctions nécessite un service tiers disposant d’une API, sa connexion est incluse dans le périmètre écrit. Le paiement en ligne et la liaison bancaire passent par un prestataire agréé, sur le compte du client. Les abonnements, commissions et consommations restent à la charge du client. Les services sans API, les reprises complexes de données et les intégrations entre plusieurs logiciels sont étudiés séparément. La téléphonie, la facturation réglementaire native, l’application mobile native et WhatsApp ne sont pas compris dans le prix de départ.']],
                    ['title' => 'Prix et prestations présentés', 'text' => 'Les prix publiés sont des prix nets : la TVA n’est pas applicable (art. 293 B du CGI), en raison de la franchise en base. L’Édition Fondateur suit ce calendrier public : '.$founderSchedule.'. Les dates des '.$founderPricing['increase_count_words'].' hausses sont fixées et annoncées à l’avance ; elles ne dépendent pas du nombre de clients. Le devis confirme le contenu, les éventuels éléments hors cadre et sa durée de validité avant tout engagement. L’Immersion ÉMET débute à 150 € la demi-journée ou 300 € la journée, hors éventuels frais de déplacement convenus avant l’intervention. Les autres prix publiés sur la page Tarifs sont les suivants : diagnostic ou reprise d’une application faite avec une IA : 199 € ; outil ciblé : de 399 à 790 € ; Application Pro : à partir de 4 290 € ; Plateforme : à partir de 7 490 € ; plateforme de la taille d’ORVAN : de 14 490 à 23 490 €, à titre indicatif, après cadrage ; cadrage d’architecture : 799 € ; marque blanche pour les agences : 1 490 € ; modules : une fonction en plus 490 €, une intégration standard 390 €, le paiement intégré 1 290 €, un portail client 790 €, une application installable sur téléphone 590 € ; maintenance : 100 € par mois ; Atelier continu : 490 € par mois. Les prix « à partir de » et les fourchettes sont des repères : le devis fixe le prix après le cadrage. Les développements sur mesure sont chiffrés après étude.'],
                    ['title' => 'Validité du tarif proposé', 'text' => 'Les demandes sont possibles à tout moment. Pour l’Édition Fondateur, le tarif du palier en vigueur à la date de réception d’une demande complète sert de référence à la proposition, si le besoin relève du premier périmètre. Les besoins supplémentaires sont chiffrés séparément. Une hausse ultérieure du calendrier ne modifie pas un devis encore valable et accepté dans le délai qu’il indique. La simple visite du site ou une conversation sans demande transmise ne réserve pas un tarif. Un devis Édition Fondateur émis avant le 29 novembre 2026 et non encore accepté est ramené à 2 190 €.'],
                    ['title' => 'Paiement de l’Édition Fondateur', 'items' => ['Le prix du devis est réparti en trois échéances : 30 % à la commande, après acceptation du devis ; 40 % à la présentation d’une version fonctionnelle en environnement de test ; 30 % à la livraison finale, après la recette prévue au devis.', 'À titre d’exemple, pour le tarif en vigueur de '.$founderPricing['current']['price_label'].' €, les échéances sont de '.$founderPricing['installments'][0]['label'].' €, '.$founderPricing['installments'][1]['label'].' € puis '.$founderPricing['installments'][2]['label'].' €. Le calcul suit le prix et le périmètre inscrits dans le devis accepté : un autre palier ou des fonctions hors cadre changent les montants.', 'Chaque étape est facturée. Le règlement s’effectue par virement bancaire SEPA aux coordonnées figurant sur la facture. Sauf délai différent inscrit au devis, les factures sont payables sous 30 jours calendaires après leur émission. Le travail commence après acceptation du devis, réception de l’acompte et mise à disposition des éléments nécessaires.', 'Pour une mission sur mesure ou une prestation différente, le devis indique son propre échéancier.']],
                    ['title' => 'Retard de paiement', 'text' => 'Tout retard entraîne, de plein droit et sans rappel, des pénalités calculées au taux de refinancement de la BCE applicable, majoré de dix points, sans être inférieur à trois fois le taux d’intérêt légal, ainsi que l’indemnité forfaitaire légale de 40 € pour frais de recouvrement. Aucun escompte n’est accordé sauf mention écrite sur le devis.'],
                    ['title' => 'Annulation, arrêt du projet et remboursements', 'text' => 'Si le client demande l’arrêt d’un projet professionnel après sa commande, ÉMET suspend les travaux et établit un décompte des prestations réalisées ainsi que des dépenses externes non annulables prévues au devis. Les sommes déjà versées sont imputées sur ce décompte ; tout trop-perçu correspondant à des prestations non réalisées est remboursé. Si un solde reste dû au titre du travail réalisé, il est facturé. En cas d’impossibilité imputable à ÉMET de livrer une partie convenue, les parties cherchent d’abord une correction ou une solution de remplacement ; si le contrat prend fin, la partie non exécutée est régularisée. Cette règle commerciale ne réduit aucun droit légal de rétractation ou autre protection qui s’appliquerait au client.'],
                    ['title' => 'Droit de rétractation et formulaire type', 'text' => 'Si un contrat à distance ou hors établissement relève du droit de la consommation, le délai de rétractation applicable à une prestation de services est de 14 jours à compter de la conclusion du contrat. Certains professionnels peuvent bénéficier de ces règles dans les situations décrites ci-dessus. Le client peut notifier sa décision sans motif par une déclaration claire à contact@emet-analytics.com ou à ORVAN INTERVENTION, 16 rue Paul Rougiers, 83170 Tourves ; le formulaire type ci-dessous est facultatif. Lorsque ces règles s’appliquent, un démarrage avant la fin du délai n’a lieu qu’à la demande expresse du client, consignée par écrit avant le démarrage. Si le client se rétracte ensuite, la somme due est proportionnelle au service déjà fourni jusqu’à sa notification, dans les conditions prévues par la loi. Pour une prestation entièrement exécutée avant la fin du délai, la perte du droit suppose le consentement exprès préalable du client et sa reconnaissance de cette conséquence. Le remboursement dû après rétractation est effectué au plus tard dans les 14 jours suivant la notification, par le même moyen de paiement sauf accord exprès pour un autre moyen.'],
                    ['title' => 'Formulaire type de rétractation', 'items' => ['À l’attention de ORVAN INTERVENTION — activité ÉMET Analytics, 16 rue Paul Rougiers, 83170 Tourves, contact@emet-analytics.com.', 'Je vous notifie ma rétractation du contrat de prestation de services suivant : ____________________. Commandé ou accepté le : ____________________. Nom du client : ____________________. Adresse : ____________________. Date : ____________________. Signature (uniquement en cas de notification sur papier) : ____________________.']],
                    ['title' => 'Réalisation, retours et réception', 'text' => 'Pour l’Édition Fondateur, la livraison est prévue en 7 à 15 jours après validation écrite du périmètre. Ce délai suppose la remise des éléments et accès nécessaires ; si les éléments ou validations attendus du client tardent, le calendrier est ajusté d’autant. Le devis précise les étapes, les validations attendues, les éléments à fournir et le calendrier exact. Le client dispose de cinq jours ouvrés après la présentation d’un jalon de recette pour transmettre par écrit son acceptation ou une liste claire des écarts reproductibles par rapport au périmètre convenu. ÉMET corrige les écarts inclus et représente la version concernée. Les demandes de nouvelles fonctions ou les changements de choix déjà validés sont chiffrés séparément.'],
                    ['title' => 'Droits sur les créations', 'text' => 'Le devis précise les droits cédés ou concédés sur les créations propres au client ainsi que leur destination, leur durée, leur territoire et les usages autorisés. Le paiement intégral conditionne la prise d’effet des droits qui y sont prévus. Les composants préexistants, outils réutilisables, logiciels libres et services tiers restent soumis à leurs licences ou conditions propres. Les données du client restent les siennes.'],
                    ['title' => 'Accès aux données et sortie', 'text' => 'Le client conserve la maîtrise des données qu’il confie à son application. La proposition précise les accès administrateur remis et la manière de récupérer les données dans un format courant. En mode d’exploitation géré par ÉMET, un export des données du client est organisé à la fin du service ; l’aide à une migration complexe vers un autre prestataire est chiffrée séparément. Les copies conservées pour les seules obligations légales suivent les durées indiquées dans la politique de confidentialité et le contrat.'],
                    ['title' => 'Hébergement, maintenance et services externes', 'text' => 'Le mode d’hébergement, les responsabilités, la maintenance, les sauvegardes et les conditions de sortie sont indiqués dans la proposition. Ils ne sont inclus que s’ils sont expressément prévus. Les consommations d’API d’IA, SMS, téléphonie, stockage ou autres services tiers sont facturées séparément ou directement au client selon le montage choisi. Si ÉMET traite des données personnelles pour le compte du client, les obligations correspondantes sont précisées dans un accord dédié.'],
                    ['title' => 'Passation IA de l’Édition Fondateur', 'items' => ['La passation IA est incluse dans l’Édition Fondateur : ÉMET installe chez le client un outil d’IA (par exemple Claude Code, Codex ou Antigravity) avec une session réservée à la maintenance de son application, écrit son fichier d’instructions (la construction de l’application, les règles, les tests, le retour arrière) et anime une séance guidée en visioconférence. Une séance sur place en PACA est possible en option, sur devis.', 'L’abonnement à l’outil d’IA est souscrit et payé par le client, au prix de son éditeur.', 'La passation IA convient aux petites évolutions, pas aux refontes. ÉMET guide et forme le client, sans promettre une autonomie totale.', 'Les modifications que le client fait lui-même avec l’IA après la livraison sont sous sa responsabilité et sortent de la garantie corrective. ÉMET l’aide à garder une sauvegarde et un retour arrière avant toute modification.', 'Les accès et les secrets (mots de passe, clés d’API) restent chez le client.']],
                    ['title' => 'Garantie corrective', 'text' => 'Pour l’Édition Fondateur, ÉMET corrige pendant 30 jours à compter de la réception les anomalies reproductibles des fonctions prévues au devis. Le client les signale à contact@emet-analytics.com avec les éléments permettant de les reproduire. Les évolutions de périmètre, incidents propres à un service tiers et modifications apportées par le client, y compris celles faites avec l’IA de maintenance après la livraison, sont étudiés séparément. La proposition d’une mission sur mesure précise sa propre garantie.'],
                    ['title' => 'Responsabilité', 'text' => 'ÉMET répond des dommages directs, prévisibles lors de la conclusion du contrat, résultant d’un manquement contractuel qui lui est imputable. Sa responsabilité contractuelle totale, tous préjudices et réclamations confondus au titre d’un devis, est limitée au prix total de ce devis. Sont exclus les préjudices indirects, notamment les pertes de bénéfices, les pertes d’opportunités commerciales et les pertes de clientèle, lorsqu’ils présentent un caractère indirect. ÉMET ne répond pas des interruptions ou défaillances des services tiers qui ne lui sont pas imputables ; cette exclusion ne couvre pas les fautes qui lui seraient personnellement imputables dans leur intégration ou leur configuration. Ces limitations et exclusions ne s’appliquent pas en cas de faute lourde ou dolosive, ni lorsque la loi interdit de limiter la responsabilité. Elles ne peuvent avoir pour effet de priver de sa substance une obligation essentielle d’ÉMET.'],
                    ['title' => 'Droit applicable et réclamations', 'text' => 'Les prestations contractées à titre professionnel sont soumises au droit français. En cas de difficulté, les parties cherchent d’abord une solution écrite et amiable ; à défaut, les juridictions compétentes sont déterminées par les règles applicables. Le devis accepté et ses annexes prévalent sur les présentes conditions pour les seuls points qu’ils modifient expressément.'],
                ],
                'cta' => 'Parler d’un projet', 'cta_route' => 'requests.create.project',
            ],
        ];
    }

    /** @return list<array{title: string, description: string}> */
    private function customCatalogue(): array
    {
        return [
            ['title' => 'Clients et commerce', 'description' => 'Organisations, contacts, prospects, pipeline, rendez-vous, catalogue, tarifs, offres, devis, commandes, abonnements, fidélisation et satisfaction.'],
            ['title' => 'Projets et opérations', 'description' => 'Projets, tâches, planning, missions, interventions, checklists, livrables, capacité, qualité, incidents et affectations.'],
            ['title' => 'Documents et connaissance', 'description' => 'Fichiers, dossiers, modèles, génération de documents, recherche, extraction, versions, classement, archivage et base de connaissance.'],
            ['title' => 'Communications', 'description' => 'Courriels, brouillons, modèles, pièces jointes, SMS, messageries, téléphonie, transcriptions et transfert à un collaborateur.'],
            ['title' => 'Marketing et acquisition', 'description' => 'Campagnes, audiences, contenus, formulaires, acquisition de prospects, conversions, publicité et analytics.'],
            ['title' => 'Finance et gestion administrative', 'description' => 'Trésorerie, transactions, dépenses, budgets, rapprochements, devis, factures, paiements, marges, prévisions et exports.'],
            ['title' => 'Achats, stock et logistique', 'description' => 'Fournisseurs, achats, entrepôts, emplacements, stocks, mouvements, inventaires, préparation, expédition, livraison et retours.'],
            ['title' => 'Équipe et ressources humaines', 'description' => 'Employés, prestataires, candidats, recrutement, intégration, planning, absences, congés, compétences et formation.'],
            ['title' => 'Production, qualité et maintenance', 'description' => 'Fabrication, nomenclatures, ordres, composants, capacité, contrôles qualité, traçabilité, maintenance et équipements.'],
            ['title' => 'Support et service client', 'description' => 'Tickets, priorités, affectations, réponses, niveaux de service, satisfaction, escalades et base de connaissance.'],
            ['title' => 'E-commerce et espaces externes', 'description' => 'Catalogue, boutique, comptes clients, commandes, paiements, portails client, portails partenaires, formulaires et contenus.'],
            ['title' => 'Pilotage et reporting', 'description' => 'Tableaux de bord, indicateurs, rapports, graphiques, filtres, exports, alertes, analyses et synthèses préparées par IA.'],
            ['title' => 'Données et migrations', 'description' => 'Import CSV/Excel, reprise d’historique, synchronisation API, déduplication, mapping, migration, recherche et exports.'],
            ['title' => 'IA intégrée', 'description' => 'Assistant conversationnel, analyse de données, génération de documents, recherche, assistants spécialisés et routines.'],
            ['title' => 'Automatisation et workflows', 'description' => 'Déclencheurs, planification, événements, webhooks, validations humaines, conditions, délais, reprises et suivi d’exécution.'],
            ['title' => 'Connexions et intégrations', 'description' => 'Services IA, suites bureautiques, paiement, banque, courriel, téléphonie, publicité, e-commerce, CRM, comptabilité, stockage et logiciels métier.'],
            ['title' => 'Exécution numérique avancée', 'description' => 'Navigation web contrôlée, interactions avec des outils sans API, génération de code, scripts, création de fichiers et intégrations particulières.'],
            ['title' => 'Sécurité et administration', 'description' => 'Utilisateurs, rôles, permissions, authentification, MFA, historique, audit, sauvegardes, restauration, export et rétention.'],
            ['title' => 'Plusieurs sociétés, activités ou marques', 'description' => 'Séparation et pilotage de plusieurs structures, avec leurs règles, budgets, décisions et vues de portefeuille.'],
        ];
    }
}
