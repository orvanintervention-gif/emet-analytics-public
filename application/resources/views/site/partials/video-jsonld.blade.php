{{-- Données structurées VideoObject : bloc de données JSON (non exécuté), qui porte aussi le jeton CSP de la page, comme les scripts du site. --}}
<script type="application/ld+json" nonce="{{ $cspNonce ?? '' }}">{!! json_encode($videoJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
