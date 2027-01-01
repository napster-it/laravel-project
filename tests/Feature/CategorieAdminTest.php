<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorieAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_modifier_une_categorie(): void
    {
        $categorie = Categorie::factory()->create();

        $this->get(route('admin.categories.edit', $categorie))->assertOk();

        $this->put(route('admin.categories.update', $categorie), ['nom' => 'Antalgiques'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['id' => $categorie->id, 'nom' => 'Antalgiques']);

        // Enregistrer sans changer le nom reste possible
        $this->put(route('admin.categories.update', $categorie), ['nom' => 'Antalgiques'])
            ->assertSessionHasNoErrors();
    }

    public function test_supprimer_seulement_une_categorie_vide(): void
    {
        $vide = Categorie::factory()->create();
        $medicament = Medicament::factory()->create();

        $this->delete(route('admin.categories.destroy', $vide))->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $vide->id]);

        $this->delete(route('admin.categories.destroy', $medicament->categorie_id))->assertSessionHas('error');
        $this->assertDatabaseHas('medicaments', ['id' => $medicament->id]);
    }
}