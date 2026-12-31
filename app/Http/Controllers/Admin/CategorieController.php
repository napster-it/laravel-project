<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategorieRequest;
use App\Models\Categorie;

class CategorieController extends Controller
{
    // Afficher toutes les catégories
    public function index()
    {
        $categories = Categorie::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('admin.categories.create');
    }

    // Enregistrer une nouvelle catégorie
    public function store(CategorieRequest $request)
    {
        Categorie::create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie ajoutée avec succès !');
    }

    // Afficher le formulaire de modification
    public function edit(Categorie $categorie)
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    // Modifier une catégorie
    public function update(
        CategorieRequest $request,
        Categorie $categorie
    ) {
        $categorie->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie modifiée avec succès !');
    }

    // Supprimer une catégorie
    public function destroy(Categorie $categorie)
    {
        // La suppression effacerait aussi ses médicaments
        if ($categorie->medicaments()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Suppression impossible : cette catégorie contient des médicaments.');
        }

        $categorie->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès !');
    }
}