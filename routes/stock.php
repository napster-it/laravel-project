<?php

use App\Http\Controllers\Admin\AlerteStockController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,superadmin'])
    ->get('/admin/stock/alertes', [AlerteStockController::class, 'index'])
    ->name('admin.stock.alertes');