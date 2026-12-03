@extends('layouts.app', ['title' => 'Connexion'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Connexion</h1>
    <form method="POST" action="{{ route('login') }}" class="card card-body">
        @csrf
        <label for="email" class="form-label">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control">
        @error('email')<div class="text-danger mt-1">{{ $message }}</div>@enderror

        <label for="password" class="form-label mt-3">Mot de passe</label>
        <input id="password" type="password" name="password" required class="form-control">
        @error('password')<div class="text-danger mt-1">{{ $message }}</div>@enderror

        <label class="form-check mt-3">
            <input class="form-check-input" type="checkbox" name="remember" value="1">
            <span class="form-check-label">Se souvenir de moi</span>
        </label>

        <button class="btn btn-primary mt-3" type="submit">Se connecter</button>
    </form>
</div>
@endsection
