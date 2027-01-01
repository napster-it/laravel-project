<?php

use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    // rescue : la page reste affichable même sans base de données
    return view('home', [
        'categories' => rescue(fn () => \App\Models\Categorie::orderBy('nom')->take(8)->get(), collect(), false),
        'produits'   => rescue(fn () => \App\Models\Medicament::latest('id')->take(4)->get(), collect(), false),
    ]);
});

// Inclusion des autres fichiers de routes
require __DIR__ . '/auth.php';

// Routes de Karem (test temporairement désactivé)
require __DIR__ . '/catalogue.php';

// Routes de Mouad (test temporairement désactivé)
require __DIR__ . '/boutique.php';

// Journal des activités
require __DIR__ . '/journal.php';

// Livraisons
require __DIR__ . '/livraison.php';
// Factures
require __DIR__ . '/facture.php';


// Validation des commandes
require __DIR__ . '/commandes.php';

// Alertes de stock
require __DIR__ . '/stock.php';


// Tableau de bord
require __DIR__ . '/dashboard.php';

// Ordonnances
require __DIR__ . '/ordonnances.php';
// Fournisseurs et bons de commande
require __DIR__ . '/approvisionnement.php';

// Comptoir
require __DIR__ . '/comptoir.php';

