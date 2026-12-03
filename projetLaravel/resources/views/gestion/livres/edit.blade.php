@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Modifier un livre</h1>
    <form method="POST" action="{{ route('gestion.livres.update', $livre) }}" class="card card-body">
        @csrf
        @method('PUT')
        @include('gestion.livres._form')
        <div><button class="btn btn-primary" type="submit">Enregistrer les modifications</button></div>
    </form>
</div>
@endsection
