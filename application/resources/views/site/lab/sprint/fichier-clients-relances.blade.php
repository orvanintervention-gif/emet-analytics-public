@php
    // Clients inventés pour la démonstration. Les dates sont relatives à aujourd'hui (en jours).
    $data = [
        'clients' => [
            ['id' => 1, 'name' => 'Boulangerie exemple', 'activity' => 'Commerce', 'contact' => 'Mme Exemple', 'history' => [
                ['days' => -21, 'text' => 'Premier appel : besoin d’un entretien mensuel.'],
                ['days' => -12, 'text' => 'Devis D-0101 envoyé : 640 €.'],
            ], 'next' => 'Relancer le devis D-0101', 'due' => -5],
            ['id' => 2, 'name' => 'Cabinet exemple', 'activity' => 'Services', 'contact' => 'M. Exemple', 'history' => [
                ['days' => -40, 'text' => 'Intervention réalisée et payée.'],
                ['days' => -8, 'text' => 'Message : demande un nouveau rendez-vous en janvier.'],
            ], 'next' => 'Proposer une date en janvier', 'due' => 2],
            ['id' => 3, 'name' => 'Atelier exemple', 'activity' => 'Artisanat', 'contact' => 'Mme Exemple', 'history' => [
                ['days' => -30, 'text' => 'Devis D-0094 envoyé : 1 280 €.'],
                ['days' => -16, 'text' => 'Appel : souhaite réfléchir.'],
            ], 'next' => 'Relancer le devis D-0094', 'due' => -2],
            ['id' => 4, 'name' => 'Résidence exemple', 'activity' => 'Immobilier', 'contact' => 'M. Exemple', 'history' => [
                ['days' => -3, 'text' => 'Contrat signé, première intervention prévue.'],
            ], 'next' => 'Confirmer la première intervention', 'due' => 6],
            ['id' => 5, 'name' => 'Garage exemple', 'activity' => 'Automobile', 'contact' => 'M. Exemple', 'history' => [
                ['days' => -60, 'text' => 'Ancien client : dernier passage il y a deux mois.'],
            ], 'next' => 'Reprendre contact', 'due' => -20],
        ],
    ];
@endphp
<script type="application/json" data-sprint-data>@json($data)</script>

<div class="lab-split sprint-crm">
    <div class="lab-panel">
        <div class="sprint-crm-head">
            <h3>Vos clients</h3>
            <div class="sprint-view-switch" role="group" aria-label="Filtrer les clients">
                <button type="button" class="button button-small button-gold" data-filter="relance" aria-pressed="true">À relancer</button>
                <button type="button" class="button button-small button-outline" data-filter="tous" aria-pressed="false">Tous</button>
            </div>
        </div>
        <ul class="sprint-crm-list" data-list></ul>
        <details class="sprint-crm-add">
            <summary>Ajouter un client</summary>
            <form data-add novalidate>
                <label>Nom de l’entreprise <input name="name" maxlength="60" required autocomplete="off"></label>
                <label>Activité <input name="activity" maxlength="40" autocomplete="off"></label>
                <p class="sprint-error" data-add-error role="alert" hidden></p>
                <button class="button button-outline button-small" type="submit">Ajouter</button>
            </form>
        </details>
    </div>

    <div class="lab-panel sprint-crm-card" data-card>
        <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
        <h3 data-card-name>Choisissez un client</h3>
        <p class="sprint-small" data-card-meta></p>
        <p class="sprint-crm-next" data-card-next></p>
        <h4>Historique</h4>
        <ol class="sprint-crm-history" data-card-history></ol>
        <div class="sprint-crm-draft" data-draft hidden>
            <label for="sprint-draft">Le message de relance préparé <small>(préparé ici avec un texte type, sans IA ; dans votre application, c’est l’IA qui le rédige à partir de l’historique)</small></label>
            <textarea id="sprint-draft" rows="7" maxlength="1200" data-draft-text></textarea>
            <div class="sprint-view-switch">
                <button class="button button-gold button-small" type="button" data-validate>Je valide la relance</button>
                <button class="button button-outline button-small" type="button" data-cancel>Annuler</button>
            </div>
        </div>
        <button class="button button-gold button-small" type="button" data-prepare disabled>Préparer la relance</button>
        <p class="sprint-small" data-status role="status" tabindex="-1"></p>
    </div>
</div>
