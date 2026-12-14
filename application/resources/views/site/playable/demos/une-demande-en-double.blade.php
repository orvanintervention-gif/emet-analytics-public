<form class="playable-form" data-form novalidate>
    <label>Client de la seconde demande
        <select name="client"><option value="meme">Le même client</option><option value="autre">Un autre client</option></select>
    </label>
    <label>Prestation de la seconde demande
        <select name="service"><option value="meme">La même prestation</option><option value="autre">Une autre prestation</option></select>
    </label>
    <label>Jours entre les deux demandes <input name="days" type="number" inputmode="decimal" min="0" max="365" value="3"></label>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
