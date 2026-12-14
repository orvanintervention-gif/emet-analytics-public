
@php
    [$badgeText, $badgeClass] = match (true) {
        $appointment->status === 'pending' && $appointment->hasStarted() => ['Resté sans décision', 'neutral'],
        $appointment->status === 'pending' && $appointment->isDuringWeeklyClosure() => ['Hors horaires', 'warning'],
        $appointment->status === 'pending' => ['À confirmer', 'warning'],
        $appointment->status === 'confirmed' => ['Confirmé', 'positive'],
        $appointment->status === 'declined' => ['Refusé', 'neutral'],
        $appointment->status === 'cancelled' => ['Annulé', 'neutral'],
        default => ['Statut à vérifier', 'neutral'],
    };
@endphp
<span class="gestion-badge gestion-badge-{{ $badgeClass }}">{{ $badgeText }}</span>
