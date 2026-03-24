<?php // tests/Unit/Events/InventoryEventsTest.php

use App\Events\LowStockDetected;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use App\Listeners\GenerateRestockNotice;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Queue;
use Illuminate\Events\CallQueuedListener;
use Mockery\MockInterface;
use Spatie\Permission\Models\Role;

it('LowStockDetected queues GenerateRestockNotice', function () {
    Queue::fake();
    $inventory = Inventory::factory()->create();
    $product = Product::factory()->create();
    LowStockDetected::dispatch($inventory, $product, 5);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === GenerateRestockNotice::class);
});

it('GenerateRestockNotice calls NotificationService::notifyLowStock', function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    
    // Seed role and user
    $role = Role::firstOrCreate(['name' => 'hq_manager', 'guard_name' => 'web']);
    $manager = User::factory()->create();
    $manager->assignRole($role);

    $service = mock(NotificationService::class, function (MockInterface $mock) {
        $mock->shouldReceive('notifyLowStock')->once();
        $mock->shouldReceive('notify')->atLeast()->once();
    });
    
    $inventory = Inventory::factory()->create();
    $product = Product::factory()->create();
    $event = new LowStockDetected($inventory, $product, 5);
    
    $listener = new GenerateRestockNotice($service);
    $listener->handle($event);
});
