<?php

namespace App\Policies;

use App\Models\AntenatalVisit;
use App\Models\User;

class AntenatalVisitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->role === 'pasien';
    }

    public function view(User $user, AntenatalVisit $antenatalVisit): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $antenatalVisit->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, AntenatalVisit $antenatalVisit): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, AntenatalVisit $antenatalVisit): bool
    {
        return $user->isStaff();
    }
}
