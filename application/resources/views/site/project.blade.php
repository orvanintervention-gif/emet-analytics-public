@extends('layouts.site')

@section('content')
@php($isOrvan = $project->slug === 'orvan-intervention')
@php($page = ['title' => $project->name, 'description' => $isOrvan ? 'ORVAN, la plateforme de services que nous avons construite et qui tourne en ligne : demande, prix, affectation, intervention, paiement et suivi.' : ($project->slug === 'martha' ? 'Martha est l’application de gestion agentique d’ÉMET, en production depuis septembre 2026 (dernière mise en ligne le 13/12/2026) et en développement actif.' : $project->description)])
<main id="contenu" class="content-page">
    <section class="page-hero shell project-feature-hero">
        <div class="project-feature-copy">
            <p class="eyebrow">{{ $project->category }} · {{ $project->status === 'production' ? 'En ligne' : 'En développement' }}</p>
            <h1>{{ $project->name }}</h1>
            @if ($isOrvan)
                <p class="page-lead">ORVAN est la plateforme de services que nous avons construite et qui tourne en ligne, conçue pour organiser des missions locales dans le Var. Elle relie le besoin exprimé par le client à la préparation, à l’affectation et au suivi de l’intervention.</p>
                <p>Le site ouvre sur un parcours opérationnel : l’assistant, les règles de service, les paiements, les vues de l’équipe et le suivi client s’appuient sur le même dossier métier. ORVAN est l’application réelle utilisée par ORVAN Intervention pour son activité de terrain ; ÉMET est la marque qui conçoit ces solutions. Les écrans présentés sont des captures réelles.</p>
                <div class="project-actions"><a class="button button-gold" href="https://orvan-intervention.fr/" target="_blank" rel="noopener">Voir le site d’ORVAN <span aria-hidden="true">↗</span></a><a class="inline-link" href="{{ route('projects.orvan.figures') }}">ORVAN en chiffres <span aria-hidden="true">→</span></a><span>Application réelle · en ligne</span></div>
            @else
                <p class="page-lead">{{ $project->description }}</p>
                <p>{{ $project->difficulty ?: 'Projet conçu et développé sur mesure à partir de besoins réels.' }}</p>
            @endif
        </div>
        @if ($isOrvan)
            <a class="project-logo-panel project-feature-logo orvan-logo-panel" href="https://orvan-intervention.fr/" target="_blank" rel="noopener" aria-label="Visiter le site ORVAN Intervention"><img src="{{ asset('images/orvan-intervention-logo.jpg') }}" alt="Logo ORVAN Intervention" fetchpriority="high"></a>
        @else
            <div class="project-abstract" role="img" aria-label="Présentation du projet {{ $project->name }}"><span>{{ $project->name }}</span></div>
        @endif
    </section>
    @if ($isOrvan)
        <section class="section section-surface" aria-labelledby="orvan-explainer-title">
            <div class="shell">
                <div class="section-heading"><p class="eyebrow">Application réelle · en ligne</p><h2 id="orvan-explainer-title">Du besoin exprimé<br><em>à la mission exploitable.</em></h2><p>ORVAN transforme une demande parfois floue en un dossier de terrain exploitable : le client explique ce qu’il veut obtenir, l’application recueille les éléments nécessaires, applique les règles de service et prépare la suite adaptée.</p></div>
                <div class="orvan-promo-grid" aria-label="Captures réelles de l’application ORVAN">
                    <figure class="orvan-promo-figure">
                        <img src="{{ asset('images/orvan-home-mobile-screenshot.jpg') }}" alt="Capture réelle de la page d’accueil mobile de l’application ORVAN Intervention" width="559" height="887" loading="lazy" decoding="async">
                        <figcaption>Capture réelle de la page d’accueil mobile de l’application ORVAN Intervention.</figcaption>
                    </figure>
                    <figure class="orvan-promo-figure">
                        <img src="{{ asset('images/orvan-assistant-mobile-screenshot.jpg') }}" alt="Capture réelle de l’assistant ORVAN sur téléphone" width="481" height="941" loading="lazy" decoding="async">
                        <figcaption>Capture réelle de l’application ORVAN et de son parcours d’assistant.</figcaption>
                    </figure>
                </div>
                <div class="orvan-case-steps" aria-label="Le parcours d’une demande ORVAN">
                    <article class="orvan-case-step"><span class="benefit-number">01</span><h3>Choisir comment commencer</h3><p>Le client ouvre une demande libre avec l’assistant, suit les étapes guidées ou choisit le contact téléphonique. Il peut joindre une photo utile à la mission.</p></article>
                    <article class="orvan-case-step"><span class="benefit-number">02</span><h3>Relier les informations</h3><p>La prestation, l’adresse, le créneau, les contraintes et les coordonnées alimentent le dossier. À la transmission, les éléments client, prospect et mission sont reliés.</p></article>
                    <article class="orvan-case-step"><span class="benefit-number">03</span><h3>Préparer le prix et la suite</h3><p>Les règles de tarification calculent ou vérifient le montant avant confirmation. Si le prix reste incertain, la demande bascule vers une mission à étudier sans autorisation de carte.</p></article>
                    <article class="orvan-case-step"><span class="benefit-number">04</span><h3>Affecter au terrain</h3><p>L’équipe compare le besoin avec les compétences, les zones et les disponibilités des intervenants, puis suit les réponses et la progression de la mission.</p></article>
                    <article class="orvan-case-step"><span class="benefit-number">05</span><h3>Réaliser et documenter</h3><p>Le dossier réunit les changements d’état, les échanges, les photos et les documents utiles. Client, intervenant et équipe retrouvent chacun leur vue appropriée.</p></article>
                    <article class="orvan-case-step"><span class="benefit-number">06</span><h3>Clôturer et rapprocher</h3><p>Le parcours relie la fin de mission au traitement financier et à la facture PDF prévue à la clôture. Les statuts de paiement et les éventuelles demandes de résolution restent distincts.</p></article>
                </div>
            </div>
        </section>
        <section class="section shell orvan-case-detail" aria-labelledby="orvan-parcours-title">
            <div class="orvan-case-detail-copy">
                <p class="eyebrow">Un parcours adapté au client</p>
                <h2 id="orvan-parcours-title">L’assistant ou les étapes guidées.</h2>
                <p>ORVAN propose plusieurs portes d’entrée vers le même système. L’assistant accueille une demande en langage libre et pose les questions utiles ; le parcours guidé recueille les mêmes informations étape par étape. Le contact téléphonique reste une option pour les personnes qui préfèrent parler à l’équipe.</p>
                <p>L’assistant public est relié au catalogue et aux règles de l’activité. Il répond aux questions, précise la demande et prépare un récapitulatif. Quand le tarif ou une condition demeure incertain, le parcours bascule vers une demande à étudier et n’engage pas d’autorisation de paiement.</p>
                <a class="inline-link" href="https://orvan-intervention.fr/" target="_blank" rel="noopener">Explorer le parcours actuel sur ORVAN <span aria-hidden="true">↗</span></a>
            </div>
            <figure class="orvan-case-figure orvan-case-figure-compact">
                <a class="orvan-case-image" href="{{ asset('images/orvan-parcours-2026-10.png') }}" target="_blank" rel="noopener" aria-label="Agrandir la capture du choix de parcours ORVAN"><img src="{{ asset('images/orvan-parcours-2026-10.png') }}" alt="Écran ORVAN montrant les choix assistant, parcours guidé et téléphone pour confier une mission" width="1440" height="900" loading="lazy" decoding="async"></a>
                <figcaption>Capture du choix de parcours, octobre 2026. Les modalités en vigueur sont à consulter sur ORVAN. <span>Ouvrir en grand ↗</span></figcaption>
            </figure>
        </section>
        <section class="section section-surface orvan-technical-section" aria-labelledby="orvan-technical-title">
            <div class="shell">
                <div class="section-heading">
                    <p class="eyebrow">Architecture et réalisation</p>
                    <h2 id="orvan-technical-title">Une chaîne de décisions,<br><em>du client au terrain.</em></h2>
                <p>La complexité d’ORVAN se trouve dans les liaisons entre ses fonctions : une mission traverse des états contrôlés, plusieurs rôles et des règles métier qui doivent rester cohérents même quand plusieurs actions surviennent en même temps.</p>
                </div>
                <div class="orvan-technical-grid">
                    <article class="content-card">
                        <span class="benefit-number">01</span>
                        <h3>Un dossier métier partagé</h3>
                        <p>Le parcours relie le client et son historique, le prospect, la mission, les pièces jointes, les échanges et le suivi. Une estimation, une demande transmise et une intervention acceptée correspondent à des états différents.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">02</span>
                        <h3>Des règles de prix et de terrain</h3>
                        <p>La prestation, le mode choisi, le lieu, la durée et les frais concernés influencent le montant. Les règles évitent de traiter comme certain un prix qui nécessite encore une vérification ou une décision humaine.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">03</span>
                        <h3>Des outils adaptés à chaque rôle</h3>
                        <p>Le client peut transmettre puis suivre sa demande par un lien personnel. L’intervenant voit ses missions et leur progression ; l’équipe administre les dossiers, les clients, les intervenants, les candidatures et les opérations qui relèvent de ses droits.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">04</span>
                        <h3>Affectation et réponses terrain</h3>
                        <p>La recherche d’intervenants prend en compte les compétences et la couverture géographique, puis suit les propositions et leurs réponses. Les notifications d’équipe et les changements de statut sont rattachés à la mission concernée.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">05</span>
                        <h3>Paiement et facture</h3>
                        <p>Le flux logiciel distingue préparation, autorisation, capture et rapprochement. La facture PDF et son traitement à la clôture sont reliés au dossier ; les événements de paiement reçus doivent être signés et dédupliqués.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">06</span>
                        <h3>Assistant de gestion</h3>
                        <p>L’assistant interne peut consulter les missions, clients, prospects, rapports et éléments en attente. Pour l’action qu’il sait proposer, il crée un brouillon dans la file de validation ; l’administrateur doit le confirmer avant tout envoi.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">07</span>
                        <h3>Un socle applicatif relié</h3>
                        <p>ORVAN V2 repose sur Laravel et PHP, une base de données relationnelle et une API structurée. Le site public, les vues de l’équipe et les parcours métier s’appuient sur les mêmes services et les mêmes dossiers.</p>
                    </article>
                    <article class="content-card">
                        <span class="benefit-number">08</span>
                        <h3>Des règles d’accès et des traces</h3>
                        <p>Les droits sont vérifiés selon l’action et le rôle. Les changements sensibles suivent des transitions contrôlées ; les webhooks sont signés, les requêtes limitées et les actions inscrites dans un historique consultable.</p>
                    </article>
                </div>
                <p class="case-study-note">ORVAN V2 et son assistant public sont en ligne. Les modalités de service en vigueur sont consultables sur le site ORVAN.</p>
            </div>
        </section>
    @else
        <section class="section shell page-sections">
            <article class="content-card"><h2>Contexte</h2><p>{{ $project->difficulty ?: 'Projet conçu et développé sur mesure à partir de besoins réels.' }}</p></article>
            <article class="content-card"><h2>Ce que le projet montre</h2><ul>@foreach ($project->demonstrates ?? [] as $point)<li>{{ $point }}</li>@endforeach</ul></article>
            @if ($project->slug === 'martha')<article class="content-card"><h2>Statut du produit</h2><p>Martha est l’application de gestion agentique d’ÉMET, en production depuis septembre 2026 (dernière mise en ligne le 13/12/2026) et en développement actif. Son socle applicatif et ses espaces métier sont distincts de l’offre Édition Fondateur.</p></article>@endif
            <article class="content-card"><h2>Fonctionnalités documentées</h2><ul>@foreach ($project->features ?? [] as $feature)<li>{{ $feature }}</li>@endforeach</ul></article>
        </section>
    @endif
    <section class="closing-cta"><div class="shell closing-inner"><p class="eyebrow eyebrow-light">Votre projet</p><h2>Votre activité a aussi<br>ses <em>propres règles ?</em></h2><p>Décrivez-nous le parcours, les données ou les décisions que votre futur outil devrait réunir. Nous étudierons le bon point de départ avec vous.</p><a class="button button-gold" href="{{ route('requests.create.project') }}">Parler de mon application</a></div></section>
</main>
@endsection
