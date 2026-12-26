<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'RC Cars & Drones',
            'Soft Toys & Plushies',
            'Action Figures',
            'Building Blocks',
            'Educational & STEM Toys',
            'Board Games & Puzzles',
            'Baby & Toddler Toys',
            'Pretend Play & Role Play',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}