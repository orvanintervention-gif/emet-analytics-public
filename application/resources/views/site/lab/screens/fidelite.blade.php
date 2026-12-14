{{--
    Écran « Fidélité » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/loyalty.ts : membres, points (ajout, utilisation), coupons). Les
    points et le bon de réduction sont DEUX opérations séparées : utiliser un bon ne touche pas aux points
    (relecture Codex). Pas de mention IA. Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="fidelite">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'clients'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Fidélité · Client exemple</p>
                    <h4 class="ls-title">Programme de fidélité</h4>
                </div>
                <span class="ls-badge" data-fi-status>Non inscrit</span>
                <button class="ls-button ls-button-gold" type="button" data-fi-join>Inscrire le client</button>
            </header>

            <div class="ls-split" data-fi-panels hidden>
                <section class="ls-box" aria-label="Points">
                    <p class="ls-overline">Points</p>
                    <p class="ls-big" data-fi-points>0 point</p>
                    <div class="ls-level" aria-hidden="true"><span data-fi-level style="width:0%"></span></div>
                    <small class="ls-field-hint">Niveau d’exemple : 100 points</small>
                    <div class="ls-inline">
                        <button class="ls-button" type="button" data-fi-add>+ 50 points (achat)</button>
                        <button class="ls-button" type="button" data-fi-use>Utiliser 30 points</button>
                    </div>
                </section>
                <section class="ls-box" aria-label="Bon de réduction">
                    <p class="ls-overline">Bon de réduction</p>
                    <div class="ls-coupon" data-fi-coupon-card><p class="ls-big" data-fi-coupon>Bon exemple · disponible</p><span class="ls-stamp" aria-hidden="true">Utilisé</span></div>
                    <button class="ls-button" type="button" data-fi-coupon-use>Utiliser le bon</button>
                </section>
            </div>
            <p class="ls-message" data-fi-message role="status" aria-live="polite"></p>
            <ol class="ls-timeline" data-fi-history aria-label="Historique de fidélité"></ol>
        </div>
    </div>
</div>
