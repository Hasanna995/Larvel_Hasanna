<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auteur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuteurController extends Controller
{
    public function index(): View
    {
        return view('admin.auteurs.index', [
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.auteurs.create', ['auteur' => new Auteur]);
    }

    public function store(Request $request): RedirectResponse
    {
        Auteur::create($request->validate($this->rules()));

        return redirect()->route('admin.auteurs.index')
            ->with('success', 'Auteur ajouté avec succès.');
    }

    public function edit(Auteur $auteur): View
    {
        return view('admin.auteurs.edit', compact('auteur'));
    }

    public function update(Request $request, Auteur $auteur): RedirectResponse
    {
        $auteur->update($request->validate($this->rules()));

        return redirect()->route('admin.auteurs.index')
            ->with('success', 'Auteur modifié avec succès.');
    }

    public function destroy(Auteur $auteur): RedirectResponse
    {
        $auteur->delete();

        return redirect()->route('admin.auteurs.index')
            ->with('success', 'Auteur supprimé avec succès.');
    }

    private function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['nullable', 'string', 'max:255'],
            'annee_naissance' => ['nullable', 'integer', 'min:0', 'max:'.now()->year],
            'nationalite' => ['nullable', 'string', 'max:100'],
            'biographie' => ['nullable', 'string'],
        ];
    }
}
