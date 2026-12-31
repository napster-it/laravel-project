<?php

namespace Tests\Feature;

use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FournisseurTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_admin_ajoute_et_modifie_un_fournisseur(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.fournisseurs.store'), ['nom' => 'PharmaDistrib'])
            ->assertSessionHas('success');
        $fournisseur = Fournisseur::firstOrFail();

        $this->post(route('admin.fournisseurs.store'), ['nom' => 'PharmaDistrib'])
            ->assertSessionHasErrors('nom');

        $this->get(route('admin.fournisseurs.edit', $fournisseur))->assertOk();
        $this->put(route('admin.fournisseurs.update', $fournisseur), ['nom' => 'PharmaDistrib', 'telephone' => '0537000000'])
            ->assertSessionHasNoErrors();

        $this->get(route('admin.fournisseurs.index'))->assertOk()->assertSee('0537000000');
    }

    public function test_un_client_n_a_pas_acces(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'client']))
            ->get(route('admin.fournisseurs.index'))
            ->assertForbidden();
    }
}