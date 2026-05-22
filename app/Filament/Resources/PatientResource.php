<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Models\Patient;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Table;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Pelayanan Kebidanan';

    protected static ?string $navigationLabel = 'Daftar Pasien';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Identitas Ibu')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->label('Akun portal pasien')
                            ->options(User::query()->patients()->pluck('name', 'id'))
                            ->searchable()
                            ->preload(),
                        TextInput::make('no_rekam_medis')
                            ->label('No. Rekam Medis')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Dibuat otomatis setelah data disimpan'),
                        TextInput::make('nama_lengkap')->required()->maxLength(255),
                        TextInput::make('nik')->required()->numeric()->maxLength(18),
                        TextInput::make('nomor_kk')->numeric()->maxLength(18),
                        TextInput::make('tempat_lahir')->maxLength(100),
                        DatePicker::make('tanggal_lahir')->native(false),
                        TextInput::make('umur')->numeric()->minValue(10)->maxValue(70),
                        TextInput::make('no_hp')->label('Nomor HP')->maxLength(30),
                        Select::make('golongan_darah')
                            ->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O']),
                        TextInput::make('pekerjaan')->maxLength(100),
                        TextInput::make('pendidikan')->maxLength(100),
                        TextInput::make('status_pernikahan')->maxLength(50),
                        Select::make('status')
                            ->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])
                            ->default('aktif')
                            ->required(),
                        Textarea::make('alamat')->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Identitas Suami')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama_suami')->maxLength(255),
                        TextInput::make('tempat_lahir_suami')->label('Tempat Lahir Suami')->maxLength(100),
                        DatePicker::make('tanggal_lahir_suami')->label('Tanggal Lahir Suami')->native(false),
                        TextInput::make('pendidikan_suami')->label('Pendidikan Suami')->maxLength(100),
                        TextInput::make('pekerjaan_suami')->label('Pekerjaan Suami')->maxLength(100),
                        TextInput::make('no_hp_suami')->maxLength(30),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_rekam_medis')->label('No. RM')->searchable()->sortable(),
                TextColumn::make('nama_lengkap')->searchable()->sortable()->weight('medium'),
                TextColumn::make('nik')->searchable(),
                TextColumn::make('no_hp')->label('No. HP')->toggleable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => $state === 'aktif' ? 'info' : 'gray'),
                TextColumn::make('activePregnancy.summary_label')
                    ->label('Kehamilan aktif')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('latestVisit.kategori_risiko')
                    ->label('Risiko terbaru')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'tinggi' => 'danger',
                        'sedang' => 'warning',
                        'tidak_terdeteksi' => 'gray',
                        default => 'success',
                    })
                    ->placeholder('Belum ada'),
                TextColumn::make('created_at')->date('d M Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('golongan_darah')->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O']),
                SelectFilter::make('status_pernikahan')
                    ->options(Patient::query()->whereNotNull('status_pernikahan')->distinct()->pluck('status_pernikahan', 'status_pernikahan')->all()),
            ])
            ->actions([
                Action::make('cetak')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Patient $record): string => route('print.patient', $record)),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}
