@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/particuliers.css') }}?v=20261201-1">
    @include('site.partials.video-jsonld')
@endpush

@section('content')
<main id="contenu" class="content-page machine-page">
    <section class="page-hero shell">
        <p class="eyebrow">Filmé sur de vrais chantiers, du 30 novembre au 15 décembre 2026</p>
        <h1>La machine du cerveau</h1>
        <p class="page-lead">L’environnement de travail du fondateur d’ÉMET Analytics, filmé tel qu’il tourne. Regardez la vidéo, ou lisez son récapitulatif écrit, scène par scène, juste en dessous.</p>
        @include('site.partials.author-line', ['prefix' => 'Environnement conçu par'])
    </section>
    <section class="section shell machine-section">
        @include('site.partials.machine-video', ['headingLevel' => 2, 'videoId' => 'machine'])
    </section>
    <section class="section shell machine-next" aria-labelledby="machine-next-title">
        <h2 id="machine-next-title">Et pour vous ?</h2>
        <div class="offer-grid offer-grid-two">
            <article class="content-card"><h3>Vous êtes un particulier</h3><p>Nous installons pour vous, à distance sous vos yeux partout en France (sur place en option près de Tourves), une IA qui travaille pour vous, à votre taille.</p><a class="button button-gold" href="{{ route('particuliers') }}">Découvrir ÉMET Particuliers</a></article>
            <article class="content-card"><h3>Vous êtes une entreprise</h3><p>Nous construisons des applications métier et des plateformes testées, et nous vous transmettons la méthode.</p><a class="button button-outline" href="{{ route('pages.pricing') }}">Voir nos tarifs</a></article>
        </div>
    </section>
</main>
@endsection
