<?php

namespace Tests\Feature;

use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_catalogue_page(): void
    {
        $medicament = Medicament::factory()->create([
            'nom' => 'Paracetamol',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/catalogue')
            ->assertOk()
            ->assertSee('Gestion des médicaments')
            ->assertSee($medicament->nom)
            ->assertSee(route('admin.categories.create'), false)
            ->assertSee('+ Ajouter une catégorie');
    }

    public function test_guest_is_redirected_to_login_from_the_catalogue_page(): void
    {
        $this->get('/admin/catalogue')
            ->assertRedirect(route('login'));
    }
}
