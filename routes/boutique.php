
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shop\BoutiqueController;
use App\Http\Controllers\Shop\PanierController;

// Catalogue de la boutique
Route::get('/boutique', [BoutiqueController::class, 'index'])
    ->name('boutique.index');

// Fiche détaillée d'un médicament
Route::get('/boutique/{medicament}', [BoutiqueController::class, 'show'])
    ->name('boutique.show');

// Panier
Route::get('/panier', [PanierController::class, 'index'])
    ->name('panier.index');
