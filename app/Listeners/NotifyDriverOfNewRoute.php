<?php // app/Listeners/NotifyDriverOfNewRoute.php
namespace App\Listeners;

use App\Events\DeliveryRouteCreated;
use App\Mail\RouteAssignedMail;
use App\Mail\DeliveryDispatchedMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class NotifyDriverOfNewRoute implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(DeliveryRouteCreated $event): void
    {
        $route = $event->route;
        $route->load(['driver', 'deliveries.order.user']);
        $stopCount = $route->deliveries->count();

        if ($route->driver) {
            $this->notificationService->notify(
                $route->driver,
                'new_route',
                "New Delivery Route Assigned",
                "You have been assigned a delivery route with {$stopCount} stops on " . ($route->scheduled_date ? $route->scheduled_date->format('d M Y') : now()->format('d M Y')) . ".",
                ['route_id' => $route->id, 'stop_count' => $stopCount]
            );

            // Send Email to Driver
            Mail::to($route->driver->email)->queue(new RouteAssignedMail($route));
        }

        // Notify Customers that their order is dispatched
        foreach ($route->deliveries as $delivery) {
            $order = $delivery->order;
            if ($order && $order->user) {
                $this->notificationService->notify(
                    $order->user,
                    'order_dispatched',
                    "Order Dispatched",
                    "Your order #{$order->order_number} is out for delivery."
                );

                // Send DeliveryDispatchedMail to Customer
                Mail::to($order->user->email)->queue(new DeliveryDispatchedMail($order, $delivery));
            }
        }
    }
}
