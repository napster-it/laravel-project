<?php

namespace Tests\Feature;

use App\Models\Livraison;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivraisonTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_statut_avance_sans_saut(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $livraison = Livraison::factory()->create([
            'vente_id' => Vente::factory()->create(['statut' => 'validee']),
        ]);

        $this->actingAs($admin)->patch("/admin/livraisons/{$livraison->id}", ['statut' => 'livree']);
        $this->assertSame('en_attente', $livraison->fresh()->statut);

        $this->actingAs($admin)->patch("/admin/livraisons/{$livraison->id}", ['statut' => 'preparee']);
        $this->assertSame('preparee', $livraison->fresh()->statut);
        $this->assertDatabaseHas('journal_activites', ['sujet_type' => 'Livraison']);

        $this->actingAs($admin)->get('/admin/livraisons')->assertOk();
    }

    public function test_un_client_ne_voit_que_ses_livraisons(): void
    {
        $livraison = Livraison::factory()->create();
        $client = $livraison->vente->client;

        $this->actingAs($client)->get('/mes-livraisons')->assertOk();
        $this->actingAs($client)->get("/mes-livraisons/{$livraison->id}")->assertOk();
        $this->actingAs($client)->get('/admin/livraisons')->assertForbidden();

        $autre = User::factory()->create(['role' => 'client']);
        $this->actingAs($autre)->get("/mes-livraisons/{$livraison->id}")->assertForbidden();
    }

    public function test_une_commande_non_validee_ne_part_pas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (['en_attente', 'annulee'] as $statut) {
            $livraison = Livraison::factory()->create([
                'vente_id' => Vente::factory()->create(['statut' => $statut]),
            ]);

            $this->actingAs($admin)
                ->patch("/admin/livraisons/{$livraison->id}", ['statut' => 'preparee'])
                ->assertSessionHas('error');

            $this->assertSame('en_attente', $livraison->fresh()->statut);
        }
    }
}