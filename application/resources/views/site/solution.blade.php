@extends('layouts.site')

@section('content')
@php
    $page = ['title' => $solution->name, 'description' => $solution->short_description, 'robots' => 'noindex,follow'];
    $normalize = static fn ($value): string => mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $value)) ?? '');
    $shortDescription = (string) $solution->short_description;
    $problem = (string) $solution->problem;
    $showProblem = trim($problem) !== '' && $normalize($problem) !== $normalize($shortDescription);
    $exclusions = collect($solution->exclusions ?? []);
    $pricingPolicy = 'Un prix ou un délai définitif sans validation humaine';
    $hasPricingPolicy = $exclusions->contains(fn ($exclusion): bool => $normalize($exclusion) === $normalize($pricingPolicy));
    $exclusions = $exclusions->reject(fn ($exclusion): bool => $normalize($exclusion) === $normalize($pricingPolicy))->values();
    $deliveryHint = trim((string) ($solution->delivery_hint ?? ''));
    if ($hasPricingPolicy && $normalize($deliveryHint) === $normalize('Le délai est confirmé après cadrage.')) {
        $deliveryHint = 'Le prix et le délai sont confirmés après cadrage et validation humaine du périmètre.';
    } elseif ($hasPricingPolicy) {
        $deliveryHint = trim($deliveryHint . ' ' . 'Le prix et le délai définitifs sont confirmés après validation humaine du périmètre.');
    }
@endphp
<main id="contenu" class="content-page">
    <section class="page-hero shell"><p class="eyebrow">{{ $solution->category }}</p><h1>{{ $solution->name }}</h1><p class="page-lead">{{ $solution->short_description }}</p>@if ($showProblem)<p>{{ $problem }}</p>@endif<a class="button button-gold" href="{{ route('requests.create.project', ['solution' => $solution->name]) }}">Décrire mon projet</a> <a class="button button-outline" href="{{ route('pages.contact') }}">Parler à ÉMET</a></section>
    <section class="section shell page-sections">
        <article class="content-card"><h2>Exemples et fonctions</h2><ul>@forelse ($solution->features ?? [] as $feature)<li>{{ $feature }}</li>@empty<li>Les fonctions sont définies pendant le cadrage avec le demandeur.</li>@endforelse</ul></article>
        <article class="content-card"><h2>Personnalisation</h2><p>{{ $solution->customization ?: 'Le périmètre est étudié selon votre activité, les personnes concernées et les outils existants.' }}</p></article>
        @if ($solution->options->isNotEmpty())<article class="content-card"><h2>Options configurables</h2><ul>@foreach ($solution->options as $option)<li><strong>{{ $option->name }}</strong>@if ($option->description) — {{ $option->description }}@endif</li>@endforeach</ul></article>@endif
        <article class="content-card"><h2>Protocole</h2><ol>@forelse ($solution->protocol ?? [] as $step)<li>{{ $step }}</li>@empty<li>Faisabilité, cadrage, réalisation, validation et transmission.</li>@endforelse</ol></article>
        <article class="content-card"><h2>À étudier</h2><p>{{ $deliveryHint ?: 'Les dépendances, contraintes et délais sont examinés au cadrage.' }}</p></article>
        @if ($exclusions->isNotEmpty())
            <article class="content-card"><h2>Éléments exclus du périmètre</h2><ul>@foreach ($exclusions as $exclusion)<li>{{ $exclusion }}</li>@endforeach</ul></article>
        @endif
    </section>
</main>
@endsection
