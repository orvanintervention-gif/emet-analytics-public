@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-core.js') }}?v=20261125-lab-2" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab.js') }}?v=20261125-lab-2" defer></script>
@endpush

@section('content')
<main class="content-page lab-page" id="contenu">
    <section class="shell lab-demo-hero">
        <a class="inline-link lab-back" href="{{ route('lab.index') }}"><span aria-hidden="true">←</span> ÉMET Lab</a>
        <p class="eyebrow">ÉMET Lab · outil gratuit</p>
        <h1>Combien vous coûte votre administratif ?</h1>
        <p class="page-lead">Reprendre les demandes, faire les devis, tenir le planning : indiquez vos propres chiffres, le calcul se fait tout de suite. Aucune adresse e-mail n’est demandée et rien n’est enregistré.</p>
    </section>

    <section class="shell lab-split lab-calculator" data-lab-calculator>
        <div class="lab-panel" data-calculator-form role="group" aria-label="Vos chiffres">
            <h2 class="lab-panel-title">Vos chiffres, par semaine</h2>
            <p class="lab-hint">Les valeurs déjà remplies sont des exemples : remplacez-les par les vôtres.</p>
            <label>Demandes reçues (appels, messages, e-mails)<input name="requests_per_week" type="number" inputmode="numeric" min="0" max="2000" value="20"></label>
            <label>Minutes pour reprendre une demande (rappeler, noter, chiffrer)<input name="minutes_per_request" type="number" inputmode="numeric" min="0" max="600" value="10"></label>
            <label>Devis faits<input name="quotes_per_week" type="number" inputmode="numeric" min="0" max="2000" value="5"></label>
            <label>Minutes par devis<input name="minutes_per_quote" type="number" inputmode="numeric" min="0" max="600" value="25"></label>
            <label>Heures passées sur le planning et les changements<input name="planning_hours_per_week" type="number" inputmode="decimal" min="0" max="80" step="0.5" value="2"></label>
            <label>Ce que vous coûte une heure de ce travail (€)<input name="hourly_cost" type="number" inputmode="numeric" min="0" max="1000" value="30"></label>
            <p class="form-note">Pour le coût d’une heure : le salaire chargé de la personne qui le fait, ou ce que rapporterait votre propre heure sur le terrain.</p>
        </div>

        <div class="lab-panel lab-calculator-result" aria-live="polite">
            <h2 class="lab-panel-title">Ce que cela représente</h2>
            <p class="lab-calculator-big"><strong data-calc-monthly-hours>—</strong> heures par mois</p>
            <p class="lab-calculator-big"><strong data-calc-monthly-cost>—</strong> par mois, soit <strong data-calc-yearly-cost>—</strong> par an</p>
            <dl class="lab-quote-totals">
                <div><dt>Reprendre les demandes</dt><dd data-calc-requests>—</dd></div>
                <div><dt>Faire les devis</dt><dd data-calc-quotes>—</dd></div>
                <div><dt>Tenir le planning</dt><dd data-calc-planning>—</dd></div>
            </dl>
            <p class="form-note">Calcul : temps par semaine × 52 semaines ÷ 12 mois, multiplié par le coût d’une heure. C’est un ordre de grandeur, pas une promesse de gain : la part réellement évitable dépend de votre activité.</p>
            <div class="emet-cta">
                <a class="button button-gold" href="{{ route('lab.index') }}">Voir les démonstrations</a>
                @include('site.partials.booking-link', ['class' => 'button button-outline'])
                @include('site.partials.whatsapp-link')
            </div>
        </div>
    </section>
</main>
@endsection
