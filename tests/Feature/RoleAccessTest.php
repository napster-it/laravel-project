<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a user with a specific role.
     */
    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();

        // Attribuer explicitement le rôle
        $user->role = $role;
        $user->save();

        return $user;
    }

    /**
     * A client cannot access admin users.
     */
    public function test_client_cannot_access_admin_users(): void
    {
        $client = $this->createUserWithRole('client');

        $response = $this->actingAs($client)
            ->get('/admin/users');

        $response->assertForbidden();
    }

    /**
     * An admin cannot access admin users.
     */
    public function test_admin_cannot_access_admin_users(): void
    {
        $admin = $this->createUserWithRole('admin');

        $response = $this->actingAs($admin)
            ->get('/admin/users');

        $response->assertForbidden();
    }

    /**
     * A superadmin can access admin users.
     */
    public function test_superadmin_can_access_admin_users(): void
    {
        $superadmin = $this->createUserWithRole('superadmin');

        $response = $this->actingAs($superadmin)
            ->get('/admin/users');

        $response->assertOk();
    }
}
