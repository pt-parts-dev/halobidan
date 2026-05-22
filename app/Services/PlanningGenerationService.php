<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PlanningGenerationService
{
    public function generate(array $data): array
    {
        $context = $this->contextText($data);
        $interventions = [
            'Lanjutkan pelayanan ANC terpadu sesuai standar.',
            'Pantau tanda vital ibu, keluhan utama, dan kesejahteraan janin.',
        ];
        $implementations = [
            'Pemeriksaan subjektif, objektif, assessment otomatis, dan skrining penunjang telah didokumentasikan.',
            'Konseling diberikan sesuai keluhan dan hasil pemeriksaan.',
        ];
        $evaluations = [
            'Ibu memahami edukasi yang diberikan.',
        ];
        $counseling = [
            'Tanda bahaya kehamilan, nutrisi ibu hamil, istirahat cukup, kepatuhan tablet Fe, dan kontrol ANC teratur.',
        ];
        $education = [
            'Anjurkan makan bergizi seimbang, minum cukup, istirahat cukup, minum tablet Fe sesuai anjuran, dan segera kembali bila ada tanda bahaya.',
        ];
        $referrals = [];
        $caseManagement = $this->caseManagementLines($data, $context);

        if ($this->hasAnemia($data, $context)) {
            $interventions[] = 'Evaluasi keluhan lemas/pusing dan pantau kadar Hb.';
            $implementations[] = 'Berikan edukasi konsumsi tablet Fe, makanan tinggi zat besi, dan cara minum Fe yang benar.';
            $evaluations[] = 'Keluhan anemia dan kepatuhan tablet Fe dievaluasi pada kunjungan berikutnya.';
            $counseling[] = 'Kepatuhan tablet Fe dan sumber makanan tinggi zat besi.';
            $education[] = 'Minum tablet Fe malam hari atau sesuai toleransi, hindari teh/kopi dekat waktu minum Fe.';

            if (Str::contains($context, ['anemia sedang', 'anemia berat'])) {
                $referrals[] = 'Kolaborasi atau rujuk untuk evaluasi anemia sedang/berat.';
            }
        }

        if ($this->hasAny($context, ['suspek preeklamsia', 'hipertensi', 'protein urin positif'])) {
            $interventions[] = 'Pantau tekanan darah, protein urin, edema, nyeri kepala, pandangan kabur, dan nyeri ulu hati.';
            $implementations[] = 'Edukasi tanda bahaya preeklamsia dan anjurkan kontrol lebih ketat.';
            $evaluations[] = 'Tekanan darah dan tanda bahaya dievaluasi ulang sesuai jadwal kontrol.';
            $counseling[] = 'Tanda bahaya hipertensi/preeklamsia dan pentingnya kontrol segera.';

            if ($this->hasAny($context, ['suspek preeklamsia', 'hipertensi berat'])) {
                $referrals[] = 'Kolaborasi atau rujuk untuk evaluasi tekanan darah dan protein urin.';
            }
        }

        if ($this->hasAny($context, ['djj tidak normal', 'janin tidak viable'])) {
            $interventions[] = 'Evaluasi ulang DJJ dan gerakan janin.';
            $implementations[] = 'Lakukan pemantauan janin dan siapkan rujukan bila DJJ tetap tidak normal.';
            $evaluations[] = 'DJJ dan gerakan janin dievaluasi ulang setelah pemantauan.';
            $referrals[] = 'Rujuk bila DJJ tetap tidak normal atau gerakan janin berkurang.';
        }

        if ($this->hasAny($context, ['gula darah tinggi', 'gula urin positif'])) {
            $interventions[] = 'Evaluasi gula darah dan pola makan ibu.';
            $implementations[] = 'Edukasi pengaturan makan dan anjurkan pemeriksaan gula darah lanjutan.';
            $evaluations[] = 'Gula darah dievaluasi ulang pada kontrol berikutnya.';
            $counseling[] = 'Pengaturan makan pada gula darah tinggi.';
        }

        if ($this->hasAny($context, ['hiv reaktif'])) {
            $interventions[] = 'Lanjutkan tata laksana PPIA dan konseling hasil HIV.';
            $implementations[] = 'Kolaborasi layanan HIV/PPIA untuk pencegahan penularan ibu ke anak.';
            $evaluations[] = 'Kepatuhan tindak lanjut PPIA dievaluasi pada kunjungan berikutnya.';
            $referrals[] = 'Rujuk atau kolaborasi layanan HIV/PPIA.';
        }

        if ($this->hasAny($context, [
            'letak sungsang',
            'letak lintang',
            'plasenta previa',
            'oligohidramnion',
            'polihidramnion',
            'pertumbuhan janin terhambat',
            'kehamilan ganda',
            'hasil usg tidak normal',
        ])) {
            $interventions[] = 'Tinjau hasil USG dan rencanakan evaluasi kebidanan lanjutan.';
            $implementations[] = 'Jelaskan hasil USG kepada ibu dan lakukan kolaborasi bila diperlukan.';
            $evaluations[] = 'Hasil USG dan kondisi janin dievaluasi pada kontrol berikutnya.';
            $referrals[] = 'Kolaborasi dokter atau rujuk sesuai temuan USG.';
        }

        if ($this->hasAny($this->normalize((string) ($data['keluhan_utama'] ?? '')), ['perdarahan', 'nyeri hebat', 'sakit kepala berat', 'bengkak'])) {
            $interventions[] = 'Tindak lanjuti keluhan bahaya kehamilan.';
            $implementations[] = 'Edukasi ibu untuk segera mencari pertolongan bila keluhan memburuk.';
            $evaluations[] = 'Keluhan bahaya dievaluasi ulang dan dipantau ketat.';
        }

        $evaluations[] = $this->evaluationSchedule($data);

        return [
            'tindakan' => $this->toBulletText($interventions),
            'terapi' => $this->toBulletText($implementations),
            'konseling' => $this->toBulletText($counseling),
            'edukasi_diberikan' => $this->toBulletText($education),
            'rencana_tindak_lanjut' => $this->toBulletText($evaluations),
            'rujukan' => $this->toSentenceText($referrals),
            'tata_laksana_kasus' => $this->toBulletText($caseManagement),
        ];
    }

    protected function caseManagementLines(array $data, string $context): array
    {
        $lines = [
            'Lakukan tata laksana ANC sesuai keluhan, riwayat, dan hasil pemeriksaan objektif.',
        ];
        $specificManagementAdded = false;

        if ($subjectiveSummary = $this->subjectiveSummary($data)) {
            $lines[] = 'Tindak lanjuti data subjektif: '.$subjectiveSummary.'.';
        }

        if ($objectiveSummary = $this->objectiveSummary($data)) {
            $lines[] = 'Pantau dan dokumentasikan data objektif: '.$objectiveSummary.'.';
        }

        if ($this->hasAnemia($data, $context)) {
            $lines[] = 'Tata laksana anemia: edukasi tablet Fe, makanan tinggi zat besi, cara minum Fe yang benar, dan evaluasi ulang Hb.';
            $specificManagementAdded = true;
        }

        if ($this->hasAny($context, ['suspek preeklamsia', 'hipertensi', 'protein urin positif'])) {
            $lines[] = 'Tata laksana hipertensi atau protein urin positif: pantau TD, protein urin, edema, nyeri kepala, pandangan kabur, dan nyeri ulu hati.';
            $specificManagementAdded = true;
        }

        if ($this->hasAny($context, ['djj tidak normal', 'janin tidak viable'])) {
            $lines[] = 'Tata laksana DJJ tidak normal: ulang pemeriksaan DJJ dan gerakan janin, lalu siapkan rujukan bila tetap abnormal.';
            $specificManagementAdded = true;
        }

        if ($this->hasAny($context, ['gula darah tinggi', 'gula urin positif'])) {
            $lines[] = 'Tata laksana gula darah tinggi: edukasi pola makan, anjurkan pemeriksaan lanjutan, dan evaluasi ulang gula darah.';
            $specificManagementAdded = true;
        }

        if ($this->hasAny($context, ['hiv reaktif'])) {
            $lines[] = 'Tata laksana HIV reaktif: lanjutkan PPIA, konseling hasil HIV, dan kolaborasi layanan HIV/PPIA.';
            $specificManagementAdded = true;
        }

        if ($this->hasAny($context, [
            'letak sungsang',
            'letak lintang',
            'plasenta previa',
            'oligohidramnion',
            'polihidramnion',
            'pertumbuhan janin terhambat',
            'kehamilan ganda',
            'hasil usg tidak normal',
        ])) {
            $lines[] = 'Tata laksana temuan USG atau letak janin: jelaskan hasil pemeriksaan, evaluasi kebidanan lanjutan, dan kolaborasi dokter bila perlu.';
            $specificManagementAdded = true;
        }

        if (filled($data['lila'] ?? null) && (float) $data['lila'] < 23.5) {
            $lines[] = 'Tata laksana LILA kurang: konseling gizi ibu hamil, pemantauan kenaikan berat badan, dan evaluasi status gizi.';
            $specificManagementAdded = true;
        }

        if ($this->hasAny($this->subjectiveContext($data), ['perdarahan', 'nyeri hebat', 'sakit kepala berat', 'bengkak'])) {
            $lines[] = 'Tata laksana keluhan bahaya kehamilan: lakukan penilaian segera dan edukasi ibu untuk mencari pertolongan bila keluhan memburuk.';
            $specificManagementAdded = true;
        }

        if (! $specificManagementAdded) {
            $lines[] = 'Bila tidak ada temuan risiko, lanjutkan ANC rutin, edukasi tanda bahaya, nutrisi, tablet Fe, dan kontrol teratur.';
        }

        return $lines;
    }

    protected function subjectiveSummary(array $data): ?string
    {
        $items = collect([
            'keluhan' => $data['keluhan_utama'] ?? null,
            'riwayat penyakit' => $data['tanda_bahaya'] ?? $data['riwayat_penyakit_dahulu'] ?? null,
            'riwayat obstetri' => $data['riwayat_kehamilan_sekarang'] ?? $data['riwayat_obstetri'] ?? null,
            'subjektif lain' => $data['subjektif_lainnya'] ?? $data['keluhan_lain'] ?? null,
        ])
            ->map(fn ($value, string $label): ?string => filled($value) ? $label.' '.$this->summarizeText((string) $value, 120) : null)
            ->filter()
            ->values()
            ->all();

        return $items !== [] ? $this->joinItems($items) : null;
    }

    protected function objectiveSummary(array $data): ?string
    {
        $items = [];

        if (filled($data['tekanan_darah_sistolik'] ?? null) && filled($data['tekanan_darah_diastolik'] ?? null)) {
            $items[] = 'TD '.((int) $data['tekanan_darah_sistolik']).'/'.((int) $data['tekanan_darah_diastolik']).' mmHg';
        } elseif (filled($data['tekanan_darah'] ?? null)) {
            $items[] = 'TD '.$this->summarizeText((string) $data['tekanan_darah'], 30);
        }

        foreach ([
            'berat_badan' => ['BB', ' kg'],
            'tinggi_badan' => ['TB', ' cm'],
            'lila' => ['LILA', ' cm'],
            'tinggi_fundus' => ['TFU', ' cm'],
            'djj' => ['DJJ', ' x/menit'],
            'hemoglobin' => ['Hb', ' g/dL'],
            'protein_urin' => ['protein urin', ''],
            'gula_darah' => ['gula darah', ''],
            'gula_urin' => ['gula urin', ''],
            'letak_janin' => ['letak janin', ''],
            'tablet_fe' => ['tablet Fe', ''],
            'usg' => ['USG', ''],
            'catatan_kebidanan' => ['pemeriksaan fisik', ''],
        ] as $field => [$label, $suffix]) {
            if (filled($data[$field] ?? null)) {
                $items[] = $label.' '.$this->summarizeText((string) $data[$field], 80).$suffix;
            }
        }

        return $items !== [] ? $this->joinItems(array_slice($items, 0, 12)) : null;
    }

    protected function contextText(array $data): string
    {
        return $this->normalize(implode(' ', array_filter([
            $data['assessment_otomatis'] ?? null,
            $data['diagnosis'] ?? null,
            $data['faktor_risiko_ringkas'] ?? null,
            $data['keluhan_utama'] ?? null,
            $data['tanda_bahaya'] ?? null,
            $data['protein_urin'] ?? null,
            $data['gula_darah'] ?? null,
            $data['gula_urin'] ?? null,
            $data['ppia_hasil_hiv'] ?? null,
            $data['usg'] ?? null,
            $data['letak_janin'] ?? null,
            $data['hasil_lab_lain'] ?? null,
        ])));
    }

    protected function subjectiveContext(array $data): string
    {
        return $this->normalize(implode(' ', array_filter([
            $data['keluhan_utama'] ?? null,
            $data['tanda_bahaya'] ?? null,
            $data['riwayat_penyakit_dahulu'] ?? null,
            $data['riwayat_kehamilan_sekarang'] ?? null,
            $data['riwayat_obstetri'] ?? null,
            $data['keluhan_lain'] ?? null,
            $data['subjektif_lainnya'] ?? null,
        ])));
    }

    protected function hasAnemia(array $data, string $context): bool
    {
        $hemoglobin = $data['hemoglobin'] ?? null;

        return Str::contains($context, 'anemia')
            || ($hemoglobin !== null && $hemoglobin !== '' && (float) $hemoglobin < 11);
    }

    protected function hasAny(string $text, array $needles): bool
    {
        return Str::contains($text, $needles);
    }

    protected function evaluationSchedule(array $data): string
    {
        if (! empty($data['jadwal_kunjungan_berikutnya'])) {
            return 'Evaluasi ulang pada '.Carbon::parse($data['jadwal_kunjungan_berikutnya'])->translatedFormat('d M Y').'.';
        }

        return 'Kontrol ulang sesuai jadwal ANC atau lebih cepat bila ada keluhan/tanda bahaya.';
    }

    protected function toBulletText(array $lines): string
    {
        return collect($lines)
            ->filter()
            ->unique()
            ->map(fn (string $line): string => '- '.rtrim($line, '.').'.')
            ->implode(PHP_EOL);
    }

    protected function toSentenceText(array $lines): ?string
    {
        $text = collect($lines)->filter()->unique()->implode(PHP_EOL);

        return $text !== '' ? $text : null;
    }

    protected function joinItems(array $items): string
    {
        if (count($items) <= 2) {
            return implode(' dan ', $items);
        }

        return collect($items)->slice(0, -1)->implode(', ').', dan '.end($items);
    }

    protected function summarizeText(string $value, int $limit): string
    {
        return Str::limit(Str::of($value)->squish()->trim('.')->toString(), $limit, '');
    }

    protected function normalize(string $value): string
    {
        return Str::of($value)
            ->lower()
            ->replace(['_', '-'], ' ')
            ->squish()
            ->toString();
    }
}
