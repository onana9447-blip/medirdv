@extends('layouts.medical')

@section('title', 'Tableau de bord | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <div class="panel">
            <div class="panel-body">
                <p class="eyebrow">Mon espace</p>
                <h1 class="page-title">Vous êtes connecté</h1>
                <p class="page-sub">Ouvrez votre espace personnel pour retrouver vos rendez-vous.</p>
                <a class="btn btn-primary" href="{{ route('dashboard') }}">Ouvrir mon espace</a>
            </div>
        </div>
    </div>
</div>
@endsection
