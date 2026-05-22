<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Pelayanan Kebidanan';

    protected static ?string $navigationLabel = 'Jadwal Kunjungan';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Jadwal Kontrol')
                ->columns(2)
                ->schema([
                    Select::make('patient_id')
                        ->options(Patient::query()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id'))
                        ->searchable()
                        ->required(),
                    Select::make('bidan_id')
                        ->options(User::query()->midwives()->pluck('name', 'id'))
                        ->default(fn () => auth()->id())
                        ->required(),
                    TextInput::make('antenatal_visit_id')->numeric(),
                    DatePicker::make('tanggal_kunjungan')->native(false)->required(),
                    TextInput::make('jam_kunjungan')->placeholder('09:00'),
                    Select::make('status')
                        ->options([
                            'menunggu' => 'Menunggu',
                            'hadir' => 'Hadir',
                            'tidak_hadir' => 'Tidak hadir',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan',
                        ])
                        ->required(),
                    Textarea::make('keterangan')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_kunjungan')->date('d M Y')->sortable(),
                TextColumn::make('jam_kunjungan'),
                TextColumn::make('patient.nama_lengkap')->label('Pasien')->searchable(),
                TextColumn::make('bidan.name')->label('Bidan'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'hadir', 'selesai' => 'success',
                        'dibatalkan' => 'gray',
                        default => 'danger',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'hadir' => 'Hadir',
                        'tidak_hadir' => 'Tidak hadir',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->defaultSort('tanggal_kunjungan', 'asc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit' => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
