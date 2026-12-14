@extends('layouts.site')

{{-- ÉMET Particuliers : texte de la partie 6 du dossier 161, promesse et exemples du fichier 162 (décision de Sasha, 30/11, 23 h 40).
     Refonte du 01/12/2026 (décisions de Sasha) : une seule offre sur mesure de 290 à 590 € sur devis ferme, sans formule, durée,
     compteur ni abonnement ; tarif de lancement de 190 à 390 € du 01/12/2026 au 01/03/2027 (ni prix barré, ni effet « soldes »).
     Il n'y a qu'un seul « Le Cerveau » : celui de Sasha. --}}
@php
    $vat = 'TVA non applicable, art. 293 B du CGI';
    $exampleGroups = [
        ['icon' => 'camera', 'title' => 'Création : vidéo, photo, visuels', 'items' => [
            'Monter vos vidéos de vacances, d’anniversaire ou de mariage : découpe, musique, sous-titres, formats Reels et TikTok.',
            'Retoucher et améliorer vos photos : lumière, détourage, objets à retirer, anciennes photos de famille restaurées.',
            'Créer des visuels : invitations, faire-part, affiches, cartes de vœux, logos pour un projet perso.',
        ]],
        ['icon' => 'share', 'title' => 'Réseaux sociaux et image en ligne', 'items' => [
            'Écrire et programmer vos publications (Instagram, Facebook, TikTok, LinkedIn) à votre style.',
            'Lancer une chaîne ou un compte (idées, calendrier, montage, légendes).',
        ]],
        ['icon' => 'brain', 'title' => 'Une mémoire personnelle, vos e-mails et votre agenda', 'items' => [
            'Une mémoire personnelle : tout ce que vous lisez, notez et voulez retenir, retrouvable en une question.',
            'Un agenda qui se remplit : rendez-vous repérés dans les e-mails, rappels, anniversaires.',
            'Trier la boîte : l’important d’abord, les pubs à part, les factures rangées.',
        ]],
        ['icon' => 'compass', 'title' => 'Projets perso, voyages et apprentissage', 'items' => [
            'Lancer un side-project : petit site, boutique en ligne, newsletter, podcast.',
            'Organiser un voyage : itinéraire, budget, réservations comparées, carnet de route.',
            'Un professeur particulier disponible à toute heure : langues, code, musique, histoire.',
        ]],
        ['icon' => 'document', 'title' => 'Et aussi, les papiers', 'items' => [
            'Comprendre un courrier administratif, et préparer la réponse ou le formulaire.',
        ]],
    ];
    $faq = [
        ['Je n’y connais rien. Est-ce pour moi ?', 'Oui, si vous savez allumer votre ordinateur, ouvrir un navigateur et suivre une consigne. Nous allons à votre rythme : c’est moi qui configure tout, sous vos yeux, et je vous explique chaque étape. Si l’appel gratuit montre que ce n’est pas adapté, nous vous le disons honnêtement.'],
        ['De quel matériel ai-je besoin ?', 'Un ordinateur récent (Windows 10 ou 11, ou macOS à jour), une connexion stable, un navigateur à jour. À distance, un téléphone ou un micro suffit pour que nous échangions à l’oral pendant la session. Un téléphone seul, sans ordinateur, ne suffit pas.'],
        ['Mes données ? Que voyez-vous ?', 'À distance comme sur place, tout se passe devant vous : vous voyez chaque geste en direct. Vous tapez vous-même vos mots de passe : aucun identifiant ne nous est communiqué. Nous ne gardons rien : ni capture, ni fichier, ni copie de vos données. À distance, l’accès est coupé et révoqué dès la fin de la session : nous ne conservons aucun accès à votre machine. Nous supprimons vos réponses au questionnaire et nos notes après la livraison de votre guide. Seule la facture est conservée, comme la loi l’exige.'],
        ['Combien coûtent les abonnements d’IA ?', null],
        ['Et si ça ne marche pas ?', 'Nous nous engageons à mettre en œuvre les moyens nécessaires, pas à garantir un résultat. Si un réglage ne fonctionne pas, nous le corrigeons pendant l’installation ou pendant les 30 jours de questions par e-mail. Vous gardez votre droit de vous rétracter pendant 14 jours. Au-delà, si vous pensez qu’il y a un manquement, écrivez-nous : toute réclamation est traitée sous 48 h, et le médiateur de la consommation (en cours de désignation) sera indiqué dans nos conditions de vente.'],
        ['Pourquoi vous ?', 'Parce que nous utilisons chaque jour, pour travailler, l’environnement que nous installons. La vidéo ci-dessus en montre une partie. Nous sommes une petite structure, nous prenons 4 installations par mois au plus, et c’est le fondateur lui-même qui vous accompagne. ÉMET Analytics vient tout juste de lancer cette offre : les témoignages que nous publierons seront toujours réels, jamais inventés.'],
        ['Pouvez-vous agir à ma place sur mes comptes ?', 'Non. Une IA peut préparer un brouillon d’e-mail, un comparatif, un classement. C’est toujours vous qui validez l’envoi, le paiement ou la suppression. Nous ne mettons pas en place d’agent qui agit seul sur vos comptes bancaires.'],
        ['Le crédit d’impôt de 50 % s’applique-t-il ?', null],
        ['Puis-je me rétracter ?', null],
        ['Combien de temps dure l’installation ?', 'Le temps qu’il faut, sans chronomètre : cela dépend de ce que vous voulez installer et de votre rythme. Le devis indique ce qui sera fait et son prix ferme, qui ne change pas en cours de route. Les rendez-vous sont fixés selon vos disponibilités.'],
        ['Que se passe-t-il après ?', 'Vous gardez vos réglages et votre guide : ils vous appartiennent. Vous avez 30 jours de questions par e-mail inclus. Notre but est que vous soyez autonome ; si un jour vous souhaitez aller plus loin, un point ponctuel reste possible sur simple demande, sans abonnement ni relance.'],
        ['Pourquoi ne pas simplement suivre une formation en ligne ?', 'Une formation vous explique comment faire. Ici, nous le faisons avec vous, sur votre ordinateur, avec vos outils et vos habitudes, et vous repartez avec ce qui est déjà en place. Si une formation générale suffit à votre besoin, dites-le-nous : ce sera plus simple et moins cher.'],
    ];
@endphp

@push('head')
    <link rel="stylesheet" href="{{ asset('css/particuliers.css') }}?v=20261201-1">
    @include('site.partials.video-jsonld')
@endpush

@section('content')
<main id="contenu" class="content-page particuliers-page">
    <section class="page-hero shell part-hero">
        <p class="eyebrow">ÉMET Particuliers</p>
        <h1>Votre environnement d’IA, construit autour de votre vie</h1>
        <p class="page-lead">Votre IA sait déjà faire beaucoup de choses. On l’installe pour qu’elle travaille vraiment pour vous : vos vidéos et vos photos, vos réseaux, vos e-mails, votre agenda, vos projets, vos voyages, ce que vous voulez apprendre… Le même environnement que celui du fondateur d’ÉMET, à votre taille.</p>
        <p class="part-name-note">Le mien s’appelle Le Cerveau. Le vôtre aura le nom que vous choisirez.</p>
        <p class="part-subtitle">Installé à distance de façon sécurisée, sous vos yeux, partout en France. Si une présence humaine vous rassure, un déplacement est possible sur demande à proximité de Tourves (Var). Vous gardez la main sur tout.</p>
        <div class="project-actions">
            <a class="button button-gold" href="#etre-rappele" data-emet-cta="particuliers-rappel">Être rappelé</a>
            <a class="button button-outline" href="#offre">Voir l’offre</a>
        </div>
    </section>

    <section class="section shell part-video" aria-label="La vidéo">
        <p class="part-video-intro">Voici notre propre environnement de travail. Regardez d’abord. On vous explique ensuite ce que nous proposons.</p>
        @include('site.partials.machine-video', ['headingLevel' => 2, 'videoId' => 'particuliers-video'])
        <p class="part-about"><strong>Qui sommes-nous, en deux phrases.</strong> Nous ne sommes pas nouveaux dans l’informatique. Nous sommes nouveaux dans la vente d’informatique. C’est pourquoi nous vous montrons ce que nous utilisons vraiment, et pourquoi vous pouvez nous poser toutes les questions avant de décider.</p>
    </section>

    <section class="section section-surface" aria-labelledby="part-examples-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Ce qu’une IA bien installée peut faire pour vous</p><h2 id="part-examples-title">Des exemples concrets,<br><em>du plus créatif au plus pratique.</em></h2><p>La règle : tout ce qui part, se paie ou se supprime est validé par vous.</p></div>
            <div class="part-examples">
                @foreach ($exampleGroups as $group)
                    <article class="content-card part-example-group">
                        <h3>@include('site.partials.particuliers-icon', ['icon' => $group['icon']]) <span>{{ $group['title'] }}</span></h3>
                        <ul>@foreach ($group['items'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section shell" aria-labelledby="part-steps-title">
        <div class="section-heading"><p class="eyebrow">Comment ça marche</p><h2 id="part-steps-title">En 4 étapes.</h2></div>
        <ol class="part-steps">
            <li><strong>Vous nous appelez, ou nous vous rappelons.</strong> Un appel gratuit pour comprendre vos besoins. Si cette offre ne vous convient pas, on vous le dit.</li>
            <li><strong>Vous recevez un devis écrit, au prix ferme.</strong> Ce qui sera installé, le prix, nos conditions et votre droit de vous rétracter pendant 14 jours. Aucun paiement avant votre accord.</li>
            <li><strong>Vous répondez à quelques questions</strong> sur votre ordinateur, vos outils et ce que vous aimeriez gagner comme temps.</li>
            <li><strong>J’installe tout sur votre ordinateur, sous vos yeux.</strong> Par défaut à distance de façon sécurisée, partout en France ; sur place en option, sur demande, près de Tourves (Var). Vous tapez vous-même vos mots de passe. À la fin, vous repartez avec un guide écrit, et aucun accès n’est conservé.</li>
        </ol>
    </section>

    <section class="section shell" id="installation" aria-labelledby="part-install-title">
        <div class="section-heading"><p class="eyebrow">Comment se passe l’installation</p><h2 id="part-install-title">À distance par défaut,<br><em>sur place en option.</em></h2></div>
        <div class="part-examples">
            <article class="content-card part-install-mode">
                <h3>Par défaut, partout en France (Var compris) : prise en main à distance sécurisée, sous vos yeux</h3>
                <p>Via <strong>Assistance rapide Windows</strong> (déjà intégré dans Windows 10 et 11) ou <strong>RustDesk</strong> (Windows et Mac), pendant que nous échangeons à l’oral. C’est moi qui configure tout sur votre ordinateur :</p>
                <ul>
                    <li>vous voyez chaque geste en direct sur votre écran ;</li>
                    <li>vous tapez vous-même vos mots de passe (aucun identifiant ne m’est communiqué) ;</li>
                    <li>dès la fin de la session, l’accès est coupé et révoqué : je ne conserve aucun accès à votre machine.</li>
                </ul>
            </article>
            <article class="content-card part-install-mode">
                <h3>En option, sur demande : sur place près de Tourves (Var)</h3>
                <p>Si une présence humaine vous rassure, je peux me déplacer à proximité de Tourves (Var, base d’ÉMET Analytics) et installer directement sur votre ordinateur. Les conditions sont précisées sur le devis.</p>
            </article>
        </div>
    </section>

    <section class="section section-surface" id="offre" aria-labelledby="part-offer-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Une seule offre, sur mesure</p><h2 id="part-offer-title">Un prix ferme, écrit,<br><em>avant de commencer.</em></h2></div>
            <article class="offer-card offer-highlight part-offer">
                <p class="pricing-card-name">Votre environnement d’IA, sur mesure</p>
                <p class="part-offer-price">De 290&nbsp;€ à 590&nbsp;€</p>
                <p class="part-offer-vat">Prix TTC, {{ $vat }}.</p>
                <p class="part-offer-cap"><strong>Même pour un gros besoin complet avec diverses automatisations, cela ne dépassera pas 590&nbsp;€.</strong></p>
                <p>Le prix dépend de ce que vous voulez vraiment :</p>
                <ul class="part-offer-range">
                    <li><strong>Que je vous installe simplement ce dont vous avez besoin au quotidien</strong>, et vous l’utilisez.</li>
                    <li><strong>Ou qu’on construise ensemble votre environnement</strong> (sur le même modèle que celui que j’utilise chaque jour, adapté à votre vie et à vos garde-fous) <strong>et que je vous apprenne à le gérer et à le faire évoluer seul</strong>.</li>
                </ul>
                <p><strong>Franc et transparent :</strong> appel gratuit pour comprendre vos besoins, puis devis écrit au prix ferme avant tout engagement. Aucun paiement avant votre accord. Pas de chronomètre, pas de limite d’outils, pas d’abonnement.</p>
                <p><strong>Après l’installation :</strong> 30 jours de questions par e-mail inclus. Notre but est que vous soyez autonome ; si un jour vous souhaitez aller plus loin, un point ponctuel reste possible sur simple demande, sans abonnement ni relance.</p>
            </article>
            <p class="offer-disclaimer">Vos abonnements d’IA ne sont pas compris : ils restent à votre charge. Pour commencer, comptez de 15 à 23 € par mois ; un usage intensif peut coûter 100 à 200 $ par mois. Nous vous conseillons le bon niveau, sans vous pousser vers le plus cher.</p>

            <aside class="part-pioneers" aria-labelledby="part-launch-title">
                <h3 id="part-launch-title">Tarif de lancement, du 1<sup>er</sup> décembre 2026 au 1<sup>er</sup> mars 2027</h3>
                <p>ÉMET Analytics vient tout juste de lancer cette offre. Pendant ces 90 jours, la même offre sur mesure est proposée <strong>de 190&nbsp;€ à 390&nbsp;€</strong> (jamais plus de 390&nbsp;€), aux premiers clients qui acceptent de partager un <strong>témoignage honnête</strong>.</p>
                <p>Honnête veut dire dans vos mots, critiques comprises : jamais un avis positif obligatoire. C’est écrit noir sur blanc sur le devis. Vous relisez avant publication et vous pouvez retirer votre accord quand vous voulez. {{ $vat }}.</p>
                <a class="button button-outline" href="#etre-rappele">Être rappelé pour en parler</a>
            </aside>
        </div>
    </section>
    <section class="section shell" aria-labelledby="part-guard-title">
        <div class="section-heading"><p class="eyebrow">Ce qui ne change jamais</p><h2 id="part-guard-title">Nos garde-fous.</h2></div>
        <ul class="part-guards">
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>C’est vous qui décidez.</strong> Aucune IA n’envoie un message, ne paie ni ne supprime quoi que ce soit sans votre clic.</span></li>
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>Vos mots de passe vous appartiennent.</strong> Nous ne les demandons pas, ne les tapons pas, ne les gardons pas. Vous les tapez vous-même : aucun identifiant ne nous est communiqué.</span></li>
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>À distance, l’accès est coupé et révoqué dès la fin de la session.</strong> Vous restez devant votre écran pendant toute la session, et nous n’installons aucun accès permanent.</span></li>
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>Vos données restent chez vous.</strong> Nous ne gardons aucune copie. Un engagement de confidentialité est écrit dans nos conditions.</span></li>
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>Une obligation de moyens, pas de promesse magique.</strong> Pas de conseil juridique, médical ou financier.</span></li>
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>14 jours pour vous rétracter</strong>, avec un formulaire simple. Le médiateur de la consommation est en cours de désignation ; en attendant, toute réclamation est traitée sous 48 h.</span></li>
            <li>@include('site.partials.particuliers-icon', ['icon' => 'check'])<span><strong>Pas de promesse sur le crédit d’impôt.</strong> Nous vous disons où nous en sommes dans la FAQ.</span></li>
        </ul>
    </section>

    <section class="section section-surface" aria-labelledby="part-faq-title">
        <div class="shell">
            <div class="section-heading"><p class="eyebrow">Questions fréquentes</p><h2 id="part-faq-title">Vos questions,<br><em>nos réponses franches.</em></h2></div>
            <div class="part-faq">
                @foreach ($faq as $index => [$question, $answer])
                    <details class="part-faq-item">
                        <summary>{{ $index + 1 }}. {{ $question }}</summary>
                        @if ($answer !== null)
                            <p>{{ $answer }}</p>
                        @elseif ($index === 3)
                            <p>Ils ne sont pas compris : vous les payez directement à leur éditeur. Pour commencer, comptez de 15 à 23 € par mois (par exemple ChatGPT Plus, Claude Pro, Le Chat Pro ; les prix changent, vérifiez sur <a class="inline-link" href="https://openai.com/chatgpt/pricing/" target="_blank" rel="noopener">OpenAI</a>, <a class="inline-link" href="https://claude.com/pricing" target="_blank" rel="noopener">Claude</a> et <a class="inline-link" href="https://mistral.ai/pricing" target="_blank" rel="noopener">Mistral</a>). Pour un usage intensif, certaines formules coûtent de 100 à 200 $ par mois. Nous vous conseillons le niveau qui correspond à votre usage, souvent le plus bas.</p>
                        @elseif ($index === 7)
                            <p>Nous ne le promettons pas. L’administration prévoit un crédit d’impôt de 50 % pour l’assistance informatique <strong>à domicile</strong> (<a class="inline-link" href="https://www.impots.gouv.fr/particulier/questions/jai-regle-une-facture-pour-un-depannage-informatique-mon-domicile-puis-je" target="_blank" rel="noopener">impots.gouv.fr</a>). Notre service se fait par défaut à distance (sur place seulement en option, sur demande, près de Tourves), et nous n’avons pas de confirmation écrite de l’administration pour notre cas. Ne comptez donc pas dessus pour décider. Nous posons la question ; nous vous donnerons la réponse ici, telle qu’elle sera.</p>
                        @else
                            <p>Oui, pendant 14 jours à partir du lendemain de votre commande, sans donner de raison. Si vous avez demandé que la prestation commence tout de suite, vous ne payez que la part déjà réalisée. Le formulaire se trouve dans <a class="inline-link" href="{{ route('particuliers.terms') }}#formulaire-retractation">nos conditions de vente</a>.</p>
                        @endif
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section shell part-callback" id="etre-rappele" aria-labelledby="part-callback-title">
        <div class="section-heading"><p class="eyebrow">Un premier échange</p><h2 id="part-callback-title">Être rappelé.</h2><p>Un appel gratuit, sans engagement, pour comprendre vos besoins. Nous ne vous relancerons pas.</p></div>
        <form class="form-card request-form" method="POST" action="{{ route('callback.store') }}" data-emet-form="callback">
            @csrf
            <input type="hidden" name="origin" value="particuliers">
            <div class="honeypot" aria-hidden="true"><label>Ne pas remplir<input name="website" tabindex="-1" autocomplete="off"></label></div>
            @if ($errors->any())<div class="alert-error" role="alert"><strong>Vérifiez les champs signalés.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <p class="part-form-tag"><span>Demande : ÉMET Particuliers</span></p>
            <div class="form-grid callback-form-grid">
                <label>Prénom<input name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required maxlength="100"></label>
                <label>Téléphone<input name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" required maxlength="35"></label>
                <label class="field-full">Créneau préféré
                    <select name="preferred_slot" required>
                        @foreach (['matin' => 'Le matin', 'après-midi' => 'L’après-midi', 'soir' => 'Le soir'] as $slotValue => $slotLabel)
                            <option value="{{ $slotValue }}" @selected(old('preferred_slot') === $slotValue)>{{ $slotLabel }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field-full"><span>Ce que vous aimeriez gagner comme temps <span class="form-optional">(facultatif)</span></span><textarea name="reason" rows="2" maxlength="1000">{{ old('reason') }}</textarea></label>
                <label class="field-full part-consent"><input type="checkbox" name="consent_callback" value="1" required @checked(old('consent_callback'))> <span>J’accepte d’être rappelé(e) par ÉMET Analytics. Mes données servent seulement à vous rappeler et sont supprimées sous 3 mois si nous ne travaillons pas ensemble.</span></label>
            </div>
            <button class="button button-gold form-submit" type="submit">Être rappelé</button>
            <p class="form-note">Un appel gratuit, sans engagement. Nous ne vous relancerons pas. <a href="{{ route('pages.privacy') }}">Politique de confidentialité</a>.</p>
        </form>
    </section>

    <section class="shell part-footer-note" aria-label="Informations légales ÉMET Particuliers">
        <p>ÉMET Analytics · exploité par ORVAN INTERVENTION · Tourves (Var) · <a href="mailto:contact@emet-analytics.com">contact@emet-analytics.com</a> · <a href="{{ route('pages.legal') }}">Mentions légales</a> · <a href="{{ route('particuliers.terms') }}">Conditions de vente Particuliers</a> · <a href="{{ route('particuliers.terms') }}#mediation">Médiation de la consommation</a> · {{ $vat }}.</p>
    </section>
</main>
@endsection
