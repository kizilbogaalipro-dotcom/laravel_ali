<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\View\View;

class AuteurController extends Controller
{
    public function index(): View
    {
        $auteurs = Auteur::withCount('livres')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('auteurs.index', ['auteurs' => $auteurs]);
    }

    public function show(Auteur $auteur): View
    {
        $livres = $auteur->livres()->with(['categorie', 'editeur'])->orderBy('titre')->get();

        return view('auteurs.show', [
            'auteur' => $auteur,
            'livres' => $livres,
        ]);
    }
}
