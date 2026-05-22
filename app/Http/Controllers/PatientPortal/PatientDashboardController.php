<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use App\Services\GestationalAgeService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PatientDashboardController extends Controller
{
    public function __invoke(GestationalAgeService $gestationalAgeService): View
    {
        $patient = auth('patient')->user();
        abort_if(! $patient, 403);

        return view('patient.dashboard.index', [
            'patient' => $patient,
        ]);
    }

    public function data(GestationalAgeService $gestationalAgeService): JsonResponse
    {
        $patient = auth('patient')->user();
        abort_if(! $patient, 403);

        $patient->load([
            'activePregnancy',
            'schedules' => fn ($query) => $query
                ->whereIn('status', ['menunggu', 'hadir'])
                ->orderBy('tanggal_kunjungan')
                ->with('bidan'),
        ]);

        $activePregnancy = $patient->activePregnancy;
        $latestVisitQuery = $patient->antenatalVisits()->latest('tanggal_kunjungan');

        if ($activePregnancy?->id) {
            $latestVisitQuery->where('pregnancy_id', $activePregnancy->id);
        }

        $latestVisit = $latestVisitQuery->first();
        $nextSchedule = $patient->schedules->first();
        $pregnancyCard = $this->buildPregnancyCard($activePregnancy, $gestationalAgeService);

        $profileCompletionFields = [
            $patient?->nama_lengkap,
            $patient?->nik,
            $patient?->nomor_kk,
            $patient?->golongan_darah,
            $patient?->tempat_lahir,
            $patient?->tanggal_lahir,
            $patient?->pendidikan,
            $patient?->pekerjaan,
            $patient?->status_pernikahan,
            $patient?->alamat,
            $patient?->no_hp,
            $patient?->nama_suami,
            $patient?->no_hp_suami,
            $patient?->tempat_lahir_suami,
            $patient?->tanggal_lahir_suami,
            $patient?->pendidikan_suami,
            $patient?->pekerjaan_suami,
        ];

        $completenessTotal = count($profileCompletionFields);
        $completenessFilled = collect($profileCompletionFields)->filter(fn ($value) => filled($value))->count();
        $completenessPercent = $completenessTotal > 0 ? (int) round(($completenessFilled / $completenessTotal) * 100) : 0;

        $displayWeeks = (int) ($pregnancyCard['weeks'] ?? 0);

        $growthSizeLabel = $displayWeeks > 0 ? 'Usia '.$displayWeeks.' minggu' : 'Belum ada data ANC';
        $growthLengthLabel = $latestVisit?->tinggi_fundus !== null
            ? rtrim(rtrim(number_format((float) $latestVisit->tinggi_fundus, 1, '.', ''), '0'), '.').' cm'
            : '-';
        $growthWeightLabel = $latestVisit?->tafsiran_berat_janin !== null
            ? rtrim(rtrim(number_format((float) $latestVisit->tafsiran_berat_janin, 0, '.', ''), '0'), '.').' gr'
            : '-';

        $scheduleDate = $nextSchedule?->tanggal_kunjungan?->translatedFormat('l, d F Y') ?? 'Belum dijadwalkan';
        $scheduleTime = $nextSchedule?->jam_kunjungan
            ? str_replace(':', '.', substr((string) $nextSchedule->jam_kunjungan, 0, 5)).' WITA'
            : '08.00 WITA';

        $latestArticle = EducationArticle::query()
            ->where('status', 'published')
            ->latest('published_at')
            ->first();

        return response()->json([
            'has_active_pregnancy' => (bool) $activePregnancy,
            'pregnancy' => [
                'weeks' => (int) ($pregnancyCard['weeks'] ?? 0),
                'days' => (int) ($pregnancyCard['days'] ?? 0),
                'trimester' => (string) ($pregnancyCard['trimester'] ?? '-'),
                'hpl_text' => (string) ($pregnancyCard['hpl_text'] ?? '-'),
                'progress' => (int) ($pregnancyCard['progress'] ?? 0),
                'remaining_text' => (int) ($pregnancyCard['progress'] ?? 0).'% menuju hari persalinan',
            ],
            'completion' => [
                'percent' => $completenessPercent,
                'filled' => $completenessFilled,
                'total' => $completenessTotal,
            ],
            'growth' => [
                'size' => $growthSizeLabel,
                'tfu' => $growthLengthLabel,
                'tbj' => $growthWeightLabel,
            ],
            'schedule' => [
                'date' => $scheduleDate,
                'time' => $scheduleTime,
                'midwife_name' => $nextSchedule?->bidan?->nama_lengkap ?? 'Bidan Siti Aisyah',
            ],
            'tips' => [
                'text' => $latestArticle?->excerpt
                    ?: 'Perbanyak konsumsi protein dan sayuran hijau untuk mendukung perkembangan janin secara optimal.',
            ],
        ]);
    }

    private function buildPregnancyCard($activePregnancy, GestationalAgeService $gestationalAgeService): array
    {
        $today = now()->startOfDay();
        $totalDaysPregnancy = 280;
        $hphtDate = $activePregnancy?->hpht ? Carbon::parse($activePregnancy->hpht)->startOfDay() : null;
        $hplDate = $activePregnancy?->hpl
            ? Carbon::parse($activePregnancy->hpl)->startOfDay()
            : ($hphtDate ? $gestationalAgeService->calculateHpl($hphtDate)?->startOfDay() : null);

        $elapsedDays = null;
        if ($hphtDate) {
            $elapsedDays = max(0, (int) $hphtDate->diffInDays($today, false));
        } elseif ($hplDate) {
            $elapsedDays = max(0, $totalDaysPregnancy - (int) $today->diffInDays($hplDate, false));
        }

        if ($elapsedDays !== null) {
            $elapsedDays = min($totalDaysPregnancy, $elapsedDays);
        }

        $weeks = $elapsedDays !== null ? intdiv($elapsedDays, 7) : 0;
        $days = $elapsedDays !== null ? $elapsedDays % 7 : 0;
        $progress = $elapsedDays !== null ? (int) round(($elapsedDays / $totalDaysPregnancy) * 100) : 0;

        $trimester = match (true) {
            $weeks >= 28 => 'Trimester 3',
            $weeks >= 14 => 'Trimester 2',
            $weeks > 0 => 'Trimester 1',
            default => '-',
        };

        return [
            'weeks' => $weeks,
            'days' => $days,
            'trimester' => $trimester,
            'hpl_text' => $hplDate?->translatedFormat('d F Y') ?? '-',
            'progress' => $progress,
            'remaining_days' => $elapsedDays !== null ? max(0, $totalDaysPregnancy - $elapsedDays) : 0,
        ];
    }
}
