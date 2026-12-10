@extends('layouts.app', ['title' => 'Référentiel des auteurs'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Référentiel des auteurs</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.livres.index') }}">Livres</a>
            <a class="btn btn-primary" href="{{ route('admin.auteurs.create') }}">Ajouter un auteur</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr><th>Nom</th><th>Prénom</th><th>Année de naissance</th><th>Nationalité</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($auteurs as $auteur)
                    <tr>
                        <td>{{ $auteur->nom }}</td>
                        <td>{{ $auteur->prenom ?? '—' }}</td>
                        <td>{{ $auteur->annee_naissance ?? '—' }}</td>
                        <td>{{ $auteur->nationalite ?? '—' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.auteurs.edit', $auteur) }}">Modifier</a>
                                <form method="POST" action="{{ route('admin.auteurs.destroy', $auteur) }}"
                                      onsubmit="return confirm('Supprimer cet auteur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Aucun auteur à afficher.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $auteurs->links() }}
</div>
@endsection
