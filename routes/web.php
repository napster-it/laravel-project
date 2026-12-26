
<?php

use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('home');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/catalogue.php';
require __DIR__ . '/boutique.php';
