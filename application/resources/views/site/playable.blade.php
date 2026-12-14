@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/playable-demos.js') }}?v=20261129-jouables-2" defer></script>
@endpush

@section('content')
{{-- Une page « jouable » : une règle précise, une mini-démo propre à cette page, la solution simple quand elle suffit. --}}
@php($related = \App\Support\PlayablePages::relatedLink($playable))
@php($siblings = array_slice(array_filter(\App\Support\PlayablePages::published(), fn ($page, $key) => $page['family'] === $playable['family'] && $key !== $slug, ARRAY_FILTER_USE_BOTH), 0, 3, true))
<main id="contenu" class="content-page playable-page">
    <section class="page-hero shell">
        <a class="inline-link lab-back" href="{{ route('playables.index') }}"><span aria-hidden="true">←</span> Tous les exemples</a>
        <p class="eyebrow">Exemple · {{ \App\Support\PlayablePages::FAMILIES[$playable['family']] }}</p>
        <h1>{{ $playable['title'] }}</h1>
        <p class="page-lead">{{ $playable['answer'] }}</p>
    </section>

    <section class="section shell" aria-labelledby="playable-rule-title">
        <div class="section-heading"><p class="eyebrow">La règle</p><h2 id="playable-rule-title">Écrite une fois,<br><em>appliquée à chaque fois.</em></h2><p>{{ $playable['rule'] }}</p></div>
        <div class="lab-app sprint-app playable-demo" data-playable-demo="{{ $slug }}">
            <div class="lab-app-body">
                <p class="lab-quote-doc-demo">Démonstration · données fictives · rien n’est enregistré</p>
                @include('site.playable.demos.'.$slug)
            </div>
        </div>
        <p class="offer-disclaimer">Les métiers et les montants ne sont que des exemples : la règle s’écrit avec les vôtres.</p>
    </section>

    <section class="section section-surface" aria-labelledby="playable-choice-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Tout fait ou sur mesure ?</p><h2 id="playable-choice-title">Quand une solution simple suffit.</h2><p>{{ $playable['enough'] }}</p><p>{{ $playable['real_world'] }}</p></div>
            <div class="project-actions">
                <a class="button button-gold" href="{{ $related['url'] }}">Voir aussi : {{ $related['label'] }}</a>
                <a class="button button-outline" href="https://github.com/orvanintervention-gif/preuves-techniques" target="_blank" rel="noopener">Consulter le dépôt de preuves <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="playable-next-title">
        <h2 id="playable-next-title" class="sr-only">La suite</h2>
        @if ($siblings !== [])
            <p class="offer-disclaimer">Dans la même famille : @foreach ($siblings as $siblingSlug => $sibling)<a class="inline-link" href="{{ route('playables.show', $siblingSlug) }}">{{ $sibling['title'] }}</a>{{ $loop->last ? '.' : ' ; ' }}@endforeach</p>
        @endif
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        <p class="offer-disclaimer">Une première application avec vos règles : l’Édition Fondateur, livrée en 7 à 15 jours après validation écrite du périmètre. <a class="inline-link" href="{{ route('pages.pricing') }}">Voir les tarifs</a></p>
    </section>
</main>
@endsection
