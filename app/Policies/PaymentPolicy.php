<?php  // app/Policies/PaymentPolicy.php
namespace App\Policies;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaymentPolicy
{
    use HandlesAuthorization;

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['retail_customer', 'rdc_clerk', 'rdc_manager']);
    }

    public function view(User $user, Payment $payment): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        $payment->loadMissing('invoice.order');

        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            return $payment->invoice->order->rdc_center_id === $user->rdc_center_id;
        }

        if ($user->hasRole('retail_customer')) {
            return $payment->invoice->order->user_id === $user->id;
        }

        return false;
    }
}
