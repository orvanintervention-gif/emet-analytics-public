{{--
    La vidéo « La machine du cerveau » : lecture au clic seulement (controls, preload="metadata"), image d'aperçu,
    sous-titres incrustés dans l'image (piste WebVTT disponible, non affichée par défaut pour éviter le doublon), fichiers servis par le site (CSP stricte : media-src 'self').
    Le récapitulatif scène par scène est dans le HTML, ouvert par défaut, pour les moteurs et les IA.
    Paramètres : $headingLevel (2 par défaut), $withRecap (true par défaut), $videoId (identifiant unique).
--}}
@php
    $mvFiles = \App\Support\MachineVideo::files();
    $mvHeading = 'h'.($headingLevel ?? 2);
    $mvId = $videoId ?? 'machine';
@endphp
<figure class="machine-video" aria-labelledby="{{ $mvId }}-title">
    <{{ $mvHeading }} class="machine-video-title" id="{{ $mvId }}-title">{{ \App\Support\MachineVideo::TITLE }}</{{ $mvHeading }}>
    <div class="machine-video-frame">
        <video controls preload="metadata" playsinline poster="{{ $mvFiles['poster'] }}" width="1280" height="720" aria-describedby="{{ $mvId }}-description" data-machine-video>
            <source src="{{ $mvFiles['mp4'] }}" type="video/mp4">
            <source src="{{ $mvFiles['webm'] }}" type="video/webm">
            <track kind="subtitles" src="{{ $mvFiles['vtt'] }}" srclang="fr" label="Français">
            <p>Votre navigateur ne lit pas cette vidéo. <a href="{{ $mvFiles['mp4'] }}">Ouvrir le fichier vidéo (MP4)</a>.</p>
        </video>
    </div>
    <figcaption class="machine-video-caption">
        <p id="{{ $mvId }}-description">{{ \App\Support\MachineVideo::DESCRIPTION }}</p>
        <p class="machine-video-meta">Durée : {{ \App\Support\MachineVideo::DURATION_LABEL }} · sous-titres en français · la vidéo se lance seulement quand vous cliquez.</p>
    </figcaption>
    @if ($withRecap ?? true)
        <details class="machine-video-recap" open>
            <summary>Lire le récapitulatif de la vidéo</summary>
            <ol class="machine-video-scenes">
                @foreach (\App\Support\MachineVideo::scenes() as $scene)
                    <li><h3><span class="machine-video-time">{{ $scene['time'] }}</span> {{ $scene['title'] }}</h3><p>{{ $scene['text'] }}</p></li>
                @endforeach
            </ol>
        </details>
    @endif
</figure>
