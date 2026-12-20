<?php

namespace App\Policies;

use App\Models\CvGeneration;
use App\Models\User;

class CvGenerationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, CvGeneration $cvGeneration): bool
    {
        return $user->isAdmin();
    }
}
