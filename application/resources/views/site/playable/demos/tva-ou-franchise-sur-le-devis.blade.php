<form class="playable-form" data-form novalidate>
    <label>Montant des prestations (€) <input name="ht" type="number" inputmode="decimal" min="0" max="100000" value="1000"></label>
    <label>Votre régime
        <select name="regime"><option value="franchise">Franchise en base</option><option value="20">TVA à 20 %</option><option value="10">TVA à 10 % (travaux qui y ont droit)</option></select>
    </label>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
