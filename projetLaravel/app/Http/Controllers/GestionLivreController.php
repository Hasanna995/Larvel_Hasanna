<?php

namespace App\Http\Controllers;

use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GestionLivreController extends Controller
{
    public function index(Request $request): View
    {
        $livres = Livre::with(['auteur', 'categorie'])
            ->when($request->filled('categorie'), fn ($query) => $query->where('categorie_id', $request->integer('categorie')))
            ->orderBy('titre')
            ->paginate(15)
            ->withQueryString();

        return view('gestion.livres.index', [
            'livres' => $livres,
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('gestion.livres.create', [
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function store(LivreRequest $request): RedirectResponse
    {
        Livre::create($request->validated());

        return redirect()->route('gestion.livres.index')->with('success', 'Livre ajouté avec succès.');
    }

    public function show(Livre $livre): View
    {
        return view('gestion.livres.show', ['livre' => $livre->load(['auteur', 'categorie'])]);
    }

    public function edit(Livre $livre): View
    {
        return view('gestion.livres.edit', [
            'livre' => $livre,
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function update(LivreRequest $request, Livre $livre): RedirectResponse
    {
        $livre->update($request->validated());

        return redirect()->route('gestion.livres.index')->with('success', 'Livre modifié avec succès.');
    }

    public function destroy(Livre $livre): RedirectResponse
    {
        $livre->delete();

        return redirect()->route('gestion.livres.index')->with('success', 'Livre supprimé avec succès.');
    }
}
