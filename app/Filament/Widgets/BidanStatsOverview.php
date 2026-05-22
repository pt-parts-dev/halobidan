<?php

namespace App\Filament\Widgets;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\Schedule;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BidanStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Jumlah pasien', Patient::query()->count())
                ->description('Total pasien terdaftar')
                ->color('primary'),
            Stat::make('Ibu hamil aktif', Patient::query()->whereHas('activePregnancy')->count())
                ->description('Pasien dengan kehamilan aktif')
                ->color('success'),
            Stat::make('ANC bulan ini', AntenatalVisit::query()->whereMonth('tanggal_kunjungan', now()->month)->whereYear('tanggal_kunjungan', now()->year)->count())
                ->description('Kunjungan ANC berjalan')
                ->color('warning'),
            Stat::make('Risiko tinggi', AntenatalVisit::query()->where('kategori_risiko', 'tinggi')->count())
                ->description('Perlu pemantauan')
                ->color('danger'),
            Stat::make('Kontrol hari ini', Schedule::query()->whereDate('tanggal_kunjungan', now()->toDateString())->count())
                ->description('Jadwal yang jatuh hari ini')
                ->color('info'),
        ];
    }
}
