@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="auth-head">
    <h2>Se connecter</h2>
    <p>Accédez à votre espace patient, médecin ou administrateur.</p>
</div>

@if (session('status'))
    <div class="alert alert-success" role="status" style="margin-bottom: 18px">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
        <span>{{ session('status') }}</span>
    </div>
@endif

<form class="auth-form" method="POST" action="{{ route('login') }}">
    @csrf

    <div class="field">
        <label for="email">Adresse e-mail</label>
        <input id="email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="vous@exemple.com">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password">Mot de passe</label>
        <input id="password" class="input @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="auth-row">
        <label class="checkbox" for="remember_me">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Se souvenir de moi</span>
        </label>
        @if (Route::has('password.request'))
            <a class="text-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        @endif
    </div>

    <button class="btn btn-primary btn-lg btn-block" type="submit">Se connecter</button>
</form>

<p class="auth-alt">
    Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte patient</a>
</p>
@endsection
