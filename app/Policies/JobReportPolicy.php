<?php

namespace App\Policies;

use App\Models\JobReport;
use App\Models\User;

class JobReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function view(User $user, JobReport $jobReport): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function update(User $user, JobReport $jobReport): bool
    {
        return $user->isAdmin() || $user->isModerator();
    }

    public function delete(User $user, JobReport $jobReport): bool
    {
        return $user->isAdmin();
    }
}
