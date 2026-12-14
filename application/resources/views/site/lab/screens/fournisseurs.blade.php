{{--
    Écran « Fournisseurs et demande de prix » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (achats de src/runtime.ts : EXT_PROCUREMENT_SUPPLIER_CREATE, RFQ_CREATE,
    QUOTE_CREATE ; la comparaison se fait dans le module). La demande de prix est PRÉPARÉE, jamais envoyée
    (relecture Codex). Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="fournisseurs">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'fournisseurs'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Achats · besoin : 20 articles exemple</p>
                    <h4 class="ls-title">Demande de prix</h4>
                </div>
                <span class="ls-badge" data-fo-status>À préparer</span>
            </header>

            <div class="ls-chips" role="group" aria-label="Fournisseurs à consulter">
                <button class="ls-chip" type="button" data-fo-supplier="A">+ Fournisseur A</button>
                <button class="ls-chip" type="button" data-fo-supplier="B">+ Fournisseur B</button>
            </div>
            <button class="ls-button ls-button-gold ls-start" type="button" data-fo-prepare disabled>Préparer la demande de prix</button>
            <p class="ls-message" data-fo-message role="status" aria-live="polite"></p>

            <div class="ls-table-wrap" data-fo-offers hidden>
                <table class="ls-table">
                    <thead><tr><th scope="col">Fournisseur</th><th scope="col">Offre reçue (HT)</th><th scope="col">Résultat</th></tr></thead>
                    <tbody>
                        <tr data-fo-row="A"><td>Fournisseur A</td><td><input class="ls-qty ls-amount" type="number" min="1" max="99999" value="410" aria-label="Offre du fournisseur A, en euros" data-fo-offer="A" autocomplete="off"> €</td><td data-fo-result="A">—</td></tr>
                        <tr data-fo-row="B"><td>Fournisseur B</td><td><input class="ls-qty ls-amount" type="number" min="1" max="99999" value="385" aria-label="Offre du fournisseur B, en euros" data-fo-offer="B" autocomplete="off"> €</td><td data-fo-result="B">—</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="ls-bars" data-fo-bars hidden aria-hidden="true"></div>
            <div class="ls-inline" data-fo-actions hidden>
                <button class="ls-button" type="button" data-fo-record>Enregistrer les offres reçues</button>
                <button class="ls-button ls-button-gold" type="button" data-fo-compare disabled>Comparer</button>
            </div>
        </div>
    </div>
</div>
