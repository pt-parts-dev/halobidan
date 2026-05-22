<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use App\Services\RiskScoringService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class AntenatalVisit extends Model
{
    use HasFactory, UsesUuidPrimaryKey;
    protected $table = 'anc';

    protected static function booted(): void
    {
        static::saving(function (self $visit): void {
            $visit->syncBloodPressureSummary();
            $visit->syncPpiaSummary();

            $pregnancy = $visit->pregnancy_id
                ? Pregnancy::query()->find($visit->pregnancy_id)
                : null;

            $visit->assessment_otomatis = app(RiskScoringService::class)->automatedAssessmentText($visit, $pregnancy);

            $patient = $visit->patient_id
                ? Patient::query()->find($visit->patient_id)
                : null;

            $riskSummary = app(RiskScoringService::class)->assessVisit($visit, $patient, $pregnancy);

            $visit->total_skor_risiko = $riskSummary['total_skor_risiko'];
            $visit->kategori_risiko = $riskSummary['kategori_risiko'];
            $visit->faktor_risiko_ringkas = $riskSummary['faktor_risiko_ringkas'];
        });
    }

    protected $fillable = [
        'layanan_id',
        'patient_id',
        'pregnancy_id',
        'bidan_id',
        'tanggal_kunjungan',
        'trimester',
        'kunjungan_ke',
        'jenis_kunjungan',
        'keluhan_utama',
        'riwayat_kehamilan_sekarang',
        'keluhan_lain',
        'gerakan_janin_dirasakan',
        'kepatuhan_tablet_fe',
        'pola_makan',
        'pola_istirahat',
        'tanda_bahaya',
        'subjektif_lainnya',
        'tekanan_darah',
        'tekanan_darah_sistolik',
        'tekanan_darah_diastolik',
        'nadi',
        'suhu',
        'respirasi',
        'berat_badan',
        'tinggi_badan',
        'lila',
        'status_gizi',
        'edema',
        'anemia_klinis',
        'kondisi_umum',
        'kesadaran',
        'tinggi_fundus',
        'letak_janin',
        'presentasi',
        'djj',
        'gerakan_janin',
        'tafsiran_berat_janin',
        'jumlah_janin',
        'catatan_kebidanan',
        'usg',
        'hemoglobin',
        'golongan_darah',
        'protein_urin',
        'gula_darah',
        'ppia',
        'ppia_konseling_hiv',
        'ppia_tes_hiv',
        'ppia_hasil_hiv',
        'ppia_tanggal_tes',
        'ppia_tindak_lanjut',
        'tata_laksana_kasus',
        'gula_urin',
        'hasil_lab_lain',
        'tablet_fe',
        'vitamin_suplemen',
        'pelayanan_trimester',
        'hasil_pelayanan_trimester',
        'diagnosis',
        'masalah',
        'kebutuhan',
        'assessment_otomatis',
        'faktor_risiko_ringkas',
        'total_skor_risiko',
        'kategori_risiko',
        'tindakan',
        'terapi',
        'konseling',
        'edukasi_diberikan',
        'rencana_tindak_lanjut',
        'jadwal_kunjungan_berikutnya',
        'rujukan',
        'pesan_untuk_ibu',
        'catatan_tambahan',
        'soap_subjective',
        'soap_objective',
        'soap_assessment',
        'soap_plan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'jadwal_kunjungan_berikutnya' => 'date',
            'trimester' => 'integer',
            'tekanan_darah_sistolik' => 'integer',
            'tekanan_darah_diastolik' => 'integer',
            'ppia_konseling_hiv' => 'boolean',
            'ppia_tes_hiv' => 'boolean',
            'ppia_tanggal_tes' => 'date',
            'gerakan_janin_dirasakan' => 'boolean',
            'edema' => 'boolean',
            'anemia_klinis' => 'boolean',
            'pelayanan_trimester' => 'array',
            'hasil_pelayanan_trimester' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidan_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(MidwifeServiceRegistration::class, 'layanan_id');
    }

    public function schedule(): HasOne
    {
        return $this->hasOne(Schedule::class);
    }

    protected function tekananDarahSistolik(): Attribute
    {
        return Attribute::get(function ($value): ?int {
            if ($value !== null) {
                return (int) $value;
            }

            [$systolic] = app(RiskScoringService::class)->splitBloodPressure($this->tekanan_darah);

            return $systolic;
        });
    }

    protected function tekananDarahDiastolik(): Attribute
    {
        return Attribute::get(function ($value): ?int {
            if ($value !== null) {
                return (int) $value;
            }

            [, $diastolic] = app(RiskScoringService::class)->splitBloodPressure($this->tekanan_darah);

            return $diastolic;
        });
    }

    protected function syncBloodPressureSummary(): void
    {
        if ($this->tekanan_darah_sistolik !== null && $this->tekanan_darah_diastolik !== null) {
            $this->tekanan_darah = $this->tekanan_darah_sistolik.'/'.$this->tekanan_darah_diastolik;
        }
    }

    protected function syncPpiaSummary(): void
    {
        $structuredFields = [
            'ppia_konseling_hiv',
            'ppia_tes_hiv',
            'ppia_hasil_hiv',
            'ppia_tanggal_tes',
            'ppia_tindak_lanjut',
        ];

        $hasStructuredData = $this->ppia_konseling_hiv
            || $this->ppia_tes_hiv
            || filled($this->ppia_hasil_hiv)
            || filled($this->ppia_tanggal_tes)
            || filled($this->ppia_tindak_lanjut);

        if (! $hasStructuredData && ! $this->isDirty($structuredFields)) {
            return;
        }

        if (! $hasStructuredData) {
            $this->ppia = null;

            return;
        }

        $lines = [
            'Konseling HIV: '.($this->ppia_konseling_hiv ? 'Sudah' : 'Belum'),
            'Tes HIV: '.($this->ppia_tes_hiv ? 'Dilakukan' : 'Belum dilakukan'),
        ];

        if (filled($this->ppia_hasil_hiv)) {
            $lines[] = 'Hasil HIV: '.config("anc.ppia_hasil_hiv_options.{$this->ppia_hasil_hiv}", '-');
        }

        if (filled($this->ppia_tanggal_tes)) {
            $lines[] = 'Tanggal tes: '.Carbon::parse($this->ppia_tanggal_tes)->format('d-m-Y');
        }

        if (filled($this->ppia_tindak_lanjut)) {
            $lines[] = 'Tindak lanjut: '.$this->ppia_tindak_lanjut;
        }

        $this->ppia = implode(PHP_EOL, $lines);
    }
}
