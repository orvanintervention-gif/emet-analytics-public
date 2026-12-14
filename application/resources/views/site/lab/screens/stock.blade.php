{{--
    Écran « Stock » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/inventory.ts : EXT_INVENTORY_MOVEMENT_PREVIEW prépare le mouvement,
    EXT_INVENTORY_MOVEMENT_COMMIT le confirme ; le seuil vient de EXT_INVENTORY_POLICY_CONFIGURE). Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="stock">
    <script type="application/json" data-lab-screen-data>@json(['stock' => 12, 'threshold' => 5])</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'stock'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Stock · entrepôt exemple</p>
                    <h4 class="ls-title">Article exemple</h4>
                </div>
                <span class="ls-badge" data-st-badge>Stock suffisant</span>
            </header>

            <div class="ls-gauge" aria-hidden="true"><span data-st-bar style="width:60%"></span><i class="ls-gauge-threshold" style="left:25%"></i><b class="ls-gauge-label" style="left:25%">Seuil 5</b></div>
            <div class="ls-kpis">
                <div><span>En stock</span><strong data-st-level>12 unités</strong></div>
                <div><span>Seuil de réapprovisionnement</span><strong>5 unités</strong></div>
            </div>
            <p class="ls-alert" data-st-alert role="status" hidden>Sous le seuil de 5 : réapprovisionnement à prévoir.</p>

            <div class="ls-inline ls-add">
                <div class="ls-segmented" role="group" aria-label="Type de mouvement">
                    <button type="button" aria-pressed="true" data-st-type="out">Sortie</button>
                    <button type="button" aria-pressed="false" data-st-type="in">Entrée</button>
                </div>
                <input class="ls-qty" type="number" min="1" max="50" step="1" value="4" aria-label="Quantité" data-st-qty autocomplete="off">
                <button class="ls-button" type="button" data-st-preview>Préparer le mouvement</button>
            </div>

            <div class="ls-preview" data-st-preview-box hidden>
                <div class="ls-compare" aria-hidden="true"><span class="ls-gauge"><span data-st-before></span></span><b>→</b><span class="ls-gauge"><span data-st-after></span></span></div>
                <p data-st-preview-text></p>
                <button class="ls-button ls-button-gold" type="button" data-st-commit>Confirmer le mouvement</button>
            </div>

            <ol class="ls-timeline" data-st-history aria-label="Mouvements confirmés">
                <li><strong>Inventaire</strong><span>12 unités comptées</span></li>
            </ol>
        </div>
    </div>
</div>
