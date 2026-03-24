<?php  // app/Policies/OrderPolicy.php
namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            return $order->rdc_center_id === $user->rdc_center_id;
        }

        if ($user->hasRole('retail_customer')) {
            return $order->user_id === $user->id;
        }

        return false;
    }

    public function confirm(User $user, Order $order): bool
    {
        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            return $order->rdc_center_id === $user->rdc_center_id && $order->status === 'pending';
        }

        return false;
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->hasRole('hq_admin')) {
            return $order->status !== 'delivered';
        }

        if ($user->hasAnyRole(['rdc_manager', 'rdc_clerk'])) {
            return $order->rdc_center_id === $user->rdc_center_id && in_array($order->status, ['pending', 'confirmed']);
        }

        if ($user->hasRole('retail_customer')) {
            return $order->user_id === $user->id && $order->status === 'pending';
        }

        return false;
    }

    public function generateInvoice(User $user, Order $order): bool
    {
        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            $hasInvoice = $order->relationLoaded('invoice') ? $order->invoice !== null : $order->invoice()->exists();
            return $order->rdc_center_id === $user->rdc_center_id && $order->status === 'confirmed' && !$hasInvoice;
        }

        return false;
    }
}
