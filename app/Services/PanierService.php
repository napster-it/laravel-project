<?php

namespace App\Services;

use App\Models\Medicament;
use Illuminate\Support\Collection;

class PanierService
{
    private const CLE = 'panier';

    // Le panier en session : [medicament_id => quantité]
    public function contenu(): array
    {
        return session()->get(self::CLE, []);
    }

    public function ajouter(int $id, int $quantite = 1): void
    {
        $this->modifier($id, ($this->contenu()[$id] ?? 0) + $quantite);
    }

    public function modifier(int $id, int $quantite): void
    {
        if ($quantite <= 0) {
            $this->retirer($id);

            return;
        }

        $panier = $this->contenu();
        $panier[$id] = $quantite;
        session()->put(self::CLE, $panier);
    }

    public function retirer(int $id): void
    {
        $panier = $this->contenu();
        unset($panier[$id]);
        session()->put(self::CLE, $panier);
    }

    public function vider(): void
    {
        session()->forget(self::CLE);
    }

    // Les prix viennent toujours de la base
    public function lignes(): Collection
    {
        $panier = $this->contenu();

        return Medicament::whereIn('id', array_keys($panier))
            ->get()
            ->map(fn (Medicament $m) => [
                'medicament' => $m,
                'quantite' => $panier[$m->id],
                'sous_total' => round($m->prix * $panier[$m->id], 2),
            ]);
    }

    public function total(): float
    {
        return round($this->lignes()->sum('sous_total'), 2);
    }
}
