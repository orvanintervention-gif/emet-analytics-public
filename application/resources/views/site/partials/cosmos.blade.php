{{--
    Immersion cosmique (v2 validée par Sasha, 25/11) : le fond d'en-tête d'une page. Depuis le 26/11 (logo A,
    « gravure lumineuse », choix de Sasha), les vrais logos ÉMET, ORVAN et Martha sont gravés DANS les astres de
    l'image (accueil et réalisations) : les fichiers réels, déformés sur la sphère et éclairés par l'astre, jamais
    redessinés. Les étoiles superposées ($cosmosStars) restent possibles mais ne sont plus utilisées.

    Paramètres : $cosmos = accueil | lab | realisations | fondateur ;
                 $cosmosStars = [['logo' => 'emet', 'd' => [x, y], 'm' => [x, y], 'size' => 'lg'|'sm'], …]
                 (positions en % de l'image, d = ordinateur 16:9, m = téléphone 9:16).
    Décoratif : aria-hidden. Le texte de la page reste au-dessus, dans la zone calme de l'image.
--}}
@php
    $cosmosBase = asset('images/cosmos/'.$cosmos);
    $cosmosVersion = '?v=20261126a'; // change à chaque nouvelle image, pour que les navigateurs ne gardent pas l'ancienne
    $cosmosSrc = fn (string $kind, array $widths, string $fmt): string => collect($widths)->map(fn ($w) => "{$cosmosBase}-{$kind}-{$w}.{$fmt}{$cosmosVersion} {$w}w")->implode(', ');
    $cosmosLogos = ['emet' => 'ÉMET Analytics', 'orvan' => 'ORVAN Intervention', 'martha' => 'Martha'];
@endphp
<div class="cosmos cosmos--{{ $cosmos }}" aria-hidden="true">
    <div class="cosmos-stage">
        <picture>
            <source media="(max-width: 760px)" type="image/avif" srcset="{{ $cosmosSrc('mobile', [720, 1080], 'avif') }}" sizes="100vw">
            <source media="(max-width: 760px)" type="image/webp" srcset="{{ $cosmosSrc('mobile', [720, 1080], 'webp') }}" sizes="100vw">
            <source type="image/avif" srcset="{{ $cosmosSrc('desktop', [1280, 1920, 2560], 'avif') }}" sizes="100vw">
            <source type="image/webp" srcset="{{ $cosmosSrc('desktop', [1280, 1920, 2560], 'webp') }}" sizes="100vw">
            <img class="cosmos-image" src="{{ $cosmosBase }}-desktop-1920.webp{{ $cosmosVersion }}" alt="" width="2560" height="1440" decoding="async" fetchpriority="{{ ($cosmosPriority ?? true) ? 'high' : 'low' }}">
        </picture>
        @foreach ($cosmosStars ?? [] as $star)
            <span class="cosmos-star cosmos-star--{{ $star['size'] ?? 'sm' }} cosmos-star--{{ $star['logo'] }}" style="--dx: {{ $star['d'][0] }}%; --dy: {{ $star['d'][1] }}%; --mx: {{ $star['m'][0] }}%; --my: {{ $star['m'][1] }}%;">
                <img src="{{ asset('images/cosmos/logo-'.$star['logo'].'.webp') }}" alt="{{ $cosmosLogos[$star['logo']] }}" loading="lazy" decoding="async" height="60">
                <span class="cosmos-star-name">{{ $cosmosLogos[$star['logo']] }}</span>
            </span>
        @endforeach
    </div>
    <div class="cosmos-veil"></div>
</div>
