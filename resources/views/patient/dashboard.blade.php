@extends('layouts.medical')

@section('title', 'Mon espace patient | MediRendezVous')

@section('content')
@php
    $badges = [
        'pending' => ['En attente', 'badge-pending'],
        'confirmed' => ['Confirmé', 'badge-confirmed'],
        'completed' => ['Terminé', 'badge-completed'],
        'cancelled' => ['Annulé', 'badge-cancelled'],
    ];
@endphp

<div class="page-shell">
    <div class="container">
        <div class="page-head">
            <div>
                <p class="eyebrow">Espace patient</p>
                <h1 class="page-title">Bonjour, {{ auth()->user()->name }}</h1>
                <p class="page-sub">Vos rendez-vous, leur paiement et leur statut, au même endroit.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('profile.edit') }}">Mon profil</a>
                <a class="btn btn-primary" href="{{ route('doctors.index') }}">
                    Trouver un médecin
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>

        <div class="stat-grid">
            <div class="stat-card is-accent">
                <span class="stat-label">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/></svg>
                    À venir
                </span>
                <span class="stat-value">{{ $upcoming->count() }}</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/></svg>
                    En attente
                </span>
                <span class="stat-value">{{ $pending }}</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                    Confirmés
                </span>
                <span class="stat-value">{{ $confirmed }}</span>
            </div>
        </div>

        <section class="panel" aria-labelledby="appointments-title">
            <div class="panel-head">
                <h2 id="appointments-title">Mes rendez-vous</h2>
                <span class="count">{{ $appointments->count() }} au total</span>
            </div>

            @if($appointments->isNotEmpty())
                <div class="table-wrap">
                    <table class="table table-stack">
                        <thead>
                            <tr>
                                <th>Médecin</th>
                                <th>Date</th>
                                <th>Motif</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $a)
                                @php
                                    [$label, $badgeClass] = $badges[$a->status] ?? [ucfirst($a->status), 'badge-neutral'];
                                    $canCancel = $a->status === 'pending' && $a->starts_at->gt(now()->addHours(24));
                                    $canPay = $a->status === 'confirmed' && $a->payment_status !== 'paid';
                                    $canReview = in_array($a->status, ['confirmed', 'completed'], true) && !in_array($a->doctor_id, $reviewedDoctorIds, true);
                                    $hasActions = $canPay || $canReview || $canCancel;

                                    if ($a->payment_status === 'paid') {
                                        $payLabel = 'Payé';
                                        $payClass = 'badge-paid';
                                        $paySub = $a->payment_method === 'card' ? 'Carte bancaire' : null;
                                    } elseif ($a->payment_method === 'clinic') {
                                        $payLabel = 'À régler à la clinique';
                                        $payClass = 'badge-pending';
                                        $paySub = null;
                                    } elseif (in_array($a->status, ['confirmed', 'completed'], true)) {
                                        $payLabel = 'Non payé';
                                        $payClass = 'badge-pending';
                                        $paySub = null;
                                    } else {
                                        $payLabel = '—';
                                        $payClass = null;
                                        $paySub = null;
                                    }
                                @endphp
                                <tr>
                                    <td class="cell-primary cell-main">
                                        {{ $a->doctor->user->name }}
                                        <span class="cell-sub">{{ $a->doctor->specialty->name }}</span>
                                    </td>
                                    <td data-label="Date">{{ $a->starts_at->format('d/m/Y · H:i') }}</td>
                                    <td data-label="Motif">{{ $a->reason ? Str::limit($a->reason, 50) : '—' }}</td>
                                    <td data-label="Statut"><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                                    <td data-label="Paiement">
                                        @if($payClass)
                                            <span class="badge {{ $payClass }}">{{ $payLabel }}</span>
                                            @if($paySub)
                                                <span class="cell-sub">{{ $paySub }}</span>
                                            @endif
                                        @else
                                            <span class="cell-empty">—</span>
                                        @endif
                                    </td>
                                    <td class="cell-actions" data-label="Actions">
                                        @if($hasActions)
                                            <div class="cell-action-group">
                                                @if($canPay)
                                                    <a class="btn btn-sm btn-primary" href="{{ route('patient.appointments.payment.show', $a) }}">Payer</a>
                                                @endif
                                                @if($canReview)
                                                    <a class="btn btn-sm btn-outline" href="{{ route('doctors.show', $a->doctor) }}#avis">Laisser un avis</a>
                                                @endif
                                                @if($canCancel)
                                                    <form class="cell-inline-form" method="POST" action="{{ route('patient.appointments.cancel', $a) }}"
                                                          data-confirm-title="Annuler ce rendez-vous ?"
                                                          data-confirm="Votre rendez-vous du {{ $a->starts_at->format('d/m/Y à H:i') }} avec {{ $a->doctor->user->name }} ({{ $a->doctor->specialty->name }}) sera annulé et le créneau redeviendra disponible. Un email récapitulatif vous sera envoyé."
                                                          data-confirm-ok="Annuler le rendez-vous"
                                                          data-confirm-variant="danger">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Annuler</button>
                                                    </form>
                                                @endif
                                            </div>
                                        @else
                                            <span class="cell-empty">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/></svg>
                    </span>
                    <h3>Aucun rendez-vous pour le moment</h3>
                    <p>Choisissez un médecin dans l’annuaire pour envoyer votre première demande de rendez-vous.</p>
                    <a class="btn btn-primary" href="{{ route('doctors.index') }}">Trouver un médecin</a>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
