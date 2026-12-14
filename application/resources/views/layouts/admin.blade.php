<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow"><title>{{ $title ?? 'Administration Émet' }} · Emet Analytics</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261027-modern-buttons-1">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=20261027-modern-buttons-1">
</head>
<body class="admin-body">
    @auth
        <div class="admin-shell">
            <aside class="admin-sidebar">
                <a class="brand admin-brand" href="{{ route('admin.dashboard') }}" aria-label="EMET Analytics — administration"><img src="{{ asset('images/emet-analytics-logo.png') }}" alt="EMET Analytics"></a>
                <nav aria-label="Administration">
                    <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                    <a class="{{ request()->routeIs('admin.assistant*') ? 'is-current' : '' }}" href="{{ route('admin.assistant') }}">Assistant Émet</a>
                    @foreach (['prospects'=>'Prospects','entreprises'=>'Entreprises','demandes'=>'Demandes','projets'=>'Projets','estimations'=>'Estimations','devis'=>'Devis','rendez-vous'=>'Rendez-vous','calendrier'=>'Calendrier','disponibilites'=>'Disponibilités','zones'=>'Zones','solutions'=>'Solutions','tarifs'=>'Tarifs','notifications'=>'Emails','documents'=>'Documents','parametres'=>'Paramètres','activites'=>'Journal'] as $slug => $label)
                        <a class="{{ request()->route('section') === $slug ? 'is-current' : '' }}" href="{{ route('admin.section', ['section' => $slug]) }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <a class="admin-public-link" href="{{ route('home') }}" target="_blank" rel="noopener">Voir le site public ↗</a>
            </aside>
            <div class="admin-main">
                <header class="admin-topbar"><div><p class="eyebrow">Emet Analytics · Administration</p><strong>{{ $title ?? 'Gestion' }}</strong></div><div><span>{{ auth()->user()->name }}</span><form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="admin-quiet-button" type="submit">Déconnexion</button></form></div></header>
                @if (session('status'))<div class="admin-flash" role="status">{{ session('status') }}</div>@endif
                @if ($errors->any())<div class="alert-error admin-flash" role="alert"><strong>Vérifiez les informations.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <main class="admin-content">@yield('content')</main>
            </div>
        </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
