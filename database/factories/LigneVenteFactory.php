<?php

namespace Database\Factories;

use App\Models\Medicament;
use App\Models\Vente;
use Illuminate\Database\Eloquent\Factories\Factory;

class LigneVenteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vente_id'      => Vente::factory(),
            'medicament_id' => Medicament::factory(),
            'quantite'      => fake()->numberBetween(1, 3),
            'prix_unitaire' => fake()->randomFloat(2, 10, 100),
        ];
    }
}