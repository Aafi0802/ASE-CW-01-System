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
            VehicleSeeder::class,
            DeliverySeeder::class,
        ]);
    }
}
