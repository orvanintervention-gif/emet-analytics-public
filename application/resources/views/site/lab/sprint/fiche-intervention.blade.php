@php
    // Une intervention inventée pour la démonstration.
    $data = [
        'mission' => ['ref' => 'INT-0312', 'client' => 'Client exemple', 'place' => 'Ville B', 'task' => 'Entretien de l’installation', 'notes' => 'Accès par la cour. Prévenir le client 15 min avant.'],
        'checklist' => [
            ['label' => 'Contrôle visuel de l’installation', 'required' => true],
            ['label' => 'Nettoyage des éléments', 'required' => true],
            ['label' => 'Test de fonctionnement', 'required' => true],
            ['label' => 'Conseils donnés au client', 'required' => false],
        ],
    ];
@endphp
<script type="application/json" data-sprint-data>@json($data)</script>

<div class="lab-split sprint-field">
    <div class="sprint-phone" aria-label="L’écran du téléphone de l’intervenant">
        <div class="sprint-phone-screen">
            <p class="sprint-phone-top"><span data-ref></span><span class="sprint-badge" data-state>À faire</span></p>
            <h3 data-client></h3>
            <p class="sprint-small" data-place></p>
            <p class="sprint-phone-notes" data-notes></p>
            <button class="button button-gold sprint-phone-main" type="button" data-start>Démarrer l’intervention</button>
            <fieldset class="sprint-phone-check" data-check-box disabled>
                <legend>Les points à faire</legend>
                <div data-checklist></div>
            </fieldset>
            <label class="sprint-phone-field">Ce que vous avez constaté
                <textarea rows="3" maxlength="500" data-report-notes disabled placeholder="Exemple : pièce usée, à changer au prochain passage."></textarea>
            </label>
            <div class="sprint-phone-photos">
                <button class="button button-outline button-small" type="button" data-photo disabled>Ajouter une photo (exemple)</button>
                <ul data-photos></ul>
            </div>
            <label class="sprint-phone-field">Nom du client qui valide
                <input type="text" maxlength="60" data-signer disabled autocomplete="off">
            </label>
            <p class="sprint-error" data-error role="alert" hidden></p>
            <button class="button button-gold sprint-phone-main" type="button" data-finish disabled>Terminer et envoyer le compte rendu</button>
        </div>
    </div>

    <div class="lab-panel sprint-field-report" aria-live="polite" aria-atomic="true">
        <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
        <h3>Le compte rendu, au bureau</h3>
        <div data-report><p class="sprint-empty">Le compte rendu apparaît ici dès que l’intervenant termine. Personne n’a à le retaper.</p></div>
    </div>
</div>
<p class="sprint-small">Les photos sont des exemples : aucune image n’est demandée ni envoyée dans cette démonstration.</p>
