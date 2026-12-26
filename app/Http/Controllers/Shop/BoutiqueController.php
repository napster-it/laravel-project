<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Medicament;
use Illuminate\Http\Request;

class BoutiqueController extends Controller
{
    // Liste avec recherche et filtre par catégorie
    public function index(Request $request)
    {
        $recherche = $request->string('q')->trim()->toString();
        $categorieId = $request->integer('categorie');

        $medicaments = Medicament::with('categorie')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('principe_actif', 'like', "%{$recherche}%");
                });
            })
            ->when($categorieId, fn ($query) => $query->where('categorie_id', $categorieId))
            ->orderBy('nom')
            ->simplePaginate(9)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get();

        return view('shop.index', compact('medicaments', 'categories', 'recherche', 'categorieId'));
    }

    // Fiche d'un médicament
    public function show(Medicament $medicament)
    {
        return view('shop.show', compact('medicament'));
    }
}
