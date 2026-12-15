@extends('layouts.site')

@section('content')
{{-- Plan 119 (partie 14, puis moteurs 6 et 7) : « ORVAN en chiffres ».
     1re partie : uniquement des chiffres qu'un visiteur vérifie lui-même sur le site public d'ORVAN.
     2e partie (29/11, chiffres du code remplacés le 14/12) : les chiffres du code, pris dans CHIFFRES_VERIFIES.md (comptage du 14/12/2026), chacun avec sa date.
     Le nombre de « domaines » ou de modules n'est plus cité tant qu'il n'est pas recompté (décision du cerveau, 14/12/2026).
     Aucun nombre de clients, de missions, d'avis, de prix calculés ni de chiffre d'affaires ; aucune faiblesse ni aucun détail de sécurité. --}}
@php($orvanUrl = 'https://orvan-intervention.fr/')
@php($figures = [
    ['value' => '3', 'label' => 'façons de commander', 'text' => 'L’assistant IA, le parcours guidé ou le téléphone. Les trois mènent au même dossier et au même suivi.', 'check' => 'l’accueil d’ORVAN', 'url' => $orvanUrl],
    ['value' => '4', 'label' => 'étapes, du besoin à la clôture', 'text' => 'Le client décrit sa mission, ORVAN donne le prix, organise l’intervention, puis la clôture avec une preuve : photo, ticket ou validation du client.', 'check' => 'la rubrique « Comment ça marche »', 'url' => $orvanUrl],
    ['value' => '0 €', 'label' => 'débité à la commande', 'text' => 'Quand le prix est connu, la carte est seulement autorisée. Le débit a lieu une fois la mission réalisée.', 'check' => 'la page de commande', 'url' => $orvanUrl.'commander.html'],
    ['value' => '0', 'label' => 'compte client à créer', 'text' => 'Le client laisse son téléphone et son e-mail. Le suivi de sa demande lui arrive par e-mail, avec son lien personnel.', 'check' => 'la page de commande', 'url' => $orvanUrl.'commander.html'],
    ['value' => '15 km', 'label' => 'de zone autour de Tourves', 'text' => 'La page de commande calcule la distance jusqu’à l’adresse du client avant de donner le prix.', 'check' => 'la page de commande', 'url' => $orvanUrl.'commander.html'],
    ['value' => '6', 'label' => 'passages ORVAN Tournée par semaine', 'text' => 'Les petits besoins d’un même secteur sont regroupés sur des passages réguliers, chacun avec son créneau et ses frais affichés.', 'check' => 'la rubrique « ORVAN Tournée » de l’accueil', 'url' => $orvanUrl],
])
@php($buildFigures = [
    ['value' => '41 500', 'label' => 'lignes de code d’application (environ)', 'text' => 'Le code propre à la plateforme, sans compter les bibliothèques externes qu’elle utilise ni les tests.', 'date' => 'Comptage du 14/12/2026'],
    ['value' => '1 056', 'label' => 'tests automatiques', 'text' => 'Plus de 1 000 tests automatiques vérifient le comportement de la plateforme.', 'date' => 'Comptage du 14/12/2026'],
    ['value' => '24 000', 'label' => 'lignes de tests (environ)', 'text' => 'Le code des tests, écrit à côté de celui de la plateforme pour en vérifier le comportement à chaque modification.', 'date' => 'Comptage du 14/12/2026'],
    ['value' => '5 jours', 'label' => 'pour valider les premiers modules', 'text' => 'Le plan d’architecture date du 30/07/2026. Les premiers modules ont été validés du 31/07 au 04/08/2026.', 'date' => 'Modules validés du 31/07 au 04/08/2026'],
    ['value' => '09/08', 'label' => 'la version actuelle remplace l’ancienne', 'text' => 'ORVAN tourne depuis juin 2026. Sa version actuelle a remplacé l’ancienne le 09/08/2026, puis ses nouvelles pages publiques ont été mises en ligne le 08/10/2026.', 'date' => 'Relais le 09/08, nouvelles pages le 08/10/2026'],
    ['value' => '1', 'label' => 'fondateur, avec sa machine d’agents IA', 'text' => 'Un cerveau qui planifie, des exécutants qui codent, un contrôleur indépendant qui relit avant chaque mise en ligne.', 'date' => 'Méthode en place au 29/11/2026'],
])
<main id="contenu" class="content-page orvan-figures-page">
    <section class="page-hero shell">
        <div>
            <p class="eyebrow">ORVAN · en chiffres</p>
            <h1>ORVAN en chiffres.</h1>
            <p class="page-lead">ORVAN est la plateforme de services que nous avons construite et qui tourne en ligne. Voici ses chiffres, de deux sortes : ceux que vous vérifiez vous-même sur le site d’ORVAN, et ceux de son code, chacun avec sa date.</p>
            @include('site.partials.author-line', ['prefix' => 'Plateforme conçue par'])
            <p>Vous n’y trouverez ni nombre de clients, ni avis.</p>
            <div class="project-actions"><a class="button button-gold" href="{{ $orvanUrl }}" target="_blank" rel="noopener">Voir le site d’ORVAN <span aria-hidden="true">↗</span></a><a class="inline-link" href="{{ route('projects.show', 'orvan-intervention') }}">Le parcours ORVAN en détail <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
    <section class="section section-surface orvan-technical-section" aria-labelledby="orvan-figures-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Vérifiable sur le site d’ORVAN</p>
                <h2 id="orvan-figures-title">Six chiffres,<br><em>tous vérifiables.</em></h2>
                <p>Chaque carte indique où le vérifier. Ouvrez le site d’ORVAN à côté de cette page et comparez.</p>
            </div>
            <div class="orvan-technical-grid orvan-figures-grid">
                @foreach ($figures as $figure)
                    <article class="content-card orvan-figure">
                        <p class="orvan-figure-value">{{ $figure['value'] }}</p>
                        <h3>{{ $figure['label'] }}</h3>
                        <p>{{ $figure['text'] }}</p>
                        <p class="orvan-figure-check">À vérifier sur <a href="{{ $figure['url'] }}" target="_blank" rel="noopener">{{ $figure['check'] }} <span aria-hidden="true">↗</span></a></p>
                    </article>
                @endforeach
            </div>
            <p class="case-study-note">Chiffres relevés sur le site public d’ORVAN le 27 novembre 2026. Les tarifs, les horaires et les modalités en vigueur sont ceux affichés sur le site d’ORVAN.</p>
        </div>
    </section>
    <section class="section shell orvan-build-section" aria-labelledby="orvan-build-title">
        <div class="section-heading">
            <p class="eyebrow">Derrière le site · le code d’ORVAN</p>
            <h2 id="orvan-build-title">Ce qu’il a fallu construire,<br><em>chiffres datés.</em></h2>
            <p>ORVAN n’est pas un modèle de site rempli à la main : c’est une vraie application, écrite et testée par notre méthode. Chaque chiffre porte la date de son relevé.</p>
        </div>
        <div class="orvan-technical-grid orvan-figures-grid">
            @foreach ($buildFigures as $figure)
                <article class="content-card orvan-figure orvan-figure-build">
                    <p class="orvan-figure-value">{{ $figure['value'] }}</p>
                    <h3>{{ $figure['label'] }}</h3>
                    <p>{{ $figure['text'] }}</p>
                    <p class="orvan-figure-check">{{ $figure['date'] }}</p>
                </article>
            @endforeach
        </div>
        <p class="case-study-note">Chiffres tirés de nos relevés techniques, à la date indiquée sur chaque carte. Le code continue d’évoluer : ces chiffres sont ceux de ces dates.</p>
        <p class="case-study-note orvan-figure-check">Sécurité du site ÉMET : A+ chez Mozilla Observatory (12 tests réussis sur 12, vérifié le 30/11/2026) — <a href="https://developer.mozilla.org/en-US/observatory/analyze?host=emet-analytics.com" target="_blank" rel="noopener">voir le rapport public <span aria-hidden="true">↗</span></a>.</p>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
    </section>
    <section class="section section-surface orvan-figures-examples" aria-labelledby="orvan-examples-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Pour votre entreprise</p>
                <h2 id="orvan-examples-title">Nettoyage, courses, tournée :<br><em>ce ne sont que des exemples.</em></h2>
                <p>Les missions d’ORVAN servent à montrer une mécanique : une demande claire, un prix annoncé avant d’agir, un paiement sans surprise et un suivi sans compte à créer. Nous adaptons ces mêmes briques à votre métier, à votre nom et selon vos règles.</p>
                <div class="project-links"><a class="inline-link" href="https://github.com/sasha-bellalou/preuves-techniques" target="_blank" rel="noopener">Consulter le dépôt public de preuves <span aria-hidden="true">↗</span></a><a class="inline-link" href="{{ route('offers.founder') }}">Voir l’Édition Fondateur <span aria-hidden="true">→</span></a></div>
            </div>
        </div>
    </section>
    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Votre projet</p><h2>Votre activité a aussi<br>ses <em>propres règles ?</em></h2><p>Décrivez-nous le parcours, les données ou les décisions que votre futur outil devrait réunir. Nous étudierons le bon point de départ avec vous.</p><a class="button button-gold" href="{{ route('requests.create.project') }}">Parler de mon application</a></div></section>
</main>
@endsection
