<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Illuminate\Http\UploadedFile;
use App\Models\Medicament;

class VenteService
{
    public function __construct(
        private PanierService $panier,
        private StockService $stock,
    ) {}

    // Transformer le panier en commande en ligne
       public function creerCommande(User $client, string $adresse, ?UploadedFile $photo = null): Vente
    {
        $lignes = $this->panier->lignes();

        if ($lignes->isEmpty()) {
            throw new RuntimeException('Votre panier est vide.');
        }

        // Tout est enregistré, ou rien
               // Photo rangée dans le stockage privé (storage/app/private)
        $fichier = $photo?->store('ordonnances', 'local');

        // Tout est enregistré, ou rien
        $vente = DB::transaction(function () use ($client, $adresse, $lignes, $fichier)  {
            $vente = Vente::create([
                'user_id' => $client->id,
                'type' => 'en_ligne',
                'statut' => 'en_attente',
                'total' => $lignes->sum('sous_total'),
            ]);

            foreach ($lignes as $ligne) {
                $vente->lignes()->create([
                    'medicament_id' => $ligne['medicament']->id,
                    'quantite' => $ligne['quantite'],
                    // Prix figé au moment de la commande
                    'prix_unitaire' => $ligne['medicament']->prix,
                ]);
            }

            $vente->livraison()->create([
                'adresse' => $adresse,
                'statut' => 'en_attente',
            ]);

            if ($fichier) {
                $vente->ordonnance()->create(['fichier' => $fichier]);
            }
            return $vente;
        });

        $this->panier->vider();

        return $vente;
    }
        // Vente au comptoir : [medicament_id => quantité], payée et validée tout de suite
    public function enregistrerVente(array $quantites, bool $ordonnanceVerifiee = false): Vente
    {
        return DB::transaction(function () use ($quantites, $ordonnanceVerifiee) {
            // Même ordre de verrouillage que pour les commandes en ligne
            ksort($quantites);

            $medicaments = Medicament::findMany(array_keys($quantites))->keyBy('id');

            if ($medicaments->contains('ordonnance_requise', true) && ! $ordonnanceVerifiee) {
                throw new RuntimeException('Ordonnance requise : cochez la case après l’avoir vérifiée.');
            }

            $vente = Vente::create(['type' => 'comptoir', 'statut' => 'validee', 'total' => 0]);
            $total = 0;

            foreach ($quantites as $id => $quantite) {
                $medicament = $medicaments[$id];

                $ligne = $vente->lignes()->create([
                    'medicament_id' => $id,
                    'quantite' => $quantite,
                    'prix_unitaire' => $medicament->prix,
                ]);

                // Même débit FEFO que la vente en ligne
                $ligne->allocations()->createMany($this->stock->debiterFefo($id, $quantite));

                $total += $medicament->prix * $quantite;
            }

            $vente->update(['total' => round($total, 2)]);

            return $vente;
        });
    }

    // Valider une commande en ligne : c'est ici que le stock est débité
    public function valider(Vente $vente): void
    {
        DB::transaction(function () use ($vente) {
            // Verrou : un double clic attend ici, puis voit le nouveau statut
            $vente = Vente::lockForUpdate()->findOrFail($vente->id);

            if ($vente->type !== 'en_ligne' || $vente->statut !== 'en_attente') {
                throw new RuntimeException('Cette commande ne peut pas être validée.');
            }

            $lignes = $vente->lignes()->with('medicament')->orderBy('medicament_id')->get();

                       if ($lignes->contains(fn ($ligne) => $ligne->medicament->ordonnance_requise)
                && $vente->ordonnance?->statut !== 'acceptee') {
                throw new RuntimeException('Ordonnance requise : elle doit être acceptée avant la validation.');
            }

            foreach ($lignes as $ligne) {
                $lots = $this->stock->debiterFefo($ligne->medicament_id, $ligne->quantite);

                // Mémoriser les lots utilisés (lot_id et quantite)
                $ligne->allocations()->createMany($lots);
            }

            $vente->update(['statut' => 'validee']);
        });

        $vente->refresh();
    }

    // Annuler une commande et remettre le stock dans les lots d'origine
    public function annuler(Vente $vente): void
    {
        DB::transaction(function () use ($vente) {
            $vente = Vente::lockForUpdate()->findOrFail($vente->id);
            $livraison = $vente->livraison()->lockForUpdate()->first();

                        if ($vente->statut === 'annulee'
                || ($livraison && $livraison->statut !== 'en_attente')) {
                throw new RuntimeException('Cette commande ne peut plus être annulée.');
            }

            // Une commande en attente n'a aucune allocation : rien à rendre
            $allocations = $vente->lignes()->with('allocations')->get()
                ->flatMap->allocations;

            $this->stock->retourner($allocations->toArray());

            $vente->update(['statut' => 'annulee']);
        });

        $vente->refresh();
    }
}
