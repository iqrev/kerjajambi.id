<?php

namespace App\Policies;

use App\Models\Sponsor;
use App\Models\User;

class SponsorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Sponsor $sponsor): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Sponsor $sponsor): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Sponsor $sponsor): bool
    {
        return $user->isAdmin();
    }
}
