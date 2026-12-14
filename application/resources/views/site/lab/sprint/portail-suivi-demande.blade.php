@php
    // Une demande inventée pour la démonstration, et les étapes de son suivi.
    $data = [
        'reference' => 'D-2048',
        'client' => 'Client exemple',
        'request' => 'Entretien de l’installation, Ville B',
        'steps' => [
            ['key' => 'recue', 'label' => 'Demande reçue', 'client' => 'Votre demande est bien arrivée. Nous l’étudions.'],
            ['key' => 'devis', 'label' => 'Devis envoyé', 'client' => 'Votre devis vous attend : vous pouvez l’accepter en ligne.'],
            ['key' => 'accepte', 'label' => 'Devis accepté', 'client' => 'Merci ! Nous organisons l’intervention.'],
            ['key' => 'planifiee', 'label' => 'Intervention planifiée', 'client' => 'Votre intervention est planifiée : la date et l’heure sont ci-dessous.'],
            ['key' => 'en-cours', 'label' => 'Intervention en cours', 'client' => 'L’équipe est sur place.'],
            ['key' => 'terminee', 'label' => 'Intervention terminée', 'client' => 'C’est terminé. Le compte rendu et la facture sont disponibles.'],
        ],
        'quickReplies' => ['Bien reçu, nous revenons vers vous dans la journée.', 'L’équipe arrive vers l’heure prévue.', 'Le compte rendu est disponible dans votre suivi.'],
    ];
@endphp
<script type="application/json" data-sprint-data>@json($data)</script>

<div class="lab-split sprint-portal">
    <div class="lab-panel sprint-portal-client" aria-labelledby="portal-client-title">
        <p class="lab-quote-doc-demo">Ce que voit votre client · démonstration</p>
        <h3 id="portal-client-title">Où en est ma demande ?</h3>
        <p class="sprint-small"><span data-ref></span> · <span data-request></span></p>
        <ol class="sprint-portal-steps" data-steps></ol>
        <p class="sprint-portal-now" data-now aria-live="polite"></p>
        <p class="sprint-portal-date" data-date hidden></p>
        <h4>Vos échanges</h4>
        <ul class="sprint-portal-thread" data-thread></ul>
        <form class="sprint-portal-ask" data-ask novalidate>
            <label for="portal-question">Poser une question</label>
            <textarea id="portal-question" name="question" rows="2" maxlength="300" placeholder="Votre question"></textarea>
            <p class="sprint-error" data-ask-error role="alert" hidden></p>
            <button class="button button-outline button-small" type="submit">Envoyer</button>
        </form>
        <p class="sprint-small">Votre client suit sa demande par un lien personnel, sans compte à créer.</p>
    </div>

    <div class="lab-panel sprint-portal-team" aria-labelledby="portal-team-title">
        <p class="lab-quote-doc-demo">Votre côté · démonstration</p>
        <h3 id="portal-team-title">Vous faites avancer la demande</h3>
        <p class="lab-hint">Chaque étape que vous validez apparaît aussitôt chez le client : plus besoin de répondre au téléphone pour dire où en est la demande.</p>
        <div class="sprint-view-switch">
            <button class="button button-gold button-small" type="button" data-next>Étape suivante</button>
            <button class="button button-outline button-small" type="button" data-back>Revenir en arrière</button>
        </div>
        <label class="sprint-portal-plan" data-plan hidden>Date de l’intervention
            <select data-plan-date></select>
        </label>
        <h4>Questions du client</h4>
        <ul class="sprint-portal-inbox" data-inbox></ul>
        <p class="sprint-small" data-team-status role="status" tabindex="-1"></p>
    </div>
</div>
