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
        // Yahan apni marzi ke koi bhi toy category names rakh sakte hain
        $categories = [
            'RC Cars & Drones',
            'Soft Toys & Plushies',
            'Action Figures',
            'Building Blocks',
            'Educational & STEM Toys',
            'Board Games & Puzzles',
            'Baby & Toddler Toys',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}