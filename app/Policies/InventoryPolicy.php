<?php  // app/Policies/InventoryPolicy.php
namespace App\Policies;

use App\Models\Inventory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Inventory $inventory): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager', 'logistics_officer'])) {
            return $inventory->rdc_center_id === $user->rdc_center_id;
        }

        return false;
    }

    public function adjust(User $user, Inventory $inventory): bool
    {
        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            return $inventory->rdc_center_id === $user->rdc_center_id;
        }

        return false;
    }

    public function viewMovements(User $user, Inventory $inventory): bool
    {
        return $this->view($user, $inventory);
    }
}
