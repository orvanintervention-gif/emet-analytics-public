@extends('layouts.site')

@section('content')
<main id="contenu" class="content-page playable-page">
    <section class="page-hero shell">
        <p class="eyebrow">Exemples à essayer</p>
        <h1>Une règle, <em>un essai.</em></h1>
        <p class="page-lead">Chaque exemple part d’une règle de travail précise : vous la lisez, vous l’essayez, et vous voyez quand un outil simple suffit. Sans inscription, sur des données fictives.</p>
    </section>
    @foreach (\App\Support\PlayablePages::FAMILIES as $family => $label)
        @php($pages = array_filter($playables, fn ($page) => $page['family'] === $family))
        @if (count($pages) > 0)
            <section class="section shell" aria-labelledby="family-{{ $family }}">
                <h2 id="family-{{ $family }}" class="playable-family">{{ $label }}</h2>
                <div class="entry-grid">
                    @foreach ($pages as $slug => $page)
                        <article class="entry-card"><h3>{{ $page['title'] }}</h3><p>{{ $page['answer'] }}</p><a class="inline-link" href="{{ route('playables.show', $slug) }}">Essayer la règle <span aria-hidden="true">→</span></a></article>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
</main>
@endsection
