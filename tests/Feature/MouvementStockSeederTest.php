<?php

namespace Tests\Feature;

use App\Models\Lot;
use Database\Seeders\LotSeeder;
use Database\Seeders\MouvementStockSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MouvementStockSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_movements_reuses_existing_lots(): void
    {
        $this->seed(LotSeeder::class);
        $existingLotCount = Lot::query()->count();

        $this->seed(MouvementStockSeeder::class);

        $this->assertDatabaseCount('mouvement_stocks', 20);
        $this->assertSame($existingLotCount, Lot::query()->count());
    }

    public function test_seeding_movements_creates_lots_when_none_exist(): void
    {
        $this->seed(MouvementStockSeeder::class);

        $this->assertDatabaseCount('lots', 10);
        $this->assertDatabaseCount('mouvement_stocks', 20);
    }
}
