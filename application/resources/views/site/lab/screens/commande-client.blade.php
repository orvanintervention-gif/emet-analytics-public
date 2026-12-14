{{--
    Écran « Commande client » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/customer-orders.ts : CUSTOMER_ORDER_CREATE prépare le brouillon,
    EXT_PHYSICAL_CHAIN_ORDER_RESERVE le confirme en réservant le stock). Aucune balise <form> : rien n'est envoyé.
--}}
@php
    $articles = [
        ['label' => 'Article exemple', 'unit_price' => 25, 'stock' => 12],
        ['label' => 'Pièce exemple', 'unit_price' => 40, 'stock' => 2],
    ];
@endphp
<div class="lab-screen" data-lab-screen="commande-client">
    <script type="application/json" data-lab-screen-data>@json(['articles' => $articles])</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'commandes'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Commande C-0107 · Client exemple</p>
                    <h4 class="ls-title">Commande client</h4>
                </div>
                <span class="ls-badge" data-co-status>Brouillon</span>
                <button class="ls-button ls-button-gold" type="button" data-co-confirm disabled>Confirmer la commande</button>
            </header>

            <ol class="ls-steps" aria-label="Étapes"><li data-step="Brouillon" class="is-current">Brouillon</li><li data-step="Confirmée">Confirmée</li></ol>

            <div class="ls-table-wrap">
                <table class="ls-table">
                    <thead><tr><th scope="col">Article</th><th scope="col">Qté</th><th scope="col">Prix unitaire</th><th scope="col">Total HT</th><th scope="col"><span class="sr-only">Retirer</span></th></tr></thead>
                    <tbody data-co-lines>
                        <tr><td class="ls-empty" colspan="5">Brouillon vide : ajoutez un article.</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="ls-inline ls-add" data-co-add-row>
                <select aria-label="Article à ajouter" data-co-article>
                    @foreach ($articles as $index => $article)
                        <option value="{{ $index }}">{{ $article['label'] }} · {{ $article['unit_price'] }} €</option>
                    @endforeach
                </select>
                <input class="ls-qty" type="number" min="1" max="20" step="1" value="3" aria-label="Quantité" data-co-qty autocomplete="off">
                <button class="ls-button" type="button" data-co-add>Ajouter à la commande</button>
            </div>
            <p class="ls-message" data-co-message role="status" aria-live="polite"></p>
            <a class="ls-next-link" href="#exemple-facture" data-co-next hidden>Voir la facture brouillon →</a>

            <div class="ls-quote-foot">
                <div class="ls-kpis ls-kpis-stock" data-co-stock>
                    @foreach ($articles as $index => $article)
                        <div><span>{{ $article['label'] }}</span><strong data-co-stock-line="{{ $index }}">{{ $article['stock'] }} en stock · 0 réservé</strong><span class="ls-mini-gauge" aria-hidden="true"><i data-co-gauge="{{ $index }}" style="width:0%"></i></span></div>
                    @endforeach
                </div>
                <dl class="ls-totals" aria-live="polite">
                    <div class="ls-grand"><dt>Total</dt><dd data-co-total>0 € HT</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
