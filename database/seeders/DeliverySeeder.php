<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\User;
use App\Models\DeliveryRoute;
use App\Models\Vehicle;
use Illuminate\Support\Str;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::whereIn('status', ['confirmed', 'dispatched', 'delivered'])->get();
        if ($orders->isEmpty()) return;

        $drivers = User::all()->filter(fn($u) => $u->hasRole('staff_driver') || $u->hasRole('driver'));
        if ($drivers->isEmpty()) $drivers = User::take(10)->get(); // Fallback

        $vehicles = Vehicle::all();
        if ($vehicles->isEmpty()) return;

        foreach ($orders as $order) {
            $driver = $drivers->random();
            $vehicle = $vehicles->where('rdc_center_id', $order->rdc_center_id)->random() ?? $vehicles->random();

            $route = DeliveryRoute::firstOrCreate([
                'rdc_center_id' => $order->rdc_center_id,
                'driver_id' => $driver->id,
                'route_date' => now()->format('Y-m-d'),
            ], [
                'vehicle_id' => $vehicle->id,
                'status' => 'active',
            ]);

            Delivery::create([
                'order_id' => $order->id,
                'driver_id' => $driver->id,
                'delivery_route_id' => $route->id,
                'tracking_code' => 'TRK-' . strtoupper(Str::random(10)),
                'status' => $order->status === 'delivered' ? 'delivered' : ($order->status === 'dispatched' ? 'in_transit' : 'scheduled'),
                'scheduled_at' => now()->addDays(rand(1, 7)),
                'delivered_at' => $order->status === 'delivered' ? now() : null,
                'gps_lat' => $order->delivery_lat,
                'gps_lng' => $order->delivery_lng,
            ]);
        }
    }
}
