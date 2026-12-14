@extends('layouts.site')

@section('content')
@php($page = ['title' => 'Application métier sur mesure pour votre entreprise | ÉMET Analytics', 'description' => 'Des applications métier privées définies autour de vos processus, de vos données, de vos règles et de vos outils. Étude et suivi à distance, partout en France.'])
<main id="contenu" class="content-page custom-application-page">
    <section class="page-hero shell">
        <p class="eyebrow">Application métier · périmètre sur devis</p>
        <h1>Une application pensée pour vos équipes, vos règles et vos outils.</h1>
        <p class="page-lead">L’Édition Fondateur adapte déjà un premier périmètre à votre métier. Pour plusieurs processus liés, des règles complexes ou des intégrations nombreuses, nous étudions un développement plus étendu.</p>
        <p>ORVAN et Martha sont des systèmes réels construits à partir de besoins rencontrés dans nos propres activités : demandes à qualifier, missions à coordonner, appels à orienter, justificatifs à rapprocher, informations à retrouver. Ces exemples ne sont pas des modèles à recopier ; ils peuvent faire apparaître une piste utile à votre entreprise. Décrivez-nous ce que vous aimeriez rendre possible. Nous étudierons sa faisabilité, puis définirons par écrit le périmètre, le prix et les conditions avant de développer.</p>
        <a class="button button-gold" href="{{ route('requests.create.custom') }}">Décrire mon application sur mesure</a>
        <a class="button button-outline" href="{{ route('offers.founder') }}">Voir l’Édition Fondateur</a>
    </section>
    <section class="section section-surface" aria-labelledby="orvan-reference-title">
        <div class="shell routine-layout">
            <div><p class="eyebrow">Un système conçu pour nos propres activités</p><h2 id="orvan-reference-title">ORVAN, construit pour<br><em>notre activité de terrain.</em></h2><p>ORVAN est un système développé pour les besoins de notre propre activité. Son parcours relie les demandes, les règles métier, les interventions et leur suivi. C’est notre propre système, pas un résultat client.</p><a class="inline-link" href="{{ route('projects.show', 'orvan-intervention') }}">Découvrir le système ORVAN <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
    <section class="section section-surface offer-mockup-section" aria-labelledby="batipro-mockup-title">
        <div class="shell offer-mockup-layout offer-mockup-layout-custom">
            <div class="offer-mockup-copy">
                <p class="eyebrow">Exemple d’application sur mesure</p>
                <h2 id="batipro-mockup-title">BatiPro, une interface<br><em>dessinée autour du métier.</em></h2>
                <p>Cette maquette illustre une interface BatiPro : un assistant relié au suivi des chantiers et à la gestion de l’activité. Il s’agit d’une illustration de présentation, pas d’une application livrée à un client. Elle présente la façon dont les écrans, les données et les actions s’organisent autour d’un métier précis.</p>
            </div>
            <figure class="offer-mockup-frame offer-mockup-frame-custom">
                <img src="{{ asset('images/batipro-custom-mockup.jpg') }}" alt="Maquette illustrative BatiPro avec assistant conversationnel et tableau de bord mobile de suivi des chantiers" loading="lazy" decoding="async">
                <figcaption>Illustration de présentation BatiPro — exemple d’application sur mesure, non livré à un client.</figcaption>
            </figure>
        </div>
    </section>
    <section class="section section-surface" aria-labelledby="catalog-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Catalogue fonctionnel</p><h2 id="catalog-title">Composer les fonctions<br><em>autour de votre activité.</em></h2><p>Ces familles donnent des idées de départ. Nous étudions ensuite les liens entre elles, les outils à connecter et les contraintes de votre entreprise.</p><p>Ces pistes ne sont pas toutes déjà réalisées ni livrables telles quelles, et aucune fonction métier de ce catalogue n’est incluse d’office dans l’Édition Fondateur : les trois fonctions de cette édition sont définies avec vous, puis cadrées et chiffrées avant développement.</p></div>
            <div class="catalogue-grid">
                @foreach ($catalogue as $family)
                    <article class="content-card catalogue-card"><h3>{{ $family['title'] }}</h3><p>{{ $family['description'] }}</p></article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section shell" aria-labelledby="custom-scope-title">
        <div class="routine-layout">
            <div><p class="eyebrow">Un devis avant le développement</p><h2 id="custom-scope-title">Une ambition claire.<br><em>Un projet maîtrisé.</em></h2><p>Nous traduisons votre idée en parcours, fonctions, données, droits, connexions réalisables et rôle de l’IA. La proposition précise les livrables, les délais et le prix. Elle présente séparément l’hébergement, la maintenance et les consommations de services tiers.</p></div>
            <aside class="content-card"><h3>Vous décidez avec les bonnes informations</h3><p>Nous partons du résultat attendu et des outils déjà en place. Les fonctions sensibles et les dépendances à des fournisseurs tiers sont vérifiées avant le chiffrage. Vous connaissez le calendrier et les conditions de mise en service avant d’accepter.</p><a class="button button-gold" href="{{ route('requests.create.custom') }}">Transmettre mon besoin pour étude</a></aside>
        </div>
    </section>
    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Application métier sur mesure</p><h2>Parlons du travail<br>que l’outil doit <em>simplifier.</em></h2><p>Racontez-nous votre fonctionnement actuel et le résultat souhaité, même si vous ne savez pas encore quels écrans créer. Nous vous aiderons à définir un périmètre réalisable avant tout devis.</p><div class="closing-actions"><a class="button button-gold" href="{{ route('requests.create.custom') }}">Décrire mon besoin sur mesure</a><a class="button button-light-outline" href="{{ route('pages.immersion') }}">Commencer par une Immersion</a></div></div></section>
</main>
@endsection
