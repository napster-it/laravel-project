<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use App\Services\PanierService;
use App\Services\VenteService;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    // Historique des commandes du client
    public function index(Request $request)
    {
        $ventes = Vente::where('user_id', $request->user()->id)
            ->latest('id')
            ->get();

        return view('shop.commandes.index', compact('ventes'));
    }

    // Formulaire avec l'adresse
    public function create(PanierService $panier)
    {
        if ($panier->lignes()->isEmpty()) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }

        $total = $panier->total();

        return view('shop.commandes.create', compact('total'));
    }

    // Enregistrer la commande
    public function store(Request $request, PanierService $panier, VenteService $ventes)
    {
        $donnees = $request->validate(['adresse' => 'required|string|min:5|max:255']);

        if ($panier->lignes()->isEmpty()) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }
     

        $vente = $ventes->creerCommande($request->user(), $donnees['adresse']);

        return redirect()->route('commandes.show', $vente)->with('success', 'Commande enregistrée.');
    }

    // Détail d'une commande
    public function show(Request $request, Vente $vente)
    {
        // Un client ne voit que ses commandes
        abort_unless($vente->user_id === $request->user()->id, 403);

        $vente->load('lignes.medicament', 'livraison');

        return view('shop.commandes.show', compact('vente'));
    }
}
