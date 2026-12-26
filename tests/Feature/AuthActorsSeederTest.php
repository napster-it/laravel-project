<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthActorsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_actors_can_log_in_and_seeding_is_idempotent(): void
    {
        config([
            'services.epharma_client' => [
                'name' => 'Client Test',
                'email' => 'client@example.test',
                'password' => 'client-password',
            ],
            'services.epharma_admin' => [
                'name' => 'Admin Test',
                'email' => 'admin@example.test',
                'password' => 'admin-password',
            ],
            'services.epharma_superadmin' => [
                'name' => 'Super Admin Test',
                'email' => 'superadmin@example.test',
                'password' => 'superadmin-password',
            ],
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, User::count());

        $actors = [
            ['email' => 'client@example.test', 'password' => 'client-password', 'role' => 'client'],
            ['email' => 'admin@example.test', 'password' => 'admin-password', 'role' => 'admin'],
            ['email' => 'superadmin@example.test', 'password' => 'superadmin-password', 'role' => 'superadmin'],
        ];

        foreach ($actors as $actor) {
            $user = User::where('email', $actor['email'])->firstOrFail();

            $this->assertDatabaseHas('users', [
                'email' => $actor['email'],
                'role' => $actor['role'],
                'email_verified_at' => $user->email_verified_at,
            ]);

            $this->post(route('login.store'), [
                'email' => $actor['email'],
                'password' => $actor['password'],
            ])->assertRedirect('/');

            $this->assertAuthenticatedAs($user);

            $this->post(route('logout'));
        }

        $this->assertGuest();
    }
}
