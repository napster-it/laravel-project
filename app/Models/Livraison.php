<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    use HasFactory;

    // Ordre obligatoire des statuts
    public const STATUTS = [
        'en_attente' => 'En attente',
        'preparee'   => 'Préparée',
        'en_route'   => 'En route',
        'livree'     => 'Livrée',
    ];

    protected $fillable = ['vente_id', 'adresse', 'statut', 'date_livraison'];

    protected $casts = ['date_livraison' => 'datetime'];

    public function suivant(): ?string
    {
        $cles = array_keys(self::STATUTS);

        return $cles[array_search($this->statut, $cles) + 1] ?? null;
    }

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }
}