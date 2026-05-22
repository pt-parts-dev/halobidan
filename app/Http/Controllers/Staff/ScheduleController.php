<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Pregnancy;
use App\Models\Schedule;
use App\Services\GestationalAgeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $showAll = (string) $request->string('show') === 'all';
        $search = $showAll ? '' : trim((string) $request->string('q'));

        $schedules = Schedule::query()
            ->with(['patient.latestVisit', 'bidan'])
            ->when(! $showAll && $search !== '', function ($query) use ($search): void {
                $query->whereHas('patient', function ($builder) use ($search): void {
                    $builder
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when(! $showAll && $request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when(! $showAll && $request->filled('tanggal_mulai'), fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', $request->date('tanggal_mulai')))
            ->when(! $showAll && $request->filled('tanggal_selesai'), fn ($query) => $query->whereDate('tanggal_kunjungan', '<=', $request->date('tanggal_selesai')))
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->paginate(12)
            ->withQueryString();

        return view('staff.schedules.index', [
            'schedules' => $schedules,
            'filters' => [
                'q' => $search,
                'status' => $showAll ? '' : (string) $request->string('status'),
                'tanggal_mulai' => $showAll ? '' : (string) $request->string('tanggal_mulai'),
                'tanggal_selesai' => $showAll ? '' : (string) $request->string('tanggal_selesai'),
                'show' => $showAll ? 'all' : '',
            ],
            'summary' => [
                'total' => Schedule::query()->count(),
                'today' => Schedule::query()->whereDate('tanggal_kunjungan', now()->toDateString())->count(),
                'upcoming' => Schedule::query()
                    ->where('status', 'menunggu')
                    ->whereDate('tanggal_kunjungan', '>=', now()->toDateString())
                    ->count(),
                'overdue' => Schedule::query()
                    ->where('status', 'menunggu')
                    ->whereDate('tanggal_kunjungan', '<', now()->toDateString())
                    ->count(),
            ],
        ]);
    }

    public function deliveryCalendar(Request $request, GestationalAgeService $gestationalAgeService): View
    {
        $search = trim((string) $request->string('q'));
        $riskFilter = (string) $request->string('risiko');
        $summaryMode = (string) $request->string('ringkasan', 'bulan_ini');
        $selectedMonth = (string) $request->string('bulan', now()->format('Y-m'));
        $resetActive = $request->boolean('reset');

        if (! in_array($summaryMode, ['total', 'bulan_ini', 'next_30_days', 'overdue'], true)) {
            $summaryMode = 'bulan_ini';
        }

        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        $monthDate = Carbon::createFromFormat('Y-m-d', $selectedMonth.'-01')->startOfMonth();
        $today = now()->startOfDay();
        $next30Days = now()->copy()->addDays(30)->endOfDay();

        $allDeliveries = Pregnancy::query()
            ->with(['patient.latestVisit'])
            ->where('status_kehamilan', 'aktif')
            ->whereHas('patient', fn ($query) => $query->where('status', 'aktif'))
            ->get()
            ->map(function (Pregnancy $pregnancy) use ($gestationalAgeService): ?array {
                $patient = $pregnancy->patient;
                $hpl = $pregnancy->hpl ?? $gestationalAgeService->calculateHpl($pregnancy->hpht);

                if (! $patient || ! $hpl) {
                    return null;
                }

                $hplDate = Carbon::parse($hpl)->startOfDay();
                $risk = $patient->latestVisit?->kategori_risiko ?: 'rendah';
                $weeks = $gestationalAgeService->calculateWeeksFromHpht($pregnancy->hpht);
                [$statusLabel, $statusClass, $daysToDelivery] = $this->deliveryStatus($hplDate);

                return [
                    'pregnancy' => $pregnancy,
                    'patient' => $patient,
                    'hpl' => $hplDate,
                    'hpl_label' => $hplDate->translatedFormat('d M Y'),
                    'hpht_label' => $pregnancy->hpht?->translatedFormat('d M Y') ?? '-',
                    'weeks' => $weeks,
                    'weeks_label' => $weeks ? $weeks.' minggu' : 'Usia belum tersedia',
                    'status_label' => $statusLabel,
                    'status_class' => $statusClass,
                    'days_to_delivery' => $daysToDelivery,
                    'risk' => $risk,
                    'risk_label' => $this->riskLabel($risk),
                    'risk_class' => $this->riskClass($risk),
                    'href' => route('staff.patients.show', $patient),
                    'search' => mb_strtolower($patient->nama_lengkap.' '.$patient->nik.' '.$patient->no_hp.' '.$this->riskLabel($risk)),
                ];
            })
            ->filter()
            ->sortBy('hpl')
            ->values();

        $deliveries = $allDeliveries
            ->filter(function (array $item) use ($monthDate, $next30Days, $riskFilter, $search, $summaryMode, $today): bool {
                if ($riskFilter !== '' && $item['risk'] !== $riskFilter) {
                    return false;
                }

                if ($search !== '' && ! str_contains($item['search'], mb_strtolower($search))) {
                    return false;
                }

                return match ($summaryMode) {
                    'total' => true,
                    'next_30_days' => $item['hpl']->betweenIncluded($today, $next30Days),
                    'overdue' => $item['hpl']->isBefore($today),
                    default => $item['hpl']->isSameMonth($monthDate),
                };
            })
            ->values();

        $deliveriesByDate = $deliveries->groupBy(fn (array $item): string => $item['hpl']->toDateString());
        $leadingBlankDays = $monthDate->copy()->startOfMonth()->dayOfWeekIso - 1;
        $trailingBlankDays = (7 - (($leadingBlankDays + $monthDate->daysInMonth) % 7)) % 7;
        $calendarDays = collect(range(1, $monthDate->daysInMonth))
            ->map(function (int $day) use ($monthDate, $deliveriesByDate): array {
                $date = $monthDate->copy()->day($day);

                return [
                    'date' => $date,
                    'deliveries' => $deliveriesByDate->get($date->toDateString(), collect()),
                    'is_today' => $date->isToday(),
                ];
            });
        $monthLabel = $monthDate->translatedFormat('F Y');
        $summaryMeta = [
            'total' => [
                'title' => 'Semua HPL Aktif',
                'caption' => 'Seluruh pasien aktif yang memiliki HPL pada kehamilan aktif.',
            ],
            'bulan_ini' => [
                'title' => 'HPL '.$monthLabel,
                'caption' => 'Pasien aktif dengan HPL pada '.$monthLabel.'.',
            ],
            'next_30_days' => [
                'title' => 'HPL 30 Hari Lagi',
                'caption' => 'Pasien dengan HPL mulai hari ini sampai '.$today->copy()->addDays(30)->translatedFormat('d M Y').'.',
            ],
            'overdue' => [
                'title' => 'Lewat HPL',
                'caption' => 'Pasien aktif yang HPL-nya sudah lewat dari hari ini.',
            ],
        ];

        return view('staff.schedules.delivery-calendar', [
            'activeSummary' => $summaryMeta[$summaryMode],
            'calendarDays' => $calendarDays,
            'deliveries' => $deliveries,
            'filters' => [
                'q' => $search,
                'bulan' => $selectedMonth,
                'risiko' => $riskFilter,
                'ringkasan' => $summaryMode,
                'reset' => $resetActive,
            ],
            'leadingBlankDays' => $leadingBlankDays,
            'monthLabel' => $monthLabel,
            'summary' => [
                'total' => $allDeliveries->count(),
                'this_month' => $allDeliveries->filter(fn (array $item): bool => $item['hpl']->isSameMonth($monthDate))->count(),
                'next_30_days' => $allDeliveries
                    ->filter(fn (array $item): bool => $item['hpl']->betweenIncluded(now()->startOfDay(), now()->copy()->addDays(30)->endOfDay()))
                    ->count(),
                'overdue' => $allDeliveries->filter(fn (array $item): bool => $item['hpl']->isBefore(now()->startOfDay()))->count(),
            ],
            'trailingBlankDays' => $trailingBlankDays,
        ]);
    }

    private function deliveryStatus(Carbon $hpl): array
    {
        $daysToDelivery = (int) now()->startOfDay()->diffInDays($hpl, false);

        if ($daysToDelivery < 0) {
            return ['Lewat HPL '.abs($daysToDelivery).' hari', 'siria-delivery-status-overdue', $daysToDelivery];
        }

        if ($daysToDelivery === 0) {
            return ['HPL hari ini', 'siria-delivery-status-today', $daysToDelivery];
        }

        if ($daysToDelivery <= 14) {
            return [$daysToDelivery.' hari lagi', 'siria-delivery-status-soon', $daysToDelivery];
        }

        return [$daysToDelivery.' hari lagi', 'siria-delivery-status-upcoming', $daysToDelivery];
    }

    private function riskLabel(?string $risk): string
    {
        return match ($risk) {
            'tinggi' => 'Risiko Tinggi',
            'sedang' => 'Risiko Sedang',
            default => 'Risiko Normal',
        };
    }

    private function riskClass(?string $risk): string
    {
        return match ($risk) {
            'tinggi' => 'siria-delivery-risk-high',
            'sedang' => 'siria-delivery-risk-medium',
            default => 'siria-delivery-risk-low',
        };
    }
}
