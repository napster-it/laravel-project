<?php

use App\Http\Controllers\Admin\ComptoirController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/comptoir', [ComptoirController::class, 'index'])->name('comptoir.index');
    Route::post('/comptoir', [ComptoirController::class, 'store'])->name('comptoir.store');
});
