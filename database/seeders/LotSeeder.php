<?php

namespace Database\Seeders;

use App\Models\Lot;
use App\Models\Medicament;
use Illuminate\Database\Seeder;

class LotSeeder extends Seeder
{
    public function run(): void
    {
        if (Medicament::query()->count() === 0) {
            $this->call(CatalogueSeeder::class);
        }

        $medicamentIds = Medicament::query()->pluck('id');

        for ($index = 0; $index < 10; $index++) {
            Lot::factory()->create([
                'medicament_id' => $medicamentIds->random(),
            ]);
        }
    }
}
