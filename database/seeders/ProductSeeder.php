<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $subCategories = Category::whereNotNull('parent_id')->get();
        $counter = 1;

        foreach ($subCategories as $category) {
            for ($i = 1; $i <= 10; $i++) {
                $price = $faker->randomFloat(2, 50, 2500);
                $skuPrefix = strtoupper(substr($category->slug, 0, 3));
                
                Product::firstOrCreate(
                    ['sku' => sprintf('%s-%04d', $skuPrefix, $counter)],
                    [
                        'name' => ucfirst($faker->word) . " " . ucfirst($faker->word) . " " . $category->name,
                        'barcode' => $faker->unique()->isbn13(),
                        'description' => $faker->sentence(),
                        'price' => $price,
                        'category_id' => $category->id,
                    ]
                );
                
                // Set additional fields manually to avoid Fillable restrictions, or add them to DB directly.
                $prod = Product::where('sku', sprintf('%s-%04d', $skuPrefix, $counter))->first();
                \DB::table('products')->where('id', $prod->id)->update([
                    'cost_price' => $price * $faker->randomFloat(2, 0.6, 0.75),
                    'unit_of_measure' => $faker->randomElement(['each', 'carton', 'kg', 'litre']),
                    'weight_kg' => $faker->randomFloat(2, 0.1, 5.0),
                    'is_active' => true
                ]);

                $counter++;
            }
        }
    }
}
