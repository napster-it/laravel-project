<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class VenteService
{
    public function __construct(private PanierService $panier) {}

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
}
