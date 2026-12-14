{{--
    Écran « Facture brouillon » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/invoices.ts, INVOICE_DRAFT_CREATE : un brouillon INTERNE, préparé
    depuis la commande). Aucune facture n'est émise ni envoyée. Le chat de Martha n'a pas accès aux factures : pas de
    mention IA. Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="facture">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'factures'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Factures · Client exemple</p>
                    <h4 class="ls-title" data-fa-title>Aucun brouillon</h4>
                </div>
                <span class="ls-badge" data-fa-status hidden></span>
                <button class="ls-button ls-button-gold" type="button" data-fa-prepare>Préparer depuis la commande C-0107</button>
            </header>

            <section class="ls-origin" aria-label="Commande d’origine">
                <p class="ls-overline">Commande d’origine</p>
                <ul class="ls-rows">
                    <li><strong>C-0107</strong><span>Article exemple · 3 × 25 €</span><span class="ls-badge is-positive">Confirmée</span><strong>75 € HT</strong></li>
                </ul>
            </section>

            <section class="ls-panel" data-fa-draft hidden>
                <div class="ls-fields ls-fields-inline">
                    <div class="ls-field"><span>Client</span><strong>Client exemple</strong></div>
                    <div class="ls-field"><span>Origine</span><strong>Commande C-0107</strong></div>
                </div>
                <div class="ls-table-wrap">
                    <table class="ls-table">
                        <thead><tr><th scope="col">Désignation</th><th scope="col">Qté</th><th scope="col">Prix unitaire</th><th scope="col">Total HT</th></tr></thead>
                        <tbody><tr><td>Article exemple</td><td>3</td><td>25 €</td><td class="ls-num">75 €</td></tr></tbody>
                    </table>
                </div>
                <div class="ls-quote-foot">
                    <button class="ls-button" type="button" data-fa-total-button>Reprendre le total de la commande</button>
                    <dl class="ls-totals" aria-live="polite">
                        <div class="ls-grand"><dt>Total repris</dt><dd data-fa-total>—</dd></div>
                    </dl>
                </div>
            </section>

            <p class="ls-note" data-fa-note>Brouillon interne : aucune facture n’est émise ni envoyée. Vous vérifiez avant toute facturation.</p>
        </div>
    </div>
</div>
