@extends('layouts.site')

@section('content')
<main class="content-page" id="contenu">
    <section class="page-hero shell"><p class="eyebrow">Estimateur de projet</p><h1>Préparons les éléments à cadrer.</h1><p class="page-lead">Les choix servent à qualifier la demande. Le prix et le délai nécessitent une validation humaine et ne sont pas calculés sans règle tarifaire active.</p><aside class="callback-shortcut" aria-label="Demander un rappel plutôt que remplir cet estimateur"><div><strong>Vous préférez expliquer votre besoin à quelqu’un ?</strong><p>Prénom, nom, numéro et motif en quelques mots suffisent. La note est facultative ; nous vous rappelons dans la journée ouvrée. Une demande reçue hors horaires sera rappelée le prochain jour ouvré.</p></div><a class="button button-outline" href="{{ route('callback.create') }}">Demander un rappel <span aria-hidden="true">→</span></a></aside></section>
    <section class="section shell form-section">
        <form class="form-card request-form" method="POST" action="{{ route('requests.store', ['type' => 'estimate']) }}" data-estimator-form data-emet-form="estimate" data-preview-url="{{ route('estimates.preview') }}">
            @csrf
            <div class="honeypot" aria-hidden="true"><label>Ne pas remplir<input name="website" tabindex="-1" autocomplete="off"></label></div>
            @if ($errors->any())<div class="alert-error" role="alert"><strong>Vérifiez les champs signalés.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <h2>Votre projet</h2>
            <div class="form-grid">
                @foreach ($questions as $question)
                    @if ($question->input_type === 'multi')
                        <fieldset class="field-full module-options"><legend>{{ $question->label }}</legend><div class="module-grid">@foreach ($question->options ?? [] as $option)<label><input type="checkbox" name="estimate_answers[{{ $question->key }}][]" value="{{ $option }}" @checked(in_array($option, old('estimate_answers.'.$question->key, []), true))><span>{{ $option }}</span></label>@endforeach</div></fieldset>
                    @elseif ($question->input_type === 'text')
                        <label>{{ $question->label }}<input name="estimate_answers[{{ $question->key }}]" value="{{ old('estimate_answers.'.$question->key) }}" maxlength="180" @required($question->is_required)>@if ($question->help_text)<small>{{ $question->help_text }}</small>@endif</label>
                    @elseif ($question->input_type === 'textarea')
                        <label class="field-full">{{ $question->label }}<textarea name="estimate_answers[{{ $question->key }}]" rows="2" maxlength="1000" @required($question->is_required)>{{ old('estimate_answers.'.$question->key) }}</textarea>@if ($question->help_text)<small>{{ $question->help_text }}</small>@endif</label>
                    @else
                        <label>{{ $question->label }}<select name="estimate_answers[{{ $question->key }}]" @required($question->is_required)><option value="">Choisir</option>@foreach ($question->options ?? [] as $option)<option value="{{ $option }}" @selected(old('estimate_answers.'.$question->key) === $option)>{{ $option }}</option>@endforeach</select>@if ($question->help_text)<small>{{ $question->help_text }}</small>@endif</label>
                    @endif
                @endforeach
                <label>Nom<input name="name" value="{{ old('name') }}" required autocomplete="name" maxlength="120"></label>
                <label>Email<input name="email" value="{{ old('email') }}" required type="email" autocomplete="email" maxlength="254"></label>
                <label>Téléphone facultatif<input name="phone" value="{{ old('phone') }}" type="tel" maxlength="35"></label>
                <label>Votre structure<select name="profile" required><option value="">Choisir</option>@foreach (['Entreprise','Indépendant','Association'] as $profile)<option>{{ $profile }}</option>@endforeach</select></label>
                <label>Entreprise (si concerné)<input name="company_name" value="{{ old('company_name') }}" autocomplete="organization" maxlength="200"></label>
                <label class="field-full">Activité et contexte<textarea name="activity" rows="2" maxlength="180"></textarea></label>
                <label class="field-full">Qu’aimeriez-vous rendre possible ?<textarea name="description" rows="5" minlength="20" maxlength="5000" required>{{ old('description') }}</textarea></label>
                <label>Quand souhaitez-vous avancer ?<select name="timing"><option>À discuter</option><option>Dans les prochaines semaines</option><option>Dans les prochains mois</option></select></label>
                <label>Budget indicatif facultatif<input name="budget" maxlength="120"></label>
            </div>
            <section class="estimate-rule estimate-rule-wide" data-estimator-result aria-live="polite" aria-atomic="true"><span class="validation-mark" aria-hidden="true">i</span><p>Choisissez les éléments du projet pour afficher son niveau de complexité indicatif.</p></section>
            <div class="estimate-rule estimate-rule-wide"><span class="validation-mark">✓</span><p>Le résultat est indicatif, sans valeur de devis. ÉMET vérifie le périmètre avant tout prix ou délai définitif.</p></div>
            <p class="form-note">En envoyant cette demande, vous demandez à ÉMET de l’étudier et de vous répondre. <a href="{{ route('pages.privacy') }}">Voir la politique de confidentialité</a>.</p>
            <button class="button button-gold form-submit" type="submit">Transmettre cette estimation à étudier</button>
        </form>
    </section>
</main>
@endsection
