@php($scheduleTitleId = $compact ? 'home-founder-pricing-title' : 'founder-pricing-title')
<div class="founder-pricing-calendar {{ $compact ? 'is-compact' : '' }}" id="calendrier-tarifaire" aria-labelledby="{{ $scheduleTitleId }}">
    <div class="founder-pricing-calendar-heading">
        <p class="eyebrow">Calendrier tarifaire public · Europe/Paris</p>
        <h2 id="{{ $scheduleTitleId }}">{{ ucfirst($founderPricing['stage_count_words']) }} tarifs.<br><em>{{ ucfirst($founderPricing['increase_count_words']) }} hausses datées à l’avance.</em></h2>
        <p>Les dates sont annoncées à l’avance et ne dépendent pas du nombre de clients. Chaque changement de tarif intervient à 00 h 00, heure de Paris, à la date indiquée. Le tarif final s’applique ensuite sans nouvelle hausse.</p>
    </div>
    <ol class="founder-pricing-stages">
        @foreach ($founderPricing['stages'] as $index => $stage)
            <li class="founder-pricing-stage {{ $stage['is_active'] ? 'is-active' : '' }} {{ $stage['is_opening'] ? 'is-opening' : '' }} {{ $stage['is_final'] ? 'is-final' : '' }}">
                <span class="founder-pricing-stage-number">Palier {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <strong>{{ $stage['price_label'] }} €</strong>
                <span class="founder-pricing-stage-period">{{ $stage['period_label'] }}</span>
                <small>{{ $stage['state_label'] }}</small>
            </li>
        @endforeach
    </ol>
    <p class="founder-pricing-calendar-note">Ces prix concernent l’Édition Fondateur et son premier périmètre. TVA non applicable, art. 293 B du CGI (franchise en base). Les besoins hors de l’offre, les coûts d’usage et les modalités de réalisation sont précisés par écrit avant tout engagement.</p>
</div>
