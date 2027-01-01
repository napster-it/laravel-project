<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneBonCommande extends Model
{
    protected $table = 'lignes_bon_commande';

    protected $fillable = ['bon_commande_id', 'medicament_id', 'quantite', 'numero_lot', 'date_peremption'];

    protected function casts(): array
    {
        return ['quantite' => 'integer', 'date_peremption' => 'date'];
    }

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }
}