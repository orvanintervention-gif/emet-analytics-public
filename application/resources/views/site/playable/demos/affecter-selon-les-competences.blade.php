<form class="playable-form" data-form novalidate>
    <label>La mission
        <select name="mission"><option value="electricite">Remplacer un tableau électrique · habilitation électrique</option><option value="hauteur">Nettoyer une verrière · travail en hauteur</option><option value="clim">Recharger une climatisation · manipulation des fluides</option></select>
    </label>
    <label>L’intervenant
        <select name="tech"><option value="a">Intervenant A · électricité, hauteur</option><option value="b">Intervenant B · fluides</option><option value="c">Intervenant C · aucune habilitation</option></select>
    </label>
    <button class="button button-gold button-small" type="submit">Affecter</button>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
