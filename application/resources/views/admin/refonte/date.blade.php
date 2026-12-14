@if ($date)
    <time datetime="{{ $date->toIso8601String() }}">{{ $date->format('d/m/Y à H:i') }}</time>
@else
    <span>Date non renseignée</span>
@endif
