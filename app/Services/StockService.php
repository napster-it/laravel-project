<?php

namespace App\Services;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\MouvementStock;
use App\Models\BonCommande;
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
    // Réception d'un bon : chaque ligne crée un lot
public function receptionner(BonCommande $bon, array $saisie): void
{
    DB::transaction(function () use ($bon, $saisie) {
        // Verrou : un double clic ne crée pas les lots deux fois
        $bon = BonCommande::lockForUpdate()->findOrFail($bon->id);

        if ($bon->statut !== 'en_attente') {
            throw new RuntimeException('Ce bon a déjà été réceptionné.');
        }

        foreach ($bon->lignes as $ligne) {
            $infos = $saisie[$ligne->id];

            $lot = Lot::create([
                'medicament_id'   => $ligne->medicament_id,
                'numero'          => $infos['numero_lot'],
                'date_peremption' => $infos['date_peremption'],
                'quantite'        => $ligne->quantite,
            ]);

            MouvementStock::create([
                'lot_id'   => $lot->id,
                'type'     => 'entree',
                'quantite' => $ligne->quantite,
                'date'     => today(),
            ]);

            $ligne->update($infos);
        }

        $bon->update(['statut' => 'recu', 'date_reception' => now()]);
    });
}

    public function medicamentsACommander()
    {
        return $this->stockFaible();
    }
}
