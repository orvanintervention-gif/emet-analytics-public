@extends('layouts.site')

@section('content')
{{-- « Anatomie d'une ressaisie », numéro 0 (plan 146 : 10.A, 12.C ; 12_PLAN_BLINDE, ligne 43).
     Trois étages séparés : les chiffres publics, cités mot pour mot avec leur source et leur date ; nos comptages sur nos
     scénarios fictifs, avec leur règle ; aucune réponse volontaire (notre diagnostic n'enregistre rien). Aucun chiffre inventé. --}}
@php
    $report = ['label' => 'Direction générale des Entreprises, « Baromètre France Num 2026 », rapport daté du 23 septembre 2026 (PDF)', 'url' => 'https://www.francenum.gouv.fr/files/2026-09/Barom%C3%A8tre%20France%20Num%202026%20-%20Rapport.pdf'];
    $source = ['label' => 'Communiqué du ministère de l’Économie, « Baromètre France Num 2026 : quatre TPE-PME sur dix utilisent désormais l’intelligence artificielle », publié le 28 septembre 2026', 'url' => 'https://www.entreprises.gouv.fr/espace-presse/barometre-france-num-2026-quatre-tpe-pme-sur-dix-utilisent-desormais-lintelligence'];
    $all = 'échantillon total, 9 655 répondants';
    $public = [
        ['figure' => '90 %', 'quote' => '« 90 % des entreprises déclarent utiliser au moins un outil de gestion (+2 points), notamment un logiciel de facturation (72 %, +3 points) ou un logiciel comptable (71 %, +3 points). »', 'page' => '11 (graphique page 36)', 'base' => $all],
        ['figure' => '22 %', 'quote' => 'Graphique « Vue d’ensemble des solutions » : « Logiciel de gestion multi-usages, progiciel de gestion… » 22 % (−1 pt), contre 72 % pour le logiciel de facturation.', 'page' => '36', 'base' => $all],
        ['figure' => '70 %', 'quote' => '« En mars/avril 2026, 70 % des TPE PME déclarent avoir un logiciel compatible avec la nouvelle réforme de la facturation électronique. »', 'page' => '47', 'base' => 'entreprises équipées d’un logiciel comptable, de facturation ou de caisse, 8 601 répondants'],
        ['figure' => '39 %', 'quote' => '« Parmi les 77 % d’entreprises ayant des projets en matière de numérique (+ 7 pts), être prêt pour l\'échéance de la facture électronique est la principale priorité (39 %, + 11 points)… »', 'page' => '72', 'base' => 'la page imprime « échantillon total, soit 9 655 répondants », alors que la phrase porte sur les entreprises ayant des projets'],
        ['figure' => '77 %', 'quote' => '« Au global, 77 % des TPE PME exploitent leurs données pour piloter l\'activité de leur entreprise. Les logiciels métiers constituent le plus souvent la solution la plus utilisée. »', 'page' => '49', 'base' => 'la page donne des bases par domaine (comptabilité, ventes, paie…), pas pour le total'],
        ['figure' => '39 %', 'quote' => '« 39 % des TPE PME utilisent des solutions d’intelligence artificielle soit trois fois plus qu’en 2024 (+26 points). Ce taux est de 53 % pour les PME. »', 'page' => '53', 'base' => $all],
        ['figure' => '9 %', 'quote' => 'Graphique « Types d’usage » de l’IA : « Automatisation des tâches » 9 % (+4 pts) ; « Analyse de données, prévision, optimisation des ressources » 11 % (+6 pts).', 'page' => '54', 'base' => $all],
    ];
    $scenarios = [
        ['title' => 'De la demande au devis', 'demo' => 'https://orvan-intervention.fr/', 'external' => true, 'demoLabel' => 'ORVAN en ligne', 'by_hand' => '4 champs à taper (29 caractères) et 1 choix dans une liste, en lisant un message libre', 'with_app' => '0 caractère à taper : 1 case à cocher et 1 bouton', 'rule' => 'On compte les caractères à taper pour recopier « Boulangerie exemple », « Ville B », « 2 » et « 18 », et les choix à faire ; on ne compte ni les espaces de mise en forme ni la relecture.'],
        ['title' => 'De la demande au planning', 'demo' => route('projects.orvan.figures'), 'external' => false, 'demoLabel' => 'ORVAN en chiffres', 'by_hand' => '4 informations à recopier dans l’agenda (le client, le lieu, la durée, l’équipe), puis le temps de route à calculer de tête', 'with_app' => '1 choix d’équipe et d’heure, ou 1 clic sur « Meilleur créneau » ; la route est comptée par l’application', 'rule' => 'On compte les informations de la demande qui doivent réapparaître dans l’agenda, et les calculs laissés à la personne.'],
        ['title' => 'De l’intervention au compte rendu', 'demo' => 'https://github.com/orvanintervention-gif/preuves-techniques', 'external' => true, 'demoLabel' => 'le dépôt public de preuves', 'by_hand' => 'le compte rendu retapé le soir : 5 informations (la référence, le client, les horaires, les points faits, le constat)', 'with_app' => '0 information retapée : le compte rendu arrive au bureau depuis le téléphone', 'rule' => 'On compte les informations qui figurent sur le carnet de l’intervenant et doivent être recopiées au bureau.'],
    ];
@endphp
<main id="contenu" class="content-page barometer-page">
    <section class="page-hero shell">
        <p class="eyebrow">Baromètre ÉMET · numéro 0 · décembre 2026</p>
        <h1>Anatomie <em>d’une ressaisie.</em></h1>
        <p class="page-lead">Recopier une information d’un outil à l’autre : combien de fois, et à quel endroit ? Ce numéro 0 sépare trois choses qu’on mélange souvent : ce que disent les chiffres publics, ce que nous avons compté nous-mêmes, et ce que nous ne savons pas.</p>
        <p class="sprint-notice" role="note"><strong>Aucune enquête n’a été menée par ÉMET.</strong> Les chiffres nationaux sont ceux de France Num, cités mot pour mot avec leur source. Nos comptages portent sur nos propres scénarios fictifs ; chacun peut les refaire.</p>
    </section>

    <section class="section shell" aria-labelledby="barometer-public-title">
        <div class="section-heading"><p class="eyebrow">Étage 1 · les chiffres publics</p><h2 id="barometer-public-title">Ce que dit<br><em>le Baromètre France Num 2026.</em></h2><p>Enquête de la Direction générale des Entreprises (France Num) auprès de 9 655 TPE et PME. Les phrases ci-dessous sont recopiées telles quelles du rapport, avec leur page ; les graphiques sont lus tels qu’ils sont imprimés.</p></div>
        <div class="barometer-figures">
            @foreach ($public as $item)
                <figure class="content-card barometer-figure">
                    <p class="barometer-number">{{ $item['figure'] }}</p>
                    <blockquote>{{ $item['quote'] }}</blockquote>
                    <figcaption class="offer-disclaimer">Rapport, page {{ $item['page'] }} · base : {{ $item['base'] }}</figcaption>
                </figure>
            @endforeach
        </div>
        <p class="offer-disclaimer">Source : <a class="inline-link" href="{{ $report['url'] }}" target="_blank" rel="noopener">{{ $report['label'] }} <span aria-hidden="true">↗</span></a>. La page 11 est un résumé ; les autres pages citées donnent la question posée et la base.</p>
        <p class="offer-disclaimer">Le <a class="inline-link" href="{{ $source['url'] }}" target="_blank" rel="noopener">communiqué du 28 septembre 2026 <span aria-hidden="true">↗</span></a> donne des chiffres un peu différents (40 % pour l’IA, « 11 % pour automatiser des tâches », 78 % de projets, 76 % pour les données). Nous citons le rapport : il donne 39 %, et ses 11 % portent sur l’analyse de données, la prévision et l’optimisation ; l’automatisation des tâches y est à 9 % (page 54).</p>
    </section>

    <section class="section section-surface" aria-labelledby="barometer-ours-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Étage 2 · nos comptages</p><h2 id="barometer-ours-title">Trois scénarios fictifs,<br><em>comptés à la main.</em></h2><p>Pour chaque scénario, nous comptons ce qu’il faut recopier à la main, puis avec une application où la donnée est saisie une seule fois. Ce sont des comptages de gestes, pas des mesures de temps ; ils valent pour nos scénarios, pas pour votre entreprise.</p></div>
            <div class="barometer-table-wrap" role="region" aria-label="Les trois scénarios comptés" tabindex="0">
                <table class="comparison-table barometer-table">
                    <caption>Ce qu’il faut recopier, scénario par scénario (comptage ÉMET du 29/11/2026, sur des données fictives).</caption>
                    <thead><tr><th scope="col">Scénario</th><th scope="col">À la main</th><th scope="col">Avec l’application</th><th scope="col">À refaire vous-même</th></tr></thead>
                    <tbody>
                        @foreach ($scenarios as $scenario)
                            <tr><th scope="row">{{ $scenario['title'] }}</th><td>{{ $scenario['by_hand'] }}</td><td>{{ $scenario['with_app'] }}</td><td><a class="inline-link" href="{{ $scenario['demo'] }}"@if (! empty($scenario['external'])) target="_blank" rel="noopener"@endif>{{ $scenario['demoLabel'] }}@if (! empty($scenario['external'])) <span aria-hidden="true">↗</span>@endif</a></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h3>La règle de comptage</h3>
            <ul class="comparison-rule">
                @foreach ($scenarios as $scenario)
                    <li><strong>{{ $scenario['title'] }} :</strong> {{ $scenario['rule'] }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section shell" aria-labelledby="barometer-unknown-title">
        <div class="section-heading"><p class="eyebrow">Étage 3 · ce que nous ne savons pas</p><h2 id="barometer-unknown-title">Aucune réponse de visiteurs,<br><em>et c’est voulu.</em></h2><p>Nous n’enregistrons aucune réponse de visiteurs : nous n’avons donc aucune donnée privée à publier, et nous n’inventons aucun chiffre. Pour vérifier nos propres réalisations, consultez ORVAN en ligne et ses chiffres vérifiables.</p></div>
        <div class="project-actions"><a class="button button-gold" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a><a class="button button-outline" href="https://github.com/orvanintervention-gif/preuves-techniques" target="_blank" rel="noopener">Consulter le dépôt de preuves <span aria-hidden="true">↗</span></a></div>
    </section>

    <section class="section section-surface" aria-labelledby="barometer-method-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">La méthode</p><h2 id="barometer-method-title">Pour refaire<br><em>ce numéro 0.</em></h2></div>
            <ol class="comparison-rule">
                <li>Ouvrez le rapport de l’étage 1 à la page indiquée et vérifiez chaque phrase citée : elle y figure mot pour mot.</li>
                <li>Relisez chaque scénario de l’étage 2 et comptez, avec la règle indiquée, ce qu’il faut taper ou recopier, puis comparez avec nos réalisations en ligne et notre dépôt public de preuves.</li>
                <li>Si vous trouvez un écart, écrivez-nous : nous corrigeons et nous datons la correction sur cette page.</li>
            </ol>
            <p class="offer-disclaimer">Numéro 0 publié par ÉMET Analytics. Dernière vérification des citations : 29 novembre 2026.</p>
        </div>
    </section>
</main>
@endsection
