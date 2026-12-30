<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LigneVente;
use App\Models\Vente;
use App\Services\StockService;

class DashboardController extends Controller
{
    public function index(StockService $stock)
    {
        // Seules les ventes validées comptent
        $duJour = Vente::where('statut', 'validee')->whereDate('created_at', today());

        $meilleurs = LigneVente::with('medicament')
            ->whereHas('vente', fn ($q) => $q->where('statut', 'validee')
                ->where('created_at', '>=', now()->subDays(30)))
            ->selectRaw('medicament_id, SUM(quantite) as total')
            ->groupBy('medicament_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'nombre'      => (clone $duJour)->count(),
            'montant'     => (clone $duJour)->sum('total'),
            'enAttente'   => Vente::where('statut', 'en_attente')->count(),
            'meilleurs'   => $meilleurs,
            'stockFaible' => $stock->stockFaible(),
            'lots'        => $stock->lotsProchesPeremption(),
        ]);
    }
}