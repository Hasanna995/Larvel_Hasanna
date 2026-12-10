@extends('layouts.app', ['title' => 'Ajouter un éditeur'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Ajouter un éditeur</h1>
    <form method="POST" action="{{ route('admin.editeurs.store') }}">
        @csrf
        @include('admin.editeurs._form')
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.editeurs.index') }}">Annuler</a>
    </form>
</div>
@endsection
