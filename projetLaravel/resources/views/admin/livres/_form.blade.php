<div class="mb-3">
    <label for="titre" class="form-label">Titre</label>
    <input id="titre" name="titre" value="{{ old('titre', $livre->titre ?? '') }}"
           class="form-control @error('titre') is-invalid @enderror" required>
    @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="auteur_id" class="form-label">Auteur</label>
        <select id="auteur_id" name="auteur_id" class="form-select @error('auteur_id') is-invalid @enderror">
            <option value="">Choisir un auteur</option>
            @foreach ($auteurs as $auteur)
                <option value="{{ $auteur->id }}"
                    @selected((string) old('auteur_id', $livre->auteur_id ?? '') === (string) $auteur->id)>
                    {{ $auteur->nom_complet }}
                </option>
            @endforeach
        </select>
        @error('auteur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="editeur_id" class="form-label">Éditeur</label>
        <select id="editeur_id" name="editeur_id" class="form-select @error('editeur_id') is-invalid @enderror">
            <option value="">Choisir un éditeur</option>
            @foreach ($editeurs as $editeur)
                <option value="{{ $editeur->id }}"
                    @selected((string) old('editeur_id', $livre->editeur_id ?? '') === (string) $editeur->id)>
                    {{ $editeur->nom }}
                </option>
            @endforeach
        </select>
        @error('editeur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="categorie_id" class="form-label">Catégorie</label>
        <select id="categorie_id" name="categorie_id"
                class="form-select @error('categorie_id') is-invalid @enderror" required>
            <option value="">Choisir une catégorie</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}"
                    @selected((string) old('categorie_id', $livre->categorie_id ?? '') === (string) $categorie->id)>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
        @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="prix" class="form-label">Prix (€)</label>
        <input id="prix" name="prix" type="number" step="0.01" min="0"
               value="{{ old('prix', $livre->prix ?? '') }}"
               class="form-control @error('prix') is-invalid @enderror" required>
        @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="annee" class="form-label">Année de publication</label>
        <input id="annee" name="annee" type="number" min="0"
               value="{{ old('annee', $livre->annee ?? '') }}"
               class="form-control @error('annee') is-invalid @enderror">
        @error('annee')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="nb_pages" class="form-label">Nombre de pages</label>
        <input id="nb_pages" name="nb_pages" type="number" min="1"
               value="{{ old('nb_pages', $livre->nb_pages ?? '') }}"
               class="form-control @error('nb_pages') is-invalid @enderror">
        @error('nb_pages')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="isbn" class="form-label">ISBN</label>
    <input id="isbn" name="isbn" value="{{ old('isbn', $livre->isbn ?? '') }}"
           class="form-control @error('isbn') is-invalid @enderror">
    @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="resume" class="form-label">Résumé</label>
    <textarea id="resume" name="resume" rows="4"
              class="form-control @error('resume') is-invalid @enderror">{{ old('resume', $livre->resume ?? '') }}</textarea>
    @error('resume')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="couverture" class="form-label">Image de couverture</label>
    <input id="couverture" name="couverture" type="file" accept="image/jpeg,image/png,image/webp"
           class="form-control @error('couverture') is-invalid @enderror">
    <div class="form-text">JPG, PNG ou WEBP, 2 Mo maximum. Facultative en modification.</div>
    @error('couverture')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if (!empty($livre?->couverture))
        <img src="{{ asset('storage/'.$livre->couverture) }}" alt="Couverture actuelle"
             class="mt-2 rounded" width="72" height="96" style="object-fit: cover;">
    @endif
</div>

<div class="form-check mb-3">
    <input type="hidden" name="disponible" value="0">
    <input id="disponible" class="form-check-input" type="checkbox" name="disponible" value="1"
           @checked((bool) old('disponible', $livre->disponible ?? true))>
    <label class="form-check-label" for="disponible">Disponible à l'emprunt</label>
</div>
