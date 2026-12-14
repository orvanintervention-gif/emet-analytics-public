@extends('layouts.site')

@section('content')
{{-- Lot 3 (29/11) : une page « besoin », sans montant, qui renvoie vers ORVAN en ligne, /orvan-en-chiffres et les preuves publiques. --}}
<main id="contenu" class="content-page need-page">
    <section class="page-hero shell">
        <p class="eyebrow">{{ $need['eyebrow'] }}</p>
        <h1>{{ $need['title'] }}</h1>
        <p class="page-lead">{{ $need['answer'] }}</p>
    </section>

    <section class="section shell" aria-labelledby="need-try-title">
        <div class="section-heading"><p class="eyebrow">Preuves en ligne</p><h2 id="need-try-title">Vérifiez-le<br><em>avant d’en parler.</em></h2></div>
        <div class="offer-grid {{ count($need['steps']) > 1 ? 'offer-grid-two' : '' }}">
            @foreach ($need['steps'] as $step)
                <article class="content-card need-step">
                    <h3>{{ $step['label'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                    @if (! empty($step['external_url']))
                        <a class="button button-gold" href="{{ $step['external_url'] }}" target="_blank" rel="noopener">{{ $step['button'] }} <span aria-hidden="true">↗</span></a>
                    @else
                        <a class="button button-gold" href="{{ route($step['route']) }}">{{ $step['button'] }}</a>
                    @endif
                </article>
            @endforeach
        </div>
        @if ($need['note'])<p class="offer-disclaimer">{{ $need['note'] }}</p>@endif
        @if ($need['real_world'])<p class="offer-disclaimer"><strong>Dans une vraie application :</strong> {{ \Illuminate\Support\Str::after($need['real_world'], 'Dans une vraie application, ') }}</p>@endif
    </section>

    <section class="section section-surface" aria-labelledby="need-choice-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Tout fait ou sur mesure ?</p><h2 id="need-choice-title">Ce qui suffit,<br><em>et ce qui ne suffit plus.</em></h2></div>
            <div class="offer-grid offer-grid-two">
                <article class="content-card"><h3>{{ $need['enough']['title'] }}</h3><p>{{ $need['enough']['text'] }}</p></article>
                <article class="content-card"><h3>{{ $need['not_enough']['title'] }}</h3><ol class="need-list">@foreach ($need['not_enough']['items'] as $item)<li>{{ $item }}</li>@endforeach</ol></article>
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="need-offer-title">
        <div class="section-heading"><p class="eyebrow">{{ $need['offer']['title'] }}</p><h2 id="need-offer-title">Une application à votre nom.</h2><p>{{ $need['offer']['text'] }}</p></div>
        <div class="project-actions"><a class="button button-gold" href="{{ route('offers.founder') }}">Voir le prix en vigueur</a><a class="button button-outline" href="{{ route('requests.create.project') }}">Décrire mon besoin par écrit</a></div>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        <p class="offer-disclaimer">{{ $need['closing'] }}</p>
    </section>
</main>
@endsection
