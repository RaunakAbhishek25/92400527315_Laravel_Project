<?php

namespace App\Policies;

use App\Models\Garden;
use App\Models\User;

class GardenPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Garden $garden): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Garden $garden): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Garden $garden): bool
    {
        return $user->isAdmin();
    }
}
