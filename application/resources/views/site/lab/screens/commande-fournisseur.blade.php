{{--
    Écran « Commande fournisseur et réception » : un vrai écran d'application, sur des données fictives.
    Ce qu'il montre existe dans Martha (achats de src/runtime.ts : EXT_PROCUREMENT_PO_CREATE crée la commande DEPUIS
    une offre fournisseur, ses lignes reprises ; PO_APPROVE la valide ; RECEIPT_CREATE enregistre la réception).
    Aucune balise <form>.
--}}
@php
    $offers = [
        'A' => ['supplier' => 'Fournisseur A', 'qty' => 20, 'unit' => 20.5],
        'B' => ['supplier' => 'Fournisseur B', 'qty' => 20, 'unit' => 19.25],
    ];
@endphp
<div class="lab-screen" data-lab-screen="commande-fournisseur">
    <script type="application/json" data-lab-screen-data>@json($offers)</script>
    <div class="ls-window">
        @include('site.lab.screens._nav', ['active' => 'achats'])
        <div class="ls-main">
            <header class="ls-head">
                <div class="ls-head-text">
                    <p class="ls-overline">Achats · Article exemple</p>
                    <h4 class="ls-title" data-pf-title>Offres reçues</h4>
                </div>
                <span class="ls-badge" data-pf-status>Aucune commande</span>
            </header>

            <ol class="ls-steps" aria-label="Étapes"><li data-step="Offre" class="is-current">Offre</li><li data-step="Brouillon">Brouillon</li><li data-step="Validée">Validée</li><li data-step="Reçue">Reçue</li></ol>

            <ul class="ls-rows" data-pf-offers aria-label="Offres reçues">
                @foreach ($offers as $key => $offer)
                    <li>
                        <strong>{{ $offer['supplier'] }}</strong>
                        <span>{{ $offer['qty'] }} × {{ number_format($offer['unit'], 2, ',', ' ') }} € = {{ number_format($offer['qty'] * $offer['unit'], 0, ',', ' ') }} € HT</span>
                        <button class="ls-button" type="button" data-pf-create="{{ $key }}">Créer la commande depuis cette offre</button>
                    </li>
                @endforeach
            </ul>

            <section class="ls-panel" data-pf-order hidden>
                <div class="ls-table-wrap">
                    <table class="ls-table">
                        <thead><tr><th scope="col">Ligne reprise de l’offre</th><th scope="col">Qté</th><th scope="col">Prix unitaire</th><th scope="col">Total HT</th></tr></thead>
                        <tbody data-pf-line></tbody>
                    </table>
                </div>
                <div class="ls-inline">
                    <button class="ls-button ls-button-gold" type="button" data-pf-approve>Valider la commande</button>
                    <button class="ls-button" type="button" data-pf-receive disabled>Enregistrer la réception</button>
                </div>
            </section>
            <p class="ls-message" data-pf-message role="status" aria-live="polite"></p>
        </div>
    </div>
</div>
