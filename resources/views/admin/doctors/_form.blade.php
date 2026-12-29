@php
    $isEdit = $doctor->exists;
    $user = $doctor->user;
@endphp

<div class="form-grid-2">
    <div class="field">
        <label for="name">Nom complet</label>
        <input id="name" class="input @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $user?->name) }}" maxlength="255" required placeholder="Dr Prénom Nom">
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
    <div class="field">
        <label for="email">Adresse email</label>
        <input id="email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $user?->email) }}" maxlength="255" required autocomplete="off">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-grid-2">
    <div class="field">
        <label for="phone">Téléphone <span class="label-optional">(facultatif)</span></label>
        <input id="phone" class="input @error('phone') is-invalid @enderror" type="text" name="phone" value="{{ old('phone', $user?->phone) }}" maxlength="30" autocomplete="off">
        @error('phone')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
    <div class="field">
        <label for="specialty_id">Spécialité</label>
        <select id="specialty_id" class="select @error('specialty_id') is-invalid @enderror" name="specialty_id" required>
            <option value="">— Choisir —</option>
            @foreach($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected((int) old('specialty_id', $doctor->specialty_id) === $specialty->id)>{{ $specialty->name }}{{ $specialty->is_active ? '' : ' (masquée)' }}</option>
            @endforeach
        </select>
        @error('specialty_id')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-grid-2">
    <div class="field">
        <label for="password">{{ $isEdit ? 'Nouveau mot de passe' : 'Mot de passe' }} @if($isEdit)<span class="label-optional">(facultatif)</span>@endif</label>
        <input id="password" class="input @error('password') is-invalid @enderror" type="password" name="password" autocomplete="new-password" @if(! $isEdit) required @endif>
        <p class="field-hint">{{ $isEdit ? 'Laissez vide pour conserver le mot de passe actuel.' : 'Le médecin utilisera ce mot de passe pour se connecter.' }}</p>
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
    <div class="field">
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" class="input" type="password" name="password_confirmation" autocomplete="new-password" @if(! $isEdit) required @endif>
    </div>
</div>

<div class="field">
    <label for="clinic_address">Adresse du cabinet</label>
    <input id="clinic_address" class="input @error('clinic_address') is-invalid @enderror" type="text" name="clinic_address" value="{{ old('clinic_address', $doctor->clinic_address) }}" maxlength="255" required placeholder="Ex. Cabinet Atlas, 12 rue Ibnou Mounir, Casablanca">
    @error('clinic_address')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-grid-2">
    <div class="field">
        <label for="consultation_fee">Tarif de la consultation (MAD)</label>
        <input id="consultation_fee" class="input @error('consultation_fee') is-invalid @enderror" type="number" name="consultation_fee" value="{{ old('consultation_fee', $doctor->consultation_fee) }}" min="0" max="999999" step="1" required>
        @error('consultation_fee')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
    <div class="field">
        <label for="experience_years">Années d’expérience</label>
        <input id="experience_years" class="input @error('experience_years') is-invalid @enderror" type="number" name="experience_years" value="{{ old('experience_years', $doctor->experience_years) }}" min="0" max="80" step="1" required>
        @error('experience_years')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="field">
    <label for="photo">Photo du médecin <span class="label-optional">(facultatif)</span></label>
    <div class="photo-upload">
        <span class="avatar avatar-xl" aria-hidden="true">
            @if($doctor->photo_path)
                <img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="">
            @else
                {{ mb_strtoupper(mb_substr($doctor->user?->name ?: 'M', 0, 1)) }}
            @endif
        </span>
        <div class="photo-upload-control">
            <input id="photo" class="input @error('photo') is-invalid @enderror" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            <p class="field-hint">JPG, PNG ou WebP — 2 Mo maximum. La photo apparaît dans l’annuaire et sur la fiche publique.{{ $isEdit && $doctor->photo_path ? ' Choisissez une nouvelle image pour remplacer la photo actuelle.' : '' }}</p>
            @error('photo')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="field">
    <label for="bio">Description du médecin <span class="label-optional">(facultatif)</span></label>
    <textarea id="bio" class="textarea @error('bio') is-invalid @enderror" name="bio" rows="4" maxlength="5000" placeholder="Parcours, approche de soins, langues parlées…">{{ old('bio', $doctor->bio) }}</textarea>
    <p class="field-hint">Texte affiché sur la fiche publique du médecin.</p>
    @error('bio')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<label class="check-field" for="is_active">
    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $doctor->is_active))>
    <span>
        <strong>Fiche visible dans l’annuaire</strong>
        <span class="field-hint">Décochez pour masquer ce médecin aux patients sans supprimer son compte.</span>
    </span>
</label>

<div class="form-actions">
    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Enregistrer les modifications' : 'Créer le médecin' }}</button>
    <a class="btn btn-outline" href="{{ route('admin.doctors.index') }}">Annuler</a>
</div>
