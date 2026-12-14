{{--
    Écran « Maintenance planifiée » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/maintenance.ts : MAINTENANCE_WORK_ORDER_CREATE prépare le bon,
    MAINTENANCE_WORK_ORDER_SCHEDULE le planifie). L'intervenant se choisit dans le module (relecture Codex 121x).
    Aucun créneau le vendredi après-midi ni le samedi. Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="maintenance">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'maintenance'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Maintenance · Équipement exemple</p>
                    <h4 class="ls-title">Bon d’intervention</h4>
                </div>
                <span class="ls-badge" data-mt-status>Brouillon</span>
                <span class="ls-doc-stamp" data-mt-stamp aria-hidden="true">Planifié</span>
                <button class="ls-button ls-button-gold" type="button" data-mt-prepare>Préparer le bon</button>
            </header>

            <div class="ls-fields ls-fields-inline">
                <div class="ls-field"><span>Équipement</span><strong>Équipement exemple</strong></div>
                <div class="ls-field"><span>Travaux</span><strong>Entretien annuel</strong></div>
                <div class="ls-field"><span>Intervenant</span><strong data-mt-who>À choisir</strong></div>
                <div class="ls-field"><span>Date</span><strong data-mt-when>À planifier</strong></div>
            </div>

            <div class="ls-inline ls-add">
                <div class="ls-choice-cards" role="group" aria-label="Intervenant">
                    @foreach (['Équipe A' => 'Entretien courant', 'Équipe B' => 'Interventions lourdes', 'Équipe C' => 'Équipements techniques'] as $team => $skill)
                        <button class="ls-choice-card" type="button" data-mt-card="{{ $team }}" aria-pressed="false" disabled><strong>{{ $team }}</strong><small>{{ $skill }}</small></button>
                    @endforeach
                </div>
                <select aria-label="Intervenant" data-mt-person disabled hidden>
                    <option value="">Choisir l’intervenant…</option>
                    <option>Équipe A</option>
                    <option>Équipe B</option>
                    <option>Équipe C</option>
                </select>
                <div class="ls-day-picker" role="group" aria-label="Date de l’intervention">
                    @foreach (['Lundi, 9 h', 'Mardi, 14 h', 'Jeudi, 14 h'] as $slot)
                        <button class="ls-day-choice" type="button" data-mt-day="{{ $slot }}" aria-pressed="{{ $slot === 'Jeudi, 14 h' ? 'true' : 'false' }}" disabled>{{ $slot }}</button>
                    @endforeach
                </div>
                <select aria-label="Date de l’intervention" data-mt-date disabled hidden>
                    <option>Lundi, 9 h</option>
                    <option>Mardi, 14 h</option>
                    <option selected>Jeudi, 14 h</option>
                </select>
                <button class="ls-button" type="button" data-mt-schedule disabled>Planifier</button>
            </div>
            <p class="ls-message" data-mt-message role="status" aria-live="polite"></p>
        </div>
    </div>
</div>
