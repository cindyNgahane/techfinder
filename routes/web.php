<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\web\UtilisateurController;

// Page d'accueil (optionnelle)
Route::get('/', function () {
    return view('welcome');
});

// ==================== ROUTES COMPETENCES ====================
Route::prefix('competence')->name('competence.')->group(function () {
    Route::get('/', [CompetenceController::class, 'page'])->name('page');           // Liste paginée (vue blade)
    Route::post('/', [CompetenceController::class, 'store'])->name('store');       // Création
    Route::put('/{competence}', [CompetenceController::class, 'update'])->name('update'); // Mise à jour
    Route::delete('/{competence}', [CompetenceController::class, 'destroy'])->name('destroy'); // Suppression
});

// ==================== ROUTES UTILISATEURS (web) ====================
Route::prefix('web/utilisateurs')->name('utilisateurs.')->group(function () {
    Route::get('/', [UtilisateurController::class, 'index'])->name('index');       // Liste avec recherche + pagination
    Route::post('/', [UtilisateurController::class, 'store'])->name('store');      // Création

    Route::get('/{code_user}/edit', [UtilisateurController::class, 'edit'])->name('edit');
    Route::get('/{code_user}', [UtilisateurController::class, 'show'])->name('show'); // Affichage détail (optionnel)

    Route::put('/{code_user}', [UtilisateurController::class, 'update'])->name('update');
    Route::delete('/{code_user}', [UtilisateurController::class, 'destroy'])->name('destroy');
});