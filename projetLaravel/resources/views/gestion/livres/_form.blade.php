<div class="mb-3">
    <label for="titre" class="form-label">Titre</label>
    <input id="titre" name="titre" value="{{ old('titre', $livre->titre ?? '') }}" required class="form-control">
    @error('titre')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="auteur_id" class="form-label">Auteur</label>
    <select id="auteur_id" name="auteur_id" required class="form-select">
        <option value="">Choisir un auteur</option>
        @foreach($auteurs as $auteur)
            <option value="{{ $auteur->id }}" @selected((string) old('auteur_id', $livre->auteur_id ?? '') === (string) $auteur->id)>
                {{ $auteur->nom_complet }}
            </option>
        @endforeach
    </select>
    @error('auteur_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="categorie_id" class="form-label">Catégorie</label>
    <select id="categorie_id" name="categorie_id" required class="form-select">
        <option value="">Choisir une catégorie</option>
        @foreach($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected((string) old('categorie_id', $livre->categorie_id ?? '') === (string) $categorie->id)>
                {{ $categorie->nom }}
            </option>
        @endforeach
    </select>
    @error('categorie_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="annee" class="form-label">Année</label>
        <input id="annee" name="annee" type="number" value="{{ old('annee', $livre->annee ?? '') }}" class="form-control">
        @error('annee')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="nb_pages" class="form-label">Nombre de pages</label>
        <input id="nb_pages" name="nb_pages" type="number" value="{{ old('nb_pages', $livre->nb_pages ?? '') }}" class="form-control">
        @error('nb_pages')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="isbn" class="form-label">ISBN</label>
        <input id="isbn" name="isbn" value="{{ old('isbn', $livre->isbn ?? '') }}" required class="form-control">
        @error('isbn')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="resume" class="form-label">Résumé</label>
    <textarea id="resume" name="resume" class="form-control" rows="4">{{ old('resume', $livre->resume ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="couverture" class="form-label">Couverture</label>
    <input id="couverture" name="couverture" value="{{ old('couverture', $livre->couverture ?? '') }}" class="form-control">
</div>

<label class="form-check mb-3">
    <input type="hidden" name="disponible" value="0">
    <input class="form-check-input" type="checkbox" name="disponible" value="1"
        @checked((bool) old('disponible', $livre->disponible ?? true))>
    <span class="form-check-label">Disponible</span>
</label>
