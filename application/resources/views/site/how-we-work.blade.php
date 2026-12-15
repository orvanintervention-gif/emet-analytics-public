@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/how-we-work.css') }}?v=20261129-methode-2">
@endpush

@section('content')
{{-- Page « Comment on travaille » (recherche 150, validée par le cerveau le 29/11). Remplace « Méthode et protocole » (redirection 301).
     Prix et délais repris de /tarifs ; le prix de l'Édition Fondateur vient de la configuration (FounderPricing), comme sur /tarifs.
     Formule obligatoire mot pour mot. Aucune faiblesse, aucun prix hors grille, Martha « en production », jamais « finie ». --}}
@php($founderPrice = $founderPricing['current']['price_label'].' €')
@php($formula = 'À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.')
@php($steps = [
    ['number' => '01', 'name' => 'Diagnostic', 'title' => 'comprendre avant de proposer',
        'text' => 'Vous décrivez votre activité, ce qui vous fait perdre du temps et les outils que vous utilisez déjà. Si vous hésitez, ou si une application faite avec un outil d’IA est bloquée, le diagnostic va plus loin.',
        'receive' => ['Votre première question reçoit une réponse écrite sans frais, sous 24 h ouvrées.', 'Avec le diagnostic à 199 € : une note des écarts, les priorités et une estimation.'],
        'duration' => 'Sous 24 h ouvrées pour la première réponse ; le diagnostic, sous 48 h ouvrées après réception des éléments.'],
    ['number' => '02', 'name' => 'Cadrage écrit', 'title' => 'fixer ce qui sera construit',
        'text' => 'Nous écrivons avec vous les fonctions, les exclusions, le prix et le calendrier. Pour un projet de plus de 3 fonctions, le cadrage d’architecture ajoute la carte des rôles, les parcours, les risques, les tests prévus et le coût des services tiers.',
        'receive' => ['Un devis écrit : le périmètre, les exclusions, le prix et le calendrier.', 'Pour un projet de plus de 3 fonctions : le cadrage d’architecture (799 €) et un devis par lot.'],
        'duration' => 'Le devis vous est remis avant toute commande ; le cadrage d’architecture prend 1 à 2 semaines.'],
    ['number' => '03', 'name' => 'Essai', 'title' => 'voir avant de construire',
        'text' => 'Avant de signer, vous vérifiez nos réalisations en ligne (ORVAN et ses chiffres vérifiables, notre dépôt public de preuves) et nous vous présentons l’interface en échange direct. Pour l’Édition Fondateur, vous recevez pendant la réalisation une version fonctionnelle de vos propres fonctions, dans un environnement de test.',
        'receive' => ['L’accès libre à ORVAN en ligne, à ses chiffres vérifiables et au dépôt public de preuves.', 'Pour l’Édition Fondateur : la version de test, qui ouvre la deuxième étape de paiement.', 'Pour une Plateforme : une démonstration toutes les 2 semaines.'],
        'duration' => 'Les preuves en ligne sont accessibles immédiatement. La version de test arrive selon le calendrier du devis.'],
    ['number' => '04', 'name' => 'Réalisation', 'title' => 'construire, tester, relire',
        'text' => 'Un agent prépare le code, un contrôleur indépendant le relit, et les tests automatiques le vérifient : aucune mise en ligne sans cette seconde lecture. Vous répondez aux questions de périmètre et validez les points prévus au devis.',
        'receive' => ['Une version contrôlée, puis la vérification finale avec vous (la recette) prévue au devis.'],
        'duration' => 'Selon la taille du projet : voir le tableau des délais ci-dessous.'],
    ['number' => '05', 'name' => 'Mise en production', 'title' => 'la remise',
        'text' => 'Nous mettons l’application en service et vérifions son fonctionnement en ligne. Une sauvegarde et un retour arrière sont prêts avant chaque mise en service.',
        'receive' => [$formula, 'Pour l’Édition Fondateur, la passation IA est incluse : un outil d’IA installé chez vous, son fichier d’instructions et une première séance guidée.', 'Pour l’Édition Fondateur, une garantie corrective de 30 jours à compter de la réception, selon les modalités et exclusions des conditions commerciales.'],
        'duration' => 'À la fin du calendrier écrit au devis.'],
    ['number' => '06', 'name' => 'Maintenance', 'title' => 'à votre rythme',
        'text' => 'Vous choisissez la suite : être autonome avec la passation IA, confier l’hébergement et la maintenance à ÉMET, ou ajouter un lot d’évolution chaque mois.',
        'receive' => ['Autonome : 0 € par mois chez ÉMET. Vous payez directement l’hébergement, les API et l’outil d’IA.', 'Maintenance : 100 € par mois pour l’Outil ciblé et l’Édition Fondateur, hébergement et maintenance compris, sans les modifications. Les API sont facturées en plus, au prix du fournisseur. Pour Pro et Plateforme, une maintenance dédiée sur devis.', 'Atelier continu : 490 € par mois, pour un lot d’évolution cadré de 5 à 7 heures.'],
        'duration' => 'La maintenance est facultative.'],
])
@php($delays = [
    ['size' => 'Outil ciblé', 'example' => 'une demande en ligne qui arrive avec son prix', 'price' => 'de 399 à 790 €', 'delay' => '5 à 7 jours après validation écrite du périmètre'],
    ['size' => 'Édition Fondateur', 'example' => 'votre première application de gestion, 3 fonctions métier', 'price' => $founderPrice, 'delay' => '7 à 15 jours après validation écrite du périmètre'],
    ['size' => 'Application Pro', 'example' => 'une équipe, ses clients et ses outils, 6 à 8 fonctions', 'price' => 'à partir de 4 290 €', 'delay' => '3 à 5 semaines après le cadrage d’architecture'],
    ['size' => 'Plateforme', 'example' => 'demande, prix, paiement et suivi', 'price' => 'à partir de 7 490 €', 'delay' => 'fixé au cadrage d’architecture, une démonstration toutes les 2 semaines'],
])
@php($faq = [
    ['q' => 'Combien coûte une application avec ÉMET ?', 'a' => ['Nos prix sont écrits d’avance : de 399 à 790 € pour un outil ciblé, '.$founderPrice.' pour l’Édition Fondateur, à partir de 4 290 € pour une Application Pro et à partir de 7 490 € pour une Plateforme.', 'Le simulateur de la page Tarifs donne une estimation en quatre questions. Le prix ferme figure dans le devis écrit, après le cadrage. TVA non applicable, art. 293 B du CGI.']],
    ['q' => 'Comment vos prix restent-ils accessibles ?', 'a' => ['Parce que nous avons d’abord construit pour nous. Le socle de Martha et les briques d’ORVAN (prix calculé, paiement, suivi) existent déjà et sont testés : c’est du réemploi, pas un rabais.']],
    ['q' => 'Combien de temps faut-il pour livrer ?', 'a' => ['De 5 à 7 jours pour un outil ciblé, de 7 à 15 jours pour l’Édition Fondateur, de 3 à 5 semaines pour une Application Pro après le cadrage d’architecture. Pour une Plateforme, le calendrier est fixé au cadrage, avec une démonstration toutes les 2 semaines.', 'Le délai court à partir de la validation écrite du périmètre (du cadrage d’architecture pour Pro et Plateforme) et de la remise des éléments et des accès.']],
    ['q' => 'Comment se passe le paiement ?', 'a' => ['Pour l’Édition Fondateur : 30 % à la commande, 40 % à la présentation d’une version fonctionnelle en environnement de test, et 30 % à la livraison finale après la recette prévue. Pour Pro et Plateforme, les jalons sont fixés au devis.', 'En cas d’arrêt du projet, les travaux réalisés et les dépenses externes non annulables prévues au devis sont décomptés ; un éventuel trop-perçu pour les prestations non réalisées est remboursé.']],
    ['q' => 'Que recevez-vous, et quels sont vos droits sur le code ?', 'a' => [$formula, 'Les droits sur les créations qui vous sont propres sont précisés au devis et prennent effet au paiement intégral. Le socle réutilisable ÉMET, les logiciels libres et les services tiers restent soumis à leurs propres conditions. Vos données restent les vôtres.']],
    ['q' => 'La maintenance est-elle obligatoire ?', 'a' => ['Non. Vous pouvez être autonome (0 € par mois chez ÉMET), avec la passation IA. La maintenance coûte 100 € par mois pour l’Outil ciblé et l’Édition Fondateur : elle comprend l’hébergement et la maintenance, sans les modifications, et les API sont facturées en plus, au prix du fournisseur.', 'L’Atelier continu coûte 490 € par mois, pour un lot d’évolution de 5 à 7 heures. Pour Pro et Plateforme, la maintenance est chiffrée au devis.']],
    ['q' => 'Mon application sera-t-elle prête pour la facture électronique ?', 'a' => ['Depuis le 1er septembre 2026, toute entreprise doit pouvoir recevoir des factures électroniques. Les PME et les micro-entreprises devront aussi les émettre à partir du 1er septembre 2027. L’envoi et la réception passent par une plateforme agréée par l’administration fiscale, que vous choisissez.', 'Si votre application établit des factures, elle les prépare et peut se relier à cette plateforme lorsque celle-ci propose une API. Nous vérifions cette liaison avant le devis, et elle y figure si elle est retenue.']],
    ['q' => 'L’IA agit-elle seule dans mon application ?', 'a' => ['Non : elle agit dans les droits que vous lui donnez. L’assistant prépare, recherche, résume et propose, et les actions sensibles peuvent être soumises à votre validation, selon les règles que vous fixez.', 'Pour construire votre application, un agent prépare le code, un contrôleur indépendant le relit et les tests le vérifient : aucune mise en ligne sans cette seconde lecture.']],
])
<main id="contenu" class="content-page how-we-work-page">
    <section class="page-hero shell">
        <div>
            <p class="eyebrow">Comment on travaille</p>
            <h1>Six étapes, et à chacune, ce que vous recevez.</h1>
            <p class="page-lead">Du premier échange à la maintenance, vous savez à chaque étape ce que nous faisons, ce que vous recevez et combien de temps cela prend. Le prix et le calendrier sont écrits dans le devis, avant que vous signiez.</p>
            @include('site.partials.author-line', ['prefix' => 'Méthode conçue par'])
            <div class="project-actions"><a class="button button-gold" href="{{ route('requests.create.project') }}">Décrire mon projet</a><a class="inline-link" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres <span aria-hidden="true">→</span></a></div>
        </div>
    </section>

    <section class="section-surface how-commitments" aria-label="Nos trois engagements">
        <ul class="shell how-commitments-list">
            <li><strong>Un prix et un calendrier écrits avant de signer.</strong> Les fonctions, les exclusions, le prix et les délais figurent dans le devis.</li>
            <li><strong>Vous vérifiez avant de vous engager.</strong> ORVAN tourne en ligne avec ses chiffres vérifiables et notre dépôt public de preuves, et le paiement suit des étapes écrites au devis.</li>
            <li><strong>Le code et les accès vous sont remis.</strong> {{ $formula }}</li>
        </ul>
    </section>

    <section class="section shell" aria-labelledby="how-steps-title">
        <div class="section-heading">
            <p class="eyebrow">Les six étapes</p>
            <h2 id="how-steps-title">Du diagnostic à la maintenance,<br><em>rien n’est laissé dans le flou.</em></h2>
        </div>
        <ol class="how-steps">
            @foreach ($steps as $step)
                <li class="how-step" id="etape-{{ $step['number'] }}">
                    <p class="how-step-number" aria-hidden="true">{{ $step['number'] }}</p>
                    <div class="how-step-body">
                        <h3>{{ $step['name'] }} : {{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                        <div class="how-step-receive">
                            <h4>Ce que vous recevez</h4>
                            <ul>
                                @foreach ($step['receive'] as $item)
                                    @if ($item === $formula)
                                        <li><p class="handover-formula"><strong>{{ $formula }}</strong></p></li>
                                    @else
                                        <li>{{ $item }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        <p class="how-step-duration"><span>Durée</span> {{ $step['duration'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="section section-surface" aria-labelledby="how-delays-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Délais</p>
                <h2 id="how-delays-title">Des délais écrits,<br><em>selon la taille du projet.</em></h2>
            </div>
            <div class="how-delays-wrap">
                <table class="how-delays">
                    <caption class="sr-only">Délais de réalisation selon la taille du projet</caption>
                    <thead><tr><th scope="col">Taille du projet</th><th scope="col">Prix</th><th scope="col">Délai de réalisation</th></tr></thead>
                    <tbody>
                        @foreach ($delays as $row)
                            <tr><th scope="row">{{ $row['size'] }}<small>{{ $row['example'] }}</small></th><td class="how-delays-price">{{ $row['price'] }}</td><td>{{ $row['delay'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="case-study-note">Le délai court à partir de la validation écrite du périmètre (du cadrage d’architecture pour Pro et Plateforme) et de la remise des éléments et des accès nécessaires. Une plateforme de la taille d’ORVAN se chiffre de 14 490 à 23 490 € à titre indicatif, puis par un devis par étapes après le cadrage. TVA non applicable, art. 293 B du CGI.</p>
            <p><a class="inline-link" href="{{ route('pages.pricing') }}">Voir tous les tarifs et le simulateur <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

    <section class="section shell" aria-labelledby="how-ai-title">
        <div class="section-heading">
            <p class="eyebrow">L’IA sous contrôle</p>
            <h2 id="how-ai-title">L’IA prépare. Un contrôleur relit.<br><em>Vous décidez.</em></h2>
        </div>
        <div class="how-ai-grid">
            <article class="content-card">
                <h3>Pour construire votre application</h3>
                <ul>
                    <li>Un agent prépare le code, un contrôleur indépendant le relit, et les tests automatiques le vérifient : aucune mise en ligne sans cette seconde lecture.</li>
                    <li>Avant de construire, nous vérifions la faisabilité : les accès nécessaires, les services à relier, les dépendances et les risques.</li>
                    <li>Vous ne transmettez que les accès convenus, par un canal adapté.</li>
                    <li>Les choix importants sont documentés, et la documentation prévue vous est remise avec les accès.</li>
                </ul>
            </article>
            <article class="content-card">
                <h3>Dans votre application</h3>
                <ul>
                    <li>L’assistant IA agit dans les droits que vous donnez à chaque utilisateur.</li>
                    <li>Il prépare, recherche, résume et propose ; les actions sensibles peuvent être soumises à votre validation, selon les règles que vous fixez.</li>
                </ul>
            </article>
        </div>
        <p class="how-ai-proof">C’est ainsi que nous avons construit ORVAN, qui tourne depuis juin 2026 (sa version actuelle depuis le 09/08/2026), et Martha, en production depuis septembre 2026 (dernière mise en ligne le 15/12/2026). <a class="inline-link" href="{{ route('projects.orvan.figures') }}">Voir les chiffres d’ORVAN <span aria-hidden="true">→</span></a></p>
    </section>

    <section class="section section-surface" aria-labelledby="how-faq-title">
        <div class="shell">
            <div class="section-heading">
                <p class="eyebrow">Questions fréquentes</p>
                <h2 id="how-faq-title">Les prix, les délais,<br><em>le code et l’IA.</em></h2>
            </div>
            <div class="how-faq">
                @foreach ($faq as $item)
                    <details class="how-faq-item">
                        <summary>{{ $item['q'] }}</summary>
                        @foreach ($item['a'] as $paragraph)
                            @if ($paragraph === $formula)
                                <p class="handover-formula"><strong>{{ $formula }}</strong></p>
                            @else
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </details>
                @endforeach
            </div>
            <p><a class="inline-link" href="{{ route('pages.faq') }}">Toutes les questions fréquentes <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

    <section class="section shell" aria-labelledby="how-start-title">
        <div class="section-heading">
            <p class="eyebrow">Pour commencer</p>
            <h2 id="how-start-title">Commencez par l’étape<br><em>qui vous convient.</em></h2>
        </div>
        <div class="how-start-grid">
            <article class="content-card"><h3>Vérifier nos preuves en ligne</h3><p>ORVAN en ligne, ses chiffres vérifiables et notre dépôt public de preuves.</p><a class="button button-gold" href="{{ route('projects.orvan.figures') }}">Voir ORVAN en chiffres</a></article>
            <article class="content-card"><h3>Faire le point</h3><p>Le diagnostic à 199 €, sous 48 h ouvrées après réception des éléments.</p><a class="button button-outline" href="{{ route('requests.create.project') }}">Demander un diagnostic</a></article>
            <article class="content-card"><h3>Décrire votre projet</h3><p>Une réponse écrite sous 24 h ouvrées.</p><a class="button button-outline" href="{{ route('requests.create.project') }}">Décrire mon projet</a></article>
        </div>
    </section>
</main>
@endsection
