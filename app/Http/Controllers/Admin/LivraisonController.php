<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use App\Services\Journal;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{
    public function index()
    {
        $livraisons = Livraison::with('vente.client')->latest('id')->paginate(15);

        return view('admin.livraisons.index', compact('livraisons'));
    }

    public function avancer(Request $request, Livraison $livraison)
    {
        // Seul le statut suivant est accepté : ni saut, ni double clic
        $statut = $request->input('statut');

        if ($statut === null || $statut !== $livraison->suivant()) {
            return back()->with('error', 'Changement de statut impossible.');
        }

        $livraison->update([
            'statut'         => $statut,
            'date_livraison' => $statut === 'livree' ? now() : null,
        ]);

        Journal::enregistrer('modification', "Livraison n°{$livraison->id} : " . Livraison::STATUTS[$statut], $livraison);

        return back()->with('success', 'Statut mis à jour.');
    }
}