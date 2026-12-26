<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('services.epharma_client.email');
        $password = config('services.epharma_client.password');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'Client email and password must be configured in .env.'
            );
        }

        $client = User::firstOrNew([
            'email' => $email,
        ]);

        $client->name = config('services.epharma_client.name');
        $client->password = $password;
        $client->role = 'client';
        $client->email_verified_at = now();

        $client->save();
    }
}
