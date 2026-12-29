<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicamentRequest;
use App\Models\Categorie;
use App\Models\LigneVente;
use App\Models\Medicament;
use Illuminate\Http\Request;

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
        Medicament::create($request->validated());

        return redirect()
            ->route('admin.medicaments.index')
            ->with('success', 'Médicament ajouté avec succès !');
    }

    // Afficher un médicament
    public function show(Medicament $medicament)
    {
        return view('admin.medicaments.show', compact('medicament'));
    }

    // Formulaire de modification
    public function edit(Medicament $medicament)
    {
        $categories = Categorie::all();

        return view('admin.medicaments.edit',
            compact('medicament', 'categories'));
    }

    // Modifier un médicament
    public function update(
        MedicamentRequest $request,
        Medicament $medicament
    ) {
        $medicament->update($request->validated());

        return redirect()
            ->route('admin.medicaments.index')
            ->with('success', 'Médicament modifié avec succès !');
    }

    // Supprimer un médicament
    public function destroy(Medicament $medicament)
    {
        // Un médicament qui a des lots ou des ventes doit rester dans l'historique
        if ($medicament->lots()->exists()
            || LigneVente::where('medicament_id', $medicament->id)->exists()) {
            return redirect()
                ->route('admin.medicaments.index')
                ->with('error', 'Suppression impossible : ce médicament a des lots ou des ventes.');
        }

        $medicament->delete();

        return redirect()
            ->route('admin.medicaments.index')
            ->with('success', 'Médicament supprimé avec succès !');
    }
}