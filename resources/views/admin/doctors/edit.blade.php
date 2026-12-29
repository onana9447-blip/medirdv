@extends('layouts.medical')

@section('title', 'Modifier un médecin | Administration | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('admin.doctors.index') }}">Médecins</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $doctor->user->name }}</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Modifier « {{ $doctor->user->name }} »</h1>
                <p class="page-sub">Mettez à jour le compte et la fiche publique du médecin.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.doctors.index') }}">&larr; Médecins</a>
                <a class="btn btn-outline" href="{{ route('doctors.show', $doctor) }}" target="_blank" rel="noopener">Voir la fiche publique</a>
            </div>
        </div>

        <div class="admin-form">
            <section class="panel">
                <div class="panel-head">
                    <h2>Informations du médecin</h2>
                    <span class="badge {{ $doctor->is_active ? 'badge-confirmed' : 'badge-neutral' }}">{{ $doctor->is_active ? 'Actif' : 'Inactif' }}</span>
                </div>
                <div class="panel-body">
                    @if($errors->any())
                        <div class="alert alert-error" role="alert" style="margin-bottom:16px;">
                            <ul class="alert-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form class="stack-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.doctors.update', $doctor) }}" autocomplete="off">
                        @csrf
                        @method('PATCH')
                        @include('admin.doctors._form')
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
