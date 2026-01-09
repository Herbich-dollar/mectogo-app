<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MatchController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Routes Publiques (Visiteurs non connectés)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Si l'utilisateur est déjà connecté, on l'envoie sur son accueil interne
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    // Sinon, on lui montre la page de présentation (Landing Page)
    return view('home');
});

/*
|--------------------------------------------------------------------------
| Routes Authentifiées (Utilisateurs connectés)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Accueil interne (Statistiques et qui m'a liké)
    Route::get('/dashboard', [MatchController::class, 'dashboard'])->name('dashboard');

    // 2. Système de Matchs et Découverte
    Route::get('/discover', [MatchController::class, 'index'])->name('discover');
    Route::post('/like/{id}', [MatchController::class, 'like'])->name('like');
    Route::get('/my-matches', [MatchController::class, 'matches'])->name('matches');

    // 3. Gestion du profil utilisateur (Breeze par défaut)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Authentification (Login, Register, etc.)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';