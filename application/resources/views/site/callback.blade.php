@extends('layouts.site')

@section('content')
<main class="content-page" id="contenu">
    <section class="page-hero shell">
        <p class="eyebrow">Un premier échange, simplement</p>
        <h1>{{ ($demoRequested ?? false) ? 'Votre démo de 20 minutes.' : 'On vous rappelle.' }}</h1>
        @if ($demoRequested ?? false)<p class="notice-soft" role="status">Démonstration de 20 minutes, en visio ou par téléphone : laissez votre numéro, nous vous rappelons pour fixer le créneau.</p>@endif
        <p class="page-lead">Pas besoin de tout préparer ni de remplir une longue demande. Laissez votre prénom, votre nom, votre numéro et le motif en quelques mots. Vous pouvez ajouter une note si elle peut nous aider. Nous vous rappelons dans la journée ouvrée ; une demande reçue en dehors des horaires indiqués est rappelée le prochain jour ouvré.</p>
        <p class="callback-hours">Lundi à jeudi, 10 h–18 h · vendredi, 8 h–12 h. Une demande reçue en dehors de ces horaires est rappelée le prochain jour ouvré.</p>
        <p class="callback-hours">Vous préférez être recontacté par e-mail, sans laisser de numéro ? <a class="inline-link" href="{{ route('requests.create.founder') }}">Décrivez votre besoin par écrit</a>. Une demande de démonstration peut aussi y être indiquée.</p>
        @if (filled($phone))
            <a class="button button-outline" href="tel:{{ preg_replace('/[^+0-9]/', '', $phone) }}">Appeler {{ $phone }}</a>
        @endif
    </section>
    <section class="section shell form-section callback-form-section">
        <form class="form-card request-form" method="POST" action="{{ route('callback.store') }}" data-emet-form="callback">
            @csrf
            <div class="honeypot" aria-hidden="true"><label>Ne pas remplir<input name="website" tabindex="-1" autocomplete="off"></label></div>
            @if ($errors->any())<div class="alert-error" role="alert"><strong>Vérifiez les champs signalés.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div class="form-grid callback-form-grid">
                <label>Prénom<input name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required maxlength="100"></label>
                <label>Nom<input name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required maxlength="120"></label>
                <label class="field-full">Numéro à rappeler<input name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" required maxlength="35"></label>
                <label class="field-full">Motif <span class="form-optional">(quelques mots suffisent)</span><textarea name="reason" rows="2" required minlength="3" maxlength="1000" placeholder="Ex. : demander une démonstration de l’Édition Fondateur, parler d’un projet sur mesure ou poser une question.">{{ old('reason', ($demoRequested ?? false) ? 'Je souhaite une démonstration de l’Édition Fondateur.' : '') }}</textarea></label>
                <label class="field-full"><span>Une précision utile <span class="form-optional">(facultatif)</span></span><textarea name="note" rows="2" maxlength="1000" placeholder="Un détail ou une préférence pour notre échange.">{{ old('note') }}</textarea></label>
            </div>
            @if ($demoRequested ?? false)<input type="hidden" name="demo" value="1">@endif
            @include('site.partials.source-field')
            <p class="form-note">En envoyant ce formulaire, vous demandez à ÉMET de vous rappeler au numéro indiqué. <a href="{{ route('pages.privacy') }}">Voir la politique de confidentialité</a>.</p>
            <button class="button button-gold form-submit" type="submit">Me faire rappeler</button>
        </form>
    </section>
</main>
@endsection
