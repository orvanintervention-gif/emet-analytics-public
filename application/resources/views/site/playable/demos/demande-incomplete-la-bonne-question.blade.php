<form class="playable-form" data-form novalidate>
    <label>La prestation demandée
        <select name="service"><option value="entretien">Entretien</option><option value="depannage">Dépannage</option><option value="installation">Installation</option></select>
    </label>
    <fieldset><legend>Ce que le client a déjà indiqué</legend>
        <label class="sprint-check"><input type="checkbox" name="info" value="adresse"> <span>L’adresse</span></label>
        <label class="sprint-check"><input type="checkbox" name="info" value="acces"> <span>L’accès (code, étage)</span></label>
        <label class="sprint-check"><input type="checkbox" name="info" value="panne"> <span>La panne constatée</span></label>
        <label class="sprint-check"><input type="checkbox" name="info" value="photo"> <span>Une photo</span></label>
        <label class="sprint-check"><input type="checkbox" name="info" value="date"> <span>La date souhaitée</span></label>
        <label class="sprint-check"><input type="checkbox" name="info" value="dimensions"> <span>Les dimensions</span></label>
    </fieldset>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
