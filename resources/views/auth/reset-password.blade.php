@extends('layouts.guest')

@section('title', 'Nouveau mot de passe')

@section('content')
<div class="auth-head">
    <h2>Nouveau mot de passe</h2>
    <p>Choisissez un mot de passe pour votre compte MediRendezVous.</p>
</div>

<form class="auth-form" method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="field">
        <label for="email">Adresse e-mail</label>
        <input id="email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password">Nouveau mot de passe</label>
        <input id="password" class="input @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" placeholder="8 caractères minimum">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Saisissez-le à nouveau">
        @error('password_confirmation')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <button class="btn btn-primary btn-lg btn-block" type="submit">Réinitialiser le mot de passe</button>
</form>

<p class="auth-alt">
    <a href="{{ route('login') }}">Retour à la connexion</a>
</p>
@endsection
