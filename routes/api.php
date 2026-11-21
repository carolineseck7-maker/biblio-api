<?php

use App\Http\Controllers\AuteurController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\MembreController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('auteurs', AuteurController::class);
Route::apiResource('livres', LivreController::class);
Route::apiResource('membres', MembreController::class);
Route::apiResource('emprunts', EmpruntController::class)->only(['index', 'show', 'store']);
Route::post('emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
