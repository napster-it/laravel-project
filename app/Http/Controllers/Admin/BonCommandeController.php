<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BonCommande;
use App\Models\Fournisseur;
use App\Models\Medicament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\Journal;
use App\Services\StockService;
use RuntimeException;

class BonCommandeController extends Controller
{
    public function index()
    {
        $bons = BonCommande::with('fournisseur')->latest('id')->get();

        return view('admin.bons.index', compact('bons'));
    }

    public function create()
    {
        return view('admin.bons.create', [
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
            'medicaments'  => Medicament::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'fournisseur_id'         => ['required', 'exists:fournisseurs,id'],
            'lignes'                 => ['required', 'array'],
            'lignes.*.medicament_id' => ['nullable', 'required_with:lignes.*.quantite', 'distinct', 'exists:medicaments,id'],
            'lignes.*.quantite'      => ['nullable', 'required_with:lignes.*.medicament_id', 'integer', 'min:1', 'max:10000'],
        ]);

        // Les lignes laissées vides sont ignorées
        $lignes = collect($donnees['lignes'])->filter(fn ($ligne) => ! empty($ligne['medicament_id']));

        if ($lignes->isEmpty()) {
            return back()->withInput()->with('error', 'Ajoutez au moins un médicament.');
        }

        $bon = DB::transaction(function () use ($donnees, $lignes) {
            $bon = BonCommande::create(['fournisseur_id' => $donnees['fournisseur_id']]);
            $bon->lignes()->createMany($lignes->values()->all());

            return $bon;
        });

        return redirect()->route('admin.bons.show', $bon)->with('success', 'Bon de commande créé.');
    }

    public function show(BonCommande $bon)
    {
        $bon->load('fournisseur', 'lignes.medicament');

        return view('admin.bons.show', compact('bon'));
    }
        public function receptionner(Request $request, BonCommande $bon, StockService $stock)
{
    // Un numéro de lot et une date future pour chaque ligne
    $regles = [];
    foreach ($bon->lignes as $ligne) {
        $regles["lignes.{$ligne->id}.numero_lot"] = ['required', 'string', 'max:100'];
        $regles["lignes.{$ligne->id}.date_peremption"] = ['required', 'date', 'after:today'];
    }

    $donnees = $request->validate($regles);

    try {
        $stock->receptionner($bon, $donnees['lignes']);
    } catch (RuntimeException $e) {
        return back()->with('error', $e->getMessage());
    }

    Journal::enregistrer('modification', "Bon de commande n°{$bon->id} réceptionné", $bon);

    return back()->with('success', 'Bon réceptionné : les lots sont en stock.');
}
}