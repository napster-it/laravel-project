<?php

use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\MedicamentController;
use Illuminate\Support\Facades\Route;

// Routes réservées aux administrateurs
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,superadmin'])
    ->group(function () {

        Route::get('/catalogue', [MedicamentController::class, 'index'])
            ->name('catalogue');

        // Gestion des catégories
        Route::resource('categories', CategorieController::class);

        // Gestion des médicaments
        Route::resource('medicaments', MedicamentController::class);

    });
