<?php  // app/Policies/ReturnRequestPolicy.php
namespace App\Policies;

use App\Models\ReturnRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReturnRequestPolicy
{
    use HandlesAuthorization;

    public function create(User $user): bool
    {
        return $user->hasRole('retail_customer');
    }

    public function view(User $user, ReturnRequest $return): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            $return->loadMissing('order');
            return $return->order->rdc_center_id === $user->rdc_center_id;
        }

        if ($user->hasRole('retail_customer')) {
            return $return->user_id === $user->id;
        }

        return false;
    }

    public function review(User $user, ReturnRequest $return): bool
    {
        if ($user->hasRole('hq_admin')) {
            return true;
        }

        if ($user->hasRole('rdc_manager')) {
            $return->loadMissing('order');
            return $return->order->rdc_center_id === $user->rdc_center_id && $return->status === 'pending';
        }

        return false;
    }
}
