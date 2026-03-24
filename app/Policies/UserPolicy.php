<?php  // app/Policies/UserPolicy.php
namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('hq_admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('hq_admin');
    }

    public function update(User $authUser, User $targetUser): bool
    {
        if ($authUser->hasRole('hq_admin')) {
            return true;
        }

        return $authUser->id === $targetUser->id;
    }

    public function delete(User $authUser, User $targetUser): bool
    {
        return $authUser->hasRole('hq_admin') && $authUser->id !== $targetUser->id;
    }

    public function toggleActive(User $authUser, User $targetUser): bool
    {
        return $authUser->hasRole('hq_admin') && $authUser->id !== $targetUser->id;
    }
}
