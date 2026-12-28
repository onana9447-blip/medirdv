@extends('layouts.guest')

@section('title', 'Créer un compte')

@section('card_class', 'auth-card-wide')

@section('content')
<div class="auth-head">
    <h2>Créer un compte</h2>
    <p>Un compte patient suffit pour demander et suivre vos rendez-vous.</p>
</div>

<form class="auth-form" method="POST" action="{{ route('register') }}">
    @csrf

    <div class="field">
        <label for="name">Nom complet</label>
        <input id="name" class="input @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Prénom et nom">
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="email">Adresse e-mail</label>
        <input id="email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="vous@exemple.com">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password">Mot de passe</label>
        <input id="password" class="input @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" placeholder="8 caractères minimum">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Saisissez-le à nouveau">
    </div>

    <button class="btn btn-primary btn-lg btn-block" type="submit">S’inscrire</button>
</form>

<p class="auth-alt">
    Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
</p>
@endsection
