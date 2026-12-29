<?php

namespace Tests\Feature;

use App\Models\LigneVente;
use App\Models\Lot;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuppressionMedicamentTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_medicament_utilise_n_est_pas_supprime(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $utilises = [
            Lot::factory()->create()->medicament_id,
            LigneVente::factory()->create()->medicament_id,
        ];

        foreach ($utilises as $id) {
            $this->delete(route('admin.medicaments.destroy', $id))->assertSessionHas('error');
            $this->assertDatabaseHas('medicaments', ['id' => $id]);
        }
    }

    public function test_un_medicament_inutilise_est_supprime(): void
    {
        $medicament = Medicament::factory()->create();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->delete(route('admin.medicaments.destroy', $medicament))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('medicaments', ['id' => $medicament->id]);
    }
}