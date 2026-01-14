<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ServiceCategorySeeder::class,
        ]);

        // Seeders optionnels pour développement
        // Décommenter les lignes ci-dessous si nécessaire
        
        // $this->call([
        //     UserSeeder::class,
        //     BarberSeeder::class,
        //     ServiceSeeder::class,
        // ]);
    }
}
