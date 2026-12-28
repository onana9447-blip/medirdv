@extends('layouts.guest')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="auth-head">
    <h2>Mot de passe oublié</h2>
    <p>Indiquez votre adresse e-mail : nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>
</div>

@if (session('status'))
    <div class="alert alert-success" role="status" style="margin-bottom: 18px">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
        <span>{{ session('status') }}</span>
    </div>
@endif

<form class="auth-form" method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="field">
        <label for="email">Adresse e-mail</label>
        <input id="email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="vous@exemple.com">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <button class="btn btn-primary btn-lg btn-block" type="submit">Envoyer le lien de réinitialisation</button>
</form>

<p class="auth-alt">
    <a href="{{ route('login') }}">Retour à la connexion</a>
</p>
@endsection
