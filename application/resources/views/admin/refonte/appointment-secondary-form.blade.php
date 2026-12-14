<form class="gestion-secondary-form" method="POST" action="{{ route('admin.appointments.status', $appointment) }}">
    @csrf
    <p class="gestion-secondary-note" id="notification-rendez-vous-{{ $appointment->id }}">Le client sera prévenu par e-mail.</p>
    @foreach ($otherActions as $target)
        <button class="gestion-button gestion-button-neutral" type="submit" name="status" value="{{ $target }}" aria-describedby="notification-rendez-vous-{{ $appointment->id }}">
            {{ \App\Models\Appointment::STATUS_ACTIONS[$target].($labelSuffix ?? '') }}
            @if (! empty($contextName)) <span class="gestion-sr-only"> · {{ $contextName }}</span> @endif
        </button>
    @endforeach
</form>
