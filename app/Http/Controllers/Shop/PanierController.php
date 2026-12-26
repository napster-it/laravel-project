<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Services\PanierService;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    public function __construct(private PanierService $panier) {}

    // Afficher le panier
    public function index()
    {
        $lignes = $this->panier->lignes();
        $total = $this->panier->total();

        return view('panier.index', compact('lignes', 'total'));
    }

    // Ajouter un médicament
    public function store(Request $request, Medicament $medicament)
    {
        $donnees = $request->validate(['quantite' => 'required|integer|min:1|max:100']);

        $this->panier->ajouter($medicament->id, (int) $donnees['quantite']);

        return redirect()->route('panier.index')->with('success', 'Médicament ajouté au panier.');
    }

    // Changer la quantité
    public function update(Request $request, Medicament $medicament)
    {
        $donnees = $request->validate(['quantite' => 'required|integer|min:1|max:100']);

        $this->panier->modifier($medicament->id, (int) $donnees['quantite']);

        return redirect()->route('panier.index')->with('success', 'Quantité modifiée.');
    }

    // Retirer un médicament
    public function destroy(Medicament $medicament)
    {
        $this->panier->retirer($medicament->id);

        return redirect()->route('panier.index')->with('success', 'Médicament retiré.');
    }
}
