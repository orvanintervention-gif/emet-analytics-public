@extends('layouts.site')

@section('content')
{{-- Fichier 141, point 4 : les aides au numérique relevées sur leurs sources le 28/11/2026. Seule la source fait foi ;
     aucune aide n'est promise. Une aide qu'on n'a pas pu relire sur sa source n'apparaît pas. --}}
@php($checkedOn = \App\Support\DigitalAids::CHECKED_ON)
@php($aids = \App\Support\DigitalAids::all())
@php($closed = \App\Support\DigitalAids::closed())
<main id="contenu" class="content-page digital-aids-page">
    <section class="page-hero shell">
        <div>
            <p class="eyebrow">Aides au numérique · 2026</p>
            <h1>Aides au numérique : ce qui existe en 2026.</h1>
            <p class="page-lead"><strong>Nous ne garantissons aucune aide.</strong> C’est la Région ou l’organisme qui décide, et les règles changent. Cette page résume ce que disent les sources, avec un lien vers chacune : seule la source fait foi.</p>
            <p>Avant de chercher une aide, vous pouvez vérifier ce que nous avons déjà construit et mis en ligne : nos chiffres d’ORVAN et notre dépôt public de preuves sont accessibles librement.</p>
            @if (\App\Support\LabTools::isReleased('aides'))
                <p><a class="button button-outline" href="{{ route('pages.digital-aids.simulator') }}">Trier les aides en trois questions</a></p>
            @endif
            <div class="project-actions"><a class="button button-gold" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a><a class="inline-link" href="https://github.com/orvanintervention-gif/preuves-techniques" target="_blank" rel="noopener">Consulter le dépôt de preuves <span aria-hidden="true">↗</span></a></div>
        </div>
    </section>
    <section class="section shell digital-aids-rule" aria-labelledby="aids-rule-title">
        <div class="content-card">
            <h2 id="aids-rule-title">La règle à vérifier en premier : le dossier avant le devis.</h2>
            <p>En Pays de la Loire, par exemple, le dossier doit être déposé avant l’engagement des dépenses. Avant de signer un devis, vérifiez cette règle dans la source de votre aide.</p>
            <p>Beaucoup de Régions financent surtout un accompagnement, comme un diagnostic ou quelques jours de conseil, et non le logiciel lui-même. Chaque carte ci-dessous le précise.</p>
        </div>
    </section>
    <section class="section shell" aria-labelledby="aids-list-title">
        <div class="section-heading">
            <p class="eyebrow">Relevé le {{ $checkedOn }}</p>
            <h2 id="aids-list-title">Les aides relevées,<br><em>avec leur source.</em></h2>
            <p>Les montants et les conditions sont ceux des sources à cette date. Ils peuvent changer : relisez toujours la source avant de déposer un dossier.</p>
        </div>
        <div class="digital-aids-grid">
            @foreach ($aids as $aid)
                <article class="content-card digital-aid">
                    <p class="digital-aid-area">{{ $aid['area'] }} · {{ $aid['kind'] }}</p>
                    <h3>{{ $aid['name'] }}</h3>
                    <p><strong>Ce que la source décrit :</strong> {{ $aid['what'] }}</p>
                    <p><strong>Montant :</strong> {{ $aid['amount'] }}</p>
                    <p><strong>Pour qui :</strong> {{ $aid['who'] }}</p>
                    @if ($aid['note'])<p><strong>À savoir :</strong> {{ $aid['note'] }}</p>@endif
                    <p class="digital-aid-sources">Source :
                        @foreach ($aid['sources'] as $source)<a href="{{ $source['url'] }}" target="_blank" rel="noopener">{{ $source['label'] }} <span aria-hidden="true">↗</span></a>@if (! $loop->last) · @endif @endforeach
                    </p>
                </article>
            @endforeach
        </div>
    </section>
    <section class="section shell" aria-labelledby="aids-closed-title">
        <div class="section-heading">
            <p class="eyebrow">À ne plus chercher</p>
            <h2 id="aids-closed-title">Les aides fermées.</h2>
        </div>
        <div class="digital-aids-grid">
            @foreach ($closed as $aid)
                <article class="content-card digital-aid">
                    <h3>{{ $aid['name'] }}</h3>
                    <p>{{ $aid['text'] }}</p>
                    <p class="digital-aid-sources">Source : <a href="{{ $aid['url'] }}" target="_blank" rel="noopener">page officielle <span aria-hidden="true">↗</span></a></p>
                </article>
            @endforeach
        </div>
    </section>
    <section class="section shell" aria-labelledby="aids-search-title">
        <div class="content-card">
            <h2 id="aids-search-title">Votre Région n’est pas dans la liste ?</h2>
            <p>Pour les autres Régions, nous n’avons pas trouvé, à cette date, d’aide que nous ayons pu vérifier sur sa source. L’outil officiel de France Num recense les aides par Région, par taille et par secteur : <a href="https://www.francenum.gouv.fr/aides-financieres" target="_blank" rel="noopener">rechercher une aide sur France Num <span aria-hidden="true">↗</span></a>.</p>
            <p>Les conseillers numériques des CCI et des CMA connaissent les aides de leur territoire et accompagnent souvent les dossiers.</p>
        </div>
    </section>
    <section class="section shell" aria-labelledby="aids-emet-title">
        <div class="section-heading">
            <p class="eyebrow">Si vous montez un dossier</p>
            <h2 id="aids-emet-title">Ce que nous pouvons fournir,<br><em>sans rien promettre.</em></h2>
            <p>Un devis détaillé et daté, à prix affiché, que vous joignez à votre dossier. Si l’aide l’exige, rien n’est signé avant la décision. Nos devis n’ont pas de TVA (TVA non applicable, franchise en base) : le montant du devis est le montant payé.</p>
            <div class="project-links"><a class="inline-link" href="{{ route('offers.founder') }}">Voir le prix de l’Édition Fondateur <span aria-hidden="true">→</span></a><a class="inline-link" href="{{ route('pages.contact') }}">Nous écrire <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
</main>
@endsection
