<?php

namespace App\Http\Controllers;

use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GestionLivresController extends Controller
{
    public function index(Request $request): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $query = Livre::with(['auteur', 'categorie', 'editeur'])->orderBy('titre');

        if ($request->filled('categorie')) {
            $query->where('categorie_id', $request->integer('categorie'));
        }

        $livres = $query->paginate(15)->appends($request->query());

        return view('gestion.livres.index', [
            'livres' => $livres,
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        return view('gestion.livres.create', [
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function show(Livre $livre): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        return view('gestion.livres.show', [
            'livre' => $livre->load(['auteur', 'categorie', 'editeur']),
        ]);
    }

    public function store(LivreRequest $request)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $donnees = $request->validated();
        if ($request->hasFile('couverture')) {
            $donnees['couverture'] = $request->file('couverture')->store('couvertures', 'public');
        }

        $livre = Livre::create($donnees + [
            'disponible' => $request->boolean('disponible', true),
            'nouveaute' => $request->boolean('nouveaute'),
        ]);

        return redirect()->route('gestion.livres.index')->with('success', 'Le livre a bien été ajouté.');
    }

    public function edit(Livre $livre): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        return view('gestion.livres.edit', [
            'livre' => $livre->load(['auteur', 'categorie', 'editeur']),
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function update(LivreRequest $request, Livre $livre)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $donnees = $request->validated();
        if ($request->hasFile('couverture')) {
            $donnees['couverture'] = $request->file('couverture')->store('couvertures', 'public');
        }

        $livre->fill($donnees + [
            'disponible' => $request->boolean('disponible', true),
            'nouveaute' => $request->boolean('nouveaute'),
        ]);
        $livre->save();

        return redirect()->route('gestion.livres.index')->with('success', 'Le livre a bien été modifié.');
    }

    public function destroy(Livre $livre)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $livre->delete();

        return redirect()->route('gestion.livres.index')->with('success', 'Le livre a bien été supprimé.');
    }
}
