
@extends('admin.refonte.layout')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Gestion ÉMET</a>
    @include('admin.refonte.icon', ['icon' => 'chevron'])
    <a class="gestion-return-link" href="{{ $returnSection[1] }}">{{ $returnSection[0] }}</a>
    @include('admin.refonte.icon', ['icon' => 'chevron'])
    <span>{{ $lead->name }}</span>
@endsection

@section('content')
    @php
        $phone = preg_replace('/[^+0-9]/', '', $lead->phone ?? '');
        $showAppointment = $hasAppointmentSelection
            || $nextAppointment?->status === 'pending'
            || ($nextAppointment && ! $nextRequest);
    @endphp

    <header class="gestion-profile">
        <div class="gestion-profile-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::initials($lead->name)) }}</div>
        <div>
            <h1>{{ $lead->name }}</h1>
            @if ($lead->company || $lead->activity || $lead->profile)
                <p>{{ implode(' · ', array_filter([$lead->company?->name, $lead->activity, $lead->profile])) }}</p>
            @endif
            <div class="gestion-profile-contact">
                @if (filled($lead->email))
                    <a href="mailto:{{ $lead->email }}">@include('admin.refonte.icon', ['icon' => 'mail']){{ $lead->email }}</a>
                @else
                    <span>Aucun email fourni · rappel téléphonique uniquement</span>
                @endif
                @if ($phone)
                    <a href="tel:{{ $phone }}">@include('admin.refonte.icon', ['icon' => 'phone']){{ $lead->phone }}</a>
                @else
                    <span>Aucun téléphone fourni</span>
                @endif
            </div>
        </div>
    </header>

    <div class="gestion-profile-grid">
        <section class="gestion-card gestion-next" id="prochaine-action" aria-labelledby="next-heading">
            <div class="gestion-next-label">
                <span class="gestion-square gestion-square-gold">@include('admin.refonte.icon', ['icon' => $showAppointment ? 'calendar' : ($nextCallback && $phone ? 'phone' : 'inbox')])</span>
                <h2 id="next-heading">{{ $hasAppointmentSelection ? 'Rendez-vous sélectionné' : 'Prochaine action' }}</h2>
            </div>

            @if ($showAppointment && $nextAppointment)
                @include('admin.refonte.prospect-appointment', ['appointment' => $nextAppointment])
            @elseif ($hasAppointmentSelection)
                <h3>Rendez-vous indisponible dans ce dossier</h3>
            @elseif ($nextCallback && $phone)
                <h3>Rappel demandé</h3>
                <p>{{ $nextCallback->problem ?: $nextCallback->description }}</p>
                <div class="gestion-next-actions">
                    <a class="gestion-button gestion-button-primary" href="tel:{{ $phone }}">@include('admin.refonte.icon', ['icon' => 'phone']) Rappeler</a>
                    <small>{{ $lead->phone }}</small>
                </div>
            @elseif ($nextRequest)
                <h3>Demande à examiner</h3>
                <p>{{ \Illuminate\Support\Str::limit($nextRequest->description, 160) }}</p>
                <div class="gestion-next-actions">
                    <a class="gestion-button gestion-button-primary" href="#demande-{{ $nextRequest->id }}">Lire la demande @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
                </div>
            @elseif ($nextAppointment)
                <h3>Rendez-vous confirmé</h3>
                <p>{{ ucfirst(\App\Support\ParisTime::longFormat($nextAppointment->starts_at)) }} · {{ $nextAppointment->modeLabel() }}</p>
                <a class="gestion-text-link gestion-secondary-action" href="#historique-rendez-vous-{{ $nextAppointment->id }}">Voir le rendez-vous @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
            @else
                <h3>Aucune action immédiate</h3>
                <a class="gestion-text-link gestion-secondary-action" href="#taches">Voir les tâches de suivi @include('admin.refonte.icon', ['icon' => 'arrow'])</a>
            @endif
        </section>

        <section class="gestion-card gestion-history" aria-labelledby="historique-heading">
            <div class="gestion-card-heading"><h2 id="historique-heading">Historique du dossier</h2></div>
            <div class="gestion-timeline">
                @forelse ($timeline as $item)
                    @php
                        $isAppointment = $item instanceof \App\Models\Appointment;
                        $isRequest = $item instanceof \App\Models\ProjectRequest;
                    @endphp
                    <article class="gestion-timeline-item" id="{{ $isAppointment ? 'historique-rendez-vous' : ($isRequest ? 'demande' : 'devis') }}-{{ $item->id }}">
                        <span class="gestion-square {{ $isAppointment ? 'gestion-square-gold' : 'gestion-square-blue' }}">@include('admin.refonte.icon', ['icon' => $isAppointment ? 'calendar' : 'inbox'])</span>
                        <div>
                            @if ($isAppointment)
                                <h3>Rendez-vous demandé</h3>
                                <p>Créneau du {{ \App\Support\ParisTime::longFormat($item->starts_at) }} · {{ $item->modeLabel() }} · {{ $item->duration_minutes }} min</p>
                                @if (filled($item->notes)) <p>{{ $item->notes }}</p> @endif
                            @elseif ($isRequest)
                                <h3>{{ $item->request_type === 'callback' ? 'Demande de rappel reçue' : 'Demande de projet reçue' }}</h3>
                                <p>{{ $item->description }}</p>
                                <p><strong>Statut de la demande</strong> · {{ $leadStatuses[$item->status] ?? str_replace('_', ' ', $item->status) }}</p>
                                @if ($item->problem)
                                    <p><strong>{{ $item->request_type === 'callback' ? 'Motif de l’appel' : 'Problème signalé' }}</strong> · {{ $item->problem }}</p>
                                @endif
                                @if ($item->request_type === 'callback' && $item->workflow) <p><strong>Note laissée</strong> · {{ $item->workflow }}</p> @endif
                                @if ($item->requested_features) <p><strong>Fonctions demandées</strong> · {{ implode(', ', $item->requested_features) }}</p> @endif
                                @if ($item->request_type === 'assistant' && $item->assistant_transcript)
                                    <details><summary>Conversation transmise avec l’accord du visiteur</summary><p class="gestion-transcript">{{ $item->assistant_transcript }}</p></details>
                                @endif
                            @else
                                <h3>Devis à analyser</h3>
                                <p>{{ $item->provider ?: 'Prestataire non précisé' }} · {{ $item->quoted_amount ?: 'Montant non indiqué' }} · {{ $item->objective }}</p>
                                <p>Date du devis · {{ $item->quote_date?->format('d/m/Y') ?? 'Non indiquée' }}</p>
                                <p>Autorisation d’examen · {{ $item->transmission_authorized_at?->format('d/m/Y H:i') ?? 'Non enregistrée' }}</p>
                            @endif
                            @include('admin.refonte.date', ['date' => $item->created_at])
                        </div>
                        @if ($isAppointment)
                            <div class="gestion-timeline-status">@include('admin.refonte.appointment-badge', ['appointment' => $item])</div>
                        @endif
                    </article>
                @empty
                    <p class="gestion-empty">Aucun élément dans l’historique.</p>
                @endforelse
            </div>
        </section>



        <aside class="gestion-card gestion-lead-status" aria-labelledby="status-prospect-heading">
            <div class="gestion-card-heading"><h2 id="status-prospect-heading">Suivi du prospect</h2></div>
            <div class="gestion-lead-status-body">
                <span class="gestion-meta-label">Statut commercial du prospect</span>
                <span class="gestion-badge gestion-badge-info">{{ $leadStatuses[$lead->status] ?? 'Statut à vérifier' }}</span>
                <dl>
                    <dt>Fiche créée le</dt><dd>@include('admin.refonte.date', ['date' => $lead->created_at])</dd>
                    <dt>Source du prospect</dt>
                    <dd>{{ match ($lead->source) {
                        'site' => 'Site',
                        'rendez_vous' => 'Réservation sur le site',
                        'rappel_site' => 'Rappel demandé sur le site',
                        'assistant_site' => 'Assistant du site',
                        default => $lead->source ?: 'Non renseignée',
                    } }}</dd>
                    @if ($lead->company?->registration_number)
                        <dt>Immatriculation</dt><dd>{{ $lead->company->registration_number }}</dd>
                    @endif
                </dl>
                <details>
                    <summary>Modifier le statut du prospect</summary>
                    <form method="POST" action="{{ route('admin.leads.status', $lead) }}">
                        @csrf
                        <label for="gestion-lead-status-select">Statut commercial</label>
                        <select id="gestion-lead-status-select" name="status">
                            @foreach ($leadStatuses as $value => $label)
                                <option value="{{ $value }}" @selected($lead->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="gestion-button gestion-button-neutral" type="submit">Enregistrer le statut du prospect</button>
                    </form>
                </details>
            </div>
        </aside>
        <div class="gestion-lead-tools">
            @include('admin.refonte.lead-tools')
        </div>
    </div>
@endsection
