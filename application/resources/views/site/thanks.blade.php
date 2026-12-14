@extends('layouts.site')

@section('content')
@php($page = ['title' => 'Demande enregistrée — ÉMET Analytics', 'description' => 'Confirmation de votre demande envoyée à ÉMET Analytics.', 'draft' => true])
<main id="contenu" class="content-page" @if ($conversionToken) data-emet-conversion="lead" data-emet-conversion-id="{{ $conversionToken }}" data-emet-conversion-type="{{ $type }}" @endif>
    <section class="page-hero shell success-page"><p class="eyebrow">Demande enregistrée</p><h1>Merci, votre demande est enregistrée.</h1>
        @if ($type === 'callback')<p class="page-lead">Votre demande de rappel est enregistrée. Nous vous rappelons dans la journée ouvrée. Une demande reçue hors de nos horaires est rappelée le prochain jour ouvré.</p>
        @elseif ($type === 'apercu')<p class="page-lead">Votre demande d’aperçu est enregistrée. Nous préparons la démonstration à vos couleurs ; elle est vérifiée par notre équipe, puis envoyée à l’adresse indiquée, sous un jour ouvré. Aucun paiement n’est demandé, et nous ne vous relancerons pas.</p>
        @elseif ($type === 'appointment')<p class="page-lead">Votre demande de rendez-vous est enregistrée. Le créneau n’est pas encore confirmé : nous vous écrivons par e-mail pour le confirmer, ou pour vous en proposer un autre. Aucun paiement n’est demandé.</p>
        @elseif ($type === 'estimate')<p class="page-lead">Votre estimation indicative a été transmise avec les options choisies. Toute fourchette reste conditionnelle à une validation humaine ; la TVA n’est pas applicable (art. 293 B du CGI) et le devis confirmera le montant final.</p>@if(is_array($estimateResult))<div class="estimate-result"><span class="result-kicker">{{ $estimateResult['complexity'] === 'étude_technique' ? 'Étude technique' : 'Complexité indicative' }}</span><h2>{{ str_replace('_', ' ', ucfirst($estimateResult['complexity'] ?? 'à cadrer')) }}</h2>@if(($estimateResult['estimate_min'] ?? null) !== null && ($estimateResult['estimate_max'] ?? null) !== null)<p>Fourchette indicative : {{ number_format((float) $estimateResult['estimate_min'], 0, ',', ' ') }} € à {{ number_format((float) $estimateResult['estimate_max'], 0, ',', ' ') }} €, à confirmer après étude.</p>@else<p>La fourchette de prix sera établie après cadrage.</p>@endif<p>Une validation humaine est nécessaire avant toute proposition définitive.</p></div>@endif
        @elseif ($type === 'founder')<p class="page-lead">Votre demande de préparation de l’Édition Fondateur est enregistrée. Ce n’est pas une commande confirmée et aucun paiement n’a été demandé. ÉMET vérifiera votre sélection, le périmètre et les conditions définitives avant de vous adresser une proposition.</p>
        @elseif ($type === 'custom')<p class="page-lead">Votre demande d’étude pour une application sur mesure est enregistrée. ÉMET examinera le besoin avant de vous proposer un périmètre et un chiffrage.</p>
        @elseif ($type === 'quote')<p class="page-lead">Votre demande de comparaison est enregistrée comme devis à analyser. Aucune économie ou équivalence n’est présumée avant l’étude du périmètre.</p>
        @else<p class="page-lead">La demande est enregistrée. Elle sera examinée pendant les jours ouvrés; une personne vérifiera le périmètre avant de proposer un prix ou un délai définitif.</p>@endif
        @if (! in_array($type, ['callback', 'apercu'], true))<p>Première réponse écrite sous 24 h ouvrées, à l’adresse e-mail indiquée dans votre demande.</p>@endif
        <a class="button button-gold" href="{{ route('home') }}">Retour à l’accueil</a>
    </section>
</main>
@endsection
