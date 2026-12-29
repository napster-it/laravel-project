<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocations_lots', function (Blueprint $table) {
            $table->id();

            // Ligne de vente servie
            $table->foreignId('ligne_vente_id')
                ->constrained('ligne_ventes')
                ->restrictOnDelete();

            // Lot dans lequel le stock a été pris
            $table->foreignId('lot_id')
                ->constrained('lots')
                ->restrictOnDelete();

            $table->unsignedInteger('quantite');
            $table->timestamps();

            // Un même lot n'apparaît qu'une fois par ligne
            $table->unique(['ligne_vente_id', 'lot_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocations_lots');
    }
};