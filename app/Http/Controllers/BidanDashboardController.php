<?php

namespace App\Http\Controllers;

use App\Models\AntenatalVisit;
use App\Models\InternalNotification;
use App\Models\MidwifeServiceRegistration;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\SkriningKehamilan;
use App\Services\GestationalAgeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class BidanDashboardController extends Controller
{
    public function __invoke(GestationalAgeService $gestationalAgeService): View
    {
        $payload = $this->getCachedDashboardPayload($gestationalAgeService, 5);

        return view('bidan.dashboard', $payload);
    }

    public function realtime(Request $request, GestationalAgeService $gestationalAgeService): JsonResponse
    {
        $payload = $this->getCachedDashboardPayload($gestationalAgeService, 5);

        return response()->json([
            'ok' => true,
            'generated_at' => now()->toIso8601String(),
            'notification_total' => (int) ($payload['notificationTotal'] ?? 0),
            'active_notifications' => $payload['activeNotifications'] ?? [],
            'stat_cards' => $payload['statCards'] ?? [],
            'service_schedule_avatars' => $payload['serviceScheduleAvatars'] ?? [],
            'monthly_summary_cards' => $payload['monthlySummaryCards'] ?? [],
            'nearest_schedule_cards' => $payload['nearestScheduleCards'] ?? [],
            'high_risk_patients' => $payload['highRiskPatients'] ?? [],
        ]);
    }

    private function getCachedDashboardPayload(GestationalAgeService $gestationalAgeService, int $ttlSeconds = 30): array
    {
        $user = auth()->user();
        $userId = (string) ($user?->id ?? 'guest');
        $cacheKey = 'dashboard:bidan:payload:'.$userId;

        return Cache::remember($cacheKey, now()->addSeconds($ttlSeconds), function () use ($gestationalAgeService): array {
            return $this->buildDashboardPayload($gestationalAgeService);
        });
    }

    private function initialDashboardPayload(): array
    {
        $user = auth()->user();

        return [
            'user' => $user,
            'lazyInitial' => true,
            'totalPatients' => 0,
            'activePregnancies' => 0,
            'totalVisits' => 0,
            'visitsThisMonth' => 0,
            'priorityHighRiskCount' => 0,
            'menuItems' => [],
            'bottomNav' => [],
            'priorityAlerts' => collect(),
            'activeNotifications' => collect(),
            'priorityAlertActionLists' => [],
            'notificationTotal' => 0,
            'desktopStats' => [],
            'dashboardStatActionLists' => [],
            'operationalPregnancies' => collect(),
            'todayTomorrowAncSchedules' => collect(),
            'allAncSchedules' => collect(),
            'clinicalMonitoringPatients' => [],
            'searchPatients' => collect(),
            'upcomingDeliveries' => collect(),
            'serviceScheduleAvatars' => collect(),
            'monthlySummaryCards' => collect(),
            'nearestScheduleCards' => collect(),
            'highRiskPatients' => collect(),
            'statCards' => collect([
                ['label' => 'Total Pasien', 'value' => 0, 'unit' => 'Orang', 'icon' => 'patients', 'fa' => 'fa-solid fa-user-group', 'tone' => 'pink', 'note' => 'pasien terdaftar', 'href' => route('staff.patients.index', ['show' => 'all'])],
                ['label' => 'Bulan Ini', 'value' => 0, 'unit' => 'Kunjungan', 'icon' => 'calendar', 'fa' => 'fa-solid fa-calendar-days', 'tone' => 'purple', 'note' => 'kunjungan bulan berjalan', 'href' => route('staff.visits.index', ['periode' => 'bulan_ini'])],
                ['label' => 'Persalinan', 'value' => 0, 'unit' => 'Orang', 'icon' => 'pregnant', 'fa' => 'fa-solid fa-baby', 'tone' => 'orange', 'note' => 'data aktif saat ini', 'href' => route('staff.patients.index', ['status' => 'aktif', 'kehamilan' => 'aktif'])],
                ['label' => 'Risiko Tinggi', 'value' => 0, 'unit' => 'Orang', 'icon' => 'warning', 'fa' => 'fa-solid fa-shield-heart', 'tone' => 'green', 'note' => 'perlu pemantauan', 'href' => route('staff.visits.index', ['kategori_risiko' => 'tinggi'])],
            ]),
            'bidanAvatarUrl' => $user && filled($user->foto_profil_data ?? null)
                ? (string) $user->foto_profil_data
                : asset('assets/img/logo.png'),
        ];
    }

    private function buildDashboardPayload(GestationalAgeService $gestationalAgeService): array
    {
        $user = auth()->user();
        $totalPatients = MidwifeServiceRegistration::query()
            ->where('midwife_id', (string) $user->id)
            ->whereIn('status', ['completed', 'selesai'])
            ->distinct('patient_id')
            ->count('patient_id');
        $activePregnancies = Patient::query()
            ->active()
            ->whereHas('activePregnancy')
            ->count();
        $totalVisits = AntenatalVisit::query()->count();
        $visitsThisMonth = MidwifeServiceRegistration::query()
            ->where('midwife_id', (string) $user->id)
            ->whereIn('status', ['completed', 'selesai'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $oneMonthAgo = now()->subMonth()->startOfDay();
        $activePregnancyPatients = Patient::query()
            ->active()
            ->whereHas('activePregnancy')
            ->with(['activePregnancy', 'latestVisit'])
            ->get();

        $highRiskPatientIds = SkriningKehamilan::query()
            ->from('kehamilan as sk')
            ->whereRaw("LOWER(COALESCE(sk.kategori_risiko, '')) = 'tinggi'")
            ->whereRaw('COALESCE(sk.screened_at, sk.created_at) = (
                SELECT MAX(COALESCE(sk2.screened_at, sk2.created_at))
                FROM kehamilan sk2
                WHERE sk2.patient_id = sk.patient_id
            )')
            ->pluck('patient_id')
            ->map(fn ($id): string => (string) $id)
            ->unique()
            ->values();

        $highRiskPatients = $activePregnancyPatients
            ->filter(fn (Patient $patient): bool => $highRiskPatientIds->contains((string) $patient->id))
            ->sortBy('nama_lengkap')
            ->values();
        $priorityHighRiskCount = $highRiskPatients->count();

        $priorityLowHbPatients = $activePregnancyPatients
            ->filter(function (Patient $patient): bool {
                $visit = $patient->latestVisit;

                return $visit !== null
                    && $visit->hemoglobin !== null
                    && (float) $visit->hemoglobin < 11;
            })
            ->sortBy('nama_lengkap')
            ->values();
        $priorityLowHbCount = $priorityLowHbPatients->count();

        $priorityHighBloodPressurePatients = $activePregnancyPatients
            ->filter(function (Patient $patient): bool {
                [$systolic, $diastolic] = $this->parseBloodPressure($patient->latestVisit?->tekanan_darah);

                return ($systolic !== null && $systolic >= 140)
                    || ($diastolic !== null && $diastolic >= 90);
            })
            ->sortBy('nama_lengkap')
            ->values();
        $priorityHighBloodPressureCount = $priorityHighBloodPressurePatients->count();

        $priorityAncOverduePatients = $activePregnancyPatients
            ->filter(function (Patient $patient) use ($oneMonthAgo): bool {
                $visitDate = $patient->latestVisit?->tanggal_kunjungan;

                return $visitDate === null || $visitDate->lessThan($oneMonthAgo);
            })
            ->sortBy('nama_lengkap')
            ->values();
        $lateAncCount = $priorityAncOverduePatients->count();

        $today = now()->startOfDay();
        $deliverySoonLimit = now()->copy()->addDays(30)->endOfDay();
        $priorityDeliverySoonPatients = $activePregnancyPatients
            ->map(function (Patient $patient) use ($deliverySoonLimit, $gestationalAgeService, $today): ?array {
                $pregnancy = $patient->activePregnancy;
                $hpl = $pregnancy?->hpl ?? $gestationalAgeService->calculateHpl($pregnancy?->hpht);

                if (! $pregnancy || ! $hpl) {
                    return null;
                }

                $hplDate = $hpl->copy()->startOfDay();

                if (! $hplDate->betweenIncluded($today, $deliverySoonLimit)) {
                    return null;
                }

                return [
                    'patient' => $patient,
                    'hpl' => $hplDate,
                    'days' => (int) $today->diffInDays($hplDate, false),
                ];
            })
            ->filter()
            ->sortBy('hpl')
            ->values();
        $priorityDeliverySoonCount = $priorityDeliverySoonPatients->count();

        $menuItems = [
            [
                'label' => 'Perlu Perhatian',
                'subtext' => 'Prioritas hari ini',
                'href' => route('bidan.dashboard').'#perlu-perhatian',
                'icon' => 'alert',
            ],
            [
                'label' => 'Daftar Pasien',
                'subtext' => $totalPatients.' ibu',
                'href' => route('staff.patients.index'),
                'icon' => 'patients',
            ],
            [
                'label' => 'Pelayanan',
                'subtext' => 'Input layanan',
                'href' => route('staff.anc.index'),
                'icon' => 'stethoscope',
            ],
            [
                'label' => 'Riwayat Kunjungan',
                'subtext' => $totalVisits.' catatan',
                'href' => route('staff.visits.index'),
                'icon' => 'history',
            ],
            [
                'label' => 'Jadwal Kunjungan',
                'subtext' => 'Kontrol pasien',
                'href' => route('staff.schedules.index'),
                'icon' => 'calendar',
            ],
            [
                'label' => 'Kalender Persalinan',
                'subtext' => 'Pantau HPL',
                'href' => route('staff.delivery-calendar.index'),
                'icon' => 'delivery-calendar',
            ],
            [
                'label' => 'Edukasi',
                'subtext' => 'Materi ASI',
                'href' => route('staff.breastfeeding.education'),
                'icon' => 'education',
            ],
            [
                'label' => 'Konsultasi',
                'subtext' => 'Konseling ASI',
                'href' => route('staff.breastfeeding.counseling'),
                'icon' => 'consultation',
            ],
            [
                'label' => 'Monitoring ASI',
                'subtext' => 'Edukasi & kesiapan',
                'href' => route('staff.breastfeeding.monitoring'),
                'icon' => 'checklist',
            ],
            [
                'label' => 'Reminder',
                'subtext' => 'Tindak lanjut',
                'href' => route('staff.breastfeeding.reminders'),
                'icon' => 'reminder',
            ],
            [
                'label' => 'Analitik Penelitian',
                'subtext' => 'Konsultasi ASI',
                'href' => route('staff.breastfeeding.consultation'),
                'icon' => 'consultation',
            ],
            [
                'label' => 'Laporan',
                'subtext' => $visitsThisMonth.' bulan ini',
                'href' => route('reports.index'),
                'icon' => 'report',
            ],
            [
                'label' => 'Pengaturan',
                'subtext' => 'Panel admin',
                'href' => route('staff.settings.profile'),
                'icon' => 'settings',
            ],
        ];

        $bottomNav = [
            ['label' => 'Halaman Awal', 'href' => route('bidan.dashboard'), 'icon' => 'home', 'active' => true],
            ['label' => 'Pelayanan', 'href' => route('staff.anc.index'), 'icon' => 'stethoscope', 'active' => false],
            ['label' => 'Jadwal Kunjungan', 'href' => route('staff.schedules.index'), 'icon' => 'calendar', 'active' => false],
            ['label' => 'Pengaturan', 'href' => route('staff.settings.profile'), 'icon' => 'settings', 'active' => false],
        ];

        $priorityAlerts = [
            [
                'key' => 'high_risk',
                'value' => $priorityHighRiskCount,
                'label' => 'Bumil Risiko Tinggi',
                'tone' => 'red',
                'href' => route('staff.visits.index', ['kategori_risiko' => 'tinggi']),
            ],
            [
                'key' => 'low_hb',
                'value' => $priorityLowHbCount,
                'label' => 'Hb < 11 (Anemia)',
                'tone' => 'yellow',
                'href' => route('staff.results.index'),
            ],
            [
                'key' => 'high_bp',
                'value' => $priorityHighBloodPressureCount,
                'label' => 'TD >= 140/90 (Hipertensi)',
                'tone' => 'red',
                'href' => route('staff.results.index'),
            ],
            [
                'key' => 'anc_overdue',
                'value' => $lateAncCount,
                'label' => 'ANC Terlambat > 1 Bulan',
                'tone' => 'yellow',
                'href' => route('staff.patients.index'),
            ],
            [
                'key' => 'hpl_soon',
                'value' => $priorityDeliverySoonCount,
                'label' => 'Bumil Mendekati HPL',
                'tone' => 'yellow',
                'href' => route('staff.delivery-calendar.index', ['ringkasan' => 'next_30_days']),
            ],
        ];

        $dashboardNotifications = InternalNotification::query()
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->where('related_type', MidwifeServiceRegistration::class)
            ->latest()
            ->take(12)
            ->get()
            ->map(function (InternalNotification $notification): array {
                return [
                    'id' => $notification->id,
                    'key' => 'registration',
                    'value' => 1,
                    'label' => $notification->title,
                    'desc' => $notification->message,
                    'tone' => 'yellow',
                    'href' => route('staff.anc.index'),
                ];
            })
            ->values();

        $priorityAlertActionLists = [
            'high_risk' => [
                'title' => 'Bumil Risiko Tinggi',
                'description' => 'Pasien dengan hasil ANC risiko tinggi yang perlu segera ditindaklanjuti.',
                'patients' => $highRiskPatients
                    ->map(fn (Patient $patient): array => $this->formatDashboardActionPatient(
                        $patient,
                        'ANC '.($patient->latestVisit?->tanggal_kunjungan?->translatedFormat('d M Y') ?? '-'),
                        $patient->latestVisit
                    ))
                    ->values(),
            ],
            'low_hb' => [
                'title' => 'Hb < 11 (Anemia)',
                'description' => 'Pasien aktif dengan hasil Hb ANC terbaru di bawah 11 g/dL.',
                'patients' => $priorityLowHbPatients
                    ->map(fn (Patient $patient): array => $this->formatDashboardActionPatient(
                        $patient,
                        'Hb '.$this->formatHb($patient->latestVisit?->hemoglobin).' g/dL'
                    ))
                    ->values(),
            ],
            'high_bp' => [
                'title' => 'TD >= 140/90 (Hipertensi)',
                'description' => 'Pasien aktif dengan tekanan darah ANC terbaru minimal 140/90 mmHg.',
                'patients' => $priorityHighBloodPressurePatients
                    ->map(fn (Patient $patient): array => $this->formatDashboardActionPatient(
                        $patient,
                        'TD '.($patient->latestVisit?->tekanan_darah ?: '-').' mmHg'
                    ))
                    ->values(),
            ],
            'anc_overdue' => [
                'title' => 'ANC Terlambat > 1 Bulan',
                'description' => 'Pasien aktif yang belum ANC atau ANC terakhirnya lebih dari satu bulan.',
                'patients' => $priorityAncOverduePatients
                    ->map(fn (Patient $patient): array => $this->formatDashboardActionPatient(
                        $patient,
                        $patient->latestVisit?->tanggal_kunjungan
                            ? 'ANC terakhir '.$patient->latestVisit->tanggal_kunjungan->translatedFormat('d M Y')
                            : 'Belum ada ANC'
                    ))
                    ->values(),
            ],
            'hpl_soon' => [
                'title' => 'Bumil Mendekati HPL',
                'description' => 'Pasien aktif dengan HPL dalam 30 hari ke depan.',
                'patients' => $priorityDeliverySoonPatients
                    ->map(fn (array $item): array => $this->formatDashboardActionPatient(
                        $item['patient'],
                        'HPL '.$item['hpl']->translatedFormat('d M Y').' · '.$this->formatDeliveryCountdown($item['days'])
                    ))
                    ->values(),
            ],
        ];

        $desktopStats = [
            [
                'key' => 'active_pregnancies',
                'label' => 'Jumlah Ibu Hamil',
                'value' => $activePregnancies,
                'suffix' => 'Orang',
                'class' => 'from-sky-400 via-cyan-300 to-emerald-300',
            ],
            [
                'key' => 'visits_this_month',
                'label' => 'Kunjungan ANC Bulan Ini',
                'value' => $visitsThisMonth,
                'suffix' => 'Kunjungan',
                'class' => 'from-fuchsia-500 via-pink-400 to-rose-300',
            ],
            [
                'key' => 'high_risk',
                'label' => 'Risiko Tinggi',
                'value' => $priorityHighRiskCount,
                'suffix' => 'Bumil',
                'class' => 'from-rose-500 via-red-400 to-orange-300',
            ],
        ];

        $operationalPregnancies = $activePregnancyPatients
            ->map(function (Patient $patient) use ($gestationalAgeService): ?array {
                $pregnancy = $patient->activePregnancy;
                if (! $pregnancy) {
                    return null;
                }

                $visit = $patient->latestVisit;
                $risk = $visit?->kategori_risiko ?: 'rendah';
                $weeks = $gestationalAgeService->calculateWeeksFromHpht($pregnancy->hpht);
                $trimester = $gestationalAgeService->calculateTrimester($weeks)
                    ?? ($visit?->trimester ? 'Trimester '.$visit->trimester : '-');
                $hpl = $pregnancy->hpl ?? $gestationalAgeService->calculateHpl($pregnancy->hpht);

                return [
                    'patient' => $patient,
                    'name' => $patient->nama_lengkap,
                    'nik' => $patient->nik,
                    'trimester' => $trimester,
                    'hpht_label' => $pregnancy->hpht?->translatedFormat('d M Y') ?? '-',
                    'hpl_label' => $hpl?->translatedFormat('d M Y') ?? '-',
                    'risk_label' => $this->formatRiskLabel($risk),
                    'risk_class' => $this->riskClass($risk),
                    'href' => route('staff.patients.show', $patient),
                    'search' => strtolower($patient->nama_lengkap.' '.$patient->nik.' '.$this->formatRiskLabel($risk).' '.$trimester),
                ];
            })
            ->filter()
            ->sortBy('name')
            ->values();

        $visitsThisMonthRecords = AntenatalVisit::query()
            ->with('patient.activePregnancy')
            ->whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->latest('tanggal_kunjungan')
            ->get();
        $dashboardStatActionLists = [
            'active_pregnancies' => [
                'title' => 'Daftar Ibu Hamil Aktif',
                'description' => 'Ibu hamil aktif yang sedang dipantau pada dashboard.',
                'patients' => $operationalPregnancies
                    ->map(fn (array $item): array => $this->formatDashboardActionPatient(
                        $item['patient'],
                        $item['trimester'].' · HPL '.$item['hpl_label']
                    ))
                    ->values(),
            ],
            'visits_this_month' => [
                'title' => 'Pasien ANC Bulan Ini',
                'description' => 'Pasien yang memiliki kunjungan ANC pada bulan berjalan.',
                'patients' => $visitsThisMonthRecords
                    ->map(fn (AntenatalVisit $visit): ?array => $visit->patient
                        ? $this->formatDashboardActionPatient($visit->patient, 'ANC '.($visit->tanggal_kunjungan?->translatedFormat('d M Y') ?? '-'), $visit)
                        : null)
                    ->filter()
                    ->values(),
            ],
            'high_risk' => [
                'title' => 'Daftar Bumil Risiko Tinggi',
                'description' => 'Ibu hamil aktif dengan hasil ANC terbaru berkategori risiko tinggi.',
                'patients' => $highRiskPatients
                    ->map(fn (Patient $patient): array => $this->formatDashboardActionPatient(
                        $patient,
                        'ANC '.($patient->latestVisit?->tanggal_kunjungan?->translatedFormat('d M Y') ?? '-'),
                        $patient->latestVisit
                    ))
                    ->values(),
            ],
        ];

        $todayTomorrowAncSchedules = Schedule::query()
            ->with(['patient.latestVisit', 'patient.activePregnancy'])
            ->where('status', 'menunggu')
            ->whereBetween('tanggal_kunjungan', [
                now()->toDateString(),
                now()->copy()->addDay()->toDateString(),
            ])
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->get()
            ->map(fn (Schedule $schedule): ?array => $this->formatDashboardSchedule($schedule))
            ->filter()
            ->values();

        $allAncSchedules = Schedule::query()
            ->with(['patient.latestVisit', 'patient.activePregnancy'])
            ->where('status', 'menunggu')
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->get()
            ->map(fn (Schedule $schedule): ?array => $this->formatDashboardSchedule($schedule))
            ->filter()
            ->values();

        $clinicalMonitoringPatients = Patient::query()
            ->active()
            ->with(['antenatalVisits' => fn ($query) => $query->orderBy('tanggal_kunjungan')])
            ->whereHas('antenatalVisits')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(function (Patient $patient): array {
                return [
                    'id' => $patient->id,
                    'name' => $patient->nama_lengkap,
                    'visits' => $patient->antenatalVisits
                        ->map(function (AntenatalVisit $visit): array {
                            [$systolic, $diastolic] = $this->parseBloodPressure($visit->tekanan_darah);

                            return [
                                'label' => $visit->tanggal_kunjungan?->translatedFormat('d M') ?? '-',
                                'date' => $visit->tanggal_kunjungan?->toDateString(),
                                'systolic' => $systolic,
                                'diastolic' => $diastolic,
                                'hb' => $visit->hemoglobin !== null ? (float) $visit->hemoglobin : null,
                            ];
                        })
                        ->values(),
                ];
            })
            ->values();

        $servedPatientIds = MidwifeServiceRegistration::query()
            ->where('midwife_id', (string) $user->id)
            ->whereIn('status', ['completed', 'selesai'])
            ->selectRaw('patient_id, MAX(COALESCE(registered_at, created_at)) as last_service_at')
            ->groupBy('patient_id')
            ->orderByDesc('last_service_at')
            ->pluck('patient_id')
            ->map(fn ($id): string => (string) $id)
            ->values();

        if ($servedPatientIds->isEmpty()) {
            $searchPatients = collect();
        } else {
            $patients = Patient::query()
                ->whereIn('id', $servedPatientIds->all())
                ->get(['id', 'nama_lengkap', 'nik'])
                ->keyBy('id');

            $searchPatients = $servedPatientIds
                ->map(function (string $patientId) use ($patients): ?array {
                    $patient = $patients->get($patientId);
                    if (! $patient) {
                        return null;
                    }

                    return [
                        'id' => $patient->id,
                        'name' => $patient->nama_lengkap,
                        'nik' => $patient->nik,
                        'avatar' => $this->patientPhoto($patient->id),
                    ];
                })
                ->filter()
                ->values();
        }

        $upcomingDeliveries = $activePregnancyPatients
            ->map(function (Patient $patient) use ($gestationalAgeService): ?array {
                $pregnancy = $patient->activePregnancy;
                if (! $pregnancy) {
                    return null;
                }

                $hpl = $pregnancy->hpl ?? $gestationalAgeService->calculateHpl($pregnancy->hpht);
                $weeks = $gestationalAgeService->calculateWeeksFromHpht($pregnancy->hpht);
                $visit = $patient->latestVisit;
                $risk = $visit?->kategori_risiko ?: 'normal';

                return [
                    'patient' => $patient,
                    'hpl' => $hpl,
                    'weeks' => $weeks,
                    'risk_label' => $this->formatRiskLabel($risk),
                    'risk_class' => $this->riskClass($risk),
                    'phone' => $patient->no_hp,
                    'photo' => $this->patientPhoto((string) ($patient->id ?? '')),
                ];
            })
            ->filter(fn ($item): bool => is_array($item) && $item['patient'] !== null && $item['hpl'] !== null)
            ->sortBy('hpl')
            ->take(4)
            ->values();

        $serviceScheduleAvatars = collect($searchPatients)
            ->take(10)
            ->map(fn (array $item): array => [
                'name' => $item['name'] ?? 'Pasien',
                'avatar' => $item['avatar'] ?? $this->defaultPatientAvatar(),
            ])
            ->values();

        $serviceCodeCounts = MidwifeServiceRegistration::query()
            ->selectRaw('service_code, COUNT(*) as total')
            ->groupBy('service_code')
            ->pluck('total', 'service_code');
        $allServiceCount = (int) $serviceCodeCounts->sum();
        $knownServiceCount = (int) (
            ((int) ($serviceCodeCounts['ANC'] ?? 0))
            + ((int) ($serviceCodeCounts['INC'] ?? 0))
            + ((int) ($serviceCodeCounts['PNC'] ?? 0))
            + ((int) ($serviceCodeCounts['BBL'] ?? 0))
            + ((int) ($serviceCodeCounts['PERSALINAN'] ?? 0))
            + ((int) ($serviceCodeCounts['LAHIR'] ?? 0))
            + ((int) ($serviceCodeCounts['KB'] ?? 0))
        );
        $deliveryCount = (int) (($serviceCodeCounts['PERSALINAN'] ?? 0) + ($serviceCodeCounts['LAHIR'] ?? 0));

        $monthlySummaryCards = [
            ['label' => 'ANC', 'value' => (int) $totalVisits, 'tone' => 'rose', 'icon' => 'fa-regular fa-calendar-check', 'href' => route('staff.visits.index', ['show' => 'all'])],
            ['label' => 'INC', 'value' => (int) ($serviceCodeCounts['INC'] ?? 0), 'tone' => 'violet', 'icon' => 'fa-solid fa-stethoscope', 'href' => route('staff.anc.index')],
            ['label' => 'PNC', 'value' => (int) ($serviceCodeCounts['PNC'] ?? 0), 'tone' => 'cyan', 'icon' => 'fa-solid fa-heart-pulse', 'href' => route('staff.anc.index')],
            ['label' => 'BBL', 'value' => (int) ($serviceCodeCounts['BBL'] ?? 0), 'tone' => 'amber', 'icon' => 'fa-solid fa-baby', 'href' => route('staff.anc.index')],
            ['label' => 'LAHIR', 'value' => $deliveryCount, 'tone' => 'emerald', 'icon' => 'fa-solid fa-child-reaching', 'href' => route('staff.delivery-calendar.index')],
            ['label' => 'KB', 'value' => (int) ($serviceCodeCounts['KB'] ?? 0), 'tone' => 'indigo', 'icon' => 'fa-solid fa-shield-heart', 'href' => route('staff.anc.index')],
            ['label' => 'Lainnya', 'value' => max(0, $allServiceCount - $knownServiceCount), 'tone' => 'slate', 'icon' => 'fa-solid fa-layer-group', 'href' => route('staff.anc.index')],
        ];

        $nearestScheduleCards = collect($allAncSchedules ?? [])
            ->take(4)
            ->map(function ($schedule) {
                $riskText = strtolower((string) ($schedule['risk_label'] ?? ''));
                return [
                    'name' => $schedule['name'] ?? 'Pasien',
                    'avatar' => $schedule['avatar'] ?? $schedule['avatar_url'] ?? $schedule['patient_photo'] ?? $this->defaultPatientAvatar(),
                    'registered_at' => trim((string) (($schedule['date_label'] ?? '-') . (($schedule['time_label'] ?? null) ? ' / '.$schedule['time_label'] : ''))),
                    'gpoa' => $schedule['gpoa'] ?? '-',
                    'gestational_age' => $schedule['usia_kehamilan'] ?? '-',
                    'hpl' => $schedule['hpl_label'] ?? '-',
                    'status' => str_contains($riskText, 'tinggi') ? 'Berat' : (str_contains($riskText, 'sedang') ? 'Sedang' : 'Ringan'),
                    'href' => $schedule['href'] ?? route('staff.schedules.index'),
                ];
            })
            ->values();

        $activeNotifications = collect($dashboardNotifications ?? [])
            ->filter(fn (array $alert) => (int) ($alert['value'] ?? 0) > 0)
            ->values();

        $statCards = [
            ['label' => 'Total Pasien', 'value' => (int) $totalPatients, 'unit' => 'Orang', 'icon' => 'patients', 'fa' => 'fa-solid fa-user-group', 'tone' => 'pink', 'note' => 'pasien terdaftar', 'href' => route('staff.patients.index', ['show' => 'all'])],
            ['label' => 'Bulan Ini', 'value' => (int) $visitsThisMonth, 'unit' => 'Kunjungan', 'icon' => 'calendar', 'fa' => 'fa-solid fa-calendar-days', 'tone' => 'purple', 'note' => 'kunjungan bulan berjalan', 'href' => route('staff.visits.index', ['periode' => 'bulan_ini'])],
            ['label' => 'Persalinan', 'value' => $deliveryCount, 'unit' => 'Orang', 'icon' => 'pregnant', 'fa' => 'fa-solid fa-baby', 'tone' => 'orange', 'note' => 'data aktif saat ini', 'href' => route('staff.patients.index', ['status' => 'aktif', 'kehamilan' => 'aktif'])],
            ['label' => 'Risiko Tinggi', 'value' => (int) $priorityHighRiskCount, 'unit' => 'Orang', 'icon' => 'warning', 'fa' => 'fa-solid fa-shield-heart', 'tone' => 'green', 'note' => 'perlu pemantauan', 'href' => route('staff.visits.index', ['kategori_risiko' => 'tinggi'])],
        ];

        $bidanAvatarUrl = asset('assets/img/logo.png');
        if ($user && filled($user->foto_profil_data ?? null)) {
            $bidanAvatarUrl = (string) $user->foto_profil_data;
        }

        return [
            'user' => $user,
            'lazyInitial' => false,
            'totalPatients' => $totalPatients,
            'activePregnancies' => $activePregnancies,
            'totalVisits' => $totalVisits,
            'visitsThisMonth' => $visitsThisMonth,
            'priorityHighRiskCount' => $priorityHighRiskCount,
            'menuItems' => $menuItems,
            'bottomNav' => $bottomNav,
            'priorityAlerts' => $dashboardNotifications,
            'activeNotifications' => $activeNotifications,
            'priorityAlertActionLists' => $priorityAlertActionLists,
            'notificationTotal' => (int) $dashboardNotifications->sum('value'),
            'desktopStats' => $desktopStats,
            'dashboardStatActionLists' => $dashboardStatActionLists,
            'operationalPregnancies' => $operationalPregnancies,
            'todayTomorrowAncSchedules' => $todayTomorrowAncSchedules,
            'allAncSchedules' => $allAncSchedules,
            'clinicalMonitoringPatients' => $clinicalMonitoringPatients,
            'searchPatients' => $searchPatients,
            'upcomingDeliveries' => $upcomingDeliveries,
            'serviceScheduleAvatars' => $serviceScheduleAvatars,
            'monthlySummaryCards' => $monthlySummaryCards,
            'nearestScheduleCards' => $nearestScheduleCards,
            'highRiskPatients' => collect($dashboardStatActionLists['high_risk']['patients'] ?? [])->take(3)->values(),
            'statCards' => $statCards,
            'bidanAvatarUrl' => $bidanAvatarUrl,
        ];
    }

    protected function patientPhoto(string $patientId): string
    {
        if ($patientId === '') {
            return $this->defaultPatientAvatar();
        }

        $patient = Patient::query()->select(['id', 'foto_profil_data'])->find($patientId);
        if ($patient && filled($patient->foto_profil_data ?? null)) {
            return (string) $patient->foto_profil_data;
        }

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $candidateAvatarPath = public_path('assets/img/pasien/profile-'.$patientId.'.'.$extension);
            if (is_file($candidateAvatarPath)) {
                return asset('assets/img/pasien/'.basename($candidateAvatarPath));
            }
        }

        return $this->defaultPatientAvatar();
    }

    protected function defaultPatientAvatar(): string
    {
        return asset('assets/img/pasien/1.jpg');
    }

    protected function formatRiskLabel(?string $risk): string
    {
        return match (strtolower((string) $risk)) {
            'tinggi' => 'Risiko Tinggi',
            'sedang' => 'Risiko Sedang',
            default => 'Risiko Normal',
        };
    }

    protected function riskClass(?string $risk): string
    {
        return match (strtolower((string) $risk)) {
            'tinggi' => 'bg-rose-100 text-rose-600',
            'sedang' => 'bg-amber-100 text-amber-700',
            default => 'bg-emerald-100 text-emerald-700',
        };
    }

    protected function parseBloodPressure(?string $bloodPressure): array
    {
        if (! $bloodPressure || ! preg_match('/(\d{2,3})\s*\/\s*(\d{2,3})/', $bloodPressure, $matches)) {
            return [null, null];
        }

        return [(int) $matches[1], (int) $matches[2]];
    }

    protected function formatDeliveryCountdown(int $days): string
    {
        if ($days === 0) {
            return 'HPL hari ini';
        }

        return $days.' hari lagi';
    }

    protected function formatDashboardActionPatient(Patient $patient, string $note, ?AntenatalVisit $visit = null): array
    {
        $visit ??= $patient->latestVisit;

        return [
            'name' => $patient->nama_lengkap,
            'meta' => $note,
            'risk_label' => $this->formatRiskLabel($visit?->kategori_risiko),
            'risk_class' => $this->riskClass($visit?->kategori_risiko),
            'detail_href' => route('staff.patients.show', $patient),
            'anc_href' => route('staff.visits.create', $patient),
            'can_create_anc' => $this->canCreateAncFor($patient),
        ];
    }

    protected function formatDashboardSchedule(Schedule $schedule): ?array
    {
        $patient = $schedule->patient;

        if (! $patient) {
            return null;
        }

        $date = $schedule->tanggal_kunjungan;
        $pregnancy = $patient->activePregnancy;
        $visit = $patient->latestVisit;

        $gpa = '-';
        if ($pregnancy) {
            $gpa = sprintf('G%sP%sA%s', (int) ($pregnancy->gravida ?? 0), (int) ($pregnancy->para ?? 0), (int) ($pregnancy->abortus ?? 0));
        }

        $gestationalAge = $pregnancy?->usia_kehamilan ? ((int) $pregnancy->usia_kehamilan).' Minggu' : '-';
        $trimester = $visit?->trimester ? 'Trimester '.$visit->trimester : '-';
        $hplLabel = $pregnancy?->hpl?->translatedFormat('d M Y') ?? '-';

        return [
            'patient_id' => (string) $patient->id,
            'name' => $patient->nama_lengkap,
            'avatar' => $this->patientPhoto((string) $patient->id),
            'date_label' => $date?->translatedFormat('d M') ?? '-',
            'time_label' => $schedule->jam_kunjungan ?: null,
            'gpoa' => $gpa,
            'usia_kehamilan' => $gestationalAge,
            'trimester' => $trimester,
            'hpl_label' => $hplLabel,
            'phone' => $patient->no_hp,
            'relative_label' => $date?->isToday() ? 'Hari ini' : ($date?->isTomorrow() ? 'Besok' : null),
            'schedule_status_label' => $this->scheduleStatusLabel($date),
            'schedule_card_class' => $this->scheduleCardClass($date),
            'schedule_badge_class' => $this->scheduleBadgeClass($date),
            'risk_label' => $this->formatRiskLabel($patient->latestVisit?->kategori_risiko),
            'risk_class' => $this->riskClass($patient->latestVisit?->kategori_risiko),
            'href' => route('staff.patients.show', $patient),
        ];
    }

    protected function scheduleStatusLabel($date): string
    {
        if ($date?->isPast() && ! $date?->isToday()) {
            return 'Terlambat';
        }

        if ($date?->isTomorrow()) {
            return 'Besok';
        }

        return 'Aman';
    }

    protected function scheduleCardClass($date): string
    {
        return match ($this->scheduleStatusLabel($date)) {
            'Terlambat' => 'border-rose-200 bg-rose-50 ring-rose-100',
            'Besok' => 'border-amber-200 bg-amber-50 ring-amber-100',
            default => 'border-emerald-200 bg-emerald-50 ring-emerald-100',
        };
    }

    protected function scheduleBadgeClass($date): string
    {
        return match ($this->scheduleStatusLabel($date)) {
            'Terlambat' => 'bg-rose-600 text-white',
            'Besok' => 'bg-amber-400 text-amber-950',
            default => 'bg-emerald-600 text-white',
        };
    }

    protected function canCreateAncFor(Patient $patient): bool
    {
        if ($patient->status !== 'aktif') {
            return false;
        }

        if ($patient->relationLoaded('activePregnancy')) {
            return $patient->activePregnancy !== null;
        }

        return $patient->activePregnancy()->exists();
    }

    protected function formatHb(mixed $hemoglobin): string
    {
        if ($hemoglobin === null) {
            return '-';
        }

        return rtrim(rtrim(number_format((float) $hemoglobin, 1, '.', ''), '0'), '.');
    }
}
