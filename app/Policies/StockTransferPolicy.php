<?php  // app/Policies/StockTransferPolicy.php
namespace App\Policies;

use App\Models\StockTransfer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StockTransferPolicy
{
    use HandlesAuthorization;

    public function view(User $user, StockTransfer $transfer): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        if ($user->hasAnyRole(['rdc_manager', 'logistics_officer', 'rdc_clerk'])) {
            return $transfer->from_rdc_id === $user->rdc_center_id || $transfer->to_rdc_id === $user->rdc_center_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['logistics_officer', 'rdc_manager']);
    }

    public function approve(User $user, StockTransfer $transfer): bool
    {
        if ($transfer->status !== 'pending') {
            return false;
        }

        if ($user->hasRole('hq_admin')) {
            return true;
        }

        if ($user->hasRole('hq_manager')) {
            return true;
        }

        if ($user->hasRole('rdc_manager')) {
            return $transfer->from_rdc_id === $user->rdc_center_id;
        }

        return false;
    }

    public function dispatch(User $user, StockTransfer $transfer): bool
    {
        if ($transfer->status !== 'approved') {
            return false;
        }

        if ($user->hasAnyRole(['rdc_manager', 'logistics_officer'])) {
            return $transfer->from_rdc_id === $user->rdc_center_id;
        }

        return false;
    }

    public function receive(User $user, StockTransfer $transfer): bool
    {
        if ($transfer->status !== 'in_transit') {
            return false;
        }

        if ($user->hasAnyRole(['rdc_manager', 'rdc_clerk'])) {
            return $transfer->to_rdc_id === $user->rdc_center_id;
        }

        return false;
    }
}
