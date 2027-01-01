<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();

        return view('admin.fournisseurs.index', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        Fournisseur::create($this->valider($request));

        return back()->with('success', 'Fournisseur ajouté.');
    }

    public function edit(Fournisseur $fournisseur)
    {
        return view('admin.fournisseurs.edit', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $fournisseur->update($this->valider($request, $fournisseur));

        return redirect()->route('admin.fournisseurs.index')->with('success', 'Fournisseur modifié.');
    }

    private function valider(Request $request, ?Fournisseur $fournisseur = null): array
    {
        return $request->validate([
            'nom'       => ['required', 'string', 'max:255', Rule::unique('fournisseurs')->ignore($fournisseur)],
            'telephone' => ['nullable', 'string', 'max:30'],
            'email'     => ['nullable', 'email', 'max:255'],
            'adresse'   => ['nullable', 'string', 'max:255'],
        ]);
    }
}