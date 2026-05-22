<?php

namespace App\Filament\Widgets;

use App\Models\AntenatalVisit;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class HighRiskPatientsTable extends BaseWidget
{
    protected static ?string $heading = 'Pasien Risiko Tinggi';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                AntenatalVisit::query()
                    ->with(['patient', 'bidan'])
                    ->where('kategori_risiko', 'tinggi')
                    ->latest('tanggal_kunjungan')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('patient.nama_lengkap')->label('Pasien'),
                TextColumn::make('tanggal_kunjungan')->date('d M Y'),
                TextColumn::make('total_skor_risiko')->label('Skor'),
                TextColumn::make('bidan.name')->label('Bidan'),
            ]);
    }
}
