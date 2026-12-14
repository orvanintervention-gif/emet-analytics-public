@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/lab-martha.css') }}?v=20261130-labv2-4">
    {{-- Les couleurs choisies passent aussi aux 20 écrans de la galerie par variables CSS ; rien n'est enregistré. --}}
    <style>
        .lab-generator-gallery .lab-screen { --ls-gold: var(--generator-main, #a86d1d); --ls-gold-bright: var(--generator-accent, #e8b84f); }
        .lab-generator-gallery .lab-screen .ls-button-gold:not(:disabled) { color: var(--generator-on-main, #ffffff); }
        .lab-generator-gallery .lab-screen .ls-button-gold:hover:not(:disabled),
        .lab-generator-gallery .lab-screen .ls-button-gold:active:not(:disabled) { background: var(--ls-gold-bright); color: var(--generator-on-accent, #171716); box-shadow: 0 6px 18px color-mix(in srgb, var(--ls-gold) 25%, transparent); }
        .lab-generator-gallery .lab-screen :is(.ls-badge.is-positive, .ls-tag, .ls-role, .ls-person i) { background: color-mix(in srgb, var(--ls-gold) 16%, transparent); }
        .lab-generator-gallery .lab-screen .ls-badge.is-positive { border-color: color-mix(in srgb, var(--ls-gold) 60%, transparent); }
        .lab-generator-gallery .lab-screen :is(.ls-steps li.is-current, .ls-choice-card[aria-pressed="true"], .ls-day-choice[aria-pressed="true"], .ls-role-chips .ls-chip[aria-pressed="true"], .ls-stars button[aria-pressed="true"], .ls-bubble) { background: color-mix(in srgb, var(--ls-gold) 15%, transparent); }
        .lab-generator-gallery .lab-screen :is(.ls-steps li.is-done, .ls-requests li.is-open, .ls-rows li.is-new, .ls-stars button[aria-pressed="true"]) { border-color: color-mix(in srgb, var(--ls-gold) 50%, transparent); }
        .lab-generator-gallery .lab-screen :is(.ls-coupon, .ls-doc-stamp) { border-color: color-mix(in srgb, var(--ls-gold) 70%, transparent); }
        .lab-generator-gallery .lab-screen .ls-avatar.is-active { box-shadow: 0 0 0 3px color-mix(in srgb, var(--ls-gold) 25%, transparent); }
        .lab-generator-gallery .lab-screen input.is-valid { border-color: color-mix(in srgb, var(--ls-gold) 70%, transparent); }
        .lab-generator-gallery [data-lab-screen="catalogue-produits"] .ls-list li:not(.ls-muted-item) { border-color: color-mix(in srgb, var(--ls-gold) 45%, transparent); background: color-mix(in srgb, var(--ls-gold) 8%, transparent); }
        .lab-generator-gallery .ls-toast { border-color: color-mix(in srgb, var(--ls-gold) 50%, transparent); }
        .lab-generator-gallery .ls-brand { min-width: 0; align-items: center; }
        .lab-generator-gallery .ls-brand-custom-logo { flex: none; width: 28px; height: 28px; border-radius: 6px; object-fit: contain; background: #fff; padding: 2px; }
        .lab-generator-gallery .ls-brand-name { min-width: 0; white-space: normal; overflow-wrap: anywhere; line-height: 1.2; }
        .lab-generator-gallery .is-long-name .ls-brand-name { font-size: 11.5px; }
        .lab-generator-gallery .ls-titlebar { height: auto; min-height: 34px; padding-block: 6px; }
        .lab-generator-gallery .ls-titlebar-text { white-space: normal; overflow: visible; text-overflow: clip; overflow-wrap: anywhere; line-height: 1.3; }
    </style>
@endpush

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-core.js') }}?v=20261126-lab-31" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-examples.js') }}?v=20261125-lab-22" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-screens.js') }}?v=20261126-lab-31" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-martha-studio.js') }}?v=20261130-labv2-2" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-generator.js') }}?v=20261130-labv2-4" defer></script>
@endpush

@section('content')
<main class="content-page lab-page lab-generator-page" id="contenu">
    <section class="page-hero shell lab-hero">
        <p class="eyebrow">ÉMET Lab · générateur d’application</p>
        <h1>Votre application, <em>à vos couleurs, en 30 secondes.</em></h1>
        <p class="page-lead">Tapez le nom de votre entreprise, choisissez vos couleurs et ajoutez votre logo si vous le souhaitez : testez aussitôt votre future application interactive (tableau de bord, fiche client, devis et calendrier), sur ordinateur comme sur téléphone.</p>
        <p class="lab-hero-note"><strong>Rien n’est envoyé ni enregistré sur un serveur :</strong> tout tourne uniquement dans votre navigateur, sur des données fictives.</p>
    </section>

    <aside class="shell lab-generator-shared" data-generator-shared hidden role="note">
        <p><strong>Vous ouvrez un aperçu créé par un visiteur avec le générateur de l’ÉMET Lab.</strong> Ce n’est pas l’application de <span data-generator-shared-name>cette entreprise</span> : c’est une démonstration, sur des données fictives.</p>
    </aside>

    <section class="shell lab-generator lab-generator-elite" data-lab-generator aria-labelledby="generator-title">
        <h2 id="generator-title" class="sr-only">Personnaliser votre application de démonstration</h2>
        <form class="lab-generator-form" data-generator-form action="#" novalidate>
            <fieldset class="lab-gen-block lab-gen-block--identity">
                <legend>1. Votre identité</legend>
                <label class="lab-gen-field" for="generator-name">
                    Nom de votre entreprise
                    <input id="generator-name" name="generator_name" type="text" maxlength="40" autocomplete="organization" spellcheck="false" placeholder="Ex. : Maison Solène, Atelier Vermeer…" aria-describedby="generator-name-help">
                    <small id="generator-name-help">40 signes au plus · mis à jour en direct dans tous les écrans.</small>
                </label>
                <label class="lab-gen-field" for="generator-sector">
                    Secteur d’exemple
                    <select id="generator-sector" name="generator_sector">
                        <option value="services">Services &amp; entretien</option>
                        <option value="batiment">Artisanat &amp; dépannage</option>
                        <option value="conseil">Conseil &amp; bureau</option>
                        <option value="atelier">Commerce &amp; atelier</option>
                    </select>
                </label>
            </fieldset>

            <fieldset class="lab-gen-block lab-gen-block--colors">
                <legend>2. Vos couleurs et ambiance</legend>
                <div class="lab-generator-presets" role="group" aria-label="Couleurs proposées">
                    @foreach (['#a86d1d' => 'Or Martha', '#2563eb' => 'Bleu Atlantique', '#15803d' => 'Vert Forêt', '#c2593f' => 'Terracotta', '#6d4aff' => 'Indigo', '#334155' => 'Ardoise', '#0d9488' => 'Turquoise'] as $preset => $label)
                        <button type="button" class="lab-generator-swatch" data-generator-preset="{{ $preset }}" aria-pressed="{{ $preset === '#a86d1d' ? 'true' : 'false' }}" style="--swatch: {{ $preset }}"><span class="sr-only">{{ $label }}</span></button>
                    @endforeach
                </div>
                <div class="lab-gen-color-row">
                    <label>Principale <input name="generator_main" type="color" value="#a86d1d"></label>
                    <label>Accent <input name="generator_accent" type="color" value="#e8b84f"></label>
                </div>
                <div class="lab-gen-field">
                    <span>Ambiance de l’application</span>
                    <div class="lab-gen-segmented" role="group" aria-label="Ambiance claire ou sombre">
                        <button type="button" data-generator-theme="clair" aria-pressed="true">Ivoire clair</button>
                        <button type="button" data-generator-theme="sombre" aria-pressed="false">Sombre studio</button>
                    </div>
                </div>
                <p class="lab-generator-hint" data-generator-hint aria-live="polite" hidden>Cette teinte manque de contraste sur l’ambiance choisie : essayez une couleur plus soutenue ou changez d’ambiance.</p>
            </fieldset>

            <fieldset class="lab-gen-block lab-gen-block--logo">
                <legend>3. Votre logo (facultatif)</legend>
                <div class="lab-gen-logo-drop">
                    <span class="lab-gen-logo-thumb" data-generator-logo-thumb aria-hidden="true">M</span>
                    <div class="lab-gen-logo-controls">
                        <label class="sr-only" for="generator-logo">Importer votre logo (traité uniquement dans votre navigateur)</label>
                        <input id="generator-logo" name="generator_logo" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                        <div class="lab-gen-logo-actions">
                            <button type="button" class="lab-gen-link-btn" data-generator-logo-clear hidden>Retirer le logo</button>
                        </div>
                    </div>
                </div>
                <small class="lab-gen-help">PNG, JPG, WebP ou SVG (2 Mo max). Traité localement dans votre navigateur : jamais envoyé à un serveur, jamais inclus dans le lien de partage.</small>
            </fieldset>

            <div class="lab-gen-block lab-gen-block--share">
                <p class="lab-gen-block-title">Partager cet aperçu</p>
                <div class="lab-gen-share-row">
                    <div class="lab-gen-share-input-wrap">
                        <label for="generator-link" class="sr-only">Le lien à partager</label>
                        <input id="generator-link" data-generator-link type="text" readonly aria-describedby="generator-share-help">
                        <small id="generator-share-help" class="lab-gen-help">Le lien garde seulement le nom, le secteur et les couleurs, après le « # » de l’adresse : rien n’est transmis à notre serveur.</small>
                    </div>
                    <div class="lab-generator-actions">
                        <button class="button button-gold button-small" type="button" data-generator-copy>Copier le lien</button>
                        <button class="button button-outline button-small" type="button" data-generator-reset>Tout remettre à zéro</button>
                        <a class="button button-outline button-small" href="#exemples">Les {{ count($examples) }} écrans <span aria-hidden="true">↓</span></a>
                    </div>
                </div>
                <p class="lab-generator-status" data-generator-status role="status" aria-live="polite"></p>
            </div>
        </form>
    </section>

    {{-- Scène interactive : la vraie application Martha à vos couleurs (Bureau & Téléphone) --}}
    <section class="shell mlab-stage" data-martha-studio aria-labelledby="martha-studio-title">
        <h2 id="martha-studio-title" class="sr-only">Votre application interactive à vos couleurs</h2>
        <div class="mlab-stage-bar">
            <div class="mlab-stage-meta">
                <p class="mlab-stage-ribbon" role="note">Démonstration · données fictives · réalisée avec l’ÉMET Lab</p>
                <p class="mlab-stage-example-note">Ce n’est qu’un exemple. Les applications s’adaptent à presque tous les métiers.</p>
            </div>
            <div class="mlab-stage-controls">
                <div class="mlab-viewport-switch" role="group" aria-label="Format d’aperçu">
                    <button type="button" data-studio-viewport="desktop" aria-pressed="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
                        Ordinateur
                    </button>
                    <button type="button" data-studio-viewport="mobile" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="7" y="2.5" width="10" height="19" rx="2.2"/><path d="M11 18h2"/></svg>
                        Téléphone
                    </button>
                </div>
                <button type="button" class="mlab-reset-demo" data-studio-reset-demo>Réinitialiser l’essai</button>
            </div>
        </div>

        <div class="mlab-viewport-wrap">
            <div class="mlab-app" data-mlab-app data-mlab-theme="clair" data-mlab-viewport="desktop">
                <div class="mlab-window-chrome" aria-hidden="true">
                    <span class="mlab-window-dots"><i></i><i></i><i></i></span>
                    <span class="mlab-window-url" data-mlab-url>app.maison-solene.exemple/tableau-de-bord</span>
                    <span class="mlab-window-badge">Données fictives</span>
                </div>

                <div class="mlab-phone-statusbar" aria-hidden="true">
                    <span>9:41</span>
                    <span class="mlab-phone-notch"></span>
                    <span>5G · 100 %</span>
                </div>

                <div class="mlab-shell">
                    <aside class="mlab-sidebar" aria-label="Navigation de l’application de démonstration">
                        <div class="mlab-brand">
                            <span class="mlab-brand-logo" data-mlab-brand-logo aria-hidden="true">M</span>
                            <span class="mlab-brand-name" data-mlab-brand-name>Maison Solène</span>
                        </div>
                        <button type="button" class="mlab-new-cta" data-mlab-quick-new>Nouveau devis</button>
                        <p class="mlab-nav-group-label">Mon activité</p>
                        <div class="mlab-nav-list">
                            <button type="button" class="mlab-nav-btn is-active" data-mlab-nav="dashboard" aria-current="page">
                                Tableau de bord
                                <span class="mlab-nav-count" data-mlab-count>3</span>
                            </button>
                            <button type="button" class="mlab-nav-btn" data-mlab-nav="clients">
                                Clients &amp; fiche 360
                                <span class="mlab-nav-count" data-mlab-count>4</span>
                            </button>
                            <button type="button" class="mlab-nav-btn" data-mlab-nav="quotes">
                                Devis
                                <span class="mlab-nav-count" data-mlab-count>2</span>
                            </button>
                            <button type="button" class="mlab-nav-btn" data-mlab-nav="calendar">
                                Calendrier
                                <span class="mlab-nav-count" data-mlab-count>5</span>
                            </button>
                        </div>
                        <div class="mlab-sidebar-footer">
                            <span class="mlab-user-avatar" aria-hidden="true">DR</span>
                            <span class="mlab-user-meta">
                                <strong>Direction</strong>
                                <small>Espace démo isolé</small>
                            </span>
                        </div>
                    </aside>

                    <div class="mlab-main">
                        <header class="mlab-topbar">
                            <p class="mlab-topbar-title" data-mlab-topbar-title>Tableau de bord</p>
                            <div class="mlab-search-wrap" role="search">
                                <span data-mlab-search-icon aria-hidden="true"></span>
                                <input type="search" class="mlab-search-input" data-mlab-search placeholder="Rechercher un client, devis, rendez-vous…" aria-label="Rechercher dans la démonstration" autocomplete="off">
                                <kbd class="mlab-search-kbd" aria-hidden="true">⌘ K</kbd>
                                <div class="mlab-search-results" data-mlab-search-results hidden></div>
                            </div>
                            <span class="mlab-status-pill">Mode démonstration</span>
                        </header>

                        <div class="mlab-view" data-mlab-view aria-live="polite">
                            <noscript>Activez JavaScript pour tester les quatre écrans interactifs de l’application.</noscript>
                        </div>

                        <nav class="mlab-mobile-tabbar" aria-label="Navigation mobile de l’application">
                            <button type="button" class="is-active" data-mlab-mobile-nav="dashboard" aria-pressed="true"><span>Accueil</span></button>
                            <button type="button" data-mlab-mobile-nav="clients" aria-pressed="false"><span>Clients</span></button>
                            <button type="button" data-mlab-mobile-nav="quotes" aria-pressed="false"><span>Devis</span></button>
                            <button type="button" data-mlab-mobile-nav="calendar" aria-pressed="false"><span>Agenda</span></button>
                        </nav>
                    </div>
                </div>

                <div class="mlab-toast" data-mlab-toast role="status" aria-live="polite"></div>
            </div>
        </div>
    </section>

    <div class="lab-generator-gallery">
        <p class="shell lab-generator-ribbon" role="note"><strong>Démonstration · données fictives · réalisée avec l’ÉMET Lab</strong></p>
        @include('site.lab.partials.examples')
    </div>

    <section class="section shell lab-next">
        <div class="lab-next-card">
            <p class="eyebrow">La suite, si vous le souhaitez</p>
            <h2>La vraie, avec vos règles.</h2>
            <p>Ces écrans sont des démonstrations. Votre application est construite à partir de vos prestations, de vos prix, de vos équipes et de votre vocabulaire, à votre nom. Elle est livrée en 7 à 15 jours après validation écrite du périmètre.</p>
            <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
            <div class="emet-cta">
                @include('site.partials.booking-link', ['class' => 'button button-gold'])
                <a class="button button-outline" href="{{ route('offers.founder') }}">Voir l’offre et le prix</a>
                <a class="button button-outline" href="{{ route('lab.index') }}#demonstrations">Les démonstrations complètes</a>
            </div>
        </div>
    </section>
</main>
@endsection
