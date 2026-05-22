<?php

namespace App\Policies;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Patient|AntenatalVisit $record): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        $patient = $record instanceof Patient ? $record : $record->patient;

        return $patient->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $user->isStaff();
    }
}
