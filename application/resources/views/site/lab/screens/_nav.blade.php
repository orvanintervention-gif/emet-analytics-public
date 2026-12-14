{{--
    Barre de titre et barre latérale de l'application de démonstration (apparence de Martha). JAMAIS la marque ÉMET :
    ces applications se vendent à d'autres, à LEUR marque. Ici, une marque fictive et un logo sobre, dessiné en SVG
    (aucune image d'IA). Les modules sont décoratifs.
--}}
@php
    // Les espaces de la même application : vente et stock, organisation, terrain, achats, équipe.
    $navModules = match (true) {
        in_array($active, ['tableau', 'agenda', 'projets', 'demandes'], true) => ['tableau' => 'Tableau de bord', 'agenda' => 'Agenda', 'projets' => 'Projets', 'demandes' => 'Demandes', 'clients' => 'Clients'],
        in_array($active, ['missions', 'maintenance'], true) => ['missions' => 'Missions', 'maintenance' => 'Maintenance', 'agenda' => 'Agenda', 'clients' => 'Clients', 'stock' => 'Stock'],
        in_array($active, ['catalogue', 'fournisseurs', 'achats'], true) => ['catalogue' => 'Catalogue', 'fournisseurs' => 'Fournisseurs', 'achats' => 'Achats', 'stock' => 'Stock', 'commandes' => 'Commandes'],
        in_array($active, ['equipe', 'conges'], true) => ['equipe' => 'Équipe', 'conges' => 'Congés', 'agenda' => 'Agenda', 'tableau' => 'Tableau de bord'],
        default => ['clients' => 'Clients', 'devis' => 'Devis', 'commandes' => 'Commandes', 'factures' => 'Factures', 'agenda' => 'Agenda', 'stock' => 'Stock'],
    };
    $navIcons = [
        'clients' => '<circle cx="8" cy="5.5" r="2.5"/><path d="M3 14c.6-2.8 2.6-4.2 5-4.2s4.4 1.4 5 4.2"/>',
        'devis' => '<path d="M4 2h6l3 3v9H4z"/><path d="M6.5 8h4M6.5 10.5h4"/>',
        'commandes' => '<path d="M2.5 5.5 8 3l5.5 2.5v6L8 14l-5.5-2.5z"/><path d="M2.5 5.5 8 8l5.5-2.5M8 8v6"/>',
        'factures' => '<path d="M4 2h8v12l-2-1.2L8 14l-2-1.2L4 14z"/><path d="M6 6h4M6 8.5h4"/>',
        'agenda' => '<rect x="2.5" y="3.5" width="11" height="10" rx="1.5"/><path d="M2.5 6.5h11M5.5 2v3M10.5 2v3"/>',
        'stock' => '<rect x="2.5" y="8" width="5" height="5"/><rect x="8.5" y="8" width="5" height="5"/><rect x="5.5" y="3" width="5" height="5"/>',
        'tableau' => '<path d="M3 13V8M6.5 13V4M10 13V9.5M13.5 13V6"/>',
        'projets' => '<rect x="2.5" y="3" width="3.5" height="10" rx="1"/><rect x="7" y="3" width="3.5" height="6" rx="1"/><path d="M12.5 3v7"/>',
        'demandes' => '<path d="M2.5 4h11v7H7l-3 2.5V11H2.5z"/>',
        'missions' => '<path d="M8 14s4.5-4.2 4.5-7.5a4.5 4.5 0 0 0-9 0C3.5 9.8 8 14 8 14z"/><circle cx="8" cy="6.5" r="1.6"/>',
        'maintenance' => '<path d="M10.5 2.5a3 3 0 0 0-3 4l-5 5 2 2 5-5a3 3 0 0 0 4-3l-2 1-1-1z"/>',
        'catalogue' => '<path d="M2.5 8.5 8.5 2.5h5v5l-6 6z"/><circle cx="11" cy="5" r="1"/>',
        'fournisseurs' => '<path d="M1.5 4h8v7h-8zM9.5 6.5h3l2 2.5V11h-5z"/><circle cx="4.5" cy="12" r="1.3"/><circle cx="11.5" cy="12" r="1.3"/>',
        'achats' => '<path d="M3 5h10l-1 9H4z"/><path d="M6 5a2 2 0 0 1 4 0"/>',
        'equipe' => '<circle cx="6" cy="6" r="2.2"/><circle cx="11" cy="6.5" r="1.8"/><path d="M2 13.5c.4-2.3 1.9-3.5 4-3.5s3.6 1.2 4 3.5M10 10.2c1.8 0 3.2 1 3.6 3.3"/>',
        'conges' => '<circle cx="8" cy="8" r="2.8"/><path d="M8 1.5v1.8M8 12.7v1.8M1.5 8h1.8M12.7 8h1.8M3.4 3.4l1.3 1.3M11.3 11.3l1.3 1.3M3.4 12.6l1.3-1.3M11.3 4.7l1.3-1.3"/>',
    ];
@endphp
<div class="ls-titlebar" aria-hidden="true">
    <span class="ls-dots"><i></i><i></i><i></i></span>
    <span class="ls-titlebar-text">Votre marque · {{ $navModules[$active] ?? '' }}</span>
</div>
<nav class="ls-nav" aria-label="Modules de l’application de démonstration">
    <span class="ls-brand">
        <svg class="ls-brand-mark" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true" focusable="false">
            <rect x="1" y="1" width="26" height="26" rx="8" fill="currentColor" opacity=".16"/>
            <rect x="7" y="7" width="9" height="9" rx="2.5" fill="currentColor"/>
            <rect x="12" y="12" width="9" height="9" rx="2.5" fill="none" stroke="currentColor" stroke-width="2"/>
        </svg>
        <span class="ls-brand-name">Votre marque</span>
    </span>
    <ul>
        @foreach ($navModules as $module => $label)
            <li class="{{ $module === $active ? 'is-active' : '' }}" @if ($module === $active) aria-current="page" @else title="Module de démonstration" @endif><svg class="ls-nav-icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">{!! $navIcons[$module] ?? '' !!}</svg>{{ $label }}</li>
        @endforeach
    </ul>
    <span class="ls-demo-tag">Démonstration · données fictives</span>
</nav>
