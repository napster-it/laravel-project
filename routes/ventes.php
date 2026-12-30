<?php

use App\Http\Controllers\Admin\VenteController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::patch('/ventes/{vente}/valider', [VenteController::class, 'valider'])->name('ventes.valider');
    Route::patch('/ventes/{vente}/annuler', [VenteController::class, 'annuler'])->name('ventes.annuler');
});
