{{--
    Écran « Tableau de bord » : un vrai écran d'application, sur des données fictives (valeurs d'exemple, présentées
    comme telles). Ce qu'il montre existe dans Martha (src/kernel/bi-semantic-models.ts : EXT21_DASHBOARD_CREATE,
    EXT21_DASHBOARD_CARD_ADD, EXT21_DASHBOARD_VIEW). Pas de mention IA. Aucune balise <form>.
--}}
@php
    $indicators = [
        ['key' => 'demandes', 'label' => 'Demandes reçues', 'value' => '7', 'hint' => 'cette semaine'],
        ['key' => 'devis', 'label' => 'Devis en attente', 'value' => '3', 'hint' => 'à relancer'],
        ['key' => 'rendez-vous', 'label' => 'Rendez-vous', 'value' => '5', 'hint' => 'cette semaine'],
        ['key' => 'stock', 'label' => 'Articles sous le seuil', 'value' => '1', 'hint' => 'à réapprovisionner'],
    ];
@endphp
<div class="lab-screen" data-lab-screen="tableau-de-bord">
    <script type="application/json" data-lab-screen-data>@json(['indicators' => $indicators])</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'tableau'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Tableau de bord · valeurs d’exemple</p>
                    <h4 class="ls-title">Suivi de la semaine</h4>
                </div>
                <span class="ls-badge" data-db-status>En préparation</span>
                <button class="ls-button ls-button-gold" type="button" data-db-view disabled>Consulter le tableau</button>
                <button class="ls-button" type="button" data-db-edit hidden>Modifier</button>
            </header>

            <div class="ls-chips" data-db-chooser role="group" aria-label="Indicateurs à ajouter">
                @foreach ($indicators as $indicator)
                    <button class="ls-chip" type="button" data-db-add="{{ $indicator['key'] }}">+ {{ $indicator['label'] }}</button>
                @endforeach
            </div>

            <div class="ls-kpis ls-dashboard" data-db-cards aria-live="polite">
                <p class="ls-empty" data-db-empty>Aucun indicateur : choisissez ceux que vous voulez suivre.</p>
            </div>
        </div>
    </div>
</div>
