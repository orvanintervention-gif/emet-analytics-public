{{-- Le diagnostic en 3 minutes, partagé par la page du Lab et par le widget des partenaires.
     Aucune réponse n'est envoyée ni enregistrée : tout se calcule dans le navigateur. Paramètre : $linkSuffix (suivi des partenaires). --}}
@php
    $suffix = $linkSuffix ?? '';
    $diagnostic = [
        'questions' => [
            ['key' => 'demandes', 'label' => 'Comment arrivent vos demandes ?', 'options' => [['Par téléphone, SMS et messages, un peu partout', 3], ['Surtout par e-mail', 2], ['Par un formulaire sur mon site', 1], ['Par un outil en ligne qui calcule déjà le prix', 0]]],
            ['key' => 'volume', 'label' => 'Combien de demandes par semaine ?', 'options' => [['Moins de 5', 1], ['De 5 à 20', 2], ['De 20 à 50', 3], ['Plus de 50', 4]]],
            ['key' => 'devis', 'label' => 'Comment faites-vous vos devis ?', 'options' => [['À la main, ou dans un traitement de texte', 3], ['Dans un tableur', 2], ['Dans un logiciel de devis', 1], ['Ils se préparent depuis la demande', 0]]],
            ['key' => 'planning', 'label' => 'Où est votre planning ?', 'options' => [['Dans ma tête, ou sur papier', 3], ['Dans un tableur', 2], ['Dans un agenda partagé', 2], ['Dans un logiciel qui vérifie les conflits', 0]]],
            ['key' => 'suivi', 'label' => 'Comment suivez-vous un client après le devis ?', 'options' => [['De mémoire', 3], ['Dans un tableur', 2], ['Dans un logiciel clients', 0]]],
            ['key' => 'ressaisie', 'label' => 'Recopiez-vous la même information dans plusieurs outils ?', 'options' => [['Souvent', 3], ['Parfois', 2], ['Rarement', 0]]],
            ['key' => 'terrain', 'label' => 'Comment vos équipes sur le terrain rendent-elles compte ?', 'options' => [['Sur papier', 3], ['Par messages ou au téléphone', 2], ['Dans une application', 0], ['Je n’ai pas d’équipe sur le terrain', 0]]],
            ['key' => 'taille', 'label' => 'Combien êtes-vous dans l’entreprise ?', 'options' => [['Seul', 1], ['De 2 à 5', 2], ['De 6 à 20', 3], ['Plus de 20', 4]]],
        ],
        'advice' => [
            'demandes' => ['title' => 'Vos demandes arrivent en vrac', 'text' => 'Un formulaire qui pose les bonnes questions et calcule le prix vous évite de rappeler pour chiffrer.', 'demo' => route('lab.show', 'demande-avec-prix').$suffix],
            'devis' => ['title' => 'Vos devis se refont à la main', 'text' => 'Avec vos prestations et vos prix enregistrés, le devis se prépare depuis la demande et se recalcule tout seul.', 'demo' => route('lab.show', 'devis').$suffix],
            'planning' => ['title' => 'Votre planning ne vous protège pas des conflits', 'text' => 'Un planning qui connaît la charge, les compétences et la route refuse ce qui ne tient pas.', 'demo' => route('lab.show', 'planning').$suffix],
            'suivi' => ['title' => 'Le suivi après le devis se fait de mémoire', 'text' => 'Un fichier clients avec historique fait remonter les relances au bon moment.', 'demo' => route('lab.index').$suffix],
            'ressaisie' => ['title' => 'Vous recopiez les mêmes informations', 'text' => 'Quand la demande, le devis et le planning sont reliés, une information se saisit une seule fois.', 'demo' => route('lab.index').$suffix],
            'terrain' => ['title' => 'Les comptes rendus se retapent le soir', 'text' => 'Une fiche d’intervention sur téléphone envoie le compte rendu au bureau dès la fin de la mission.', 'demo' => route('lab.index').$suffix],
        ],
        'offers' => [
            'outil' => ['title' => 'Un outil ciblé', 'text' => 'Une seule tâche pèse vraiment : un outil ciblé suffit, de 399 à 790 € (TVA non applicable).'],
            'fondateur' => ['title' => 'Une première application', 'text' => 'Plusieurs points se recoupent : l’Édition Fondateur réunit trois fonctions métier et une IA, pour 2 190 € (TVA non applicable).'],
            'pro' => ['title' => 'Une application d’équipe, après un cadrage', 'text' => 'Votre équipe et vos volumes demandent une application plus large : l’Application Pro commence à 4 290 €, après un cadrage écrit (TVA non applicable).'],
        ],
        'links' => ['pricing' => route('pages.pricing').$suffix, 'calculator' => route('lab.calculator').$suffix],
    ];
@endphp
<script type="application/json" data-diagnostic-data>@json($diagnostic)</script>
<form class="sprint-diagnostic" data-diagnostic novalidate>
    @foreach ($diagnostic['questions'] as $index => $question)
        <fieldset class="sprint-diagnostic-question">
            <legend>{{ $index + 1 }}. {{ $question['label'] }}</legend>
            @foreach ($question['options'] as $optionIndex => [$label, $score])
                <label class="sprint-check"><input type="radio" name="{{ $question['key'] }}" value="{{ $score }}"> <span>{{ $label }}</span></label>
            @endforeach
        </fieldset>
    @endforeach
    <p class="sprint-error" data-diagnostic-error role="alert" hidden></p>
    <button class="button button-gold" type="submit">Voir mon diagnostic</button>
</form>
<section class="sprint-diagnostic-result" data-diagnostic-result hidden aria-labelledby="diagnostic-result-title">
    <h2 id="diagnostic-result-title" tabindex="-1">Votre diagnostic</h2>
    <p class="sprint-big" data-diagnostic-score></p>
    <h3>Par quoi commencer</h3>
    <ol class="sprint-diagnostic-priorities" data-diagnostic-priorities></ol>
    <h3>Le point de départ qui vous correspond</h3>
    <p data-diagnostic-offer></p>
    <p class="sprint-small">Ce diagnostic repose seulement sur vos réponses. Pour chiffrer le temps que vous y passez, faites le calcul avec vos propres chiffres : <a class="inline-link" data-diagnostic-calculator target="_top">le calculateur</a>. <a class="inline-link" data-diagnostic-pricing target="_top">Voir les tarifs</a>.</p>
    <button class="button button-outline button-small" type="button" data-diagnostic-again>Recommencer</button>
</section>
