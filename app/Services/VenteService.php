<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class VenteService
{
        public function __construct(
        private PanierService $panier,
        private StockService $stock,
    ) {}

    // Transformer le panier en commande en ligne
    public function creerCommande(User $client, string $adresse): Vente
    {
        $lignes = $this->panier->lignes();

        if ($lignes->isEmpty()) {
            throw new RuntimeException('Votre panier est vide.');
        }

        // Tout est enregistré, ou rien
        $vente = DB::transaction(function () use ($client, $adresse, $lignes) {
            $vente = Vente::create([
                'user_id' => $client->id,
                'type' => 'en_ligne',
                'statut' => 'en_attente',
                'total' => $lignes->sum('sous_total'),
            ]);

            foreach ($lignes as $ligne) {
                $vente->lignes()->create([
                    'medicament_id' => $ligne['medicament']->id,
                    'quantite' => $ligne['quantite'],
                    // Prix figé au moment de la commande
                    'prix_unitaire' => $ligne['medicament']->prix,
                ]);
            }

            $vente->livraison()->create([
                'adresse' => $adresse,
                'statut' => 'en_attente',
            ]);

            return $vente;
        });

        $this->panier->vider();

        return $vente;
    }
        // Valider : le stock est débité, le lot qui périme le premier sort en premier
    public function valider(Vente $vente): void
    {
        DB::transaction(function () use ($vente) {
            // Relire la vente en la verrouillant : pas de double validation
            $vente = Vente::lockForUpdate()->findOrFail($vente->id);

            if ($vente->statut !== 'en_attente') {
                throw new RuntimeException('Cette vente a déjà été traitée.');
            }

            foreach ($vente->lignes as $ligne) {
                $lots = $this->stock->debiterFefo($ligne->medicament_id, $ligne->quantite);

                // La ligne prend le premier lot
                $premier = array_shift($lots);
                $ligne->update([
                    'lot_id' => $premier['lot_id'],
                    'quantite' => $premier['quantite'],
                ]);

                // Une ligne en plus pour chaque autre lot utilisé
                foreach ($lots as $lot) {
                    $vente->lignes()->create([
                        'medicament_id' => $ligne->medicament_id,
                        'lot_id' => $lot['lot_id'],
                        'quantite' => $lot['quantite'],
                        'prix_unitaire' => $ligne->prix_unitaire,
                    ]);
                }
            }

            $vente->update(['statut' => 'validee']);
        });
    }

    // Annuler : les quantités reviennent dans leurs lots d'origine
    public function annuler(Vente $vente): void
    {
        DB::transaction(function () use ($vente) {
            $vente = Vente::lockForUpdate()->findOrFail($vente->id);

            if ($vente->statut === 'annulee') {
                throw new RuntimeException('Cette vente est déjà annulée.');
            }

            if (in_array($vente->livraison?->statut, ['en_route', 'livree'], true)) {
                throw new RuntimeException('La commande est déjà partie.');
            }

            if ($vente->statut === 'validee') {
                $this->stock->retourner(
                    $vente->lignes->whereNotNull('lot_id')->toArray()
                );
            }

            $vente->update(['statut' => 'annulee']);
        });
    }
}
