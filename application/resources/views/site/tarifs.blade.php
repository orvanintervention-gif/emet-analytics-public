@extends('layouts.site')

@section('content')
{{-- Lot 2 (29/11) : la grille du fichier 15 validée par Sasha (Fondateur à 2&nbsp;190 € retenu par le cerveau), page « Tarifs » du plan 146, partie 11.D.
     Toutes les offres : TVA non applicable. Aucune garantie de recette ni crédit du diagnostic (non validés). Aucun concurrent nommé. --}}
@php($vat = 'TVA non applicable, art. 293 B du CGI')
@php($founderPrice = $founderPricing['current']['price_label'])
<main id="contenu" class="content-page pricing-page">
    <section class="page-hero shell pricing-hero">
        <p class="eyebrow">Tarifs · prix écrits d’avance</p>
        <h1>Une application à votre façon de travailler.<br><em>Votre budget, avant de vous engager.</em></h1>
        <p class="page-lead">Du premier outil à la plateforme de commande, vous recevez un prix et un calendrier écrits avant de signer. {{ $vat }}.</p>
        <div class="project-actions"><a class="button button-gold" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a><a class="button button-outline" href="{{ route('requests.create.project') }}">Décrire mon projet par écrit</a></div>
    </section>

    <section class="section shell" aria-labelledby="pricing-tiers-title">
        <div class="section-heading"><p class="eyebrow">Quatre paliers</p><h2 id="pricing-tiers-title">Du petit outil<br><em>à la plateforme.</em></h2></div>
        <div class="pricing-grid">
            <article class="offer-card pricing-card">
                <p class="pricing-card-name">Outil ciblé</p>
                <p class="pricing-card-price">de 399 à 790&nbsp;€</p>
                <p class="pricing-card-for">Une tâche répétitive à automatiser.</p>
                <ul><li>1 automatisation ou 1 mini-parcours testable</li><li>Exemple : une demande en ligne qui arrive avec son prix</li><li>Délai : 5 à 7 jours après validation écrite du périmètre</li></ul>
                <p class="pricing-card-proof">Preuve : <a href="https://orvan-intervention.fr/" target="_blank" rel="noopener">le calcul de prix sur ORVAN en ligne <span aria-hidden="true">↗</span></a></p>
            </article>
            <article class="offer-card offer-highlight pricing-card">
                <p class="pricing-card-badge">{{ $founderPricing['current']['state_label'] }} · {{ $founderPricing['current']['period_label'] }}</p>
                <p class="pricing-card-name">Édition Fondateur</p>
                <p class="pricing-card-price">{{ $founderPrice }}&nbsp;€</p>
                <p class="pricing-card-for">Votre première application de gestion.</p>
                <ul><li>3 fonctions métier écrites avec vous, l’IA et le socle</li><li>La connexion API nécessaire à ces fonctions</li><li>La passation IA : on vous apprend à la faire évoluer</li><li>Délai : 7 à 15 jours après validation écrite du périmètre</li></ul>
                <p class="pricing-card-proof">Preuve : <a href="{{ route('projects.orvan.figures') }}">ORVAN en chiffres</a> et <a href="https://github.com/orvanintervention-gif/preuves-techniques" target="_blank" rel="noopener">le dépôt de preuves <span aria-hidden="true">↗</span></a></p>
                <a class="button button-gold" href="{{ route('offers.founder') }}">Voir l’Édition Fondateur</a>
            </article>
            <article class="offer-card pricing-card">
                <p class="pricing-card-name">Application Pro</p>
                <p class="pricing-card-price"><small>à partir de</small> 4&nbsp;290&nbsp;€</p>
                <p class="pricing-card-for">Une équipe, ses clients et ses outils dans le même parcours.</p>
                <ul><li>6 à 8 fonctions métier</li><li>Un espace client dédié et 2 connecteurs standard</li><li>Délai : 3 à 5 semaines après le cadrage d’architecture (799&nbsp;€, ci-dessous)</li></ul>
                <p class="pricing-card-proof">Preuve : <a href="{{ route('projects.martha') }}">Martha, en production</a></p>
            </article>
            <article class="offer-card pricing-card">
                <p class="pricing-card-name">Plateforme</p>
                <p class="pricing-card-price"><small>à partir de</small> 7&nbsp;490&nbsp;€</p>
                <p class="pricing-card-for">De la demande au prix, au paiement et au suivi.</p>
                <ul><li>Une règle de prix cadrée, un paiement standard</li><li>Le statut du client, un espace pro, l’administration</li><li>Délai fixé au cadrage d’architecture (799&nbsp;€, ci-dessous), une démonstration toutes les 2 semaines</li></ul>
                <p class="pricing-card-proof">Preuve : <a href="{{ route('projects.show', 'orvan-intervention') }}">ORVAN, qui tourne depuis juin 2026</a></p>
            </article>
        </div>
        <p class="pricing-why"><strong>Moins cher, parce que déjà construit et testé : vous ne payez que ce qui vous est propre.</strong> Nous avons d’abord construit pour nous. Le socle de notre application Martha (environ 133&nbsp;000 lignes de moteur, 4&nbsp;056 tests automatiques) et les briques de notre plateforme ORVAN (prix calculé, paiement, suivi) existent déjà et sont testés. Ce n’est pas un rabais : c’est du réemploi.</p>
        <p class="offer-disclaimer">Vous êtes un particulier ? <a class="inline-link" href="{{ route('particuliers') }}">Voir ÉMET Particuliers : votre IA installée avec vous, à distance ou sur place en option <span aria-hidden="true">→</span></a></p>
        <p class="offer-disclaimer">Une plateforme de la taille d’ORVAN (plusieurs rôles, affectation, finance…) : de 14&nbsp;490 à 23&nbsp;490&nbsp;€ à titre indicatif, puis un devis par étapes après le cadrage. Nous ne promettons jamais le prix d’un gros projet sans cadrage. Tous nos prix : {{ $vat }}.</p>
    </section>

    <section class="section section-surface" aria-labelledby="pricing-doors-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Deux portes d’entrée</p><h2 id="pricing-doors-title">Commencer petit,<br><em>sans vous engager sur le reste.</em></h2></div>
            <div class="offer-grid offer-grid-two">
                <article class="content-card pricing-door"><h3>Diagnostic · 199&nbsp;€</h3><p>Pour un dirigeant qui hésite, ou dont l’application faite avec un outil d’IA est bloquée. Vous recevez une note des écarts, les priorités et une estimation.</p><p class="pricing-card-for">Sous 48 h ouvrées après réception des éléments.</p></article>
                <article class="content-card pricing-door"><h3>Cadrage d’architecture · 799&nbsp;€</h3><p>Pour un projet de plus de 3 fonctions : la carte des rôles, les parcours, les risques, les tests, les coûts des services tiers, et un devis par lot.</p><p class="pricing-card-for">En 1 à 2 semaines.</p></article>
            </div>
            <p class="offer-disclaimer">{{ $vat }}. <a class="inline-link" href="{{ route('requests.create.project') }}">Demander un diagnostic ou un cadrage</a></p>
        </div>
    </section>

    <section class="section shell" aria-labelledby="simulator-title" data-budget-simulator data-founder-price="{{ (int) $founderPricing['current']['price'] }}" data-demo-outil="{{ route('projects.orvan.figures') }}" data-demo-fondateur="{{ route('projects.orvan.figures') }}" data-demo-pro="{{ route('projects.martha') }}" data-demo-plateforme="{{ route('projects.show', 'orvan-intervention') }}">
        <div class="section-heading"><p class="eyebrow">Simulateur · 4 questions, sans inscription</p><h2 id="simulator-title">Votre budget<br><em>en quatre clics.</em></h2><p>Rien n’est envoyé : le calcul se fait dans votre navigateur. Le résultat est indicatif ; le prix ferme figure dans le devis écrit, après le cadrage.</p></div>
        <form class="budget-simulator" action="#" novalidate>
            <fieldset><legend>1. Combien de fonctions métier ?</legend>
                <label><input type="radio" name="functions" value="1" checked> Une seule tâche</label>
                <label><input type="radio" name="functions" value="3"> Jusqu’à 3</label>
                <label><input type="radio" name="functions" value="5"> 4 ou 5</label>
                <label><input type="radio" name="functions" value="8"> De 6 à 8</label>
                <label><input type="radio" name="functions" value="9"> Plus de 8</label>
            </fieldset>
            <fieldset><legend>2. Vos clients doivent-ils…</legend>
                <label><input type="checkbox" name="portal"> avoir leur espace (portail client) ?</label>
                <label><input type="checkbox" name="payment"> payer en ligne ?</label>
                <label><input type="checkbox" name="pricing"> obtenir un prix calculé selon vos règles ?</label>
            </fieldset>
            <fieldset><legend>3. Combien d’outils à relier (e-mail, agenda, comptabilité…) ?</legend>
                <label><input type="radio" name="connectors" value="0" checked> Aucun</label>
                <label><input type="radio" name="connectors" value="1"> 1</label>
                <label><input type="radio" name="connectors" value="2"> 2</label>
                <label><input type="radio" name="connectors" value="3"> 3 ou plus</label>
            </fieldset>
            <fieldset><legend>4. Sur téléphone</legend>
                <label><input type="checkbox" name="pwa"> une application installable sur l’écran d’accueil</label>
            </fieldset>
        </form>
        <div class="budget-result" aria-live="polite" aria-atomic="true" data-budget-result>
            <p class="pricing-card-name" data-budget-tier>Outil ciblé</p>
            <p class="pricing-card-price" data-budget-amount>de 399 à 790&nbsp;€</p>
            <p data-budget-detail>Une automatisation ou un mini-parcours testable.</p>
            <p><a class="inline-link" data-budget-demo href="{{ route('projects.orvan.figures') }}">Voir la preuve correspondante <span aria-hidden="true">→</span></a></p>
            <p class="offer-disclaimer">Estimation indicative, {{ $vat }}. Les abonnements et consommations des services tiers (hébergement, API, outil d’IA) sont à votre charge, au prix de leur éditeur.</p>
        </div>
    </section>

    <section class="section section-surface" aria-labelledby="pricing-modules-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Modules à prix fixe</p><h2 id="pricing-modules-title">Ajouter ce qui vous manque,<br><em>au prix affiché.</em></h2></div>
            <table class="pricing-modules">
                <caption class="sr-only">Modules à prix fixe</caption>
                <thead class="sr-only"><tr><th scope="col">Module</th><th scope="col">Prix</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Une fonction métier en plus</th><td>490&nbsp;€</td></tr>
                    <tr><th scope="row">Une intégration standard (e-mail, agenda, export)</th><td>390&nbsp;€</td></tr>
                    <tr><th scope="row">Le paiement intégré (un parcours standard)</th><td>1&nbsp;290&nbsp;€</td></tr>
                    <tr><th scope="row">Un portail client</th><td>790&nbsp;€</td></tr>
                    <tr><th scope="row">Une application installable sur téléphone (PWA)</th><td>590&nbsp;€</td></tr>
                    <tr><th scope="row">Marque blanche pour les agences web, sur un périmètre revendeur cadré</th><td>1&nbsp;490&nbsp;€</td></tr>
                </tbody>
            </table>
            <p class="offer-disclaimer">Une application mobile native ou un paiement avancé sont chiffrés sur devis. {{ $vat }}.</p>
        </div>
    </section>

    <section class="section shell" aria-labelledby="pricing-cases-title">
        <div class="section-heading"><p class="eyebrow">Trois cas</p><h2 id="pricing-cases-title">Ce que coûte<br><em>un besoin courant.</em></h2></div>
        <div class="entry-grid">
            <article class="entry-card"><span class="entry-number">ÉDITION FONDATEUR · {{ $founderPrice }}&nbsp;€</span><h3>Un suivi interne</h3><p>Les demandes, les clients et le suivi des interventions réunis dans une application à votre nom, avec une IA qui prépare et que vous validez.</p></article>
            <article class="entry-card"><span class="entry-number">APPLICATION PRO · À PARTIR DE 4&nbsp;290&nbsp;€</span><h3>Un planning avec accès client</h3><p>Un planning qui refuse ce qui ne tient pas, des intervenants qui voient leurs missions, et des clients qui suivent l’avancement dans leur espace.</p><a class="inline-link" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a></article>
            <article class="entry-card"><span class="entry-number">PLATEFORME · À PARTIR DE 7&nbsp;490&nbsp;€</span><h3>Une commande avec prix, paiement et suivi</h3><p>Le client obtient son prix, commande, paie, et suit sa demande par un lien sécurisé : le parcours qu’ORVAN fait tourner en ligne.</p><a class="inline-link" href="{{ route('projects.show', 'orvan-intervention') }}">Voir ORVAN</a></article>
        </div>
    </section>

    <section class="section section-surface" aria-labelledby="pricing-trust-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Avant de signer</p><h2 id="pricing-trust-title">Vous savez ce que vous achetez.</h2></div>
            <ul class="pricing-trust">
                <li><strong>Un cadrage écrit :</strong> les fonctions, les exclusions, le prix et le calendrier, avant toute commande.</li>
                <li><strong>Un dépôt public de preuves :</strong> nos relevés techniques et chiffres vérifiables sur <a class="inline-link" href="{{ route('projects.orvan.figures') }}">ORVAN en chiffres</a> et sur <a class="inline-link" href="https://github.com/orvanintervention-gif/preuves-techniques" target="_blank" rel="noopener">GitHub <span aria-hidden="true">↗</span></a>.</li>
                <li><strong>Un paiement par étapes :</strong> pour l’Édition Fondateur, 30 % à la commande, 40 % à la version de test, 30 % à la livraison ; pour Pro et Plateforme, des jalons fixés au devis.</li>
                <li><strong>Des preuves en ligne :</strong> ORVAN et Martha tournent aujourd’hui, et vous pouvez les ouvrir.</li>
                <li><strong>Une comparaison franche :</strong> un logiciel du marché suffit parfois ; <a class="inline-link" href="{{ route('pages.comparison') }}">le comparatif</a> dit quand.</li>
            </ul>
            <p><a class="inline-link" href="{{ route('pages.method') }}">Comment on travaille, étape par étape <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

    <section class="section shell" aria-labelledby="pricing-after-title">
        <div class="section-heading"><p class="eyebrow">Après la livraison</p><h2 id="pricing-after-title">Vous n’êtes pas<br><em>dépendant de nous.</em></h2></div>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        <div class="offer-grid pricing-after-grid">
            <article class="content-card"><h3>Autonome · 0&nbsp;€ par mois chez ÉMET</h3><p>La formule que nous conseillons, avec la passation IA. Vous payez directement l’hébergement, les API et l’abonnement à l’outil d’IA, au prix de leur éditeur.</p></article>
            <article class="content-card"><h3>Maintenance · 100&nbsp;€ par mois</h3><p>Pour l’Outil ciblé et l’Édition Fondateur : hébergement et maintenance compris, sans les modifications. Les API sont facturées en plus, au prix du fournisseur. Pour Pro et Plateforme, une maintenance dédiée sur devis.</p></article>
            <article class="content-card"><h3>Atelier continu · 490&nbsp;€ par mois</h3><p>Un lot d’évolution cadré par mois, de 5 à 7 heures.</p></article>
        </div>
        <p class="offer-disclaimer">{{ $vat }}. Les droits sur les créations qui vous sont propres sont précisés au devis et prennent effet au paiement intégral ; le socle réutilisable ÉMET, les logiciels libres et les services tiers restent soumis à leurs propres conditions. Vos données restent les vôtres. <a class="inline-link" href="{{ route('pages.terms') }}">Conditions commerciales</a></p>
    </section>

    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Un premier échange suffit</p><h2>Votre projet,<br><em>avec son prix écrit.</em></h2><p>Décrivez le résultat attendu : nous vous répondons par écrit sous 24 h ouvrées, avec le palier qui correspond ou les questions à trancher.</p><div class="closing-actions"><a class="button button-gold" href="{{ route('requests.create.project') }}">Décrire mon projet par écrit</a><a class="button button-light-outline" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a></div></div></section>
</main>
@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/budget-simulator.js') }}?v=20261129-tarifs-2" defer></script>
@endpush
@endsection
