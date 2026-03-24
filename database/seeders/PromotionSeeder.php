<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::whereHas('role', function($q){ $q->where('name', 'hq_manager'); })->first();
        if (!$manager) return;

        // Promotion 1
        $p1 = Promotion::create([
            'title' => 'Summer FMCG Special',
            'description' => 'Discounts on packaged foods',
            'discount_type' => 'percentage',
            'discount_value' => 10.00,
            'start_date' => Carbon::now()->subDays(5),
            'end_date' => Carbon::now()->addDays(25),
            'is_active' => true,
        ]);
        
        \DB::table('promotions')->where('id', $p1->id)->update(['created_by' => $manager->id, 'min_order_amount' => 5000.00]);

        $packagedFoodSubcats = Category::whereHas('parent', function($q) { $q->where('slug', 'packaged-foods'); })->pluck('id');
        $p1Products = \App\Models\Product::whereIn('category_id', $packagedFoodSubcats)->inRandomOrder()->limit(5)->pluck('id');
        $p1->products()->sync($p1Products);

        // Promotion 2
        $p2 = Promotion::create([
            'title' => 'Bulk Beverage Offer',
            'description' => 'Fixed discount on bulk beverages',
            'discount_type' => 'fixed',
            'discount_value' => 250.00,
            'start_date' => Carbon::now()->subDays(2),
            'end_date' => Carbon::now()->addDays(14),
            'is_active' => true,
        ]);
        \DB::table('promotions')->where('id', $p2->id)->update(['created_by' => $manager->id, 'min_order_qty' => 10]);

        $beverageSubcats = Category::whereHas('parent', function($q) { $q->where('slug', 'beverages'); })->pluck('id');
        $p2Products = \App\Models\Product::whereIn('category_id', $beverageSubcats)->inRandomOrder()->limit(5)->pluck('id');
        $p2->products()->sync($p2Products);

        // Promotion 3
        $p3 = Promotion::create([
            'title' => 'Clean Home Bundle',
            'description' => 'Discount on cleaning supplies',
            'discount_type' => 'percentage',
            'discount_value' => 15.00,
            'start_date' => Carbon::now()->subDays(1),
            'end_date' => Carbon::now()->addDays(30),
            'is_active' => true,
        ]);
        \DB::table('promotions')->where('id', $p3->id)->update(['created_by' => $manager->id, 'min_order_amount' => 3000.00]);

        $cleaningSubcats = Category::whereHas('parent', function($q) { $q->where('slug', 'home-cleaning'); })->pluck('id');
        $p3Products = \App\Models\Product::whereIn('category_id', $cleaningSubcats)->inRandomOrder()->limit(5)->pluck('id');
        $p3->products()->sync($p3Products);
    }
}
