<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        $categories = Categorie::actives()
            ->withCount('livres')
            ->orderBy('nom')
            ->get();

        return view('categories.index', ['categories' => $categories]);
    }

    public function show(string $slug): View
    {
        $categorie = Categorie::where('slug', $slug)->firstOrFail();
        $categorie->load('livres.categorie');

        return view('categories.show', ['categorie' => $categorie]);
    }
}
