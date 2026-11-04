<?php

namespace App\Http\Controllers;

use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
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

        $query = Livre::with(['auteur', 'categorie'])->orderBy('titre');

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
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function show(Livre $livre): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        return view('gestion.livres.show', [
            'livre' => $livre->load(['auteur', 'categorie']),
        ]);
    }

    public function store(LivreRequest $request)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $livre = Livre::create($request->validated() + ['disponible' => $request->boolean('disponible', true)]);

        return redirect()->route('gestion.livres.index')->with('success', 'Le livre a bien été ajouté.');
    }

    public function edit(Livre $livre): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        return view('gestion.livres.edit', [
            'livre' => $livre->load(['auteur', 'categorie']),
            'auteurs' => Auteur::orderBy('nom')->orderBy('prenom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function update(LivreRequest $request, Livre $livre)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $livre->fill($request->validated() + ['disponible' => $request->boolean('disponible', true)]);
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
