@extends('layouts.app', ['title' => 'Gestion des catégories'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Gestion des catégories</h1>
    <form method="POST" action="{{ route('gestion.categories.store') }}" class="card card-body mb-4">
        @csrf
        <label for="nom" class="form-label">Nom</label>
        <input id="nom" name="nom" required class="form-control mb-3">
        <label for="couleur" class="form-label">Couleur</label>
        <input id="couleur" name="couleur" type="color" value="#6B7280" class="form-control form-control-color mb-3">
        <button class="btn btn-primary align-self-start" type="submit">Créer une catégorie</button>
    </form>

    <table class="table">
        <thead><tr><th>Nom</th><th>Slug</th><th>Livres</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($categories as $categorie)
            <tr>
                <td>{{ $categorie->nom }}</td>
                <td>{{ $categorie->slug }}</td>
                <td>{{ $categorie->livres_count }}</td>
                <td>
                    <form method="POST" action="{{ route('gestion.categories.update', $categorie) }}" class="d-inline-flex gap-2">
                        @csrf
                        @method('PUT')
                        <input name="nom" value="{{ $categorie->nom }}" required class="form-control">
                        <input name="couleur" type="color" value="{{ $categorie->couleur }}" class="form-control form-control-color">
                        <button class="btn btn-outline-primary" type="submit">Modifier</button>
                    </form>
                    <form method="POST" action="{{ route('gestion.categories.destroy', $categorie) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
