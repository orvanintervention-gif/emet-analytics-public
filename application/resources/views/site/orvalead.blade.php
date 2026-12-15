@extends('layouts.site')

@section('content')
{{-- Orvalead dans le portfolio (demande de Sasha, 14/12/2026). Règles du cerveau :
     - code privé : aucun lien de démonstration public, seulement des captures du mode démo (données 100 % fictives) ;
     - aucun nom de fournisseur de données payant sur la page ni sur les captures (masqués au moment de la capture) ;
     - chiffres et durée de construction pris uniquement dans CHIFFRES_VERIFIES.md (section Orvalead, comptage du 14/12/2026). --}}
@php($page = ['title' => 'Orvalead, l’outil de prospection B2B construit par ÉMET | ÉMET Analytics', 'description' => 'Orvalead repère les entreprises qui ont un besoin daté, vérifie leur dirigeant au registre officiel et classe les coordonnées avec leur source. L’IA propose, l’humain confirme. Code privé, captures du mode démonstration.'])
<main id="contenu" class="content-page orvalead-page">
    <style>
        .orvalead-page .orvalead-shot{margin:0;min-width:0;overflow:hidden;border:1px solid rgba(255,255,255,.16);border-radius:18px;background:#0b0d12;box-shadow:0 24px 55px rgba(0,0,0,.22)}
        .orvalead-page .orvalead-shot img{display:block;width:100%;height:auto}
        .orvalead-page .orvalead-shot figcaption{padding:12px 16px 14px;color:#354052;background:#F8F5EE;font-size:12px;line-height:1.55}
        .orvalead-page .orvalead-gallery{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px;align-items:start}
        .orvalead-page .orvalead-mobile-row{display:grid;grid-template-columns:minmax(220px,300px) minmax(0,1fr);gap:clamp(24px,5vw,60px);align-items:center;margin-top:28px}
        .orvalead-page .orvalead-figures{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
        .orvalead-page .orvalead-figure-value{font-size:clamp(1.7rem,3vw,2.3rem);font-weight:700;margin:0 0 4px}
        .orvalead-page .orvalead-private{font-size:.92rem}
        @media (max-width:900px){.orvalead-page .orvalead-gallery,.orvalead-page .orvalead-mobile-row{grid-template-columns:minmax(0,1fr)}.orvalead-page .orvalead-figures{grid-template-columns:repeat(2,minmax(0,1fr))}.orvalead-page .orvalead-mobile-row .orvalead-shot{max-width:320px}}
    </style>

    <section class="page-hero shell project-feature-hero">
        <div class="project-feature-copy">
            <p class="eyebrow">Outil de prospection B2B · construit par ÉMET · code privé</p>
            <h1>Orvalead : trouver les bonnes entreprises, et la bonne personne à appeler.</h1>
            <p class="page-lead">Orvalead repère les entreprises qui ont un besoin daté en ce moment, vérifie qui les dirige au registre officiel, rassemble les moyens de le joindre avec leur source et leur date, puis les classe pour qu’une équipe commerciale appelle les bonnes personnes en premier.</p>
            @include('site.partials.author-line', ['prefix' => 'Conçu par'])
            <p>L’IA propose, l’humain confirme : l’agent prépare une recherche et en affiche le coût, mais rien n’est lancé, aucun appel ni aucun e-mail ne part sans un clic de validation.</p>
            <div class="project-actions"><a class="button button-gold" href="{{ route('requests.create.project') }}">Parler d’un outil de prospection</a><span>Code privé · captures du mode démonstration</span></div>
            <p class="offer-disclaimer orvalead-private">Le code d’Orvalead n’est pas publié et l’outil n’a pas de démonstration publique. Les écrans ci-dessous sont des captures réelles de son mode démonstration, avec des données entièrement fictives (entreprises, personnes, numéros et adresses). Pourquoi&nbsp;? Orvalead travaille sur de vraies entreprises et de vrais dirigeants&nbsp;: nous ne publions jamais leurs coordonnées réelles sur ce site.</p>
        </div>
        <figure class="orvalead-shot">
            <img src="{{ asset('images/orvalead-leads-du-jour.webp') }}" alt="Capture d’Orvalead en mode démonstration : les nouveaux leads du jour, avec le dirigeant, ses coordonnées, leur origine datée et leur livrabilité" width="1440" height="900" fetchpriority="high" decoding="async">
            <figcaption>Les nouveaux leads du jour : chaque coordonnée porte son origine, sa date et sa livrabilité. Capture du mode démonstration, données fictives.</figcaption>
        </figure>
    </section>

    <section class="section section-surface" aria-labelledby="orvalead-what-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Ce que fait Orvalead</p>
                <h2 id="orvalead-what-title">Moins de fichiers achetés,<br><em>plus de raisons d’appeler.</em></h2>
                <p>Les fichiers de prospection achetés sont souvent anciens et sans contexte : un commercial y perd ses journées à joindre des standards et des entreprises qui n’ont besoin de rien. Orvalead part de l’autre bout : un signal daté, puis la bonne personne.</p>
            </div>
            <div class="orvan-technical-grid">
                <article class="content-card"><span class="benefit-number">01</span><h3>Des signaux d’achat datés</h3><p>Recrutements, marchés publics, annuaires officiels, publications : chaque entreprise proposée arrive avec au moins une raison vérifiable et sa date.</p></article>
                <article class="content-card"><span class="benefit-number">02</span><h3>Un dirigeant vérifié au registre</h3><p>Le dirigeant est vérifié au registre officiel avant toute recherche de numéro. Quand plusieurs profils sont possibles, Orvalead demande de confirmer « est-ce bien lui ? ».</p></article>
                <article class="content-card"><span class="benefit-number">03</span><h3>Des sources branchées comme des briques</h3><p>Sources publiques et fournisseurs d’enrichissement autorisés sont interrogés tour à tour. Chaque coordonnée garde son niveau de confiance et sa date de vérification.</p></article>
                <article class="content-card"><span class="benefit-number">04</span><h3>Un tri honnête</h3><p>« Livrable » ou « non livrable », toujours avec la raison : standard générique, fournisseur non validé, opposition enregistrée… Rien n’est maquillé en contact direct.</p></article>
                <article class="content-card"><span class="benefit-number">05</span><h3>Un agent IA qui attend votre accord</h3><p>Vous décrivez votre cible en français ; l’agent propose une recherche, en affiche le coût estimé et son plafond, puis attend votre clic. Les dépenses sont plafonnées par jour.</p></article>
                <article class="content-card"><span class="benefit-number">06</span><h3>Contrôle avant export et traçabilité</h3><p>Avant toute remise, un contrôle vérifie la provenance, la fraîcheur, le droit de transmettre et les oppositions. Chaque changement de statut est inscrit dans un journal en ajout seul.</p></article>
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="orvalead-agent-title">
        <div class="section-heading">
            <p class="eyebrow">L’IA propose, l’humain confirme</p>
            <h2 id="orvalead-agent-title">Une conversation,<br><em>des actions soumises à votre accord.</em></h2>
            <p>Dans la discussion, l’agent résume ce qu’il a trouvé, propose la suite et affiche une carte de confirmation avec le volume, le coût estimé et ce qui va changer. Une identité incertaine est soumise à votre vérification avant toute recherche de mobile.</p>
        </div>
        <figure class="orvalead-shot">
            <img src="{{ asset('images/orvalead-discussion-confirmation.webp') }}" alt="Capture d’Orvalead : l’agent propose une recherche complémentaire avec son coût estimé et un bouton de confirmation, puis demande de confirmer l’identité d’un dirigeant" width="1440" height="900" loading="lazy" decoding="async">
            <figcaption>La discussion avec l’agent : une carte de confirmation avant toute dépense, puis une identité à confirmer. Capture du mode démonstration, données fictives.</figcaption>
        </figure>
    </section>

    <section class="section section-surface" aria-labelledby="orvalead-screens-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Les écrans de travail</p>
                <h2 id="orvalead-screens-title">Du lead à l’export,<br><em>chaque étape se vérifie.</em></h2>
                <p>Les fiches, le contrôle avant export et le journal des mouvements partagent les mêmes données. La version mobile reprend l’essentiel pour le terrain.</p>
            </div>
            <div class="orvalead-gallery">
                <figure class="orvalead-shot">
                    <img src="{{ asset('images/orvalead-fiche-lead-sources.webp') }}" alt="Capture d’Orvalead : une entreprise et son dirigeant, avec chaque coordonnée, son niveau de confiance, sa source datée et sa livrabilité" width="1440" height="900" loading="lazy" decoding="async">
                    <figcaption>Tous les leads : pour chaque coordonnée, la confiance, la source, la date et la raison si elle n’est pas livrable.</figcaption>
                </figure>
                <figure class="orvalead-shot">
                    <img src="{{ asset('images/orvalead-controle-avant-export.webp') }}" alt="Capture d’Orvalead : le contrôle avant export, avec la provenance, le droit de transmettre, les oppositions, la fraîcheur et l’information des personnes" width="1440" height="900" loading="lazy" decoding="async">
                    <figcaption>Le contrôle avant export : seules les coordonnées qui passent tous les contrôles sont livrées.</figcaption>
                </figure>
                <figure class="orvalead-shot">
                    <img src="{{ asset('images/orvalead-journal-mouvements.webp') }}" alt="Capture d’Orvalead : le journal des mouvements, avec la date, l’auteur, le statut avant et après, la note et une empreinte pour chaque entrée" width="1440" height="900" loading="lazy" decoding="async">
                    <figcaption>Le journal des mouvements : qui, quand, avant, après, avec une empreinte pour chaque entrée.</figcaption>
                </figure>
                <div class="content-card">
                    <h3>Ce que montrent ces captures</h3>
                    <p>En usage réel, Orvalead trouve de vraies entreprises, leurs vrais dirigeants et leurs vrais moyens de contact (téléphone, e-mail, site, profil professionnel), chacun avec sa source. Montrer ces données ici reviendrait à diffuser publiquement les coordonnées de personnes qui ne l’ont pas demandé. C’est pour cette seule raison que toutes les captures viennent du mode démonstration&nbsp;: entreprises, dirigeants, numéros (+33 6 00 00…) et adresses (domaines « exemple.fr ») y sont inventés. Les noms des fournisseurs de données sont aussi masqués.</p>
                </div>
            </div>
            <div class="orvalead-mobile-row">
                <figure class="orvalead-shot">
                    <img src="{{ asset('images/orvalead-mobile.webp') }}" alt="Capture d’Orvalead sur téléphone : la liste des leads à travailler, avec les profils à confirmer et les coordonnées internes ou livrables" width="585" height="1266" loading="lazy" decoding="async">
                    <figcaption>La version mobile, pour le terrain.</figcaption>
                </figure>
                <div>
                    <h3>Sur le terrain aussi</h3>
                    <p>Sur téléphone, le commercial retrouve ses leads, confirme un profil, change un statut en un clic et appelle directement depuis la fiche. Le même journal garde la trace de chaque mouvement.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section shell" id="construction" aria-labelledby="orvalead-build-title">
        <div class="section-heading">
            <p class="eyebrow">Comment il a été construit · comptage du 14/12/2026</p>
            <h2 id="orvalead-build-title">Construit avec méthode,<br><em>vérifié par plus de 400 tests.</em></h2>
            <p>Avant d’être présenté ici, Orvalead a reçu une passe de sécurité complète. Il a été conçu et piloté par le fondateur d’ÉMET, avec sa machine d’agents IA : un exécutant écrit le code, un contrôleur indépendant le relit, et les tests le vérifient.</p>
        </div>
        <div class="orvalead-figures">
            <article class="content-card"><p class="orvalead-figure-value">54&nbsp;000</p><h3>lignes de code (environ)</h3><p>Interface et moteur, sans les bibliothèques externes.</p></article>
            <article class="content-card"><p class="orvalead-figure-value">10&nbsp;700</p><h3>lignes de tests (environ)</h3><p>Écrites à côté du code pour en vérifier le comportement.</p></article>
            <article class="content-card"><p class="orvalead-figure-value">401</p><h3>tests automatiques réussis</h3><p>120 tests de l’interface, 18 parcours dans un vrai navigateur et 263 tests du moteur.</p></article>
        </div>
        <div class="orvan-technical-grid">
            <article class="content-card"><span class="benefit-number">01</span><h3>Interface</h3><p>Next.js, React et TypeScript. Chaque entrée est validée côté serveur ; l’agent IA passe par des outils définis et des plafonds de dépense réservés avant chaque appel.</p></article>
            <article class="content-card"><span class="benefit-number">02</span><h3>Moteur</h3><p>Python. Il interroge les sources publiques et les fournisseurs autorisés, garde une mémoire contre les doublons et date chaque information.</p></article>
            <article class="content-card"><span class="benefit-number">03</span><h3>Sécurité</h3><p>Session signée, contrôle de l’origine de chaque requête, protection contre les accès au réseau interne, politique de contenu stricte, et aucune faille connue dans les bibliothèques de l’interface au 14/12/2026.</p></article>
        </div>
        <p class="case-study-note">Le code d’Orvalead est privé : il n’est pas publié et peut être présenté lors d’un échange. Les chiffres viennent de notre comptage du 14/12/2026.</p>
    </section>

    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Votre prospection</p><h2>Un outil de prospection<br><em>à vos règles ?</em></h2><p>Vos cibles, vos signaux, vos règles de conformité et votre façon de travailler : nous partons de votre processus commercial et construisons seulement ce qui vous sert.</p><div class="closing-actions"><a class="button button-gold" href="{{ route('requests.create.project') }}">Parler de mon projet</a><a class="button button-light-outline" href="{{ route('projects.index') }}">Voir toutes les réalisations</a></div></div></section>
</main>
@endsection
