<?php

namespace Tests\Feature;

use App\Models\Medicament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanierTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajouter_affiche_le_bon_total(): void
    {
        $medicament = Medicament::factory()->create(['prix' => 12.50]);

        $this->post(route('panier.store', $medicament), ['quantite' => 2])
            ->assertRedirect(route('panier.index'));

        $this->get(route('panier.index'))->assertOk()->assertSee('25,00 DH');
    }

    public function test_modifier_et_retirer(): void
    {
        $medicament = Medicament::factory()->create(['prix' => 10]);

        $this->withSession(['panier' => [$medicament->id => 1]])
            ->patch(route('panier.update', $medicament), ['quantite' => 3])
            ->assertSessionHas('panier', [$medicament->id => 3]);

        $this->delete(route('panier.destroy', $medicament))
            ->assertSessionHas('panier', []);
    }

    public function test_quantite_invalide_refusee(): void
    {
        $medicament = Medicament::factory()->create();

        $this->post(route('panier.store', $medicament), ['quantite' => 0])
            ->assertSessionHasErrors('quantite')
            ->assertSessionMissing('panier');
    }
}
