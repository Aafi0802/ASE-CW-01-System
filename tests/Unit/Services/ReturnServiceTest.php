<?php // tests/Unit/Services/ReturnServiceTest.php

use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\ReturnRequest;
use App\Models\User;
use App\Services\ReturnService;

beforeEach(function () {
    $this->service = app(ReturnService::class);
});

it('submits a return request with multiple items', function () {
    $order    = Order::factory()->create(['status' => 'delivered']);
    $order->delivery()->create([
        'status' => 'delivered',
        'delivered_at' => now()->subDay(),
        'driver_id' => User::factory()->create()->id,
        'delivery_route_id' => \App\Models\DeliveryRoute::factory()->create()->id,
        'stop_sequence' => 1,
    ]);
    
    $customer = User::factory()->create(['rdc_center_id' => $order->rdc_center_id]);
    $p1       = Product::factory()->create();
    $oi1      = $order->orderItems()->create(['product_id' => $p1->id, 'quantity' => 5, 'unit_price' => 100, 'line_total' => 500]);

    $request = $this->service->submitReturn($order, $customer, [
        'reason'   => 'Damaged on arrival',
        'items'    => [
            ['order_item_id' => $oi1->id, 'product_id' => $p1->id, 'quantity' => 1, 'condition' => 'good'],
        ],
    ]);

    expect($request)->toBeInstanceOf(ReturnRequest::class)
        ->and($request->status)->toBe('pending')
        ->and($request->items)->toHaveCount(1);
});

it('approves a return and restocks inventory if condition is good', function () {
    $rdc      = \App\Models\RdcCenter::factory()->create();
    $customer = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $staff    = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $p1       = Product::factory()->create();
    $inv      = Inventory::factory()->create([
        'rdc_center_id'    => $rdc->id, 
        'product_id'       => $p1->id, 
        'quantity_on_hand' => 10,
        'quantity_available' => 10,
    ]);

    $order = Order::factory()->create(['rdc_center_id' => $rdc->id, 'status' => 'delivered']);
    $oi1   = $order->orderItems()->create(['product_id' => $p1->id, 'quantity' => 5, 'unit_price' => 100, 'line_total' => 500]);

    $return = ReturnRequest::factory()->create([
        'user_id'       => $customer->id,
        'order_id'      => $order->id,
        'status'        => 'pending',
        'rdc_center_id' => $rdc->id,
    ]);
    $return->items()->create([
        'order_item_id' => $oi1->id,
        'product_id'    => $p1->id,
        'quantity'      => 5,
        'condition'     => 'good',
    ]);

    $this->service->reviewReturn($return, $staff, 'approved', 'Condition is excellent');

    $return->refresh();
    expect($return->status)->toBe('approved')
        ->and($return->reviewed_by)->toBe($staff->id);

    $inv->refresh();
    expect($inv->quantity_on_hand)->toBe(15)
        ->and($inv->quantity_available)->toBe(15);
});
