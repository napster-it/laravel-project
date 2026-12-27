<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_id',
        'nom',
        'principe_actif',
        'dosage',
        'forme',
        'prix',
        'seuil_alerte',
        'ordonnance_requise',
    ];

    // Un médicament appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Un médicament possède plusieurs lots
    public function lots()
    {
        return $this->hasMany(Lot::class);
    }
}
