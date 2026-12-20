<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function view(User $user, Job $job): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function update(User $user, Job $job): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function delete(User $user, Job $job): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Job $job): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Job $job): bool
    {
        return $user->isAdmin();
    }
}
