<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan', 'slug' => 'makanan', 'icon' => 'utensils', 'order' => 1],
            ['name' => 'Coffee', 'slug' => 'coffee', 'icon' => 'coffee', 'order' => 2],
            ['name' => 'Non Coffee', 'slug' => 'non-coffee', 'icon' => 'glass-water', 'order' => 3],
            ['name' => 'Dessert', 'slug' => 'dessert', 'icon' => 'ice-cream', 'order' => 4],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
