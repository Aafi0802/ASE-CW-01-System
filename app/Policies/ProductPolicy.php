<?php  // app/Policies/ProductPolicy.php
namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Product $product): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['hq_admin', 'hq_manager']);
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasAnyRole(['hq_admin', 'hq_manager']);
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->hasRole('hq_admin');
    }
}
