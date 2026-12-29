@extends('layouts.medical')

@section('title', 'Paramètres email | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Paramètres email</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Paramètres email</h1>
                <p class="page-sub">Envoyez les emails de confirmation des rendez-vous directement dans la boîte Gmail des patients.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">&larr; Administration</a>
            </div>
        </div>

        <div class="admin-columns">
            <section class="panel" aria-labelledby="gmail-settings-title">
                <div class="panel-head">
                    <h2 id="gmail-settings-title">Compte Gmail expéditeur</h2>
                    @if($settings['gmail_configured'])
                        <span class="badge badge-confirmed">Gmail configuré</span>
                    @else
                        <span class="badge badge-pending">Non configuré</span>
                    @endif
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

                    <form class="mail-form" method="POST" action="{{ route('admin.email.update') }}" autocomplete="off">
                        @csrf
                        <div class="field">
                            <label for="gmail_address">Adresse Gmail expéditrice</label>
                            <input id="gmail_address" class="input @error('gmail_address') is-invalid @enderror" type="email" name="gmail_address" value="{{ old('gmail_address', $settings['username']) }}" placeholder="monadresse@gmail.com" maxlength="190" required>
                            <p class="field-hint">Les emails de confirmation partiront de cette adresse. Le compte Gmail doit être le vôtre (expéditeur = compte authentifié).</p>
                        </div>

                        <div class="field">
                            <label for="app_password">Mot de passe d’application Gmail</label>
                            <input id="app_password" class="input @error('app_password') is-invalid @enderror" type="password" name="app_password" placeholder="{{ $settings['has_password'] ? 'Laisser vide pour conserver le mot de passe actuel' : '16 caractères, sans espaces' }}" maxlength="40" autocomplete="new-password" @if(!$settings['has_password']) required @endif>
                            @if($settings['has_password'])
                                <p class="field-hint">Un mot de passe d’application est déjà enregistré. Laissez vide pour le conserver, ou saisissez-en un nouveau.</p>
                            @else
                                <p class="field-hint">Ce n’est pas votre mot de passe Gmail habituel : générez un <strong>mot de passe d’application</strong> de 16 caractères (la validation en deux étapes doit être activée).</p>
                            @endif
                            <p class="field-hint">
                                <a href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener noreferrer">Générer un mot de passe d’application Google &rarr;</a>
                            </p>
                        </div>

                        <div class="field">
                            <label for="from_name">Nom de l’expéditeur <span class="label-optional">(facultatif)</span></label>
                            <input id="from_name" class="input" type="text" name="from_name" value="{{ old('from_name', $settings['from_name'] ?: 'MediRendezVous') }}" maxlength="80" placeholder="MediRendezVous">
                        </div>

                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">Enregistrer les paramètres</button>
                            <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Retour</a>
                        </div>
                    </form>

                    <div class="alert alert-info" style="margin-top:18px;">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.5"/></svg>
                        <span>L’envoi passe par <strong>smtp.gmail.com:587</strong> (STARTTLS). Le mot de passe d’application est enregistré uniquement dans le fichier <code>.env</code> du serveur, jamais dans la base de données.</span>
                    </div>
                </div>
            </section>

            <div class="stack">
                <section class="panel" aria-labelledby="mail-status-title">
                    <div class="panel-head">
                        <h2 id="mail-status-title">État de l’envoi</h2>
                    </div>
                    <div class="panel-body">
                        <dl class="pay-recap">
                            <div>
                                <dt>Mode d’envoi</dt>
                                <dd>
                                    @if($settings['gmail_configured'])
                                        Gmail SMTP
                                        <span>Les emails partent réellement vers la boîte du patient</span>
                                    @else
                                        Journal interne (mode test)
                                        <span>Les emails sont enregistrés dans le journal du serveur tant que Gmail n’est pas configuré</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt>Expéditeur</dt>
                                <dd>{{ $settings['username'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt>Mot de passe d’application</dt>
                                <dd>{{ $settings['has_password'] ? 'Enregistré' : 'Non renseigné' }}</dd>
                            </div>
                            <div>
                                <dt>Déclenchement</dt>
                                <dd>Confirmation et annulation d’un rendez-vous <span>Par le médecin, l’administrateur ou le patient</span></dd>
                            </div>
                        </dl>
                    </div>
                </section>

                <section class="panel" aria-labelledby="mail-test-title">
                    <div class="panel-head">
                        <h2 id="mail-test-title">Email de test</h2>
                    </div>
                    <div class="panel-body">
                        <form class="mail-form" method="POST" action="{{ route('admin.email.test') }}" autocomplete="off">
                            @csrf
                            <div class="field">
                                <label for="test_email">Recevoir un email de test à</label>
                                <input id="test_email" class="input @error('test_email') is-invalid @enderror" type="email" name="test_email" value="{{ old('test_email', auth()->user()->email) }}" placeholder="votre.adresse@gmail.com" maxlength="190" required>
                                <p class="field-hint">Saisissez votre adresse Gmail personnelle pour vérifier la réception.</p>
                            </div>
                            <div class="form-actions">
                                <button class="btn btn-outline" type="submit">Envoyer un email de test</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
