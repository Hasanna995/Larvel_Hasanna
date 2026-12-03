@extends('layouts.app', ['title' => 'Inscription'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Créer un compte adhérent</h1>
    <form method="POST" action="{{ route('register') }}" class="card card-body">
        @csrf
        <label for="name" class="form-label">Nom</label>
        <input id="name" name="name" value="{{ old('name') }}" required class="form-control">
        @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror

        <label for="email" class="form-label mt-3">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control">
        @error('email')<div class="text-danger mt-1">{{ $message }}</div>@enderror

        <label for="password" class="form-label mt-3">Mot de passe</label>
        <input id="password" type="password" name="password" required class="form-control">
        @error('password')<div class="text-danger mt-1">{{ $message }}</div>@enderror

        <label for="password_confirmation" class="form-label mt-3">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control">

        <button class="btn btn-primary mt-3" type="submit">S’inscrire</button>
    </form>
</div>
@endsection
