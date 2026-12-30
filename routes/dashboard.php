<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,superadmin'])
    ->get('/admin', [DashboardController::class, 'index'])
    ->name('admin.dashboard');