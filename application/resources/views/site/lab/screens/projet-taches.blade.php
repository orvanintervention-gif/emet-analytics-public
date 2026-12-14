{{--
    Écran « Projet et tâches » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/project-management.ts : EXT18_PROJECT_CREATE, EXT18_TASK_CREATE,
    EXT18_TASK_STATUS). L'avancement se calcule avec EmetLabCore.projectProgress. Aucune balise <form>.
--}}
@php
    // Calculé ici : @json(...) ne supporte pas un tableau littéral avec des virgules.
    $projectData = ['tasks' => [['label' => 'Préparer le matériel', 'done' => false], ['label' => 'Réaliser les travaux', 'done' => false]]];
@endphp
<div class="lab-screen" data-lab-screen="projet-taches">
    <script type="application/json" data-lab-screen-data>@json($projectData)</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'projets'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Projet · Client exemple</p>
                    <h4 class="ls-title">Rénovation exemple</h4>
                </div>
                <span class="ls-badge" data-pt-status>En cours</span>
            </header>

            <div class="ls-progress">
                <div class="ls-gauge" aria-hidden="true"><span data-pt-bar style="width:0%"></span></div>
                <p><strong class="ls-percent" data-pt-percent>0 %</strong> <span data-pt-progress aria-live="polite">0 tâche terminée sur 2</span></p>
            </div>

            {{-- Les tâches sont écrites dans la page (lisibles sans JavaScript) ; le script les rend ensuite cochables. --}}
            <ul class="ls-tasks" data-pt-tasks aria-label="Tâches du projet">
                @foreach ($projectData['tasks'] as $task)
                    <li><span>{{ $task['label'] }}</span></li>
                @endforeach
            </ul>

            <div class="ls-inline ls-add">
                <input type="text" maxlength="48" placeholder="Nouvelle tâche" value="Réception avec le client" aria-label="Nouvelle tâche" data-pt-input autocomplete="off">
                <button class="ls-button" type="button" data-pt-add>Ajouter la tâche</button>
            </div>
        </div>
    </div>
</div>
