<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VenteTest extends TestCase
{
    use RefreshDatabase;

    private function venteDe(Medicament $medicament, int $quantite): Vente
    {
        $vente = Vente::factory()->create();
        $vente->lignes()->create([
            'medicament_id' => $medicament->id,
            'quantite' => $quantite,
            'prix_unitaire' => 10,
        ]);

        return $vente;
    }

    private function lot(Medicament $medicament, int $quantite, int $mois): Lot
    {
        return Lot::factory()->create([
            'medicament_id' => $medicament->id,
            'quantite' => $quantite,
            'date_peremption' => today()->addMonths($mois),
        ]);
    }

    public function test_valider_puis_annuler(): void
    {
        $admin = User::factory()->admin()->create();
        $medicament = Medicament::factory()->create();
        $tard = $this->lot($medicament, 10, 12);
        $tot = $this->lot($medicament, 3, 2);
        $vente = $this->venteDe($medicament, 5);

        $this->actingAs($admin)->patch(route('admin.ventes.valider', $vente))->assertSessionHas('success');

        // Le lot qui périme le premier est vidé en premier
        $this->assertSame(0, $tot->fresh()->quantite);
        $this->assertSame(8, $tard->fresh()->quantite);
        $this->assertSame('validee', $vente->fresh()->statut);
        $this->assertCount(2, $vente->lignes()->get());

        $this->patch(route('admin.ventes.annuler', $vente))->assertSessionHas('success');

        $this->assertSame(3, $tot->fresh()->quantite);
        $this->assertSame(10, $tard->fresh()->quantite);
        $this->assertSame('annulee', $vente->fresh()->statut);
    }

    public function test_stock_insuffisant_ne_change_rien(): void
    {
        $medicament = Medicament::factory()->create();
        $lot = $this->lot($medicament, 2, 6);
        $vente = $this->venteDe($medicament, 5);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.ventes.valider', $vente))
            ->assertSessionHas('error');

        $this->assertSame(2, $lot->fresh()->quantite);
        $this->assertSame('en_attente', $vente->fresh()->statut);
    }

    public function test_un_client_ne_peut_pas_valider(): void
    {
        $vente = Vente::factory()->create();

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.ventes.valider', $vente))
            ->assertForbidden();
    }
}
