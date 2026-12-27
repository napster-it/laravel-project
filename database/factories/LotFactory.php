<?php

namespace Database\Factories;

use App\Models\Lot;
use App\Models\Medicament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lot>
 */
class LotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicament_id' => Medicament::factory(),
            'numero' => fake()->unique()->bothify('LOT-####-????'),
            'date_peremption' => fake()->dateTimeBetween('+3 months', '+2 years')->format('Y-m-d'),
            'quantite' => fake()->numberBetween(50, 500),
        ];
    }
}
