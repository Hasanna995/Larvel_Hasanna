@extends('layouts.app', ['title' => 'Ajouter un auteur'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Ajouter un auteur</h1>
    <form method="POST" action="{{ route('admin.auteurs.store') }}">
        @csrf
        @include('admin.auteurs._form')
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.auteurs.index') }}">Annuler</a>
    </form>
</div>
@endsection
