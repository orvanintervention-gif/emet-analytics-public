{{--
    Écran « Catalogue produits » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/product-catalog.ts : EXT_PRODUCT_CREATE, EXT_PRODUCT_PACKAGING_ADD,
    EXT_PRODUCT_RELATION_ADD). Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="catalogue-produits">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'catalogue'])
        <div class="ls-main">
            <header class="ls-head">
                <svg class="ls-product-thumb" viewBox="0 0 48 48" width="48" height="48" aria-hidden="true" focusable="false"><rect x="1" y="1" width="46" height="46" rx="12" fill="currentColor" opacity=".1"/><path d="M14 18l10-5 10 5v13l-10 5-10-5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 18l10 5 10-5M24 23v13" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                <div class="ls-head-text">
                    <p class="ls-overline">Catalogue · fiche produit</p>
                    <h4 class="ls-title" data-cp-title>Nouvelle fiche</h4>
                </div>
                <span class="ls-badge" data-cp-status>Brouillon</span>
            </header>

            <div class="ls-inline ls-add" data-cp-create-row>
                <input type="text" maxlength="40" value="Produit exemple" aria-label="Nom du produit" data-cp-name autocomplete="off">
                <button class="ls-button ls-button-gold" type="button" data-cp-create>Créer la fiche produit</button>
            </div>

            <div class="ls-split" data-cp-details hidden>
                <section class="ls-box" aria-label="Conditionnements">
                    <p class="ls-overline">Conditionnements</p>
                    <ul class="ls-list" data-cp-packagings><li class="ls-muted-item">Aucun conditionnement.</li></ul>
                    <div class="ls-inline">
                        <select aria-label="Conditionnement à ajouter" data-cp-packaging>
                            <option>Carton de 6</option>
                            <option>Palette de 48</option>
                        </select>
                        <button class="ls-button" type="button" data-cp-add-packaging>Ajouter</button>
                    </div>
                </section>
                <section class="ls-box" aria-label="Produits associés">
                    <p class="ls-overline">Produits associés</p>
                    <ul class="ls-list" data-cp-relations><li class="ls-muted-item">Aucun produit associé.</li></ul>
                    <div class="ls-inline">
                        <select aria-label="Produit à relier" data-cp-relation>
                            <option>Accessoire exemple</option>
                            <option>Produit de remplacement exemple</option>
                        </select>
                        <button class="ls-button" type="button" data-cp-add-relation>Relier</button>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
