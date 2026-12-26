<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    /**
     * Create the SuperAdmin account.
     */
    public function run(): void
    {
        $email = config('services.epharma_superadmin.email');
        $password = config('services.epharma_superadmin.password');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'SuperAdmin email and password must be configured in .env.'
            );
        }

        // Find the account or prepare a new one
        $user = User::firstOrNew([
            'email' => $email,
        ]);

        // Configure SuperAdmin account
        $user->name = config('services.epharma_superadmin.name');
        $user->password = $password;
        $user->role = 'superadmin';
        $user->email_verified_at = now();

        $user->save();
    }
}
