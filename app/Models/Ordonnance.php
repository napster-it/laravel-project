<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    protected $fillable = ['vente_id', 'fichier', 'statut', 'motif_refus'];

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }
}
