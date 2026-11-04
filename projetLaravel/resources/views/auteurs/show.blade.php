@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => $auteur->nom_complet, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">{{ $auteur->nom_complet }}</h1>

    @if ($auteur->livres->isNotEmpty())
        <h2 class="h4 mb-3">Livres de cet auteur</h2>
        <div class="row">
            @foreach ($auteur->livres as $livre)
                <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Cet auteur n’a pas encore de livre au catalogue.</p>
    @endif
</div>
@endsection
