<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Models\Vente;
use App\Services\Journal;
use App\Services\VenteService;
use Illuminate\Http\Request;
use RuntimeException;

class ComptoirController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::orderBy('nom')->get();

        $ventes = Vente::with('lignes.medicament')
            ->where('type', 'comptoir')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.comptoir.index', compact('medicaments', 'ventes'));
    }

    public function store(Request $request, VenteService $service)
    {
        $donnees = $request->validate([
            'lignes' => 'required|array',
            'lignes.*.medicament_id' => 'nullable|integer|exists:medicaments,id',
            'lignes.*.quantite' => 'nullable|integer|min:1|max:100',
        ]);

        // Garder les lignes remplies et additionner les doublons
        $quantites = [];

        foreach ($donnees['lignes'] as $ligne) {
            if (empty($ligne['medicament_id'])) {
                continue;
            }

            $id = (int) $ligne['medicament_id'];
            $quantites[$id] = ($quantites[$id] ?? 0) + (int) ($ligne['quantite'] ?? 1);
        }

        if (! $quantites) {
            return back()->with('error', 'Choisissez au moins un médicament.');
        }

        try {
            $vente = $service->enregistrerVente($quantites, $request->boolean('ordonnance_verifiee'));
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        Journal::enregistrer('creation', "Vente au comptoir n°{$vente->id}", $vente);

        return back()->with('success', "Vente n°{$vente->id} enregistrée.");
    }
}
