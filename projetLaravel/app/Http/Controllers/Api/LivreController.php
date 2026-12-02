<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $query = Livre::with(['categorie', 'auteur', 'editeur'])->orderBy('titre');

        if ($request->filled('categorie')) {
            $query->whereHas('categorie', fn ($q) => $q->where('slug', $request->string('categorie')));
        }

        if ($request->has('disponible')) {
            $query->where('disponible', filter_var($request->input('disponible'), FILTER_VALIDATE_BOOLEAN));
        }

        return LivreResource::collection($query->paginate(20));
    }

    public function show(Livre $livre)
    {
        return new LivreResource($livre->loadMissing(['auteur', 'categorie', 'editeur']));
    }

    public function store(LivreRequest $request)
    {
        $livre = Livre::create(
            $request->validated() + [
                'disponible' => $request->boolean('disponible', true),
                'nouveaute' => $request->boolean('nouveaute'),
            ]
        );

        return (new LivreResource($livre->load(['auteur', 'categorie', 'editeur'])))
            ->response()
            ->setStatusCode(201);
    }
}
