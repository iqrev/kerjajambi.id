<?php

namespace App\Policies;

use App\Models\EmployerOrder;
use App\Models\User;

class EmployerOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, EmployerOrder $employerOrder): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, EmployerOrder $employerOrder): bool
    {
        return $user->isAdmin();
    }
}
