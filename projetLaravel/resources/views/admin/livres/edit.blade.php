@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container">
    <h1 class="h2 mb-3">Modifier « {{ $livre->titre }} »</h1>

    <form method="POST" action="{{ route('admin.livres.update', $livre) }}" enctype="multipart/form-data"
          class="card card-body">
        @csrf
        @method('PUT')
        @include('admin.livres._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="{{ route('admin.livres.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
