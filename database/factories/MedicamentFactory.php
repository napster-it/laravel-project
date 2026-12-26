<?php

namespace Database\Factories;

use App\Models\Categorie;
use App\Models\Medicament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medicament>
 */
class MedicamentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'categorie_id' => Categorie::factory(),
            'nom' => fake()->word(),
            'principe_actif' => fake()->word(),
            'dosage' => fake()->randomElement(['250 mg', '500 mg', '1 g']),
            'forme' => fake()->randomElement(['Comprimé', 'Gélule', 'Sirop']),
            'prix' => fake()->randomFloat(2, 5, 200),
            'seuil_alerte' => fake()->numberBetween(5, 20),
            'ordonnance_requise' => fake()->boolean(),
        ];
    }
}