<?php

namespace App\Filament\Pages;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\Schedule;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dasbor';

    protected static ?string $title = 'Dasbor';

    protected static string $view = 'filament.pages.dashboard';

    protected function getViewData(): array
    {
        return [
            'user' => auth()->user(),
            'stats' => [
                'patients' => Patient::query()->count(),
                'activePregnancies' => Patient::query()->whereHas('activePregnancy')->count(),
                'ancThisMonth' => AntenatalVisit::query()
                    ->whereMonth('tanggal_kunjungan', now()->month)
                    ->whereYear('tanggal_kunjungan', now()->year)
                    ->count(),
                'highRisk' => AntenatalVisit::query()->where('kategori_risiko', 'tinggi')->count(),
                'controlsToday' => Schedule::query()->whereDate('tanggal_kunjungan', now()->toDateString())->count(),
            ],
        ];
    }
}
