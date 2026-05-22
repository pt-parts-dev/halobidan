<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;

class SchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->role === 'pasien';
    }

    public function view(User $user, Schedule $schedule): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $schedule->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $user->isStaff();
    }
}
