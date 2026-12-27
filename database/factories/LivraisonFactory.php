<?php

namespace Database\Factories;

use App\Models\Vente;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivraisonFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vente_id' => Vente::factory(),
            'adresse'  => fake()->address(),
            'statut'   => 'en_attente',
        ];
    }
}