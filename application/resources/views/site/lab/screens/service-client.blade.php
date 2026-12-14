{{--
    Écran « Service client » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/customer-service-operations.ts : demandes EXT19_SERVICE_*, note de
    satisfaction EXT19_SIGNAL_RECORD, CSAT de 1 à 5). Pas de mention IA. Aucune balise <form>.
--}}
<div class="lab-screen" data-lab-screen="service-client">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'clients'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Demande D-0031 · Client exemple</p>
                    <h4 class="ls-title">Question sur une intervention</h4>
                </div>
                <span class="ls-badge" data-sc-status>Nouvelle</span>
            </header>

            <ol class="ls-steps" aria-label="Avancement de la demande">
                <li class="is-current" data-sc-step="Nouvelle">Nouvelle</li>
                <li data-sc-step="En cours">En cours</li>
                <li data-sc-step="Résolue">Résolue</li>
            </ol>

            <div class="ls-fields ls-fields-inline">
                <div class="ls-field"><span>Client</span><strong>Client exemple</strong></div>
                <div class="ls-field"><span>Suivie par</span><strong data-sc-owner>Personne non attribuée</strong></div>
            </div>

            <div class="ls-inline ls-add" data-sc-assign-row>
                <select aria-label="Personne qui suit la demande" data-sc-person>
                    <option>Personne exemple</option>
                    <option>Seconde personne exemple</option>
                </select>
                <button class="ls-button" type="button" data-sc-assign>Attribuer</button>
                <button class="ls-button ls-button-gold" type="button" data-sc-resolve disabled>Marquer comme résolue</button>
            </div>

            <section class="ls-rating" data-sc-rating hidden aria-label="Note de satisfaction">
                <p>Note donnée par le client, de 1 à 5 :</p>
                <div class="ls-stars" role="group" aria-label="Note de 1 à 5">
                    @foreach (range(1, 5) as $note)
                        <button type="button" data-sc-note="{{ $note }}" aria-pressed="false" aria-label="{{ $note }} sur 5"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 2.8l2.8 5.9 6.4.8-4.7 4.4 1.2 6.4L12 17.2l-5.7 3.1 1.2-6.4-4.7-4.4 6.4-.8z" fill="currentColor"/></svg></button>
                    @endforeach
                </div>
            </section>

            <ol class="ls-timeline" data-sc-history aria-label="Historique de la demande">
                <li><strong>Demande enregistrée</strong><span>reçue de Client exemple</span></li>
            </ol>
        </div>
    </div>
</div>
