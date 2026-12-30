<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use App\Services\Journal;
use App\Services\VenteService;
use RuntimeException;

class VenteController extends Controller
{
    public function index()
    {
        $ventes = Vente::with('client', 'lignes.medicament')->latest('id')->paginate(15);

        return view('admin.ventes.index', compact('ventes'));
    }

    public function valider(Vente $vente, VenteService $service)
    {
        try {
            $service->valider($vente);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        Journal::enregistrer('modification', "Vente n°{$vente->id} validée", $vente);

        return back()->with('success', 'Vente validée, stock mis à jour.');
    }

    public function annuler(Vente $vente, VenteService $service)
    {
        try {
            $service->annuler($vente);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        Journal::enregistrer('modification', "Vente n°{$vente->id} annulée", $vente);

        return back()->with('success', 'Vente annulée.');
    }
}
