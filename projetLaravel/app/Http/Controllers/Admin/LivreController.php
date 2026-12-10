<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class LivreController extends Controller
{
    public function index(): View
    {
        return view('admin.livres.index', [
            'livres' => Livre::with(['auteur', 'categorie', 'editeur'])
                ->orderBy('titre')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.livres.create', [
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $couverture = $data['couverture'] ?? null;
        unset($data['couverture']);

        $data['couverture'] = $couverture
            ? $this->stockerCouverture($couverture)
            : null;

        Livre::create($data);

        return redirect()->route('admin.livres.index')
            ->with('success', 'Livre ajouté avec succès.');
    }

    public function edit(Livre $livre): View
    {
        return view('admin.livres.edit', [
            'livre' => $livre,
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Livre $livre): RedirectResponse
    {
        $data = $request->validate($this->rules($livre));
        $nouvelleCouverture = $data['couverture'] ?? null;
        unset($data['couverture']);

        if ($nouvelleCouverture) {
            $ancienneCouverture = $livre->couverture;
            $data['couverture'] = $this->stockerCouverture($nouvelleCouverture);
            $livre->update($data);

            if ($ancienneCouverture) {
                Storage::disk('public')->delete($ancienneCouverture);
            }
        } else {
            $livre->update($data);
        }

        return redirect()->route('admin.livres.index')
            ->with('success', 'Livre modifié avec succès.');
    }

    public function destroy(Livre $livre): RedirectResponse
    {
        $couverture = $livre->couverture;
        $livre->delete();

        if ($couverture) {
            Storage::disk('public')->delete($couverture);
        }

        return redirect()->route('admin.livres.index')
            ->with('success', 'Livre supprimé avec succès.');
    }

    private function rules(?Livre $livre = null): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'prix' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'auteur_id' => ['nullable', 'integer', 'exists:auteurs,id'],
            'editeur_id' => ['nullable', 'integer', 'exists:editeurs,id'],
            'annee' => ['nullable', 'integer', 'min:0', 'max:'.now()->year],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('livres', 'isbn')->ignore($livre?->id),
            ],
            'resume' => ['nullable', 'string'],
            'disponible' => ['sometimes', 'boolean'],
            'couverture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function stockerCouverture(\Illuminate\Http\UploadedFile $fichier): string
    {
        $chemin = $fichier->store('couvertures', 'public');

        if ($chemin === false) {
            throw new RuntimeException("Impossible d'enregistrer l'image de couverture.");
        }

        return $chemin;
    }
}
