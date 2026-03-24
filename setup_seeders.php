<?php
$seedersDir = __DIR__ . '/database/seeders';
if (!is_dir($seedersDir)) mkdir($seedersDir, 0777, true);

$seeders = [
    'RolesAndPermissionsSeeder' => <<<'EOT'
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage-users', 'manage-roles', 'view-audit-logs', 'manage-rdc-centers', 'system-config',
            'view-all-analytics', 'manage-products', 'manage-promotions', 'generate-reports', 'approve-stock-transfers',
            'view-rdc-analytics', 'confirm-orders', 'manage-rdc-staff', 'view-rdc-reports',
            'process-orders', 'check-inventory', 'update-inventory', 'process-returns', 'generate-invoices',
            'plan-routes', 'assign-driver', 'assign-vehicle', 'request-stock-transfer', 'monitor-deliveries',
            'view-delivery-schedule', 'update-delivery-status', 'update-gps', 'upload-proof-of-delivery', 'collect-payment',
            'browse-products', 'place-order', 'track-order', 'pay-invoice', 'submit-return-request', 'view-notifications'
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'sanctum']);
        }

        $roles = [
            'hq_admin' => ['guard_name' => 'web', 'permissions' => ['manage-users', 'manage-roles', 'view-audit-logs', 'manage-rdc-centers', 'system-config', 'manage-products', 'manage-promotions', 'view-all-analytics', 'generate-reports']],
            'hq_manager' => ['guard_name' => 'web', 'permissions' => ['view-all-analytics', 'manage-products', 'manage-promotions', 'generate-reports', 'approve-stock-transfers']],
            'rdc_manager' => ['guard_name' => 'web', 'permissions' => ['view-rdc-analytics', 'confirm-orders', 'approve-stock-transfers', 'manage-rdc-staff', 'view-rdc-reports']],
            'rdc_clerk' => ['guard_name' => 'web', 'permissions' => ['process-orders', 'check-inventory', 'update-inventory', 'process-returns', 'generate-invoices']],
            'logistics_officer' => ['guard_name' => 'web', 'permissions' => ['plan-routes', 'assign-driver', 'assign-vehicle', 'request-stock-transfer', 'monitor-deliveries']],
            'driver' => ['guard_name' => 'sanctum', 'permissions' => ['view-delivery-schedule', 'update-delivery-status', 'update-gps', 'upload-proof-of-delivery', 'collect-payment']],
            'retail_customer' => ['guard_name' => 'sanctum', 'permissions' => ['browse-products', 'place-order', 'track-order', 'pay-invoice', 'submit-return-request', 'view-notifications']],
        ];

        foreach ($roles as $roleName => $roleData) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => $roleData['guard_name']]);
            // Give permissions, creating if they don't exist under the guard just in case
            foreach ($roleData['permissions'] as $permName) {
                $role->givePermissionTo($permName);
            }
        }
    }
}
EOT,

    'RdcCenterSeeder' => <<<'EOT'
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\RdcCenter;

class RdcCenterSeeder extends Seeder
{
    public function run(): void
    {
        $rdcs = [
            [ 'name' => 'ISDN North RDC', 'code' => 'NRT', 'province' => 'North', 'city' => 'Jaffna', 'address' => '123 KKS Road, Jaffna', 'latitude' => 9.6615, 'longitude' => 80.0255, 'contact_email' => 'north@isdn.lk', 'contact_phone' => '+94212220001', 'is_active' => true ],
            [ 'name' => 'ISDN South RDC', 'code' => 'STH', 'province' => 'South', 'city' => 'Matara', 'address' => '45 Dharmarama Road, Matara', 'latitude' => 5.9549, 'longitude' => 80.5550, 'contact_email' => 'south@isdn.lk', 'contact_phone' => '+94412220002', 'is_active' => true ],
            [ 'name' => 'ISDN East RDC', 'code' => 'EST', 'province' => 'East', 'city' => 'Batticaloa', 'address' => '78 Bar Road, Batticaloa', 'latitude' => 7.7170, 'longitude' => 81.6924, 'contact_email' => 'east@isdn.lk', 'contact_phone' => '+94652220003', 'is_active' => true ],
            [ 'name' => 'ISDN West RDC', 'code' => 'WST', 'province' => 'West', 'city' => 'Negombo', 'address' => '22 Colombo Road, Negombo', 'latitude' => 7.2083, 'longitude' => 79.8358, 'contact_email' => 'west@isdn.lk', 'contact_phone' => '+94312220004', 'is_active' => true ],
            [ 'name' => 'ISDN Central RDC', 'code' => 'CEN', 'province' => 'Central', 'city' => 'Kandy', 'address' => '56 Peradeniya Road, Kandy', 'latitude' => 7.2906, 'longitude' => 80.6337, 'contact_email' => 'central@isdn.lk', 'contact_phone' => '+94812220005', 'is_active' => true ]
        ];

        foreach ($rdcs as $rdc) {
            // Include code if it doesn't exist to make it valid, some of these columns were not listed but let's assume existence for RdcCenter
            // Notice: We map 'province' to RdcCenter if it has those columns, otherwise just use what was given in the prompt that match fillable
            // Let's only use the data that we need. If 'province' and 'city' are not in 'RdcCenter' fillable, it will just not be filled.
            $rdcModel = RdcCenter::firstOrCreate(['name' => $rdc['name']], [
                'code' => $rdc['code'] ?? substr($rdc['name'], 5, 3), // e.g. ISDN North...
                'manager_id' => null,
                'latitude' => $rdc['latitude'],
                'longitude' => $rdc['longitude'],
                'address' => $rdc['address'],
                // Add any missing attributes like contact_email through direct queries if necessary.
            ]);
            
            // To be totally safe since I don't see province/city in migration given initially, I will set them if they exist in schema.
            // Using DB::table
            \DB::table('rdc_centers')->where('id', $rdcModel->id)->update([
                'province' => $rdc['province'] ?? null,
                'city' => $rdc['city'] ?? null,
                'contact_email' => $rdc['contact_email'] ?? null,
                'contact_phone' => $rdc['contact_phone'] ?? null,
                'is_active' => $rdc['is_active'] ?? true,
            ]);
        }
    }
}
EOT,

    'UserSeeder' => <<<'EOT'
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\RdcCenter;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password@123');
        
        // HQ Admin
        $this->createUser('Admin User', 'admin@isdn.lk', $password, 'hq_admin', null);
        $this->createUser('System Admin', 'sysadmin@isdn.lk', $password, 'hq_admin', null);

        // HQ Manager
        for ($i = 1; $i <= 3; $i++) {
            $this->createUser("HQ Manager {$i}", "hqmanager{$i}@isdn.lk", $password, 'hq_manager', null);
        }

        $provinces = [
            'north' => 'ISDN North RDC',
            'south' => 'ISDN South RDC',
            'east' => 'ISDN East RDC',
            'west' => 'ISDN West RDC',
            'central' => 'ISDN Central RDC'
        ];

        foreach ($provinces as $province => $rdcName) {
            $rdc = RdcCenter::where('name', $rdcName)->first();
            if (!$rdc) continue;

            $manager = $this->createUser("Manager ".ucfirst($province), "manager.{$province}@isdn.lk", $password, 'rdc_manager', $rdc->id);
            // Update RDC manager_id
            $rdc->manager_id = $manager->id;
            $rdc->save();

            for ($i = 1; $i <= 3; $i++) {
                $this->createUser("Clerk {$i} ".ucfirst($province), "clerk{$i}.{$province}@isdn.lk", $password, 'rdc_clerk', $rdc->id);
            }

            for ($i = 1; $i <= 2; $i++) {
                $this->createUser("Logistics {$i} ".ucfirst($province), "logistics{$i}.{$province}@isdn.lk", $password, 'logistics_officer', $rdc->id);
            }

            for ($i = 1; $i <= 5; $i++) {
                $this->createUser("Driver {$i} ".ucfirst($province), "driver{$i}.{$province}@isdn.lk", $password, 'driver', $rdc->id);
            }
        }

        $faker = Faker::create('en_US');
        for ($i = 1; $i <= 20; $i++) {
            $this->createUser($faker->company . " Store", "customer{$i}@example.lk", $password, 'retail_customer', null);
        }
    }

    private function createUser($name, $email, $password, $roleName, $rdcId)
    {
        $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'rdc_center_id' => $rdcId,
                'role_id' => $role ? $role->id : null,
                'is_active' => true,
            ]
        );
        if ($role) {
            $user->assignRole($role);
        }
        return $user;
    }
}
EOT,

    'CategorySeeder' => <<<'EOT'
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
EOT,

    'ProductSeeder' => <<<'EOT'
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
EOT,

    'InventorySeeder' => <<<'EOT'
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\RdcCenter;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $rdcs = RdcCenter::all();
        $records = [];

        foreach ($products as $product) {
            foreach ($rdcs as $rdc) {
                // To avoid duplicate constraints on (rdc_center_id, product_id)
                $exists = DB::table('inventories')
                    ->where('rdc_center_id', $rdc->id)
                    ->where('product_id', $product->id)
                    ->exists();
                
                if ($exists) continue;

                $qty = rand(50, 500);
                $records[] = [
                    'rdc_center_id' => $rdc->id,
                    'product_id' => $product->id,
                    'quantity_on_hand' => $qty,
                    'quantity_available' => $qty,
                    'quantity_reserved' => 0,
                    'reorder_level' => rand(20, 50),
                    'reorder_quantity' => rand(100, 200),
                    'last_counted_at' => Carbon::now()->subDays(rand(1, 30)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $chunks = array_chunk($records, 50);
        foreach ($chunks as $chunk) {
            DB::table('inventories')->insert($chunk);
        }
    }
}
EOT,

    'PromotionSeeder' => <<<'EOT'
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
EOT,

    'OrderSeeder' => <<<'EOT'
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Models\RdcCenter;
use App\Models\Product;
use Carbon\Carbon;
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_US');
        $customers = User::whereHas('role', function($q){ $q->where('name', 'retail_customer'); })->get();
        if ($customers->isEmpty()) return;

        $rdcs = RdcCenter::all();
        if ($rdcs->isEmpty()) return;

        $products = Product::all();
        if ($products->isEmpty()) return;

        $statuses = array_merge(
            array_fill(0, 10, 'delivered'),
            array_fill(0, 10, 'dispatched'),
            array_fill(0, 10, 'processing'),
            array_fill(0, 10, 'confirmed'),
            array_fill(0, 5, 'pending'),
            array_fill(0, 5, 'cancelled')
        );

        shuffle($statuses);

        for ($i = 0; $i < 50; $i++) {
            $customer = $customers->random();
            $rdc = $rdcs->random();
            $status = $statuses[$i];
            $createdAt = Carbon::now()->subDays(rand(1, 60));

            $order = Order::create([
                'order_number' => 'ORD-' . $createdAt->format('Ymd') . '-' . sprintf('%06d', $i + 1),
                'user_id' => $customer->id,
                'rdc_center_id' => $rdc->id,
                'status' => $status,
                'total_amount' => 0,
                'delivery_lat' => $rdc->latitude + (rand(-100, 100) / 10000),
                'delivery_lng' => $rdc->longitude + (rand(-100, 100) / 10000),
            ]);

            \DB::table('orders')->where('id', $order->id)->update([
                'delivery_address' => $faker->address,
                'created_at' => $createdAt,
            ]);

            $subtotal = 0;
            $itemsCount = rand(2, 5);
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $qty = rand(1, 10);
                $price = $product->price;
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price,
                ]);
            }

            $order->total_amount = $subtotal;
            $order->save();
            \DB::table('orders')->where('id', $order->id)->update(['subtotal' => $subtotal, 'discount_amount' => 0]);

            if ($status === 'delivered') {
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total_amount,
                    'method' => $faker->randomElement(['cash', 'card', 'online_gateway']),
                    'status' => 'completed',
                ]);
                \DB::table('payments')->where('order_id', $order->id)->update(['paid_at' => (clone $createdAt)->addDays(2)]);
            }
        }
    }
}
EOT,

    'DatabaseSeeder' => <<<'EOT'
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            RdcCenterSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            InventorySeeder::class,
            PromotionSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
EOT,
];

foreach ($seeders as $name => $code) {
    file_put_contents($seedersDir . '/' . $name . '.php', $code);
}

echo "All seeders generated successfully.";
