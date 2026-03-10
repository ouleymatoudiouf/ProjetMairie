<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\DecisionController;
use App\Http\Controllers\RetraiteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Ressources classiques
Route::resource('directions', DirectionController::class);
Route::resource('agents', AgentController::class);
Route::resource('decisions', DecisionController::class);

// Routes Retraite (si tu veux garder un contrôle séparé)
Route::get('retraites', [RetraiteController::class,'index'])->name('retraites.index');
Route::get('retraites/verifier', [RetraiteController::class,'verifier'])->name('retraites.verifier');

// Décision de retraite et autres décisions centralisées via DecisionController
Route::get('agents/{agent}/decision', [DecisionController::class,'createForAgent'])->name('decisions.createForAgent');
Route::post('agents/{agent}/decision', [DecisionController::class,'storeForAgent'])->name('decisions.storeForAgent');

// Génération PDF pour les décisions
Route::get('decisions/{decision}/pdf', [DecisionController::class,'pdf'])->name('decisions.pdf');
Route::get('decisions/{id}/certificat', [DecisionController::class, 'generateCertificat'])->name('decisions.certificat');
// Décision automatique de retraite
Route::get('retraites/decision/{agent}', [DecisionController::class,'createRetraite'])->name('decisions.createRetraite');
Route::post('retraites/decision/{agent}', [DecisionController::class,'storeRetraite'])->name('decisions.storeRetraite');

// Routes CRUD pour les décisions
Route::resource('decisions', DecisionController::class);

// Route spécifique pour générer le PDF d’une décision
Route::get('decisions/{decision}/pdf', [DecisionController::class, 'pdf'])->name('decisions.pdf');

// Route spécifique pour générer le certificat PDF
Route::get('decisions/{decision}/certificat', [DecisionController::class, 'generateCertificat'])->name('decisions.certificat');

// Routes spécifiques pour créer une décision de retraite depuis un agent
Route::get('agents/{agent}/decision/retraite', [DecisionController::class, 'createRetraite'])->name('decisions.createRetraite');
Route::post('agents/{agent}/decision/retraite', [DecisionController::class, 'storeRetraite'])->name('decisions.storeRetraite');
Route::get('agents/{agent}/decision', [DecisionController::class,'createForAgent'])->name('decisions.createForAgent');
Route::post('agents/{agent}/decision', [DecisionController::class,'storeForAgent'])->name('decisions.storeForAgent');
