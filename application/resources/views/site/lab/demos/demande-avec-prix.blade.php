@php
    // Tarifs inventés pour la démonstration. Ils ne correspondent à aucune entreprise réelle.
    $services = [
        ['id' => 'entretien', 'label' => 'Entretien de locaux', 'unit_label_plural' => 'Heures', 'unit_label' => 'heures', 'base_price' => 25, 'unit_price' => 32, 'min_quantity' => 1, 'max_quantity' => 40, 'included_km' => 10, 'price_per_km' => 0.5, 'urgent_percent' => 20],
        ['id' => 'depannage', 'label' => 'Dépannage à domicile', 'unit_label_plural' => 'Heures', 'unit_label' => 'heures', 'base_price' => 45, 'unit_price' => 55, 'min_quantity' => 1, 'max_quantity' => 12, 'included_km' => 15, 'price_per_km' => 0.6, 'urgent_percent' => 30],
        ['id' => 'remise-en-etat', 'label' => 'Remise en état d’un logement', 'unit_label_plural' => 'Pièces', 'unit_label' => 'pièces', 'base_price' => 40, 'unit_price' => 60, 'min_quantity' => 1, 'max_quantity' => 15, 'included_km' => 20, 'price_per_km' => 0.5, 'urgent_percent' => 15],
        ['id' => 'espaces-verts', 'label' => 'Entretien d’espaces verts', 'unit_label_plural' => 'Heures', 'unit_label' => 'heures', 'base_price' => 30, 'unit_price' => 38, 'min_quantity' => 1, 'max_quantity' => 30, 'included_km' => 10, 'price_per_km' => 0.5, 'urgent_percent' => 20],
    ];
@endphp
<script type="application/json" data-lab-data>@json(['services' => $services])</script>

<div class="lab-split">
    <div class="lab-panel lab-request-form" data-request-form role="group" aria-label="Formulaire de démonstration du client">
        <h3>Ce que voit votre client</h3>
        <p class="lab-hint">Il décrit son besoin en quatre champs. Le prix s’affiche avant qu’il envoie.</p>
        <div class="lab-demo-chips" role="group" aria-label="Choix rapide de prestation">
            @foreach ($services as $index => $service)
                <button type="button" class="lab-demo-chip" data-request-preset="{{ $service['id'] }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">{{ $service['label'] }}</button>
            @endforeach
        </div>
        <label>Prestation
            <select name="service">
                @foreach ($services as $service)
                    <option value="{{ $service['id'] }}">{{ $service['label'] }}</option>
                @endforeach
            </select>
        </label>
        <label><span data-request-unit>Nombre d’heures</span><input name="quantity" type="number" inputmode="numeric" min="1" max="40" value="3"></label>
        <label>Distance depuis l’entreprise (km)<input name="distance_km" type="number" inputmode="numeric" min="0" max="500" value="18"></label>
        <label class="lab-check"><input name="urgent" type="checkbox"> Intervention sous 48 h</label>
        <label>Précisions <span class="form-optional">(facultatif)</span><textarea name="details" rows="2" maxlength="300" placeholder="Ex. : accès par la cour, clés chez le gardien."></textarea></label>

        <div class="lab-price" aria-live="polite">
            <ul class="lab-price-lines" data-request-lines></ul>
            <p class="lab-price-total">Prix estimé : <strong data-request-total>—</strong> <span>HT</span></p>
        </div>
        <button class="button button-gold" type="button" data-request-send>Envoyer la demande</button>
        <p class="form-note">Démonstration : rien n’est envoyé.</p>
    </div>

    <div class="lab-panel lab-owner-view">
        <h3>Ce que reçoit le gérant</h3>
        <div class="lab-owner-kpis" aria-live="polite">
            <div class="lab-owner-kpi"><span>Demandes reçues</span><strong data-request-kpi-count>0</strong></div>
            <div class="lab-owner-kpi"><span>Montant estimé</span><strong data-request-kpi-total>0 €</strong></div>
            <div class="lab-owner-kpi"><span>Statut en cours</span><strong data-request-kpi-status>En attente</strong></div>
        </div>
        <p class="lab-hint" data-request-empty>Envoyez la demande à gauche : elle arrive ici, complète, avec son prix.</p>
        <article class="lab-ticket" data-request-ticket hidden>
            <div class="lab-ticket-head">
                <span class="lab-ticket-ref" data-ticket-ref></span>
                <span class="lab-status" data-ticket-status></span>
            </div>
            <dl class="lab-ticket-details">
                <div><dt>Prestation</dt><dd data-ticket-service></dd></div>
                <div><dt>Quantité</dt><dd data-ticket-quantity></dd></div>
                <div><dt>Distance</dt><dd data-ticket-distance></dd></div>
                <div><dt>Délai</dt><dd data-ticket-urgency></dd></div>
                <div><dt>Précisions</dt><dd data-ticket-details></dd></div>
                <div><dt>Prix</dt><dd><strong data-ticket-price></strong> HT</dd></div>
            </dl>
            <ol class="lab-steps" data-ticket-steps></ol>
            <button class="button button-outline button-small" type="button" data-ticket-next>Passer à l’étape suivante</button>
        </article>
        <ol class="lab-demo-journal" data-request-journal aria-live="polite"></ol>
    </div>
</div>
