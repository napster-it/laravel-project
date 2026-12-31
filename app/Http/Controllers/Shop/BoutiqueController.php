<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Medicament;
use Illuminate\Http\Request;

class BoutiqueController extends Controller
{
    // Liste avec recherche et filtres : catégorie, forme et prix
    public function index(Request $request)
    {
        $recherche = $request->string('q')->trim()->toString();
        $categorieId = $request->integer('categorie');
        $forme = $request->string('forme')->toString();
        $prixMin = $request->float('prix_min');
        $prixMax = $request->float('prix_max');

        $medicaments = Medicament::with('categorie')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('principe_actif', 'like', "%{$recherche}%");
                });
            })
            ->when($categorieId, fn ($query) => $query->where('categorie_id', $categorieId))
            ->when($forme !== '', fn ($query) => $query->where('forme', $forme))
            ->when($prixMin > 0, fn ($query) => $query->where('prix', '>=', $prixMin))
            ->when($prixMax > 0, fn ($query) => $query->where('prix', '<=', $prixMax))
            ->orderBy('nom')
            ->simplePaginate(12)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get();
        $formes = Medicament::distinct()->orderBy('forme')->pluck('forme');

        return view('shop.index', compact(
            'medicaments', 'categories', 'formes',
            'recherche', 'categorieId', 'forme', 'prixMin', 'prixMax'
        ));
    }

    // Fiche d'un médicament
    public function show(Medicament $medicament)
    {
        return view('shop.show', compact('medicament'));
    }
}
