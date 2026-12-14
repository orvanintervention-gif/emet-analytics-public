<form class="playable-form" data-form novalidate>
    <label>Prix avant remise (€) <input name="price" type="number" inputmode="decimal" min="1" max="100000" value="1200"></label>
    <label>Coût total (€) <input name="cost" type="number" inputmode="decimal" min="0" max="100000" value="780"></label>
    <label>Remise demandée (%) <input name="discount" type="number" inputmode="numeric" min="0" max="90" value="15"></label>
    <label>Marge minimale (%) <input name="floor" type="number" inputmode="numeric" min="0" max="90" value="25"></label>
</form>
<div class="playable-result" aria-live="polite" aria-atomic="true"><p class="sprint-big" data-out></p><p data-detail></p></div>
