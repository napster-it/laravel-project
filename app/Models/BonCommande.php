<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class BonCommande extends Model
{
    protected $table = 'bons_commande';

    protected $fillable = ['fournisseur_id', 'statut', 'date_reception'];

    protected function casts(): array
    {
        return ['date_reception' => 'datetime'];
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function lignes()
    {
        return $this->hasMany(LigneBonCommande::class);
    }
}