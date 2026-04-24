


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompetenceController; // Attention à la casse (C majuscule recommandé)
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\UserCompetenceController;
use App\Http\Controllers\web\UtilisateurController;

// 1. Placer les routes spécifiques AVANT les apiResource
Route::get('/competences/search', [competenceController::class, 'search']);

// 2. Déclaration des ressources
Route::apiResource('competences', CompetenceController::class);
Route::apiResource('interventions', InterventionController::class);
Route::apiResource('utilisateurs', UtilisateurController::class);

// 3. Gestion des clés composites pour UserCompetence
Route::apiResource('usercompetences', UserCompetenceController::class)->except(['show','update','destroy']);

Route::get('usercompetences/{code_user}/{code_comp}', [UserCompetenceController::class, 'show']);
Route::put('usercompetences/{code_user}/{code_comp}', [UserCompetenceController::class, 'update']);
Route::patch('usercompetences/{code_user}/{code_comp}', [UserCompetenceController::class, 'update']);
Route::delete('usercompetences/{code_user}/{code_comp}', [UserCompetenceController::class, 'destroy']);