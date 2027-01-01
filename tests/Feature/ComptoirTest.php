<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComptoirTest extends TestCase
{
    use RefreshDatabase;

    private function medicament(bool $ordonnance = false): array
    {
        $medicament = Medicament::factory()->create(['prix' => 10, 'ordonnance_requise' => $ordonnance]);
        $lot = Lot::factory()->create(['medicament_id' => $medicament->id, 'quantite' => 10]);

        return [$medicament, $lot];
    }

    private function vendre(Medicament $medicament, int $quantite, array $plus = [])
    {
        return $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.comptoir.store'), [
                'lignes' => [['medicament_id' => $medicament->id, 'quantite' => $quantite]],
            ] + $plus);
    }

    public function test_vendre_puis_annuler(): void
    {
        [$medicament, $lot] = $this->medicament();

        $this->vendre($medicament, 3)->assertSessionHas('success');

        $vente = Vente::firstOrFail();
        $this->assertSame('comptoir', $vente->type);
        $this->assertSame('validee', $vente->statut);
        $this->assertEquals(30, $vente->total);
        $this->assertSame(7, $lot->fresh()->quantite);

        $this->patch(route('admin.commandes.annuler', $vente))->assertSessionHas('success');
        $this->assertSame(10, $lot->fresh()->quantite);
    }

    public function test_stock_insuffisant_n_enregistre_rien(): void
    {
        [$medicament, $lot] = $this->medicament();

        $this->vendre($medicament, 50)->assertSessionHas('error');

        $this->assertSame(0, Vente::count());
        $this->assertSame(10, $lot->fresh()->quantite);
    }

    public function test_ordonnance_a_verifier(): void
    {
        [$medicament] = $this->medicament(true);

        $this->vendre($medicament, 1)->assertSessionHas('error');
        $this->vendre($medicament, 1, ['ordonnance_verifiee' => 1])->assertSessionHas('success');
    }

    public function test_un_client_n_a_pas_acces(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.comptoir.index'))
            ->assertForbidden();
    }
}
