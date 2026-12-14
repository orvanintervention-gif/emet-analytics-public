@extends('admin.refonte.layout', ['activeSection' => 'assistant'])

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Gestion ÉMET</a>
    @include('admin.refonte.icon', ['icon' => 'chevron'])
    <span>Assistant ÉMET</span>
@endsection

@section('content')
<section class="admin-assistant-page">
    <div class="admin-assistant-intro">
        <p class="eyebrow">Outil interne · dossiers Émet</p>
        <h1>Pose une question à l’assistant.</h1>
        <p>Recherche dans les prospects et les demandes reçues par Émet. Il peut retrouver les coordonnées, résumer un besoin et montrer les dossiers sources.</p>
    </div>

    <div class="admin-assistant-notice {{ $openAiReady ? 'is-connected' : '' }}" role="status">
        @if ($openAiReady)
            <strong>Assistant IA connecté.</strong>
            Les questions sur le contenu transmettent à OpenAI le texte des demandes pertinentes. Le nom, l’email et le téléphone enregistrés pour le prospect sont masqués ; le texte peut toutefois contenir d’autres informations saisies dans sa demande. Les coordonnées demandées sont retrouvées directement dans Émet.
        @else
            <strong>Recherche interne active · IA externe en attente.</strong>
            Les coordonnées, les demandes et les échanges restent dans Émet. La recherche locale est disponible ; l’envoi de textes de demandes à OpenAI est désactivé jusqu’à validation de ce branchement.
        @endif
        <span>Lecture seule : l’assistant ne modifie aucun dossier, n’envoie aucun email et ne déclenche aucune commande.</span>
    </div>

    <form class="admin-assistant-form" method="POST" action="{{ route('admin.assistant.ask') }}">
        @csrf
        <label for="admin-assistant-question">Ta question</label>
        <textarea id="admin-assistant-question" name="question" rows="4" maxlength="1200" placeholder="Ex. Qu’a demandé le prospect Martin au sujet de son application ?" required>{{ old('question', $question) }}</textarea>
        @error('question')<p class="admin-assistant-error">{{ $message }}</p>@enderror
        <div class="admin-assistant-form-footer">
            <small>Utilise le nom du prospect ou de son entreprise, ou un mot précis de la demande.</small>
            <button class="admin-button" type="submit">Rechercher dans les dossiers <span aria-hidden="true">→</span></button>
        </div>
    </form>

    <div class="admin-assistant-suggestions" aria-label="Exemples de questions">
        <span>Tu peux demander :</span>
        <button type="button" data-admin-question="Qu’a demandé le prospect [nom] ?">Le besoin d’un prospect</button>
        <button type="button" data-admin-question="Donne-moi les coordonnées du prospect [nom].">Ses coordonnées</button>
        <button type="button" data-admin-question="Combien de demandes sont enregistrées ?">Un total de demandes</button>
    </div>

    @if ($answer)
        <section class="admin-assistant-result" aria-labelledby="admin-assistant-result-title">
            <div class="admin-assistant-result-heading">
                <div>
                    <p class="eyebrow">{{ $mode === 'assistant_ia' ? 'Réponse de l’assistant' : 'Recherche interne' }}</p>
                    <h2 id="admin-assistant-result-title">Résultat</h2>
                </div>
                @if ($externalProcessing)<span class="admin-ai-badge">Texte transmis à OpenAI</span>@else<span class="admin-local-badge">Données restées dans Émet</span>@endif
            </div>
            <div class="admin-assistant-answer">{{ $answer }}</div>
            @if ($sources !== [])
                <div class="admin-assistant-sources">
                    <h3>Dossiers consultés</h3>
                    @foreach ($sources as $source)
                        <a class="admin-assistant-source" href="{{ route('admin.leads.show', $source['id']) }}">
                            <span><strong>{{ $source['name'] }}</strong>@if($source['company'])<small>{{ $source['company'] }}</small>@endif</span>
                            <span class="admin-assistant-source-meta">{{ $source['status'] }}@if($source['created_at']) · {{ $source['created_at'] }}@endif <span aria-hidden="true">↗</span></span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</section>

<script nonce="{{ $cspNonce ?? '' }}">
    document.querySelectorAll('[data-admin-question]').forEach((button) => {
        button.addEventListener('click', () => {
            const field = document.querySelector('#admin-assistant-question');
            field.value = button.dataset.adminQuestion;
            field.focus();
        });
    });
</script>
@endsection
