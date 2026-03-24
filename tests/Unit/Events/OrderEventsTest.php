<?php // tests/Unit/Events/OrderEventsTest.php

use App\Events\OrderPlaced;
use App\Events\OrderDelivered;
use App\Events\OrderCancelled;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\User;
use App\Listeners\SendOrderConfirmationNotification;
use App\Listeners\NotifyRdcStaffOfNewOrder;
use App\Listeners\SendDeliveryConfirmationNotification;
use App\Listeners\SendOrderCancelledNotification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Events\CallQueuedListener;

it('OrderPlaced event carries the correct order', function () {
    $order = Order::factory()->make(); 
    $event = new OrderPlaced($order);
    expect($event->order)->toBe($order);
});

it('dispatching OrderPlaced queues SendOrderConfirmationNotification', function () {
    Queue::fake();
    $order = Order::factory()->create();
    OrderPlaced::dispatch($order);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === SendOrderConfirmationNotification::class);
});

it('dispatching OrderPlaced queues NotifyRdcStaffOfNewOrder', function () {
    Queue::fake();
    $order = Order::factory()->create();
    OrderPlaced::dispatch($order);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === NotifyRdcStaffOfNewOrder::class);
});

it('dispatching OrderDelivered queues SendDeliveryConfirmationNotification', function () {
    Queue::fake();
    $order = Order::factory()->create();
    $delivery = Delivery::factory()->create(['order_id' => $order->id]);
    OrderDelivered::dispatch($order, $delivery);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === SendDeliveryConfirmationNotification::class);
});

it('dispatching OrderCancelled queues SendOrderCancelledNotification', function () {
    Queue::fake();
    $order = Order::factory()->create();
    $user = User::factory()->create();
    OrderCancelled::dispatch($order, $user);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === SendOrderCancelledNotification::class);
});
