@php
    // Lieux, temps de route, équipes et missions inventés pour la démonstration (minutes depuis minuit).
    $data = [
        'depot' => 'Ville A',
        'dayStart' => 480,
        'dayEnd' => 1080,
        'zones' => ['Ville A', 'Ville B', 'Ville C', 'Ville D', 'Ville E'],
        'travel' => [
            'Ville A' => ['Ville A' => 5, 'Ville B' => 20, 'Ville C' => 35, 'Ville D' => 25, 'Ville E' => 45],
            'Ville B' => ['Ville A' => 20, 'Ville B' => 5, 'Ville C' => 20, 'Ville D' => 30, 'Ville E' => 35],
            'Ville C' => ['Ville A' => 35, 'Ville B' => 20, 'Ville C' => 5, 'Ville D' => 40, 'Ville E' => 15],
            'Ville D' => ['Ville A' => 25, 'Ville B' => 30, 'Ville C' => 40, 'Ville D' => 5, 'Ville E' => 50],
            'Ville E' => ['Ville A' => 45, 'Ville B' => 35, 'Ville C' => 15, 'Ville D' => 50, 'Ville E' => 5],
        ],
        'teams' => ['Équipe 1', 'Équipe 2'],
        'missions' => [
            ['id' => 1, 'client' => 'Boulangerie exemple', 'task' => 'Entretien', 'zone' => 'Ville B', 'duration' => 60, 'team' => 'Équipe 1', 'start' => 540],
            ['id' => 2, 'client' => 'Cabinet exemple', 'task' => 'Dépannage', 'zone' => 'Ville C', 'duration' => 90, 'team' => 'Équipe 1', 'start' => 660],
            ['id' => 3, 'client' => 'Atelier exemple', 'task' => 'Installation', 'zone' => 'Ville D', 'duration' => 120, 'team' => null, 'start' => null],
            ['id' => 4, 'client' => 'Résidence exemple', 'task' => 'Contrôle', 'zone' => 'Ville E', 'duration' => 60, 'team' => null, 'start' => null],
            ['id' => 5, 'client' => 'Boulangerie exemple', 'task' => 'Entretien', 'zone' => 'Ville B', 'duration' => 60, 'team' => null, 'start' => null],
            ['id' => 6, 'client' => 'Garage exemple', 'task' => 'Dépannage', 'zone' => 'Ville A', 'duration' => 90, 'team' => null, 'start' => null],
            ['id' => 7, 'client' => 'Commerce exemple', 'task' => 'Entretien', 'zone' => 'Ville C', 'duration' => 60, 'team' => null, 'start' => null],
        ],
    ];
@endphp
<script type="application/json" data-sprint-data>@json($data)</script>

<div class="lab-split sprint-route">
    <div class="lab-panel">
        <h3>Les missions à placer</h3>
        <p class="lab-hint">Choisissez une équipe et une heure, puis « Placer ». Le planning refuse un doublon, ou un créneau qui ne laisse pas le temps de la route, et dit pourquoi. « Meilleur créneau » cherche l’heure la plus tôt avec le moins de route.</p>
        <ul class="sprint-route-pending" data-pending></ul>
        <p class="sprint-small" data-message role="status" tabindex="-1"></p>
    </div>

    <div class="lab-panel" aria-label="Le planning de la journée">
        <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
        <h3>La journée de demain</h3>
        <div data-teams></div>
        <p class="sprint-small">Départ du dépôt (Ville A) à 8 h ; fin de journée à 18 h. Les temps de route sont des exemples.</p>
    </div>
</div>
