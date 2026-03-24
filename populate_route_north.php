<?php
use App\Models\User;
use App\Models\Vehicle;
use App\Models\DeliveryRoute;

$rdcId = 1;
$driver = User::updateOrCreate(['email' => 'pilot.north@isdn.lk'], [
    'name' => 'Northern Pilot',
    'password' => bcrypt('password'),
    'role_id' => 6,
    'rdc_center_id' => $rdcId
]);
$vehicle = Vehicle::updateOrCreate(['license_plate' => 'NP-JET-1010'], [
    'rdc_center_id' => $rdcId,
    'type' => 'Fast Courier Bike',
    'capacity' => 15,
    'is_active' => true
]);

DeliveryRoute::create([
    'rdc_center_id' => $rdcId,
    'driver_id' => $driver->id,
    'vehicle_id' => $vehicle->id,
    'scheduled_date' => now()->format('Y-m-d'),
    'status' => 'in_transit'
]);

echo "Active Delivery Route created for North Clerk.\n";
