<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Page introuvable — ÉMET Analytics</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #0B1220; color: #F4F7FB; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
        main { max-width: 34rem; padding: 2rem 1.25rem; text-align: center; }
        img { width: 160px; height: auto; margin-bottom: 1.5rem; }
        h1 { font-size: 1.6rem; margin: 0 0 .75rem; font-weight: 600; }
        p { margin: 0 0 1.5rem; line-height: 1.6; color: #C9D3E3; }
        a.button { display: inline-block; padding: .75rem 1.25rem; border-radius: 6px; background: #F4F7FB; color: #0B1220; font-weight: 600; text-decoration: none; margin: .25rem; }
        a.secondary { background: transparent; color: #F4F7FB; border: 1px solid rgba(244, 247, 251, .5); }
        a:focus-visible { outline: 3px solid #F4F7FB; outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        <img src="{{ asset('images/emet-analytics-logo.png') }}" alt="ÉMET Analytics">
        <h1>Cette page n’existe pas ou a changé d’adresse.</h1>
        <p>Vous pouvez revenir à l’accueil, découvrir l’Édition Fondateur ou nous écrire.</p>
        <a class="button" href="{{ url('/') }}">Retour à l’accueil</a>
        <a class="button secondary" href="{{ url('/application-emet') }}">Édition Fondateur</a>
        <a class="button secondary" href="{{ url('/contact') }}">Contact</a>
    </main>
</body>
</html>
