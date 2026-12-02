<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        $categories = Categorie::actives()
            ->withCount('livres')
            ->orderBy('nom')
            ->get();

        return view('categories.index', [
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): View
    {
        $categorie = Categorie::where('slug', $slug)->firstOrFail();

        $livres = $categorie->livres()->with(['categorie', 'auteur', 'editeur'])->orderBy('titre')->get();

        return view('categories.show', [
            'categorie' => $categorie,
            'livres' => $livres,
        ]);
    }

    public function gestionIndex(): View
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $categories = Categorie::orderBy('nom')->get();

        return view('gestion.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'couleur' => ['nullable', 'string', 'max:7'],
        ]);

        $categorie = Categorie::create([
            'nom' => $request->nom,
            'description' => $request->description ?? '',
            'slug' => Str::slug($request->nom),
            'couleur' => $request->couleur ?? '#6B7280',
            'active' => true,
        ]);

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie « '.$categorie->nom.' » ajoutée.');
    }

    public function update(Request $request, Categorie $categorie)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'couleur' => ['nullable', 'string', 'max:7'],
        ]);

        $categorie->update([
            'nom' => $request->nom,
            'slug' => Str::slug($request->nom),
            'couleur' => $request->couleur ?? $categorie->couleur,
        ]);

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie)
    {
        if (! auth()->user()?->isBibliothecaire()) {
            abort(403);
        }

        if ($categorie->livres()->exists()) {
            return redirect()->route('gestion.categories.index')->with('error', 'Cette catégorie contient des livres.');
        }

        $categorie->delete();

        return redirect()->route('gestion.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
