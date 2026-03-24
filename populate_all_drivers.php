<?php
use App\Models\User;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\RdcCenter;
use App\Models\Product;
use Illuminate\Support\Str;

echo "Starting Global Driver Data Population...\n";

// 1. Ensure we have products and RDCs
$product = Product::first() ?: Product::create(['name' => 'ISDN Premium Water 19L', 'sku' => 'WP-19L', 'price' => 850]);
$rdcs = RdcCenter::all();
if($rdcs->isEmpty()) {
    echo "No RDCs found. Please seed RDCs first.\n";
    exit;
}

// 2. Identify Drivers (Role 6)
$drivers = User::where('role_id', 1)->get(); // Wait, earlier check said role 6 was driver. 
// Re-check role names to be safe.
$driverRole = \Spatie\Permission\Models\Role::where('name', 'driver')->first();

if (!$driverRole) {
    echo "Driver role not found. Creating it...\n";
    $driverRole = \Spatie\Permission\Models\Role::create(['name' => 'driver', 'guard_name' => 'web']);
}

// Get all users with driver role or role_id 6 (often used interchangeably in this codebase)
$allDrivers = User::where('role_id', 6)->orWhereHas('roles', fn($q) => $q->where('name', 'driver'))->get();

if ($allDrivers->isEmpty()) {
    echo "No drivers found. Creating default drivers for each RDC...\n";
    foreach($rdcs as $rdc) {
        $name = "Pilot " . $rdc->name;
        $email = "driver." . strtolower(str_replace(' ', '', $rdc->name)) . "@isdn.lk";
        $allDrivers[] = User::updateOrCreate(['email' => $email], [
            'name' => $name,
            'password' => bcrypt('password'),
            'role_id' => 6,
            'rdc_center_id' => $rdc->id
        ]);
    }
}

// 3. Populate each driver with a Route and Deliveries
$regions = [
    'North' => [
        ['name' => 'Vavuniya Stores', 'lat' => 8.7542, 'lng' => 80.4982],
        ['name' => 'Jaffna Central', 'lat' => 9.6615, 'lng' => 80.0255],
    ],
    'East' => [
        ['name' => 'Trinco Bay Market', 'lat' => 8.5711, 'lng' => 81.2335],
        ['name' => 'Batticaloa Hub', 'lat' => 7.7102, 'lng' => 81.6924],
    ],
    'South' => [
        ['name' => 'Matara Plaza', 'lat' => 5.9549, 'lng' => 80.5550],
        ['name' => 'Galle Fort Provisions', 'lat' => 6.0367, 'lng' => 80.2170],
    ],
];

foreach ($allDrivers as $driver) {
    $rdc = $driver->rdcCenter;
    if (!$rdc) continue;

    echo "Syncing manifest for {$driver->name} at {$rdc->name}...\n";

    // Create Route
    $route = DeliveryRoute::create([
        'rdc_center_id' => $rdc->id,
        'driver_id' => $driver->id,
        'vehicle_id' => 1, // Generic
        'scheduled_date' => now()->format('Y-m-d'),
        'status' => 'in_transit'
    ]);

    // Create stops based on region keywords or random
    $stops = $regions[explode(' ', $rdc->name)[0]] ?? $regions['South'];

    foreach($stops as $idx => $stopInfo) {
        $customer = User::updateOrCreate(['email' => strtolower(str_replace(' ', '.', $stopInfo['name'])) . "@example.lk"], [
            'name' => $stopInfo['name'],
            'password' => bcrypt('password'),
            'role_id' => 7 // Retail
        ]);

        $order = Order::create([
            'order_number' => 'ORD-FL-' . strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'rdc_center_id' => $rdc->id,
            'status' => 'dispatched',
            'total_amount' => 1200 + ($idx * 500),
            'delivery_lat' => $stopInfo['lat'],
            'delivery_lng' => $stopInfo['lng']
        ]);

        // Add Items to Order
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => rand(5, 15),
            'price' => $product->price
        ]);

        Delivery::create([
            'order_id' => $order->id,
            'delivery_route_id' => $route->id,
            'driver_id' => $driver->id,
            'status' => 'In Transit',
            'tracking_code' => 'T-' . strtoupper(Str::random(8)),
            'stop_sequence' => $idx + 1
        ]);
    }
}

echo "Global Driver Fleet Data Loaded Segmented by RDC Regions.\n";
