<?php  // app/Policies/InvoicePolicy.php
namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InvoicePolicy
{
    use HandlesAuthorization;

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return true;
        }

        $invoice->loadMissing('order');

        if ($user->hasAnyRole(['rdc_clerk', 'rdc_manager'])) {
            return $invoice->order->rdc_center_id === $user->rdc_center_id;
        }

        if ($user->hasRole('retail_customer')) {
            return $invoice->order->user_id === $user->id;
        }

        return false;
    }

    public function download(User $user, Invoice $invoice): bool
    {
        return $this->view($user, $invoice);
    }
}
