@extends('layouts.site')

@section('content')
@php($page = ['title' => 'Martha, l’application de gestion agentique | ÉMET Analytics', 'description' => 'Martha, en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026) et en développement actif : conversations IA, données, équipes, projets, finances et opérations.'])
<main id="contenu" class="content-page martha-page">
    <section class="page-hero shell project-feature-hero martha-feature-hero">
        <div class="project-feature-copy">
            <p class="eyebrow">Produit métier ÉMET · application réelle</p>
            <h1>Un produit métier pour relier les opérations d’une entreprise.</h1>
            <p class="page-lead">Martha est une application de gestion agentique, conçue comme un produit pour les entreprises, en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026) et en développement actif. Martha est un produit ÉMET distinct, destiné à être commercialisé séparément. Il n’est ni livré ni inclus dans l’Édition Fondateur, qui en reprend uniquement la base d’interface conversationnelle. Sa conversation sert de point d’entrée vers un environnement de travail qui relie informations, espaces métier et opérations autorisées.</p>
            @include('site.partials.author-line', ['prefix' => 'Conçue par'])
            <p>Elle possède son interface, son serveur, ses données et ses règles d’accès. Martha est un produit distinct d’ORVAN, conçu pour répondre à des besoins plus larges de pilotage d’entreprise. Ses fonctions et ses connexions s’enrichissent régulièrement.</p>
            <div class="project-actions"><a class="button button-gold" href="https://martha.emet-analytics.com/" target="_blank" rel="noopener">Ouvrir Martha <span aria-hidden="true">↗</span></a><span>En production · en développement actif</span></div>
            <p class="offer-disclaimer">« Ouvrir Martha » mène à l’écran de connexion de l’application. Un compte de démonstration en lecture seule (données fictives, chat et actions désactivés) y est proposé.</p>
        </div>
        <figure class="martha-campaign-figure">
            <img src="{{ asset('images/martha-workspace-interface.jpg') }}" alt="Capture réelle de l’interface de Martha, mise en forme sur ordinateur et téléphone" width="1024" height="1280" fetchpriority="high" decoding="async">
            <figcaption>Capture réelle de l’interface de Martha, mise en forme sur ordinateur et téléphone.</figcaption>
        </figure>
    </section>

    <section class="section section-surface" aria-labelledby="martha-workspace-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Les espaces métier de Martha</p>
                <h2 id="martha-workspace-title">Un seul environnement<br><em>pour faire avancer l’activité.</em></h2>
                <p>Les vues de Martha partagent le contexte de l’organisation pour rapprocher les dossiers, les décisions et le travail à réaliser.</p>
            </div>
            <div class="martha-domain-grid">
                <article class="martha-domain-card"><span class="benefit-number">01</span><h3>Pilotage et décisions</h3><p>Un tableau de bord rassemble les indicateurs disponibles, les événements récents et les points qui demandent une décision. Les valeurs peuvent être rattachées à leurs sources et à leur période.</p><small>Tableau de bord · activité · décisions · checkpoints</small></article>
                <article class="martha-domain-card"><span class="benefit-number">02</span><h3>Clients, ventes et commandes</h3><p>Les fiches clients, les interactions, la prospection et les commandes s’organisent dans un même suivi. Une commande garde son client, son montant, son échéance et son état.</p><small>Clients · ventes · prospection · commandes · facturation</small></article>
                <article class="martha-domain-card"><span class="benefit-number">03</span><h3>Projets et développement</h3><p>Les projets et les nouvelles activités peuvent être suivis avec leurs étapes, leurs priorités, leurs livrables et les décisions qui leur sont liées.</p><small>Projets · portefeuille · développement d’activité</small></article>
                <article class="martha-domain-card"><span class="benefit-number">04</span><h3>Finances et engagements</h3><p>Budgets, dépenses, factures et préparation comptable donnent une vue de ce qui est prévu, engagé ou à vérifier. Les données externes ne sont considérées comme à jour qu’après connexion et synchronisation confirmées.</p><small>Budgets · dépenses · factures · préparation comptable</small></article>
                <article class="martha-domain-card"><span class="benefit-number">05</span><h3>Équipe et calendrier</h3><p>Les personnes, les responsabilités, les tâches et les rendez-vous se rattachent aux activités et aux projets concernés. Les automatisations peuvent organiser les rappels et les traitements planifiés.</p><small>Équipe · accès · tâches · calendrier · automatisations</small></article>
                <article class="martha-domain-card"><span class="benefit-number">06</span><h3>Documents et connaissances</h3><p>Les conversations, les documents et les recherches alimentent le contexte de travail. La recherche aide à retrouver une information sans confondre une donnée vérifiée avec une information manquante.</p><small>Discussions · documents · recherche · mémoire</small></article>
            </div>
            <p class="martha-architecture-caption">Son socle métier comprend aussi des modules spécialisés pour le commerce, les fournisseurs et l’approvisionnement, les stocks, la fabrication, la qualité, la logistique, la maintenance, la relation client et les ressources humaines. Ils permettent de structurer des chaînes comme offre → commande → facture, ou approvisionnement → stock → fabrication → contrôle qualité → expédition → retour. Leur disponibilité dépend du périmètre construit, des droits du compte et des connexions effectivement activées.</p>
        </div>
    </section>

    <section class="section shell martha-conversation-section" aria-labelledby="martha-conversation-title">
        <div class="section-heading">
            <p class="eyebrow">Interface réelle · application autonome</p>
            <h2 id="martha-conversation-title">La conversation est reliée<br><em>aux espaces de travail.</em></h2>
            <p>Sur ce visuel de l’interface réelle, le même compte retrouve la discussion sur téléphone et ordinateur. Le chat s’appuie sur les informations autorisées de Martha et peut ouvrir le parcours d’action correspondant.</p>
        </div>
        <figure class="martha-conversation-figure">
            <img src="{{ asset('images/martha-conversation-interface.jpg') }}" alt="Interface réelle d’une conversation avec Martha sur téléphone et ordinateur, présentée en situation" width="1280" height="720" loading="lazy" decoding="async">
            <figcaption>Interface réelle de la conversation dans l’application Martha, présentée en situation.</figcaption>
        </figure>
    </section>

    <section class="section section-surface" aria-labelledby="martha-connected-work-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Comment les fonctions se relient</p>
                <h2 id="martha-connected-work-title">De la question à une action<br><em>compréhensible et suivie.</em></h2>
                <p>Le travail de Martha suit un chemin explicite : le système distingue une réponse, une proposition d’action et un effet effectivement réalisé.</p>
            </div>
            <div class="martha-capability-grid">
                <article class="content-card"><span class="benefit-number">01</span><h3>Le bon périmètre</h3><p>La demande s’inscrit dans une organisation et, si nécessaire, dans l’activité concernée. Les données d’une autre entreprise ou d’une autre activité ne doivent pas se retrouver dans son contexte.</p></article>
                <article class="content-card"><span class="benefit-number">02</span><h3>Le contexte utile</h3><p>La recherche relie la discussion aux documents, décisions et dossiers accessibles. Le système peut retrouver les éléments utiles avant de préparer une réponse ou une opération.</p></article>
                <article class="content-card"><span class="benefit-number">03</span><h3>Les outils métier</h3><p>Des agents et fonctions spécialisées transmettent une demande aux services de Martha concernés : par exemple consulter un dossier, préparer une commande ou organiser une prochaine étape.</p></article>
                <article class="content-card"><span class="benefit-number">04</span><h3>Les droits et validations</h3><p>Les permissions déterminent ce que le compte peut lire ou modifier. Selon l’opération, Martha prépare une proposition, demande une confirmation, puis affiche son résultat.</p></article>
                <article class="content-card"><span class="benefit-number">05</span><h3>Les services connectés</h3><p>Les connecteurs servent de passerelle vers les outils externes. Chaque connexion nécessite ses propres autorisations et réglages ; le compte indique quelles connexions sont configurées et disponibles.</p></article>
                <article class="content-card"><span class="benefit-number">06</span><h3>Le suivi dans le temps</h3><p>Les événements, opérations différées et réponses de services sont conservés avec leur état. Une action en attente, terminée ou en erreur reste distinguable et peut être examinée.</p></article>
            </div>
        </div>
    </section>

    <section class="section shell martha-architecture" aria-labelledby="martha-architecture-title">
        <div class="section-heading">
            <p class="eyebrow">Architecture informatique réelle</p>
            <h2 id="martha-architecture-title">Une plateforme pensée<br><em>comme un système complet.</em></h2>
            <p>Martha est construite en Node.js et TypeScript. Son interface web communique avec un noyau applicatif qui gère le contexte, les accès, les opérations et les connexions.</p>
        </div>
        <ol class="martha-architecture-flow" aria-label="Les couches de l’architecture Martha">
            <li><span>01</span><div><strong>Interface et espaces métier</strong><small>La version web relie le chat aux vues de pilotage, clients, finances, projets, documents, équipe, calendrier et opérations.</small></div></li>
            <li><span>02</span><div><strong>Données durables et cloisonnement</strong><small>PostgreSQL conserve l’état de l’application. Les données sont rattachées à l’organisation et au périmètre métier concerné, avec des contrôles d’accès côté serveur.</small></div></li>
            <li><span>03</span><div><strong>Contexte et intelligence</strong><small>Une passerelle de modèles reçoit la demande utile ; les outils de recherche apportent les informations autorisées issues des discussions, des documents et des espaces métier.</small></div></li>
            <li><span>04</span><div><strong>Actions gouvernées</strong><small>Les fonctions passent par les règles d’accès, les politiques, les budgets et les confirmations nécessaires avant d’atteindre une action métier ou un service externe.</small></div></li>
            <li><span>05</span><div><strong>Événements et preuves</strong><small>Les opérations durables sont suivies par des files d’entrée et de sortie, des contrôles contre les doublons et un journal d’événements append-only.</small></div></li>
        </ol>
        <p class="martha-architecture-caption">Cette architecture relie la conversation au travail : Martha récupère le contexte autorisé, appelle une fonction définie, puis conserve l’état et la trace de l’opération.</p>
    </section>

    <section class="section section-surface" id="statut" aria-labelledby="martha-status-title">
        <div class="shell">
            <div class="martha-status-panel">
                <p class="eyebrow">Où en est Martha · comptage du 13/12/2026</p>
                <h2 id="martha-status-title">En production depuis septembre 2026,<br><em>en développement actif.</em></h2>
                <p>Martha n’est pas un outil réservé à l’équipe ÉMET : c’est un produit logiciel à part entière, pensé pour les entreprises. Au comptage du 13/12/2026, son code compte environ 299 000 lignes, tests compris : environ 133 000 pour le moteur, 59 000 pour l’interface et 107 000 pour les tests. Sa suite complète du 15/12/2026 compte 4 105 tests automatiques : 4 075 réussis, 30 ignorés, aucun échec. Chaque réponse de l’IA passe par un exécutant et un contrôleur : seule la réponse relue s’affiche.</p>
                <p><strong>Martha est en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026), en développement actif : de nouvelles fonctions arrivent chaque semaine.</strong></p>
            </div>
        </div>
    </section>

    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Une application métier à concevoir ?</p><h2>Des systèmes complets.<br><em>Des solutions à votre échelle.</em></h2><p>Martha est un produit ÉMET distinct. Les problèmes rencontrés en le construisant — comme ceux résolus avec ORVAN — nourrissent aussi notre travail avec les entreprises. Pour votre projet, nous partons de vos processus et définissons un périmètre adapté.</p><div class="closing-actions"><a class="button button-gold" href="{{ route('offers.founder') }}">Découvrir l’Édition Fondateur</a><a class="button button-light-outline" href="{{ route('offers.custom') }}">Voir le sur-mesure</a></div></div></section>
</main>
@endsection
