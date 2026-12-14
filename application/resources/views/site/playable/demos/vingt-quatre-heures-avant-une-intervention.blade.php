<form class="playable-form" data-form novalidate>
    <label>Demande reçue à (heure, de 0 à 23) <input name="ask" type="number" inputmode="decimal" min="0" max="23" value="15"></label>
    <label>Créneau souhaité
        <select name="slot"><option value="10">Le lendemain à 10 h</option><option value="14">Le lendemain à 14 h</option><option value="16">Le lendemain à 16 h</option><option value="33">Le surlendemain à 9 h</option></select>
    </label>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
