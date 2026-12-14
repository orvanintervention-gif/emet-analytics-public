{{-- Appel à l'action du site : voir les preuves chiffrées, puis prendre contact. --}}
@php($ctaTone = $tone ?? 'light')
<div class="emet-cta emet-cta-{{ $ctaTone }}">
    <a class="button button-gold" href="{{ route('projects.orvan.figures') }}" data-emet-cta="orvan-figures">Voir ORVAN en chiffres <span aria-hidden="true">→</span></a>
    @include('site.partials.booking-link', ['class' => 'button '.($ctaTone === 'dark' ? 'button-light-outline' : 'button-outline')])
    @include('site.partials.whatsapp-link')
</div>
