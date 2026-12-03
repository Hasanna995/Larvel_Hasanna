@extends('layouts.app', ['title' => 'Mes emprunts'])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Mes emprunts</h1>
    <ul class="list-group">
        @forelse($emprunts as $emprunt)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $emprunt->livre->titre }}</span>
                <span>Retour prévu le {{ $emprunt->retour_prevu_le->format('d/m/Y') }}</span>
            </li>
        @empty
            <li class="list-group-item">Aucun emprunt en cours.</li>
        @endforelse
    </ul>
</div>
@endsection
