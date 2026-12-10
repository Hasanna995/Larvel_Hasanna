@extends('layouts.app', ['title' => 'Référentiel des éditeurs'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Référentiel des éditeurs</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.livres.index') }}">Livres</a>
            <a class="btn btn-primary" href="{{ route('admin.editeurs.create') }}">Ajouter un éditeur</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>Nom</th><th>Ville</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($editeurs as $editeur)
                    <tr>
                        <td>{{ $editeur->nom }}</td>
                        <td>{{ $editeur->ville ?? '—' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.editeurs.edit', $editeur) }}">Modifier</a>
                                <form method="POST" action="{{ route('admin.editeurs.destroy', $editeur) }}"
                                      onsubmit="return confirm('Supprimer cet éditeur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Aucun éditeur à afficher.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $editeurs->links() }}
</div>
@endsection
