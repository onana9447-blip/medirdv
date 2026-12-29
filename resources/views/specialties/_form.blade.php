@php
    $isEdit = isset($specialty);
    $action = $isEdit ? route('admin.specialties.update', $specialty) : route('admin.specialties.store');
    $active = old('is_active', $isEdit ? $specialty->is_active : true);
@endphp

<div class="field">
    <label for="name">Nom de la spécialité</label>
    <input id="name" class="input @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $isEdit ? $specialty->name : '') }}" maxlength="120" required placeholder="Ex. Cardiologie">
    @error('name')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="description">Description <span class="label-optional">(facultatif)</span></label>
    <textarea id="description" class="textarea @error('description') is-invalid @enderror" name="description" rows="4" maxlength="2000" placeholder="Présentation courte de la spécialité affichée aux patients.">{{ old('description', $isEdit ? $specialty->description : '') }}</textarea>
    @error('description')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<label class="check-field" for="is_active">
    <input id="is_active" type="checkbox" name="is_active" value="1" @checked($active)>
    <span>
        <strong>Spécialité visible</strong>
        <span class="field-hint">Affichée dans l’annuaire public et les filtres de recherche.</span>
    </span>
</label>

<div class="form-actions">
    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Enregistrer les modifications' : 'Créer la spécialité' }}</button>
    <a class="btn btn-outline" href="{{ route('admin.specialties.index') }}">Annuler</a>
</div>
