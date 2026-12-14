@php
    $allowed = $appointment->allowedStatusChanges();
    $started = $appointment->hasStarted();
    $allowed = $started ? [] : $allowed;
    $hasEmail = filled($lead->email);
    $canConfirm = $hasEmail && in_array('confirmed', $allowed, true);
    $otherActions = array_diff($allowed, ['confirmed']);
    $title = match ($appointment->status) {
        'pending' => $started ? 'Rendez-vous commencé ou passé' : ($canConfirm ? 'Rendez-vous à confirmer' : 'Rendez-vous à traiter'),
        'confirmed' => 'Rendez-vous confirmé',
        'declined' => 'Rendez-vous refusé',
        'cancelled' => 'Rendez-vous annulé',
        default => 'Rendez-vous',
    };
@endphp
<div class="gestion-next-content">
    <div>
        <h3>{{ $title }}</h3>
        <p>{{ ucfirst(\App\Support\ParisTime::longFormat($appointment->starts_at)) }} · {{ $appointment->duration_minutes }} min · {{ $appointment->modeLabel() }}</p>
        @if (filled($appointment->notes))
            <p class="gestion-next-notes">{{ $appointment->notes }}</p>
        @endif
    </div>
    @include('admin.refonte.appointment-badge')
</div>
@if ($canConfirm)
    <div class="gestion-next-actions">
        @include('admin.refonte.appointment-form', ['target' => 'confirmed', 'buttonClass' => 'gestion-button-primary', 'label' => 'Confirmer le rendez-vous'])
        <small>Déclenche l’e-mail de confirmation.</small>
    </div>
@else
    @if ($started && $appointment->status === 'confirmed')
        <p class="gestion-next-notes">Rendez-vous commencé ou passé.</p>
    @elseif (! $started && $appointment->status === 'pending' && $appointment->isDuringWeeklyClosure())
        <p class="gestion-next-notes">Pendant la fermeture hebdomadaire.</p>
    @endif

    @if ($allowed !== [] && ! $hasEmail)
        <p class="gestion-next-notes">{{ $appointment->status === 'pending'
            ? 'Adresse e-mail manquante : ajoutez-la avant de confirmer'
            : 'Adresse e-mail manquante : ajoutez-la avant de modifier ce rendez-vous' }}</p>
    @endif
@endif

@if ($hasEmail && $otherActions !== [])
    <details class="gestion-lead-rdv-actions" @if (!$canConfirm && $appointment->status === 'pending') open @endif>
        <summary>{{ $canConfirm ? 'Autres actions du rendez-vous' : 'Actions du rendez-vous' }}</summary>
        @include('admin.refonte.appointment-secondary-form', ['labelSuffix' => ' le rendez-vous'])
    </details>
@endif
@if ($appointment->status !== 'pending')
    <a class="gestion-text-link gestion-secondary-action" href="#historique-rendez-vous-{{ $appointment->id }}">Voir dans l’historique @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
@endif
