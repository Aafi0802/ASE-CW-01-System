<?php  // app/Policies/DeliveryRoutePolicy.php
namespace App\Policies;

use App\Models\DeliveryRoute;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DeliveryRoutePolicy
{
    use HandlesAuthorization;

    public function view(User $user, DeliveryRoute $route): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        if ($user->hasAnyRole(['logistics_officer', 'rdc_manager'])) {
            return $route->rdc_center_id === $user->rdc_center_id;
        }

        if ($user->hasRole('driver')) {
            return $route->driver_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['logistics_officer', 'rdc_manager']);
    }
}
