@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/particuliers.css') }}?v=20261201-1">
@endpush

@section('content')
<main id="contenu">
    {{-- Bandeau du Générateur ÉMET retiré le 09/12/2026 (décision de Sasha : trop loin de la finition pour l'annoncer). --}}
    <section class="home-hero-neutral has-cosmos" id="accueil" aria-labelledby="hero-title">
        {{-- Les vrais logos ÉMET, ORVAN et Martha sont gravés dans les astres de l'image (logo A, choisi par Sasha le 26/11). --}}
        @include('site.partials.cosmos', ['cosmos' => 'accueil'])
        <div class="home-hero-sky" aria-hidden="true">
            <span class="home-hero-stars home-hero-stars-far"></span>
            <span class="home-hero-stars home-hero-stars-near"></span>
            <span class="home-hero-glint"></span>
            <span class="home-hero-glint"></span>
            <span class="home-hero-glint"></span>
        </div>
        <div class="shell home-hero-neutral-inner">
            <p class="home-hero-eyebrow">ÉMET ANALYTICS · STUDIO D’INGÉNIERIE LOGICIELLE IA-NATIVE</p>
            <h1 id="hero-title">Vos applications métier, <em>construites et testées.</em></h1>
            <p class="home-hero-intro">Nous construisons des applications métier et des plateformes testées, avec des agents IA dont les actions se vérifient. Et nous vous transmettons la méthode.</p>
            <div class="home-hero-actions">
                @include('site.partials.cta')
            </div>
            {{-- Fiche 13 (§2) : seulement des chiffres vérifiés, avec la date du comptage ou du bilan. --}}
            <dl class="home-proof" aria-label="Ce que nous avons déjà construit">
                <div class="home-proof-item"><dt>Martha</dt><dd><strong><span class="nw">4&nbsp;105 tests automatiques</span> · <span class="nw">environ 299&nbsp;000 lignes</span></strong><span>En production depuis septembre 2026 (dernière mise en ligne le 15/12/2026), en développement actif</span></dd></div>
                <div class="home-proof-item"><dt>ORVAN</dt><dd><strong><span class="nw">plus de 1&nbsp;000 tests automatiques</span> · <span class="nw">environ 41&nbsp;500 lignes</span></strong><span>Plateforme de services : elle tourne depuis juin 2026 ; sa version actuelle depuis le 09/08/2026</span></dd></div>
                <div class="home-proof-item"><dt>Preuves publiques</dt><dd><strong><span class="nw">ORVAN en ligne</span> · <span class="nw">dépôt public</span></strong><span>Chiffres vérifiables et relevés techniques accessibles librement</span></dd></div>
            </dl>
            <p class="home-proof-note">Martha : lignes au comptage du 13/12/2026, code et tests compris (dont environ 133&nbsp;000 lignes de moteur) ; tests : suite complète du 15/12/2026. ORVAN : comptage du 14/12/2026 (code de l’application, sans les tests). Construit par son fondateur et sa machine d’agents IA. <a href="{{ route('projects.martha') }}#statut">Où en est Martha</a></p>
            <p class="home-hero-tool"><a href="https://orvan-intervention.fr/" target="_blank" rel="noopener">Voir ORVAN en ligne (orvan-intervention.fr) <span aria-hidden="true">↗</span></a></p>
            <p class="home-hero-tool"><a href="https://github.com/sasha-bellalou/preuves-techniques" target="_blank" rel="noopener">Consulter le dépôt public de preuves techniques <span aria-hidden="true">↗</span></a></p>
        </div>
    </section>

    <section class="emet-film" id="film" aria-labelledby="film-title">
        <style>
            .emet-film{background:#0b1220;padding:8px 0 64px}
            .emet-film-inner{max-width:960px;margin:0 auto;padding:0 16px;text-align:center}
            .emet-film-eyebrow{color:#d4a853;letter-spacing:.18em;font-size:.8rem;text-transform:uppercase;margin:0 0 8px}
            .emet-film h2{color:#f4ede2;font-size:clamp(1.4rem,3vw,2rem);margin:0 0 20px;font-weight:400}
            .emet-film h2 em{color:#dce3ee}
            .emet-film video{display:block;width:100%;height:auto;aspect-ratio:16/9;border-radius:14px;border:1px solid rgba(212,168,83,.45);box-shadow:0 18px 50px rgba(0,0,0,.45);background:#000}
            .emet-film-note{color:#b9c0cc;font-size:.9rem;margin:14px 0 0}
        </style>
        <div class="emet-film-inner">
            <p class="emet-film-eyebrow">Le film ÉMET · 60 secondes</p>
            <h2 id="film-title">Une soirée de dirigeante, <em>et ce qui change avec ÉMET.</em></h2>
            <video controls preload="none" playsinline poster="{{ asset('images/emet-film-couverture.jpg') }}" width="1280" height="720" aria-label="Film ÉMET, 60 secondes, avec le son">
                <source src="{{ asset('videos/emet-film.mp4') }}" type="video/mp4">
            </video>
            <p class="emet-film-note">Activez le son. Le film montre nos propres applications, ORVAN et Martha.</p>
        </div>
    </section>

    {{-- La machine du cerveau (Sasha, 30/11) : un encart vers /la-machine, où se trouvent la vidéo, son récapitulatif écrit et ses données structurées.
         L'accueil a déjà un lecteur (le film de 60 secondes) : un second lecteur avec 12 scènes de récapitulatif l'alourdirait. --}}
    <section class="machine-teaser" id="la-machine" aria-labelledby="machine-teaser-title">
        <div class="machine-teaser-inner">
            <a class="machine-teaser-poster" href="{{ route('machine') }}" aria-label="Voir la vidéo La machine du cerveau et lire son récapitulatif">
                <picture>
                    <source srcset="{{ \App\Support\MachineVideo::files()['poster_webp'] }}" type="image/webp">
                    <img src="{{ \App\Support\MachineVideo::files()['poster'] }}" alt="Image d’aperçu de la vidéo : l’écran de l’ordinateur du fondateur d’ÉMET, avec ses agents IA au travail" loading="lazy" width="1280" height="720">
                </picture>
                <span class="machine-teaser-play" aria-hidden="true">▶</span>
            </a>
            <div class="machine-teaser-copy">
                <p class="emet-film-eyebrow">Vidéo · {{ \App\Support\MachineVideo::DURATION_LABEL }} · filmée sur de vrais chantiers</p>
                <h2 id="machine-teaser-title">{{ \App\Support\MachineVideo::TITLE }}</h2>
                <p>{{ \App\Support\MachineVideo::DESCRIPTION }}</p>
                <div class="machine-teaser-actions">
                    <a class="button button-gold" href="{{ route('machine') }}">Voir la vidéo et son récapitulatif</a>
                    <a class="button button-light-outline" href="{{ route('particuliers') }}">ÉMET Particuliers</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section shell" id="offres" aria-labelledby="offer-title">
        <div class="section-heading"><p class="eyebrow">L’Édition Fondateur · {{ $founderPricing['current']['state_label'] }}</p><h2 id="offer-title">Le chat de Martha,<br><em>à votre marque et votre métier.</em></h2><p>Imaginez l’interface conversationnelle de Martha avec le nom, le logo et les couleurs de votre entreprise. L’offre y relie une IA à trois fonctions métier essentielles définies avec vous. Les familles présentées ci-dessous servent de repères : les fonctions, les données, les accès et les règles restent adaptés à votre activité.</p></div>
        <aside class="launch-notice" aria-label="Lancement de l’offre Édition Fondateur">
            @if ($founderPricing['is_prelaunch'])
                <p class="launch-notice-date">Nouvelle offre · ouverture officielle le {{ $founderPricing['launch_label'] }}</p>
                <p><strong>Tarif d’ouverture : {{ $founderPricing['current']['price_label'] }} € (TVA non applicable, art. 293 B du CGI).</strong> Les {{ $founderPricing['stage_count_words'] }} tarifs et leurs dates sont publiés ci-dessous : {{ $founderPricing['increase_count_words'] }} hausses annoncées à l’avance, puis un tarif final stable.</p>
                <p>Contactez-nous dès maintenant pour échanger ou demander un devis. Une commande est possible avant l’ouverture après acceptation du devis.</p>
            @else
                <p class="launch-notice-date">Édition Fondateur · calendrier public</p>
                <p><strong>Tarif en vigueur : {{ $founderPricing['current']['price_label'] }} € (TVA non applicable, art. 293 B du CGI).</strong> Ce tarif est garanti jusqu’à la fin de sa période ({{ $founderPricing['current']['period_label'] }}). Les dates des {{ $founderPricing['increase_count_words'] }} hausses suivantes sont fixées à l’avance et publiées ci-dessous.</p>
            @endif
        </aside>
        <div class="offer-grid offer-grid-two">
            <article class="offer-card offer-highlight"><a class="offer-card-preview" href="{{ route('offers.founder') }}" aria-label="Voir l’interface chat de Martha, base de l’Édition Fondateur"><img src="{{ asset('images/martha-conversation-interface.jpg') }}" alt="Interface de conversation de Martha sur téléphone et ordinateur" loading="lazy" width="1280" height="720"></a><span class="offer-index">APPLICATION ÉMET · ÉDITION FONDATEUR</span><h3>L’interface de Martha, en marque blanche.</h3><p>Votre application privée reprend la base de son chat avec votre identité, puis y relie une IA et trois fonctions métier adaptées à votre façon de travailler. Martha dans son ensemble n’est pas incluse.</p><div class="price"><strong>{{ $founderPricing['current']['price_label'] }} €</strong><span>{{ $founderPricing['current']['state_label'] }} · TVA non applicable, art. 293 B du CGI</span></div><p class="offer-disclaimer">Paiement en trois étapes : 30 % à la commande, 40 % à la version de test, 30 % à la livraison. Livrée en 7 à 15 jours après validation écrite du périmètre.</p><ul><li>Votre logo, vos couleurs et votre vocabulaire</li><li>Trois fonctions métier choisies avec vous</li><li>Fonctions supplémentaires étudiées sur devis</li></ul><a class="button button-gold" href="{{ route('offers.founder') }}">Voir le contenu et le tarif</a></article>
            <article class="offer-card"><a class="offer-card-preview" href="{{ route('offers.custom') }}" aria-label="Voir l’interface BatiPro de l’offre sur mesure"><img src="{{ asset('images/batipro-custom-mockup.jpg') }}" alt="Maquette illustrative BatiPro : assistant et suivi des chantiers" loading="lazy" width="1280" height="853"></a><span class="offer-index">PROJETS HORS CADRE FONDATEUR · SUR DEVIS</span><h3>Pour les projets de plus grande ampleur.</h3><p>Lorsque votre besoin dépasse ce premier cadre, nous concevons les parcours, les intégrations et les validations nécessaires à votre activité.</p><div class="price price-neutral"><strong>Sur devis</strong><span>après définition du périmètre</span></div><ul><li>Fonctions métier plus étendues</li><li>Intégrations et migrations étudiées</li><li>Proposition détaillée avant réalisation</li></ul><a class="button button-outline" href="{{ route('offers.custom') }}">Découvrir le sur-mesure</a></article>
        </div>
        <p class="offer-disclaimer">Pour nos propres activités, ÉMET a déjà conçu et perfectionné la base du chat IA. Nous partageons une partie de ce travail et consacrons l’offre à l’adapter à votre marque et à trois fonctions métier. @include('site.partials.api-connection-note') Le paiement en ligne et la liaison bancaire passent par un prestataire agréé, sur votre compte. Vous pouvez <a class="inline-link" href="{{ route('projects.orvan.figures') }}">consulter ORVAN en chiffres</a> ou <a class="inline-link" href="https://orvan-intervention.fr/" target="_blank" rel="noopener">ouvrir ORVAN en ligne</a> dès maintenant.</p>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        <p class="offer-disclaimer"><a class="inline-link" href="{{ route('pages.pricing') }}">Voir tous nos tarifs, de l’outil à 399 € à la plateforme, et simuler votre budget <span aria-hidden="true">→</span></a></p>
        @include('site.partials.founder-pricing-schedule', ['founderPricing' => $founderPricing, 'compact' => true])
    </section>

    <section class="section shell" id="realisations" aria-labelledby="work-title">
        <div class="section-heading section-heading-row"><div><p class="eyebrow">Construit pour nous d’abord · en ligne aujourd’hui</p><h2 id="work-title">Deux produits en ligne.<br><em>Des preuves que vous pouvez ouvrir.</em></h2></div><p>ORVAN est la plateforme de services que nous avons construite et qui tourne en ligne : prix calculé, commande guidée, paiement protégé et suivi par lien sécurisé. ORVAN tourne depuis juin 2026 ; sa version actuelle depuis le 09/08/2026. Martha, notre application de gestion agentique, est en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026) et en développement actif. Ces systèmes sont nés de nos propres activités. Ils montrent ce que nous savons construire, tester et faire tourner.</p></div>
        <div class="work-grid">
            @foreach ($projects as $project)
                <article class="work-card work-orvan">
                    @if ($project->slug === 'orvan-intervention')
                        <a class="work-art orvan-art project-brand-art campaign-work-art" href="https://orvan-intervention.fr/" target="_blank" rel="noopener" aria-label="ORVAN · plateforme en ligne : visiter le site ORVAN Intervention"><img src="{{ asset('images/orvan-home-mobile-screenshot.jpg') }}" alt="Capture réelle de la page d’accueil mobile de l’application ORVAN Intervention" loading="lazy" decoding="async" width="559" height="887"><span class="campaign-work-label">ORVAN · plateforme en ligne</span></a>
                    @else
                        <a class="work-art orvan-art" href="{{ route('projects.show', $project->slug) }}" aria-label="Voir le projet {{ $project->name }}"><span class="art-path"></span><span class="art-node art-node-a"></span><span class="art-node art-node-b"></span><span class="art-node art-node-c"></span><strong class="orvan-word">{{ $project->name }}</strong><span class="art-label">{{ $project->status === 'production' ? 'Projet opérationnel' : 'Projet en développement' }}</span></a>
                    @endif
                    <div class="work-meta"><span class="status-pill {{ $project->status === 'production' ? 'status-live' : 'status-dev' }}">{{ $project->status === 'production' ? 'Opérationnel' : 'En développement' }}</span><span>{{ $project->category }}</span></div>
                    <h3>{{ $project->name }}</h3><p>{{ $project->slug === 'orvan-intervention' ? 'Du besoin exprimé librement à la mission coordonnée : parcours client, règles métier et suivi réunis dans une plateforme qui tourne en ligne.' : $project->description }}</p><div class="project-links"><a class="inline-link" href="{{ route('projects.show', $project->slug) }}">Découvrir le projet</a>@if ($project->slug === 'orvan-intervention')<a class="inline-link" href="https://orvan-intervention.fr/" target="_blank" rel="noopener">Visiter ORVAN <span aria-hidden="true">↗</span></a>@endif</div>
                </article>
            @endforeach
            <article class="work-card work-martha">
                <a class="work-art martha-art project-brand-art campaign-work-art" href="{{ route('projects.martha') }}" aria-label="MARTHA · interface réelle : découvrir Martha"><img src="{{ asset('images/martha-conversation-interface.jpg') }}" alt="Interface réelle de Martha, conversation présentée en situation sur téléphone et ordinateur" loading="lazy" decoding="async" width="1280" height="720"><span class="campaign-work-label">MARTHA · interface réelle</span></a>
                <div class="work-meta"><span class="status-pill status-live">En ligne · en développement actif</span><span>Conçu pour les entreprises</span></div>
                <h3>Martha</h3><p>Notre application de gestion agentique, distincte de l’offre Fondateur : environ 133 000 lignes de moteur au comptage du 13/12/2026 et 4 105 tests automatiques (suite complète du 15/12/2026). L’IA prépare, un contrôleur relit, l’humain valide. En production depuis septembre 2026 (dernière mise en ligne le 15/12/2026), en développement actif : de nouvelles fonctions chaque semaine.</p><div class="project-links"><a class="inline-link" href="{{ route('projects.martha') }}">Découvrir le produit</a><a class="inline-link" href="https://martha.emet-analytics.com/" target="_blank" rel="noopener">Ouvrir Martha <span aria-hidden="true">↗</span></a></div>
            </article>
        </div>
        <p class="portfolio-context-note">Ces réalisations issues de nos propres activités sont les premières preuves du travail d’ÉMET : parcours, données, droits, règles métier et décisions qui doivent fonctionner ensemble. Reconstruire des systèmes de cette ampleur sur mesure serait un projet d’une tout autre échelle. Votre projet peut profiter de cette expérience à une échelle adaptée, en ne construisant que les fonctions utiles à votre activité. <a class="inline-link" href="{{ route('requests.create.custom') }}">Parler d’un projet sur mesure <span aria-hidden="true">→</span></a></p>
    </section>

    <section class="section emet-assistant-preview-section" id="apercu-assistant" aria-labelledby="assistant-preview-title">
        <div class="shell emet-assistant-preview-layout">
            <div class="emet-assistant-preview-copy">
                <p class="eyebrow">L’assistant ÉMET</p>
                <h2 id="assistant-preview-title">Une idée, une question ?<br><em>Commencez par en parler.</em></h2>
                <p>Décrivez votre besoin avec vos mots, même s’il n’est pas encore cadré. L’assistant ÉMET peut expliquer nos offres et vous aider à préparer un échange avec l’équipe. Vous relisez le récapitulatif avant de transmettre votre demande et vos coordonnées.</p>
                <p class="emet-assistant-preview-note">La conversation illustrée ici est fictive. Les réponses de l’assistant sont indicatives ; toute proposition est validée par l’équipe.</p>
                @if (config('emet.assistant.enabled'))
                    <button class="button button-light" type="button" data-emet-chat-open>Poser ma question à l’assistant</button>
                @else
                    <a class="button button-light" href="{{ route('requests.create.project') }}">Décrire mon projet à l’équipe</a>
                @endif
            </div>
            <div class="emet-assistant-preview-window" aria-label="Aperçu illustratif d’une conversation avec l’assistant ÉMET">
                <div class="emet-assistant-preview-header"><span class="emet-assistant-preview-mark" aria-hidden="true"><img src="{{ asset('images/emet-assistant-robot-160.png') }}" alt="" width="160" height="181"></span><div><strong>Assistant ÉMET</strong><small>Aperçu d’interface · exemple fictif</small></div><span aria-hidden="true">···</span></div>
                <div class="emet-assistant-preview-feed">
                    <div class="emet-assistant-preview-bubble emet-assistant-preview-bubble-user"><small>Exemple de question</small><p>Je veux mieux suivre les interventions de mon entreprise. Par où commencer ?</p></div>
                    <div class="emet-assistant-preview-bubble emet-assistant-preview-bubble-ai"><small>Exemple de réponse rédigée pour cet aperçu</small><p>Nous pourrions commencer par réunir vos demandes, vos clients et le suivi des interventions. L’équipe étudiera comment adapter ces fonctions à votre activité dans l’Édition Fondateur. Si le projet demande des parcours ou des connexions plus étendus, elle préparera une proposition sur devis.</p></div>
                </div>
                <div class="emet-assistant-preview-compose"><span>Posez votre question à ÉMET…</span><span aria-hidden="true">↑</span></div>
            </div>
        </div>
    </section>

    <section class="section section-surface" id="problemes" aria-labelledby="application-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Des situations déjà traitées dans nos propres outils</p><h2 id="application-title">Des problèmes concrets.<br><em>Des idées à reprendre chez vous.</em></h2><p>Une demande, un appel, une commande, une intervention ou un justificatif : les blocages se cachent souvent entre les étapes. Les exemples ci-dessous viennent de systèmes qu’ÉMET a conçus pour ses propres activités. Ils ne forment pas un catalogue figé : ils peuvent vous aider à reconnaître un problème dans votre entreprise et à imaginer une réponse adaptée à vos règles.</p></div>
            <div class="problem-grid">
                <article class="content-card problem-card">
                    <span class="problem-kicker">Accueil · demandes · rendez-vous</span>
                    <h3>« Je passe mes journées à reprendre les demandes et à caler les rendez-vous. »</h3>
                    <p>Un assistant peut recueillir le besoin en texte libre, poser les questions utiles et transmettre un récapitulatif. Selon les règles de l’activité et l’agenda connecté, il peut aussi proposer un créneau ou préparer une commande.</p>
                    <p class="problem-proof"><strong>Déjà réalisé dans ORVAN :</strong> l’assistant comprend une demande libre, recueille les précisions utiles, applique les règles de service et prépare la suite jusqu’à la transmission de la mission.</p>
                    <a class="inline-link problem-link" href="{{ route('projects.show', 'orvan-intervention') }}">Voir le parcours ORVAN <span aria-hidden="true">→</span></a>
                </article>
                <article class="content-card problem-card">
                    <span class="problem-kicker">Équipe · interventions · suivi client</span>
                    <h3>« Les interventions avancent, mais le suivi se perd entre le bureau et le terrain. »</h3>
                    <p>Le dossier peut réunir le client, la mission, le créneau, les consignes, l’intervenant, les changements d’état, les échanges et les preuves jusqu’à la clôture.</p>
                    <p class="problem-proof"><strong>Déjà réalisé dans ORVAN :</strong> un même dossier relie la demande, les règles métier, l’affectation à un intervenant et les étapes de suivi client.</p>
                    <a class="inline-link problem-link" href="{{ route('projects.show', 'orvan-intervention') }}">Découvrir ORVAN <span aria-hidden="true">→</span></a>
                </article>
                <article class="content-card problem-card">
                    <span class="problem-kicker">Informations · décisions · assistant interne</span>
                    <h3>« Je sais que l’information existe, mais je ne retrouve plus où. »</h3>
                    <p>Un assistant interne peut rechercher dans les informations autorisées, retrouver le contexte d’un client ou d’un projet, préparer une synthèse et proposer la prochaine action selon les droits définis.</p>
                    <p class="problem-proof"><strong>Déjà construit dans Martha :</strong> le produit métier ÉMET relie conversations, documents, données et espaces de travail.</p>
                    <a class="inline-link problem-link" href="{{ route('projects.martha') }}">Explorer Martha <span aria-hidden="true">→</span></a>
                </article>
                <article class="content-card problem-card">
                    <span class="problem-kicker">Achats terrain · justificatifs · rapprochement</span>
                    <h3>« Les achats d’un intervenant sont difficiles à rattacher au bon dossier. »</h3>
                    <p>Le plafond prévu, le ticket, la mission et le montant réellement payé peuvent rester liés. La lecture automatique des justificatifs et la connexion comptable se définissent selon les documents et les outils de l’entreprise.</p>
                    <p class="problem-proof"><strong>Déjà réalisé dans ORVAN Tournée :</strong> le budget prévu, l’achat, le ticket et le montant payé peuvent être rattachés au bon parcours. L’OCR automatique et les connexions comptables demandent encore leur propre intégration et validation.</p>
                    <a class="inline-link problem-link" href="https://orvan-intervention.fr/orvan_tournee.html" target="_blank" rel="noopener">Voir ORVAN Tournée <span aria-hidden="true">↗</span></a>
                </article>
                <article class="content-card problem-card">
                    <span class="problem-kicker">Appels · orientation · suivi</span>
                    <h3>« Les appels arrivent, mais je ne peux pas répondre à tout au bon moment. »</h3>
                    <p>Un standard peut orienter l’appel selon le motif et les horaires, transférer vers la bonne personne, donner une information utile ou recueillir un message à traiter ensuite.</p>
                    <p class="problem-proof"><strong>Déjà développé autour d’ORVAN :</strong> un parcours téléphonique avec choix, règles horaires, transfert et suivi des messages. Pour une autre activité, ce type de projet se traite <strong>sur mesure</strong> : la téléphonie n’est pas comprise dans l’Édition Fondateur.</p>
                    <a class="inline-link problem-link" href="{{ route('offers.custom') }}">Voir le sur-mesure <span aria-hidden="true">→</span></a>
                </article>
            </div>
            <div class="capability-note"><p>Ces situations sont des points de départ. Nous adaptons les étapes et les accès à votre activité ; les connexions à un agenda, un outil de facturation ou un service comptable sont définies au cadrage.</p><a class="inline-link" href="{{ route('offers.founder') }}">Découvrir l’Édition Fondateur <span aria-hidden="true">→</span></a></div>
        </div>
    </section>



    <section class="section section-surface" id="portes-entree" aria-labelledby="secondary-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">D’autres façons de commencer</p><h2 id="secondary-title">Le bon point de départ<br><em>dépend de votre besoin.</em></h2></div>
            <div class="entry-grid">
                <article class="entry-card entry-card-featured"><span class="entry-number">01 / COMPRENDRE</span><h3>Immersion ÉMET</h3><p>Nous observons votre travail sur place pour repérer les blocages et choisir la prochaine étape utile.</p><a class="inline-link" href="{{ route('pages.immersion') }}">Découvrir l’Immersion</a></article>
                <article class="entry-card"><span class="entry-number">02 / ÉQUIPER</span><h3>Environnement IA professionnel</h3><p>Nous organisons vos outils IA autour de comptes, d’accès, de règles et de validations adaptés à votre équipe.</p><a class="inline-link" href="{{ route('pages.environment') }}">Découvrir l’environnement IA</a></article>
                <article class="entry-card"><span class="entry-number">03 / EXPLORER</span><h3>Un autre projet numérique</h3><p>Site, refonte, prototype ou intégration : racontez-nous le résultat que vous souhaitez obtenir.</p><a class="inline-link" href="{{ route('pages.other') }}">Parler d’un autre projet</a></article>
            </div>
        </div>
    </section>



    <section class="martha-note" id="martha">
        <div class="shell martha-note-inner"><div><p class="eyebrow">Un produit ÉMET · une expérience transférable</p><h2>La complexité maîtrisée.<br><em>Un projet à votre échelle.</em></h2></div><div><p>Martha est un produit métier conçu pour les entreprises, en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026) et en développement actif. Son développement relie un assistant, des informations d’entreprise, des espaces de travail, des droits et des opérations suivies. Cette expérience nous a fait traiter des problèmes concrets de gestion que d’autres dirigeants peuvent reconnaître dans leur propre activité.</p><p>La phase où l’IA pourrait prendre en charge de façon très autonome une chaîne de gestion reste à éprouver largement. Pour vos besoins actuels, nous partons des fonctions utiles et adaptons un périmètre maîtrisé, de l’Édition Fondateur au sur-mesure.</p><div class="hero-actions"><a class="button button-outline" href="{{ route('projects.martha') }}">Découvrir le produit Martha</a><a class="button button-text" href="{{ route('offers.founder') }}">Construire mon application avec ÉMET</a></div></div></div>
    </section>

    <section class="method-section" id="methode" aria-labelledby="method-title">
        <div class="shell method-shell"><div class="method-intro"><p class="eyebrow eyebrow-light">Notre manière de travailler</p><h2 id="method-title">Comprendre.<br><em>Construire.<br>Transmettre.</em></h2><p>Avant de vous engager, vous connaissez les fonctions prévues, le prix et les étapes de réalisation. Nous construisons ensuite dans le cadre que vous avez validé.</p><a class="button button-light" href="{{ route('pages.method') }}">Comment on travaille</a></div><ol class="method-list"><li><span>01</span><div><strong>Diagnostic</strong><small>Comprendre avant de proposer</small></div></li><li><span>02</span><div><strong>Cadrage écrit</strong><small>Le périmètre, le prix et le calendrier, écrits</small></div></li><li><span>03</span><div><strong>Essai</strong><small>Voir avant de construire</small></div></li><li><span>04</span><div><strong>Réalisation</strong><small>Construire, tester, relire</small></div></li><li><span>05</span><div><strong>Mise en production</strong><small>Le code et les accès vous sont remis</small></div></li><li><span>06</span><div><strong>Maintenance</strong><small>À votre rythme, facultative</small></div></li></ol></div>
    </section>

    <section class="section shell local-section" id="var" aria-labelledby="local-title">
        <div class="local-card"><div class="local-map" aria-hidden="true"><span class="map-ring map-ring-a"></span><span class="map-ring map-ring-b"></span><span class="map-line map-line-a"></span><span class="map-line map-line-b"></span><span class="map-point"></span><span class="map-label">PACA</span></div><div class="local-copy"><p class="eyebrow">Basés dans le Var · disponibles en France</p><h2 id="local-title">À distance partout.<br><em>Sur place si utile.</em></h2><p>Nous échangeons par téléphone ou visioconférence avec les professionnels de toute la France. Les Immersions et déplacements se concentrent surtout en PACA, après cadrage du besoin et des frais éventuels.</p><p class="response-note"><span class="response-dot"></span>Première réponse écrite sous 24 h ouvrées.</p>@include('site.partials.cta')</div></div>
    </section>

    <section class="closing-cta" id="contact"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Un premier échange suffit</p><h2>Vous avez une idée<br>à faire <em>exister ?</em></h2><p>Une application simple pour commencer ou un projet qui relie plusieurs métiers et outils : racontez-nous le résultat attendu. Nous étudierons avec vous ce qu’il faut construire et par où commencer.</p><div class="closing-actions">@include('site.partials.cta', ['tone' => 'dark'])</div></div></section>
</main>
@endsection
