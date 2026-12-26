<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    // Une catégorie possède plusieurs médicaments
    public function medicaments()
    {
        return $this->hasMany(Medicament::class);
    }
}