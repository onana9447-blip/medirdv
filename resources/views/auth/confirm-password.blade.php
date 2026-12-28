@extends('layouts.guest')

@section('title', 'Confirmer l’accès')

@section('content')
<div class="auth-head">
    <h2>Confirmer l’accès</h2>
    <p>Zone sécurisée : saisissez votre mot de passe pour continuer.</p>
</div>

<form class="auth-form" method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="field">
        <label for="password">Mot de passe</label>
        <input id="password" class="input @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <button class="btn btn-primary btn-lg btn-block" type="submit">Confirmer</button>
</form>

<p class="auth-alt">
    <a href="{{ route('dashboard') }}">Retour à mon espace</a>
</p>
@endsection
