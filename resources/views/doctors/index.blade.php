@extends('layouts.medical')

@section('title', 'Trouver un médecin | MediRendezVous')
@section('body_class', 'page-annuaire')

@section('content')
<div class="ann-page">
    <div class="container">
        <section class="ann-shell" aria-labelledby="ann-title">
            <p class="ann-kicker">MediRendezVous <span>&mdash; Annuaire</span></p>
            <h1 class="ann-title" id="ann-title">Trouvez votre médecin,<br><em>en quelques clics.</em></h1>
            <p class="ann-lead">Filtrez par nom ou par spécialité pour consulter les profils et les disponibilités des praticiens.</p>

            <form class="ann-search" action="{{ route('doctors.index') }}" method="GET" aria-label="Filtrer les médecins" role="search">
                <div class="ann-field ann-field-name">
                    <label for="q">Nom du médecin</label>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Ex. : Dr Benjelloun ou Cardiologie" autocomplete="off">
                </div>
                <div class="ann-field ann-field-specialty">
                    <label for="specialty">Spécialité</label>
                    <select id="specialty" name="specialty">
                        <option value="">Toutes les spécialités</option>
                        @foreach($specialties as $s)
                            <option value="{{ $s->id }}" @selected((string) request('specialty') === (string) $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="ann-search-btn" type="submit">Rechercher</button>
            </form>

            <ul class="ann-pills" aria-label="Filtrer par spécialité">
                <li>
                    <a class="ann-pill {{ request()->filled('specialty') ? '' : 'is-active' }}" href="{{ route('doctors.index', array_filter(['q' => request('q')])) }}">Toutes</a>
                </li>
                @foreach($specialties as $s)
                    <li>
                        <a class="ann-pill {{ (string) request('specialty') === (string) $s->id ? 'is-active' : '' }}" href="{{ route('doctors.index', array_filter(['q' => request('q'), 'specialty' => $s->id])) }}">{{ $s->name }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="ann-summary">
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
                <div class="ann-grid">
                    @foreach($doctors as $doctor)
                        @include('doctors.partials.card-annuaire', ['doctor' => $doctor])
                    @endforeach
                </div>
                {{ $doctors->links('pagination.medirdv') }}
            @else
                <div class="ann-empty">
                    <span class="ann-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                    </span>
                    <h3>Aucun médecin ne correspond à votre recherche</h3>
                    <p>Essayez un autre nom ou une autre spécialité, ou affichez à nouveau tout l’annuaire.</p>
                    <a class="ann-card-btn ann-empty-btn" href="{{ route('doctors.index') }}">Effacer les filtres</a>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
