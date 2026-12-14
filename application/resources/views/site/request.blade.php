@extends('layouts.site')

@section('content')
@php($isQuote = $type === 'quote')
@php($isFounder = $type === 'founder')
@php($isCustom = $type === 'custom')
<main class="content-page" id="contenu">
    <section class="page-hero shell">
        <p class="eyebrow">{{ match ($type) { 'founder' => 'Application ÉMET · demande de préparation', 'custom' => 'Application métier · demande de chiffrage', 'environment' => 'Environnement IA professionnel', 'other' => 'Autre projet numérique', 'idea' => 'Projet inédit ou idée à clarifier', 'quote' => 'Second avis', default => 'Parler de mon projet' } }}</p>
        <h1>{{ $title }}</h1>
        <p class="page-lead">{{ $description }}</p>
        @if ($isFounder)<p class="notice-soft">L’Édition Fondateur adapte en marque blanche l’interface chat de Martha : votre identité, une IA et trois fonctions métier essentielles définies avec vous. <strong>{{ $founderPricing['current']['price_label'] }} € — {{ $founderPricing['current']['state_label'] }}</strong> ({{ $founderPricing['current']['period_label'] }}). TVA non applicable, art. 293 B du CGI (franchise en base). <a href="{{ route('offers.founder') }}#calendrier-tarifaire">Voir le calendrier des tarifs</a>. Votre demande est gratuite et ne constitue pas une commande ; le périmètre et les conditions sont confirmés par écrit.</p>@endif
        @if ($isQuote)
            <p class="notice-soft">La comparaison porte sur le périmètre, les comptes, la propriété, les garanties, les délais et les exclusions. Aucun prix inférieur ni aucune économie ne sont promis automatiquement.</p>
        @endif
        <aside class="callback-shortcut" aria-label="Demander un rappel plutôt que remplir ce formulaire">
            <div><strong>Vous préférez en parler plutôt que tout remplir ?</strong><p>Prénom, nom, numéro et motif en quelques mots suffisent. La note est facultative ; nous vous rappelons dans la journée ouvrée. Une demande reçue hors horaires sera rappelée le prochain jour ouvré.</p></div>
            <a class="button button-outline" href="{{ route('callback.create') }}">Demander un rappel <span aria-hidden="true">→</span></a>
        </aside>
    </section>

    <section class="section shell form-section">
        <form class="form-card request-form" method="POST" enctype="multipart/form-data" action="{{ $isQuote ? route('quotes.store') : route('requests.store', ['type' => $type]) }}" data-emet-form="{{ $isQuote ? 'quote' : $type }}" @if ($isQuote) data-request-wizard @endif>
            @csrf
            <div class="honeypot" aria-hidden="true"><label>Ne pas remplir<input name="website" tabindex="-1" autocomplete="off"></label></div>

            @if ($errors->any())
                <div class="alert-error" role="alert">
                    <strong>Vérifiez les champs signalés.</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @if ($isQuote)
                <div class="request-wizard-progress" data-wizard-progress hidden>
                    <p data-wizard-progress-label role="status" aria-live="polite">Étape 1 sur 4</p>
                    <ol class="request-wizard-steps" aria-label="Étapes de comparaison du devis">
                        <li data-wizard-indicator aria-current="step">Contact</li>
                        <li data-wizard-indicator>Devis</li>
                        <li data-wizard-indicator>Objectif</li>
                        <li data-wizard-indicator>Vérification</li>
                    </ol>
                    <div class="request-wizard-track" role="progressbar" aria-label="Progression du formulaire" aria-valuemin="1" aria-valuemax="4" aria-valuenow="1" data-wizard-progressbar>
                        <span data-wizard-progress-fill></span>
                    </div>
                </div>

                <fieldset class="form-grid request-step" data-request-step @if ($errors->hasAny(['name', 'email', 'profile', 'company_name'])) data-wizard-server-error @endif>
                    <legend>1. Vos coordonnées</legend>
                    <label>Votre nom<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
                    <label>Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254"></label>
                    <label>Téléphone facultatif<input name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel" maxlength="35"></label>
                    <label>Votre structure<select name="profile" required><option value="">Choisir</option>@foreach (['Entreprise','Indépendant','Association'] as $profile)<option value="{{ $profile }}" @selected(old('profile') === $profile)>{{ $profile }}</option>@endforeach</select></label>
                    <label class="field-full">Entreprise (si concerné)<input name="company_name" value="{{ old('company_name') }}" maxlength="200" autocomplete="organization"></label>
                    <label class="field-full">Activité facultative<input name="activity" value="{{ old('activity') }}" maxlength="180"></label>
                </fieldset>

                <fieldset class="form-grid request-step" data-request-step @if ($errors->hasAny(['provider', 'quote_date', 'quoted_amount', 'quote_file', 'description', 'quote_transmission_consent'])) data-wizard-server-error @endif>
                    <legend>2. Le devis reçu</legend>
                    <label>Prestataire indiqué sur le devis<input name="provider" value="{{ old('provider') }}" maxlength="160"></label>
                    <label>Date du devis<input name="quote_date" value="{{ old('quote_date') }}" type="date" max="{{ now()->format('Y-m-d') }}"></label>
                    <label>Montant indiqué (facultatif)<input name="quoted_amount" value="{{ old('quoted_amount') }}" type="number" min="0" step="0.01"></label>
                    <label>Devis (PDF ou image, facultatif)<input name="quote_file" type="file" accept=".pdf,.png,.jpg,.jpeg,.webp,application/pdf,image/png,image/jpeg,image/webp"><small>Maximum 10 Mo. Le fichier sera conservé dans un espace privé.</small></label>
                    <label class="field-full">Périmètre ou éléments à examiner<textarea name="description" rows="5" minlength="20" maxlength="5000" required placeholder="Décrivez les travaux prévus, les fonctions, délais ou exclusions indiqués dans le devis.">{{ old('description') }}</textarea></label>
                    <label class="consent-label field-full"><input type="checkbox" name="quote_transmission_consent" value="1" required @checked(old('quote_transmission_consent'))><span>J’autorise ÉMET à consulter le devis joint et les éléments de périmètre transmis pour étudier cette demande.</span></label>
                </fieldset>

                <fieldset class="form-grid request-step" data-request-step @if ($errors->hasAny(['objective'])) data-wizard-server-error @endif>
                    <legend>3. Ce que vous souhaitez obtenir</legend>
                    <label class="field-full">Votre objectif<select name="objective" required>
                        <option value="">Choisir un objectif</option>
                        <option value="second_avis" @selected(old('objective') === 'second_avis')>Obtenir un second avis</option>
                        <option value="perimetre" @selected(old('objective') === 'perimetre')>Comprendre le périmètre</option>
                        <option value="amelioration" @selected(old('objective') === 'amelioration')>Étudier des améliorations</option>
                        <option value="budget" @selected(old('objective') === 'budget')>Étudier le budget</option>
                    </select></label>
                    <p class="field-full form-note">ÉMET compare d’abord les éléments transmis. Une remise, une équivalence de périmètre ou un prix inférieur ne sont jamais garantis automatiquement.</p>
                </fieldset>

                <fieldset class="request-step request-review" data-request-step>
                    <legend>4. Vérifier avant l’envoi</legend>
                    <p class="form-note">Votre demande sera enregistrée comme « devis à analyser ». ÉMET étudiera le périmètre avant de proposer une suite.</p>
                    <dl class="request-review-summary" data-quote-summary aria-live="polite"></dl>
                    <p class="form-note">En envoyant cette demande, vous demandez à ÉMET de l’étudier et de vous répondre. <a href="{{ route('pages.privacy') }}">Voir la politique de confidentialité</a>.</p>
                    <p class="form-note">Les demandes peuvent être envoyées à tout moment. Elles sont traitées pendant les jours ouvrés. Une demande de devis ne constitue pas une commande confirmée.</p>
                    <button class="button button-gold form-submit" type="submit" data-wizard-submit>Transmettre le devis à étudier</button>
                </fieldset>

                <div class="request-wizard-controls" data-wizard-controls hidden>
                    <button class="button button-outline" type="button" data-wizard-back>Étape précédente</button>
                    <span data-wizard-state role="status" aria-live="polite">Étape 1 sur 4</span>
                    <button class="button button-gold" type="button" data-wizard-next>Continuer</button>
                </div>
            @elseif ($isFounder)
                <div class="form-grid">
                    <input type="hidden" name="solution_type" value="Application ÉMET — Édition Fondateur">
                    <label>Votre nom<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
                    <label>Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254"></label>
                    <label>Téléphone facultatif<input name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel" maxlength="35"></label>
                    <label>Votre structure<select name="profile" required><option value="">Choisir</option>@foreach (['Entreprise','Indépendant','Association'] as $profile)<option value="{{ $profile }}" @selected(old('profile') === $profile)>{{ $profile }}</option>@endforeach</select></label>
                    <label class="field-full">Nom de votre activité ou organisation<input name="company_name" value="{{ old('company_name') }}" maxlength="200" autocomplete="organization" required></label>
                    <label class="field-full">Quel travail voulez-vous simplifier, et quel résultat attendez-vous ?<textarea name="description" rows="5" minlength="20" maxlength="5000" required placeholder="Exemple : suivre les interventions, retrouver les documents et préparer les comptes rendus sans ressaisie.">{{ old('description') }}</textarea></label>
                    <details class="field-full request-optional-details" @if ($errors->hasAny(['features', 'activity', 'application_name', 'brand_colors', 'users_context', 'problem', 'routine_description', 'integration', 'hosting_mode', 'import_description', 'workflow', 'timing', 'preference'])) open @endif>
                        <summary>Ajouter des précisions sur l’application (facultatif)</summary>
                        <p class="form-note">Ces familles nous aident à comprendre votre besoin. Les fonctions, le nombre d’accès, l’hébergement et les connexions seront adaptés à votre activité et confirmés dans la proposition.</p>
                        <div class="form-grid">
                            <label>Votre activité<input name="activity" value="{{ old('activity') }}" maxlength="180"></label>
                            <label>Nom envisagé pour l’application<input name="application_name" value="{{ old('application_name') }}" maxlength="120"></label>
                            <fieldset class="field-full module-choice-fieldset">
                                <legend>Quelles familles aideront à définir vos trois fonctions ?</legend>
                                <p class="form-note">Choisissez jusqu’à trois repères. Une famille peut couvrir plusieurs besoins : nous définissons avec vous les trois fonctions essentielles, puis adaptons leurs étapes, leurs données et leurs règles à votre activité. Le tableau de bord, les comptes, les droits et l’interface chat appartiennent au socle.</p>
                                <div class="founder-module-options">
                                    @foreach (['Clients / CRM','Prospects / pipeline','Projets et tâches','Planning','Documents','Catalogue et offres','Commandes et suivi','Support','Missions et interventions','Équipe et prestataires'] as $module)
                                        <label class="check-card"><input type="checkbox" name="features[]" value="{{ $module }}" @checked(in_array($module, old('features', []), true))><span>{{ $module }}</span></label>
                                    @endforeach
                                </div>
                            </fieldset>
                            <label class="field-full">Qui utilisera l’application ?<textarea name="users_context" rows="3" maxlength="2000" placeholder="Équipe, rôles, volume d’accès envisagé…">{{ old('users_context') }}</textarea></label>
                            <label>Couleurs ou identité souhaitées<input name="brand_colors" value="{{ old('brand_colors') }}" maxlength="160"></label>
                            <label>Outils à connecter, s’il y en a<input name="integration" value="{{ old('integration') }}" maxlength="180"></label>
                            <label class="field-full">Routines ou automatismes souhaités<textarea name="routine_description" rows="3" maxlength="1000">{{ old('routine_description') }}</textarea></label>
                            <label>Hébergement à étudier<select name="hosting_mode"><option value="">À discuter</option><option value="autonome" @selected(old('hosting_mode') === 'autonome')>Sur vos comptes</option><option value="gere" @selected(old('hosting_mode') === 'gere')>Géré par ÉMET</option></select></label>
                            <label>Quand souhaitez-vous avancer ?<select name="timing"><option value="À discuter">À discuter</option><option>Dans les prochaines semaines</option><option>Dans les prochains mois</option><option>Je me renseigne pour le moment</option></select></label>
                            <label>Préférence de contact<select name="preference"><option value="À discuter">À discuter</option><option>Appel</option><option>Email</option><option>Visioconférence</option><option>Déplacement en PACA</option></select></label>
                            <label class="field-full">Données existantes à reprendre<textarea name="import_description" rows="3" maxlength="1200" placeholder="Décrivez la source et le format, sans transmettre de données pour le moment.">{{ old('import_description') }}</textarea></label>
                            <label class="field-full">Autres contraintes ou précisions<textarea name="workflow" rows="3" maxlength="2000">{{ old('workflow') }}</textarea></label>
                        </div>
                    </details>
                </div>
                @include('site.partials.source-field')
                <p class="form-note">En envoyant cette demande, vous demandez à ÉMET de l’étudier et de vous répondre. <a href="{{ route('pages.privacy') }}">Voir la politique de confidentialité</a>.</p>
                <p class="form-note">Cette transmission prépare une proposition ; aucun paiement n’est demandé et aucune commande n’est confirmée en ligne.</p>
                <button class="button button-gold form-submit" type="submit">Demander une proposition</button>
            @else
                <div class="form-grid">
                    @if ($type !== 'project' && $type !== 'idea')<input type="hidden" name="solution_type" value="{{ match ($type) { 'custom' => 'Application métier sur mesure', 'environment' => 'Environnement IA professionnel', 'other' => 'Autre projet numérique', default => 'Projet numérique' } }}">@endif
                    @if ($isCustom)
                        <fieldset class="field-full module-choice-fieldset"><legend>Familles fonctionnelles concernées (facultatif)</legend><div class="founder-module-options">
                            @foreach (['Clients et commerce','Projets et opérations','Documents et connaissance','Communications','Marketing et acquisition','Finance et gestion administrative','Achats, stock et logistique','Équipe et ressources humaines','Production, qualité et maintenance','Support et service client','E-commerce et espaces externes','Pilotage et reporting','Données et migrations','IA intégrée','Automatisation et workflows','Connexions et intégrations','Exécution numérique avancée','Sécurité et administration','Plusieurs sociétés, activités ou marques'] as $family)
                                <label class="check-card"><input type="checkbox" name="features[]" value="{{ $family }}" @checked(in_array($family, old('features', []), true))><span>{{ $family }}</span></label>
                            @endforeach
                        </div></fieldset>
                    @endif
                    <label>Votre nom<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
                    <label>Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254"></label>
                    <label>Téléphone facultatif<input name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel" maxlength="35"></label>
                    <label>Votre structure<select name="profile" required><option value="">Choisir</option>@foreach (['Entreprise','Indépendant','Association'] as $profile)<option value="{{ $profile }}" @selected(old('profile') === $profile)>{{ $profile }}</option>@endforeach</select></label>
                    <label class="field-full">Entreprise (si concerné)<input name="company_name" value="{{ old('company_name') }}" maxlength="200" autocomplete="organization"></label>
                    <label class="field-full">Activité facultative<input name="activity" value="{{ old('activity') }}" maxlength="180"></label>
                    @if (in_array($type, ['project', 'idea'], true))<label>Type de solution envisagé (facultatif)<input name="solution_type" value="{{ old('solution_type') }}" maxlength="140" placeholder="Site, application, outil, ou à définir"></label>@endif
                    <label>Quand souhaitez-vous avancer ?<select name="timing"><option value="À discuter">À discuter</option><option>Dans les prochaines semaines</option><option>Dans les prochains mois</option><option>Je me renseigne pour le moment</option></select></label>
                    <label>Budget indicatif facultatif<input name="budget" value="{{ old('budget') }}" maxlength="120" placeholder="Je préfère en discuter"></label>
                    <label>Préférence de contact<select name="preference"><option value="À discuter">À discuter</option><option>Appel</option><option>Email</option><option>Visioconférence</option><option>Déplacement en PACA</option></select></label>
                    <label class="field-full">{{ $isCustom ? 'Quel travail ou processus souhaitez-vous améliorer ?' : ($type === 'environment' ? 'Quels usages IA souhaitez-vous étudier ?' : 'Quel problème souhaitez-vous résoudre ?') }} (obligatoire)<textarea name="problem" rows="3" maxlength="3000" required>{{ old('problem') }}</textarea></label>
                    <label class="field-full">Qui utilisera la solution et dans quel contexte ?<textarea name="users_context" rows="3" maxlength="2000">{{ old('users_context') }}</textarea></label>
                    <label class="field-full">{{ $type === 'environment' ? 'Quelles actions, règles d’accès ou validations humaines prévoir ?' : 'Comment imaginez-vous son fonctionnement ?' }}<textarea name="workflow" rows="3" maxlength="2000">{{ old('workflow') }}</textarea></label>
                    <label class="field-full">Outils, données et intégrations à prendre en compte<textarea name="tools" rows="2" maxlength="1000">{{ old('tools') }}</textarea></label>
                    <label class="field-full">Pièces jointes facultatives<input name="attachments[]" type="file" multiple accept=".pdf,.png,.jpg,.jpeg,.webp,application/pdf,image/png,image/jpeg,image/webp"><small>Jusqu’à 5 PDF ou images de 8 Mo chacun.</small></label>
                    <label class="field-full">Précisions complémentaires <span class="form-optional">(facultatif)</span><textarea name="description" rows="6" maxlength="5000" placeholder="Ajoutez tout détail utile sur le résultat attendu ou les contraintes.">{{ old('description') }}</textarea></label>
                </div>
                @include('site.partials.source-field')
                <p class="form-note">En envoyant cette demande, vous demandez à ÉMET de l’étudier et de vous répondre. <a href="{{ route('pages.privacy') }}">Voir la politique de confidentialité</a>.</p>
                <p class="form-note">Les demandes sont traitées pendant les jours ouvrés. Cette transmission constitue une demande d’étude, pas une commande ferme.</p>
                <button class="button button-gold form-submit" type="submit">{{ match ($type) { 'custom' => 'Transmettre mon projet pour étude', 'environment' => 'Décrire mon environnement IA', 'other' => 'Transmettre mon projet', default => 'Transmettre ma demande' } }}</button>
            @endif
        </form>

        <aside class="form-side-note"><p class="eyebrow">Prochaine étape</p><h2>{{ $isFounder ? 'Une demande préparatoire, sans paiement.' : 'Un échange clair, sans présumer du résultat.' }}</h2><p>{{ $isFounder ? 'ÉMET vérifiera les choix, le périmètre et les conditions applicables avant de vous adresser une proposition définitive.' : 'ÉMET vérifie le besoin et vous propose une manière concrète d’avancer. Le périmètre et le prix sont précisés avant toute réalisation.' }}</p></aside>
    </section>
</main>
@endsection
