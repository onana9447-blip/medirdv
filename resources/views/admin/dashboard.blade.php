@extends('layouts.medical')

@section('title', 'Administration | MediRendezVous')

@section('content')
@php
    $badges = [
        'pending' => ['En attente', 'badge-pending'],
        'confirmed' => ['Confirmé', 'badge-confirmed'],
        'completed' => ['Terminé', 'badge-completed'],
        'cancelled' => ['Annulé', 'badge-cancelled'],
    ];
    $stats = [
        ['Patients', $patients],
        ['Médecins', $doctorsCount],
        ['Rendez-vous', $appointmentsCount],
        ['En attente', $pending],
        ['Confirmés', $confirmed],
        ['Annulés', $cancelled],
    ];
@endphp

<div class="page-shell">
    <div class="container">
        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Vue d’ensemble</h1>
                <p class="page-sub">L’activité de la plateforme en un coup d’œil : comptes, médecins et demandes récentes.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.doctors.index') }}">Médecins</a>
                <a class="btn btn-outline" href="{{ route('admin.specialties.index') }}">Spécialités</a>
                <a class="btn btn-outline" href="{{ route('admin.appointments.index') }}">Tous les rendez-vous</a>
                <a class="btn btn-outline" href="{{ route('admin.email.edit') }}">Paramètres email</a>
                <a class="btn btn-outline" href="{{ route('admin.payment.edit') }}">Paiements</a>
            </div>
        </div>

        <div class="stat-grid stat-grid-6">
            @foreach($stats as [$label, $value])
                <div class="stat-card {{ $label === 'En attente' && $value > 0 ? 'is-accent' : '' }}">
                    <span class="stat-label">{{ $label }}</span>
                    <span class="stat-value">{{ $value }}</span>
                </div>
            @endforeach
        </div>

        <div class="admin-columns">
            <section class="panel" aria-labelledby="recent-title">
                <div class="panel-head">
                    <h2 id="recent-title">Rendez-vous récents</h2>
                    <span class="count">{{ $recent->count() }} derniers</span>
                </div>
                @if($recent->isNotEmpty())
                    <div class="table-wrap">
                        <table class="table table-stack">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Médecin</th>
                                    <th>Statut</th>
                                    <th><span class="sr-only">Action</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent as $a)
                                    @php [$label, $badgeClass] = $badges[$a->status] ?? [ucfirst($a->status), 'badge-neutral']; @endphp
                                    <tr>
                                        <td class="cell-primary cell-main">{{ $a->starts_at->format('d/m/Y · H:i') }}</td>
                                        <td data-label="Patient">{{ $a->patient->name }}</td>
                                        <td data-label="Médecin">{{ $a->doctor->user->name }}<span class="cell-sub">{{ $a->doctor->specialty->name }}</span></td>
                                        <td data-label="Statut"><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                                        @if($a->status === 'pending')
                                            <td class="cell-actions" data-label="Action">
                                                <form class="cell-inline-form" method="POST" action="{{ route('admin.appointments.status', $a) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button class="btn btn-sm btn-primary" type="submit">Confirmer</button>
                                                </form>
                                            </td>
                                        @endif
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
                        <h3>Aucun rendez-vous enregistré</h3>
                        <p>Les demandes des patients apparaîtront ici dès leur création.</p>
                    </div>
                @endif
            </section>

            <section class="panel" aria-labelledby="doctors-title">
                <div class="panel-head">
                    <h2 id="doctors-title">Médecins</h2>
                    <span class="count">{{ $doctors->count() }} affichés</span>
                </div>
                <div class="panel-body">
                    @forelse($doctors as $d)
                        <div class="list-row">
                            <div class="list-person">
                                <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($d->user->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $d->user->name }}</strong>
                                    <span>{{ $d->specialty->name }}</span>
                                </div>
                            </div>
                            <span class="badge {{ $d->is_active ? 'badge-confirmed' : 'badge-neutral' }}">{{ $d->is_active ? 'Actif' : 'Inactif' }}</span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <h3>Aucun médecin</h3>
                            <p>Les médecins ajoutés à la plateforme seront listés ici.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
