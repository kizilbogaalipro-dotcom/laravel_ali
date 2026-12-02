<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuteurRequest;
use App\Models\Auteur;
use Illuminate\View\View;

class GestionAuteursController extends Controller
{
    public function index(): View
    {
        $auteurs = Auteur::withCount('livres')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(15);

        return view('gestion.auteurs.index', ['auteurs' => $auteurs]);
    }

    public function create(): View
    {
        return view('gestion.auteurs.create', ['auteur' => new Auteur]);
    }

    public function store(AuteurRequest $request)
    {
        $donnees = $request->validated();
        if ($request->hasFile('photo')) {
            $donnees['photo'] = $request->file('photo')->store('auteurs', 'public');
        }

        $auteur = Auteur::create($donnees);

        return redirect()->route('gestion.auteurs.index')
            ->with('success', 'Auteur « '.$auteur->nom_complet.' » ajouté.');
    }

    public function edit(Auteur $auteur): View
    {
        return view('gestion.auteurs.edit', ['auteur' => $auteur]);
    }

    public function update(AuteurRequest $request, Auteur $auteur)
    {
        $donnees = $request->validated();
        if ($request->hasFile('photo')) {
            $donnees['photo'] = $request->file('photo')->store('auteurs', 'public');
        }

        $auteur->update($donnees);

        return redirect()->route('gestion.auteurs.index')
            ->with('success', 'Auteur « '.$auteur->nom_complet.' » modifié.');
    }
}
