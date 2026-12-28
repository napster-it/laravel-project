<?php

use App\Http\Controllers\FactureController;
use Illuminate\Support\Facades\Route;

Route::get('/factures/{vente}', [FactureController::class, 'telecharger'])
    ->middleware('auth')
    ->name('factures.telecharger');

Route::get('/verification/{code}', [FactureController::class, 'verifier'])
    ->name('factures.verifier');