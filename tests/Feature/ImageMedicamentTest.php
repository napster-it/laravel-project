<?php

namespace Tests\Feature;

use App\Models\Medicament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageMedicamentTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_photo_est_enregistree_et_affichee(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $medicament = Medicament::factory()->create();
        $donnees = $medicament->only(['categorie_id', 'nom', 'principe_actif', 'dosage', 'forme', 'prix', 'seuil_alerte', 'ordonnance_requise']);

        $this->put(route('admin.medicaments.update', $medicament), $donnees + ['image' => UploadedFile::fake()->create('boite.jpg', 100, 'image/jpeg')])
            ->assertSessionHasNoErrors();

        $image = $medicament->fresh()->image;
        Storage::disk('public')->assertExists($image);
        $this->get(route('boutique.show', $medicament))->assertSee('storage/' . $image);
    }
}