<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Editeur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditeurController extends Controller
{
    public function index(): View
    {
        return view('admin.editeurs.index', [
            'editeurs' => Editeur::orderBy('nom')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.editeurs.create', ['editeur' => new Editeur]);
    }

    public function store(Request $request): RedirectResponse
    {
        Editeur::create($request->validate($this->rules()));

        return redirect()->route('admin.editeurs.index')
            ->with('success', 'Éditeur ajouté avec succès.');
    }

    public function edit(Editeur $editeur): View
    {
        return view('admin.editeurs.edit', compact('editeur'));
    }

    public function update(Request $request, Editeur $editeur): RedirectResponse
    {
        $editeur->update($request->validate($this->rules()));

        return redirect()->route('admin.editeurs.index')
            ->with('success', 'Éditeur modifié avec succès.');
    }

    public function destroy(Editeur $editeur): RedirectResponse
    {
        $editeur->delete();

        return redirect()->route('admin.editeurs.index')
            ->with('success', 'Éditeur supprimé avec succès.');
    }

    private function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'ville' => ['nullable', 'string', 'max:255'],
        ];
    }
}
