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
        $cats = [
            ['name' => 'Beverages', 'description' => 'Soft drinks, juices, and water'],
            ['name' => 'Household', 'description' => 'Cleaning and household essentials'],
            ['name' => 'Snacks', 'description' => 'Chips, biscuits, and snacks'],
        ];

        foreach ($cats as $cat) {
            Category::query()->updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
