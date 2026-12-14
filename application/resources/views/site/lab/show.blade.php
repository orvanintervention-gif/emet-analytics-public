@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/lab-martha.css') }}?v=20261130-labv2-4">
@endpush

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-core.js') }}?v=20261126-lab-22" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab.js') }}?v=20261130-labv2-3" defer></script>
@endpush

@section('content')
<main class="content-page lab-page" id="contenu">
    <section class="shell lab-demo-hero">
        <a class="inline-link lab-back" href="{{ route('lab.index') }}"><span aria-hidden="true">←</span> Toutes les démonstrations</a>
        <p class="eyebrow">ÉMET Lab · démonstration {{ $demo['number'] }}</p>
        <h1>{{ $demo['title'] }}</h1>
        <p class="lab-card-problem">{{ $demo['problem'] }}</p>
        <p class="page-lead">{{ $demo['summary'] }}</p>
        @include('site.lab.partials.notice')
        <p class="lab-example-banner-inline" role="note">Ce n’est qu’un exemple. Les applications s’adaptent à presque tous les métiers.</p>
    </section>

    <section class="shell lab-workspace lab-workspace-{{ $demo['slug'] }}" aria-label="Démonstration">
        <div class="lab-app" data-lab-app data-lab-demo="{{ $demo['slug'] }}" data-lab-theme="martha">
            <div class="lab-app-chrome" aria-hidden="true">
                <span class="mlab-window-dots"><i></i><i></i><i></i></span>
                <span class="mlab-window-url" data-lab-app-url>app.entreprise-exemple.exemple/{{ $demo['slug'] }}</span>
                <span class="mlab-window-badge">Données fictives</span>
            </div>
            <header class="lab-app-bar">
                <span class="lab-app-logo" data-lab-brand-logo-wrap><img data-lab-brand-logo alt="" hidden><span class="lab-app-initial" data-lab-brand-initial aria-hidden="true">E</span></span>
                <strong class="lab-app-name" data-lab-brand-name>Entreprise exemple</strong>
                <nav class="lab-app-nav" aria-label="Modules de démonstration">
                    <a href="{{ route('lab.show', 'demande-avec-prix') }}" @if ($demo['slug'] === 'demande-avec-prix') aria-current="page" @endif>Demandes</a>
                    <a href="{{ route('lab.show', 'devis') }}" @if ($demo['slug'] === 'devis') aria-current="page" @endif>Devis</a>
                    <a href="{{ route('lab.show', 'planning') }}" @if ($demo['slug'] === 'planning') aria-current="page" @endif>Planning</a>
                </nav>
                <span class="lab-app-tag">Démonstration · données fictives</span>
            </header>
            <div class="lab-app-body">
                @include('site.lab.demos.'.$demo['slug'])
            </div>
        </div>

        <aside class="lab-brand-panel" aria-labelledby="brand-panel-title">
            <p class="eyebrow">Deuxième étape</p>
            <h2 id="brand-panel-title">Cette démonstration, à vos couleurs.</h2>
            <p>Indiquez votre nom et votre couleur, ajoutez votre logo si vous le souhaitez : l’application change sous vos yeux. <a class="inline-link" href="{{ route('lab.generator') }}">Ouvrir le studio complet →</a></p>
            <div class="lab-brand-form" data-lab-brand-form role="group" aria-label="Personnaliser la démonstration">
                <label>Nom de votre entreprise<input name="brand_name" maxlength="40" autocomplete="organization" placeholder="Votre entreprise"></label>
                <div class="lab-brand-presets" role="group" aria-label="Couleurs rapides">
                    @foreach (['#a86d1d' => 'Or Martha', '#2563eb' => 'Bleu', '#15803d' => 'Vert', '#c2593f' => 'Terracotta', '#6d4aff' => 'Indigo', '#0d9488' => 'Turquoise'] as $preset => $label)
                        <button type="button" class="lab-brand-preset" data-lab-brand-preset="{{ $preset }}" aria-pressed="false" style="--swatch: {{ $preset }}"><span class="sr-only">{{ $label }}</span></button>
                    @endforeach
                </div>
                <label>Couleur principale<input name="brand_color" type="color" value="#c99a4a"></label>
                <label>Logo <span class="form-optional">(facultatif, image de 2 Mo au plus)</span><input name="brand_logo" type="file" accept="image/png,image/jpeg,image/svg+xml,image/webp"></label>
                <div class="lab-brand-actions">
                    <button class="button button-outline button-small" type="button" data-lab-brand-reset>Revenir aux couleurs d’origine</button>
                </div>
                <p class="form-note" data-lab-brand-status aria-live="polite">Rien n’est envoyé : votre nom, votre couleur et votre logo restent dans votre navigateur.</p>
            </div>
            <form class="lab-brand-form lab-preview-form" id="lab-preview-form" method="POST" action="{{ route('lab.preview.store') }}" aria-labelledby="lab-preview-title">
                @csrf
                <h3 id="lab-preview-title">La recevoir à vos couleurs</h3>
                <p>Nous préparons cette démonstration à votre nom et à votre couleur. Elle est vérifiée par notre équipe, puis envoyée par e-mail sous un jour ouvré. Une seule fois, sans relance.</p>
                @if ($errors->any())
                    <div class="lab-preview-errors" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                <input type="hidden" name="demo" value="{{ $demo['slug'] }}">
                <div class="honeypot" aria-hidden="true"><label>Ne pas remplir<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label>Votre nom<input name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" required></label>
                <label>Votre activité<input name="activity" value="{{ old('activity') }}" maxlength="160" placeholder="Par exemple : plomberie, nettoyage, formation" required></label>
                <label>Nom de votre entreprise <span class="form-optional">(facultatif)</span><input name="brand_name" value="{{ old('brand_name') }}" maxlength="40" autocomplete="organization" data-lab-preview-sync="name"></label>
                <label>Couleur souhaitée<input name="brand_color" type="color" value="{{ old('brand_color', '#c99a4a') }}" data-lab-preview-sync="color"></label>
                <label>Votre adresse e-mail<input name="email" type="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" required></label>
                <label>Votre site <span class="form-optional">(facultatif)</span><input name="site_url" type="url" value="{{ old('site_url') }}" maxlength="255" inputmode="url" placeholder="https://www.votre-site.fr"></label>
                <label class="lab-check"><input type="checkbox" name="consent_preview" value="1" @checked(old('consent_preview')) required><span>J’accepte qu’ÉMET m’écrive une fois, à cette adresse, pour m’envoyer l’aperçu.</span></label>
                <button class="button button-gold" type="submit">Recevoir l’aperçu</button>
                <p class="form-note">Vos informations servent uniquement à préparer et envoyer cet aperçu. <a class="inline-link" href="{{ route('pages.privacy') }}">Confidentialité</a></p>
            </form>
            <div class="lab-brand-next">
                @if (config('emet.public_booking_enabled'))
                    <p><strong>Envie de la voir avec vos vraies prestations ?</strong> Nous la préparons avec vous lors d’un rendez-vous de 30 minutes.</p>
                @else
                    <p><strong>Envie de la voir avec vos vraies prestations ?</strong> Laissez-nous votre numéro : nous vous rappelons pour la préparer avec vous.</p>
                @endif
                @include('site.partials.booking-link', ['class' => 'button button-gold', 'demoSlug' => $demo['slug']])
                @include('site.partials.whatsapp-link')
            </div>
        </aside>
    </section>

    <section class="shell lab-real-world">
        <p><strong>Et dans la vraie vie ?</strong> {{ $demo['real_world'] }}</p>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        @php($needPage = \App\Support\NeedPages::forDemo($demo['slug']))
        @if ($needPage)<p><a class="inline-link" href="{{ route($needPage['route']) }}">{{ $needPage['title'] }} : quand une application sur mesure a du sens <span aria-hidden="true">→</span></a></p>@endif
    </section>

    <nav class="shell lab-other-demos" aria-label="Autres démonstrations">
        @foreach ($demos as $other)
            @continue($other['slug'] === $demo['slug'])
            <a class="lab-other-demo" href="{{ route('lab.show', $other['slug']) }}"><span>{{ $other['number'] }}</span>{{ $other['title'] }} <span aria-hidden="true">→</span></a>
        @endforeach
        <a class="lab-other-demo" href="{{ route('lab.generator') }}"><span>Studio</span>Voir votre application à vos couleurs <span aria-hidden="true">→</span></a>
        <a class="lab-other-demo" href="{{ route('lab.calculator') }}"><span>Outil</span>Combien vous coûte votre administratif ? <span aria-hidden="true">→</span></a>
    </nav>
</main>
@endsection
