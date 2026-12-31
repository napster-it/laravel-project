<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('lignes_bon_commande', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bon_commande_id')->constrained('bons_commande')->cascadeOnDelete();
        $table->foreignId('medicament_id')->constrained('medicaments')->restrictOnDelete();
        $table->unsignedInteger('quantite');
        $table->string('numero_lot')->nullable();
        $table->date('date_peremption')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('lignes_bon_commande');
}
};
