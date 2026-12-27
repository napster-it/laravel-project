<?php

namespace Tests\Feature;

use App\Models\Categorie;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\LotSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LotSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_lots_with_existing_catalogue_does_not_duplicate_categories(): void
    {
        $this->seed(CatalogueSeeder::class);
        $existingCategoryCount = Categorie::query()->count();

        $this->seed(LotSeeder::class);

        $this->assertDatabaseCount('lots', 10);
        $this->assertSame($existingCategoryCount, Categorie::query()->count());
    }

    public function test_seeding_lots_creates_catalogue_when_no_medicaments_exist(): void
    {
        $this->seed(LotSeeder::class);

        $this->assertDatabaseCount('lots', 10);
        $this->assertDatabaseCount('categories', 5);
    }

    public function test_category_factory_does_not_duplicate_catalogue_category_names(): void
    {
        $this->seed(CatalogueSeeder::class);
        $existingCategoryNames = Categorie::query()->pluck('nom')->all();

        $category = Categorie::factory()->create();

        $this->assertNotContains($category->nom, $existingCategoryNames);
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'nom' => $category->nom,
        ]);
    }
}
