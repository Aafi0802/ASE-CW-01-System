<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Packaged Foods', 'slug' => 'packaged-foods', 'children' => [
                ['name' => 'Snacks & Biscuits', 'slug' => 'snacks-biscuits'],
                ['name' => 'Cooking Essentials', 'slug' => 'cooking-essentials'],
            ]],
            ['name' => 'Beverages', 'slug' => 'beverages', 'children' => [
                ['name' => 'Soft Drinks', 'slug' => 'soft-drinks'],
                ['name' => 'Juices & Waters', 'slug' => 'juices-waters'],
            ]],
            ['name' => 'Home Cleaning', 'slug' => 'home-cleaning', 'children' => [
                ['name' => 'Detergents', 'slug' => 'detergents'],
                ['name' => 'Surface Cleaners', 'slug' => 'surface-cleaners'],
            ]],
            ['name' => 'Personal Care', 'slug' => 'personal-care', 'children' => [
                ['name' => 'Hair Care', 'slug' => 'hair-care'],
                ['name' => 'Skin Care', 'slug' => 'skin-care'],
            ]]
        ];

        $sort = 1;
        foreach ($categories as $cat) {
            $parent = Category::firstOrCreate(['slug' => $cat['slug']], [
                'name' => $cat['name'],
                'parent_id' => null,
            ]);
            
            // Add sort_order and is_active manually if they belong in table
            \DB::table('categories')->where('id', $parent->id)->update([
                'is_active' => true,
                'sort_order' => $sort++
            ]);

            foreach ($cat['children'] as $child) {
                $childModel = Category::firstOrCreate(['slug' => $child['slug']], [
                    'name' => $child['name'],
                    'parent_id' => $parent->id,
                ]);
                \DB::table('categories')->where('id', $childModel->id)->update([
                    'is_active' => true
                ]);
            }
        }
    }
}
