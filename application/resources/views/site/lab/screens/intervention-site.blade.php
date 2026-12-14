{{--
    Écran « Intervention sur site » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/logistics.ts, FieldServiceJob : liste de contrôle, pièces, temps
    passé, et customerSignatureRef : une RÉFÉRENCE de preuve, pas une capture). Pas de mention IA. Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="intervention-site">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'missions'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Intervention · Client exemple</p>
                    <h4 class="ls-title">Réparation exemple</h4>
                </div>
                <span class="ls-badge" data-is-status>À démarrer</span>
                <button class="ls-button ls-button-gold" type="button" data-is-start>Démarrer l’intervention</button>
            </header>

            <fieldset class="ls-checklist" data-is-checklist disabled>
                <legend>Liste de contrôle <span class="ls-check-count" data-is-count>0 / 2</span></legend>
                <label><input type="checkbox" data-is-check> <span>Couper l’alimentation</span></label>
                <label><input type="checkbox" data-is-check> <span>Tester après réparation</span></label>
            </fieldset>

            <div class="ls-inline ls-add" data-is-work-row>
                <select aria-label="Pièce utilisée" data-is-part disabled>
                    <option>Pièce exemple</option>
                    <option>Seconde pièce exemple</option>
                </select>
                <span class="ls-stepper"><button class="ls-step" type="button" data-is-min-step="-5" aria-label="Retirer 5 minutes" disabled>−</button><input class="ls-qty ls-minutes" type="number" min="5" max="480" step="5" value="45" aria-label="Temps passé, en minutes" data-is-minutes disabled autocomplete="off"><button class="ls-step" type="button" data-is-min-step="5" aria-label="Ajouter 5 minutes" disabled>+</button></span>
                <button class="ls-button" type="button" data-is-save-work disabled>Noter pièce et temps</button>
            </div>

            <div class="ls-inline ls-add" data-is-proof-row>
                <input type="text" maxlength="40" value="SIG-0042" aria-label="Référence de preuve (signature du client)" data-is-proof disabled autocomplete="off">
                <button class="ls-button ls-button-gold" type="button" data-is-finish disabled>Terminer avec la référence de preuve</button>
            </div>
            <p class="ls-message" data-is-message role="status" aria-live="polite"></p>
            <p class="ls-note">La référence renvoie à la preuve conservée, par exemple la signature du client : l’écran ne capture aucune signature.</p>

            <ol class="ls-timeline" data-is-history aria-label="Journal de l’intervention"></ol>
        </div>
    </div>
</div>
