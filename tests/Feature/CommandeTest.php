<?php

namespace Tests\Feature;

use App\Models\Medicament;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandeTest extends TestCase
{
    use RefreshDatabase;

    public function test_commande_fige_le_prix_et_vide_le_panier(): void
    {
        $client = User::factory()->create();
        $medicament = Medicament::factory()->create(['prix' => 12.50, 'ordonnance_requise' => false]);

        $this->actingAs($client)
            ->withSession(['panier' => [$medicament->id => 2]])
            ->post(route('commandes.store'), ['adresse' => '12 rue Atlas, Rabat'])
            ->assertSessionHas('success')
            ->assertSessionMissing('panier');

        $medicament->update(['prix' => 99]);

        $vente = Vente::firstOrFail();
        $this->assertEquals(25, $vente->total);
        $this->assertEquals(12.50, $vente->lignes->first()->prix_unitaire);
        $this->assertSame('12 rue Atlas, Rabat', $vente->livraison->adresse);
    }

    public function test_panier_vide_refuse(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('commandes.store'), ['adresse' => '12 rue Atlas, Rabat'])
            ->assertRedirect(route('panier.index'));

        $this->assertSame(0, Vente::count());
    }

    public function test_un_client_ne_voit_pas_la_commande_d_un_autre(): void
    {
        $vente = Vente::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('commandes.show', $vente))
            ->assertForbidden();
    }
}
