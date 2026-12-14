@php
    // Articles, fournisseurs et prix inventés pour la démonstration.
    $data = [
        'items' => [
            ['id' => 1, 'label' => 'Article A', 'unit' => 'pièce', 'stock' => 14, 'threshold' => 10, 'pack' => 10, 'price' => 3.2, 'supplier' => 'Fournisseur exemple 1'],
            ['id' => 2, 'label' => 'Article B', 'unit' => 'carton', 'stock' => 6, 'threshold' => 4, 'pack' => 2, 'price' => 18.5, 'supplier' => 'Fournisseur exemple 1'],
            ['id' => 3, 'label' => 'Article C', 'unit' => 'litre', 'stock' => 3, 'threshold' => 5, 'pack' => 5, 'price' => 6.9, 'supplier' => 'Fournisseur exemple 2'],
            ['id' => 4, 'label' => 'Article D', 'unit' => 'rouleau', 'stock' => 22, 'threshold' => 8, 'pack' => 6, 'price' => 4.4, 'supplier' => 'Fournisseur exemple 2'],
            ['id' => 5, 'label' => 'Article E', 'unit' => 'boîte', 'stock' => 9, 'threshold' => 8, 'pack' => 4, 'price' => 12, 'supplier' => 'Fournisseur exemple 3'],
        ],
    ];
@endphp
<script type="application/json" data-sprint-data>@json($data)</script>

<div class="lab-split sprint-stock">
    <div class="lab-panel">
        <h3>Votre stock</h3>
        <p class="lab-hint">Faites sortir des articles avec « − 1 » : dès qu’un stock passe sous son seuil, l’article s’ajoute au bon de commande. Vous pouvez aussi changer un seuil.</p>
        <div class="sprint-table-wrap">
            <table class="sprint-table">
                <thead><tr><th scope="col">Article</th><th scope="col">Stock</th><th scope="col">Seuil</th><th scope="col"><span class="sr-only">Mouvements</span></th></tr></thead>
                <tbody data-items></tbody>
            </table>
        </div>
    </div>

    <div class="lab-panel sprint-order">
        <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
        <h3>Le bon de commande préparé</h3>
        <div data-order></div>
        <p class="sprint-big" data-order-total aria-live="polite"></p>
        <button class="button button-gold button-small" type="button" data-order-validate disabled>Je valide le bon de commande</button>
        <p class="sprint-small" data-order-status role="status" tabindex="-1"></p>
        <p class="sprint-small">La quantité proposée remonte le stock au double du seuil, arrondie au conditionnement du fournisseur. Prix nets.</p>
    </div>
</div>
