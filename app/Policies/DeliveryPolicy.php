<?php  // app/Policies/DeliveryPolicy.php
namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DeliveryPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Delivery $delivery): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        $delivery->loadMissing('deliveryRoute');

        if ($user->hasRole('driver')) {
            return $delivery->deliveryRoute->driver_id === $user->id;
        }

        if ($user->hasAnyRole(['logistics_officer', 'rdc_manager'])) {
            return $delivery->deliveryRoute->rdc_center_id === $user->rdc_center_id;
        }

        if ($user->hasRole('retail_customer')) {
            $delivery->loadMissing('order');
            return $delivery->order->user_id === $user->id;
        }

        return false;
    }

    public function updateStatus(User $user, Delivery $delivery): bool
    {
        if (!$user->hasRole('driver')) return false;

        $delivery->loadMissing('deliveryRoute');

        return $delivery->deliveryRoute->driver_id === $user->id && !in_array($delivery->status, ['delivered', 'failed']);
    }

    public function updateGps(User $user, Delivery $delivery): bool
    {
        return $this->updateStatus($user, $delivery);
    }
}
