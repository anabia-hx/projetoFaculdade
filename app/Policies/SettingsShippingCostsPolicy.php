<?php

namespace App\Policies;
use App\Models\SettingsShippingCost;
use App\Models\User;

class SettingsShippingCostsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->type === 'board';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SettingsShippingCost $shippingCost): bool
    {
        return $user->type === 'board';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->type === 'board';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SettingsShippingCost $shippingCost): bool
    {
        return $user->type === 'board';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SettingsShippingCost $shippingCost): bool
    {
        return $user->type === 'board';
    }
}