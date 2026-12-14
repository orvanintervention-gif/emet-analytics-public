<form class="playable-form" data-form novalidate>
    <fieldset><legend>Les points obligatoires</legend>
        <label class="sprint-check"><input type="checkbox" name="p1"> <span>Contrôle avant travaux</span></label>
        <label class="sprint-check"><input type="checkbox" name="p2"> <span>Travaux réalisés</span></label>
        <label class="sprint-check"><input type="checkbox" name="p3"> <span>Essai de bon fonctionnement</span></label>
    </fieldset>
    <label>Nom du client qui valide <input name="signer" maxlength="60" autocomplete="off"></label>
    <button class="button button-gold button-small" type="submit">Clôturer l’intervention</button>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
