<?php

namespace Database\Seeders;

use App\Models\PortfolioStyleCategory;
use Illuminate\Database\Seeder;

class PortfolioStyleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'id' => 'coupe',
                'name' => 'Coupes',
                'icon' => 'content-cut',
                'color' => '#FFC107',
            ],
            [
                'id' => 'barbe',
                'name' => 'Barbes',
                'icon' => 'face-man-shimmer',
                'color' => '#FF9800',
            ],
            [
                'id' => 'degrade',
                'name' => 'Dégradés',
                'icon' => 'blur-linear',
                'color' => '#2196F3',
            ],
            [
                'id' => 'coloration',
                'name' => 'Colorations',
                'icon' => 'palette',
                'color' => '#9C27B0',
            ],
            [
                'id' => 'style',
                'name' => 'Styles',
                'icon' => 'star',
                'color' => '#E91E63',
            ],
        ];

        foreach ($categories as $category) {
            PortfolioStyleCategory::updateOrCreate(
                ['id' => $category['id']],
                $category
            );
        }
    }
}
