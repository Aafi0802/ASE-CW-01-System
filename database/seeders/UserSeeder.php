<?php

namespace Database\Seeders;

use App\Models\RdcCenter;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $rdcRole = Role::query()->where('slug', 'rdc_staff')->firstOrFail();
        $logRole = Role::query()->where('slug', 'logistics_staff')->firstOrFail();
        $custRole = Role::query()->where('slug', 'customer')->firstOrFail();

        $rdcNorth = RdcCenter::query()->where('code', 'RDC-NORTH')->firstOrFail();
        $rdcSouth = RdcCenter::query()->where('code', 'RDC-SOUTH')->firstOrFail();

        $users = [
            [
                'name' => 'Head Office Admin',
                'email' => 'admin@isdn.test',
                'phone' => '555-1000',
                'role_id' => $adminRole->id,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'RDC North Staff',
                'email' => 'rdc.north@isdn.test',
                'phone' => '555-1100',
                'role_id' => $rdcRole->id,
                'rdc_center_id' => $rdcNorth->id,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'RDC South Staff',
                'email' => 'rdc.south@isdn.test',
                'phone' => '555-1200',
                'role_id' => $rdcRole->id,
                'rdc_center_id' => $rdcSouth->id,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Logistics Driver',
                'email' => 'logistics@isdn.test',
                'phone' => '555-1300',
                'role_id' => $logRole->id,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Retail Customer',
                'email' => 'customer@isdn.test',
                'phone' => '555-1400',
                'role_id' => $custRole->id,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $u) {
            User::query()->updateOrCreate(['email' => $u['email']], $u);
        }
    }
}
