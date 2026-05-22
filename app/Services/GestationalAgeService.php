<?php

namespace App\Services;

use Carbon\Carbon;

class GestationalAgeService
{
    public function calculateWeeksFromHpht(null|string|\DateTimeInterface $hpht): ?int
    {
        if (! $hpht) {
            return null;
        }

        $hphtDate = Carbon::parse($hpht);

        if ($hphtDate->isFuture()) {
            return null;
        }

        return $hphtDate->diffInWeeks(now());
    }

    public function calculateHpl(null|string|\DateTimeInterface $hpht): ?Carbon
    {
        if (! $hpht) {
            return null;
        }

        return Carbon::parse($hpht)->addDays(280);
    }

    public function calculateTrimester(?int $weeks): ?string
    {
        if ($weeks === null) {
            return null;
        }

        return match (true) {
            $weeks <= 13 => 'Trimester I',
            $weeks <= 27 => 'Trimester II',
            default => 'Trimester III',
        };
    }
}
