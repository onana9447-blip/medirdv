@extends('layouts.medical')

@section('title', 'Modifier une spécialité | Administration | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('admin.specialties.index') }}">Spécialités</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $specialty->name }}</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Modifier « {{ $specialty->name }} »</h1>
                <p class="page-sub">Mettez à jour le nom, la description ou la visibilité de la spécialité.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.specialties.index') }}">&larr; Spécialités</a>
            </div>
        </div>

        <div class="admin-form">
            <section class="panel">
                <div class="panel-head">
                    <h2>Informations de la spécialité</h2>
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
                    <form class="stack-form" method="POST" action="{{ route('admin.specialties.update', $specialty) }}">
                        @csrf
                        @method('PUT')
                        @include('specialties._form')
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
