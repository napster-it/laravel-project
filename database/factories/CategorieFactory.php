<?php

namespace Database\Factories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categorie>
 */
class CategorieFactory extends Factory
{
    private const CATEGORY_NAMES = [
        'Antibiotiques',
        'Antalgiques',
        'Vitamines',
        'Anti-inflammatoires',
        'Antiseptiques',
    ];

    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(self::CATEGORY_NAMES).' '.fake()->uuid(),
        ];
    }
}
