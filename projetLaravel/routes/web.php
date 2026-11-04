<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\GestionLivresController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/livre/{livre}', [LivreController::class, 'show'])->whereNumber('livre')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::get('/demo/hello/{nom?}', fn (?string $nom = 'Étudiant') => view('demo.hello', ['nom' => $nom]))->name('demo.hello');
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategorieController::class, 'show'])->name('categories.show');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');

// Emprunts
Route::middleware('auth')->group(function () {
    Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'emprunter'])->name('livres.emprunter');
    Route::get('/emprunts/mes', [EmpruntController::class, 'mes'])->name('emprunts.mes');
    Route::post('/gestion/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('gestion.emprunts.retour');
    Route::get('/gestion/emprunts/retards', [EmpruntController::class, 'retards'])->name('gestion.emprunts.retards');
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
Route::middleware(['auth'])->prefix('gestion')->name('gestion.')->group(function () {
    Route::get('/livres', [GestionLivresController::class, 'index'])->name('livres.index');
    Route::get('/livres/creer', [GestionLivresController::class, 'create'])->name('livres.create');
    Route::post('/livres', [GestionLivresController::class, 'store'])->name('livres.store');
    Route::get('/livres/{livre}', [GestionLivresController::class, 'show'])->name('livres.show');
    Route::get('/livres/{livre}/edit', [GestionLivresController::class, 'edit'])->name('livres.edit');
    Route::put('/livres/{livre}', [GestionLivresController::class, 'update'])->name('livres.update');
    Route::delete('/livres/{livre}', [GestionLivresController::class, 'destroy'])->name('livres.destroy');

    Route::get('/categories', [CategorieController::class, 'gestionIndex'])->name('categories.index');
    Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');
});

// Page d'erreur 404 personnalisée
Route::fallback(fn () => response()->view('errors.404', [], 404));

Route::view('/contact', 'contact')->name('contact');
