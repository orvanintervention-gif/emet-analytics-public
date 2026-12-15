@extends('layouts.site')

@push('head')
    <script type="application/ld+json">{!! json_encode(\App\Support\FounderProfile::jsonLd(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
{{-- Page « Sasha Bellalou » (plan 154, action S2, 15/12/2026). Règles du cerveau :
     - la formule d'identité est la même partout et ÉMET Analytics y figure toujours (décision de Sasha, 15/12) ;
     - chiffres uniquement de CHIFFRES_VERIFIES.md, chacun avec sa date de comptage ; aucun chiffre du site tant qu'il n'y est pas inscrit ;
     - aucun nom de client ni de fournisseur de données ;
     - aucun superlatif : on dit les faits et on donne de quoi les vérifier (liste des mots refusés : SashaBellalouPageTest). --}}
@php($profile = \App\Support\FounderProfile::class)
@php($rules = [
    ['title' => 'Refuser plutôt que deviner', 'text' => 'Quand une information manque, le système le dit et s’arrête. Il n’invente pas une réponse pour avoir l’air de savoir.'],
    ['title' => 'L’IA propose, l’humain confirme', 'text' => 'Les actions sensibles, comme un paiement, un envoi ou une suppression, attendent une validation humaine.'],
    ['title' => 'L’autonomie selon la prévisibilité', 'text' => 'Une action prévisible et réversible peut se faire seule. Une action risquée attend un accord.'],
    ['title' => 'Tout est tracé', 'text' => 'Chaque action laisse une trace datée : on sait qui a fait quoi, et quand.'],
    ['title' => 'Une deuxième IA relit', 'text' => 'Avant une mise en ligne, le travail d’un agent est relu par une seconde IA, le plus souvent d’un autre fournisseur.'],
    ['title' => 'Les tests décident', 'text' => 'Avant chaque mise en ligne : les tests automatiques au vert, une sauvegarde et un retour arrière prêts.'],
    ['title' => 'Un sujet, une session', 'text' => 'Chaque chantier a sa propre session d’agent, pour ne pas mélanger les contextes ni les fichiers.'],
    ['title' => 'Des chiffres recomptés', 'text' => 'Un chiffre publié vient d’un comptage daté, refait avant chaque mise à jour.'],
])
@php($works = [
    ['name' => 'ORVAN', 'kind' => 'Plateforme de services, en ligne', 'text' => 'Une plateforme de missions locales : commande par un assistant IA, un parcours guidé ou le téléphone, prix calculé avant toute confirmation, suivi de la mission jusqu’à sa clôture.', 'figures' => 'Environ 41 500 lignes de code et plus de 1 000 tests automatiques (1 056), au comptage du 14/12/2026.', 'links' => [['label' => 'Voir le site d’ORVAN', 'url' => 'https://orvan-intervention.fr/', 'external' => true], ['label' => 'ORVAN en chiffres', 'url' => route('projects.orvan.figures')]]],
    ['name' => 'Martha', 'kind' => 'Application de gestion agentique', 'text' => 'Piloter une entreprise depuis une conversation : clients, projets, finances, équipe et documents, avec des droits, des confirmations et un journal des opérations. En production depuis septembre 2026 (dernière mise en ligne le 15/12/2026), en développement actif.', 'figures' => 'Environ 299 000 lignes, code et tests compris, au comptage du 13/12/2026, et 4 105 tests automatiques (suite complète du 15/12/2026).', 'links' => [['label' => 'Découvrir Martha', 'url' => route('projects.martha')]]],
    ['name' => 'Orvalead', 'kind' => 'Outil de prospection B2B · code privé', 'text' => 'Repérer les entreprises qui ont un besoin daté, vérifier qui les dirige au registre officiel et classer les coordonnées avec leur source. L’IA propose, l’humain confirme.', 'figures' => 'Environ 54 000 lignes de code, environ 10 700 lignes de tests et 401 tests automatiques réussis, au comptage du 14/12/2026.', 'links' => [['label' => 'Voir Orvalead', 'url' => route('projects.orvalead')]]],
    ['name' => 'La méthode et l’environnement de travail', 'kind' => 'Une équipe d’IA de trois fournisseurs', 'text' => 'L’environnement qui construit ces systèmes : un cerveau qui planifie, des agents qui codent, une seconde IA qui relit, le plus souvent d’un autre fournisseur, et des tests qui décident. La vidéo le montre tel qu’il tourne, sur de vrais chantiers.', 'figures' => 'Vidéo « La machine du cerveau », 4 min 54, filmée du 30/11 au 15/12/2026, avec son récapitulatif écrit.', 'links' => [['label' => 'Regarder la vidéo', 'url' => route('machine')], ['label' => 'Comment on travaille', 'url' => route('pages.method')], ['label' => 'Environnement IA', 'url' => route('pages.environment')]]],
])
@php($checks = [
    ['title' => 'Le code complet de ce site', 'text' => 'L’application Laravel du site emet-analytics.com, avec ses tests automatiques, en lecture publique.', 'label' => 'Ouvrir le dépôt sur GitHub', 'url' => $profile::PUBLIC_CODE],
    ['title' => 'Les preuves techniques', 'text' => 'Notes de sécurité, architecture et mesures de Martha, d’ORVAN et du site, sans le code privé.', 'label' => 'Ouvrir le dépôt de preuves', 'url' => $profile::PROOFS],
    ['title' => 'ORVAN, en ligne', 'text' => 'Ses chiffres publics se vérifient sur son propre site, page par page.', 'label' => 'ORVAN en chiffres', 'url' => route('projects.orvan.figures')],
    ['title' => 'Martha, en démonstration', 'text' => 'Un compte de démonstration en lecture seule, avec des données fictives, est proposé sur l’écran de connexion.', 'label' => 'Ouvrir Martha', 'url' => 'https://martha.emet-analytics.com/'],
])
<main id="contenu" class="content-page sasha-page">
    <style>
        .sasha-page .sasha-formula{margin:18px 0 0;font-size:clamp(1.05rem,1.6vw,1.2rem);font-weight:600;color:#E8C986}
        .sasha-page .sasha-updated{font-size:.9rem;color:#9FB0C8}
        .sasha-page .sasha-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
        .sasha-page .sasha-grid .content-card{margin:0}
        .sasha-page .sasha-rules{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin:0;padding:0;list-style:none;counter-reset:regle}
        .sasha-page .sasha-rules li{margin:0;padding:18px 20px;border:1px solid rgba(255,255,255,.12);border-radius:16px;background:rgba(255,255,255,.035)}
        .sasha-page .sasha-rules strong{display:block;margin-bottom:6px;color:#F4F7FB}
        .sasha-page .sasha-figures{color:#E8C986}
        .sasha-page .sasha-kind{margin:-6px 0 12px;font-size:.88rem;letter-spacing:.04em;text-transform:uppercase;color:#9FB0C8}
        .sasha-page .sasha-links{display:flex;flex-wrap:wrap;gap:10px 18px}
        .sasha-page .sasha-english > *{max-width:860px}
        .sasha-page .sasha-profiles{display:grid;gap:10px;margin:0;padding:0;list-style:none}
        .sasha-page .sasha-profiles li{color:#C2CCDA}
        @media (max-width:860px){.sasha-page .sasha-grid,.sasha-page .sasha-rules{grid-template-columns:minmax(0,1fr)}}
    </style>

    <section class="page-hero shell">
        <p class="eyebrow">Le fondateur d’ÉMET Analytics</p>
        <h1>Sasha Bellalou</h1>
        <p class="sasha-formula">{{ $profile::FORMULA }}</p>
        <p class="page-lead">Sasha Bellalou conçoit des systèmes d’IA pour les entreprises et les fait construire par une équipe d’agents IA de trois fournisseurs (Anthropic, OpenAI, Google), qui se relisent entre eux sous des règles écrites. C’est lui qui décide. Ses réalisations : ORVAN et Martha, en ligne, et Orvalead, un outil de prospection au code privé.</p>
        <p>Il travaille depuis Tourves, dans le Var, pour des entreprises de toute la France. Pour un projet, c’est ÉMET Analytics qui vous répond : une application métier, un agent IA dans vos règles, ou un environnement IA pour votre équipe.</p>
        <div class="project-actions">
            @include('site.partials.booking-link', ['class' => 'button button-gold'])
            <a class="button button-outline" href="{{ route('pages.contact') }}">Écrire à ÉMET</a>
        </div>
        <p class="sasha-updated">Page mise à jour le {{ $profile::UPDATED_LABEL }}.</p>
    </section>

    <section class="section section-surface" aria-labelledby="sasha-design-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Ce qu’il conçoit</p>
                <h2 id="sasha-design-title">Des systèmes d’IA<br><em>qui agissent dans des règles écrites.</em></h2>
                <p>Des applications métier, des agents IA qui travaillent avec les outils et les données d’une entreprise, et l’environnement de travail qui les construit. Chaque système sait ce qu’il a le droit de faire, demande confirmation pour le reste, et garde la trace de ce qu’il a fait.</p>
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="sasha-method-title">
        <div class="section-heading">
            <p class="eyebrow">Sa méthode</p>
            <h2 id="sasha-method-title">Huit règles,<br><em>appliquées à chaque chantier.</em></h2>
            <p>Ce sont les règles de l’environnement de travail : elles valent pour les agents qui construisent, comme pour les systèmes livrés.</p>
        </div>
        <ol class="sasha-rules">
            @foreach ($rules as $rule)
                <li><strong>{{ $rule['title'] }}</strong>{{ $rule['text'] }}</li>
            @endforeach
        </ol>
    </section>

    <section class="section section-surface" aria-labelledby="sasha-works-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Ce qu’il a construit</p>
                <h2 id="sasha-works-title">Des réalisations vérifiables,<br><em>avec des chiffres datés.</em></h2>
                <p>Chaque chiffre vient d’un comptage daté du code. Les liens mènent aux pages où le vérifier.</p>
            </div>
            <div class="sasha-grid">
                @foreach ($works as $work)
                    <article class="content-card">
                        <h3>{{ $work['name'] }}</h3>
                        <p class="sasha-kind">{{ $work['kind'] }}</p>
                        <p>{{ $work['text'] }}</p>
                        <p class="sasha-figures">{{ $work['figures'] }}</p>
                        <div class="sasha-links">
                            @foreach ($work['links'] as $link)
                                <a class="inline-link" href="{{ $link['url'] }}" @if ($link['external'] ?? false) target="_blank" rel="noopener" @endif>{{ $link['label'] }} <span aria-hidden="true">{{ ($link['external'] ?? false) ? '↗' : '→' }}</span></a>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="sasha-check-title">
        <div class="section-heading">
            <p class="eyebrow">Comment le vérifier</p>
            <h2 id="sasha-check-title">Ne nous croyez pas sur parole :<br><em>vérifiez.</em></h2>
        </div>
        <div class="sasha-grid">
            @foreach ($checks as $check)
                <article class="content-card">
                    <h3>{{ $check['title'] }}</h3>
                    <p>{{ $check['text'] }}</p>
                    <a class="inline-link" href="{{ $check['url'] }}" @if (str_starts_with($check['url'], 'https://') && ! str_starts_with($check['url'], url('/'))) target="_blank" rel="noopener" @endif>{{ $check['label'] }} <span aria-hidden="true">{{ str_starts_with($check['url'], url('/')) ? '→' : '↗' }}</span></a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section section-surface" aria-labelledby="sasha-elsewhere-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Ses profils</p>
                <h2 id="sasha-elsewhere-title">Le retrouver ailleurs.</h2>
                <p>Le même nom, le même titre et la même entreprise sur chaque profil.</p>
            </div>
            <ul class="sasha-profiles">
                @foreach ($profile::profiles() as $link)
                    <li><a class="inline-link" href="{{ $link['url'] }}" target="_blank" rel="noopener me">{{ $link['label'] }}</a> : {{ $link['text'] }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section shell sasha-english" lang="en" aria-labelledby="sasha-english-title">
        <h2 id="sasha-english-title">In English</h2>
        <p><strong>{{ $profile::FORMULA_EN }}.</strong> Based in Tourves (Var, France), Sasha Bellalou designs AI systems for businesses and has them built by a team of AI agents from three vendors (Anthropic, OpenAI, Google) that review one another’s work under written rules; he makes the decisions. His work: ORVAN (a local services platform, live online) and Martha (an agentic business management application), both in production, and Orvalead (a B2B prospecting tool, private code). The full source code of this website is public on GitHub. Contact: <a href="mailto:contact@emet-analytics.com">contact@emet-analytics.com</a>.</p>
    </section>

    <section class="section shell" aria-labelledby="sasha-contact-title">
        <div class="content-card">
            <h2 id="sasha-contact-title">Un projet ? ÉMET Analytics vous répond.</h2>
            <p>Décrivez votre activité et ce qui vous fait perdre du temps. Première réponse écrite sous 24 h ouvrées.</p>
            <div class="project-actions">
                @include('site.partials.booking-link', ['class' => 'button button-gold'])
                <a class="button button-outline" href="{{ route('pages.method') }}">Comment on travaille</a>
            </div>
        </div>
    </section>
</main>
@endsection
