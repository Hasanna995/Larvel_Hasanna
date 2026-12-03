@extends('layouts.app', ['title' => 'Gestion des livres'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Gestion des livres</h1>
        <a class="btn btn-primary" href="{{ route('gestion.livres.create') }}">Ajouter un livre</a>
    </div>

    <form method="GET" action="{{ route('gestion.livres.index') }}" class="mb-3">
        <label for="categorie" class="form-label">Filtrer par catégorie</label>
        <select id="categorie" name="categorie" class="form-select" onchange="this.form.submit()">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected((string) request('categorie') === (string) $categorie->id)>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($livres as $livre)
                <tr>
                    <td><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a></td>
                    <td>{{ $livre->auteur?->nom_complet }}</td>
                    <td>{{ $livre->categorie?->nom ?? 'Non classé' }}</td>
                    <td class="d-flex gap-2">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('gestion.livres.edit', $livre) }}">Modifier</a>
                        <form method="POST" action="{{ route('gestion.livres.destroy', $livre) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun livre.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $livres->links() }}
</div>
@endsection
