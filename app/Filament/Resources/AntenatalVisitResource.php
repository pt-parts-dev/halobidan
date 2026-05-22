<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AntenatalVisitResource\Pages;
use App\Models\AntenatalVisit;
use App\Models\MidwifeServiceRegistration;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\User;
use App\Services\PlanningGenerationService;
use App\Services\RiskScoringService;
use App\Services\SoapGenerationService;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AntenatalVisitResource extends Resource
{
    protected static ?string $model = AntenatalVisit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Pelayanan Kebidanan';

    protected static ?string $navigationLabel = 'Pelayanan ANC';

    protected static ?string $modelLabel = 'Pelayanan ANC';

    protected static ?string $pluralModelLabel = 'Pelayanan ANC';

    public static function getNavigationUrl(): string
    {
        return static::getUrl('create');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Kunjungan')
                    ->columns(3)
                    ->schema([
                        Select::make('patient_id')
                            ->label('Pasien')
                            ->options(Patient::query()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live(),
                        Select::make('pregnancy_id')
                            ->label('Kehamilan')
                            ->options(fn (callable $get): array => Pregnancy::query()
                                ->where('patient_id', $get('patient_id'))
                                ->orderByDesc('created_at')
                                ->get()
                                ->mapWithKeys(fn (Pregnancy $pregnancy) => [$pregnancy->id => $pregnancy->summary_label])
                                ->all())
                            ->searchable()
                            ->required()
                            ->live(),
                        Select::make('layanan_id')
                            ->label('Layanan')
                            ->options(fn (callable $get): array => MidwifeServiceRegistration::query()
                                ->where('patient_id', $get('patient_id'))
                                ->where('midwife_id', auth()->id())
                                ->orderByDesc('registered_at')
                                ->get()
                                ->mapWithKeys(fn (MidwifeServiceRegistration $layanan) => [
                                    $layanan->id => trim(($layanan->service_code ?? 'ANC').' - '.($layanan->registered_at?->format('d/m/Y H:i') ?? '-')),
                                ])
                                ->all())
                            ->searchable()
                            ->preload(),
                        Hidden::make('bidan_id')->default(fn () => auth()->id()),
                        DatePicker::make('tanggal_kunjungan')->native(false)->required()->live(onBlur: true),
                        Select::make('trimester')
                            ->label('Trimester')
                            ->options(config('anc.trimester_options', []))
                            ->required(),
                        TextInput::make('kunjungan_ke')->numeric()->required()->default(1),
                        TextInput::make('jenis_kunjungan')->maxLength(100),
                    ]),
                Section::make('Subjektif')
                    ->columns(2)
                    ->schema([
                        Textarea::make('keluhan_utama')
                            ->label('Keluhan')
                            ->rows(3)
                            ->required(),
                        Textarea::make('riwayat_kehamilan_sekarang')
                            ->label('Riwayat')
                            ->rows(3),
                        Textarea::make('keluhan_lain')->rows(3),
                        Toggle::make('gerakan_janin_dirasakan'),
                        TextInput::make('kepatuhan_tablet_fe'),
                        TextInput::make('pola_makan'),
                        TextInput::make('pola_istirahat'),
                        Textarea::make('tanda_bahaya')->columnSpanFull(),
                        Textarea::make('subjektif_lainnya')->columnSpanFull(),
                    ]),
                Section::make('Objektif - Pemeriksaan Umum')
                    ->columns(4)
                    ->schema([
                        TextInput::make('tekanan_darah_sistolik')
                            ->label('TD Sistolik')
                            ->numeric()
                            ->minValue(60)
                            ->maxValue(260)
                            ->suffix('mmHg')
                            ->required()
                            ->live(onBlur: true),
                        TextInput::make('tekanan_darah_diastolik')
                            ->label('TD Diastolik')
                            ->numeric()
                            ->minValue(40)
                            ->maxValue(160)
                            ->suffix('mmHg')
                            ->required()
                            ->live(onBlur: true),
                        TextInput::make('nadi')->numeric(),
                        TextInput::make('suhu')->numeric(),
                        TextInput::make('respirasi')->numeric(),
                        TextInput::make('berat_badan')->label('BB')->numeric()->suffix('kg'),
                        TextInput::make('tinggi_badan')->numeric(),
                        TextInput::make('lila')->numeric(),
                        TextInput::make('status_gizi'),
                        Toggle::make('edema'),
                        Toggle::make('anemia_klinis'),
                        TextInput::make('kondisi_umum'),
                        TextInput::make('kesadaran'),
                    ]),
                Section::make('Objektif - Pemeriksaan Kebidanan')
                    ->columns(4)
                    ->schema([
                        TextInput::make('tinggi_fundus')->label('TFU')->numeric()->suffix('cm'),
                        TextInput::make('letak_janin')->live(onBlur: true),
                        TextInput::make('presentasi'),
                        TextInput::make('djj')->label('DJJ')->numeric()->suffix('x/menit')->live(onBlur: true),
                        TextInput::make('gerakan_janin'),
                        TextInput::make('tafsiran_berat_janin')->numeric(),
                        TextInput::make('jumlah_janin')->numeric(),
                        Textarea::make('catatan_kebidanan')->columnSpanFull(),
                    ]),
                Section::make('Pemeriksaan Penunjang')
                    ->columns(3)
                    ->schema([
                        Textarea::make('usg')->label('USG')->columnSpanFull()->live(onBlur: true),
                        TextInput::make('hemoglobin')->label('Hb')->numeric()->suffix('g/dL')->live(onBlur: true),
                        Select::make('golongan_darah')
                            ->label('Golongan Darah')
                            ->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O']),
                        TextInput::make('protein_urin')->live(onBlur: true),
                        TextInput::make('gula_darah')->live(onBlur: true),
                        Toggle::make('ppia_konseling_hiv')->label('Konseling HIV'),
                        Toggle::make('ppia_tes_hiv')->label('Tes HIV'),
                        Select::make('ppia_hasil_hiv')
                            ->label('Hasil HIV')
                            ->options(config('anc.ppia_hasil_hiv_options', []))
                            ->live(),
                        DatePicker::make('ppia_tanggal_tes')->label('Tanggal Tes')->native(false),
                        Textarea::make('ppia_tindak_lanjut')->label('Tindak Lanjut PPIA')->columnSpanFull(),
                        Textarea::make('tata_laksana_kasus')->label('Tata Laksana Kasus')->columnSpanFull(),
                        TextInput::make('gula_urin')->live(onBlur: true),
                        TextInput::make('tablet_fe'),
                        TextInput::make('vitamin_suplemen'),
                        Textarea::make('hasil_lab_lain')->columnSpanFull()->live(onBlur: true),
                    ]),
                Section::make('Checklist Pelayanan ANC per Trimester')
                    ->columns(3)
                    ->schema([
                        CheckboxList::make('pelayanan_trimester.trimester_1')
                            ->label('Trimester 1')
                            ->options(config('anc.pelayanan_anc_items', [])),
                        CheckboxList::make('pelayanan_trimester.trimester_2')
                            ->label('Trimester 2')
                            ->options(config('anc.pelayanan_anc_items', [])),
                        CheckboxList::make('pelayanan_trimester.trimester_3')
                            ->label('Trimester 3')
                            ->options(config('anc.pelayanan_anc_items', [])),
                    ]),
                Section::make('Assessment (AUTO) dan Risiko')
                    ->columns(2)
                    ->schema([
                        Placeholder::make('assessment_preview')
                            ->label('Assessment (AUTO)')
                            ->content(fn (Get $get): string => self::automatedAssessmentPreview($get))
                            ->columnSpanFull(),
                        Textarea::make('masalah'),
                        Textarea::make('kebutuhan'),
                        Textarea::make('soap_subjective')->rows(4),
                        Textarea::make('soap_objective')->rows(4),
                        Textarea::make('soap_assessment')
                            ->label('SOAP Assessment')
                            ->rows(4)
                            ->disabled()
                            ->dehydrated(false),
                        Textarea::make('soap_plan')->rows(4),
                    ]),
                Section::make('Penatalaksanaan dan Jadwal')
                    ->columns(2)
                    ->schema([
                        Textarea::make('tindakan')->label('Intervensi'),
                        Textarea::make('terapi')->label('Implementasi'),
                        Textarea::make('konseling'),
                        Textarea::make('edukasi_diberikan'),
                        Textarea::make('rencana_tindak_lanjut')->label('Evaluasi')->columnSpanFull(),
                        DatePicker::make('jadwal_kunjungan_berikutnya')->native(false),
                        Textarea::make('rujukan'),
                        Textarea::make('pesan_untuk_ibu')->columnSpanFull(),
                        Textarea::make('catatan_tambahan')->columnSpanFull(),
                    ]),
            ]);
    }

    public static function prepareAutomatedAncData(array $data): array
    {
        if (filled($data['tekanan_darah_sistolik'] ?? null) && filled($data['tekanan_darah_diastolik'] ?? null)) {
            $data['tekanan_darah'] = ((int) $data['tekanan_darah_sistolik']).'/'.((int) $data['tekanan_darah_diastolik']);
        }

        $riskService = app(RiskScoringService::class);
        $pregnancy = Pregnancy::query()->find($data['pregnancy_id'] ?? null);
        $assessment = $riskService->automatedAssessmentText($data, $pregnancy);

        $data['assessment_otomatis'] = $assessment;
        $data['diagnosis'] = $assessment;

        $riskResult = $riskService->assessVisit(
            new AntenatalVisit($data),
            Patient::query()->find($data['patient_id'] ?? null),
            $pregnancy,
        );

        $data = array_merge($data, $riskResult);
        $planning = app(PlanningGenerationService::class)->generate($data);

        foreach (['tata_laksana_kasus', 'tindakan', 'terapi', 'konseling', 'edukasi_diberikan', 'rencana_tindak_lanjut', 'rujukan'] as $field) {
            if (blank($data[$field] ?? null) && filled($planning[$field] ?? null)) {
                $data[$field] = $planning[$field];
            }
        }

        $soap = app(SoapGenerationService::class)->generate($data);

        foreach ($soap as $field => $value) {
            if ($field === 'soap_assessment' || blank($data[$field] ?? null)) {
                $data[$field] = $value;
            }
        }

        return $data;
    }

    protected static function automatedAssessmentPreview(Get $get): string
    {
        $pregnancy = Pregnancy::query()->find($get('pregnancy_id'));

        return app(RiskScoringService::class)->automatedAssessmentText([
            'tanggal_kunjungan' => $get('tanggal_kunjungan'),
            'tekanan_darah_sistolik' => $get('tekanan_darah_sistolik'),
            'tekanan_darah_diastolik' => $get('tekanan_darah_diastolik'),
            'hemoglobin' => $get('hemoglobin'),
            'djj' => $get('djj'),
            'letak_janin' => $get('letak_janin'),
            'usg' => $get('usg'),
            'protein_urin' => $get('protein_urin'),
            'gula_darah' => $get('gula_darah'),
            'gula_urin' => $get('gula_urin'),
            'ppia_hasil_hiv' => $get('ppia_hasil_hiv'),
            'hasil_lab_lain' => $get('hasil_lab_lain'),
        ], $pregnancy);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_kunjungan')->date('d M Y')->sortable(),
                TextColumn::make('patient.nama_lengkap')->label('Pasien')->searchable()->sortable(),
                TextColumn::make('trimester')
                    ->label('Trimester')
                    ->formatStateUsing(fn (?int $state): string => $state ? 'Trimester '.$state : '-')
                    ->sortable(),
                TextColumn::make('kunjungan_ke')->label('Kunjungan'),
                TextColumn::make('assessment_otomatis')
                    ->label('Assessment')
                    ->formatStateUsing(fn (?string $state, AntenatalVisit $record): string => $state ?: $record->diagnosis ?: '-')
                    ->limit(40)
                    ->wrap(),
                TextColumn::make('total_skor_risiko')->label('Skor'),
                TextColumn::make('kategori_risiko')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tinggi' => 'danger',
                        'sedang' => 'warning',
                        'tidak_terdeteksi' => 'gray',
                        default => 'success',
                    }),
            ])
            ->filters([
                SelectFilter::make('kategori_risiko')
                    ->options(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'tidak_terdeteksi' => 'Tidak Terdeteksi']),
                SelectFilter::make('trimester')
                    ->label('Trimester')
                    ->options(config('anc.trimester_options', [])),
                SelectFilter::make('bidan_id')
                    ->label('Bidan')
                    ->options(User::query()->staff()->pluck('name', 'id')->all()),
            ])
            ->actions([
                Action::make('cetak')
                    ->icon('heroicon-o-printer')
                    ->url(fn (AntenatalVisit $record): string => route('print.visit', $record)),
                Action::make('soap')
                    ->icon('heroicon-o-document-text')
                    ->url(fn (AntenatalVisit $record): string => route('print.soap', $record)),
                EditAction::make(),
            ])
            ->defaultSort('tanggal_kunjungan', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAntenatalVisits::route('/'),
            'create' => Pages\CreateAntenatalVisit::route('/create'),
            'edit' => Pages\EditAntenatalVisit::route('/{record}/edit'),
        ];
    }
}
