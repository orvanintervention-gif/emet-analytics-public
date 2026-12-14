<section class="gestion-card" aria-labelledby="gestion-prospects">
    <div class="gestion-card-heading"><h2 id="gestion-prospects">Prospects reçus</h2><span>{{ $items->total() }} au total</span></div>
    @forelse ($items as $lead)
        <article class="gestion-inbox-item">
            <span class="gestion-square gestion-square-blue">@include('admin.refonte.icon', ['icon' => 'people'])</span>
            <div class="gestion-row-context">
                <h3><a href="{{ route('admin.leads.show', ['lead' => $lead, ...$leadLinkQuery]) }}">{{ $lead->name }}</a></h3>
                <p>{{ $lead->email ?: ($lead->phone ?: 'Coordonnées à compléter') }}</p>
                @if ($lead->email && $lead->phone)
                    <p>{{ $lead->phone }}</p>
                @endif
            </div>
            <div class="gestion-inbox-meta">
                <span class="gestion-badge gestion-badge-info">{{ $leadStatuses[$lead->status] ?? 'Statut à vérifier' }}</span>
                @include('admin.refonte.date', ['date' => $lead->created_at])
            </div>
        </article>
    @empty
        <p class="gestion-empty">Aucun prospect enregistré.</p>
    @endforelse
    @include('admin.refonte.pagination', ['paginator' => $items, 'paginationLabel' => 'Pages des prospects'])
</section>
