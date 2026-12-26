<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JournalTest extends TestCase
{
    use RefreshDatabase;

    public function test_seul_le_superadmin_voit_le_journal(): void
    {
        JournalActivite::factory(3)->create();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin/journal')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'superadmin']))
            ->get('/admin/journal')->assertOk();
    }

    public function test_connexion_et_creation_sont_journalisees(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        auth()->login($admin);
        Categorie::factory()->create();

        $this->assertDatabaseHas('journal_activites', ['action' => 'connexion', 'user_id' => $admin->id]);
        $this->assertDatabaseHas('journal_activites', ['action' => 'creation', 'sujet_type' => 'Categorie']);
    }

    public function test_une_entree_ne_peut_pas_etre_supprimee(): void
    {
        $entree = JournalActivite::factory()->create();

        $entree->delete();

        $this->assertModelExists($entree);
    }
}
