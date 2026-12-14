@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/aids-simulator.js') }}?v=20261129-aides-1" defer></script>
@endpush

@section('content')
{{-- Le simulateur d'aides au numérique (public le 14/12 à midi) : il filtre les aides relevées sur leurs sources.
     Il ne dit jamais qu'une entreprise est éligible : seul l'organisme décide. Rien n'est envoyé ni enregistré. --}}
@php
    $regions = ['Auvergne-Rhône-Alpes', 'Bourgogne-Franche-Comté', 'Bretagne', 'Centre-Val de Loire', 'Corse', 'Grand Est', 'Guadeloupe', 'Guyane', 'Hauts-de-France', 'Île-de-France', 'La Réunion', 'Martinique', 'Mayotte', 'Normandie', 'Nouvelle-Aquitaine', 'Occitanie', 'Pays de la Loire', 'Provence-Alpes-Côte d’Azur'];
@endphp
<script type="application/json" data-aids-data>@json(['aids' => \App\Support\DigitalAids::all(), 'checkedOn' => \App\Support\DigitalAids::CHECKED_ON])</script>
<main id="contenu" class="content-page digital-aids-page">
    <section class="page-hero shell">
        <p class="eyebrow">Aides au numérique · simulateur</p>
        <h1>Quelles aides <em>regarder en premier ?</em></h1>
        <p class="page-lead">Trois questions : vous voyez les aides relevées qui correspondent à votre Région, à votre taille et à ce que vous cherchez, chacune avec sa source.</p>
        <p class="sprint-notice" role="note"><strong>Ce simulateur ne dit pas si vous êtes éligible : seul l’organisme décide.</strong> Il trie les aides que nous avons relevées sur leurs sources le {{ \App\Support\DigitalAids::CHECKED_ON }}. Rien n’est envoyé ni enregistré : tout se passe dans votre navigateur.</p>
    </section>

    <section class="section shell" aria-labelledby="aids-form-title">
        <h2 id="aids-form-title" class="sr-only">Vos trois réponses</h2>
        <form class="aids-simulator" data-aids-form novalidate>
            <label>1. Votre Région
                <select name="region" required>
                    <option value="">Choisir</option>
                    @foreach ($regions as $region)<option value="{{ $region }}">{{ $region }}</option>@endforeach
                </select>
            </label>
            <label>2. Combien de salariés ?
                <select name="employees" required>
                    <option value="">Choisir</option>
                    <option value="9">Seul, ou de 1 à 9</option>
                    <option value="49">De 10 à 49</option>
                    <option value="249">De 50 à 249</option>
                    <option value="500">De 250 à 500</option>
                    <option value="501">Plus de 500</option>
                </select>
            </label>
            <fieldset>
                <legend>3. Ce que vous cherchez</legend>
                <label class="sprint-check"><input type="checkbox" name="kind" value="Subvention" checked> <span>Une subvention</span></label>
                <label class="sprint-check"><input type="checkbox" name="kind" value="Accompagnement" checked> <span>Un accompagnement ou du conseil</span></label>
                <label class="sprint-check"><input type="checkbox" name="kind" value="Prêt" checked> <span>Un prêt</span></label>
            </fieldset>
            <p class="sprint-error" data-aids-error role="alert" hidden></p>
            <button class="button button-gold" type="submit">Voir les aides à regarder</button>
        </form>
    </section>

    <section class="section shell" data-aids-result hidden aria-labelledby="aids-result-title">
        <div class="section-heading"><p class="eyebrow">D’après les sources relevées le {{ \App\Support\DigitalAids::CHECKED_ON }}</p><h2 id="aids-result-title" tabindex="-1">Les aides à regarder</h2><p data-aids-summary></p></div>
        <div class="digital-aids-grid" data-aids-list></div>
        <div class="content-card" data-aids-none hidden>
            <h3>Aucune aide relevée ne correspond</h3>
            <p>Nous n’avons pas trouvé, à cette date, d’aide vérifiée sur sa source pour ces réponses. L’outil officiel de France Num recense les aides par Région, par taille et par secteur : <a href="https://www.francenum.gouv.fr/aides-financieres" target="_blank" rel="noopener">rechercher une aide sur France Num <span aria-hidden="true">↗</span></a>. Les conseillers numériques des CCI et des CMA connaissent aussi les aides de leur territoire.</p>
        </div>
        <p class="offer-disclaimer">Avant de signer un devis, vérifiez dans la source si le dossier doit être déposé avant l’engagement des dépenses. Si vous montez un dossier, nous pouvons fournir un devis détaillé et daté (TVA non applicable). <a class="inline-link" href="{{ route('pages.digital-aids') }}">Toutes les aides relevées</a></p>
    </section>
</main>
@endsection
