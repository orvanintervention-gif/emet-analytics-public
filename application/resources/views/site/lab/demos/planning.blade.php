@php
    // Équipes, missions et clients inventés pour la démonstration.
    $planning = [
        'days' => ['lun', 'mar', 'mer', 'jeu', 'ven'],
        'day_labels' => ['lun' => 'Lundi', 'mar' => 'Mardi', 'mer' => 'Mercredi', 'jeu' => 'Jeudi', 'ven' => 'Vendredi'],
        'teams' => [
            ['id' => 'equipe-a', 'name' => 'Équipe A', 'skills' => ['entretien', 'vitrerie'], 'capacity_hours' => 7],
            ['id' => 'equipe-b', 'name' => 'Équipe B', 'skills' => ['entretien', 'depannage'], 'capacity_hours' => 7],
            ['id' => 'equipe-c', 'name' => 'Équipe C', 'skills' => ['espaces-verts', 'entretien'], 'capacity_hours' => 7],
        ],
        'missions' => [
            ['id' => 'm1', 'label' => 'Entretien de bureaux · Client exemple 1', 'hours' => 3, 'skill' => 'entretien', 'skill_label' => 'entretien'],
            ['id' => 'm2', 'label' => 'Vitres d’une boutique · Client exemple 2', 'hours' => 2, 'skill' => 'vitrerie', 'skill_label' => 'vitrerie'],
            ['id' => 'm3', 'label' => 'Fuite sous évier · Client exemple 3', 'hours' => 2, 'skill' => 'depannage', 'skill_label' => 'dépannage'],
            ['id' => 'm4', 'label' => 'Taille de haies · Client exemple 4', 'hours' => 5, 'skill' => 'espaces-verts', 'skill_label' => 'espaces verts'],
            ['id' => 'm5', 'label' => 'Remise en état après départ · Client exemple 5', 'hours' => 6, 'skill' => 'entretien', 'skill_label' => 'entretien'],
            ['id' => 'm6', 'label' => 'Entretien de parties communes · Client exemple 6', 'hours' => 4, 'skill' => 'entretien', 'skill_label' => 'entretien'],
            ['id' => 'm7', 'label' => 'Remplacement d’un mitigeur · Client exemple 7', 'hours' => 1, 'skill' => 'depannage', 'skill_label' => 'dépannage'],
        ],
        'assignments' => [
            ['mission' => 'm1', 'team' => 'equipe-a', 'day' => 'lun'],
        ],
    ];
@endphp
<script type="application/json" data-lab-data>@json($planning)</script>

<div class="lab-planning" data-planning>
    <div class="lab-planning-summary" data-planning-summary aria-live="polite"></div>
    <div class="lab-planning-layout">
        <div class="lab-panel lab-planning-waiting">
            <h3>Missions en attente</h3>
            <p class="lab-hint">1. Choisissez une mission. 2. Cliquez sur « Placer ici » dans le planning.</p>
            <div class="lab-demo-chips" role="group" aria-label="Filtrer par compétence">
                <button type="button" class="lab-demo-chip" data-planning-skill="all" aria-pressed="true">Toutes</button>
                <button type="button" class="lab-demo-chip" data-planning-skill="entretien" aria-pressed="false">Entretien</button>
                <button type="button" class="lab-demo-chip" data-planning-skill="vitrerie" aria-pressed="false">Vitrerie</button>
                <button type="button" class="lab-demo-chip" data-planning-skill="depannage" aria-pressed="false">Dépannage</button>
                <button type="button" class="lab-demo-chip" data-planning-skill="espaces-verts" aria-pressed="false">Espaces verts</button>
            </div>
            <ul class="lab-mission-list" data-planning-waiting></ul>
        </div>
        <div class="lab-panel lab-planning-board">
            <div class="lab-planning-scroll">
                <table class="lab-planning-table">
                    <thead><tr><th scope="col">Équipe</th><th scope="col" data-planning-days></th></tr></thead>
                    <tbody data-planning-body></tbody>
                </table>
            </div>
            <p class="lab-planning-message" data-planning-message role="status" aria-live="polite"></p>
        </div>
    </div>
    <button class="button button-outline button-small" type="button" data-planning-reset>Recommencer</button>
</div>
