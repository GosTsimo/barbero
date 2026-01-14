<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Coupe de Cheveux',
                'description' => 'Toutes les coupes de cheveux pour hommes et enfants.',
                'icon_url' => 'scissors',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Barbe',
                'description' => 'Taille de barbe, rasage traditionnel et entretien.',
                'icon_url' => 'beard',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Coloration',
                'description' => 'Services de coloration, mèches et décoloration.',
                'icon_url' => 'palette',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Soins du Visage',
                'description' => 'Soins hydratants, gommages et masques.',
                'icon_url' => 'face-wash',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Forfaits',
                'description' => 'Combinaisons de plusieurs services (ex: Coupe + Barbe).',
                'icon_url' => 'package',
                'display_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            ServiceCategory::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
