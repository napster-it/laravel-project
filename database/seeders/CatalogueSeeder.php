<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Medicament;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Antibiotiques',
            'Antalgiques',
            'Vitamines',
            'Anti-inflammatoires',
            'Antiseptiques'
        ];
        $medicamentsPerCategory = 6;

        foreach ($categories as $nom) {
            $categorie = Categorie::firstOrCreate([
                'nom' => $nom
            ]);

            $remainingMedicamentCount = $medicamentsPerCategory - $categorie->medicaments()->count();

            if ($remainingMedicamentCount > 0) {
                Medicament::factory()
                    ->count($remainingMedicamentCount)
                    ->create([
                        'categorie_id' => $categorie->id
                    ]);
            }
        }
    }
}
