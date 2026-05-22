<?php

namespace App\Filament\Widgets;

use App\Models\AntenatalVisit;
use Filament\Widgets\ChartWidget;

class AncVisitsChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Kunjungan ANC per Bulan';

    protected function getData(): array
    {
        $data = collect(range(1, 12))->map(fn (int $month): int => AntenatalVisit::query()
            ->whereYear('tanggal_kunjungan', now()->year)
            ->whereMonth('tanggal_kunjungan', $month)
            ->count());

        return [
            'datasets' => [
                [
                    'label' => 'Kunjungan ANC',
                    'data' => $data->all(),
                    'backgroundColor' => '#f43f5e',
                    'borderColor' => '#e11d48',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
