<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\View\View;

class AccueilController extends Controller
{
    /**
     * Page d'accueil : quelques chiffres et les trois livres les plus récents.
     */
    public function index(): View
    {
        $stats = [
            'totalLivres' => Livre::count(),
            'livresDisponibles' => Livre::disponible()->count(),
            'totalCategories' => Categorie::actives()->count(),
            'totalAuteurs' => Auteur::count(),
        ];

        $livresEnVedette = Livre::with(['categorie', 'auteur', 'editeur'])
            ->where('nouveaute', true)
            ->orderByDesc('annee')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $categories = Categorie::actives()->withCount('livres')->orderBy('nom')->take(6)->get();
        $auteurs = Auteur::withCount('livres')->orderByDesc('livres_count')->orderBy('nom')->take(4)->get();

        return view('welcome', [
            'stats' => $stats,
            'livresEnVedette' => $livresEnVedette,
            'categories' => $categories,
            'auteurs' => $auteurs,
        ]);
    }
}
