
<svg class="gestion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('home') <path d="m3 10 9-7 9 7v10H3zM9 20v-6h6v6"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5h2m4 0h2"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/> @break
        @case('inbox') <path d="M4 4h16l2 11v4H2v-4zm-2 11h6l2 2h4l2-2h6"/> @break
        @case('people') <circle cx="9" cy="7" r="3"/><path d="M2 20v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2m1-16a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5v2"/> @break
        @case('grid') <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/> @break
        @case('chevron') <path d="m9 6 6 6-6 6"/> @break
        @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
        @case('check') <path d="m5 12 5 5L20 7"/> @break
        @case('task') <rect x="4" y="4" width="16" height="16" rx="3"/><path d="m8 12 3 3 5-6"/> @break
        @case('phone') <path d="M6 3H3c-1 9 9 19 18 18v-4l-5-2-2 2a15 15 0 0 1-7-7l2-2-2-5z"/> @break
        @case('mail') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/> @break
        @case('exit') <path d="M12 21H4V3h8m-2 9h11m-4-4 4 4-4 4"/> @break
    @endswitch
</svg>
