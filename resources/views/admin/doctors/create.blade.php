@extends('layouts.medical')

@section('title', 'Ajouter un médecin | Administration | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('admin.doctors.index') }}">Médecins</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Ajouter</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Ajouter un médecin</h1>
                <p class="page-sub">Créez le compte du praticien et sa fiche publique. Des horaires par défaut (lundi–vendredi, 09:00–17:00) seront ajoutés, qu’il pourra modifier.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.doctors.index') }}">&larr; Médecins</a>
            </div>
        </div>

        <div class="admin-form">
            <section class="panel">
                <div class="panel-head">
                    <h2>Informations du médecin</h2>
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
                    <form class="stack-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.doctors.store') }}" autocomplete="off">
                        @csrf
                        @include('admin.doctors._form')
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
