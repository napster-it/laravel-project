<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ClientSeeder::class,
            AdminSeeder::class,
            SuperAdminSeeder::class,
            CatalogueSeeder::class,
            VenteSeeder::class,
            LotSeeder::class,
            MouvementStockSeeder::class,
        ]);
    }
}
