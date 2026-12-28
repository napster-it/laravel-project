<?php

namespace Tests\Feature;

use App\Models\LigneVente;
use App\Models\Lot;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommandeTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_admin_valide_puis_annule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $medicament = Medicament::factory()->create(['ordonnance_requise' => false]);
        $ligne = LigneVente::factory()->create(['medicament_id' => $medicament->id, 'quantite' => 2]);
        $lot = Lot::factory()->create(['medicament_id' => $ligne->medicament_id, 'quantite' => 10]);

        $this->actingAs($admin)->patch(route('admin.commandes.valider', $ligne->vente_id))
            ->assertSessionHas('success');
        $this->assertSame(8, $lot->fresh()->quantite);

        $this->get(route('admin.commandes.index'))->assertOk()->assertSee($lot->numero);

        $this->patch(route('admin.commandes.valider', $ligne->vente_id))->assertSessionHas('error');

        $this->patch(route('admin.commandes.annuler', $ligne->vente_id))->assertSessionHas('success');
        $this->assertSame(10, $lot->fresh()->quantite);
    }

    public function test_un_client_n_a_pas_acces(): void
    {
        $ligne = LigneVente::factory()->create();

        $this->actingAs(User::factory()->create(['role' => 'client']))
            ->patch(route('admin.commandes.valider', $ligne->vente_id))
            ->assertForbidden();
    }
}