<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AllocationLot extends Model
{
    protected $table = 'allocations_lots';

    protected $fillable = ['ligne_vente_id', 'lot_id', 'quantite'];

    protected function casts(): array
    {
        return ['quantite' => 'integer'];
    }

    public function ligneVente(): BelongsTo
    {
        return $this->belongsTo(LigneVente::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }
}