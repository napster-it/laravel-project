<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JournalActiviteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'action'      => fake()->randomElement(['connexion', 'creation', 'modification', 'suppression']),
            'description' => fake()->sentence(),
            'ip'          => fake()->ipv4(),
        ];
    }
}
