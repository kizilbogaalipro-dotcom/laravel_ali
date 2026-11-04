<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $query = Livre::with(['categorie', 'auteur'])->orderBy('titre');

        if ($request->filled('categorie')) {
            $query->whereHas('categorie', fn ($q) => $q->where('slug', $request->string('categorie')));
        }

        if ($request->has('disponible')) {
            $query->where('disponible', filter_var($request->input('disponible'), FILTER_VALIDATE_BOOLEAN));
        }

        $livres = $query->paginate(15);

        $data = $livres->getCollection()->map(function (Livre $livre): array {
            return [
                'id' => $livre->id,
                'titre' => $livre->titre,
                'auteur' => $livre->auteur?->nom_complet ?? '',
                'categorie' => $livre->categorie?->nom,
                'annee' => $livre->annee,
                'disponible' => (bool) $livre->disponible,
            ];
        })->values()->all();

        return response()->json([
            'data' => $data,
            'links' => [
                'first' => $livres->url(1),
                'last' => $livres->url($livres->lastPage()),
            ],
            'meta' => [
                'current_page' => $livres->currentPage(),
                'total' => $livres->total(),
            ],
        ]);
    }

    public function show(Livre $livre)
    {
        return response()->json([
            'data' => [
                'id' => $livre->id,
                'titre' => $livre->titre,
                'auteur' => $livre->auteur?->nom_complet ?? '',
                'categorie' => $livre->categorie?->nom,
                'annee' => $livre->annee,
                'disponible' => (bool) $livre->disponible,
            ],
        ]);
    }

    public function store(Request $request)
    {
        if (! $request->user()?->isBibliothecaire()) {
            abort(403);
        }

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'integer', 'exists:auteurs,id'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'annee' => ['required', 'integer', 'min:0', 'max:2100'],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => ['nullable', 'string', 'max:255', 'unique:livres,isbn'],
            'resume' => ['nullable', 'string'],
            'disponible' => ['nullable', 'boolean'],
        ]);

        $livre = Livre::create($validated + ['disponible' => true]);

        return response()->json([
            'data' => [
                'id' => $livre->id,
                'titre' => $livre->titre,
                'auteur' => $livre->auteur?->nom_complet ?? '',
                'categorie' => $livre->categorie?->nom,
                'annee' => $livre->annee,
                'disponible' => (bool) $livre->disponible,
            ],
        ], 201);
    }
}
