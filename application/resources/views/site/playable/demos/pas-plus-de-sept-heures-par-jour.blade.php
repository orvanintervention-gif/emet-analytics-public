<form class="playable-form" data-form novalidate>
    <fieldset><legend>Les missions déjà prévues aujourd’hui</legend>
        <label class="sprint-check"><input type="checkbox" name="m" value="120" checked> <span>Entretien · 2 h</span></label>
        <label class="sprint-check"><input type="checkbox" name="m" value="90"> <span>Dépannage · 1 h 30</span></label>
        <label class="sprint-check"><input type="checkbox" name="m" value="180" checked> <span>Installation · 3 h</span></label>
        <label class="sprint-check"><input type="checkbox" name="m" value="60"> <span>Contrôle · 1 h</span></label>
    </fieldset>
    <label>La mission à ajouter
        <select name="add"><option value="60">Contrôle · 1 h</option><option value="90">Dépannage · 1 h 30</option><option value="150">Pose · 2 h 30</option></select>
    </label>
    <button class="button button-gold button-small" type="submit">Ajouter la mission</button>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
