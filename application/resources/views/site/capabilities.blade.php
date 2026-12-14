@extends('layouts.site')

@section('content')
<main id="contenu" class="content-page">
    <section class="page-hero shell"><p class="eyebrow">Création numérique sur mesure</p><h1>Parlons de ce que vous voulez rendre possible.</h1><p class="page-lead">Applications, plateformes, outils métier ou intégrations : ce catalogue donne des idées de départ. Nous pouvons aussi étudier un projet qui combine plusieurs besoins ou sort de ces exemples.</p></section>
    <section class="section shell"><div class="capability-grid capability-grid-wide">
        @forelse ($solutions as $solution)
            <a class="capability-card" href="{{ route('solutions.show', $solution) }}"><span class="cap-icon">{{ mb_strtoupper(mb_substr($solution->name, 0, 1)) }}</span><span><strong>{{ $solution->name }}</strong><small>{{ $solution->short_description }}</small></span><span class="cap-plus" aria-hidden="true">→</span></a>
        @empty
            <p>Le catalogue est en cours de configuration. Vous pouvez quand même décrire une idée libre.</p>
        @endforelse
    </div><div class="capability-note"><p>Votre idée ne figure pas ici ? <a class="text-link" href="{{ route('requests.create.idea') }}">Racontez-nous ce que vous souhaitez créer.</a></p></div></section>
</main>
@endsection
