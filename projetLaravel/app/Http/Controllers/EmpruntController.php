<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function emprunter(Request $request, Livre $livre): RedirectResponse
    {
        abort_unless($request->user()->role === 'adherent', 403);

        return DB::transaction(function () use ($request, $livre) {
            $livre = Livre::query()->lockForUpdate()->findOrFail($livre->id);

            if (! $livre->disponible) {
                return back()->with('error', 'Ce livre n’est pas disponible.');
            }

            if ($request->user()->emprunts()->enCours()->count() >= 3) {
                return back()->with('error', 'Vous avez atteint la limite de trois emprunts en cours.');
            }

            Emprunt::create([
                'user_id' => $request->user()->id,
                'livre_id' => $livre->id,
                'emprunte_le' => today(),
                'retour_prevu_le' => today()->addDays(21),
            ]);

            $livre->update(['disponible' => false]);

            return back()->with('success', 'Livre emprunté. Retour prévu dans 21 jours.');
        });
    }

    public function mes(Request $request): View
    {
        $emprunts = $request->user()->emprunts()
            ->with('livre')
            ->latest('emprunte_le')
            ->get();

        return view('emprunts.mes', ['emprunts' => $emprunts]);
    }

    public function retards(): View
    {
        $emprunts = Emprunt::enRetard()->with(['user', 'livre'])->orderBy('retour_prevu_le')->get();

        return view('gestion.emprunts.retards', ['emprunts' => $emprunts]);
    }

    public function retour(Emprunt $emprunt): RedirectResponse
    {
        if ($emprunt->rendu_le !== null) {
            return back()->with('error', 'Cet emprunt est déjà clôturé.');
        }

        DB::transaction(function () use ($emprunt) {
            $emprunt->update(['rendu_le' => today()]);
            $emprunt->livre()->update(['disponible' => true]);
        });

        return back()->with('success', 'Retour enregistré.');
    }
}
