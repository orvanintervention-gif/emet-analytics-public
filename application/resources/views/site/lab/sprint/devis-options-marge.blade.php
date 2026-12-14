@php
    // Lignes, prix et coûts inventés pour la démonstration (un métier de services pris comme exemple).
    $data = [
        'lines' => [
            ['label' => 'Prestation principale', 'quantity' => 1, 'price' => 480, 'cost' => 290],
            ['label' => 'Déplacement', 'quantity' => 1, 'price' => 40, 'cost' => 18],
            ['label' => 'Fournitures', 'quantity' => 1, 'price' => 120, 'cost' => 85],
        ],
        'options' => [
            ['key' => 'finition', 'label' => 'Finition soignée', 'price' => 150, 'cost' => 70],
            ['key' => 'urgence', 'label' => 'Intervention sous 48 h', 'price' => 90, 'cost' => 30],
            ['key' => 'entretien', 'label' => 'Entretien annuel', 'price' => 180, 'cost' => 60],
        ],
    ];
@endphp
<script type="application/json" data-sprint-data>@json($data)</script>

<div class="sprint-view-switch" role="group" aria-label="Choisir la vue du devis">
    <button type="button" class="button button-small button-gold" data-view="interne" aria-pressed="true">Votre vue, avec la marge</button>
    <button type="button" class="button button-small button-outline" data-view="client" aria-pressed="false">La vue du client</button>
</div>

<div class="lab-split">
    <div class="lab-panel" role="group" aria-label="Préparation du devis">
        <h3>Les lignes du devis</h3>
        <p class="lab-hint" data-internal-only>Changez une quantité, un prix ou un coût : la marge se recalcule pendant que vous tapez.</p>
        <table class="sprint-table">
            <thead><tr><th scope="col">Ligne</th><th scope="col">Qté</th><th scope="col">Prix unitaire (€)</th><th scope="col" data-internal-only>Coût unitaire (€)</th></tr></thead>
            <tbody data-lines></tbody>
        </table>
        <fieldset class="sprint-options">
            <legend>Les options proposées au client</legend>
            <div data-options></div>
        </fieldset>
        <div class="sprint-settings">
            <label>Remise (%) <input name="discount" type="number" min="0" max="50" step="1" value="0" inputmode="numeric"></label>
            <label data-internal-only>Marge visée (%) <input name="target" type="number" min="5" max="80" step="1" value="30" inputmode="numeric"></label>
        </div>
    </div>

    <div class="lab-panel sprint-result">
        <div class="sprint-client-box">
            <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
            <p class="sprint-label">Prix pour le client</p>
            <p class="sprint-big" data-client-total>—</p>
            <p class="sprint-small" data-client-detail></p>
        </div>
        <div class="sprint-margin-box" data-internal-only>
            <p class="sprint-label">Votre marge brute</p>
            <p class="sprint-big" data-margin>—</p>
            <div class="sprint-gauge" aria-hidden="true"><span data-gauge></span><i data-gauge-target></i></div>
            <p class="sprint-verdict" data-verdict aria-live="polite"></p>
            <dl class="sprint-facts">
                <div><dt>Coût total</dt><dd data-cost></dd></div>
                <div><dt>Prix minimum pour tenir la marge visée</dt><dd data-minimum></dd></div>
            </dl>
        </div>
        <p class="sprint-small">Prix nets ; selon votre régime, la TVA s’ajoute ou non.<span data-internal-only> La marge brute est le prix après remise, moins le coût des lignes et des options.</span></p>
    </div>
</div>
