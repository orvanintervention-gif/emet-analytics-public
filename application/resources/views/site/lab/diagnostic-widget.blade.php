<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Diagnostic en 3 minutes | ÉMET Analytics</title>
    {{-- Le widget des partenaires : aucune session, aucun cookie, aucun traceur, aucune donnée envoyée. --}}
    <style>
        :root { color-scheme: light; --ink: #171716; --muted: #5f5a52; --line: rgba(23, 23, 22, .14); --gold: #c99a4a; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 16px; background: #fbf9f4; color: var(--ink); font: 16px/1.5 system-ui, -apple-system, "Segoe UI", sans-serif; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        h2 { margin: 16px 0 6px; font-size: 20px; }
        h3 { margin: 14px 0 6px; font-size: 17px; }
        .intro, .sprint-small { color: var(--muted); font-size: 14px; }
        .sprint-diagnostic { display: grid; gap: 12px; }
        .sprint-diagnostic-question { margin: 0; padding: 10px 12px; border: 1px solid var(--line); border-radius: 12px; }
        .sprint-diagnostic-question legend { padding: 0 4px; font-weight: 700; }
        .sprint-check { display: flex; align-items: center; gap: 10px; min-height: 44px; cursor: pointer; }
        .sprint-check input { width: 20px; height: 20px; flex: none; accent-color: var(--gold); }
        .button { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 8px 18px; border: 1px solid var(--ink); border-radius: 999px; background: transparent; color: var(--ink); font: inherit; font-weight: 700; cursor: pointer; }
        .button-gold { border-color: var(--gold); background: var(--gold); }
        .button:focus-visible, a:focus-visible, input:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }
        .sprint-error { margin: 0; color: #a8442f; font-weight: 600; }
        .sprint-big { margin: 4px 0; font-size: 26px; font-weight: 700; }
        .sprint-diagnostic-priorities { padding-left: 20px; line-height: 1.6; }
        .sprint-diagnostic-priorities li { margin-bottom: 8px; }
        a { color: #7a5420; }
        [hidden] { display: none !important; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); }
        .widget-foot { margin-top: 18px; padding-top: 10px; border-top: 1px solid var(--line); font-size: 13px; color: var(--muted); }
    </style>
</head>
<body>
    <h1>Le diagnostic en 3 minutes</h1>
    <p class="intro">Huit questions sur votre façon de travailler. Rien n’est enregistré : vos réponses restent dans votre navigateur.</p>
    @include('site.lab.partials.diagnostic-tool', ['linkSuffix' => '?utm_source=widget&utm_medium=partenaire'])
    <p class="widget-foot">Proposé par <a href="{{ route('home') }}?utm_source=widget&amp;utm_medium=partenaire" target="_top">ÉMET Analytics</a>, studio d’ingénierie logicielle IA-native. Aucune donnée n’est recueillie par ce diagnostic.</p>
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/lab-diagnostic.js') }}?v=20261129-diag-1" defer></script>
</body>
</html>
