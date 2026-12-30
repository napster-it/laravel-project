<?php

namespace Tests\Feature;

use App\Models\LigneVente;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_seules_les_ventes_validees_sont_comptees(): void
    {
        $validee = Vente::factory()->create(['statut' => 'validee', 'total' => 50]);
        Vente::factory()->create(['statut' => 'en_attente', 'total' => 999]);
        LigneVente::factory()->create(['vente_id' => $validee->id, 'quantite' => 3]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin')
            ->assertOk()
            ->assertViewHas('nombre', 1)
            ->assertViewHas('montant', fn ($montant) => (float) $montant === 50.0)
            ->assertViewHas('meilleurs', fn ($liste) => (int) $liste->first()->total === 3);
    }

    public function test_un_client_n_a_pas_acces(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'client']))
            ->get('/admin')
            ->assertForbidden();
    }
}