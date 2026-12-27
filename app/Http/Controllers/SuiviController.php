<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use Illuminate\Http\Request;

class SuiviController extends Controller
{
    public function index(Request $request)
    {
        $livraisons = Livraison::with('vente')
            ->whereHas('vente', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('id')
            ->get();

        return view('client.livraisons.index', compact('livraisons'));
    }

    public function show(Request $request, Livraison $livraison)
    {
        // Un client ne voit que ses commandes
        abort_unless($livraison->vente->user_id === $request->user()->id, 403);

        $livraison->load('vente.lignes.medicament');

        return view('client.livraisons.show', compact('livraison'));
    }
}