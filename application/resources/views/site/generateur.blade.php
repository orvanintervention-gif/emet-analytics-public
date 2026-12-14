@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/generateur.css') }}?v=20261207-1">
@endpush

@section('content')
<main id="contenu" class="content-page generateur-page">
    <section class="page-hero shell">
        <p class="eyebrow">Nouveau projet · en construction</p>
        <h1>Le Générateur ÉMET</h1>
        <p class="page-lead">Aujourd’hui, une application sur mesure, c’est souvent des mois d’attente et des milliers d’euros chez une agence. Nous construisons un générateur qui la rend accessible à toutes les entreprises.</p>
    </section>

    <section class="section shell" aria-labelledby="generateur-vision-title">
        <h2 id="generateur-vision-title">Notre vision</h2>
        <ol class="generateur-steps">
            <li><strong>Vous racontez votre métier.</strong> L’IA vous pose les bonnes questions, comme un chef de projet qui prend le temps de comprendre.</li>
            <li><strong>Vous choisissez parmi quatre maquettes.</strong> Quatre directions vraiment différentes, à votre nom, côte à côte. Vous mélangez, vous affinez.</li>
            <li><strong>Vous voyez le récapitulatif avant de lancer.</strong> Comme le logiciel d’une imprimante 3D avant l’impression : ce qui sera construit, le prix total et le temps de fabrication estimé.</li>
            <li><strong>Vous appuyez sur « Lancer »… et votre application s’imprime sous vos yeux.</strong> Couche par couche, avec un suivi en direct, puis un message quand elle est prête à essayer.</li>
        </ol>
    </section>

    <section class="section shell" aria-labelledby="generateur-etat-title">
        <h2 id="generateur-etat-title">Où nous en sommes, sans enjoliver</h2>
        <div class="offer-grid offer-grid-two">
            <article class="content-card">
                <h3>Ce qui est fait</h3>
                <ul class="generateur-list">
                    <li><strong>La conception.</strong> Le parcours du client, l’esthétique, le calcul du prix, la gestion de l’IA, la sécurité et les règles légales ont été pensés et tranchés, point par point.</li>
                    <li><strong>Les fondations, construites et testées.</strong> Les briques qui ne doivent jamais faillir (la connexion, le paiement, les messages, l’assistant IA) existent déjà en code, avec plus de 150 tests automatiques et plus de 750 vérifications qui tournent à chaque modification.</li>
                </ul>
            </article>
            <article class="content-card">
                <h3>Ce qui reste à faire</h3>
                <ul class="generateur-list">
                    <li><strong>Le cœur visible.</strong> L’entretien avec l’IA, les quatre maquettes et la fabrication de l’application.</li>
                    <li><strong>Aucune date annoncée.</strong> Le Générateur ne sortira que lorsqu’il atteindra notre niveau d’exigence.</li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section shell" aria-labelledby="generateur-chemins-title">
        <h2 id="generateur-chemins-title">Deux chemins, au choix</h2>
        <div class="offer-grid offer-grid-two">
            <article class="content-card">
                <h3>Le Studio ÉMET, ouvert dès aujourd’hui</h3>
                <p>Un humain vous accompagne de bout en bout. C’est le bon choix si :</p>
                <ul class="generateur-list">
                    <li>vous voulez parler à quelqu’un et être conseillé avant même de savoir ce qu’il vous faut ;</li>
                    <li>vous devez reprendre un logiciel existant complexe ;</li>
                    <li>vous devez relier un outil rare ou ancien ;</li>
                    <li>vos règles métier sont très particulières.</li>
                </ul>
                <a class="button button-gold" href="{{ route('pages.pricing') }}">Voir le Studio et ses tarifs</a>
            </article>
            <article class="content-card">
                <h3>Le Générateur, bientôt</h3>
                <p>Autonome, rapide et bien moins cher, pour la grande majorité des besoins.</p>
                <p class="notice-soft">Soyons honnêtes : choisir l’humain, c’est payer le temps d’un humain, donc beaucoup plus cher. Ce n’est pas la garantie d’un meilleur résultat. C’est un choix de confort et d’accompagnement.</p>
            </article>
        </div>
    </section>

    <section class="section shell" aria-labelledby="generateur-preuves-title">
        <h2 id="generateur-preuves-title">Nos preuves</h2>
        <div class="offer-grid offer-grid-two">
            <article class="content-card"><h3>ORVAN</h3><p>Une plateforme de services en ligne, construite et exploitée par nous.</p><a class="button button-outline" href="{{ route('projects.orvan.figures') }}">ORVAN en chiffres</a></article>
            <article class="content-card"><h3>Martha</h3><p>Notre plateforme de gestion, en production.</p><a class="button button-outline" href="{{ route('projects.martha') }}">Découvrir Martha</a></article>
        </div>
    </section>

    <section class="section shell" aria-labelledby="generateur-contact-title">
        <h2 id="generateur-contact-title">Être tenu au courant</h2>
        <p>Vous voulez savoir quand le Générateur ouvrira, ou en parler dès maintenant ? <a href="{{ route('pages.contact') }}">Écrivez-nous</a>.</p>
    </section>
</main>
@endsection
