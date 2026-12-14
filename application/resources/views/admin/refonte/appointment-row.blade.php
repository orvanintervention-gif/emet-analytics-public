@php
    $local = $appointment->starts_at->setTimezone('Europe/Paris')->locale('fr');
    $allowed = $appointment->allowedStatusChanges();
    $hasEmail = filled($appointment->lead?->email);
    $canConfirm = $hasEmail && in_array('confirmed', $allowed, true);
    $otherActions = array_diff($allowed, ['confirmed']);
@endphp
<article class="gestion-meeting-list-row" id="rendez-vous-{{ $appointment->id }}">
    <time datetime="{{ $appointment->starts_at->toIso8601String() }}">
        <strong>{{ ucfirst($local->isoFormat('dddd')) }}</strong>
        <small>{{ \App\Support\ParisTime::format($appointment->starts_at, 'd/m/Y H:i') }} · {{ $appointment->duration_minutes }} min</small>
    </time>
    <div class="gestion-row-context">
        <h3><a href="{{ route('admin.leads.show', ['lead' => $appointment->lead_id, 'rdv' => $appointment->id, ...$leadLinkQuery]) }}">{{ $appointment->lead?->name ?? 'Prospect indisponible' }}</a></h3>
        <p>{{ ucfirst($appointment->modeLabel()) }}{{ $appointment->lead?->company ? ' · '.$appointment->lead->company->name : '' }}</p>
        @if ($appointment->serviceZone || filled($appointment->location))
            <p>{{ $appointment->serviceZone?->name ?? $appointment->location }}</p>
        @endif
    </div>
    <div class="gestion-meeting-status">
        @include('admin.refonte.appointment-badge')
        @if ($appointment->isDuringWeeklyClosure() && $allowed !== [])
            <small>Pendant la fermeture du vendredi 14 h au samedi soir.</small>
        @elseif ($appointment->hasStarted())
            <small>Rendez-vous commencé ou passé</small>
        @elseif ($allowed === [])
            <small>Statut définitif</small>
        @endif
        @if ($allowed !== [] && ! $hasEmail)
            <small>{{ $appointment->status === 'pending'
                ? 'Adresse e-mail manquante : ajoutez-la avant de confirmer'
                : 'Adresse e-mail manquante : ajoutez-la avant de modifier ce rendez-vous' }}</small>
        @endif
    </div>
    <div class="gestion-meeting-actions">
        @if ($canConfirm)
            @include('admin.refonte.appointment-form', ['target' => 'confirmed', 'buttonClass' => 'gestion-button-primary', 'label' => 'Confirmer', 'contextName' => $appointment->lead?->name])
        @endif
        @if ($hasEmail && $otherActions !== [])
            <details class="gestion-actions">
                <summary>Actions<span class="gestion-sr-only"> · {{ $appointment->lead?->name }}</span>@include('admin.refonte.icon', ['icon' => 'chevron'])</summary>
                @include('admin.refonte.appointment-secondary-form', ['contextName' => $appointment->lead?->name])
            </details>
        @endif
    </div>
</article>
