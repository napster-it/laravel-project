<?php

namespace App\Services;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockService
{
    public function debiterFefo(int $medicamentId, int $quantite): array
    {
        return DB::transaction(function () use ($medicamentId, $quantite) {

            if ($quantite <= 0) {
                throw new RuntimeException('La quantité doit être supérieure à zéro.');
            }

            // Récupérer les lots disponibles, non périmés,
            // du plus proche au plus éloigné.
            $lots = Lot::where('medicament_id', $medicamentId)
                ->whereDate('date_peremption', '>=', today())
                ->where('quantite', '>', 0)
                ->orderBy('date_peremption')
                ->lockForUpdate()
                ->get();

            // Vérifier le stock total disponible.
            $stockDisponible = $lots->sum('quantite');

            if ($stockDisponible < $quantite) {
                throw new RuntimeException('Stock insuffisant.');
            }

            $reste = $quantite;
            $lotsUtilises = [];

            foreach ($lots as $lot) {

                if ($reste <= 0) {
                    break;
                }

                $quantitePrelevee = min($lot->quantite, $reste);

                // Diminuer la quantité du lot.
                $lot->decrement('quantite', $quantitePrelevee);

                // Enregistrer le mouvement de sortie.
                MouvementStock::create([
                    'lot_id' => $lot->id,
                    'type' => 'sortie',
                    'quantite' => $quantitePrelevee,
                    'date' => today(),
                ]);

                $lotsUtilises[] = [
                    'lot_id' => $lot->id,
                    'quantite' => $quantitePrelevee,
                ];

                $reste -= $quantitePrelevee;
            }

            return $lotsUtilises;
        });
    }

    public function retourner(array $lotsUtilises): void
    {
        DB::transaction(function () use ($lotsUtilises) {

            foreach ($lotsUtilises as $element) {

                $lot = Lot::where('id', $element['lot_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantite = $element['quantite'];

                if ($quantite <= 0) {
                    throw new RuntimeException('La quantité retournée doit être positive.');
                }

                // Restaurer la quantité dans le lot d'origine.
                $lot->increment('quantite', $quantite);

                // Enregistrer le mouvement de retour.
                MouvementStock::create([
                    'lot_id' => $lot->id,
                    'type' => 'retour',
                    'quantite' => $quantite,
                    'date' => today(),
                ]);
            }
        });
    }

    public function stockFaible()
    {
        return Medicament::with(['lots' => function ($query) {
            $query->whereDate('date_peremption', '>=', today());
        }])
            ->get()
            ->filter(function ($medicament) {

                $stockDisponible = $medicament->lots->sum('quantite');

                return $stockDisponible <= $medicament->seuil_alerte;
            })
            ->values();
    }

    public function lotsProchesPeremption()
    {
        return Lot::with('medicament')
            ->whereDate('date_peremption', '>=', today())
            ->whereDate('date_peremption', '<=', today()->addDays(90))
            ->where('quantite', '>', 0)
            ->orderBy('date_peremption')
            ->get();
    }

    public function medicamentsACommander()
    {
        return $this->stockFaible();
    }
}
