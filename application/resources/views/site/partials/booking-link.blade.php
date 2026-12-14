{{--
    Lien de prise de contact. Si la prise de rendez-vous publique est allumée (emet.public_booking_enabled),
    il mène à la page de rendez-vous ; sinon, à la demande de rappel en ligne existante.
    Paramètres : $class (classes du bouton), $demoSlug (facultatif).
--}}
@if (config('emet.public_booking_enabled'))
    <a class="{{ $class }}" href="{{ route('appointments.create', filled($demoSlug ?? null) ? ['demo' => $demoSlug] : []) }}" data-emet-cta="rendez-vous">Prendre rendez-vous</a>
@else
    <a class="{{ $class }}" href="{{ route('callback.create') }}" data-emet-cta="rappel">Être rappelé</a>
@endif
