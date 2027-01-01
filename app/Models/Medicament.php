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
        'image',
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

    // Génériques équivalents : même principe actif, dosage et forme
    public function equivalents()
    {
        return self::where('principe_actif', $this->principe_actif)
            ->where('dosage', $this->dosage)
            ->where('forme', $this->forme)
            ->whereKeyNot($this->id)
            ->orderBy('prix')
            ->get();
    }
}
