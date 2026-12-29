<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use App\Models\Vente;
use App\Services\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LivraisonController extends Controller
{
    public function index()
    {
        $livraisons = Livraison::with('vente.client')->latest('id')->paginate(15);

        return view('admin.livraisons.index', compact('livraisons'));
    }

    public function avancer(Request $request, Livraison $livraison)
    {
        $statut = $request->input('statut');

        $erreur = DB::transaction(function () use ($livraison, $statut) {
            // Même ordre de verrouillage que l'annulation : vente, puis livraison
            $vente = Vente::lockForUpdate()->findOrFail($livraison->vente_id);
            $actuelle = Livraison::lockForUpdate()->findOrFail($livraison->id);

            if ($vente->statut !== 'validee') {
                return "La commande doit être validée avant la livraison.";
            }

            // Seul le statut suivant est accepté : ni saut, ni double clic
            if ($statut === null || $statut !== $actuelle->suivant()) {
                return 'Changement de statut impossible.';
            }

            $actuelle->update([
                'statut'         => $statut,
                'date_livraison' => $statut === 'livree' ? now() : null,
            ]);

            return null;
        });

        if ($erreur) {
            return back()->with('error', $erreur);
        }

        Journal::enregistrer('modification', "Livraison n°{$livraison->id} : " . Livraison::STATUTS[$statut], $livraison);

        return back()->with('success', 'Statut mis à jour.');
    }
}