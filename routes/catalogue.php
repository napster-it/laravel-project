
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\MedicamentController;

// Routes réservées aux administrateurs
Route::middleware(['auth', 'role:admin,superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Gestion des catégories
        Route::resource('categories', CategorieController::class);

        // Gestion des médicaments
        Route::resource('medicaments', MedicamentController::class);

    });
