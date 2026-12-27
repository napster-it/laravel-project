<?php

namespace Database\Seeders;

use App\Models\Lot;
use App\Models\MouvementStock;
use Illuminate\Database\Seeder;

class MouvementStockSeeder extends Seeder
{
    public function run(): void
    {
        if (Lot::query()->count() === 0) {
            $this->call(LotSeeder::class);
        }

        $lotIds = Lot::query()->pluck('id');

        for ($index = 0; $index < 20; $index++) {
            MouvementStock::factory()->create([
                'lot_id' => $lotIds->random(),
            ]);
        }
    }
}
