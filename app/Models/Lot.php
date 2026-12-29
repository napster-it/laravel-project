<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicament_id',
        'numero',
        'date_peremption',
        'quantite',
    ];

    protected function casts(): array
    {
        return [
            'date_peremption' => 'date',
            'quantite' => 'integer',
        ];
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }
    
    public function allocations(): HasMany
    {
        return $this->hasMany(AllocationLot::class);
    }

    public function estPerime(): bool
    {
        return $this->date_peremption->isPast();
    }
}
