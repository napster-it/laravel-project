<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicamentRequest;
use App\Models\Categorie;
use App\Models\LigneBonCommande;
use App\Models\LigneVente;
use App\Models\Medicament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicamentController extends Controller
{
    // Afficher les médicaments avec recherche
    public function index(Request $request)
    {
        $query = Medicament::with('categorie');

        if ($request->filled('search')) {
            $query->where('nom', 'like', '%'.$request->search.'%');
        }

        $medicaments = $query->latest()->paginate(10);

        return view('admin.medicaments.index', compact('medicaments'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $categories = Categorie::all();

        return view('admin.medicaments.create', compact('categories'));
    }

    // Enregistrer un médicament
    public function store(MedicamentRequest $request)
    {
        $donnees = $request->validated();

        if ($request->hasFile('image')) {
            $donnees['image'] = $request->file('image')->store('medicaments', 'public');
        }

        Medicament::create($donnees);

        return redirect()
            ->route('admin.medicaments.index')
            ->with('success', 'Médicament ajouté avec succès !');
    }

    // Formulaire de modification
    public function edit(Medicament $medicament)
    {
        $categories = Categorie::all();

        return view('admin.medicaments.edit', compact('medicament', 'categories'));
    }

    // Modifier un médicament
    public function update(MedicamentRequest $request, Medicament $medicament)
    {
        $donnees = $request->validated();
        $ancienne = $medicament->image;

        // Sans nouveau fichier, on garde la photo actuelle
        unset($donnees['image']);

        if ($request->hasFile('image')) {
            $donnees['image'] = $request->file('image')->store('medicaments', 'public');
        }

        $medicament->update($donnees);

        if ($ancienne && isset($donnees['image'])) {
            Storage::disk('public')->delete($ancienne);
        }

        return redirect()
            ->route('admin.medicaments.index')
            ->with('success', 'Médicament modifié avec succès !');
    }

    // Supprimer un médicament
    public function destroy(Medicament $medicament)
    {
        // Un médicament utilisé doit rester dans l'historique
        if ($medicament->lots()->exists()
            || LigneVente::where('medicament_id', $medicament->id)->exists()
            || LigneBonCommande::where('medicament_id', $medicament->id)->exists()) {
            return redirect()
                ->route('admin.medicaments.index')
                ->with('error', 'Suppression impossible : ce médicament a des lots, des ventes ou des bons de commande.');
        }

        $medicament->delete();

        if ($medicament->image) {
            Storage::disk('public')->delete($medicament->image);
        }

        return redirect()
            ->route('admin.medicaments.index')
            ->with('success', 'Médicament supprimé avec succès !');
    }
}