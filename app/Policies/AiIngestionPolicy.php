<?php

namespace App\Policies;

use App\Models\AiIngestion;
use App\Models\User;

class AiIngestionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, AiIngestion $aiIngestion): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, AiIngestion $aiIngestion): bool
    {
        return $user->isAdmin();
    }
}
