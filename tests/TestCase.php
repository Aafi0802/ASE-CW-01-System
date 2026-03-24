<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        try {
            $registrar = app()->make(\Spatie\Permission\PermissionRegistrar::class);
            $registrar->forgetCachedPermissions();

            $roles = ['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'retail_customer'];
            foreach ($roles as $role) {
                \Spatie\Permission\Models\Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
            }
            
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'sanctum']);
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'web']); // for DeliveryPolicyTest
        } catch (\Illuminate\Database\QueryException $e) {
            // No database available, skip role seed
        }
    }
}
