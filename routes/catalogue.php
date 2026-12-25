
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\MedicamentController;

// Routes réservées aux administrateurs
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,superadmin'])
    ->group(function () {

        // Gestion des catégories
        Route::resource('categories', CategorieController::class);

        // Gestion des médicaments
        Route::resource('medicaments', MedicamentController::class);

    });
