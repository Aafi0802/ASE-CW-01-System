<?php
use App\Models\User;
use App\Models\Vehicle;
use App\Models\DeliveryRoute;
use App\Models\Order;
use App\Models\RdcCenter;

$rdcId = 1; // North RDC
$logisticsOfficerId = User::where('email', 'logistics.north@isdn.lk')->first()?->id ?? 1;

// 1. More Vehicles for North
$vehicles = [
    ['license_plate' => 'NP-LC-5050', 'type' => 'Heavy Truck', 'capacity' => 5000],
    ['license_plate' => 'NP-GA-8899', 'type' => 'Delivery Van', 'capacity' => 1500],
    ['license_plate' => 'NP-BIKE-3322', 'type' => 'Motorcycle', 'capacity' => 50],
];
foreach($vehicles as $v) {
    Vehicle::updateOrCreate(['license_plate' => $v['license_plate']], array_merge($v, ['rdc_center_id' => $rdcId, 'is_active' => true]));
}

// 2. More Drivers for North
$drivers = [
    ['email' => 'saman.np@isdn.lk', 'name' => 'Saman Gunawardena'],
    ['email' => 'riyaz.np@isdn.lk', 'name' => 'Mohamed Riyaz'],
];
foreach($drivers as $d) {
    User::updateOrCreate(['email' => $d['email']], array_merge($d, ['password' => bcrypt('password'), 'role_id' => 6, 'rdc_center_id' => $rdcId]));
}

$allDrivers = User::where('role_id', 6)->where('rdc_center_id', $rdcId)->get();
$allVehicles = Vehicle::where('rdc_center_id', $rdcId)->get();

// 3. Delivery Routes (Manifests)
// Active Route
DeliveryRoute::create([
    'rdc_center_id' => $rdcId,
    'driver_id' => $allDrivers[0]->id,
    'vehicle_id' => $allVehicles[0]->id,
    'scheduled_date' => now()->format('Y-m-d'),
    'status' => 'in_transit'
]);

// Scheduled Route (Ready for Dispatch)
DeliveryRoute::create([
    'rdc_center_id' => $rdcId,
    'driver_id' => $allDrivers[1]->id,
    'vehicle_id' => $allVehicles[1]->id,
    'scheduled_date' => now()->addDay()->format('Y-m-d'),
    'status' => 'scheduled'
]);

// Completed Route
DeliveryRoute::create([
    'rdc_center_id' => $rdcId,
    'driver_id' => $allDrivers[0]->id,
    'vehicle_id' => $allVehicles[2]->id,
    'scheduled_date' => now()->subDays(2)->format('Y-m-d'),
    'status' => 'delivered'
]);

echo "Logistics Officer operational data populated for Sri Lanka (North Region).\n";
