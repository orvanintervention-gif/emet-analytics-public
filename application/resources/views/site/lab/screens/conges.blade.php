{{--
    Écran « Congés et absences » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/hr-operations.ts : EXT15_LEAVE_REQUEST, EXT15_LEAVE_DECIDE,
    EXT15_LEAVE_BALANCE_RECORD). La demande est « enregistrée pour validation » (relecture Codex). Pas de mention IA.
    Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="conges">
    <script type="application/json" data-lab-screen-data>@json(['balance' => 10])</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'conges'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Congés · Personne exemple</p>
                    <h4 class="ls-title">Demande de congé</h4>
                </div>
                <span class="ls-badge" data-cg-status>Aucune demande</span>
            </header>

            <div class="ls-kpis">
                <div><span>Solde de congés</span><strong data-cg-balance>10 jours</strong></div>
            </div>

            <div class="ls-days" data-cg-days-gauge aria-hidden="true">@for ($i = 0; $i < 10; $i++)<i></i>@endfor</div>
            <div class="ls-inline ls-add" data-cg-request-row>
                <select aria-label="Dates du congé" data-cg-days>
                    <option value="3">Du lundi au mercredi · 3 jours</option>
                    <option value="1">Jeudi · 1 jour</option>
                    <option value="12">Deux semaines et demie · 12 jours</option>
                </select>
                <button class="ls-button ls-button-gold" type="button" data-cg-request>Enregistrer la demande</button>
            </div>

            <section class="ls-box" data-cg-decision hidden aria-label="Décision du responsable">
                <p class="ls-overline">Décision du responsable</p>
                <div class="ls-inline">
                    <button class="ls-button ls-button-gold" type="button" data-cg-decide="approve">Valider</button>
                    <button class="ls-button" type="button" data-cg-decide="decline">Refuser</button>
                </div>
            </section>
            <p class="ls-message" data-cg-message role="status" aria-live="polite"></p>
        </div>
    </div>
</div>
