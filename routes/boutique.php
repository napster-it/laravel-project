<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shop\BoutiqueController;
use App\Http\Controllers\Shop\PanierController;
use App\Http\Controllers\Shop\CommandeController;

// Catalogue de la boutique
Route::get('/boutique', [BoutiqueController::class, 'index'])
    ->name('boutique.index');

// Fiche détaillée d'un médicament
Route::get('/boutique/{medicament}', [BoutiqueController::class, 'show'])
    ->name('boutique.show');

// Panier
Route::get('/panier', [PanierController::class, 'index'])
    ->name('panier.index');

Route::post('/panier/{medicament}', [PanierController::class, 'store'])
    ->name('panier.store');

Route::patch('/panier/{medicament}', [PanierController::class, 'update'])
    ->name('panier.update');

Route::delete('/panier/{medicament}', [PanierController::class, 'destroy'])
    ->name('panier.destroy');

// Commandes : il faut être connecté
Route::middleware('auth')->group(function () {
    Route::get('/commande', [CommandeController::class, 'create'])->name('commandes.create');
    Route::post('/commande', [CommandeController::class, 'store'])->name('commandes.store');
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::get('/mes-commandes/{vente}', [CommandeController::class, 'show'])->name('commandes.show');
});
