<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AuthActorsSeeder extends Seeder
{
    public function run(): void
    {
        $actors = [
            [
                'name' => config('services.epharma_superadmin.name'),
                'email' => config('services.epharma_superadmin.email'),
                'password' => config('services.epharma_superadmin.password'),
                'role' => 'superadmin',
            ],
            [
                'name' => config('services.epharma_admin.name'),
                'email' => config('services.epharma_admin.email'),
                'password' => config('services.epharma_admin.password'),
                'role' => 'admin',
            ],
            [
                'name' => config('services.epharma_client.name'),
                'email' => config('services.epharma_client.email'),
                'password' => config('services.epharma_client.password'),
                'role' => 'client',
            ],
        ];

        foreach ($actors as $actor) {
            if (empty($actor['email']) || empty($actor['password'])) {
                throw new RuntimeException(
                    "Email and password must be configured for the {$actor['role']} account."
                );
            }
        }

        $emails = array_column($actors, 'email');

        if (count(array_unique($emails)) !== count($emails)) {
            throw new RuntimeException('Each auth actor must have a unique email address.');
        }

        foreach ($actors as $actor) {
            $user = User::firstOrNew([
                'email' => $actor['email'],
            ]);

            $user->name = $actor['name'];
            $user->password = $actor['password'];
            $user->role = $actor['role'];
            $user->email_verified_at = now();
            $user->save();
        }
    }
}
