<?php

namespace App\Services;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\Pregnancy;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class RiskScoringService
{
    protected const HEMOGLOBIN_ANEMIA_THRESHOLD = 11.0;

    protected const SYSTOLIC_HYPERTENSION_THRESHOLD = 140;

    protected const DIASTOLIC_HYPERTENSION_THRESHOLD = 90;

    protected const SYSTOLIC_SEVERE_HYPERTENSION_THRESHOLD = 160;

    protected const DIASTOLIC_SEVERE_HYPERTENSION_THRESHOLD = 110;

    protected const DJJ_MIN_NORMAL = 120;

    protected const DJJ_MAX_NORMAL = 160;

    public function automatedAssessment(AntenatalVisit|array $source, ?Pregnancy $pregnancy = null): array
    {
        $findings = [];
        $hemoglobin = $this->numericValue($source, 'hemoglobin');
        $djj = $this->numericValue($source, 'djj');
        [$systolic, $diastolic] = $this->resolveBloodPressure($source);
        $isHypertensive = $this->isHypertensive($systolic, $diastolic);
        $hasProteinuria = $this->isPositiveLabValue($this->stringValue($source, 'protein_urin'));

        $anemia = $this->classifyAnemia($hemoglobin);
        if ($anemia !== null) {
            $findings[] = $anemia;
        }

        if ($isHypertensive && $hasProteinuria) {
            $findings[] = 'suspek preeklamsia';
        } else {
            $hypertension = $this->classifyHypertension($systolic, $diastolic);
            if ($hypertension !== null) {
                $findings[] = $hypertension;
            }

            if ($hasProteinuria) {
                $findings[] = 'protein urin positif';
            }
        }

        if ($djj !== null && ($djj < self::DJJ_MIN_NORMAL || $djj > self::DJJ_MAX_NORMAL)) {
            $findings[] = 'DJJ tidak normal';
        }

        if ($this->isHighBloodSugar($this->stringValue($source, 'gula_darah'))) {
            $findings[] = 'gula darah tinggi';
        }

        if ($this->isPositiveLabValue($this->stringValue($source, 'gula_urin'))) {
            $findings[] = 'gula urin positif';
        }

        if ($this->stringValue($source, 'ppia_hasil_hiv') === 'reaktif') {
            $findings[] = 'HIV reaktif';
        }

        if ($usgFinding = $this->classifyUsgFinding($source)) {
            $findings[] = $usgFinding;
        }

        if ($this->hasAbnormalSupportingLab($this->stringValue($source, 'hasil_lab_lain'))) {
            $findings[] = 'hasil lab penunjang tidak normal';
        }

        return $findings;
    }

    public function automatedAssessmentText(AntenatalVisit|array $source, ?Pregnancy $pregnancy = null): string
    {
        $findings = $this->automatedAssessment($source, $pregnancy);

        if ($findings === []) {
            return 'Kehamilan normal';
        }

        $statusObstetri = $this->resolveObstetricStatus($source, $pregnancy);
        $weeks = $this->resolveGestationalWeeks($source, $pregnancy);
        $subject = trim(collect([
            $statusObstetri,
            $weeks !== null ? 'usia kehamilan '.$weeks.' minggu' : null,
        ])->filter()->implode(' '));

        return ($subject !== '' ? $subject : 'Kehamilan').' dengan '.$this->joinClinicalFindings($findings);
    }

    public function splitBloodPressure(?string $value): array
    {
        return $this->parseBloodPressure($value);
    }

    public function assessVisit(AntenatalVisit $visit, ?Patient $patient = null, ?Pregnancy $pregnancy = null): array
    {
        $patient ??= $visit->patient;
        $pregnancy ??= $visit->pregnancy;

        if (! $patient || ! $pregnancy || ! $this->hasMinimumData($patient, $pregnancy, $visit)) {
            return [
                'total_skor_risiko' => 0,
                'kategori_risiko' => 'tidak_terdeteksi',
                'faktor_risiko_ringkas' => 'Data pemeriksaan belum lengkap untuk klasifikasi risiko.',
            ];
        }

        $score = 0;
        $factors = [];
        $hasHighRiskIndicator = false;
        $age = $this->resolveAge($patient, $visit->tanggal_kunjungan);

        if ($age !== null && ($age < 20 || $age > 35)) {
            $score += 2;
            $factors[] = 'Usia ibu berisiko';
        }

        [$systolic, $diastolic] = $this->resolveBloodPressure($visit);
        if ($this->isHypertensive($systolic, $diastolic)) {
            $score += 6;
            $hasHighRiskIndicator = true;
            $factors[] = 'Hipertensi (TD >= 140/90)';
        }

        if ($visit->hemoglobin !== null && (float) $visit->hemoglobin < self::HEMOGLOBIN_ANEMIA_THRESHOLD) {
            $score += 4;
            $factors[] = 'Anemia (Hb < 11)';
        }

        if ($visit->djj !== null && ((int) $visit->djj < self::DJJ_MIN_NORMAL || (int) $visit->djj > self::DJJ_MAX_NORMAL)) {
            $score += 6;
            $hasHighRiskIndicator = true;
            $factors[] = 'DJJ tidak normal';
        }

        $hasProteinuria = $this->isPositiveLabValue($visit->protein_urin);
        if ($hasProteinuria) {
            $score += 4;
            $factors[] = 'Protein urin positif';

            if ($this->isHypertensive($systolic, $diastolic)) {
                $hasHighRiskIndicator = true;
                $factors[] = 'Suspek preeklamsia';
            }
        }

        if ($this->isHighBloodSugar($visit->gula_darah)) {
            $score += 3;
            $factors[] = 'Gula darah tinggi';
        }

        if ($visit->ppia_hasil_hiv === 'reaktif') {
            $score += 6;
            $hasHighRiskIndicator = true;
            $factors[] = 'PPIA HIV reaktif';
        }

        if ($this->classifyUsgFinding($visit) !== null) {
            $score += 4;
            $factors[] = 'Hasil USG perlu evaluasi';
        }

        if ($visit->lila !== null && (float) $visit->lila < 23.5) {
            $score += 3;
            $factors[] = 'LILA kurang dari 23,5 cm';
        }

        if ((int) $pregnancy->abortus >= 2) {
            $score += 4;
            $factors[] = 'Riwayat abortus berulang';
        }

        if ((int) $pregnancy->gravida >= 5) {
            $score += 4;
            $factors[] = 'Gravida terlalu tinggi';
        }

        $symptomText = Str::lower(trim(implode(' ', array_filter([
            $visit->keluhan_utama,
            $visit->tanda_bahaya,
            $visit->keluhan_lain,
        ]))));

        if ($symptomText !== '' && Str::contains($symptomText, ['perdarahan', 'nyeri hebat', 'bengkak', 'sakit kepala berat'])) {
            $score += 6;
            $hasHighRiskIndicator = true;
            $factors[] = 'Keluhan bahaya kehamilan';
        }

        $category = match (true) {
            $hasHighRiskIndicator || $score >= 8 => 'tinggi',
            $score >= 3 => 'sedang',
            default => 'rendah',
        };

        return [
            'total_skor_risiko' => $score,
            'kategori_risiko' => $category,
            'faktor_risiko_ringkas' => empty($factors) ? 'Normal' : implode(', ', array_unique($factors)),
        ];
    }

    public function resolveCategory(int $score): string
    {
        return match (true) {
            $score >= 12 => 'tinggi',
            $score >= 6 => 'sedang',
            default => 'rendah',
        };
    }

    protected function hasMinimumData(Patient $patient, Pregnancy $pregnancy, AntenatalVisit $visit): bool
    {
        return filled($visit->tekanan_darah)
            || $visit->tekanan_darah_sistolik !== null
            || $visit->tekanan_darah_diastolik !== null
            || $visit->lila !== null
            || $visit->hemoglobin !== null
            || $visit->djj !== null
            || filled($visit->keluhan_utama)
            || filled($visit->tanda_bahaya)
            || filled($visit->keluhan_lain);
    }

    protected function resolveAge(Patient $patient, mixed $visitDate): ?int
    {
        if ($patient->tanggal_lahir) {
            $referenceDate = $visitDate ? Carbon::parse($visitDate) : now();

            return Carbon::parse($patient->tanggal_lahir)->diffInYears($referenceDate);
        }

        return $patient->umur;
    }

    protected function parseBloodPressure(?string $value): array
    {
        if (! $value || ! preg_match('/^\s*(\d{2,3})\s*\/\s*(\d{2,3})\s*$/', $value, $matches)) {
            return [null, null];
        }

        return [(int) $matches[1], (int) $matches[2]];
    }

    protected function resolveBloodPressure(AntenatalVisit|array $source): array
    {
        $systolic = $this->numericValue($source, 'tekanan_darah_sistolik');
        $diastolic = $this->numericValue($source, 'tekanan_darah_diastolik');

        if ($systolic !== null || $diastolic !== null) {
            return [$systolic !== null ? (int) $systolic : null, $diastolic !== null ? (int) $diastolic : null];
        }

        return $this->parseBloodPressure($this->stringValue($source, 'tekanan_darah'));
    }

    protected function isHypertensive(?int $systolic, ?int $diastolic): bool
    {
        return ($systolic !== null && $systolic >= self::SYSTOLIC_HYPERTENSION_THRESHOLD)
            || ($diastolic !== null && $diastolic >= self::DIASTOLIC_HYPERTENSION_THRESHOLD);
    }

    protected function classifyAnemia(?float $hemoglobin): ?string
    {
        return match (true) {
            $hemoglobin === null || $hemoglobin >= self::HEMOGLOBIN_ANEMIA_THRESHOLD => null,
            $hemoglobin >= 10.0 => 'anemia ringan',
            $hemoglobin >= 7.0 => 'anemia sedang',
            default => 'anemia berat',
        };
    }

    protected function classifyHypertension(?int $systolic, ?int $diastolic): ?string
    {
        if (
            ($systolic !== null && $systolic >= self::SYSTOLIC_SEVERE_HYPERTENSION_THRESHOLD)
            || ($diastolic !== null && $diastolic >= self::DIASTOLIC_SEVERE_HYPERTENSION_THRESHOLD)
        ) {
            return 'hipertensi berat';
        }

        return $this->isHypertensive($systolic, $diastolic) ? 'hipertensi' : null;
    }

    protected function isPositiveLabValue(?string $value): bool
    {
        $normalized = $this->normalizeText($value);

        if ($normalized === '') {
            return false;
        }

        if (preg_match('/(^|\\s|\\+)([1-4]\\+|\\+[1-4]|\\+{1,4})(\\s|$)/', $normalized)) {
            return true;
        }

        return Str::contains($normalized, ['positif', 'positive', 'reaktif'])
            && ! Str::contains($normalized, ['negatif', 'negative', 'non reaktif', 'non-reaktif']);
    }

    protected function isHighBloodSugar(?string $value): bool
    {
        $normalized = $this->normalizeText($value);

        if ($normalized === '') {
            return false;
        }

        if (Str::contains($normalized, ['tinggi', 'hiperglikemia', 'diabetes', 'dm', 'abnormal', 'tidak normal', 'positif'])) {
            return true;
        }

        $number = $this->firstNumberFromText($normalized);

        return $number !== null && $number >= 200;
    }

    protected function hasAbnormalSupportingLab(?string $value): bool
    {
        $normalized = $this->normalizeText($value);

        return $normalized !== ''
            && Str::contains($normalized, ['abnormal', 'tidak normal', 'positif', 'reaktif', 'tinggi', 'rendah']);
    }

    protected function classifyUsgFinding(AntenatalVisit|array $source): ?string
    {
        $normalized = $this->normalizeText(implode(' ', array_filter([
            $this->stringValue($source, 'usg'),
            $this->stringValue($source, 'letak_janin'),
        ])));

        if ($normalized === '') {
            return null;
        }

        $patterns = [
            'plasenta previa' => ['plasenta previa'],
            'oligohidramnion' => ['oligohidramnion', 'air ketuban kurang'],
            'polihidramnion' => ['polihidramnion', 'air ketuban banyak'],
            'pertumbuhan janin terhambat' => ['iugr', 'pertumbuhan janin terhambat', 'janin kecil'],
            'letak lintang' => ['lintang', 'transverse'],
            'letak sungsang' => ['sungsang', 'breech'],
            'kehamilan ganda' => ['gemelli', 'kembar'],
            'janin tidak viable' => ['iufd', 'janin meninggal', 'tidak ada denyut', 'tidak ada djj'],
            'hasil USG tidak normal' => ['kelainan', 'abnormal', 'tidak normal'],
        ];

        foreach ($patterns as $label => $keywords) {
            if (Str::contains($normalized, $keywords)) {
                return $label;
            }
        }

        return null;
    }

    protected function resolveObstetricStatus(AntenatalVisit|array $source, ?Pregnancy $pregnancy): ?string
    {
        $sourcePregnancy = $source instanceof AntenatalVisit && $source->relationLoaded('pregnancy')
            ? $source->pregnancy
            : null;

        $pregnancy ??= $sourcePregnancy;

        $gravida = $this->integerValue($source, 'gravida') ?? $pregnancy?->gravida;
        $para = $this->integerValue($source, 'para')
            ?? $this->integerValue($source, 'paritas')
            ?? $pregnancy?->para;
        $abortus = $this->integerValue($source, 'abortus') ?? $pregnancy?->abortus;

        if ($gravida === null && $para === null && $abortus === null) {
            return null;
        }

        return sprintf('G%sP%sA%s', (int) ($gravida ?? 0), (int) ($para ?? 0), (int) ($abortus ?? 0));
    }

    protected function resolveGestationalWeeks(AntenatalVisit|array $source, ?Pregnancy $pregnancy): ?int
    {
        $sourcePregnancy = $source instanceof AntenatalVisit && $source->relationLoaded('pregnancy')
            ? $source->pregnancy
            : null;

        $pregnancy ??= $sourcePregnancy;
        $visitDate = $source instanceof AntenatalVisit
            ? $source->tanggal_kunjungan
            : ($source['tanggal_kunjungan'] ?? null);

        if ($pregnancy?->hpht && $visitDate) {
            $days = Carbon::parse($pregnancy->hpht)->diffInDays(Carbon::parse($visitDate), false);

            if ($days >= 0) {
                return (int) floor($days / 7);
            }
        }

        foreach (['usia_kehamilan', 'umur_kehamilan', 'usia_kehamilan_minggu'] as $field) {
            $weeks = $this->integerValue($source, $field);

            if ($weeks !== null) {
                return $weeks;
            }
        }

        return $pregnancy?->usia_kehamilan !== null ? (int) $pregnancy->usia_kehamilan : null;
    }

    protected function joinClinicalFindings(array $findings): string
    {
        $findings = array_values(array_unique($findings));

        if (count($findings) <= 2) {
            return implode(' dan ', $findings);
        }

        $last = array_pop($findings);

        return implode(', ', $findings).', dan '.$last;
    }

    protected function normalizeText(?string $value): string
    {
        return Str::of((string) $value)
            ->lower()
            ->replace(['_', '-'], ' ')
            ->squish()
            ->toString();
    }

    protected function firstNumberFromText(string $value): ?float
    {
        if (! preg_match('/\\d+(?:[\\.,]\\d+)?/', $value, $matches)) {
            return null;
        }

        return (float) str_replace(',', '.', $matches[0]);
    }

    protected function numericValue(AntenatalVisit|array $source, string $field): ?float
    {
        $value = $source instanceof AntenatalVisit ? $source->{$field} : ($source[$field] ?? null);

        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    protected function integerValue(AntenatalVisit|array $source, string $field): ?int
    {
        $value = $this->numericValue($source, $field);

        return $value !== null ? (int) $value : null;
    }

    protected function stringValue(AntenatalVisit|array $source, string $field): ?string
    {
        $value = $source instanceof AntenatalVisit ? $source->{$field} : ($source[$field] ?? null);

        if ($value === null || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
