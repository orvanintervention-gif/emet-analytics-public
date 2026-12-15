@php
    $documentTitle = $metaTitle ?? ($page['meta_title'] ?? ($page['title'] ?? $title ?? 'ÉMET Analytics, studio d’ingénierie logicielle IA-native'));
    // Constat 8 de l'audit du 29/11 : le nom d'ÉMET dans chaque titre.
    if (! str_contains($documentTitle, 'ÉMET')) {
        $documentTitle = rtrim($documentTitle, '.').' | ÉMET Analytics';
    }
    $documentDescription = $metaDescription ?? ($page['meta_description'] ?? null) ?? ($page['description'] ?? 'ÉMET Analytics lance une nouvelle offre d’applications métier privées avec IA, fondée sur des systèmes conçus et développés pour ses propres activités.');
    $isDraftPage = $page['draft'] ?? false;
    $isFormPage = request()->routeIs('requests.*', 'callback.*', 'appointments.*', 'estimators.*', 'estimator.*');
    $isLabPage = request()->routeIs('lab.*') || request()->is('lab', 'lab/*');
    $isIndexable = (bool) ($siteSettings['public_indexable'] ?? config('emet.public_indexable')) && ! $isDraftPage && ! $isFormPage && ! $isLabPage;
    $robotsContent = $isIndexable ? ($page['robots'] ?? 'index,follow') : 'noindex,nofollow';
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1220">
    <meta name="description" content="{{ $documentDescription }}">
    <meta name="robots" content="{{ $robotsContent }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $documentTitle }}">
    <meta property="og:description" content="{{ $documentDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/emet-partage-2026.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="ÉMET Analytics — Vos opérations réunies dans une application à vous">
    <meta property="og:locale" content="fr_FR">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $documentTitle }}">
    <meta name="twitter:description" content="{{ $documentDescription }}">
    <meta name="twitter:image" content="{{ asset('images/emet-partage-2026.jpg') }}">
    <title>{{ $documentTitle }}</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png" sizes="96x96">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" sizes="any">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261103-starfield-site-1">
    <link rel="stylesheet" href="{{ asset('css/case-studies.css') }}?v=20261129-jouables-1">
    <link rel="stylesheet" href="{{ asset('css/emet-visual-refresh.css') }}?v=20261215-auteur-1">
    <link rel="stylesheet" href="{{ asset('css/lab.css') }}?v=20261126-lab-25">
    <link rel="stylesheet" href="{{ asset('css/cosmos.css') }}?v=20261129-audit-1">
    @if (! empty($organizationJsonLd))
        @php
            $organizationData = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
                'name' => 'ÉMET Analytics',
                'alternateName' => 'EMET Analytics',
                'url' => url('/'),
                'logo' => asset('images/emet-analytics-logo.png'),
                'email' => 'contact@emet-analytics.com',
                'areaServed' => ['@type' => 'Country', 'name' => 'France'],
                'description' => 'Applications de gestion sur mesure pour les petites entreprises : demandes clients, devis, planning, suivi des interventions. Partout en France, à distance.',
                // Plan 154 (S2, 15/12/2026) : le fondateur, relié à sa page /sasha-bellalou et à ses données Person.
                'founder' => \App\Support\FounderProfile::personReference(),
                'sameAs' => [\App\Support\FounderProfile::COMPANY_LINKEDIN],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($organizationData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endif
    @if (request()->routeIs('pages.faq') && ! empty($page['sections']))
        @php
            $faqEntities = collect($page['sections'])
                ->filter(fn ($section) => filled($section['title'] ?? null) && filled($section['text'] ?? null))
                ->map(fn ($section) => ['@type' => 'Question', 'name' => $section['title'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $section['text']]])
                ->values()->all();
            $faqData = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntities];
        @endphp
        @if ($faqEntities !== [])
            <script type="application/ld+json">{!! json_encode($faqData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @endif
    @endif
    @stack('head')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/site.js') }}?v=20261129-methode-1" defer></script>
    @if (config('emet.assistant.enabled'))
        <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/emet-chat.js') }}?v=20261129-audit-1" defer></script>
    @endif
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <header class="site-header">
        <div class="shell nav-row">
            <a class="brand" href="{{ route('home') }}" aria-label="ÉMET Analytics, accueil">
                <img class="brand-logo" src="{{ asset('images/emet-analytics-logo.png') }}" alt="" aria-hidden="true" width="500" height="200">
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
                <span class="sr-only">Ouvrir le menu</span><span class="menu-icon" aria-hidden="true"></span>
            </button>
            <nav class="main-nav" id="main-nav" aria-label="Navigation principale">
                <a class="nav-link {{ request()->routeIs('offers.founder', 'requests.create.founder') ? 'active' : '' }}" href="{{ route('offers.founder') }}">Édition Fondateur</a>
                <a class="nav-link {{ request()->routeIs('pages.pricing') ? 'active' : '' }}" href="{{ route('pages.pricing') }}">Tarifs</a>
                <a class="nav-link nav-link-method {{ request()->routeIs('pages.method') ? 'active' : '' }}" href="{{ route('pages.method') }}">Méthode</a>
                <a class="nav-link {{ request()->routeIs('offers.custom', 'requests.create.custom') ? 'active' : '' }}" href="{{ route('offers.custom') }}">Sur mesure</a>
                <a class="nav-link {{ request()->routeIs('pages.immersion') ? 'active' : '' }}" href="{{ route('pages.immersion') }}">Immersion</a>
                <a class="nav-link {{ request()->routeIs('pages.environment', 'requests.create.environment') ? 'active' : '' }}" href="{{ route('pages.environment') }}">Environnement IA</a>
                <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Réalisations</a>
                <a class="nav-link {{ request()->routeIs('projects.martha') ? 'active' : '' }}" href="{{ route('projects.martha') }}">Martha</a>
                <a class="nav-link {{ request()->routeIs('particuliers', 'particuliers.*') ? 'active' : '' }}" href="{{ route('particuliers') }}">Particuliers</a>
            </nav>
            @include('site.partials.booking-link', ['class' => 'button button-small button-gold header-cta'])
        </div>
    </header>

    @if (session('status'))
        <div class="shell alert-success" role="status">{{ session('status') }}</div>
    @endif
    @yield('content')

    <footer class="site-footer">
        <div class="shell footer-grid">
            <a class="brand footer-brand" href="{{ route('home') }}" aria-label="ÉMET Analytics, accueil"><img class="brand-logo" src="{{ asset('images/emet-analytics-logo.png') }}" alt="" aria-hidden="true" width="500" height="200"></a>
            <p>Des applications métier conçues autour de votre activité.</p>
            <a href="mailto:{{ $siteSettings['contact_email'] }}">{{ $siteSettings['contact_email'] }}</a>
            @if (filled($siteSettings['phone'] ?? null))<a href="tel:{{ preg_replace('/[^+0-9]/', '', $siteSettings['phone']) }}">{{ $siteSettings['phone'] }}</a>@endif
            <nav class="footer-links" aria-label="Pages utiles et informations">
                <a href="{{ route('pages.about') }}">Qui est derrière ÉMET</a>
                <a href="{{ route('pages.sasha') }}">Sasha Bellalou, fondateur</a>
                <a href="{{ route('pages.method') }}">Comment on travaille</a>
                <a href="{{ route('pages.autonomy') }}">Hébergement et transmission</a>
                <a href="{{ route('pages.privacy') }}">Confidentialité</a>
                <a href="{{ route('pages.terms') }}">Conditions commerciales</a>
                <a href="{{ route('pages.legal') }}">Mentions légales</a>
                <a href="{{ route('pages.contact') }}">Contact</a>
                <a href="{{ route('pages.pricing') }}">Tarifs</a>
                <a href="{{ route('particuliers') }}">Particuliers</a>
                <a href="{{ route('particuliers.terms') }}">Conditions de vente Particuliers</a>
                <a href="{{ route('machine') }}">La machine du cerveau (vidéo)</a>
                <a href="{{ route('pages.comparison') }}">Comparer des logiciels</a>
                <a href="{{ route('playables.index') }}">Exemples à essayer</a>
                <a href="{{ route('pages.faq') }}">Questions fréquentes</a>
                <a href="{{ route('pages.digital-aids') }}">Aides au numérique</a>
                <a href="{{ route('pages.var') }}">Zone d’intervention</a>
                <button class="footer-cookie-button" type="button" data-cookie-open>Préférences cookies</button>
            </nav>
            <span class="footer-note">© {{ now()->year }} ÉMET Analytics, activité numérique exploitée par ORVAN INTERVENTION · Une demande en ligne n’est pas une commande confirmée.</span>
        </div>
    </footer>

    @if (config('emet.assistant.enabled'))
        @include('site.assistant')
    @endif

    <section class="cookie-banner" data-cookie-banner hidden aria-labelledby="cookie-banner-title">
        <div class="cookie-banner-copy">
            <p class="eyebrow">Vos choix de confidentialité</p>
            <h2 id="cookie-banner-title">Vous choisissez les traceurs.</h2>
            <p>Les traceurs facultatifs de mesure d’audience et de publicité restent désactivés sans votre accord. Vous pourrez changer d’avis à tout moment.</p>
        </div>
        <div class="cookie-banner-actions">
            <button class="button button-gold" type="button" data-cookie-reject>Tout refuser</button>
            <button class="button button-text" type="button" data-cookie-customize>Personnaliser</button>
            <button class="button button-gold" type="button" data-cookie-accept>Tout accepter</button>
        </div>
    </section>

    <dialog class="cookie-dialog" data-cookie-dialog aria-labelledby="cookie-dialog-title">
        <div class="cookie-dialog-content">
            <p class="eyebrow">Paramètres de confidentialité</p>
            <h2 id="cookie-dialog-title">Choisir les traceurs autorisés</h2>
            <p>Les traceurs facultatifs ne sont chargés qu’après votre accord. Vous pouvez enregistrer un choix distinct pour la mesure d’audience et la publicité.</p>
            <div class="cookie-providers">
                <strong>Services facultatifs configurés :</strong>
                <ul>
                    @if (config('emet.tracking.google_analytics_id'))<li>Google Analytics — mesure d’audience</li>@endif
                    @if (config('emet.tracking.google_ads_id'))<li>Google Ads — publicité et conversions</li>@endif
                    @if (config('emet.tracking.meta_pixel_id'))<li>Meta Pixel — publicité et conversions</li>@endif
                    @unless (config('emet.tracking.google_analytics_id') || config('emet.tracking.google_ads_id') || config('emet.tracking.meta_pixel_id'))<li>Aucun service facultatif n’est configuré actuellement.</li>@endunless
                </ul>
            </div>
            <div class="cookie-choice cookie-choice-required">
                <div><strong>Fonctionnement essentiel</strong><small>Navigation, sécurité et mémorisation de vos préférences.</small></div>
                <label><input type="checkbox" checked disabled aria-label="Traceurs essentiels toujours actifs"><span>Toujours actifs</span></label>
            </div>
            <div class="cookie-choice">
                <div><strong>Mesure d’audience</strong><small>Comprendre la fréquentation et améliorer le site.</small></div>
                <label><input type="checkbox" data-cookie-analytics><span class="sr-only">Autoriser la mesure d’audience</span></label>
            </div>
            <div class="cookie-choice">
                <div><strong>Publicité</strong><small>Mesurer les campagnes et leurs conversions.</small></div>
                <label><input type="checkbox" data-cookie-advertising><span class="sr-only">Autoriser les traceurs publicitaires</span></label>
            </div>
            <div class="cookie-dialog-actions">
                <button class="button button-gold" type="button" data-cookie-reject>Tout refuser</button>
                <button class="button button-gold" type="button" data-cookie-save>Enregistrer mon choix</button>
            </div>
        </div>
    </dialog>

    @stack('scripts')
    <span hidden data-emet-tracking
        data-google-analytics-id="{{ config('emet.tracking.google_analytics_id') }}"
        data-google-ads-id="{{ config('emet.tracking.google_ads_id') }}"
        data-google-ads-conversion-label="{{ config('emet.tracking.google_ads_conversion_label') }}"
        data-meta-pixel-id="{{ config('emet.tracking.meta_pixel_id') }}"></span>
</body>
</html>

