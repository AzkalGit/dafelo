<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Variant;

class VariantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Variant $variant): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Variant $variant): bool
    {
        return $user->isAdmin();
    }
}
