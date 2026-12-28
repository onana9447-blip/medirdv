@extends('layouts.medical')

@section('title', 'Mon profil | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <div class="page-head">
            <div>
                <p class="eyebrow">Mon compte</p>
                <h1 class="page-title">Mon profil</h1>
                <p class="page-sub">Vos informations personnelles, votre mot de passe et les paramètres de votre compte.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('dashboard') }}">Retour à mon espace</a>
            </div>
        </div>

        <div class="profile-layout">
            <div class="stack">
                <section class="panel" aria-labelledby="info-title">
                    <div class="panel-body">
                        <div class="profile-section-head">
                            <h2 id="info-title">Informations personnelles</h2>
                            <p>Mettez à jour votre nom et votre adresse e-mail.</p>
                        </div>

                        <form class="profile-form" method="post" action="{{ route('profile.update') }}">
                            @csrf
                            @method('patch')

                            <div class="field">
                                <label for="name">Nom complet</label>
                                <input id="name" class="input @error('name') is-invalid @enderror" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                                @error('name')
                                    <p class="field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="email">Adresse e-mail</label>
                                <input id="email" class="input @error('email') is-invalid @enderror" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                                @error('email')
                                    <p class="field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-actions">
                                <button class="btn btn-primary" type="submit">Enregistrer</button>
                                @if (session('status') === 'profile-updated')
                                    <p class="saved-note" role="status">
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                        Modifications enregistrées.
                                    </p>
                                @endif
                            </div>
                        </form>
                    </div>
                </section>

                <section class="panel" aria-labelledby="password-title">
                    <div class="panel-body">
                        <div class="profile-section-head">
                            <h2 id="password-title">Changer le mot de passe</h2>
                            <p>Utilisez un mot de passe long et unique pour sécuriser votre compte.</p>
                        </div>

                        <form class="profile-form" method="post" action="{{ route('password.update') }}">
                            @csrf
                            @method('put')

                            <div class="field">
                                <label for="update_password_current_password">Mot de passe actuel</label>
                                <input id="update_password_current_password" class="input @if($errors->updatePassword->has('current_password')) is-invalid @endif" name="current_password" type="password" autocomplete="current-password">
                                @if ($errors->updatePassword->has('current_password'))
                                    <p class="field-error">{{ $errors->updatePassword->first('current_password') }}</p>
                                @endif
                            </div>

                            <div class="field">
                                <label for="update_password_password">Nouveau mot de passe</label>
                                <input id="update_password_password" class="input @if($errors->updatePassword->has('password')) is-invalid @endif" name="password" type="password" autocomplete="new-password">
                                @if ($errors->updatePassword->has('password'))
                                    <p class="field-error">{{ $errors->updatePassword->first('password') }}</p>
                                @endif
                            </div>

                            <div class="field">
                                <label for="update_password_password_confirmation">Confirmer le nouveau mot de passe</label>
                                <input id="update_password_password_confirmation" class="input" name="password_confirmation" type="password" autocomplete="new-password">
                                @if ($errors->updatePassword->has('password_confirmation'))
                                    <p class="field-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                                @endif
                            </div>

                            <div class="form-actions">
                                <button class="btn btn-primary" type="submit">Enregistrer</button>
                                @if (session('status') === 'password-updated')
                                    <p class="saved-note" role="status">
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                        Mot de passe mis à jour.
                                    </p>
                                @endif
                            </div>
                        </form>
                    </div>
                </section>
            </div>

            <aside class="stack">
                <section class="panel" aria-labelledby="photo-title">
                    <div class="panel-head">
                        <h2 id="photo-title">Photo de profil</h2>
                    </div>
                    <div class="panel-body">
                        <div class="photo-row">
                            <span class="avatar avatar-lg" aria-hidden="true">
                                <span id="profile-initial">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                <img id="profile-preview" alt="Aperçu de la photo choisie" hidden>
                            </span>
                            <div class="photo-upload">
                                <label class="btn btn-outline btn-sm photo-btn" for="profile-photo">
                                    Choisir une photo
                                    <input id="profile-photo" class="photo-input" type="file" accept="image/*">
                                </label>
                                <p class="field-hint">Aperçu local uniquement. La photo n’est pas enregistrée.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="panel danger-zone" aria-labelledby="danger-title">
                    <div class="panel-head">
                        <h2 id="danger-title">Supprimer le compte</h2>
                    </div>
                    <div class="panel-body">
                        <p>Une fois votre compte supprimé, toutes les données associées seront définitivement effacées. Pensez à conserver les informations dont vous avez besoin avant de continuer.</p>
                        <button class="btn btn-outline-danger" type="button" data-dialog-open="delete-account-dialog">Supprimer mon compte</button>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</div>

<dialog id="delete-account-dialog" class="app-dialog" aria-labelledby="delete-dialog-title">
    <form method="post" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')
        <div class="dialog-head">
            <h2 id="delete-dialog-title">Supprimer définitivement votre compte ?</h2>
        </div>
        <div class="dialog-body">
            <p class="dialog-lead">Cette action est irréversible. Saisissez votre mot de passe pour confirmer la suppression de votre compte et de toutes les données associées.</p>
            <div class="field">
                <label for="delete_account_password">Mot de passe</label>
                <input id="delete_account_password" class="input @if($errors->userDeletion->has('password')) is-invalid @endif" name="password" type="password" autocomplete="current-password" required>
                @if ($errors->userDeletion->has('password'))
                    <p class="field-error">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>
        </div>
        <div class="dialog-foot">
            <button class="btn btn-ghost" type="button" data-dialog-close>Annuler</button>
            <button class="btn btn-danger" type="submit">Supprimer mon compte</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(function () {
    var input = document.getElementById('profile-photo');
    var preview = document.getElementById('profile-preview');
    var initial = document.getElementById('profile-initial');
    var imageUrl;
    if (input && preview && initial) {
        input.addEventListener('change', function () {
            var file = input.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            if (imageUrl) URL.revokeObjectURL(imageUrl);
            imageUrl = URL.createObjectURL(file);
            preview.src = imageUrl;
            preview.hidden = false;
            initial.hidden = true;
        });
        window.addEventListener('pagehide', function () {
            if (imageUrl) URL.revokeObjectURL(imageUrl);
        });
    }

    var deleteDialog = document.getElementById('delete-account-dialog');
    @if ($errors->userDeletion->isNotEmpty())
        if (deleteDialog && typeof deleteDialog.showModal === 'function') {
            deleteDialog.showModal();
        }
    @endif
})();
</script>
@endpush
