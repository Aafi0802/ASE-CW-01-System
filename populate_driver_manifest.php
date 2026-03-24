<?php
use App\Models\User;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\RdcCenter;
use App\Models\Product;
use Illuminate\Support\Str;

// 1. Setup Driver
$driver = User::updateOrCreate(['email' => 'saman.np@isdn.lk'], [
    'name' => 'Saman Gunawardena',
    'password' => bcrypt('password'),
    'role_id' => 6, // Driver
    'rdc_center_id' => 1 // North RDC
]);

// 2. Setup Customers & Orders
$customers = [
    ['name' => 'Zahira Store Kalmunai', 'email' => 'zahira.kal@example.lk', 'lat' => 7.4167, 'lng' => 81.8333],
    ['name' => 'Sainthamaruthu Super', 'email' => 'saintha.super@example.lk', 'lat' => 7.4048, 'lng' => 81.8322],
    ['name' => 'Sammanthurai Mart', 'email' => 'samman.mart@example.lk', 'lat' => 7.3667, 'lng' => 81.7167],
];

$product = Product::first() ?? Product::create(['name' => 'Mineral Water 1L', 'sku' => 'MW-1L', 'price' => 150]);

// 3. Create Route
$route = DeliveryRoute::create([
    'rdc_center_id' => 1,
    'driver_id' => $driver->id,
    'vehicle_id' => 1, // Assumes a vehicle exists
    'scheduled_date' => now()->format('Y-m-d'),
    'status' => 'in_transit'
]);

foreach($customers as $index => $cData) {
    $cust = User::updateOrCreate(['email' => $cData['email']], [
        'name' => $cData['name'],
        'password' => bcrypt('password'),
        'role_id' => 7 // Retail Customer
    ]);

    $order = Order::create([
        'order_number' => 'ORD-' . strtoupper(Str::random(8)),
        'user_id' => $cust->id,
        'rdc_center_id' => 1,
        'status' => 'dispatched',
        'total_amount' => 5000 + ($index * 1000),
        'delivery_lat' => $cData['lat'],
        'delivery_lng' => $cData['lng']
    ]);

    Delivery::create([
        'order_id' => $order->id,
        'delivery_route_id' => $route->id,
        'driver_id' => $driver->id,
        'status' => $index == 0 ? 'Delivered' : 'In Transit',
        'tracking_code' => 'TRK-' . strtoupper(Str::random(10)),
        'stop_sequence' => $index + 1
    ]);
}

echo "Assigned Manifest for Saman Gunawardena (North Driver) populated successfully.\n";
