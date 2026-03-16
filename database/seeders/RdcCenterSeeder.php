<?php

namespace Database\Seeders;

use App\Models\RdcCenter;
use Illuminate\Database\Seeder;

class RdcCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centers = [
            ['code' => 'RDC-NORTH', 'name' => 'North Regional Distribution Centre', 'region' => 'North', 'address' => 'North Industrial Zone', 'phone' => '555-0100'],
            ['code' => 'RDC-SOUTH', 'name' => 'South Regional Distribution Centre', 'region' => 'South', 'address' => 'South Harbour Road', 'phone' => '555-0200'],
        ];

        foreach ($centers as $center) {
            RdcCenter::query()->updateOrCreate(['code' => $center['code']], $center);
        }
    }
}
