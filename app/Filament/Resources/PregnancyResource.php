<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PregnancyResource\Pages;
use App\Models\Pregnancy;
use App\Models\Patient;
use Carbon\Carbon;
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

class PregnancyResource extends Resource
{
    protected static ?string $model = Pregnancy::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'Pelayanan Kebidanan';

    protected static ?string $navigationLabel = 'Data Kehamilan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Kehamilan')
                    ->columns(2)
                    ->schema([
                        Select::make('patient_id')
                            ->label('Pasien')
                            ->options(Patient::query()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('status_kehamilan')
                            ->options([
                                'aktif' => 'Aktif',
                                'selesai' => 'Selesai',
                                'rujuk' => 'Rujuk',
                            ])
                            ->required(),
                        TextInput::make('gravida')->numeric()->required()->default(1),
                        TextInput::make('para')->numeric()->required()->default(0),
                        TextInput::make('abortus')->numeric()->required()->default(0),
                        DatePicker::make('hpht')
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set): void {
                                if (! $state) {
                                    $set('hpl', null);
                                    $set('usia_kehamilan', null);

                                    return;
                                }

                                $set('hpl', Carbon::parse($state)->addDays(280)->format('Y-m-d'));
                                $set('usia_kehamilan', Carbon::parse($state)->diffInWeeks(now()));
                            }),
                        DatePicker::make('hpl')->native(false),
                        TextInput::make('usia_kehamilan')->numeric(),
                    ]),
                Section::make('Riwayat')
                    ->schema([
                        Textarea::make('riwayat_obstetri')->rows(3),
                        Textarea::make('riwayat_penyakit_dahulu')->rows(3),
                        Textarea::make('riwayat_penyakit_keluarga')->rows(3),
                        Textarea::make('riwayat_alergi')->rows(3),
                        Textarea::make('catatan_kehamilan')->rows(4),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('patient.nama_lengkap')->label('Pasien')->searchable()->sortable(),
                TextColumn::make('summary_label')->label('GPA')->searchable(),
                TextColumn::make('usia_kehamilan')->suffix(' minggu')->sortable(),
                TextColumn::make('hpl')->date('d M Y'),
                TextColumn::make('status_kehamilan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'rujuk' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status_kehamilan')
                    ->options(['aktif' => 'Aktif', 'selesai' => 'Selesai', 'rujuk' => 'Rujuk']),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPregnancies::route('/'),
            'create' => Pages\CreatePregnancy::route('/create'),
            'edit' => Pages\EditPregnancy::route('/{record}/edit'),
        ];
    }
}
