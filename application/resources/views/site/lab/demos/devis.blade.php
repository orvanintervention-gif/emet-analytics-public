@php
    // Lignes et prix inventés pour la démonstration.
    $lines = [
        ['label' => 'Diagnostic sur place', 'quantity' => 1, 'unit_price' => 60],
        ['label' => 'Main-d’œuvre (heures)', 'quantity' => 6, 'unit_price' => 48],
        ['label' => 'Fournitures', 'quantity' => 1, 'unit_price' => 135.5],
    ];
    $catalog = [
        ['label' => 'Déplacement et préparation', 'quantity' => 1, 'unit_price' => 35],
        ['label' => 'Heure complémentaire', 'quantity' => 2, 'unit_price' => 48],
        ['label' => 'Pack consommables', 'quantity' => 1, 'unit_price' => 65],
    ];
@endphp
<script type="application/json" data-lab-data>@json(['lines' => $lines, 'catalog' => $catalog])</script>

<div class="lab-split">
    <div class="lab-panel lab-quote-form" data-quote-form role="group" aria-label="Préparation du devis de démonstration">
        <h3>Vous préparez le devis</h3>
        <p class="lab-hint">Modifiez une ligne ou ajoutez une prestation du catalogue : tout se recalcule pendant que vous tapez.</p>
        <div class="lab-demo-chips" role="group" aria-label="Ajout rapide depuis le catalogue">
            @foreach ($catalog as $index => $item)
                <button type="button" class="lab-demo-chip" data-quote-catalog="{{ $index }}">+ {{ $item['label'] }} ({{ $item['unit_price'] }} €)</button>
            @endforeach
        </div>
        <div class="lab-quote-lines" data-quote-lines></div>
        <button class="button button-outline button-small" type="button" data-quote-add>Ajouter une ligne</button>
        <div class="lab-quote-settings">
            <label>Remise (%)<input name="discount_percent" type="number" min="0" max="100" step="1" value="0"></label>
            <label>TVA
                <select name="vat_mode">
                    <option value="franchise">Franchise en base (TVA non applicable)</option>
                    <option value="standard">TVA à 20 %</option>
                </select>
            </label>
        </div>
    </div>

    <div class="lab-panel lab-quote-preview">
        <div class="lab-quote-doc" data-quote-doc>
            <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
            <div class="lab-quote-doc-head">
                <div class="lab-quote-doc-brand-row">
                    <span class="lab-quote-doc-logo" data-lab-brand-logo-doc aria-hidden="true">E</span>
                    <div><strong data-lab-brand-name>Entreprise exemple</strong><small>Devis n° DEV-EXEMPLE-001</small></div>
                </div>
                <div class="lab-quote-doc-client"><small>Pour</small><strong>Client exemple</strong><small>Valable 30 jours</small></div>
            </div>
            <table class="lab-quote-table">
                <thead><tr><th scope="col">Désignation</th><th scope="col">Qté</th><th scope="col">Prix unitaire</th><th scope="col">Total HT</th></tr></thead>
                <tbody data-quote-table></tbody>
            </table>
            <dl class="lab-quote-totals" aria-live="polite">
                <div><dt>Sous-total HT</dt><dd data-quote-subtotal></dd></div>
                <div data-quote-discount-row><dt>Remise</dt><dd data-quote-discount></dd></div>
                <div><dt data-quote-vat-label>TVA</dt><dd data-quote-vat></dd></div>
                <div class="lab-quote-grand"><dt>Total</dt><dd data-quote-total></dd></div>
            </dl>
            <div class="lab-quote-schedule">
                <p><strong>Échéancier</strong></p>
                <ol data-quote-installments></ol>
            </div>
            <p class="lab-status" data-quote-status>En attente de réponse</p>
        </div>
        <div class="lab-quote-actions">
            <button class="button button-gold button-small" type="button" data-quote-accept>Le client accepte le devis</button>
            <button class="button button-outline button-small" type="button" data-quote-print>Imprimer ou enregistrer en PDF</button>
        </div>
    </div>
</div>
