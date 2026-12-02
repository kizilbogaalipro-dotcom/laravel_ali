<?php

namespace App\Http\Controllers;

use App\Exceptions\EmpruntImpossible;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Services\ServiceEmprunt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function __construct(private readonly ServiceEmprunt $service) {}

    public function emprunter(Request $request, Livre $livre)
    {
        try {
            $this->service->emprunter($request->user(), $livre);
        } catch (EmpruntImpossible $exception) {
            return back()->with('error', $exception->getMessage());
        }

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
        try {
            $this->service->enregistrerRetour($emprunt);
        } catch (EmpruntImpossible $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->back()->with('success', 'Le retour a bien été enregistré.');
    }

    public function retards(): View
    {
        $emprunts = Emprunt::with(['livre', 'user'])
            ->enRetard()
            ->orderBy('retour_prevu_le')
            ->get();

        return view('gestion.emprunts.retards', [
            'emprunts' => $emprunts,
        ]);
    }
}
