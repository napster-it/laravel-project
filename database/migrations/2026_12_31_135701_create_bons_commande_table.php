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
    Schema::create('bons_commande', function (Blueprint $table) {
        $table->id();
        $table->foreignId('fournisseur_id')->constrained('fournisseurs')->restrictOnDelete();
        $table->string('statut')->default('en_attente');
        $table->dateTime('date_reception')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('bons_commande');
}
};
