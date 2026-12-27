
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvement_stocks', function (Blueprint $table) {
            $table->id();

            // Relation avec Lot
            $table->foreignId('lot_id')
                ->constrained('lots')
                ->restrictOnDelete();

            // Type de mouvement
            $table->enum('type', [
                'entree',
                'sortie',
                'retour',
            ]);

            $table->unsignedInteger('quantite');
            $table->date('date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvement_stocks');
    }
};
