<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder master dan data demo aplikasi.
     */
    public function run(): void
    {
        $this->call([
            EmissionCategorySeeder::class,
            EmissionFactorSeeder::class,
            RecommendationSeeder::class,
            DemoCompanySeeder::class,
        ]);
    }
}
