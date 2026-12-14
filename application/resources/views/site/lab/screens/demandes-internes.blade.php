{{--
    Écran « Demandes internes » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/human-work-queue.ts : HUMAN_WORK_CREATE, HUMAN_WORK_ASSIGN,
    HUMAN_WORK_RESOLVE). Une question à l'équipe est attribuée et suivie jusqu'à la réponse. Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="demandes-internes">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'demandes'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Demandes internes</p>
                    <h4 class="ls-title">Questions à l’équipe</h4>
                </div>
                <span class="ls-badge" data-di-open-count>0 ouverte</span>
            </header>

            <div class="ls-inline ls-add" data-di-ask-row>
                <input type="text" maxlength="80" value="Quelle teinte pour Client exemple ?" aria-label="Question à poser à l’équipe" data-di-question autocomplete="off">
                <button class="ls-button ls-button-gold" type="button" data-di-ask>Poser la question</button>
            </div>

            <div class="ls-columns">
                <section aria-label="Demandes ouvertes">
                    <p class="ls-overline">Ouvertes</p>
                    <ul class="ls-rows ls-requests" data-di-list aria-label="Demandes ouvertes"></ul>
                    <p class="ls-empty" data-di-empty>Aucune demande ouverte.</p>
                </section>
                <section aria-label="Demandes closes">
                    <p class="ls-overline">Closes</p>
                    <ul class="ls-rows ls-requests" data-di-closed aria-label="Demandes closes">
                        <li><strong>Horaires du chantier exemple ?</strong><span>Équipe A · réponse : 8 h – 12 h</span><span class="ls-badge is-positive">Close</span></li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</div>
