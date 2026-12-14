<section class="admin-panel">
    <h2>Documents</h2>
    @forelse ($lead->documents as $document)
        <p><a href="{{ route('admin.documents.download', $document) }}">{{ $document->original_name }}</a>
            · {{ $document->category }} · {{ number_format($document->size_bytes / 1024, 0) }} Ko
        </p>
    @empty
        <p>Aucune pièce jointe.</p>
    @endforelse
</section>

@if (filled($lead->email))
    <section class="admin-panel">
        <h2>Envoyer un email de suivi</h2>
        <p>Le transport configuré sur le serveur décide si le message part réellement. L’historique indique son état.</p>
        <form class="admin-form-grid" method="POST" action="{{ route('admin.leads.email', $lead) }}">
            @csrf
            <label>Type de message
                <select name="template" required>
                    <option value="demande_informations">Demande d’informations</option>
                    <option value="confirmation_commande">Confirmation de commande</option>
                    <option value="demande_acompte">Demande d’acompte</option>
                    <option value="validation_etape">Validation d’étape</option>
                    <option value="livraison">Livraison</option>
                    <option value="debut_garantie">Début de garantie</option>
                    <option value="demande_avis">Demande d’avis</option>
                    <option value="autorisation_publication">Autorisation de publication</option>
                </select>
            </label>
            <label class="field-full">Message et détails à communiquer
                <textarea name="summary" rows="5" maxlength="4000" required></textarea>
            </label>
            <button class="admin-button" type="submit">Envoyer l’email</button>
        </form>
    </section>
@elseif ($lead->phone)
    <section class="admin-panel">
        <h2>Suivi par téléphone</h2>
        <p>Vous pouvez contacter le prospect au numéro indiqué sur sa fiche.</p>
    </section>
@endif

<section id="taches" class="admin-panel">
    <h2>Tâches de suivi</h2>
    <form class="admin-form-grid" method="POST" action="{{ route('admin.tasks.create', $lead) }}">
        @csrf
        <label>Tâche à effectuer<input name="title" maxlength="160" required></label>
        <label>Échéance facultative<input name="due_at" type="datetime-local"></label>
        <label class="field-full">Détails<textarea name="details" rows="2" maxlength="2000"></textarea></label>
        <button class="admin-button" type="submit">Ajouter la tâche</button>
    </form>
    @forelse ($lead->tasks as $task)
        <article class="admin-list-row" id="tache-{{ $task->id }}">
            <div>
                <strong>{{ $task->title }}</strong>
                <small>{{ $task->details ?: 'Sans détails' }}{{ $task->due_at ? ' · Échéance '.\App\Support\ParisTime::format($task->due_at, 'd/m/Y H:i') : '' }}
                    · {{ $task->assignee?->name ?? 'Non attribuée' }}</small>
            </div>
            <form class="admin-inline-form" method="POST" action="{{ route('admin.tasks.status', $task) }}">
                @csrf
                <label>Statut de la tâche
                    <select name="status">
                        @foreach (['a_faire' => 'À faire', 'en_cours' => 'En cours', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $value => $label)
                            <option value="{{ $value }}" @selected($task->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="admin-button" type="submit">Enregistrer</button>
            </form>
        </article>
    @empty
        <p>Aucune tâche de suivi.</p>
    @endforelse
</section>
