@extends('layouts.app', ['title' => 'Administration des livres'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Administration des livres</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.auteurs.index') }}">Auteurs</a>
            <a class="btn btn-outline-secondary" href="{{ route('admin.editeurs.index') }}">Éditeurs</a>
            <a class="btn btn-primary" href="{{ route('admin.livres.create') }}">Ajouter un livre</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Couverture</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Éditeur</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($livres as $livre)
                    <tr>
                        <td>
                            @if ($livre->couverture)
                                <img src="{{ asset('storage/'.$livre->couverture) }}"
                                     alt="Couverture de {{ $livre->titre }}"
                                     class="rounded" width="48" height="64" style="object-fit: cover;">
                            @else
                                <span class="text-muted">Aucune</span>
                            @endif
                        </td>
                        <td>{{ $livre->titre }}</td>
                        <td>{{ $livre->auteur?->nom_complet ?? 'Non renseigné' }}</td>
                        <td>{{ $livre->editeur?->nom ?? 'Non renseigné' }}</td>
                        <td>{{ $livre->categorie?->nom ?? 'Non classé' }}</td>
                        <td>{{ $livre->prix !== null ? number_format((float) $livre->prix, 2, ',', ' ').' €' : '—' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary"
                                   href="{{ route('admin.livres.edit', $livre) }}">Modifier</a>
                                <form method="POST" action="{{ route('admin.livres.destroy', $livre) }}"
                                      onsubmit="return confirm('Supprimer ce livre ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Aucun livre à afficher.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection
