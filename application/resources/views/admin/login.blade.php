<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Connexion · Gestion ÉMET</title>
    <link rel="stylesheet" href="{{ asset('css/admin-refonte.css') }}?v=20261126-gest2">
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/admin-actions.js') }}?v=20261126-gest2" defer></script>
</head>
<body class="gestion-login">
    <main class="gestion-card gestion-login-card">
        <div class="gestion-brand">
            <span class="gestion-brand-mark" aria-hidden="true">É</span>
            <span>ÉMET <small>Analytics</small></span>
        </div>
        <h1>Connexion à la gestion</h1>
        @if ($errors->any())
            <p class="gestion-flash gestion-flash-error" role="alert">{{ $errors->first() }}</p>
        @endif
        <form class="admin-login-form" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label>Adresse e-mail<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" data-admin-desktop-focus required></label>
            <label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="gestion-button gestion-button-primary" type="submit">Se connecter</button>
        </form>
        <a class="gestion-text-link" href="{{ route('home') }}">Retour au site</a>
    </main>
</body>
</html>
