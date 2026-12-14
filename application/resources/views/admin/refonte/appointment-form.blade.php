
<form method="POST" data-admin-action action="{{ route('admin.appointments.status', $appointment) }}">
    @csrf
    <input type="hidden" name="status" value="{{ $target }}">
    <button class="gestion-button {{ $buttonClass ?? 'gestion-button-neutral' }}" type="submit">
        @if ($target === 'confirmed') @include('admin.refonte.icon', ['icon' => 'check']) @endif
        {{ $label }}
        @if (! empty($contextName)) <span class="gestion-sr-only"> · {{ $contextName }}</span> @endif
    </button>
</form>
