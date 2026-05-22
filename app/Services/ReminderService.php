<?php

namespace App\Services;

use App\Models\Schedule;
use Carbon\Carbon;

class ReminderService
{
    public function processDailyReminders(): void
    {
        Schedule::query()
            ->with(['patient', 'bidan'])
            ->whereIn('status', ['menunggu'])
            ->whereDate('tanggal_kunjungan', '<=', Carbon::today()->addDay())
            ->whereNull('reminder_sent_at')
            ->chunkById(50, function ($schedules): void {
                foreach ($schedules as $schedule) {
                    $message = match (true) {
                        $schedule->tanggal_kunjungan?->isToday() => 'Pengingat kontrol hari ini',
                        $schedule->tanggal_kunjungan?->isTomorrow() => 'Pengingat kontrol H-1',
                        default => 'Jadwal kontrol terlewat',
                    };

                    app(InternalNotificationService::class)->create(
                        $schedule->bidan,
                        $message,
                        'Pasien '.$schedule->patient?->nama_lengkap.' memiliki jadwal '.$schedule->tanggal_kunjungan?->translatedFormat('d F Y').'.'
                    );

                    if ($schedule->patient?->activePregnancy && $schedule->patient->latestVisit?->kategori_risiko === 'tinggi') {
                        app(InternalNotificationService::class)->create(
                            $schedule->bidan,
                            'Pasien risiko tinggi',
                            'Pasien '.$schedule->patient->nama_lengkap.' termasuk risiko tinggi dan perlu dipantau lebih dekat.',
                            'risk'
                        );
                    }

                    $schedule->update(['reminder_sent_at' => now()]);
                }
            });
    }
}
