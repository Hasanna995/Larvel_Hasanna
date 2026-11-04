@extends('layouts.app', [
    'title' => 'Catégories',
    'breadcrumbs' => [['label' => 'Catégories', 'url' => null]],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Catégories</h1>

    <div class="list-group">
        @forelse($categories as $categorie)
            <a href="{{ route('categories.show', $categorie->slug) }}"
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span>{{ $categorie->nom }}</span>
                <span class="text-muted">{{ $categorie->livres_count }} livre(s)</span>
            </a>
        @empty
            <div class="alert alert-info mb-0">Aucune catégorie pour le moment.</div>
        @endforelse
    </div>
</div>
@endsection