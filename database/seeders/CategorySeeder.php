<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Parent Categories
        $beverages = Category::updateOrCreate(['name' => 'Beverages'], [
            'description' => 'Soft drinks, juices, and water',
            'image' => 'https://images.unsplash.com/photo-1544145945-f904253db0ad?w=500&auto=format&fit=crop&q=60',
            'parent_id' => null,
        ]);

        $household = Category::updateOrCreate(['name' => 'Household'], [
            'description' => 'Cleaning and household essentials',
            'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=500&auto=format&fit=crop&q=60',
            'parent_id' => null,
        ]);

        $snacks = Category::updateOrCreate(['name' => 'Snacks'], [
            'description' => 'Chips, biscuits, and snacks',
            'image' => 'https://images.unsplash.com/photo-1599490659223-930b44cec354?w=500&auto=format&fit=crop&q=60',
            'parent_id' => null,
        ]);

        // Child Categories
        Category::updateOrCreate(['name' => 'Pure Water'], [
            'description' => 'Natural and distilled pure water bottles.',
            'image' => 'https://images.unsplash.com/photo-1523362622666-4c5999f12804?w=500&auto=format&fit=crop&q=60',
            'parent_id' => $beverages->id,
        ]);

        Category::updateOrCreate(['name' => 'Soft Drinks'], [
            'description' => 'Carbonated drinks and sodas.',
            'image' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=500&auto=format&fit=crop&q=60',
            'parent_id' => $beverages->id,
        ]);

        Category::updateOrCreate(['name' => 'Cleaning'], [
            'description' => 'Detergents and chemical solutions.',
            'image' => 'https://images.unsplash.com/photo-1550963295-019d8a8a61c5?w=500&auto=format&fit=crop&q=60',
            'parent_id' => $household->id,
        ]);

        Category::updateOrCreate(['name' => 'Biscuits'], [
            'description' => 'Sweet and savory biscuits.',
            'image' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=500&auto=format&fit=crop&q=60',
            'parent_id' => $snacks->id,
        ]);
    }
}
