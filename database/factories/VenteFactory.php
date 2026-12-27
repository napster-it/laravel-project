<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VenteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type'    => 'en_ligne',
            'statut'  => 'en_attente',
            'total'   => fake()->randomFloat(2, 20, 300),
        ];
    }
}