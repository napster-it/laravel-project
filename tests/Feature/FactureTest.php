<?php

namespace Tests\Feature;

use App\Models\LigneVente;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactureTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_client_telecharge_sa_facture(): void
    {
        $vente = Vente::factory()->create();
        LigneVente::factory()->create(['vente_id' => $vente->id]);

        $this->actingAs($vente->client)->get("/factures/{$vente->id}")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertNotNull($vente->fresh()->code_verification);

        $this->get('/verification/' . $vente->fresh()->code_verification)
            ->assertOk()
            ->assertSee('Facture authentique');
    }

    public function test_acces_refuse_aux_autres(): void
    {
        $vente = Vente::factory()->create();

        $this->get("/factures/{$vente->id}")->assertRedirect('/login');

        $this->actingAs(User::factory()->create(['role' => 'client']))
            ->get("/factures/{$vente->id}")->assertForbidden();

        $this->get('/verification/code-inconnu')->assertNotFound();
    }
}