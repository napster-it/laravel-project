<?php

namespace Database\Seeders;

use App\Models\Livraison;
use App\Models\Medicament;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Database\Seeder;

class VenteSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('role', 'client')->first();
        $medicaments = Medicament::take(3)->get();

        if (! $client || $medicaments->isEmpty() || Vente::exists()) {
            return;
        }

        // Une commande de démonstration par statut
        foreach (array_keys(Livraison::STATUTS) as $statut) {
            $medicament = $medicaments->random();

            $vente = Vente::factory()->create([
                'user_id' => $client->id, 'statut' => $statut === 'en_attente' ? 'en_attente' : 'validee',
                'total'   => $medicament->prix,
            ]);

            $vente->lignes()->create([
                'medicament_id' => $medicament->id,
                'quantite'      => 1,
                'prix_unitaire' => $medicament->prix,
            ]);

            Livraison::factory()->create([
                'vente_id'       => $vente->id,
                'statut'         => $statut,
                'date_livraison' => $statut === 'livree' ? now() : null,
            ]);
        }
    }
}