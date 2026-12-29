<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlerteStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_admin_voit_les_alertes(): void
    {
        $faible = Medicament::factory()->create(['nom' => 'Alphamed', 'seuil_alerte' => 10]);
        $correct = Medicament::factory()->create(['nom' => 'Betamed', 'seuil_alerte' => 10]);
        Lot::factory()->create(['medicament_id' => $faible->id, 'numero' => 'PROCHE', 'quantite' => 5, 'date_peremption' => today()->addDays(30)]);
        Lot::factory()->create(['medicament_id' => $correct->id, 'numero' => 'LOINTAIN', 'quantite' => 50, 'date_peremption' => today()->addYear()]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.stock.alertes'))
            ->assertOk()
            ->assertSee('Alphamed')
            ->assertSee('PROCHE')
            ->assertDontSee('Betamed')
            ->assertDontSee('LOINTAIN');
    }

    public function test_un_client_n_a_pas_acces(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'client']))
            ->get(route('admin.stock.alertes'))
            ->assertForbidden();
    }
}