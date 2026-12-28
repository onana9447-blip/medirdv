@extends('layouts.guest')

@section('title', 'Vérifier votre e-mail')

@section('content')
<div class="auth-head">
    <h2>Vérifiez votre e-mail</h2>
    <p>Merci pour votre inscription ! Cliquez sur le lien envoyé par e-mail pour activer votre compte. Si vous ne l’avez pas reçu, nous pouvons vous en renvoyer un.</p>
</div>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success" role="status" style="margin-bottom: 18px">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
        <span>Un nouveau lien de vérification a été envoyé à l’adresse e-mail de votre compte.</span>
    </div>
@endif

<div class="auth-links">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary btn-lg btn-block" type="submit">Renvoyer l’e-mail de vérification</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline btn-block" type="submit">Se déconnecter</button>
    </form>
</div>
@endsection
