<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalActivite extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $table = 'journal_activites';

    protected $fillable = ['user_id', 'action', 'sujet_type', 'sujet_id', 'description', 'ip'];

    protected static function booted(): void
    {
        // Le journal est en lecture seule : une entrée ne change jamais.
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
