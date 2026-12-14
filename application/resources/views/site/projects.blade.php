@extends('layouts.site')

@section('content')
@php
    $page = [
        'title' => 'Réalisations : ORVAN, Martha et Orvalead | ÉMET Analytics',
        'description' => 'ORVAN, plateforme de services en ligne, Martha, application de gestion agentique en production, et Orvalead, outil de prospection B2B : des systèmes construits et testés par ÉMET.',
    ];
@endphp
<main id="contenu" class="content-page">
    <div class="cosmos-band has-cosmos">
    {{-- Les vrais logos ORVAN et Martha sont gravés dans les astres de l'image (logo A, choisi par Sasha le 26/11). --}}
    @include('site.partials.cosmos', ['cosmos' => 'realisations'])
    <section class="page-hero shell"><p class="eyebrow">Applications conçues par ÉMET</p><h1>Des systèmes complets, nés de problèmes réels.</h1><p class="page-lead">ORVAN est la plateforme de services que nous avons construite et qui tourne en ligne. Martha, notre application de gestion agentique destinée aux entreprises, est en production depuis septembre 2026 (dernière mise en ligne le 13/12/2026) et en développement actif. Orvalead, notre outil de prospection B2B, trouve les entreprises qui ont un besoin daté et la bonne personne à appeler. Ces applications ont été conçues à partir de nos propres besoins : leurs parcours et leurs fonctions donnent des exemples concrets à adapter à d’autres activités.</p></section>
    </div>
    <section class="section shell"><div class="work-grid">
        @foreach ($projects as $project)
            <article class="work-card {{ $project->slug === 'martha' ? 'work-martha' : 'work-orvan' }}">
                @if ($project->slug === 'martha')
                    <a class="work-art martha-art project-brand-art campaign-work-art" href="{{ route('projects.martha') }}" aria-label="Interface réelle : découvrir Martha"><img src="{{ asset('images/martha-conversation-interface.jpg') }}" alt="Interface réelle de Martha, conversation présentée en situation sur téléphone et ordinateur" loading="lazy" decoding="async" width="1280" height="720"><span class="campaign-work-label">Interface réelle</span></a>
                @elseif ($project->slug === 'orvan-intervention')
                    <a class="work-art orvan-art project-brand-art campaign-work-art" href="https://orvan-intervention.fr/" target="_blank" rel="noopener" aria-label="Capture réelle : visiter le site ORVAN Intervention"><img src="{{ asset('images/orvan-home-mobile-screenshot.jpg') }}" alt="Capture réelle de la page d’accueil mobile de l’application ORVAN Intervention" loading="lazy" decoding="async" width="559" height="887"><span class="campaign-work-label">Capture réelle</span></a>
                @else
                    <a class="work-art orvan-art" href="{{ route('projects.show', $project->slug) }}" aria-label="Voir le projet {{ $project->name }}"><span class="art-path"></span><span class="art-node art-node-a"></span><span class="art-node art-node-b"></span><span class="art-node art-node-c"></span><strong class="orvan-word">{{ $project->name }}</strong><span class="art-label">Visuel de repère</span></a>
                @endif
                <div class="work-meta"><span class="status-pill {{ $project->slug === 'martha' ? 'status-live' : ($project->status === 'production' ? 'status-live' : 'status-dev') }}">{{ $project->slug === 'martha' ? 'En ligne · en développement actif' : ($project->status === 'production' ? 'Opérationnel' : 'En développement') }}</span><span>{{ $project->category }}</span></div>
                <h2>{{ $project->name }}</h2>
                <p>{{ $project->slug === 'martha' ? 'Notre application de gestion agentique, en production depuis septembre 2026 (dernière mise en ligne le 13/12/2026) et en développement actif : environ 299 000 lignes, code et tests compris, et 4 056 tests automatiques au comptage du 13/12/2026.' : ($project->slug === 'orvan-intervention' ? 'De la demande libre à la mission suivie : parcours client, règles métier et coordination réunis dans une application qui tourne en ligne.' : $project->description) }}</p>
                <div class="project-links">
                    @if ($project->slug === 'martha')
                        <a class="inline-link" href="{{ route('projects.martha') }}">Comprendre le projet</a><a class="inline-link" href="https://martha.emet-analytics.com/" target="_blank" rel="noopener">Ouvrir Martha <span aria-hidden="true">↗</span></a>
                    @elseif ($project->slug === 'orvan-intervention')
                        <a class="inline-link" href="{{ route('projects.show', $project->slug) }}">Voir les écrans et le parcours</a><a class="inline-link" href="https://orvan-intervention.fr/" target="_blank" rel="noopener">Visiter ORVAN <span aria-hidden="true">↗</span></a>
                    @else
                        <a class="inline-link" href="{{ route('projects.show', $project->slug) }}">Voir le projet</a>
                    @endif
                </div>
            </article>
        @endforeach
        <article class="work-card work-orvalead">
            <a class="work-art project-brand-art campaign-work-art" style="width:100%;aspect-ratio:16/10;background:#0b0d12" href="{{ route('projects.orvalead') }}" aria-label="Captures du mode démonstration : découvrir Orvalead"><img src="{{ asset('images/orvalead-leads-du-jour.webp') }}" alt="Capture d’Orvalead en mode démonstration : les nouveaux leads du jour, avec leur origine datée" loading="lazy" decoding="async" width="1440" height="900"><span class="campaign-work-label">Captures · mode démonstration</span></a>
            <div class="work-meta"><span class="status-pill status-dev">Outil privé · code non publié</span><span>Prospection B2B</span></div>
            <h2>Orvalead</h2>
            <p>Notre outil de prospection B2B : des signaux d’achat datés, un dirigeant vérifié au registre officiel, des coordonnées classées avec leur source. L’IA propose, l’humain confirme. Construit en quatre jours, du 7 au 10 décembre 2026.</p>
            <div class="project-links"><a class="inline-link" href="{{ route('projects.orvalead') }}">Voir les écrans et la méthode</a></div>
        </article>
    </div><p class="portfolio-context-note">Ces applications réunissent des parcours, des données, des droits et des décisions qui doivent fonctionner ensemble. Les recréer intégralement sur mesure serait un projet d’une tout autre échelle. Votre projet peut bénéficier de cette expérience sans atteindre la même ampleur : nous construisons les fonctions utiles à votre activité. <a class="inline-link" href="{{ route('requests.create.custom') }}">Parler d’un projet sur mesure <span aria-hidden="true">→</span></a></p></section>
</main>
@endsection
