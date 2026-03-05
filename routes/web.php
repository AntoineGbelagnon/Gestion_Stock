<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\ParametreController;
use Illuminate\Support\Facades\Route;

// ── Page d'accueil ────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ── Authentification ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// ── Routes protégées ──────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produits & Fournisseurs
    Route::get('/produits/preview-reference', [ProduitController::class, 'previewReference'])->name('produits.preview-reference');
    Route::resource('produits',     ProduitController::class)    ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('fournisseurs', FournisseurController::class)->only(['index', 'store', 'update', 'destroy']);

    // Ventes
    Route::get('/ventes',              [VenteController::class, 'index'])  ->name('ventes.index');
    Route::post('/ventes',             [VenteController::class, 'store'])  ->name('ventes.store');
    Route::get('/ventes/{id}/recu',    [VenteController::class, 'recu'])   ->name('ventes.recu');
    Route::delete('/ventes/{id}',      [VenteController::class, 'destroy'])->name('ventes.destroy');

    // Factures
    Route::get('/factures',            [FactureController::class, 'index'])->name('factures.index');

    // Rapports
    Route::get('/rapports',            [RapportController::class, 'index'])->name('rapports.index');

    // Utilisateurs (admin seulement)
    Route::get('/utilisateurs',        [UtilisateurController::class, 'index'])       ->name('utilisateurs.index');
    Route::post('/utilisateurs',       [UtilisateurController::class, 'store'])       ->name('utilisateurs.store');
    Route::delete('/utilisateurs/{id}',[UtilisateurController::class, 'destroy'])     ->name('utilisateurs.destroy');

    // Paramètres
    Route::get('/parametres',          [ParametreController::class, 'index']) ->name('parametres.index');
    Route::post('/parametres',         [ParametreController::class, 'update'])->name('parametres.update');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});