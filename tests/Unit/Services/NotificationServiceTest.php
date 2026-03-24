<?php // tests/Unit/Services/NotificationServiceTest.php

use App\Models\Inventory;
use App\Models\Notification;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\NotificationService;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->service = app(NotificationService::class);
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
});

it('sends a generic notification to a user', function () {
    $user = User::factory()->create();
    $this->service->notify($user, 'generic', 'Test Title', 'Test Message');

    $notif = Notification::where('user_id', $user->id)->first();

    expect($notif)->toBeInstanceOf(Notification::class)
        ->and($notif->user_id)->toBe($user->id)
        ->and($notif->title)->toBe('Test Title')
        ->and($notif->is_read)->toBeFalse();
});

it('alerts RDC staff for low stock', function () {
    $rdc   = RdcCenter::factory()->create();
    
    // Create role
    $role = Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
    
    $staff = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $staff->assignRole($role);
    
    $p = Product::factory()->create(['name' => 'Widget']);
    
    $this->service->notifyLowStock($rdc->id, $p, 5);

    $notif = Notification::where('user_id', $staff->id)->first();
    expect($notif)->not->toBeNull()
        ->and($notif->title)->toContain('Low Stock Alert')
        ->and($notif->title)->toContain('Widget'); // Widget is in Title
});
