
@extends('admin.refonte.layout')

@section('content')
    <div class="gestion-heading">
        <div><h1>Aujourd’hui</h1><p>Les demandes en cours et les actions à faire.</p></div>
        <time class="gestion-date-pill" datetime="{{ $today->toDateString() }}">
            @include('admin.refonte.icon', ['icon' => 'calendar'])
            {{ ucfirst($today->locale('fr')->isoFormat('dddd D MMMM')) }}
        </time>
    </div>

    <div class="gestion-summary">
        @foreach ([
            ['Rendez-vous à traiter', $appointments->total(), 'rendez-vous-a-traiter', 'calendar', 'gold'],
            ['Nouvelles demandes', $requests->total(), 'nouvelles-demandes', 'inbox', 'blue'],
            ['Tâches du jour et en retard', $tasks->total(), 'taches-du-jour', 'task', 'green'],
        ] as [$name, $count, $anchor, $icon, $tone])
            <a class="gestion-summary-card" href="#{{ $anchor }}">
                <span class="gestion-square gestion-square-{{ $tone }}">@include('admin.refonte.icon', ['icon' => $icon])</span>
                <span class="gestion-summary-copy"><span>{{ $name }}</span><strong>{{ $count }}</strong></span>
                @include('admin.refonte.icon', ['icon' => 'arrow'])
            </a>
        @endforeach
    </div>

    @if ($emailAttentionCount > 0)
        <p class="gestion-delivery-notice"><a class="gestion-text-link" href="{{ route('admin.section', ['section' => 'notifications']) }}">E-mails à vérifier · {{ $emailAttentionCount }} @include('admin.refonte.icon', ['icon' => 'arrow'])</a></p>
    @endif

    <div class="gestion-dashboard-grid">
        <section class="gestion-card gestion-priority-card" id="rendez-vous-a-traiter" aria-labelledby="rendez-vous-heading">
            <div class="gestion-card-heading">
                <div><h2 id="rendez-vous-heading">Rendez-vous à traiter</h2><p>Les créneaux les plus proches d’abord.</p></div>
                <a class="gestion-text-link" href="{{ route('admin.section', ['section' => 'rendez-vous']) }}">Voir l’agenda @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
            </div>
            @forelse ($appointments as $appointment)
                @php
                    $hasEmail = filled($appointment->lead?->email);
                    $canConfirm = $hasEmail && in_array('confirmed', $appointment->allowedStatusChanges(), true);
                @endphp
                <article class="gestion-appointment-item">
                    <time class="gestion-time-tile" datetime="{{ $appointment->starts_at->toIso8601String() }}" title="{{ \App\Support\ParisTime::format($appointment->starts_at, 'd/m/Y H:i') }}">
                        <span>{{ $appointment->starts_at->setTimezone('Europe/Paris')->locale('fr')->isoFormat('D MMM') }}</span>
                        <strong>{{ $appointment->starts_at->setTimezone('Europe/Paris')->format('H:i') }}</strong>
                    </time>
                    <div class="gestion-row-context">
                        <h3><a href="{{ route('admin.leads.show', ['lead' => $appointment->lead_id, 'rdv' => $appointment->id, ...$leadLinkQuery]) }}">{{ $appointment->lead?->name ?? 'Prospect indisponible' }}</a></h3>
                        <p>{{ ucfirst($appointment->modeLabel()) }} · {{ $appointment->duration_minutes }} min
                            @if (\App\Support\ParisTime::isRepeatedHour($appointment->starts_at))
                                · {{ \App\Support\ParisTime::format($appointment->starts_at, 'H:i') }}
                            @endif
                        </p>
                        @include('admin.refonte.appointment-badge')
                        @if (! $hasEmail)
                            <p>Adresse e-mail manquante : ajoutez-la avant de confirmer</p>
                        @endif
                    </div>
                    <div class="gestion-row-action">
                        @if ($canConfirm)
                            @include('admin.refonte.appointment-form', ['target' => 'confirmed', 'buttonClass' => 'gestion-button-primary', 'label' => 'Confirmer', 'contextName' => $appointment->lead?->name])
                        @else
                            <a class="gestion-button gestion-button-neutral" href="{{ route('admin.leads.show', ['lead' => $appointment->lead_id, 'rdv' => $appointment->id, ...$leadLinkQuery]) }}#prochaine-action">Traiter</a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="gestion-empty">Aucun rendez-vous en attente.</p>
            @endforelse
            @include('admin.refonte.pagination', ['paginator' => $appointments, 'paginationLabel' => 'Pages des rendez-vous à traiter'])
        </section>

        <section class="gestion-card gestion-requests-card" id="nouvelles-demandes" aria-labelledby="demandes-heading">
            <div class="gestion-card-heading">
                <h2 id="demandes-heading">Nouvelles demandes</h2>
                <a class="gestion-text-link" href="{{ route('admin.section', ['section' => 'demandes']) }}">Tout voir @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
            </div>
            @forelse ($requests as $request)
                <article class="gestion-compact-item">
                    <span class="gestion-square gestion-square-blue" aria-hidden="true">@include('admin.refonte.icon', ['icon' => $request->request_type === 'callback' ? 'phone' : 'inbox'])</span>
                    <div class="gestion-row-context">
                        <h3><a href="{{ route('admin.leads.show', ['lead' => $request->lead_id, ...$leadLinkQuery]) }}#demande-{{ $request->id }}">{{ $request->lead?->name ?? 'Prospect indisponible' }}</a></h3>
                        <p>{{ $request->request_type === 'callback' ? 'Demande de rappel' : \Illuminate\Support\Str::limit($request->description, 55) }}</p>
                    </div>
                    @php($callbackNumber = $request->request_type === 'callback' ? preg_replace('/[^+0-9]/', '', $request->lead?->phone ?? '') : '')
                    @if ($callbackNumber)
                        <a class="gestion-text-link" href="tel:{{ $callbackNumber }}">Rappeler<span class="gestion-sr-only"> · {{ $request->lead?->name }}</span> @include('admin.refonte.icon', ['icon' => 'phone'])</a>
                    @else
                        <a class="gestion-text-link" href="{{ route('admin.leads.show', ['lead' => $request->lead_id, ...$leadLinkQuery]) }}#demande-{{ $request->id }}">Ouvrir<span class="gestion-sr-only"> · {{ $request->lead?->name }}</span> @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
                    @endif
                </article>
            @empty
                <p class="gestion-empty">Aucune nouvelle demande.</p>
            @endforelse
            @include('admin.refonte.pagination', ['paginator' => $requests, 'paginationLabel' => 'Pages des nouvelles demandes'])
        </section>

        <section class="gestion-card gestion-tasks-card" id="taches-du-jour" aria-labelledby="taches-heading">
            <div class="gestion-card-heading"><h2 id="taches-heading">Tâches du jour et en retard</h2></div>
            @forelse ($tasks as $task)
                <article class="gestion-compact-item">
                    <span class="gestion-square gestion-square-green">@include('admin.refonte.icon', ['icon' => 'task'])</span>
                    <div class="gestion-row-context">
                        <h3>{{ $task->title }}</h3>
                        <p>
                            @if ($task->due_at->isPast())
                                <span class="gestion-overdue">En retard</span> · {{ \App\Support\ParisTime::format($task->due_at, 'd/m H:i') }}
                            @else
                                {{ \App\Support\ParisTime::format($task->due_at, 'H:i') }}
                            @endif
                            @if ($task->lead) · <a href="{{ route('admin.leads.show', ['lead' => $task->lead, ...$leadLinkQuery]) }}#tache-{{ $task->id }}">Fiche</a> @endif
                        </p>
                    </div>
                    <form method="POST" data-admin-action action="{{ route('admin.tasks.status', $task) }}">
                        @csrf
                        <input type="hidden" name="status" value="terminee">
                        <button class="gestion-button gestion-button-neutral" type="submit">Terminer<span class="gestion-sr-only"> · {{ $task->title }}</span></button>
                    </form>
                </article>
            @empty
                <p class="gestion-empty">Aucune tâche à échéance aujourd’hui.</p>
            @endforelse
            @include('admin.refonte.pagination', ['paginator' => $tasks, 'paginationLabel' => 'Pages des tâches du jour'])
        </section>
    </div>
@endsection
