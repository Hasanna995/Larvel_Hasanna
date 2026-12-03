@extends('layouts.app', ['title' => 'Ajouter un livre'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Ajouter un livre</h1>
    <form method="POST" action="{{ route('gestion.livres.store') }}" class="card card-body">
        @csrf
        @include('gestion.livres._form')
        <div><button class="btn btn-primary" type="submit">Enregistrer</button></div>
    </form>
</div>
@endsection
