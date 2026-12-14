{{--
    Écran « Équipe et rôles » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/ui/human-team.ts : HUMAN_TEAM_MEMBER_CREATE, HUMAN_TEAM_MEMBER_UPDATE).
    On parle d'une « fiche créée », sans aucune promesse sur les accès (relecture Codex). Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="equipe">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'equipe'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Équipe · entreprise exemple</p>
                    <h4 class="ls-title">Les personnes et leurs rôles</h4>
                </div>
                <span class="ls-badge" data-eq-count>2 personnes</span>
            </header>

            <div class="ls-inline ls-add">
                <input type="text" maxlength="40" value="Nouvelle personne exemple" aria-label="Nom de la personne" data-eq-name autocomplete="off">
                <button class="ls-button ls-button-gold" type="button" data-eq-add>Ajouter à l’équipe</button>
            </div>
            <p class="ls-message" data-eq-message role="status" aria-live="polite"></p>

            <ul class="ls-rows" data-eq-list aria-label="Membres de l’équipe">
                <li><span class="ls-avatar-sm" aria-hidden="true">RE</span><strong>Responsable exemple</strong><span class="ls-role">Responsable</span></li>
                <li><span class="ls-avatar-sm" aria-hidden="true">IE</span><strong>Intervenant exemple</strong><span class="ls-role">Intervenant</span></li>
            </ul>
        </div>
    </div>
</div>
