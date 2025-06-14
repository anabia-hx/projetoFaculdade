<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function manageOrders(User $user): bool
    {
        return in_array($user->type, ['board', 'employee']);
    }
}
