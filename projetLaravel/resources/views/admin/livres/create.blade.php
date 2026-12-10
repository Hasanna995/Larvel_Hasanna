@extends('layouts.app', ['title' => 'Ajouter un livre'])

@section('content')
<div class="container">
    <h1 class="h2 mb-3">Ajouter un livre</h1>

    <form method="POST" action="{{ route('admin.livres.store') }}" enctype="multipart/form-data"
          class="card card-body">
        @csrf
        @include('admin.livres._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('admin.livres.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
