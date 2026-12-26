<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthActorsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthActorsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_each_auth_actor_and_can_be_repeated(): void
    {
        config([
            'services.epharma_superadmin.email' => 'superadmin@example.test',
            'services.epharma_superadmin.password' => 'superadmin-password',
            'services.epharma_admin.email' => 'admin@example.test',
            'services.epharma_admin.password' => 'admin-password',
            'services.epharma_client.email' => 'client@example.test',
            'services.epharma_client.password' => 'client-password',
        ]);

        $this->seed(AuthActorsSeeder::class);
        $this->seed(AuthActorsSeeder::class);

        $this->assertDatabaseCount('users', 3);

        foreach ([
            'superadmin@example.test' => ['superadmin', 'superadmin-password'],
            'admin@example.test' => ['admin', 'admin-password'],
            'client@example.test' => ['client', 'client-password'],
        ] as $email => [$role, $password]) {
            $user = User::where('email', $email)->firstOrFail();

            $this->assertSame($role, $user->role);
            $this->assertTrue(Hash::check($password, $user->password));
        }
    }
}
