<?php

namespace Tests\Feature;

use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceptionBonTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_reception_cree_les_lots_une_seule_fois(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $medicament = Medicament::factory()->create();
        $bon = Fournisseur::create(['nom' => 'PharmaDistrib'])->bonsCommande()->create();
        $ligne = $bon->lignes()->create(['medicament_id' => $medicament->id, 'quantite' => 40]);
        $saisie = fn ($date) => ['lignes' => [$ligne->id => ['numero_lot' => 'L-001', 'date_peremption' => $date]]];

        // Un lot déjà périmé est refusé
        $this->patch(route('admin.bons.receptionner', $bon), $saisie(today()->subDay()->toDateString()))
            ->assertSessionHasErrors();
        $this->assertDatabaseCount('lots', 0);

        $date = today()->addYear()->toDateString();
        $this->patch(route('admin.bons.receptionner', $bon), $saisie($date))->assertSessionHas('success');
        $this->patch(route('admin.bons.receptionner', $bon), $saisie($date))->assertSessionHas('error');

        $this->assertDatabaseCount('lots', 1);
        $this->assertDatabaseHas('lots', ['medicament_id' => $medicament->id, 'numero' => 'L-001', 'quantite' => 40]);
        $this->assertDatabaseHas('mouvement_stocks', ['type' => 'entree', 'quantite' => 40]);
        $this->assertSame('recu', $bon->fresh()->statut);
        $this->get(route('admin.bons.show', $bon))->assertOk()->assertSee('L-001');
    }
}