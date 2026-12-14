
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} · Gestion ÉMET</title>
    <link rel="stylesheet" href="{{ asset('css/admin-refonte.css') }}?v=20261126-gest2">
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/admin-actions.js') }}?v=20261126-gest2" defer></script>
</head>
<body>
    <a class="gestion-skip" href="#contenu">Aller au contenu</a>
    <div class="gestion-shell">
        <aside class="gestion-sidebar">
            <a class="gestion-brand" href="{{ route('admin.dashboard') }}" aria-label="ÉMET Analytics, tableau de bord">
                <span class="gestion-brand-mark" aria-hidden="true">É</span>
                <span>ÉMET <small>Analytics</small></span>
            </a>
            <nav class="gestion-main-nav" aria-label="Gestion">
                @foreach ([
                    'tableau-de-bord' => ['Aujourd’hui', 'home'],
                    'rendez-vous' => ['Rendez-vous', 'calendar'],
                    'demandes' => ['Demandes', 'inbox'],
                    'prospects' => ['Prospects', 'people'],
                ] as $slug => [$name, $icon])
                    <a href="{{ $slug === 'tableau-de-bord' ? route('admin.dashboard') : route('admin.section', ['section' => $slug]) }}"
                        @if ($activeSection === $slug) aria-current="page" @endif>
                        @include('admin.refonte.icon', ['icon' => $icon])
                        {{ $name }}
                    </a>
                @endforeach
            </nav>
            <details class="gestion-more-nav">
                <summary>@include('admin.refonte.icon', ['icon' => 'grid'])<span>Outils et réglages</span>@include('admin.refonte.icon', ['icon' => 'chevron'])</summary>
                <nav aria-label="Outils et réglages">
                    <a href="{{ route('admin.assistant') }}" @if ($activeSection === 'assistant') aria-current="page" @endif>Assistant ÉMET</a>
                    @foreach (['entreprises' => 'Entreprises', 'projets' => 'Projets', 'estimations' => 'Estimations', 'devis' => 'Devis', 'calendrier' => 'Calendrier', 'disponibilites' => 'Disponibilités', 'zones' => 'Zones', 'solutions' => 'Solutions et options', 'tarifs' => 'Tarifs et règles', 'notifications' => 'E-mails', 'documents' => 'Documents', 'parametres' => 'Paramètres', 'activites' => 'Journal d’activité'] as $slug => $name)
                        <a href="{{ route('admin.section', ['section' => $slug]) }}" @if ($activeSection === $slug) aria-current="page" @endif>{{ $name }}</a>
                    @endforeach
                    <a href="{{ route('home') }}">Site public</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="gestion-mobile-signout">
                        @csrf
                        <button type="submit">Se déconnecter</button>
                    </form>
                </nav>
            </details>
            <div class="gestion-side-footer">
                <span class="gestion-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="gestion-signout" aria-label="Se déconnecter" title="Se déconnecter">@include('admin.refonte.icon', ['icon' => 'exit'])</button>
                </form>
            </div>
        </aside>
        <div class="gestion-workspace">
            <header class="gestion-topbar">
                @yield('breadcrumb', 'Gestion ÉMET')
                <span class="gestion-timezone">@include('admin.refonte.icon', ['icon' => 'clock']) Heure de Paris</span>
            </header>
            <main class="gestion-content" id="contenu" tabindex="-1">
                @if (session('status'))
                    <p class="gestion-flash gestion-flash-success" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <div class="gestion-flash gestion-flash-error" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
