<section class="gestion-card" aria-labelledby="gestion-demandes">
    <div class="gestion-card-heading"><h2 id="gestion-demandes">Demandes reçues</h2><span>{{ $items->total() }} au total</span></div>
    @forelse ($items as $item)
        @php
            $lead = $item->lead;
            $requestTitle = match ($item->request_type) {
                'assistant' => 'Demande par l’assistant',
                'callback' => 'Rappel demandé',
                'apercu' => 'Aperçu à vos couleurs',
                'custom' => 'Étude de projet',
                'estimate' => 'Estimation',
                'founder' => 'Édition Fondateur',
                'quote' => 'Analyse d’un devis',
                default => 'Demande de projet',
            };
        @endphp
        <article class="gestion-inbox-item">
            <span class="gestion-square gestion-square-blue">@include('admin.refonte.icon', ['icon' => $item->request_type === 'callback' ? 'phone' : 'inbox'])</span>
            <div class="gestion-row-context">
                <h3>{{ $lead?->name ?? 'Prospect indisponible' }}</h3>
                <p><strong>{{ $requestTitle }}</strong> · {{ \Illuminate\Support\Str::limit($item->description, 140) }}</p>
                <p><strong>Statut de la demande</strong> · {{ $leadStatuses[$item->status] ?? str_replace('_', ' ', $item->status) }}</p>
                @foreach ($item->documents as $document)
                    <a class="gestion-document-link" href="{{ route('admin.documents.download', $document) }}">{{ $document->original_name }}</a>
                @endforeach
            </div>
            <div class="gestion-inbox-meta">
                @include('admin.refonte.date', ['date' => $item->created_at])
                @if ($lead)
                    <a class="gestion-text-link" href="{{ route('admin.leads.show', ['lead' => $lead, ...$leadLinkQuery]) }}#demande-{{ $item->id }}">Ouvrir la demande<span class="gestion-sr-only"> · {{ $lead->name }}</span></a>
                @endif
            </div>
        </article>
    @empty
        <p class="gestion-empty">Aucune demande enregistrée.</p>
    @endforelse
    @include('admin.refonte.pagination', ['paginator' => $items, 'paginationLabel' => 'Pages des demandes'])
</section>
