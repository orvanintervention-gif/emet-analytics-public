@extends('layouts.site')

@section('content')
{{-- Lot 3 (29/11) : la grille VIDE du banc d'essai ÉMET (plan 146, partie 12.C ; fiche 13, §4).
     Aucune note ni aucun résultat sur un concurrent, aucun concurrent nommé, jamais « plus puissant que ». --}}
@php($gestures = [
    ['n' => '1', 'title' => 'Du texte au devis, puis au résultat', 'text' => 'Le client décrit son besoin avec ses mots. L’outil en tire une demande complète, applique votre règle de prix particulière et prépare le devis.', 'success' => 'Le devis applique la règle sans retouche à la main, les totaux sont justes, et chaque montant se retrouve dans la règle.'],
    ['n' => '2', 'title' => 'De la commande au paiement, à l’équipe et au suivi', 'text' => 'Le client commande et paie, la mission part à la bonne équipe, et le client suit son statut. Le paiement se fait en bac à sable : aucun vrai débit.', 'success' => 'Le paiement d’essai est enregistré, la bonne équipe reçoit la mission, et le client voit chaque changement de statut.'],
    ['n' => '3', 'title' => 'Faire évoluer une règle soi-même, la tester, revenir en arrière', 'text' => 'La personne qui utilise l’outil change une règle, vérifie qu’elle marche, puis revient à la version d’avant.', 'success' => 'La nouvelle règle est testée avant d’être utilisée, et l’ancienne revient en un geste, sans perte de données.'],
])
@php($criteria = ['La règle appliquée', 'La validation par une personne', 'Le retour en arrière', 'Ce qui vous est remis'])
@php($states = [
    ['label' => 'Démontré', 'text' => 'vu en vrai, sur une version identifiée de l’outil, avec sa date.'],
    ['label' => 'Documenté', 'text' => 'écrit dans la documentation publique de l’éditeur, avec le lien.'],
    ['label' => 'Annoncé', 'text' => 'promis par l’éditeur, sans démonstration ni documentation.'],
    ['label' => 'À vérifier', 'text' => 'personne ne l’a encore montré.'],
])
<main id="contenu" class="content-page comparison-page">
    <section class="page-hero shell">
        <p class="eyebrow">Banc d’essai ÉMET · grille vide</p>
        <h1>Comparer des logiciels<br><em>sur le même dossier.</em></h1>
        <p class="page-lead">Avant de choisir un logiciel, faites-lui passer le même test qu’aux autres. Voici la grille du banc d’essai ÉMET, vide : servez-vous-en pour comparer vos propres outils, y compris le nôtre. Elle est gratuite.</p>
        <p>Nous ne publions aucune note sur un autre éditeur, et nous ne classons pas les outils entre eux : nous les comparons sur le même dossier.</p>
    </section>

    <section class="section shell" aria-labelledby="comparison-rule-title">
        <div class="section-heading"><p class="eyebrow">La règle du jeu</p><h2 id="comparison-rule-title">Le même dossier<br><em>pour tout le monde.</em></h2></div>
        <ul class="comparison-rule">
            <li><strong>La même règle métier particulière</strong> : celle qui sort de l’ordinaire chez vous (un tarif, une affectation, une condition).</li>
            <li><strong>Les mêmes données fictives</strong> : aucun vrai client, aucune vraie carte bancaire.</li>
            <li><strong>La même définition de « réussi »</strong>, écrite avant le test, pour chacun des trois gestes.</li>
            <li><strong>On mesure quatre choses</strong> : la règle appliquée, la validation par une personne, le retour en arrière, et ce qui vous est remis à la fin.</li>
        </ul>
    </section>

    <section class="section section-surface" aria-labelledby="comparison-gestures-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Trois gestes</p><h2 id="comparison-gestures-title">Ce que l’on fait faire<br><em>à chaque outil.</em></h2></div>
            <div class="entry-grid">
                @foreach ($gestures as $gesture)
                    <article class="entry-card"><span class="entry-number">GESTE {{ $gesture['n'] }}</span><h3>{{ $gesture['title'] }}</h3><p>{{ $gesture['text'] }}</p><p><strong>Réussi si :</strong> {{ $gesture['success'] }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="comparison-grid-title">
        <div class="section-heading"><p class="eyebrow">La grille, à remplir</p><h2 id="comparison-grid-title">Une case,<br><em>un niveau de preuve.</em></h2><p>Dans chaque case, notez l’un des quatre niveaux ci-dessous, avec la date et la source. Une case sans preuve reste « à vérifier ».</p></div>
        <dl class="comparison-states">
            @foreach ($states as $state)
                <div><dt>{{ $state['label'] }}</dt><dd>{{ $state['text'] }}</dd></div>
            @endforeach
        </dl>
        <div class="comparison-table-wrap" role="region" aria-label="Grille du banc d’essai, vide" tabindex="0">
            <table class="comparison-table">
                <caption>Grille du banc d’essai ÉMET : trois gestes, quatre critères, à remplir pour chaque outil comparé.</caption>
                <thead><tr><th scope="col">Geste et critère</th><th scope="col">Outil A</th><th scope="col">Outil B</th><th scope="col">Outil C</th></tr></thead>
                @foreach ($gestures as $gesture)
                    <tbody>
                        <tr class="comparison-gesture-row"><th scope="rowgroup" colspan="4">Geste {{ $gesture['n'] }} · {{ $gesture['title'] }}</th></tr>
                        @foreach ($criteria as $criterion)
                            <tr><th scope="row">{{ $criterion }}</th><td>À vérifier</td><td>À vérifier</td><td>À vérifier</td></tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
        </div>
        <p class="offer-disclaimer">Chaque fait noté sur un outil doit être public, daté et relié à sa source. Notre propre passage au banc d’essai sera filmé, puis publié sur cette page.</p>
    </section>

    <section class="section section-surface" aria-labelledby="comparison-fair-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Être honnête</p><h2 id="comparison-fair-title">Ce que les outils établis<br><em>font très bien.</em></h2><p>Chaque famille d’outils a un terrain où elle est meilleure. Le nôtre est ailleurs : ce qui sort du standard, testé de bout en bout, et remis au client.</p></div>
            <div class="comparison-fair">
                <article class="content-card"><h3>Les ERP complets</h3><p><strong>Ils font très bien :</strong> la couverture la plus large de la gestion.</p><p><strong>Notre terrain à démontrer :</strong> une règle de prix ou d’affectation hors du standard, livrée avec son code.</p></article>
                <article class="content-card"><h3>Les CRM à grande échelle</h3><p><strong>Ils font très bien :</strong> les clients, les agents et la gouvernance pour de grandes équipes.</p><p><strong>Notre terrain à démontrer :</strong> un parcours qui sort du CRM (tarif, équipe, suivi), vérifiable de bout en bout et remis au client.</p></article>
                <article class="content-card"><h3>Les assistants intégrés à une suite bureautique</h3><p><strong>Ils font très bien :</strong> l’automatisation dans un système d’information déjà en place.</p><p><strong>Notre terrain à démontrer :</strong> une application à votre marque, hors de cette suite, et transmise.</p></article>
                <article class="content-card"><h3>Les outils de connaissances et de liaison</h3><p><strong>Ils font très bien :</strong> organiser l’information et relier vite des outils entre eux.</p><p><strong>Notre terrain à démontrer :</strong> un portail métier durable avec ses règles testées, pas une chaîne de connecteurs.</p></article>
                <article class="content-card"><h3>Les logiciels de devis et de comptabilité pour TPE</h3><p><strong>Ils font très bien :</strong> les flux standards (devis, relation client, comptabilité).</p><p><strong>Notre terrain à démontrer :</strong> ce qui se passe avant ou après le devis. Vous pouvez garder leur outil et ajouter le nôtre.</p></article>
            </div>
        </div>
    </section>

    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Votre règle la plus particulière</p><h2>Apportez-la,<br><em>on la teste sur le même dossier.</em></h2><p>Décrivez la règle qui vous pose problème : nous vous répondons par écrit sous 24 h ouvrées. Vous pouvez déjà vérifier nos propres réalisations en ligne.</p><div class="closing-actions"><a class="button button-gold" href="{{ route('requests.create.project') }}">Décrire ma règle par écrit</a><a class="button button-light-outline" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a></div></div></section>
</main>
@endsection
