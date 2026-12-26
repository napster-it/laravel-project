<?php

namespace App\Services;

use App\Models\JournalActivite;
use Illuminate\Database\Eloquent\Model;

class Journal
{
    public static function enregistrer(string $action, string $description, ?Model $sujet = null): void
    {
        JournalActivite::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'sujet_type'  => $sujet ? class_basename($sujet) : null,
            'sujet_id'    => $sujet?->getKey(),
            'description' => $description,
            'ip'          => request()->ip(),
        ]);
    }
}
