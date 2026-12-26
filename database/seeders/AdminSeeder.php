<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('services.epharma_admin.email');
        $password = config('services.epharma_admin.password');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'Admin email and password must be configured in .env.'
            );
        }

        $admin = User::firstOrNew([
            'email' => $email,
        ]);

        $admin->name = config('services.epharma_admin.name');
        $admin->password = $password;
        $admin->role = 'admin';
        $admin->email_verified_at = now();

        $admin->save();
    }
}
