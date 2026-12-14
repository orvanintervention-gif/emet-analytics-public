{{--
    Galerie des exemples : UNIQUEMENT de vrais écrans d'application (LabExamples::published()). Plus aucun scénario
    en liste d'étapes (décision de Sasha, 25/11). Les écrans portent une marque fictive, jamais ÉMET.
--}}
<section class="shell lab-examples" id="exemples" aria-labelledby="lab-examples-title" data-lab-examples>
    <div class="lab-examples-head">
        <p class="eyebrow">Galerie · {{ count($examples) }} {{ count($examples) > 1 ? 'écrans' : 'écran' }} d’application</p>
        <h2 id="lab-examples-title">De vrais écrans, à essayer en un clic.</h2>
        <p>Chaque écran est une application de démonstration, sur des données fictives : cliquez directement dedans. La fonction montrée existe dans Martha, notre application de gestion, en production depuis septembre 2026 (dernière mise en ligne le 13/12/2026) et en développement actif. Votre application porte votre marque, pas la nôtre.</p>
    </div>

    @if (count($exampleCategories) > 1)
        <div class="lab-filter" role="group" aria-label="Filtrer les exemples par catégorie" data-lab-filter hidden>
            <button class="lab-filter-chip" type="button" data-category="tout" aria-pressed="true">Tout ({{ count($examples) }})</button>
            @foreach ($exampleCategories as $key => $label)
                <button class="lab-filter-chip" type="button" data-category="{{ $key }}" aria-pressed="false">{{ $label }} ({{ $exampleCounts[$key] ?? 0 }})</button>
            @endforeach
        </div>
        <p class="lab-filter-count" data-lab-filter-count aria-live="polite"></p>
    @endif

    <div class="lab-examples-grid">
        @foreach ($examples as $example)
            {{-- On clique DANS l'écran ; le guide est discret, à côté. --}}
            <article class="lab-example lab-example--screen" id="exemple-{{ $example['slug'] }}" data-lab-example data-slug="{{ $example['slug'] }}" data-category="{{ $example['category'] }}">
                <div class="lab-example-side">
                    <p class="lab-example-category">{{ \App\Support\LabExamples::categories()[$example['category']] }}</p>
                    <h3>{{ $example['title'] }}</h3>
                    <p>{{ $example['summary'] }}</p>
                    <p class="lab-guide-title">Essayez dans l’écran :</p>
                    <ol class="lab-guide" data-lab-guide>
                        @foreach ($example['goals'] as $index => $goal)
                            <li data-lab-goal="{{ $index }}">{{ $goal }}</li>
                        @endforeach
                    </ol>
                    <p class="lab-guide-done" data-lab-guide-done hidden>Parcours terminé ✓</p>
                    <button class="lab-reset" type="button" data-lab-reset hidden>Recommencer l’exemple</button>
                    @if ($example['ai'])
                        <p class="lab-example-ai">{{ \App\Support\LabExamples::aiSentence($example['ai']) }}</p>
                    @endif
                </div>
                @include('site.lab.screens.'.$example['screen'])
            </article>
        @endforeach
    </div>
</section>
