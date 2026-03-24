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
