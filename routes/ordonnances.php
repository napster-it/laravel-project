<?php

use App\Http\Controllers\OrdonnanceController;
use Illuminate\Support\Facades\Route;

// La photo : utilisateur connecté (le contrôleur vérifie qui)
Route::get('/ordonnances/{ordonnance}', [OrdonnanceController::class, 'voir'])
    ->middleware('auth')
    ->name('ordonnances.voir');

// Décision : admins seulement
Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::patch('/admin/ordonnances/{ordonnance}/accepter', [OrdonnanceController::class, 'accepter'])
        ->name('admin.ordonnances.accepter');
    Route::patch('/admin/ordonnances/{ordonnance}/refuser', [OrdonnanceController::class, 'refuser'])
        ->name('admin.ordonnances.refuser');
});
