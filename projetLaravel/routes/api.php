<?php

use App\Http\Controllers\Api\LivreController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::get('/livres', [LivreController::class, 'index'])->name('api.livres.index');
    Route::get('/livres/{livre}', [LivreController::class, 'show'])->name('api.livres.show');
    Route::post('/livres', [LivreController::class, 'store'])->middleware('auth:sanctum')->name('api.livres.store');
});
