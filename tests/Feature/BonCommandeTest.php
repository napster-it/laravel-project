<?php

namespace Tests\Feature;

use App\Models\BonCommande;
use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BonCommandeTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_admin_cree_un_bon(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $fournisseur = Fournisseur::create(['nom' => 'PharmaDistrib']);
        $medicament = Medicament::factory()->create();
        $vide = ['medicament_id' => '', 'quantite' => ''];

        $this->get(route('admin.bons.create'))->assertOk();

        // Un bon vide est refusé
        $this->post(route('admin.bons.store'), ['fournisseur_id' => $fournisseur->id, 'lignes' => [$vide, $vide]])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('bons_commande', 0);

        $this->post(route('admin.bons.store'), [
            'fournisseur_id' => $fournisseur->id,
            'lignes' => [['medicament_id' => $medicament->id, 'quantite' => 40], $vide, $vide],
        ])->assertSessionHasNoErrors();

        $bon = BonCommande::firstOrFail();
        $this->assertSame(40, $bon->lignes()->firstOrFail()->quantite);
        $this->assertDatabaseCount('lots', 0); // le stock change seulement à la réception

        $this->get(route('admin.bons.index'))->assertOk()->assertSee('PharmaDistrib');
        $this->get(route('admin.bons.show', $bon))->assertOk()->assertSee($medicament->nom);

        // Un médicament présent sur un bon ne peut pas être supprimé
        $this->delete(route('admin.medicaments.destroy', $medicament))->assertSessionHas('error');
    }
}