<form class="playable-form" data-form novalidate>
    <label>Relances déjà envoyées
        <select name="count"><option value="0">Aucune</option><option value="1">Une</option><option value="2">Deux</option></select>
    </label>
    <label>Jours depuis la dernière relance <input name="days" type="number" inputmode="decimal" min="0" max="365" value="12"></label>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
