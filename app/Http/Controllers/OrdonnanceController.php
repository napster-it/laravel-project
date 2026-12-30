<?php

namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Services\Journal;
use App\Services\VenteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class OrdonnanceController extends Controller
{
    // La photo : seulement pour son propriétaire et les admins
    public function voir(Request $request, Ordonnance $ordonnance)
    {
        $user = $request->user();

        abort_unless(
            $ordonnance->vente->user_id === $user->id || in_array($user->role, ['admin', 'superadmin']),
            403
        );

        return Storage::disk('local')->response($ordonnance->fichier);
    }

    public function accepter(Ordonnance $ordonnance)
    {
        if ($ordonnance->statut !== 'en_attente' || $ordonnance->vente->statut !== 'en_attente') {
            return back()->with('error', 'Cette ordonnance a déjà été traitée.');
        }

        $ordonnance->update(['statut' => 'acceptee']);

        Journal::enregistrer('modification', "Ordonnance n°{$ordonnance->id} acceptée", $ordonnance);

        return back()->with('success', 'Ordonnance acceptée.');
    }

    // Refuser : le motif est obligatoire et la commande est annulée
    public function refuser(Request $request, Ordonnance $ordonnance, VenteService $ventes)
    {
        $donnees = $request->validate(['motif_refus' => 'required|string|max:255']);

        if ($ordonnance->statut !== 'en_attente') {
            return back()->with('error', 'Cette ordonnance a déjà été traitée.');
        }

        try {
            DB::transaction(function () use ($ordonnance, $ventes, $donnees) {
                $ventes->annuler($ordonnance->vente);

                $ordonnance->update([
                    'statut' => 'refusee',
                    'motif_refus' => $donnees['motif_refus'],
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        Journal::enregistrer('modification', "Ordonnance n°{$ordonnance->id} refusée", $ordonnance);

        return back()->with('success', 'Ordonnance refusée, commande annulée.');
    }
}
