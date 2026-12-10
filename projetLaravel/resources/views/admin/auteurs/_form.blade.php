<div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input id="nom" name="nom" value="{{ old('nom', $auteur->nom) }}"
           class="form-control @error('nom') is-invalid @enderror" required>
    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="prenom" class="form-label">Prénom</label>
    <input id="prenom" name="prenom" value="{{ old('prenom', $auteur->prenom) }}"
           class="form-control @error('prenom') is-invalid @enderror">
    @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="annee_naissance" class="form-label">Année de naissance</label>
        <input id="annee_naissance" name="annee_naissance" type="number" min="0" max="{{ now()->year }}"
               value="{{ old('annee_naissance', $auteur->annee_naissance) }}"
               class="form-control @error('annee_naissance') is-invalid @enderror">
        @error('annee_naissance')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="nationalite" class="form-label">Nationalité</label>
        <input id="nationalite" name="nationalite" maxlength="100"
               value="{{ old('nationalite', $auteur->nationalite) }}"
               class="form-control @error('nationalite') is-invalid @enderror">
        @error('nationalite')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="biographie" class="form-label">Biographie</label>
    <textarea id="biographie" name="biographie" rows="5"
              class="form-control @error('biographie') is-invalid @enderror">{{ old('biographie', $auteur->biographie) }}</textarea>
    @error('biographie')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
