{{--
    Écran « Fiche client » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/customers.ts : nom, e-mail, téléphone, étiquettes, statut ;
    la vue client rassemble aussi devis, rendez-vous et historique). Aucune balise <form> : rien ne peut être envoyé.
--}}
<div class="lab-screen" data-lab-screen="fiche-client">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'clients'])
        <div class="ls-main">
            <header class="ls-head">
                <span class="ls-avatar" aria-hidden="true">CE</span>
                <div class="ls-head-text">
                    <p class="ls-overline">Fiche client</p>
                    <h4 class="ls-title">Client exemple</h4>
                </div>
                <span class="ls-badge" data-fc-status>Prospect</span>
                <button class="ls-button ls-button-gold" type="button" data-fc-promote>Passer en client actif</button>
            </header>

            <div class="ls-tabs" role="tablist" aria-label="Rubriques de la fiche"><span class="ls-tab-indicator" aria-hidden="true"></span>
                <button class="ls-tab is-active" type="button" role="tab" aria-selected="true" data-fc-tab="apercu">Vue d’ensemble</button>
                <button class="ls-tab" type="button" role="tab" aria-selected="false" data-fc-tab="devis">Devis <span class="ls-count">1</span></button>
                <button class="ls-tab" type="button" role="tab" aria-selected="false" data-fc-tab="rendez-vous">Rendez-vous <span class="ls-count">1</span></button>
                <button class="ls-tab" type="button" role="tab" aria-selected="false" data-fc-tab="historique">Historique <span class="ls-count" data-fc-history-count>1</span></button>
            </div>

            <section class="ls-panel" role="tabpanel" data-fc-panel="apercu">
                <div class="ls-fields">
                    <label class="ls-field">E-mail<input type="email" value="contact@client-exemple.test" data-fc-field="E-mail" autocomplete="off"></label>
                    <label class="ls-field">Téléphone<input type="tel" value="01 00 00 00 00" data-fc-field="Téléphone" autocomplete="off"></label>
                    <div class="ls-field">
                        <span>Étiquettes</span>
                        <div class="ls-tags" data-fc-tags><span class="ls-tag">Entretien</span></div>
                        <small class="ls-field-hint">6 étiquettes au plus</small>
                        <div class="ls-inline">
                            <input type="text" maxlength="24" placeholder="Nouvelle étiquette" aria-label="Nouvelle étiquette" data-fc-tag-input autocomplete="off">
                            <button class="ls-button" type="button" data-fc-tag-add>Ajouter</button>
                        </div>
                    </div>
                </div>
                <div class="ls-kpis">
                    <div><span>Devis en cours</span><strong>190 € HT</strong></div>
                    <div><span>Prochain rendez-vous</span><strong>Mardi, 10 h</strong></div>
                </div>
            </section>

            <section class="ls-panel" role="tabpanel" data-fc-panel="devis" hidden>
                <ul class="ls-rows">
                    <li><strong>Devis D-0042</strong><span>Prestation exemple, déplacement</span><span class="ls-badge">Brouillon chiffré</span><strong>190 € HT</strong></li>
                </ul>
            </section>

            <section class="ls-panel" role="tabpanel" data-fc-panel="rendez-vous" hidden>
                <ul class="ls-rows">
                    <li><strong>Mardi, 10 h</strong><span>Visite chez le client</span><span class="ls-badge">Confirmé</span><span>en visio</span></li>
                </ul>
            </section>

            <section class="ls-panel" role="tabpanel" data-fc-panel="historique" hidden>
                <ol class="ls-timeline" data-fc-history>
                    <li><strong>Fiche créée</strong><span>depuis une demande du site</span></li>
                </ol>
            </section>
        </div>
    </div>
</div>
