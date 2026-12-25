
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminUserController;

// Routes accessibles aux visiteurs non connectés
Route::middleware('guest')->group(function () {

    // Inscription
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    // Connexion
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

});

// Déconnexion : accessible uniquement aux utilisateurs connectés
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// Gestion des administrateurs : SuperAdmin uniquement
Route::prefix('admin')
    ->name('admin.users.')
    ->middleware(['auth', 'role:superadmin'])
    ->group(function () {

        // Afficher la liste des administrateurs
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('index');

        // Créer un administrateur
        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('store');

        // Supprimer un administrateur
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('destroy');

    });
