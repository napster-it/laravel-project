<?php

use App\Http\Controllers\Admin\FournisseurController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::resource('fournisseurs', FournisseurController::class)
        ->only(['index', 'store', 'edit', 'update']);
});