<?php

namespace App\Policies;

use App\Models\Maintenance;
use App\Models\User;

class MaintenancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Maintenance $maintenance): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && $maintenance->assigned_to !== null && (int) $maintenance->assigned_to === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Maintenance $maintenance): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Staff/Gardeners can only update status on tasks explicitly assigned to them
        return $user->isStaff() && $maintenance->assigned_to !== null && (int) $maintenance->assigned_to === (int) $user->id;
    }

    public function delete(User $user, Maintenance $maintenance): bool
    {
        return $user->isAdmin();
    }
}
