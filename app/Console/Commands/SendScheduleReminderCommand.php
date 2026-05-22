<?php

namespace App\Console\Commands;

use App\Services\ReminderService;
use Illuminate\Console\Command;

class SendScheduleReminderCommand extends Command
{
    protected $signature = 'reminders:send-schedule';

    protected $description = 'Kirim reminder jadwal kontrol harian';

    public function handle(ReminderService $reminderService): int
    {
        $reminderService->processDailyReminders();

        $this->info('Reminder jadwal berhasil diproses.');

        return self::SUCCESS;
    }
}
