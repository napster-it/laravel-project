<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrdonnanceTest extends TestCase
{
    use RefreshDatabase;

    // Un client commande un médicament sur ordonnance, avec la photo
    private function commander(): Vente
    {
        Storage::fake('local');

        $medicament = Medicament::factory()->create(['ordonnance_requise' => true]);
        Lot::factory()->create(['medicament_id' => $medicament->id, 'quantite' => 10]);

        $this->actingAs(User::factory()->create())
            ->withSession(['panier' => [$medicament->id => 1]])
            ->post(route('commandes.store'), [
                'adresse' => '12 rue Atlas, Rabat',
                'ordonnance' => UploadedFile::fake()->create('ordonnance.jpg', 100, 'image/jpeg'),
            ]);

        return Vente::firstOrFail();
    }

    public function test_la_photo_est_obligatoire(): void
    {
        $medicament = Medicament::factory()->create(['ordonnance_requise' => true]);

        $this->actingAs(User::factory()->create())
            ->withSession(['panier' => [$medicament->id => 1]])
            ->post(route('commandes.store'), ['adresse' => '12 rue Atlas, Rabat'])
            ->assertSessionHasErrors('ordonnance');

        $this->assertSame(0, Vente::count());
    }

    public function test_la_photo_est_privee(): void
    {
        $vente = $this->commander();
        Storage::disk('local')->assertExists($vente->ordonnance->fichier);

        $url = route('ordonnances.voir', $vente->ordonnance);

        $this->get($url)->assertOk();
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
    }

    public function test_validation_seulement_apres_acceptation(): void
    {
        $vente = $this->commander();
        $this->actingAs(User::factory()->admin()->create());

        $this->patch(route('admin.commandes.valider', $vente))->assertSessionHas('error');
        $this->patch(route('admin.ordonnances.accepter', $vente->ordonnance))->assertSessionHas('success');
        $this->patch(route('admin.commandes.valider', $vente))->assertSessionHas('success');

        $this->assertSame('validee', $vente->fresh()->statut);
    }

    public function test_refus_avec_motif_annule_la_commande(): void
    {
        $vente = $this->commander();
        $this->actingAs(User::factory()->admin()->create());

        $this->patch(route('admin.ordonnances.refuser', $vente->ordonnance), ['motif_refus' => 'Illisible'])
            ->assertSessionHas('success');

        $this->assertSame('annulee', $vente->fresh()->statut);
        $this->assertSame('Illisible', $vente->ordonnance->fresh()->motif_refus);
    }
}
