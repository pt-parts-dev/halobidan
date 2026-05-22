<?php

namespace App\Filament\Widgets;

use App\Models\Schedule;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingSchedulesWidget extends BaseWidget
{
    protected static ?string $heading = 'Jadwal Kontrol Terdekat';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Schedule::query()
                    ->with(['patient', 'bidan'])
                    ->whereDate('tanggal_kunjungan', '>=', now()->toDateString())
                    ->orderBy('tanggal_kunjungan')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('tanggal_kunjungan')->date('d M Y'),
                TextColumn::make('patient.nama_lengkap')->label('Pasien'),
                TextColumn::make('status')->badge(),
            ]);
    }
}
