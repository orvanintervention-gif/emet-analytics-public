{{--
    Écran « Mission et incident » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/runtime.ts : createMission ; UI37_INCIDENT_REPORT_CHAT signale l'incident,
    UI37_INCIDENT_ASSIGN_CHAT le confie à une personne). Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="mission-incident">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'missions'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Mission M-0218 · Client exemple</p>
                    <h4 class="ls-title">Intervention chez Client exemple</h4>
                </div>
                <span class="ls-badge" data-mi-status>Planifiée</span>
                <button class="ls-button ls-button-gold" type="button" data-mi-start>Démarrer la mission</button>
            </header>

            <ol class="ls-steps" aria-label="Étapes"><li data-step="Planifiée" class="is-current">Planifiée</li><li data-step="En cours">En cours</li><li data-step="Incident signalé">Incident signalé</li><li data-step="Incident pris en charge">Incident pris en charge</li></ol>

            <div class="ls-fields ls-fields-inline">
                <div class="ls-field"><span>Équipe</span><strong>Équipe A</strong></div>
                <div class="ls-field"><span>Prévue</span><strong>Mardi, 10 h</strong></div>
            </div>

            <section class="ls-incident" data-mi-incident hidden aria-label="Incident">
                <div class="ls-inline ls-add" data-mi-report-row>
                    <input type="text" maxlength="60" value="Accès au local fermé" aria-label="Incident à signaler" data-mi-incident-text autocomplete="off">
                    <button class="ls-button" type="button" data-mi-report>Signaler un incident</button>
                </div>
                <div class="ls-inline ls-add" data-mi-assign-row hidden>
                    <select aria-label="Personne à qui confier l’incident" data-mi-person>
                        <option>Personne exemple</option>
                        <option>Seconde personne exemple</option>
                    </select>
                    <button class="ls-button ls-button-gold" type="button" data-mi-assign>Confier l’incident</button>
                </div>
            </section>

            <ol class="ls-timeline" data-mi-history aria-label="Journal de la mission">
                <li><strong>Mission créée</strong><span>planifiée pour l’Équipe A</span></li>
            </ol>
        </div>
    </div>
</div>
