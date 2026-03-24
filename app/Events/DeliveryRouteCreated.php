<?php // app/Events/DeliveryRouteCreated.php
namespace App\Events;

use App\Models\DeliveryRoute;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeliveryRouteCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public DeliveryRoute $route) {}
}
