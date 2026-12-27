<?php

use App\Http\Controllers\Admin\LivraisonController;
use App\Http\Controllers\SuiviController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/livraisons', [LivraisonController::class, 'index'])->name('livraisons.index');
    Route::patch('/livraisons/{livraison}', [LivraisonController::class, 'avancer'])->name('livraisons.avancer');
});

Route::middleware('auth')->group(function () {
    Route::get('/mes-livraisons', [SuiviController::class, 'index'])->name('suivi.index');
    Route::get('/mes-livraisons/{livraison}', [SuiviController::class, 'show'])->name('suivi.show');
});