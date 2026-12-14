<div class="appointment-days">
    @foreach ($days as $day)
        <div class="appointment-day">
            <p class="appointment-day-label">{{ $day['label'] }}</p>
            <div class="appointment-slots">
                @foreach ($day['slots'] as $slot)
                    @if ($slot['available'] ?? true)
                        <label class="appointment-slot"><input type="radio" name="desired_at" value="{{ $slot['value'] }}" required @checked(old('desired_at') === $slot['value'])><span>{{ $slot['label'] }}</span></label>
                    @else
                        {{-- Créneau non proposé : grisé, non sélectionnable, sans valeur envoyée. --}}
                        <span class="appointment-slot is-unavailable" aria-disabled="true"><span>{{ $slot['label'] }}</span><small>Indisponible</small></span>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach
</div>
