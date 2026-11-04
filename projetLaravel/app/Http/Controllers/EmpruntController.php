<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function emprunter(Request $request, Livre $livre)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        if (! $livre->disponible) {
            return back()->with('error', 'Ce livre est déjà emprunté.');
        }

        if ($user->emprunts()->enCours()->count() >= 3) {
            return back()->with('error', 'Vous avez déjà 3 emprunts en cours.');
        }

        $emprunt = $user->emprunts()->create([
            'livre_id' => $livre->id,
            'emprunte_le' => now()->toDateString(),
            'retour_prevu_le' => now()->addDays(21)->toDateString(),
        ]);

        $livre->update(['disponible' => false]);

        return redirect()->back()->with('success', 'Emprunt enregistré pour « '.$livre->titre.' ».');
    }

    public function mes(Request $request): View
    {
        $request->session()->forget('success');

        $emprunts = Auth::user()->emprunts()->with('livre')->enCours()->get();

        return view('emprunts.mes', [
            'emprunts' => $emprunts,
        ]);
    }

    public function retour(Emprunt $emprunt)
    {
        if (! Auth::user()?->isBibliothecaire()) {
            abort(403);
        }

        $emprunt->update([
            'rendu_le' => now()->toDateString(),
        ]);

        $emprunt->livre()->update(['disponible' => true]);

        return redirect()->back()->with('success', 'Le retour a bien été enregistré.');
    }

    public function retards(): View
    {
        if (! Auth::user()?->isBibliothecaire()) {
            abort(403);
        }

        $emprunts = Emprunt::with(['livre', 'user'])
            ->enCours()
            ->whereDate('retour_prevu_le', '<', now()->toDateString())
            ->orderBy('retour_prevu_le')
            ->get();

        return view('gestion.emprunts.retards', [
            'emprunts' => $emprunts,
        ]);
    }
}
