@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/appointment.js') }}?v=20261125-rdv-1" defer></script>
@endpush

@section('content')
@php
    $hasAnySlot = collect($daysByChannel)->contains(fn (array $channelDays): bool => $channelDays !== []);
    $channels = array_keys($daysByChannel);
    $phoneOnly = $channels === ['phone'];
@endphp
<main class="content-page" id="contenu">
    <section class="page-hero shell">
        <p class="eyebrow">Rendez-vous de {{ $durationMinutes }} minutes · {{ $phoneOnly ? 'par téléphone' : 'en visioconférence ou par téléphone' }}</p>
        <h1>Choisissez votre créneau.</h1>
        <p class="page-lead">Nous regardons ensemble votre façon de travailler et ce qu’une application pourrait simplifier. Vous repartez avec une idée claire du périmètre et du prix, sans engagement.</p>
        <div class="emet-cta">@include('site.partials.whatsapp-link')</div>
        @if ($demo)
            <p class="appointment-demo-note">Vous venez de la démonstration « {{ $demo['title'] }} » : nous pourrons partir de celle-ci.</p>
        @endif
    </section>

    <section class="section shell form-section appointment-section">
        <form class="form-card request-form appointment-form" method="POST" action="{{ route('appointments.store') }}" data-emet-form="appointment">
            @csrf
            <div class="honeypot" aria-hidden="true"><label>Ne pas remplir<input name="website" tabindex="-1" autocomplete="off"></label></div>
            <input type="hidden" name="duration_minutes" value="{{ $durationMinutes }}">
            @if ($demo)<input type="hidden" name="offer_slug" value="lab-{{ $demo['slug'] }}">@endif
            @if ($errors->any())<div class="alert-error" role="alert"><strong>Vérifiez les champs signalés.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

            @if ($phoneOnly)
                {{-- Par téléphone seulement : pas de choix à faire ; nous appelons au numéro indiqué. --}}
                <input type="hidden" name="appointment_type" value="phone">
                <p class="appointment-mode-note"><strong>Un appel de {{ $durationMinutes }} minutes.</strong> Nous vous appelons au numéro que vous indiquez.</p>
            @else
                <fieldset class="appointment-fieldset">
                    <legend>1. Comment préférez-vous échanger ?</legend>
                    <div class="appointment-choices">
                        <label class="appointment-choice"><input type="radio" name="appointment_type" value="remote" @checked(old('appointment_type', 'remote') === 'remote')><span>En visioconférence<small>Vous recevez le lien par e-mail.</small></span></label>
                        <label class="appointment-choice"><input type="radio" name="appointment_type" value="phone" @checked(old('appointment_type') === 'phone')><span>Par téléphone<small>Nous vous appelons au numéro indiqué.</small></span></label>
                    </div>
                </fieldset>
            @endif

            <fieldset class="appointment-fieldset">
                <legend>{{ $phoneOnly ? '1.' : '2.' }} Choisissez un créneau</legend>
                @if (! $hasAnySlot)
                    <p class="form-note">Aucun créneau n’est ouvert pour le moment. Écrivez-nous à <a href="mailto:{{ $siteSettings['contact_email'] }}">{{ $siteSettings['contact_email'] }}</a> : nous vous proposerons un moment.</p>
                @elseif ($sameSlotsForAllChannels)
                    @include('site.partials.appointment-slots', ['days' => reset($daysByChannel)])
                @else
                    {{-- Horaires différents selon le mode : chaque liste est propre à son mode, et le serveur revérifie le couple « mode + créneau ». --}}
                    @foreach ($daysByChannel as $channel => $channelDays)
                        <div class="appointment-channel-slots" data-appointment-channel="{{ $channel }}">
                            <p class="appointment-channel-title">{{ $channel === 'remote' ? 'Créneaux en visioconférence' : 'Créneaux par téléphone' }}</p>
                            @if ($channelDays === [])
                                <p class="form-note">Aucun créneau n’est ouvert pour ce mode pour le moment.</p>
                            @else
                                @include('site.partials.appointment-slots', ['days' => $channelDays])
                            @endif
                        </div>
                    @endforeach
                @endif
                @if ($hasAnySlot)
                    <p class="form-note">Heure de Paris. Le créneau est confirmé par e-mail ; s’il n’est plus libre, nous vous en proposons un autre.</p>
                @endif
            </fieldset>

            <fieldset class="appointment-fieldset">
                <legend>{{ $phoneOnly ? '2.' : '3.' }} Vos coordonnées</legend>
                <div class="form-grid">
                    <label>Nom et prénom<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
                    <label>Entreprise <span class="form-optional">(facultatif)</span><input name="company_name" value="{{ old('company_name') }}" autocomplete="organization" maxlength="200"></label>
                    <label>E-mail<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254"></label>
                    <label>Téléphone @if ($phoneOnly)<span class="form-optional">(pour vous appeler)</span>@else<span class="form-optional">(obligatoire pour un appel)</span>@endif<input name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="35" @if ($phoneOnly) required @endif></label>
                    <label class="field-full">Ce que vous aimeriez simplifier <span class="form-optional">(facultatif)</span><textarea name="notes" rows="3" maxlength="2000" placeholder="Quelques mots suffisent : vos demandes, vos devis, votre planning…">{{ old('notes') }}</textarea></label>
                </div>
            </fieldset>

            <p class="form-note">Vos coordonnées servent uniquement à organiser ce rendez-vous. Aucun paiement n’est demandé. <a href="{{ route('pages.privacy') }}">Voir la politique de confidentialité</a>.</p>
            <button class="button button-gold form-submit" type="submit" @disabled(! $hasAnySlot)>Demander ce rendez-vous</button>
        </form>
    </section>
</main>
@endsection
