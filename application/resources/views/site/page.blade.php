@extends('layouts.site')

@section('content')
<main class="content-page" id="contenu">
    <section class="page-hero shell">
        <p class="eyebrow">{{ $page['eyebrow'] }}</p><h1>{{ $page['title'] }}</h1><p class="page-lead">{{ $page['description'] }}</p>
        @isset($page['author'])@include('site.partials.author-line', ['prefix' => $page['author']])@endisset
        @if (($page['draft'] ?? false) && auth()->check() && auth()->user()->is_admin)
            <div class="draft-notice" role="note">
                <strong>À finaliser avant l’ouverture commerciale.</strong>
                @if ($slug === 'mentions-legales')
                    Le numéro dédié d’ÉMET reste à renseigner avant publication. L’identité de l’éditeur, la franchise en base de TVA et les coordonnées de l’hébergeur sont indiquées ci-dessous.
                @elseif ($slug === 'confidentialite')
                    Les traitements et durées sont décrits ci-dessous. Leur validation finale dans l’administration reste à effectuer.
                @elseif ($slug === 'conditions-commerciales')
                    Les tarifs (TVA non applicable, franchise en base) et les modalités sont décrits ci-dessous. Leur validation finale dans l’administration reste à effectuer.
                @else
                    Les informations administratives et juridiques doivent être vérifiées et complétées.
                @endif
            </div>
        @endif
        <a class="button button-gold" href="{{ route($page['cta_route']) }}">{{ $page['cta'] }}</a>
        @if ($slug === 'contact')<a class="button button-outline" href="{{ route('callback.create') }}">Être rappelé</a>@endif
    </section>
    <section class="section shell page-sections">
        @foreach ($page['sections'] as $section)
            <article class="content-card"><h2>{{ $section['title'] }}</h2>@isset($section['text'])<p>{{ $section['text'] }}</p>@endisset @isset($section['email'])<p><a href="mailto:{{ $section['email'] }}">{{ $section['email'] }}</a></p>@endisset @isset($section['phone'])<p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $section['phone']) }}">{{ $section['phone'] }}</a></p>@endisset @isset($section['items'])<ul>@foreach ($section['items'] as $item)<li>{{ $item }}</li>@endforeach</ul>@endisset</article>
        @endforeach
    </section>
    @if ($slug === 'confidentialite')
        <section class="section shell cookie-policy" aria-labelledby="cookie-policy-title">
            <h2 id="cookie-policy-title">Gérer les traceurs</h2>
            <p>Les traceurs essentiels sont nécessaires au fonctionnement du site. La mesure d’audience et les traceurs publicitaires sont facultatifs et restent désactivés avant votre accord. Utilisez le bouton « Préférences cookies » en bas de page pour les accepter, les refuser ou modifier votre choix.</p>
            @if (config('emet.tracking.google_analytics_id') || config('emet.tracking.google_ads_id') || config('emet.tracking.meta_pixel_id'))
                <p>Services configurés : @if (config('emet.tracking.google_analytics_id')) Google Analytics (audience) @endif @if (config('emet.tracking.google_ads_id')) Google Ads (publicité et conversions) @endif @if (config('emet.tracking.meta_pixel_id')) Meta Pixel (publicité et conversions) @endif. Ils restent bloqués avant votre accord.</p>
            @else
                <p>Aucun outil publicitaire ou de mesure d’audience n’est actuellement configuré. Si ces outils sont ajoutés, leur identité, leurs finalités et les données transmises seront précisées ici avant leur activation.</p>
            @endif
        </section>
    @endif
</main>
@endsection
