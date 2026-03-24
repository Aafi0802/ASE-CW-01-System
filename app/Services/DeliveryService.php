<?php // app/Services/DeliveryService.php
namespace App\Services;

use App\Events\DeliveryFailed;
use App\Events\DeliveryRouteCreated;
use App\Events\OrderDelivered;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Order;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DeliveryService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function createRoute(array $data, User $creator): DeliveryRoute
    {
        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        if ($vehicle->rdc_center_id !== $data['rdc_center_id']) {
            throw new \InvalidArgumentException('Vehicle does not belong to this RDC.');
        }

        $driver = User::findOrFail($data['driver_id']);
        if ($driver->rdc_center_id !== $data['rdc_center_id']) {
            throw new \InvalidArgumentException('Driver is not assigned to this RDC.');
        }

        return DB::transaction(function () use ($data, $creator) {
            $route = DeliveryRoute::create([
                'rdc_center_id'  => $data['rdc_center_id'],
                'driver_id'      => $data['driver_id'],
                'vehicle_id'     => $data['vehicle_id'],
                'scheduled_date' => $data['scheduled_date'],
                'status'         => 'scheduled',
                'created_by'     => $creator->id,
            ]);

            $sequence = 1;
            foreach ($data['order_ids'] as $orderId) {
                $order = Order::with('orderItems')->findOrFail($orderId);

                $delivery = Delivery::create([
                    'order_id'          => $order->id,
                    'delivery_route_id' => $route->id,
                    'driver_id'         => $data['driver_id'],
                    'status'            => 'scheduled',
                    'stop_sequence'     => $sequence++,
                ]);

                $order->update(['status' => 'dispatched']);

                foreach ($order->orderItems as $item) {
                    $this->inventoryService->commitStock(
                        $order->rdc_center_id,
                        $item->product_id,
                        $item->quantity,
                        'order',
                        $order->id,
                        $creator->id
                    );
                }
            }

            event(new DeliveryRouteCreated($route));

            return $route->load('deliveries.order.user');
        });
    }

    public function updateDeliveryStatus(Delivery $delivery, string $status, array $data = []): Delivery
    {
        DB::transaction(function () use ($delivery, $status, $data) {
            $route = $delivery->deliveryRoute;
            $order = $delivery->order;

            if ($status === 'in_transit') {
                $delivery->update(array_merge([
                    'status' => 'in_transit',
                    'gps_lat' => $data['gps_lat'] ?? null,
                    'gps_lng' => $data['gps_lng'] ?? null,
                ], isset($data['delivery_notes']) ? ['delivery_notes' => $data['delivery_notes']] : []));

                if ($route && $route->status === 'scheduled') {
                    $route->update([
                        'status'               => 'in_transit',
                        'actual_departure_at'  => now(),
                    ]);
                }
            } elseif ($status === 'delivered') {
                $delivery->update([
                    'status'       => 'delivered',
                    'delivered_at' => now(),
                    'proof_of_delivery_url' => $data['proof_of_delivery_path'] ?? null,
                ]);
                $order->update(['status' => 'delivered']);
                event(new OrderDelivered($order, $delivery));
            } elseif ($status === 'failed') {
                $delivery->update([
                    'status'        => 'failed',
                    'failed_reason' => $data['failed_reason'] ?? null,
                ]);
                $order->update(['status' => 'pending']);
                event(new DeliveryFailed($delivery, $data['failed_reason'] ?? 'Logistics failure'));
            }
        });

        return $delivery->fresh();
    }

    public function updateGps(Delivery $delivery, float $lat, float $lng): void
    {
        $delivery->update([
            'gps_lat'    => $lat,
            'gps_lng'    => $lng,
            'updated_at' => now(),
        ]);
    }

    public function getDriverSchedule(User $driver, Carbon $date): Collection
    {
        return Delivery::where('driver_id', $driver->id)
            ->whereHas('deliveryRoute', fn($q) => $q->whereDate('scheduled_date', $date))
            ->with([
                'order.user',
                'order.orderItems.product',
                'deliveryRoute.vehicle',
                'deliveryRoute.driver'
            ])
            ->orderBy('stop_sequence')
            ->get();
    }

    public function getActiveDeliveriesForRdc(int $rdcId): Collection
    {
        return Delivery::whereIn('status', ['scheduled', 'in_transit'])
            ->whereHas('deliveryRoute', fn($q) => $q->where('rdc_center_id', $rdcId))
            ->with(['deliveryRoute.driver', 'order.user'])
            ->get();
    }
}
