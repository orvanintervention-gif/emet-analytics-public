@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-diagnostic.js') }}?v=20261129-diag-1" defer></script>
@endpush

@section('content')
<main class="content-page lab-page sprint-page" id="contenu">
    <section class="shell lab-demo-hero">
        <a class="inline-link lab-back" href="{{ route('lab.index') }}"><span aria-hidden="true">←</span> Le Lab</a>
        <p class="eyebrow">ÉMET Lab · diagnostic</p>
        <h1>Le diagnostic <em>en 3 minutes.</em></h1>
        <p class="page-lead">Huit questions sur votre façon de travailler : vous voyez où vous perdez du temps, et par quoi commencer.</p>
        <p class="sprint-notice" role="note"><strong>Rien n’est enregistré.</strong> Vos réponses ne quittent pas votre navigateur, et aucune adresse e-mail n’est demandée. Le résultat repose seulement sur vos réponses.</p>
    </section>

    <section class="shell lab-workspace sprint-workspace" aria-label="Le diagnostic">
        <div class="lab-app sprint-app" data-sprint-app="diagnostic">
            <div class="lab-app-body">
                @include('site.lab.partials.diagnostic-tool', ['linkSuffix' => ''])
            </div>
        </div>
    </section>

    <section class="shell lab-real-world" aria-labelledby="widget-title">
        <h2 id="widget-title">Vous êtes partenaire ? Intégrez ce diagnostic à votre site.</h2>
        <p>Experts-comptables, CCI, réseaux d’entreprises : proposez ce diagnostic à vos clients, gratuitement. Il ne recueille aucune donnée : pas de cookie, pas de formulaire, pas d’adresse e-mail. Copiez ce code dans votre page :</p>
        <label for="widget-code" class="sr-only">Le code à copier</label>
        <textarea id="widget-code" class="sprint-widget-code" rows="3" readonly>&lt;iframe src="{{ route('widget.diagnostic') }}" title="Diagnostic en 3 minutes, par ÉMET Analytics" width="100%" height="900" style="border:0;max-width:720px" loading="lazy"&gt;&lt;/iframe&gt;</textarea>
        <p class="sprint-small">Les liens du diagnostic ouvrent le site d’ÉMET et portent la mention « widget », pour que nous sachions d’où viennent les visites. Rien d’autre n’est mesuré.</p>
    </section>
</main>
@endsection
