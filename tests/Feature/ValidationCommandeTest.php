<?php

namespace Tests\Feature;

use App\Models\LigneVente;
use App\Models\Lot;
use App\Models\Medicament;
use App\Models\Vente;
use App\Services\VenteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class ValidationCommandeTest extends TestCase
{
    use RefreshDatabase;

    // Deux lots (10 et 20 boîtes) et une commande en attente
    private function preparer(int $quantite, bool $ordonnance = false): array
    {
        $medicament = Medicament::factory()->create(['ordonnance_requise' => $ordonnance]);
        $proche = Lot::factory()->create(['medicament_id' => $medicament->id, 'quantite' => 10, 'date_peremption' => today()->addMonth()]);
        $loin = Lot::factory()->create(['medicament_id' => $medicament->id, 'quantite' => 20, 'date_peremption' => today()->addYear()]);
        $vente = Vente::factory()->create();
        LigneVente::factory()->create(['vente_id' => $vente->id, 'medicament_id' => $medicament->id, 'quantite' => $quantite]);

        return [$vente, $proche, $loin];
    }

    private function assertRefuse(callable $action): void
    {
        try {
            $action();
            $this->fail('Une erreur était attendue.');
        } catch (RuntimeException) {
        }
    }

    public function test_validation_fefo_puis_annulation(): void
    {
        [$vente, $proche, $loin] = $this->preparer(15);
        $service = app(VenteService::class);

        $service->valider($vente);
        $this->assertSame('validee', $vente->statut);
        $this->assertSame(0, $proche->fresh()->quantite);
        $this->assertSame(15, $loin->fresh()->quantite);
        $this->assertDatabaseCount('allocations_lots', 2);

        // Pas de double débit
        $this->assertRefuse(fn () => $service->valider($vente));
        $this->assertSame(15, $loin->fresh()->quantite);

        $service->annuler($vente);
        $this->assertSame(10, $proche->fresh()->quantite);
        $this->assertSame(20, $loin->fresh()->quantite);

        // Pas de double retour
        $this->assertRefuse(fn () => $service->annuler($vente));
        $this->assertSame(20, $loin->fresh()->quantite);
    }

    public function test_stock_insuffisant_annule_toute_la_transaction(): void
    {
        [$vente, $proche] = $this->preparer(5);
        $rupture = Medicament::factory()->create(['ordonnance_requise' => false]);
        LigneVente::factory()->create(['vente_id' => $vente->id, 'medicament_id' => $rupture->id, 'quantite' => 1]);

        $this->assertRefuse(fn () => app(VenteService::class)->valider($vente));

        $this->assertSame(10, $proche->fresh()->quantite);
        $this->assertSame('en_attente', $vente->fresh()->statut);
        $this->assertDatabaseCount('allocations_lots', 0);
        $this->assertDatabaseCount('mouvement_stocks', 0);
    }

    public function test_ordonnance_requise_bloque_la_validation(): void
    {
        [$vente, $proche] = $this->preparer(1, true);

        $this->assertRefuse(fn () => app(VenteService::class)->valider($vente));
        $this->assertSame(10, $proche->fresh()->quantite);
    }

    public function test_annulation_refusee_si_livraison_preparee(): void
    {
        [$vente] = $this->preparer(1);
        $vente->livraison()->create(['adresse' => '12 rue Atlas', 'statut' => 'preparee']);

        $this->assertRefuse(fn () => app(VenteService::class)->annuler($vente));
        $this->assertSame('en_attente', $vente->fresh()->statut);
    }
}