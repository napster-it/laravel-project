<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Services\FactureService;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function telecharger(Request $request, Vente $vente, FactureService $factures)
    {
        // Seuls le client concerné et les admins
        $user = $request->user();
        abort_unless($vente->user_id === $user->id || in_array($user->role, ['admin', 'superadmin']), 403);

        // Pas de facture pour une vente annulée
        abort_unless($vente->statut === 'validee', 404);

        return $factures->pdf($vente)->download("facture-{$vente->id}.pdf");
    }

    // Page publique ouverte par le QR code : aucune donnée personnelle
    public function verifier(string $code)
    {
        $vente = Vente::where('code_verification', $code)->firstOrFail();

        return view('factures.verification', compact('vente'));
    }
}