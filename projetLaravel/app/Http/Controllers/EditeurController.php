<?php

namespace App\Http\Controllers;

use App\Models\Editeur;
use Illuminate\View\View;

class EditeurController extends Controller
{
    public function index(): View
    {
        $editeurs = Editeur::withCount('livres')
            ->orderBy('nom')
            ->paginate(12);

        return view('editeurs.index', ['editeurs' => $editeurs]);
    }

    public function show(Editeur $editeur): View
    {
        $livres = $editeur->livres()
            ->with(['auteur', 'categorie', 'editeur'])
            ->orderBy('titre')
            ->paginate(12);

        return view('editeurs.show', [
            'editeur' => $editeur,
            'livres' => $livres,
        ]);
    }
}
