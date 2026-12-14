
@extends('admin.refonte.layout')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Gestion ÉMET</a>
    @include('admin.refonte.icon', ['icon' => 'chevron'])
    <span>Rendez-vous</span>
@endsection

@section('content')
    <div class="gestion-heading">
        <div><h1>Rendez-vous</h1><p>Confirmez les demandes et retrouvez les créneaux déjà traités.</p></div>
        <a class="gestion-button gestion-button-neutral" href="{{ route('admin.section', ['section' => 'calendrier']) }}">Calendrier</a>
    </div>
    <nav class="gestion-tabs" aria-label="Affichage des rendez-vous">
        <a href="{{ route('admin.section', ['section' => 'rendez-vous']) }}" @if ($view === 'avenir') aria-current="page" @endif>À venir <span>{{ $upcomingCount }}</span></a>
        <a href="{{ route('admin.section', ['section' => 'rendez-vous', 'vue' => 'historique']) }}" @if ($view === 'historique') aria-current="page" @endif>Historique <span>{{ $historyCount }}</span></a>
    </nav>
    <section class="gestion-card gestion-meetings" aria-labelledby="agenda-heading">
        <div class="gestion-card-heading">
            <div><h2 id="agenda-heading">{{ $view === 'avenir' ? 'Prochains rendez-vous' : 'Historique des rendez-vous' }}</h2><p>{{ $view === 'avenir' ? 'Triés par date, du plus proche au plus lointain.' : 'Rendez-vous passés, refusés ou annulés.' }}</p></div>
        </div>
        @forelse ($appointments as $appointment)
            @include('admin.refonte.appointment-row')
        @empty
            <p class="gestion-empty">{{ $view === 'avenir' ? 'Aucun rendez-vous à venir.' : 'Aucun rendez-vous dans l’historique.' }}</p>
        @endforelse
    </section>
    @if ($view === 'avenir' && $recentHistory->isNotEmpty())
        <details class="gestion-card gestion-history-toggle">
            <summary>Rendez-vous passés, refusés ou annulés · {{ $recentHistory->count() }} sur cette page</summary>
            @foreach ($recentHistory as $appointment)
                @include('admin.refonte.appointment-row')
            @endforeach
        </details>
    @endif
    @include('admin.refonte.pagination', ['paginator' => $appointments, 'paginationLabel' => 'Pages des rendez-vous'])
@endsection
