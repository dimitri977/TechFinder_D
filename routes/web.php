<?php

use App\Http\Controllers\web\CompetenceController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::redirect('web/utilisateur', 'web/utilisateurs');

Route::get('web/competences/search', [CompetenceController::class, 'search'])->name('competences.search');
Route::post('web/competences', [CompetenceController::class, 'store'])->name('competences.store');
Route::get('web/competences', [CompetenceController::class, 'index'])->name('web.competences.index');
Route::get('web/competences/create', [CompetenceController::class, 'create'])->name('web.competences.create');
Route::post('web/competences', [CompetenceController::class, 'store'])->name('web.competences.store');
Route::get('web/competences/{id}/edit', [CompetenceController::class, 'edit'])->name('web.competences.edit');
Route::put('web/competences/{id}', [CompetenceController::class, 'update'])->name('web.competences.update');
Route::delete('web/competences/{id}', [CompetenceController::class, 'destroy'])->name('web.competences.destroy');

Route::prefix('web')->name('web.')->group(function () {
    Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
    Route::put('/utilisateurs/{code_user}', [UtilisateurController::class, 'update'])->name('utilisateurs.update');
    Route::delete('/utilisateurs/{code_user}', [UtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');
    Route::post('/utilisateurs', [UtilisateurController::class, 'store'])->name('utilisateurs.store');
});
// Route::apiResource('competences', CompetenceController::class);
// Route::apiResource('user-competences', UserCompetenceController::class);
