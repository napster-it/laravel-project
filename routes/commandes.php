<?php

use App\Http\Controllers\Admin\CommandeController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::patch('/commandes/{vente}/valider', [CommandeController::class, 'valider'])->name('commandes.valider');
    Route::patch('/commandes/{vente}/annuler', [CommandeController::class, 'annuler'])->name('commandes.annuler');
});