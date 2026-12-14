{{--
    Écran « Devis » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/quotes.ts, CUSTOMER_QUOTE_PREPARE : un brouillon de devis chiffré).
    Le calcul réutilise celui de la démonstration complète (EmetLabCore.computeQuote). Aucune balise <form>.
--}}
@php
    $catalogue = [
        ['label' => 'Prestation exemple', 'unit_price' => 80],
        ['label' => 'Déplacement exemple', 'unit_price' => 30],
        ['label' => 'Fourniture exemple', 'unit_price' => 25],
        ['label' => 'Heure supplémentaire exemple', 'unit_price' => 45],
    ];
    $initial = [
        ['label' => 'Prestation exemple', 'quantity' => 2, 'unit_price' => 80],
        ['label' => 'Déplacement exemple', 'quantity' => 1, 'unit_price' => 30],
    ];
@endphp
<div class="lab-screen" data-lab-screen="devis">
    <script type="application/json" data-lab-screen-data>@json(['catalogue' => $catalogue, 'lines' => $initial])</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'devis'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Devis D-0042 · Client exemple</p>
                    <h4 class="ls-title">Entretien et déplacement</h4>
                </div>
                <span class="ls-badge" data-qt-status>Brouillon</span>
                <button class="ls-button ls-button-gold" type="button" data-qt-finalize>Marquer comme chiffré</button>
            </header>

            <div class="ls-table-wrap">
                <table class="ls-table">
                    <thead><tr><th scope="col">Désignation</th><th scope="col">Qté</th><th scope="col">Prix unitaire</th><th scope="col">Total HT</th><th scope="col"><span class="sr-only">Retirer</span></th></tr></thead>
                    <tbody data-qt-lines>
                        @foreach ($initial as $line)
                            <tr><td>{{ $line['label'] }}</td><td>{{ $line['quantity'] }}</td><td>{{ $line['unit_price'] }} €</td><td>{{ $line['quantity'] * $line['unit_price'] }} €</td><td></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ls-inline ls-add">
                <select aria-label="Ligne du catalogue à ajouter" data-qt-catalogue>
                    @foreach ($catalogue as $index => $item)
                        <option value="{{ $index }}">{{ $item['label'] }} · {{ $item['unit_price'] }} €</option>
                    @endforeach
                </select>
                <button class="ls-button" type="button" data-qt-add>Ajouter la ligne</button>
            </div>

            <div class="ls-quote-foot">
                <div class="ls-options">
                    <label class="ls-field ls-field-small">Remise <output class="ls-range-value" data-qt-discount-out>0 %</output><input class="ls-range" type="range" min="0" max="30" step="1" value="0" data-qt-discount aria-label="Remise, en pourcentage"></label>
                    <div class="ls-field ls-field-small">
                        <span>TVA</span>
                        <div class="ls-segmented" role="group" aria-label="Régime de TVA">
                            <button type="button" aria-pressed="false" data-qt-vat="standard">20 %</button>
                            <button type="button" aria-pressed="true" data-qt-vat="franchise">Non applicable</button>
                        </div>
                    </div>
                </div>
                <dl class="ls-totals" aria-live="polite">
                    <div><dt>Sous-total HT</dt><dd data-qt-subtotal>190 €</dd></div>
                    <div><dt>Remise</dt><dd data-qt-discount-amount>0 €</dd></div>
                    <div><dt>TVA</dt><dd data-qt-vat-amount>Non applicable</dd></div>
                    <div class="ls-grand"><dt>Total</dt><dd data-qt-total>190 €</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
