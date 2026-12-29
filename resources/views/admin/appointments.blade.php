@extends('layouts.medical')

@section('title', 'Rendez-vous | Administration | MediRendezVous')

@section('content')
@php
    $badges = [
        'pending' => ['En attente', 'badge-pending'],
        'confirmed' => ['Confirmé', 'badge-confirmed'],
        'completed' => ['Terminé', 'badge-completed'],
        'cancelled' => ['Annulé', 'badge-cancelled'],
    ];
    $tabs = ['all' => 'Tous', 'pending' => 'En attente', 'confirmed' => 'Confirmés', 'completed' => 'Terminés', 'cancelled' => 'Annulés'];
    $total = $counts->sum();
@endphp

<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Rendez-vous</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Rendez-vous</h1>
                <p class="page-sub">Suivez toutes les demandes de la plateforme et faites évoluer leur statut.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">&larr; Administration</a>
            </div>
        </div>

        <section class="panel" aria-labelledby="all-appointments-title">
            <div class="panel-head">
                <h2 id="all-appointments-title">Tous les rendez-vous</h2>
                <span class="count">{{ $appointments->total() }} affichés</span>
            </div>
            <div class="panel-body" style="padding-bottom:0;">
                <div class="filter-pills" role="navigation" aria-label="Filtrer par statut">
                    @foreach($tabs as $key => $label)
                        @php
                            $isAll = $key === 'all';
                            $active = $isAll ? $status === null : $status === $key;
                            $count = $isAll ? $total : (int) ($counts[$key] ?? 0);
                        @endphp
                        <a class="filter-pill {{ $active ? 'is-active' : '' }}" href="{{ $isAll ? route('admin.appointments.index') : route('admin.appointments.index', ['statut' => $key]) }}">{{ $label }} <span>{{ $count }}</span></a>
                    @endforeach
                </div>
            </div>
            @if($appointments->isNotEmpty())
                <div class="table-wrap">
                    <table class="table table-stack">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Médecin</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $a)
                                @php
                                    [$label, $badgeClass] = $badges[$a->status] ?? [ucfirst($a->status), 'badge-neutral'];
                                    if ($a->payment_status === 'paid') {
                                        $payLabel = 'Payé';
                                        $payClass = 'badge-paid';
                                    } elseif ($a->payment_method === 'clinic') {
                                        $payLabel = 'À régler à la clinique';
                                        $payClass = 'badge-pending';
                                    } elseif (in_array($a->status, ['confirmed', 'completed'], true)) {
                                        $payLabel = 'Non payé';
                                        $payClass = 'badge-pending';
                                    } else {
                                        $payLabel = '—';
                                        $payClass = null;
                                    }
                                @endphp
                                <tr>
                                    <td class="cell-primary cell-main">{{ $a->starts_at->format('d/m/Y · H:i') }}</td>
                                    <td data-label="Patient">
                                        {{ $a->patient->name }}
                                        @if($a->reason)
                                            <span class="cell-sub">{{ \Illuminate\Support\Str::limit($a->reason, 60) }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Médecin">{{ $a->doctor->user->name }}<span class="cell-sub">{{ $a->doctor->specialty->name }}</span></td>
                                    <td data-label="Statut"><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                                    <td data-label="Paiement">
                                        @if($payClass)
                                            <span class="badge {{ $payClass }}">{{ $payLabel }}</span>
                                        @else
                                            <span class="cell-empty">—</span>
                                        @endif
                                    </td>
                                    <td class="cell-actions" data-label="Actions">
                                        @if(in_array($a->status, ['pending', 'confirmed'], true))
                                            <div class="cell-action-group">
                                                @if($a->status === 'pending')
                                                    <form class="cell-inline-form" method="POST" action="{{ route('admin.appointments.status', $a) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button class="btn btn-primary btn-sm" type="submit">Confirmer</button>
                                                    </form>
                                                    <form class="cell-inline-form" method="POST" action="{{ route('admin.appointments.status', $a) }}"
                                                          data-confirm-title="Refuser la demande de rendez-vous ?"
                                                          data-confirm="La demande de {{ $a->patient->name }} pour le {{ $a->starts_at->format('d/m/Y à H:i') }} avec {{ $a->doctor->user->name }} sera annulée et le créneau redeviendra disponible. Un email sera envoyé au patient pour l’en informer."
                                                          data-confirm-ok="Refuser la demande"
                                                          data-confirm-variant="danger">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button class="btn btn-outline-danger btn-sm" type="submit">Refuser</button>
                                                    </form>
                                                @else
                                                    <form class="cell-inline-form" method="POST" action="{{ route('admin.appointments.status', $a) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="completed">
                                                        <button class="btn btn-soft btn-sm" type="submit">Terminé</button>
                                                    </form>
                                                    <form class="cell-inline-form" method="POST" action="{{ route('admin.appointments.status', $a) }}"
                                                          data-confirm-title="Annuler ce rendez-vous confirmé ?"
                                                          data-confirm="Le rendez-vous de {{ $a->patient->name }} prévu le {{ $a->starts_at->format('d/m/Y à H:i') }} avec {{ $a->doctor->user->name }} sera annulé. Un email sera envoyé au patient et le créneau redeviendra disponible."
                                                          data-confirm-ok="Annuler le rendez-vous"
                                                          data-confirm-variant="danger">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button class="btn btn-outline-danger btn-sm" type="submit">Annuler</button>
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
                <div class="panel-body">
                    {{ $appointments->links('pagination.medirdv') }}
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/></svg>
                    </span>
                    <h3>Aucun rendez-vous</h3>
                    <p>Aucune demande ne correspond à ce filtre pour le moment.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
