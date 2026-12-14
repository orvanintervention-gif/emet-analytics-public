{{--
    Écran « Agenda de l'équipe » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (src/kernel/scheduler.ts, SCHEDULER_APPOINTMENT_CREATE) : l'agenda INTERNE de
    l'équipe, saisi par l'entreprise. Ce n'est pas une prise de rendez-vous en ligne. Aucune balise <form>.
    Aucun créneau le vendredi après-midi ni le samedi.
--}}
@php
    $days = ['lundi' => 'Lundi', 'mardi' => 'Mardi', 'mercredi' => 'Mercredi', 'jeudi' => 'Jeudi', 'vendredi' => 'Vendredi'];
    $existing = [
        ['day' => 'lundi', 'time' => '9 h', 'title' => 'Point d’équipe', 'who' => 'Équipe A, Équipe B', 'status' => 'Confirmé'],
        ['day' => 'mercredi', 'time' => '14 h', 'title' => 'Entretien annuel exemple', 'who' => 'Équipe B', 'status' => 'Confirmé'],
    ];
    $slots = ['mardi|10 h' => 'Mardi, 10 h', 'jeudi|9 h' => 'Jeudi, 9 h', 'vendredi|10 h' => 'Vendredi, 10 h'];
@endphp
<div class="lab-screen" data-lab-screen="agenda-equipe">
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'agenda'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Agenda interne · semaine exemple</p>
                    <h4 class="ls-title">Agenda de l’équipe</h4>
                </div>
            </header>

            <div class="ls-inline ls-add">
                <input type="text" maxlength="60" value="Visite chez Client exemple" aria-label="Objet du rendez-vous" data-ag-title autocomplete="off">
                <select aria-label="Jour et heure" data-ag-slot>
                    @foreach ($slots as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <button class="ls-button ls-button-gold" type="button" data-ag-add>Ajouter à l’agenda</button>
            </div>

            <div class="ls-week" data-ag-week>
                @foreach ($days as $key => $label)
                    <section class="ls-day" data-ag-day="{{ $key }}" aria-label="{{ $label }}">
                        <h5>{{ $label }}</h5>
                        @foreach ($existing as $event)
                            @if ($event['day'] === $key)
                                <div class="ls-event">
                                    <span class="ls-event-time">{{ $event['time'] }}</span>
                                    <strong>{{ $event['title'] }}</strong>
                                    <span>{{ $event['who'] }}</span>
                                    <span class="ls-badge is-positive">{{ $event['status'] }}</span>
                                </div>
                            @endif
                        @endforeach
                    </section>
                @endforeach
            </div>
            <p class="ls-message" data-ag-message role="status" aria-live="polite"></p>
            <p class="ls-note">Agenda interne : les rendez-vous sont saisis par l’entreprise, pour son équipe.</p>
        </div>
    </div>
</div>
