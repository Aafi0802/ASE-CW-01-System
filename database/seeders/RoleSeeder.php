<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin (Head Office)', 'slug' => 'admin', 'description' => 'Head Office administrators and managers'],
            ['name' => 'RDC Staff', 'slug' => 'rdc_staff', 'description' => 'Regional Distribution Centre staff'],
            ['name' => 'Logistics Staff', 'slug' => 'logistics_staff', 'description' => 'Delivery and logistics team'],
            ['name' => 'Retail Customer', 'slug' => 'customer', 'description' => 'Retail customer portal users'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
