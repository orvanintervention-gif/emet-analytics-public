@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-core.js') }}?v=20261126-lab-31" defer></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-duel.js') }}?v=20261129-duel-1" defer></script>
@endpush

@section('content')
{{-- Le duel des ressaisies : seuls les temps du joueur lui-même sont affichés ; aucun gain annoncé d'avance. Rien n'est envoyé ni enregistré. --}}
@php
    $message = 'Bonjour, c’est Mme Exemple, de la Boulangerie exemple, à Ville B. Il faudrait un entretien pour nos 2 machines, idéalement la semaine prochaine. Nous sommes à 18 km de chez vous. Merci !';
@endphp
<main class="content-page lab-page sprint-page" id="contenu">
    <section class="shell lab-demo-hero">
        <a class="inline-link lab-back" href="{{ route('lab.index') }}"><span aria-hidden="true">←</span> Le Lab</a>
        <p class="eyebrow">ÉMET Lab · le duel des ressaisies</p>
        <h1>Le même devis, <em>deux fois.</em></h1>
        <p class="page-lead">Manche 1 : vous recopiez une demande à la main dans le devis. Manche 2 : la même demande arrive déjà remplie dans l’application, vous vérifiez et vous validez. Le chronomètre compte vos deux temps, et vous partagez votre carte.</p>
        <p class="sprint-notice" role="note"><strong>Démonstration · données fictives.</strong> Seuls vos propres temps sont affichés. Rien n’est envoyé ni enregistré : tout se passe dans votre navigateur.</p>
    </section>

    <aside class="shell lab-generator-shared" data-duel-shared hidden role="note">
        <p><strong>Voici la carte d’un joueur.</strong> Ses temps n’ont pas été vérifiés par ÉMET. À vous de jouer : <a class="inline-link" href="{{ route('lab.duel') }}">lancer le duel</a>.</p>
    </aside>

    <section class="shell lab-workspace sprint-workspace" aria-label="Le duel">
        <div class="lab-app sprint-app" data-sprint-app="duel">
            <header class="lab-app-bar">
                <span class="lab-app-logo" aria-hidden="true"><span class="lab-app-initial">E</span></span>
                <strong class="lab-app-name" data-duel-brand>Entreprise exemple</strong>
                <span class="lab-app-tag">Démonstration · données fictives</span>
            </header>
            <div class="lab-app-body">
                <div class="sprint-duel-brand">
                    <label for="duel-name">Le nom de votre entreprise <span class="form-optional">(facultatif, pour votre carte)</span></label>
                    <input id="duel-name" type="text" maxlength="40" autocomplete="organization" placeholder="Votre entreprise">
                </div>

                <section class="lab-panel sprint-duel-round" data-round="1" aria-labelledby="duel-round-1">
                    <h3 id="duel-round-1">Manche 1 · à la main <span class="sprint-badge" data-timer="1">0 s</span></h3>
                    <p class="lab-hint">Le chronomètre démarre quand vous commencez à remplir. Recopiez les informations du message dans le devis.</p>
                    <blockquote class="sprint-duel-message">{{ $message }}</blockquote>
                    <form class="sprint-duel-form" data-manual novalidate>
                        <label>Client <input name="client" autocomplete="off" maxlength="60"></label>
                        <label>Ville <input name="city" autocomplete="off" maxlength="40"></label>
                        <label>Prestation
                            <select name="task"><option value="">Choisir</option><option value="entretien">Entretien</option><option value="depannage">Dépannage</option><option value="installation">Installation</option></select>
                        </label>
                        <label>Nombre de machines <input name="qty" type="number" inputmode="numeric" min="0" max="99"></label>
                        <label>Distance (km) <input name="km" type="number" inputmode="numeric" min="0" max="999"></label>
                        <p class="sprint-error" data-manual-error role="alert" hidden></p>
                        <button class="button button-gold button-small" type="submit">Mon devis est prêt</button>
                    </form>
                </section>

                <section class="lab-panel sprint-duel-round" data-round="2" aria-labelledby="duel-round-2" hidden>
                    <h3 id="duel-round-2" tabindex="-1">Manche 2 · avec l’application <span class="sprint-badge" data-timer="2">0 s</span></h3>
                    <p class="lab-hint">La même demande, remplie par le client lui-même dans son formulaire. Vérifiez, cochez, validez.</p>
                    <dl class="sprint-facts sprint-duel-filled">
                        <div><dt>Client</dt><dd>Boulangerie exemple</dd></div>
                        <div><dt>Ville</dt><dd>Ville B</dd></div>
                        <div><dt>Prestation</dt><dd>Entretien</dd></div>
                        <div><dt>Nombre de machines</dt><dd>2</dd></div>
                        <div><dt>Distance</dt><dd>18 km (calculée depuis l’adresse)</dd></div>
                    </dl>
                    <label class="sprint-check"><input type="checkbox" data-auto-check> <span>J’ai vérifié la demande</span></label>
                    <button class="button button-gold button-small" type="button" data-auto-validate>Valider le devis</button>
                </section>

                <section class="lab-panel sprint-duel-result" data-result hidden aria-labelledby="duel-result-title">
                    <h3 id="duel-result-title" tabindex="-1">Votre carte</h3>
                    <div class="sprint-duel-card" data-card>
                        <p class="sprint-label" data-card-brand>Entreprise exemple</p>
                        <p class="sprint-duel-times"><span>À la main <strong data-card-manual>—</strong></span><span>Avec l’application <strong data-card-app>—</strong></span></p>
                        <p class="sprint-small">Le même devis, fait deux fois · Démonstration · données fictives · ÉMET Lab</p>
                    </div>
                    <p data-result-text></p>
                    <label for="duel-link">Le lien à partager</label>
                    <input id="duel-link" type="text" readonly data-duel-link>
                    <div class="sprint-view-switch">
                        <button class="button button-gold button-small" type="button" data-duel-copy>Copier le lien</button>
                        <button class="button button-outline button-small" type="button" data-duel-again>Rejouer</button>
                    </div>
                    <p class="sprint-small" data-duel-status role="status"></p>
                </section>
            </div>
        </div>
    </section>

    <section class="shell lab-real-world">
        <p><strong>Et dans la vraie vie ?</strong> Le client remplit lui-même sa demande, la distance se calcule depuis l’adresse, et le devis se prépare tout seul : il ne vous reste qu’à vérifier.</p>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        <div class="emet-cta">
            <a class="button button-gold" href="{{ route('lab.show', 'demande-avec-prix') }}">Voir la demande qui arrive avec son prix</a>
            <a class="button button-outline" href="{{ route('pages.pricing') }}">Voir les tarifs</a>
        </div>
    </section>
</main>
@endsection
