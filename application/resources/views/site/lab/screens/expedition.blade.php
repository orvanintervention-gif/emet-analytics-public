{{--
    Écran « Expédition et preuve de livraison » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (chaîne physique de src/runtime.ts : EXT_PHYSICAL_CHAIN_DISPATCH sort le stock,
    EXT_PHYSICAL_CHAIN_DELIVERY enregistre la livraison ; src/kernel/logistics.ts, LogisticsProof : une RÉFÉRENCE de
    preuve). Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="expedition">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'commandes'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Commande C-0107 · Client exemple</p>
                    <h4 class="ls-title">Expédition</h4>
                </div>
                <span class="ls-badge" data-ex-status>Confirmée</span>
                <button class="ls-button ls-button-gold" type="button" data-ex-dispatch>Enregistrer le départ</button>
            </header>

            <ol class="ls-steps" aria-label="Étapes"><li data-step="Confirmée" class="is-current">Confirmée</li><li data-step="Expédiée">Expédiée</li><li data-step="Livrée">Livrée</li></ol>

            <ul class="ls-rows">
                <li><strong>Article exemple</strong><span>3 unités réservées pour cette commande</span><span class="ls-badge" data-ex-line>À expédier</span></li>
            </ul>
            <div class="ls-kpis">
                <div><span>En stock</span><strong data-ex-stock>12 unités</strong></div>
                <div><span>Réservé pour la commande</span><strong data-ex-reserved>3 unités</strong></div>
            </div>

            <div class="ls-inline ls-add" data-ex-proof-row hidden>
                <input type="text" maxlength="40" value="LIV-0107" aria-label="Référence de preuve (signature du destinataire)" data-ex-proof autocomplete="off">
                <button class="ls-button ls-button-gold" type="button" data-ex-deliver>Enregistrer la livraison</button>
            </div>
            <p class="ls-hint" data-ex-hint hidden>Format attendu : 3 à 40 caractères (lettres, chiffres, tirets), par exemple LIV-0107.</p>
            <p class="ls-message" data-ex-message role="status" aria-live="polite"></p>
            <p class="ls-note">La référence renvoie à la preuve conservée, par exemple la signature du destinataire : l’écran ne capture aucune signature.</p>
        </div>
    </div>
</div>
