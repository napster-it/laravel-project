<?php

use App\Http\Controllers\Admin\JournalController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:superadmin'])
    ->get('/admin/journal', [JournalController::class, 'index'])
    ->name('admin.journal.index');
