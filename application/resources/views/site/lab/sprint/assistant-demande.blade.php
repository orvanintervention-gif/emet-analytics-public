@php
    // Trois demandes inventées, pour essayer en un clic.
    $examples = [
        'Bonjour, mon installation fait un bruit bizarre depuis hier et ne chauffe plus bien. On est à Ville B, vous pourriez passer cette semaine, plutôt le matin ?',
        'Bonjour, je voudrais faire installer un nouvel équipement dans notre local, Ville C. Pas d’urgence, idéalement avant la fin du mois. Il faudra sûrement 3 heures.',
        'Urgent : fuite sous l’évier du magasin, ça coule beaucoup. Vous pouvez venir aujourd’hui ?',
    ];
@endphp
<div class="lab-split sprint-ai" data-analyze-url="{{ route('lab.sprint.analyze') }}">
    <div class="lab-panel">
        <h3>La demande, telle qu’elle arrive</h3>
        <p class="lab-hint">Collez un message de client, ou prenez un exemple. <strong>N’écrivez ni nom, ni adresse, ni numéro :</strong> le texte est envoyé à notre prestataire d’IA pour l’analyse, puis rien n’est gardé. Les e-mails et les numéros sont masqués avant l’envoi.</p>
        <div class="sprint-route-controls" role="group" aria-label="Exemples de demandes">
            @foreach ($examples as $index => $example)
                <button class="button button-outline button-small" type="button" data-example="{{ $example }}">Exemple {{ $index + 1 }}</button>
            @endforeach
        </div>
        <form class="sprint-portal-ask" data-ai-form novalidate>
            <label for="sprint-ai-text">Le message du client</label>
            <textarea id="sprint-ai-text" name="text" rows="6" maxlength="800" required placeholder="Exemple : Bonjour, pouvez-vous passer jeudi pour l’entretien ?"></textarea>
            <p class="sprint-small"><span data-count>0</span> / 800 caractères</p>
            <p class="sprint-error" data-ai-error role="alert" hidden></p>
            <button class="button button-gold" type="submit" data-ai-submit>Préparer la fiche et le devis</button>
        </form>
    </div>

    <div class="lab-panel sprint-ai-result">
        <p class="lab-quote-doc-demo">Démonstration · données fictives</p>
        <p class="sprint-small" data-ai-state role="status" tabindex="-1">La fiche et le brouillon de devis apparaîtront ici.</p>
        <div data-ai-output hidden>
            <p class="sprint-badge" data-ai-mode></p>
            <h3>La fiche préparée</h3>
            <dl class="sprint-facts" data-ai-sheet></dl>
            <p class="sprint-ai-missing" data-ai-missing hidden></p>
            <h3>Le brouillon de devis</h3>
            <table class="sprint-table">
                <thead><tr><th scope="col">Prestation</th><th scope="col">Qté</th><th scope="col">Prix</th></tr></thead>
                <tbody data-ai-lines></tbody>
            </table>
            <p class="sprint-big" data-ai-total></p>
            <p class="sprint-small">Les prix viennent du catalogue fictif, jamais de l’IA. Prix nets.</p>
            <div class="sprint-view-switch">
                <button class="button button-gold button-small" type="button" data-ai-validate>Je valide la fiche et le devis</button>
                <button class="button button-outline button-small" type="button" data-ai-reject>Je corrige d’abord</button>
            </div>
        </div>
    </div>
</div>
