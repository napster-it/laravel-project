<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use App\Services\Journal;
use App\Services\VenteService;
use RuntimeException;

class CommandeController extends Controller
{
    public function index()
    {
        $ventes = Vente::with('client', 'livraison', 'lignes.medicament', 'lignes.allocations.lot')
            ->where('type', 'en_ligne')
            ->latest('id')
            ->paginate(15);

        return view('admin.commandes.index', compact('ventes'));
    }

    public function valider(Vente $vente, VenteService $ventes)
    {
        try {
            $ventes->valider($vente);
        } catch (RuntimeException $e) {
            return back()->with('error', "Commande n°{$vente->id} : {$e->getMessage()}");
        }

        Journal::enregistrer('modification', "Commande n°{$vente->id} validée", $vente);

        return back()->with('success', 'Commande validée.');
    }

    public function annuler(Vente $vente, VenteService $ventes)
    {
        try {
            $ventes->annuler($vente);
        } catch (RuntimeException $e) {
            return back()->with('error', "Commande n°{$vente->id} : {$e->getMessage()}");
        }

        Journal::enregistrer('modification', "Commande n°{$vente->id} annulée", $vente);

        return back()->with('success', 'Commande annulée.');
    }
}