@extends('layouts.site')

@section('content')
@php
    $page = [
        'title' => 'Édition Fondateur : une application à votre nom | ÉMET Analytics',
        'description' => $founderPricing['is_prelaunch']
            ? 'Nouvelle offre ÉMET : l’interface chat de Martha adaptée à votre marque, reliée à une IA et à trois fonctions métier, ouvre officiellement le '.$founderPricing['launch_label'].' à '.$founderPricing['current']['price_label'].' €, partout en France.'
            : 'L’interface chat de Martha à votre marque, une IA et trois fonctions métier définies avec vous. Livrée en 7 à 15 jours après validation écrite du périmètre.',
    ];
    $modules = [
        ['Clients / CRM', 'Fiches clients, contacts, notes, historique, tags et documents liés.'],
        ['Prospects / pipeline', 'Prospects, étapes, tâches, relances et historique commercial.'],
        ['Projets et tâches', 'Projets, tâches, statuts, responsables, échéances et commentaires.'],
        ['Planning', 'Rendez-vous, événements, disponibilités simples et rappels.'],
        ['Documents', 'Classement, consultation, recherche et préparation de documents.'],
        ['Catalogue et offres', 'Produits ou services, tarifs, offres et brouillons de devis.'],
        ['Commandes et suivi', 'Commandes internes, statuts, dates et historique.'],
        ['Support', 'Tickets, statuts, priorités, attribution et historique.'],
        ['Missions et interventions', 'Missions, client, intervenant, état, checklist et preuves.'],
        ['Équipe et prestataires', 'Fiches, rôles, informations et affectations simples.'],
    ];
    $outOfScope = [
        'Plus de trois fonctions métier, ou des parcours et règles dont la complexité dépasse le premier périmètre convenu.',
        'Une identité entièrement redessinée ou une interface conçue écran par écran.',
        'Les connexions à un service sans API, les intégrations entre plusieurs logiciels et les reprises complexes de données sont étudiées et chiffrées séparément.',
        'Une migration multi-source ou un nettoyage important des données.',
        'La téléphonie (standard et appels), la facturation réglementaire native, l’application mobile native et WhatsApp.',
        'Gestion avancée des stocks, de la logistique ou de la fabrication.',
        'Application mobile native, ou prise en main directe d’un écran ou d’un logiciel externe par l’IA (navigation, saisie, clics), y compris pour piloter des outils sans API.',
        'Plusieurs sociétés, un portail externe avancé, des rôles spécifiques ou des exigences particulières d’hébergement et de sécurité.',
        'Des workflows complexes entre plusieurs logiciels.',
    ];
    $founderCurrentPrice = (int) $founderPricing['current']['price'];
@endphp
<main id="contenu" class="content-page founder-page">
    <div class="cosmos-band cosmos-band--dense has-cosmos">
    @include('site.partials.cosmos', ['cosmos' => 'fondateur'])
    <section class="page-hero shell founder-hero">
        <div class="founder-hero-head">
            <p class="eyebrow">Édition Fondateur · calendrier public</p>
            <h1>L’interface chat de Martha,<br><em>à votre marque.</em></h1>
        </div>
        <aside class="founder-price-card" aria-label="Prix affiché et statut de la demande">
            <span class="offer-index">UNE INTERFACE CHAT EN MARQUE BLANCHE</span>
            <p class="founder-price">{{ $founderPricing['current']['price_label'] }} <small>€</small></p>
            <p class="founder-price-taxed">TVA non applicable, art. 293 B du CGI (franchise en base)</p>
            <p><strong>{{ $founderPricing['current']['state_label'] }}</strong> · {{ $founderPricing['current']['period_label'] }}</p>
            <p>Offre destinée aux clients professionnels.</p>
            <a class="button button-gold" href="{{ route('callback.create', ['demo' => 1]) }}">Demander une démonstration avant accord</a>
            <p><strong>Pourquoi ce prix ?</strong> ÉMET a déjà conçu et financé cette base de chat pour ses propres activités. Le forfait finance l’adaptation à votre identité, la conception de vos trois fonctions métier et leur mise en service, pas une seconde fois la création complète de l’interface. C’est ce qui explique le tarif d’ouverture de ce périmètre.</p>
        </aside>
        <div class="founder-hero-copy">
            <p>Martha est un produit ÉMET distinct, destiné à être commercialisé séparément. Il n’est ni livré ni inclus dans l’Édition Fondateur, qui en reprend uniquement la base d’interface conversationnelle. Ses espaces et ses fonctions propres ne sont pas compris.</p>
            @if ($founderPricing['is_prelaunch'])
                <p class="page-lead">L’offre Fondateur ouvre officiellement le {{ $founderPricing['launch_label'] }} : une application privée en marque blanche, avec votre logo et vos couleurs, une IA reliée à trois fonctions métier adaptées avec vous. Le tarif d’ouverture est de {{ $founderPricing['current']['price_label'] }} € (TVA non applicable, art. 293 B du CGI) ; les {{ $founderPricing['increase_count_words'] }} hausses sont annoncées à l’avance.</p>
                <p>Vous pouvez nous contacter et demander une démonstration ou un devis dès maintenant. Une commande est possible avant l’ouverture officielle après acceptation du devis.</p>
            @else
                <p class="page-lead">L’offre Fondateur est ouverte : une application privée à votre identité, avec une IA et trois fonctions métier définies avec vous. Le tarif en vigueur ({{ $founderPricing['current']['price_label'] }} €, TVA non applicable, art. 293 B du CGI, {{ $founderPricing['current']['period_label'] }}) et la date de chaque palier sont indiqués dans le calendrier ci-dessous.</p>
            @endif
            <a class="button button-outline" href="{{ route('requests.create.founder') }}">Décrire mon besoin</a>
            <a class="button button-outline" href="{{ route('requests.create.custom') }}">Mon besoin dépasse le forfait ?</a>
        </div>
        <div class="founder-hero-notes">
            <p>Le socle comprend l’interface chat de Martha personnalisée avec votre nom, votre logo et vos couleurs, une IA et trois fonctions métier essentielles. Les comptes, les droits et le tableau de bord accompagnent l’application.</p>
            <p>Les familles de fonctions servent à choisir les besoins à traiter. Elles ne sont pas des modules standard : nous définissons avec vous les trois fonctions, leurs données, leurs étapes et les règles adaptées à votre métier. Les fonctions supplémentaires sont possibles sur devis.</p>
            <p>Vous pouvez demander une démonstration avant tout accord. Votre demande ne vous engage pas ; le périmètre, le prix, le délai et les conditions sont confirmés par écrit avant toute commande ou paiement.</p>
            <p><a class="inline-link" href="{{ route('pages.faq') }}">Voir les questions fréquentes</a></p>
        </div>
    </section>
    </div>

    @include('site.partials.founder-pricing-schedule', ['founderPricing' => $founderPricing, 'compact' => false])

    <section class="section shell" aria-label="Comparaison de l’offre">
        <p class="offer-disclaimer">Lors de notre recherche de novembre 2026, nous n’avons pas identifié d’offre réunissant le même périmètre dans les offres consultées. Cela ne prouve pas qu’aucune offre comparable n’existe : comparez les fonctions, les limites, les connexions et les conditions de livraison.</p>
    </section>

    <section class="section section-surface" aria-labelledby="founder-payment-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Un échéancier lié aux étapes du projet</p>
                <h2 id="founder-payment-title">Vous voyez avancer<br><em>l’application avant la livraison.</em></h2>
                <p>Le règlement de l’Édition Fondateur est réparti en trois jalons sur le prix du devis accepté. Pour le palier actuellement affiché, les montants ci-dessous sont calculés sur le périmètre de départ, hors éventuels ajouts convenus ensemble.</p>
            </div>
            <div class="benefit-grid">
                <article class="content-card"><span class="benefit-number">30 %</span><h3>À la commande</h3><p>{{ $founderPricing['installments'][0]['label'] }} € au tarif affiché. Le devis est accepté, puis le projet démarre quand l’acompte et les éléments nécessaires sont reçus.</p></article>
                <article class="content-card"><span class="benefit-number">40 %</span><h3>À la version fonctionnelle</h3><p>{{ $founderPricing['installments'][1]['label'] }} € après présentation d’une version de travail en environnement de test, selon le périmètre du devis.</p></article>
                <article class="content-card"><span class="benefit-number">30 %</span><h3>À la livraison</h3><p>{{ $founderPricing['installments'][2]['label'] }} € après la recette et les corrections prévues. La mise en service et la transmission sont organisées selon le devis accepté.</p></article>
            </div>
            <p class="offer-disclaimer">Les montants exacts suivent le tarif et le périmètre indiqués dans votre devis. Paiement par virement SEPA, selon l’échéance inscrite sur chaque facture. Le formulaire de demande ne vaut pas commande. <a class="inline-link" href="{{ route('pages.terms') }}">Lire les règles d’annulation, de rétractation et de remboursement</a>.</p>
        </div>
    </section>

    <section class="section shell" aria-labelledby="modules-title">
            <div class="section-heading"><p class="eyebrow">Vos fonctions métier</p><h2 id="modules-title">Trois fonctions essentielles.<br><em>Votre façon de les faire.</em></h2><p>Vous choisissez jusqu’à trois familles pour préciser les besoins qui comptent. À partir de ces repères, nous concevons avec vous les trois fonctions métier comprises dans l’offre : elles ne sont pas préfabriquées, et leurs données, étapes, accès et règles sont adaptés à votre entreprise. Le tableau de bord, les comptes, les droits et l’interface chat constituent le socle.</p></div>
        <ol class="delivery-list"><li><strong>Vous choisissez des repères</strong><span>Jusqu’à trois familles parmi la liste ci-dessous, pour indiquer les besoins qui comptent pour vous.</span></li><li><strong>Nous définissons trois fonctions avec vous</strong><span>Chaque fonction est décrite précisément : ses données, ses étapes, ses accès et ses règles.</span></li><li><strong>Elles sont inscrites au devis</strong><span>Le périmètre écrit fixe ce qui est inclus ; tout ce qui le dépasse est chiffré séparément.</span></li></ol>
        <div class="module-catalogue">
            @foreach ($modules as $index => [$name, $description])
                <article class="module-catalogue-card"><span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $name }}</h3><p>{{ $description }}</p></div></article>
            @endforeach
        </div>
        <p class="offer-disclaimer">Les trois fonctions sont définies dans le périmètre écrit. @include('site.partials.api-connection-note') Les règles particulièrement complexes sont aussi chiffrées séparément.</p>
    </section>

    <section class="section section-surface offer-mockup-section" aria-labelledby="founder-mockups-title">
        <div class="shell offer-mockup-layout">
            <div class="offer-mockup-copy">
                <p class="eyebrow">La base déjà développée pour Martha</p>
                <h2 id="founder-mockups-title">Le chat au cœur<br><em>de votre application métier.</em></h2>
                <p>Cette interface conversationnelle existe déjà dans Martha. Pour l’Édition Fondateur, nous en reprenons le principe et les fondations, puis nous remplaçons son identité par la vôtre et connectons l’IA aux trois fonctions métier convenues.</p>
                <p class="offer-disclaimer">Le visuel présente Martha, pas le produit complet vendu au client. Votre application est indépendante et son périmètre est défini avec vous.</p>
            </div>
            <figure class="offer-mockup-frame">
                <img src="{{ asset('images/martha-conversation-interface.jpg') }}" alt="Interface chat de Martha affichée sur téléphone et ordinateur" loading="lazy" decoding="async">
                <figcaption>L’interface chat de Martha est la base réutilisée et adaptée en marque blanche dans l’offre Fondateur.</figcaption>
            </figure>
        </div>
    </section>

    <section class="section section-surface" aria-labelledby="included-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Un travail développé pour nous, partagé avec vous</p>
                <h2 id="included-title">Nous avons déjà construit.<br><em>Vous en bénéficiez.</em></h2>
                <p>Pour gérer nos propres activités, ÉMET a conçu et perfectionné des applications métier réelles, dont Martha. Nous avons déjà investi le travail de conception et de développement de son interface conversationnelle, de son raccordement à l’IA et des fondations qui relient l’assistant aux fonctions métier.</p>
                <p>L’Édition Fondateur partage une partie de cette avance : nous reprenons la base du chat, l’habillons au nom, au logo et aux couleurs de votre entreprise, puis définissons avec vous trois fonctions adaptées à votre métier. Vous obtenez un outil privé, conçu pour votre activité plutôt qu’un assemblage de modules standards.</p>
                <p>Martha reste un produit ÉMET distinct. L’Édition Fondateur n’en comprend ni toutes les pages ni toutes les fonctions. Reconstituer Martha dans son ensemble — son produit, ses espaces et son architecture — serait un projet d’une tout autre ampleur.</p>
            </div>
            <div class="benefit-grid">
                <article class="content-card"><span class="benefit-number">01</span><h3>L’interface chat de Martha, personnalisée</h3><ul><li>Base conversationnelle déjà développée et fonctionnelle.</li><li>Nom de votre application, logo, couleurs et vocabulaire.</li><li>Accès privé sur ordinateur et mobile, avec les comptes et droits prévus.</li></ul><p>Martha et l’ensemble de ses pages restent un produit distinct ; l’offre reprend la base de chat utile à votre application.</p></article>
                <article class="content-card"><span class="benefit-number">02</span><h3>Trois fonctions métier adaptées</h3><p>Nous définissons trois fonctions essentielles avec vous : par exemple suivre des clients, organiser des interventions ou préparer des documents. Les familles du catalogue sont des repères, pas des modules prêts à l’emploi.</p><p>Vos données, vos étapes, vos accès et le vocabulaire de votre métier sont pris en compte. D’autres fonctions peuvent être ajoutées et chiffrées séparément.</p></article>
                <article class="content-card"><span class="benefit-number">03</span><h3>Une IA reliée à ces fonctions</h3><p>L’assistant est connecté aux fonctions convenues. Ses droits de consultation et les actions qu’il peut préparer ou effectuer sont définis avec vous, selon les rôles des utilisateurs.</p><p>Les actions sensibles ou externes peuvent demander une validation humaine. Les frais d’usage IA et des services tiers sont présentés avant engagement.</p></article>
            </div>
        </div>
    </section>

    <section class="section section-surface" aria-labelledby="routines-title">
        <div class="shell routine-layout">
            <div><p class="eyebrow">Automatisations de départ</p><h2 id="routines-title">Des routines simples,<br><em>selon vos priorités.</em></h2><p>Une routine peut notifier une échéance, créer une tâche périodique ou préparer une synthèse. Leur nombre, leurs déclencheurs et leurs validations sont précisés dans la proposition.</p><p>Les routines multi-logiciels ou comportant de nombreuses conditions sont étudiées sur devis.</p></div>
            <aside class="content-card"><h3>Import et connexions</h3><ul><li>La reprise d’un fichier CSV ou Excel propre peut être prévue après examen de sa structure.</li><li>@include('site.partials.api-connection-note')</li><li>Le paiement en ligne et la liaison bancaire passent par un prestataire agréé, sur votre propre compte ; leur faisabilité, leurs accès et leurs conditions sont précisés au devis.</li><li>La téléphonie (standard et appels) n’est pas comprise. Les services sans API, les intégrations entre plusieurs logiciels et les reprises complexes sont étudiés séparément.</li><li>Le paramétrage et la mise en service sont planifiés après validation des prérequis.</li></ul><p>Les fichiers de données ne sont pas demandés dans ce formulaire ; leur transmission sera organisée après cadrage.</p></aside>
        </div>
    </section>

    <section class="section shell" aria-labelledby="scope-title">
        <div class="section-heading"><p class="eyebrow">Hors du prix de départ</p><h2 id="scope-title">Un budget fiable suppose<br><em>un périmètre clair.</em></h2><p>Votre application est adaptée à votre entreprise dans le premier cadre convenu. Les besoins qui dépassent ce cadre sont étudiés et chiffrés séparément, avant toute réalisation.</p></div>
        <ul class="scope-list">@foreach ($outOfScope as $item)<li>{{ $item }}</li>@endforeach</ul>
        <a class="button button-outline" href="{{ route('requests.create.custom') }}">Décrire un besoin sur mesure</a>
    </section>

    <section class="section section-surface" aria-labelledby="hosting-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Hébergement et coûts d’usage</p><h2 id="hosting-title">Deux modes de fonctionnement,<br><em>selon votre organisation.</em></h2></div>
            <div class="offer-grid offer-grid-two">
                <article class="content-card"><h3>Sur vos comptes</h3><p>Vous utilisez vos comptes d’hébergement, de domaine et de fournisseur IA. ÉMET configure et déploie l’application dans le cadre convenu. Pour des tâches répétitives avec un modèle économique, comptez de l’ordre de 20 à 50 € par mois pour l’IA ; un modèle plus performant coûte davantage. Cette estimation est ajustée avec vous selon l’usage avant engagement. Hébergement et services externes sont payés aux fournisseurs concernés. La maintenance ÉMET est proposée séparément.</p></article>
                <article class="content-card"><h3>Maintenance facultative</h3><p>Vous pouvez choisir une maintenance facultative à 100 € par mois (TVA non applicable, art. 293 B du CGI). L’hébergement et la maintenance sont compris ; les modifications de l’application ne le sont pas.</p><p>L’usage des API reste facturé par leur fournisseur, à son prix ; la mise en place de la connexion prévue au devis est incluse. Les modalités liées au socle réutilisable ÉMET sont précisées dans les conditions du devis.</p></article>
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="delivery-title">
        <div class="section-heading"><p class="eyebrow">Étapes et livraison</p><h2 id="delivery-title">De la configuration<br><em>à la mise en service.</em></h2><p>Livraison en 7 à 15 jours après validation écrite du périmètre. Le calendrier exact figure au devis et suppose la remise des éléments et accès nécessaires.</p><p>Vous souhaitez voir l’interface avant de décider ? Demandez une démonstration : aucun accord ni paiement n’est nécessaire pour découvrir le principe de l’offre.</p><a class="button button-outline" href="{{ route('callback.create', ['demo' => 1]) }}">Demander une démonstration</a></div>
        <ol class="delivery-list"><li><strong>Découverte et faisabilité</strong><span>Nous comprenons le processus, les familles de fonctions, les utilisateurs, l’IA, les outils et les contraintes. Les options, dépendances et accès nécessaires sont étudiés avant de retenir une piste réaliste ou d’en expliquer les limites.</span></li><li><strong>Cadrage et conception</strong><span>Nous décrivons le périmètre, les exclusions, les étapes, le calendrier à confirmer et les coûts récurrents. Les parcours et choix fonctionnels sont examinés avant validation de la proposition écrite.</span></li><li><strong>Préparation</strong><span>Les contenus, accès et environnements nécessaires sont réunis ; les prérequis manquants sont listés avant le démarrage.</span></li><li><strong>Réalisation et vérification</strong><span>Après accord, nous construisons et documentons la solution convenue, contrôlons les parcours prévus et corrigeons les écarts inclus. Vous participez aux validations métier et les réserves restantes sont consignées.</span></li><li><strong>Mise en service et transmission</strong><span>Si le déploiement est prévu au devis, nous vérifions le fonctionnement après mise en service, clarifions les responsabilités et transmettons la documentation, les accès et les modalités d’export prévus au contrat.</span></li></ol>
        <p class="offer-disclaimer">La proposition distingue le code propre à votre projet du socle réutilisable ÉMET. Une période corrective de 30 jours à partir de la réception est prévue pour les anomalies des fonctions livrées ; les modalités de signalement et les exclusions figurent dans les conditions contractuelles.</p>
    </section>

    {{-- Lot 3 (29/11) : « pas d'enfermement » et passation IA (LOT_CODE_DIMANCHE_SOIR.md, point 4, texte tranché par le cerveau le 28/11). --}}
    <section class="section section-surface" id="passation" aria-labelledby="after-delivery-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Après la livraison</p><h2 id="after-delivery-title">Après la livraison,<br><em>on ne vous rend pas dépendant.</em></h2><p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p><p>Les droits sur les créations qui vous sont propres sont précisés au devis et prennent effet au paiement intégral. Le socle réutilisable ÉMET, les logiciels libres et les services tiers restent soumis à leurs propres conditions. Vos données restent les vôtres.</p><p><strong>Nous construisons le cœur de votre application. Ensuite, nous vous installons l’IA qui sait la faire évoluer : vous lui demandez en français, elle prépare la modification, vous vérifiez.</strong></p></div>
            <div class="offer-grid offer-grid-two">
                <article class="content-card"><h3>La passation IA, incluse dans l’Édition Fondateur</h3><ul class="handover-steps"><li>Nous installons chez vous un outil (Claude Code, Codex ou Antigravity), avec une session réservée à la maintenance de votre application.</li><li>Nous écrivons son fichier d’instructions : comment l’application est construite, les règles, les tests, et comment revenir en arrière.</li><li>Nous faisons une première séance guidée, en visio partout en France. Sur place en PACA : en plus.</li><li>Ensuite, vous demandez en français courant une petite fonction ou une amélioration, et l’outil la code. Vous la vérifiez.</li></ul></article>
                <article class="content-card"><h3>Trois formules après la livraison</h3><ol class="handover-plans"><li><strong>Autonome, avec la passation IA</strong> : celle que nous conseillons.</li><li><strong>Maintenance facultative</strong> : 100 € par mois (TVA non applicable, art. 293 B du CGI), hébergement et maintenance compris, sans les modifications. Les API sont facturées en plus, au prix du fournisseur.</li><li><strong>Sur devis</strong>, pour les grosses évolutions.</li></ol></article>
            </div>
            <div class="content-card handover-facts"><h3>Ce qu’il faut savoir</h3><ul class="handover-steps"><li>L’abonnement à l’outil d’IA est à votre charge, au prix de son éditeur.</li><li>Une sauvegarde et un retour arrière sont mis en place avant toute modification.</li><li>Les accès et les secrets restent chez vous.</li><li>L’IA de maintenance convient aux petites évolutions, pas aux refontes.</li><li>Nous restons joignables, sur devis.</li><li>Nous vous guidons et nous vous formons : nous ne promettons pas une autonomie totale.</li></ul></div>
            <p class="offer-disclaimer">Pour l’Édition Fondateur, la garantie corrective de 30 jours à compter de la réception s’applique selon les modalités et exclusions des conditions commerciales.</p>
        </div>
    </section>

    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Un premier échange sans commande en ligne</p><h2>Votre entreprise pourrait<br><em>déjà travailler autrement.</em></h2><p>Vous repartez d’une interface chat déjà développée, adaptée à votre marque et reliée à trois fonctions métier conçues pour votre activité. Consultez nos réalisations en ligne ou décrivez-nous le processus à simplifier ; vous recevrez un périmètre et des conditions écrites avant toute décision.</p><div class="closing-actions">@include('site.partials.cta', ['tone' => 'dark'])</div></div></section>
</main>
@endsection
