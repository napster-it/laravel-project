<?php

namespace Tests\Feature;

use App\Models\Medicament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeneriqueTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_fiche_affiche_seulement_les_vrais_equivalents(): void
    {
        $base = ['principe_actif' => 'Paracétamol', 'dosage' => '500 mg', 'forme' => 'Comprimé'];

        $medicament = Medicament::factory()->create($base + ['nom' => 'Original']);
        Medicament::factory()->create($base + ['nom' => 'GeneriqueOk']);
        Medicament::factory()->create(['nom' => 'AutrePrincipe', 'principe_actif' => 'Ibuprofène'] + $base);
        Medicament::factory()->create(['nom' => 'AutreDosage', 'dosage' => '1 g'] + $base);
        Medicament::factory()->create(['nom' => 'AutreForme', 'forme' => 'Sirop'] + $base);

        $this->get(route('boutique.show', $medicament))
            ->assertOk()
            ->assertSee('GeneriqueOk')
            ->assertDontSee('AutrePrincipe')
            ->assertDontSee('AutreDosage')
            ->assertDontSee('AutreForme');

        $this->assertCount(1, $medicament->equivalents());
    }
}