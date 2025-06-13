<?php

namespace App\Policies;

use App\Models\Settings;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class MembershipFeePolicy
{
 
    use HandlesAuthorization;
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Settings $membershipFee): bool
    {
        return $user->type === 'board';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Settings $membershipFee): bool
    {
        return $user->type === 'board';
    }


    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Settings $membershipFee): bool
    {
        return $user->type === 'board';
    }
}
