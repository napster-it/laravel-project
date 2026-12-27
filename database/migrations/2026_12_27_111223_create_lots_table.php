
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->id();

            // Relation avec Medicament
            $table->foreignId('medicament_id')
                ->constrained('medicaments')
                ->restrictOnDelete();

            $table->string('numero');
            $table->date('date_peremption');
            $table->unsignedInteger('quantite');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
