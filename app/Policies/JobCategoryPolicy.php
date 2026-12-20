<?php

namespace App\Policies;

use App\Models\JobCategory;
use App\Models\User;

class JobCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, JobCategory $jobCategory): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, JobCategory $jobCategory): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, JobCategory $jobCategory): bool
    {
        return $user->isAdmin();
    }
}
