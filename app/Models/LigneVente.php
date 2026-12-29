<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneVente extends Model
{
    use HasFactory;

    protected $fillable = ['vente_id', 'medicament_id', 'lot_id', 'quantite', 'prix_unitaire'];

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }
    // Les lots utilisés pour servir cette ligne
    public function allocations()
    {
        return $this->hasMany(AllocationLot::class);
    }
}