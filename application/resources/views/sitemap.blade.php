<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ([route('home'), route('offers.founder'), route('offers.custom'), route('pages.immersion'), route('pages.environment'), route('pages.other'), route('projects.index'), route('projects.martha'), route('projects.orvalead'), route('projects.orvan.figures'), ...array_map(fn ($tool) => route($tool['route']), array_values(array_filter(\App\Support\LabTools::released(), fn ($tool) => ! str_starts_with($tool['route'], 'lab.')))), route('pages.method'), route('pages.autonomy'), route('pages.var'), route('pages.contact'), route('pages.faq'), route('pages.about'), route('pages.sasha'), route('pages.digital-aids'), route('pages.pricing'), route('playables.index'), ...array_map(fn ($slug) => route('playables.show', $slug), array_keys(\App\Support\PlayablePages::published())), route('needs.quote'), route('needs.planning'), route('pages.comparison'), route('particuliers'), route('particuliers.terms'), route('machine')] as $url)
        <url><loc>{{ $url }}</loc></url>
    @endforeach
    @foreach ($legalPages as $url)<url><loc>{{ $url }}</loc></url>@endforeach
    @foreach ($solutions as $solution)<url><loc>{{ route('solutions.show', $solution) }}</loc><lastmod>{{ $solution->updated_at->toAtomString() }}</lastmod></url>@endforeach
    @foreach ($projects as $project)<url><loc>{{ route('projects.show', $project->slug) }}</loc><lastmod>{{ $project->updated_at->toAtomString() }}</lastmod></url>@endforeach
</urlset>
