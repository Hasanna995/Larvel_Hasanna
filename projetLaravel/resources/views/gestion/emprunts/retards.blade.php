@extends('layouts.app', ['title' => 'Emprunts en retard'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Emprunts en retard</h1>
    <ul class="list-group">
        @forelse($emprunts as $emprunt)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $emprunt->livre->titre }} — {{ $emprunt->user->name }}</span>
                <form method="POST" action="{{ route('gestion.emprunts.retour', $emprunt) }}">
                    @csrf
                    <button class="btn btn-sm btn-primary" type="submit">Enregistrer le retour</button>
                </form>
            </li>
        @empty
            <li class="list-group-item">Aucun emprunt en retard.</li>
        @endforelse
    </ul>
</div>
@endsection
