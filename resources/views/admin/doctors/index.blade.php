@extends('layouts.medical')

@section('title', 'Médecins | Administration | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Médecins</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Médecins</h1>
                <p class="page-sub">Ajoutez des praticiens, modifiez leurs informations ou activez et désactivez leur fiche publique.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">&larr; Administration</a>
                <a class="btn btn-primary" href="{{ route('admin.doctors.create') }}">Ajouter un médecin</a>
            </div>
        </div>

        <section class="panel" aria-labelledby="doctors-list-title">
            <div class="panel-head">
                <h2 id="doctors-list-title">Équipe médicale</h2>
                <span class="count">{{ $doctors->total() }} au total</span>
            </div>
            @if($doctors->isNotEmpty())
                <div class="table-wrap">
                    <table class="table table-stack">
                        <thead>
                            <tr>
                                <th>Médecin</th>
                                <th>Spécialité</th>
                                <th>Tarif</th>
                                <th>Rendez-vous</th>
                                <th>Statut</th>
                                <th><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($doctors as $doctor)
                                <tr>
                                    <td class="cell-primary cell-main">
                                        {{ $doctor->user->name }}
                                        <span class="cell-sub">{{ $doctor->user->email }}</span>
                                    </td>
                                    <td data-label="Spécialité">{{ $doctor->specialty->name }}</td>
                                    <td data-label="Tarif">{{ number_format((float) $doctor->consultation_fee, 0, ',', ' ') }} MAD</td>
                                    <td data-label="Rendez-vous">{{ $doctor->appointments_count }}</td>
                                    <td data-label="Statut">
                                        <span class="badge {{ $doctor->is_active ? 'badge-confirmed' : 'badge-neutral' }}">{{ $doctor->is_active ? 'Actif' : 'Inactif' }}</span>
                                    </td>
                                    <td class="cell-actions" data-label="Actions">
                                        <span class="cell-action-group">
                                            <a class="btn btn-outline btn-sm" href="{{ route('admin.doctors.edit', $doctor) }}">Modifier</a>
                                            <form class="cell-inline-form" method="POST" action="{{ route('admin.doctors.toggle', $doctor) }}"
                                                  @if($doctor->is_active)
                                                      data-confirm-title="Désactiver ce médecin ?"
                                                      data-confirm="La fiche de {{ $doctor->user->name }} ne sera plus visible dans l’annuaire et les patients ne pourront plus envoyer de nouvelles demandes. Les rendez-vous déjà enregistrés sont conservés."
                                                      data-confirm-ok="Désactiver le médecin"
                                                      data-confirm-variant="danger"
                                                  @else
                                                      data-confirm-title="Réactiver ce médecin ?"
                                                      data-confirm="La fiche de {{ $doctor->user->name }} redeviendra visible dans l’annuaire public et les patients pourront à nouveau réserver un créneau."
                                                      data-confirm-ok="Réactiver le médecin"
                                                  @endif>
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm {{ $doctor->is_active ? 'btn-outline-danger' : 'btn-soft' }}" type="submit">{{ $doctor->is_active ? 'Désactiver' : 'Activer' }}</button>
                                            </form>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="panel-body">
                    {{ $doctors->links('pagination.medirdv') }}
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20c.8-3.6 3.7-5.5 7.5-5.5s6.7 1.9 7.5 5.5"/></svg>
                    </span>
                    <h3>Aucun médecin</h3>
                    <p>Ajoutez un premier médecin pour qu’il apparaisse dans l’annuaire.</p>
                    <a class="btn btn-primary" href="{{ route('admin.doctors.create') }}">Ajouter un médecin</a>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
