<?php

namespace App\Policies;

use App\Models\User;

class DashboardPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function viewBoard(User $user)
    {
        return $user->type === 'board';
    }
    public function viewMember(User $user)
    {
        return $user->type === 'member';
    }
}
