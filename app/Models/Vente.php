<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'type', 'statut', 'total'];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneVente::class);
    }

    public function livraison()
    {
        return $this->hasOne(Livraison::class);
    }

    public function ordonnance()
    {
        return $this->hasOne(Ordonnance::class);
    }
}
