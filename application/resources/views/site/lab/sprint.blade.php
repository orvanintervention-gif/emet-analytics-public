@extends('layouts.site')

@push('scripts')
    <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('js/sprint-'.$app['slug'].'.js') }}?v=20261129-sprint-2" defer></script>
@endpush

@section('content')
{{-- Le sprint des 7 micro-applications : une appli jouable, sur des données fictives. Rien de ce que le visiteur saisit n'est gardé. --}}
<main class="content-page lab-page sprint-page" id="contenu">
    <section class="shell lab-demo-hero">
        <a class="inline-link lab-back" href="{{ route('lab.index') }}"><span aria-hidden="true">←</span> Le Lab</a>
        <p class="eyebrow">ÉMET Lab · sprint · application {{ $app['number'] }} sur 7</p>
        <h1>{{ $app['title'] }}</h1>
        <p class="lab-card-problem">{{ $app['problem'] }}</p>
        <p class="page-lead">{{ $app['summary'] }}</p>
        @if (! empty($app['uses_ai']))
            <p class="sprint-notice" role="note"><strong>Démonstration · données fictives.</strong> Rien de ce que vous saisissez n’est gardé : le texte est envoyé à notre prestataire d’IA pour l’analyse, puis oublié ; nous ne l’enregistrons pas. Les métiers ne sont que des exemples.</p>
        @else
            <p class="sprint-notice" role="note"><strong>Démonstration · données fictives.</strong> Rien de ce que vous saisissez n’est gardé : tout se passe dans votre navigateur, et tout disparaît quand vous fermez la page. Les métiers ne sont que des exemples.</p>
        @endif
    </section>

    <section class="shell lab-workspace sprint-workspace" aria-label="Application de démonstration">
        <div class="lab-app sprint-app" data-sprint-app="{{ $app['slug'] }}">
            <header class="lab-app-bar">
                <span class="lab-app-logo" aria-hidden="true"><span class="lab-app-initial">E</span></span>
                <strong class="lab-app-name">Entreprise exemple</strong>
                <span class="lab-app-tag">Démonstration · données fictives</span>
            </header>
            <div class="lab-app-body">
                @include('site.lab.sprint.'.$app['slug'])
            </div>
        </div>
    </section>

    <section class="shell lab-real-world">
        <p><strong>Et dans la vraie vie ?</strong> {{ $app['real_world'] }}</p>
        <p class="handover-formula"><strong>À la mise en production, vous recevez le code de votre application et tous les accès nécessaires, et on vous apprend à la faire évoluer avec l’IA.</strong></p>
        <div class="emet-cta">
            <a class="button button-gold" href="{{ route('pages.pricing') }}">Voir les tarifs</a>
            <a class="button button-outline" href="{{ route('lab.generator') }}">Voir le Lab à vos couleurs</a>
        </div>
    </section>

    @if (count($others) > 0)
        <nav class="shell lab-other-demos" aria-label="Les autres applications du sprint">
            @foreach ($others as $other)
                <a class="lab-other-demo" href="{{ route('lab.sprint', $other['slug']) }}"><span>{{ $other['number'] }}/7</span>{{ $other['title'] }} <span aria-hidden="true">→</span></a>
            @endforeach
        </nav>
    @endif
</main>
@endsection
