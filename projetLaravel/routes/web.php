<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EditeurController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\GestionAuteursController;
use App\Http\Controllers\GestionEditeursController;
use App\Http\Controllers\GestionLivresController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Catalogue public
Route::get('/nouveautes', [LivreController::class, 'nouveautes'])->name('nouveautes.index');
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/livre/{livre}', [LivreController::class, 'show'])->whereNumber('livre')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::get('/demo/hello/{nom?}', fn (?string $nom = 'Étudiant') => view('demo.hello', ['nom' => $nom]))->name('demo.hello');
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategorieController::class, 'show'])->name('categories.show');
Route::get('/auteurs', [AuteurController::class, 'index'])->name('auteurs.index');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');
Route::resource('editeurs', EditeurController::class)->only(['index', 'show']);

// Emprunts
Route::middleware('auth')->group(function () {
    Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'emprunter'])->name('livres.emprunter');
    Route::get('/mes-emprunts', [EmpruntController::class, 'mes'])->name('emprunts.mes');
    Route::post('/gestion/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])
        ->middleware('role:bibliothecaire,admin')->name('gestion.emprunts.retour');
    Route::get('/gestion/emprunts/retards', [EmpruntController::class, 'retards'])
        ->middleware('role:bibliothecaire,admin')->name('gestion.emprunts.retards');
});

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Espace de gestion
Route::middleware(['auth', 'role:bibliothecaire,admin'])->prefix('gestion')->name('gestion.')->group(function () {
    Route::resource('livres', GestionLivresController::class);
    Route::resource('auteurs', GestionAuteursController::class)->except(['show', 'destroy']);
    Route::resource('editeurs', GestionEditeursController::class)->except('show');

    Route::get('/categories', [CategorieController::class, 'gestionIndex'])->name('categories.index');
    Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');
});

// Page d'erreur 404 personnalisée
Route::fallback(fn () => response()->view('errors.404', [], 404));

Route::view('/contact', 'contact')->name('contact');
