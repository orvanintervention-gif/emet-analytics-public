<form class="playable-form" data-form novalidate>
    <label>La zone du client
        <select name="zone"><option value="30">Zone 1 · 30 € de déplacement</option><option value="45">Zone 2 · 45 € de déplacement</option><option value="65">Zone 3 · 65 € de déplacement</option></select>
    </label>
    <label>La prestation
        <select name="base"><option value="90">Entretien · 90 €</option><option value="140">Dépannage · 140 €</option><option value="220">Installation · 220 €</option></select>
    </label>
    <label>Le jour souhaité
        <select name="day"><option value="semaine">Du lundi au vendredi</option><option value="samedi">Le samedi</option></select>
    </label>
    <label class="sprint-check"><input type="checkbox" name="urgent"> <span>Sous 48 h (urgence)</span></label>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
