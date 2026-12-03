@extends('layouts.app', ['title' => $livre->titre])

@section('content')
<div class="container">
    <h1 class="h2">{{ $livre->titre }}</h1>
    <dl class="row">
        <dt class="col-sm-3">Auteur</dt><dd class="col-sm-9">{{ $livre->auteur?->nom_complet }}</dd>
        <dt class="col-sm-3">Catégorie</dt><dd class="col-sm-9">{{ $livre->categorie?->nom }}</dd>
        <dt class="col-sm-3">Année</dt><dd class="col-sm-9">{{ $livre->annee }}</dd>
        <dt class="col-sm-3">ISBN</dt><dd class="col-sm-9">{{ $livre->isbn }}</dd>
        <dt class="col-sm-3">Résumé</dt><dd class="col-sm-9">{{ $livre->resume }}</dd>
    </dl>
    <a class="btn btn-outline-secondary" href="{{ route('gestion.livres.index') }}">Retour à la liste</a>
</div>
@endsection
