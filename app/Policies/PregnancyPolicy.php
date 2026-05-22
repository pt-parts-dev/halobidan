<?php

namespace App\Policies;

use App\Models\Pregnancy;
use App\Models\User;

class PregnancyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->role === 'pasien';
    }

    public function view(User $user, Pregnancy $pregnancy): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $pregnancy->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Pregnancy $pregnancy): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, Pregnancy $pregnancy): bool
    {
        return $user->isStaff();
    }
}
