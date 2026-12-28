@extends('layouts.medical')

@section('title', 'Trouver un médecin | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <div class="page-head">
            <div>
                <p class="eyebrow">Annuaire</p>
                <h1 class="page-title">Trouver un médecin</h1>
                <p class="page-sub">Filtrez par nom ou par spécialité pour consulter les profils et les disponibilités des praticiens.</p>
            </div>
        </div>

        <form class="panel filter-panel" action="{{ route('doctors.index') }}" method="GET" aria-label="Filtrer les médecins">
            <div class="filter-form">
                <div class="field">
                    <label for="q">Nom du médecin</label>
                    <input id="q" class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Ex. : Dr Démo 2" autocomplete="off">
                </div>
                <div class="field">
                    <label for="specialty">Spécialité</label>
                    <select id="specialty" class="select" name="specialty">
                        <option value="">Toutes les spécialités</option>
                        @foreach($specialties as $s)
                            <option value="{{ $s->id }}" @selected((string) request('specialty') === (string) $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                    Rechercher
                </button>
                @if(request()->filled('q') || request()->filled('specialty'))
                    <a class="btn btn-ghost" href="{{ route('doctors.index') }}">Réinitialiser</a>
                @endif
            </div>
        </form>

        <div class="result-summary">
            <h2 class="sr-only">Résultats de la recherche</h2>
            <span>
                @if($doctors->total() === 0)
                    Aucun médecin trouvé
                @else
                    {{ $doctors->total() }} {{ $doctors->total() > 1 ? 'médecins disponibles' : 'médecin disponible' }}
                    @if(request()->filled('q'))
                        pour « {{ request('q') }} »
                    @endif
                @endif
            </span>
            @if($doctors->hasPages())
                <span>Page {{ $doctors->currentPage() }} sur {{ $doctors->lastPage() }}</span>
            @endif
        </div>

        @if($doctors->isNotEmpty())
            <div class="doctor-grid">
                @foreach($doctors as $doctor)
                    @include('doctors.partials.card', ['doctor' => $doctor])
                @endforeach
            </div>
            {{ $doctors->links('pagination.medirdv') }}
        @else
            <div class="panel">
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                    </span>
                    <h3>Aucun médecin ne correspond à votre recherche</h3>
                    <p>Essayez un autre nom ou une autre spécialité, ou affichez à nouveau tout l’annuaire.</p>
                    <a class="btn btn-primary" href="{{ route('doctors.index') }}">Effacer les filtres</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
