<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GestionCategorieController extends Controller
{
    public function index(): View
    {
        return view('gestion.categories.index', [
            'categories' => Categorie::withCount('livres')->orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'couleur' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        Categorie::create($data + [
            'slug' => $this->slugDisponible($data['nom']),
        ]);

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    public function update(Request $request, Categorie $categorie): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'couleur' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $categorie->update($data + [
            'slug' => $this->slugDisponible($data['nom'], $categorie),
        ]);

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        if ($categorie->livres()->exists()) {
            return redirect()->route('gestion.categories.index')
                ->with('error', 'Impossible de supprimer une catégorie contenant des livres.');
        }

        $categorie->delete();

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie supprimée avec succès.');
    }

    private function slugDisponible(string $nom, ?Categorie $categorie = null): string
    {
        $base = Str::slug($nom) ?: 'categorie';
        $slug = $base;
        $suffix = 2;

        while (Categorie::where('slug', $slug)
            ->when($categorie, fn ($query) => $query->whereKeyNot($categorie->id))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
