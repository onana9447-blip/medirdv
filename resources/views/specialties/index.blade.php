@extends('layouts.medical')

@section('title', 'Spécialités | Administration | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Spécialités</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Spécialités</h1>
                <p class="page-sub">Les spécialités médicales proposées dans l’annuaire et lors de la création des médecins.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">&larr; Administration</a>
                <a class="btn btn-primary" href="{{ route('admin.specialties.create') }}">Nouvelle spécialité</a>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error" role="alert" style="margin-bottom:16px;">
                <ul class="alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="panel" aria-labelledby="specialties-title">
            <div class="panel-head">
                <h2 id="specialties-title">Liste des spécialités</h2>
                <span class="count">{{ $specialties->total() }} au total</span>
            </div>
            @if($specialties->isNotEmpty())
                <div class="table-wrap">
                    <table class="table table-stack">
                        <thead>
                            <tr>
                                <th>Spécialité</th>
                                <th>Médecins</th>
                                <th>Visibilité</th>
                                <th><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($specialties as $specialty)
                                <tr>
                                    <td class="cell-main" data-label="Spécialité">
                                        {{ $specialty->name }}
                                        @if($specialty->description)
                                            <span class="cell-sub">{{ \Illuminate\Support\Str::limit($specialty->description, 110) }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Médecins">{{ $specialty->doctors_count }}</td>
                                    <td data-label="Visibilité">
                                        <span class="badge {{ $specialty->is_active ? 'badge-confirmed' : 'badge-neutral' }}">{{ $specialty->is_active ? 'Active' : 'Masquée' }}</span>
                                    </td>
                                    <td class="cell-actions" data-label="Actions">
                                        <span class="cell-action-group">
                                            <a class="btn btn-outline btn-sm" href="{{ route('admin.specialties.edit', $specialty) }}">Modifier</a>
                                            @if($specialty->doctors_count === 0)
                                                <form class="cell-inline-form" method="POST" action="{{ route('admin.specialties.destroy', $specialty) }}"
                                                      data-confirm-title="Supprimer cette spécialité ?"
                                                      data-confirm="La spécialité « {{ $specialty->name }} » sera définitivement supprimée de la plateforme. Cette action est irréversible."
                                                      data-confirm-ok="Supprimer la spécialité"
                                                      data-confirm-variant="danger">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger btn-sm" type="submit">Supprimer</button>
                                                </form>
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="panel-body">
                    {{ $specialties->links('pagination.medirdv') }}
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                    </span>
                    <h3>Aucune spécialité</h3>
                    <p>Créez une première spécialité pour organiser l’annuaire des médecins.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
