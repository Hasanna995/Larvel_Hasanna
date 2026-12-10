<div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input id="nom" name="nom" value="{{ old('nom', $editeur->nom) }}"
           class="form-control @error('nom') is-invalid @enderror" required>
    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="ville" class="form-label">Ville</label>
    <input id="ville" name="ville" value="{{ old('ville', $editeur->ville) }}"
           class="form-control @error('ville') is-invalid @enderror">
    @error('ville')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
