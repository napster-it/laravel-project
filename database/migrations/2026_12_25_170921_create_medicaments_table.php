
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categorie_id')
                  ->constrained('categories')
                  ->cascadeOnDelete();

            $table->string('nom');
            $table->string('principe_actif');
            $table->string('dosage');
            $table->string('forme');
            $table->decimal('prix', 8, 2);
            $table->unsignedInteger('seuil_alerte')->default(0);
            $table->boolean('ordonnance_requise')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicaments');
    }
};
