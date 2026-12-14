@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/lab-martha.css') }}?v=20261130-labv2-4">
@endpush

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-core.js') }}?v=20261126-lab-31" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-examples.js') }}?v=20261125-lab-22" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-screens.js') }}?v=20261126-lab-31" defer></script>
@endpush

@section('content')
<main class="content-page lab-page" id="contenu">
    <div class="cosmos-band has-cosmos">
    @include('site.partials.cosmos', ['cosmos' => 'lab'])
    <section class="page-hero shell lab-hero">
        <p class="eyebrow">ÉMET Lab · démonstrations publiques</p>
        <h1>Essayez une application <em>avant de nous parler.</em></h1>
        <p class="page-lead">De vrais écrans d’application à essayer en un clic, un générateur complet à vos couleurs et trois démonstrations interactives, sans inscription. Cliquez, modifiez, cassez-les : c’est fait pour ça.</p>
        <p class="lab-examples-banner" role="note"><strong>{{ \App\Support\LabExamples::BANNER }}</strong> Ce n’est qu’un exemple. Les applications s’adaptent à presque tous les métiers.</p>
        <p class="lab-hero-links"><a class="button button-gold" href="{{ route('lab.generator') }}">Créer votre aperçu en 30 s</a> <a class="button button-outline" href="#exemples">Voir les écrans</a> <a class="button button-outline" href="#demonstrations">Les démonstrations complètes</a></p>
        @include('site.lab.partials.notice')
    </section>
    </div>

    <section class="shell" aria-labelledby="lab-spotlight-title">
        <div class="lab-studio-spotlight">
            <div class="lab-studio-spotlight-copy">
                <p class="eyebrow">Générateur interactif · ordinateur et téléphone</p>
                <h2 id="lab-spotlight-title">Votre future application, à vos couleurs et avec votre logo.</h2>
                <p>Tapez le nom de votre entreprise, choisissez vos couleurs et testez immédiatement les vrais écrans reliés entre eux (tableau de bord, fiche client 360, devis et calendrier). Rien n’est envoyé ni enregistré sur un serveur.</p>
            </div>
            <div class="lab-studio-spotlight-actions">
                <a class="button button-gold" href="{{ route('lab.generator') }}">Lancer le générateur <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    @include('site.lab.partials.examples')

    @if (! empty($sprintApps))
        <div class="shell lab-demos-head" id="sprint">
            <p class="eyebrow">Le sprint · sept micro-applications</p>
            <h2>Une nouvelle micro-application à chaque sortie, sept en tout.</h2>
        </div>
        <section class="shell lab-grid" aria-label="Les applications du sprint">
            @foreach ($sprintApps as $sprintApp)
                <article class="lab-card">
                    <span class="lab-card-number">{{ $sprintApp['number'] }}/7</span>
                    <h2>{{ $sprintApp['title'] }}</h2>
                    <p class="lab-card-problem">{{ $sprintApp['problem'] }}</p>
                    <p>{{ $sprintApp['summary'] }}</p>
                    <a class="button button-gold" href="{{ route('lab.sprint', $sprintApp['slug']) }}">Essayer <span aria-hidden="true">→</span></a>
                </article>
            @endforeach
        </section>
    @endif

    <p class="shell lab-playables-link"><a class="inline-link" href="{{ route('playables.index') }}">Des règles de travail précises, à essayer une par une <span aria-hidden="true">→</span></a></p>

    <div class="shell lab-demos-head" id="demonstrations">
        <p class="eyebrow">Démonstrations complètes</p>
        <h2>Trois démonstrations plus poussées, à mettre à vos couleurs.</h2>
    </div>
    <section class="shell lab-grid" aria-label="Les démonstrations complètes">
        @foreach ($demos as $item)
            <article class="lab-card">
                <span class="lab-card-number">{{ $item['number'] }}</span>
                <h2>{{ $item['title'] }}</h2>
                <p class="lab-card-problem">{{ $item['problem'] }}</p>
                <p>{{ $item['summary'] }}</p>
                <a class="button button-gold" href="{{ route('lab.show', $item['slug']) }}">Essayer <span aria-hidden="true">→</span></a>
            </article>
        @endforeach
        @foreach ($labTools as $tool)
            <article class="lab-card lab-card-tool">
                <span class="lab-card-number">Outil</span>
                <h2>{{ $tool['title'] }}</h2>
                <p class="lab-card-problem">{{ $tool['problem'] }}</p>
                <p>{{ $tool['summary'] }}</p>
                <a class="button button-outline" href="{{ route($tool['route']) }}">{{ $tool['button'] }}</a>
            </article>
        @endforeach
        <article class="lab-card lab-card-tool">
            <span class="lab-card-number">Outil</span>
            <h2>Combien vous coûte votre administratif ?</h2>
            <p class="lab-card-problem">« Je ne sais pas combien d’heures je perds chaque mois. »</p>
            <p>Un calcul simple, avec vos propres chiffres. Aucune adresse e-mail n’est demandée et rien n’est enregistré.</p>
            <a class="button button-outline" href="{{ route('lab.calculator') }}">Faire le calcul</a>
        </article>
    </section>

    <section class="section shell lab-next">
        <div class="lab-next-card">
            <p class="eyebrow">La suite, si vous le souhaitez</p>
            <h2>Votre application, avec vos règles.</h2>
            <p>Ces démonstrations sont simplifiées. Votre application est construite à partir de vos prestations, de vos prix, de vos équipes et de votre vocabulaire, à votre nom. Elle est livrée en 7 à 15 jours après validation écrite du périmètre.</p>
            <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
            <div class="emet-cta">
                @include('site.partials.booking-link', ['class' => 'button button-gold'])
                <a class="button button-outline" href="{{ route('offers.founder') }}">Voir l’offre et le prix</a>
                @include('site.partials.whatsapp-link')
            </div>
        </div>
    </section>
</main>
@endsection
