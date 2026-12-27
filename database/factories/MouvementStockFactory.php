<?php

namespace Database\Factories;

use App\Models\Lot;
use App\Models\MouvementStock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MouvementStock>
 */
class MouvementStockFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lot_id' => Lot::factory(),
            'type' => fake()->randomElement(['entree', 'sortie', 'retour']),
            'quantite' => fake()->numberBetween(1, 100),
            'date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
        ];
    }
}
