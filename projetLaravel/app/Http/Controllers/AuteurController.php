<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\View\View;

class AuteurController extends Controller
{
    public function show(Auteur $auteur): View
    {
        $auteur->load('livres.categorie', 'livres.auteur');

        return view('auteurs.show', ['auteur' => $auteur]);
    }
}
