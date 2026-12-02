<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditeurRequest;
use App\Models\Editeur;
use Illuminate\View\View;

class GestionEditeursController extends Controller
{
    public function index(): View
    {
        $editeurs = Editeur::withCount('livres')
            ->orderBy('nom')
            ->paginate(15);

        return view('gestion.editeurs.index', ['editeurs' => $editeurs]);
    }

    public function create(): View
    {
        return view('gestion.editeurs.create', ['editeur' => new Editeur]);
    }

    public function store(EditeurRequest $request)
    {
        $editeur = Editeur::create($request->validated());

        return redirect()->route('gestion.editeurs.index')
            ->with('success', 'Éditeur « '.$editeur->nom.' » ajouté.');
    }

    public function edit(Editeur $editeur): View
    {
        return view('gestion.editeurs.edit', ['editeur' => $editeur]);
    }

    public function update(EditeurRequest $request, Editeur $editeur)
    {
        $editeur->update($request->validated());

        return redirect()->route('gestion.editeurs.index')
            ->with('success', 'Éditeur « '.$editeur->nom.' » modifié.');
    }

    public function destroy(Editeur $editeur)
    {
        if ($editeur->livres()->exists()) {
            return redirect()->route('gestion.editeurs.index')
                ->with('error', 'Cet éditeur possède encore des livres et ne peut pas être supprimé.');
        }

        $editeur->delete();

        return redirect()->route('gestion.editeurs.index')
            ->with('success', 'Éditeur supprimé.');
    }
}
