<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BreastfeedingController extends Controller
{
    public function monitoring(): View
    {
        return view('staff.breastfeeding.monitoring');
    }

    public function education(): View
    {
        return view('staff.breastfeeding.education', $this->educationMaterialData());
    }

    public function materials(): View
    {
        return view('staff.breastfeeding.materials', $this->educationMaterialData());
    }

    private function educationMaterialData(): array
    {
        return [
            'topics' => [
                [
                    'title' => 'ASI Eksklusif',
                    'emoji' => '🍼',
                    'subtitle' => 'ASI saja selama 6 bulan pertama',
                    'accent' => 'pink',
                    'button' => 'Pelajari Lebih Lanjut',
                    'points' => [
                        'Melindungi bayi dari infeksi',
                        'Mendukung perkembangan otak',
                        'Meningkatkan bonding ibu & bayi',
                    ],
                ],
                [
                    'title' => 'IMD',
                    'emoji' => '🤱',
                    'subtitle' => 'Inisiasi Menyusu Dini dalam 1 jam pertama',
                    'accent' => 'orange',
                    'button' => 'Lihat Tips IMD',
                    'points' => [
                        'ASI lebih cepat keluar',
                        'Bayi lebih tenang & hangat',
                        'Membantu keberhasilan ASI eksklusif',
                    ],
                ],
                [
                    'title' => 'Perlekatan (Latch)',
                    'emoji' => '💖',
                    'subtitle' => 'Pelekatan yang tepat membuat menyusui nyaman',
                    'accent' => 'purple',
                    'button' => 'Pelajari Posisi Menyusui',
                    'points' => [
                        'Mulut bayi terbuka lebar',
                        'Tidak terasa nyeri',
                        'Bayi terdengar menelan ASI',
                    ],
                ],
                [
                    'title' => 'Tanda Cukup ASI',
                    'emoji' => '👶',
                    'subtitle' => 'Ibu tidak perlu takut ASI kurang',
                    'accent' => 'blue',
                    'button' => 'Lihat Tanda Lengkap',
                    'points' => [
                        'Bayi tampak puas setelah menyusu',
                        'Pipis 6-8 kali per hari',
                        'Berat badan bayi bertambah',
                    ],
                ],
                [
                    'title' => 'Nutrisi Ibu Menyusui',
                    'emoji' => '🥗',
                    'subtitle' => 'Ibu sehat membantu produksi ASI optimal',
                    'accent' => 'green',
                    'button' => 'Tips Nutrisi Ibu',
                    'points' => [
                        'Minum air yang cukup',
                        'Konsumsi protein & sayur',
                        'Istirahat membantu produksi ASI',
                    ],
                ],
                [
                    'title' => 'Dukungan Keluarga',
                    'emoji' => '👨‍👩‍👧',
                    'subtitle' => 'Ibu tidak menyusui sendirian',
                    'accent' => 'yellow',
                    'button' => 'Peran Suami & Keluarga',
                    'points' => [
                        'Suami memberi dukungan emosional',
                        'Keluarga membantu pekerjaan rumah',
                        'Mendukung ASI eksklusif tanpa formula',
                    ],
                ],
                [
                    'title' => 'Self Efficacy',
                    'emoji' => '🌸',
                    'subtitle' => 'Ibu percaya diri, menyusui jadi lebih mudah',
                    'accent' => 'fuchsia',
                    'button' => 'Bangun Kepercayaan Diri',
                    'points' => [
                        'Belajar ASI sejak hamil',
                        'Berpikir positif & tenang',
                        'Jangan ragu bertanya ke bidan',
                    ],
                ],
            ],
            'quickGuides' => [
                'Keluhan puting nyeri' => 'Cek posisi dan perlekatan terlebih dulu; evaluasi puting lecet, infeksi, atau tongue tie bila nyeri menetap.',
                'ASI terasa sedikit' => 'Tingkatkan frekuensi menyusu atau perah ASI, cek perlekatan, dan pantau tanda cukup ASI pada bayi.',
                'Ibu kembali bekerja' => 'Rencanakan jadwal perah, penyimpanan ASI, dan dukungan keluarga sebelum cuti berakhir.',
                'Butuh rujukan cepat' => 'Rujuk bila bayi dehidrasi, berat badan terus turun, ikterus memburuk, atau ibu mengalami demam/nyeri payudara berat.',
            ],
            'references' => [
                ['label' => 'WHO Breastfeeding', 'url' => 'https://www.who.int/health-topics/breastfeeding'],
                ['label' => 'CDC Newborn Breastfeeding Basics', 'url' => 'https://www.cdc.gov/infant-toddler-nutrition/breastfeeding/newborn-basics.html'],
            ],
        ];
    }

    public function readiness(): View
    {
        return view('staff.breastfeeding.readiness', [
            'patients' => $this->activePatients(),
            'checklistGroups' => [
                [
                    'title' => 'Pengetahuan Ibu',
                    'items' => [
                        'Memahami tujuan ASI eksklusif sampai 6 bulan.',
                        'Mengetahui tanda bayi lapar dan tanda bayi cukup ASI.',
                        'Memahami posisi dan perlekatan dasar.',
                        'Tahu kapan harus menghubungi bidan atau fasilitas kesehatan.',
                    ],
                ],
                [
                    'title' => 'Rencana Setelah Persalinan',
                    'items' => [
                        'Ibu ingin mencoba IMD bila kondisi ibu dan bayi stabil.',
                        'Keluarga sudah tahu rencana rawat gabung.',
                        'Ada rencana menghindari dot atau susu tambahan tanpa indikasi medis.',
                        'Kontak bantuan laktasi tersedia untuk hari-hari awal.',
                    ],
                ],
                [
                    'title' => 'Dukungan Rumah',
                    'items' => [
                        'Pasangan atau keluarga siap membantu pekerjaan rumah.',
                        'Ibu punya tempat nyaman untuk menyusui atau memerah ASI.',
                        'Kebutuhan makan, minum, dan istirahat ibu sudah dibahas.',
                        'Rencana menyusui saat kontrol nifas sudah dijadwalkan.',
                    ],
                ],
                [
                    'title' => 'Perlu Perhatian Khusus',
                    'items' => [
                        'Riwayat operasi payudara, masalah hormon, atau kesulitan menyusui sebelumnya sudah digali.',
                        'Obat atau penyakit ibu sudah dikonsultasikan untuk keamanan menyusui.',
                        'Risiko bayi prematur, BBLR, atau kondisi khusus sudah punya rencana pendampingan.',
                        'Keluarga tahu tanda bahaya ibu dan bayi setelah pulang.',
                    ],
                ],
            ],
        ]);
    }

    public function reminders(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $today = now()->startOfDay();
        $ancPatients = Patient::query()
            ->active()
            ->whereHas('activePregnancy')
            ->with(['activePregnancy', 'latestVisit'])
            ->get();

        $schedules = Schedule::query()
            ->with(['patient.activePregnancy', 'patient.latestVisit'])
            ->where('status', 'menunggu')
            ->whereHas('patient', function ($query) use ($search): void {
                $query
                    ->where('status', 'aktif')
                    ->whereHas('activePregnancy');

                if ($search !== '') {
                    $query->where(function ($builder) use ($search): void {
                        $builder
                            ->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    });
                }
            })
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->limit(40)
            ->get()
            ->map(fn (Schedule $schedule): array => $this->formatReminderSchedule($schedule, $today));

        return view('staff.breastfeeding.reminders', [
            'filters' => ['q' => $search],
            'schedules' => $schedules,
            'summary' => $this->reminderSummary($ancPatients, $today),
            'templates' => [
                [
                    'title' => 'Reminder Kontrol',
                    'text' => 'Halo Ibu, kami mengingatkan jadwal kontrol sesuai tanggal yang sudah dibuat. Mohon konfirmasi kehadiran atau kabari bila perlu dijadwalkan ulang.',
                ],
                [
                    'title' => 'Follow Up ASI',
                    'text' => 'Halo Ibu, bagaimana kondisi menyusui hari ini? Bila ada keluhan nyeri, bayi sulit melekat, atau khawatir ASI kurang, silakan balas pesan ini agar bisa kami bantu tindak lanjuti.',
                ],
                [
                    'title' => 'Tidak Hadir',
                    'text' => 'Halo Ibu, kami belum melihat kehadiran pada jadwal kontrol terakhir. Mohon kabari waktu yang nyaman untuk penjadwalan ulang.',
                ],
            ],
        ]);
    }

    public function counseling(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $patients = Patient::query()
            ->active()
            ->with(['activePregnancy', 'latestVisit'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lengkap')
            ->limit(12)
            ->get();

        return view('staff.breastfeeding.counseling', [
            'filters' => ['q' => $search],
            'patients' => $patients,
            'patientOptions' => $this->activePatients(),
            'topics' => [
                'ASI eksklusif',
                'Perlekatan dan posisi menyusui',
                'Produksi ASI',
                'Puting nyeri atau lecet',
                'Persiapan ibu bekerja',
                'Rujukan laktasi',
            ],
            'templates' => [
                [
                    'title' => 'ASI Terasa Sedikit',
                    'issue' => 'Ibu merasa produksi ASI kurang atau bayi tampak belum puas setelah menyusu.',
                    'plan' => 'Evaluasi frekuensi menyusu, perlekatan, tanda menelan, popok basah, dan dukungan istirahat ibu. Jadwalkan pemantauan ulang bila keluhan menetap.',
                ],
                [
                    'title' => 'Puting Nyeri',
                    'issue' => 'Ibu mengeluh nyeri saat menyusui atau terdapat lecet pada puting.',
                    'plan' => 'Observasi posisi dan perlekatan, koreksi cara melepas bayi dari payudara, cek tanda infeksi, dan rujuk bila nyeri berat atau tidak membaik.',
                ],
                [
                    'title' => 'Persiapan Kembali Bekerja',
                    'issue' => 'Ibu membutuhkan rencana menyusui atau memerah ASI setelah mulai bekerja.',
                    'plan' => 'Bahas jadwal perah, penyimpanan ASI, dukungan keluarga, dan rencana pemberian ASI perah yang aman.',
                ],
            ],
        ]);
    }

    public function consultation(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $patients = Patient::query()
            ->active()
            ->with(['activePregnancy', 'latestVisit'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lengkap')
            ->limit(12)
            ->get();

        return view('staff.breastfeeding.consultation', [
            'filters' => ['q' => $search],
            'patients' => $patients,
            'patientOptions' => $this->activePatients(),
            'templates' => [
                [
                    'title' => 'Kesiapan Menjelang Persalinan',
                    'issue' => 'Memetakan pasien trimester akhir yang membutuhkan penguatan edukasi menyusui.',
                    'plan' => 'Kelompokkan berdasarkan HPL, risiko, dan kelengkapan edukasi IMD, rawat gabung, perlekatan dasar, tanda cukup ASI, dan dukungan keluarga.',
                ],
                [
                    'title' => 'Masalah Perlekatan',
                    'issue' => 'Menganalisis pasien dengan keluhan nyeri puting atau kesulitan perlekatan.',
                    'plan' => 'Catat pola keluhan, riwayat edukasi, hasil observasi perlekatan, dan kebutuhan follow up atau rujukan laktasi.',
                ],
                [
                    'title' => 'Produksi ASI',
                    'issue' => 'Mengidentifikasi faktor yang berhubungan dengan kekhawatiran produksi ASI kurang.',
                    'plan' => 'Pantau frekuensi menyusu/perah, tanda menelan, popok basah/BAB, berat badan bayi, serta faktor stres, istirahat, dan dukungan rumah.',
                ],
            ],
        ]);
    }

    private function activePatients()
    {
        return Patient::query()
            ->active()
            ->with('activePregnancy')
            ->orderBy('nama_lengkap')
            ->get();
    }

    private function formatReminderSchedule(Schedule $schedule, Carbon $today): array
    {
        $patient = $schedule->patient;
        $pregnancy = $patient?->activePregnancy;
        $latestVisit = $patient?->latestVisit;
        $visitDate = $schedule->tanggal_kunjungan?->copy()->startOfDay();
        $phone = $this->normalizePhoneNumber($patient?->no_hp);
        [$statusKey, $statusLabel, $statusClass] = $this->reminderStatus($visitDate, $today);
        $message = $this->reminderMessage($patient?->nama_lengkap, $schedule, $statusLabel);
        $risk = $latestVisit?->kategori_risiko;
        $obstetricLabel = $pregnancy
            ? sprintf('G%sP%sA%s', $pregnancy->gravida ?? 0, $pregnancy->para ?? 0, $pregnancy->abortus ?? 0)
            : null;
        $gestationalAgeLabel = $pregnancy?->usia_kehamilan
            ? $pregnancy->usia_kehamilan.' Minggu'
            : null;
        $patientMeta = collect([$obstetricLabel, $gestationalAgeLabel, $patient?->no_hp])
            ->filter()
            ->implode(' • ');

        return [
            'id' => $schedule->id,
            'patient_name' => $patient?->nama_lengkap ?? 'Pasien belum tersedia',
            'patient_meta' => $patientMeta ?: trim(($patient?->nik ?: 'NIK belum diisi').' - '.($patient?->no_hp ?: 'Nomor HP belum diisi')),
            'patient_href' => $patient ? route('staff.patients.show', $patient) : route('staff.patients.index'),
            'schedule_href' => route('staff.schedules.index', ['q' => $patient?->nama_lengkap]),
            'date_label' => $schedule->tanggal_kunjungan?->translatedFormat('d M Y') ?? 'Tanggal belum diisi',
            'time_label' => $schedule->jam_kunjungan ? substr((string) $schedule->jam_kunjungan, 0, 5).' WITA' : 'Jam belum diisi',
            'note' => $schedule->keterangan ?: 'Belum ada catatan follow up.',
            'status_key' => $statusKey,
            'status_label' => $statusLabel,
            'status_class' => $statusClass,
            'reminder_sent' => $schedule->reminder_sent_at !== null,
            'reminder_sent_label' => $schedule->reminder_sent_at?->translatedFormat('d M Y H:i') ?? 'Belum dikirim',
            'risk_label' => $this->riskLabel($risk),
            'risk_class' => $this->riskClass($risk),
            'hemoglobin_label' => $this->hemoglobinLabel($latestVisit?->hemoglobin),
            'education_progress' => $statusKey === 'overdue' ? 45 : 60,
            'quiz_status' => $statusKey === 'overdue' ? 'Belum Selesai' : 'Perlu Follow Up',
            'breastfeeding_readiness' => $patient && $this->hasLowBreastfeedingReadiness($patient) ? 'Rendah' : ($risk === 'sedang' ? 'Sedang' : 'Baik'),
            'ttd_status' => $patient && $this->needsTtdChecklist($patient) ? 'Belum checklist' : ($latestVisit?->kepatuhan_tablet_fe ?: $latestVisit?->tablet_fe ?: 'Sudah checklist'),
            'last_reminder_label' => $schedule->reminder_sent_at?->diffForHumans() ?? 'Belum dikirim',
            'alert_text' => $this->reminderAlertText($statusKey, $risk),
            'whatsapp_url' => $phone ? 'https://wa.me/'.$phone.'?text='.rawurlencode($message) : null,
        ];
    }

    private function reminderSummary($ancPatients, Carbon $today): array
    {
        $activeScheduleQuery = Schedule::query()
            ->where('status', 'menunggu')
            ->whereHas('patient', function ($query): void {
                $query
                    ->where('status', 'aktif')
                    ->whereHas('activePregnancy');
            });

        return [
            'overdue' => (clone $activeScheduleQuery)
                ->whereDate('tanggal_kunjungan', '<', $today->toDateString())
                ->count(),
            'today' => (clone $activeScheduleQuery)
                ->whereDate('tanggal_kunjungan', $today->toDateString())
                ->count(),
            'upcoming' => (clone $activeScheduleQuery)
                ->whereDate('tanggal_kunjungan', '>', $today->toDateString())
                ->count(),
            'sent' => (clone $activeScheduleQuery)
                ->whereNotNull('reminder_sent_at')
                ->count(),
            'education_unopened' => $ancPatients
                ->filter(fn (Patient $patient): bool => $this->needsEducationFollowUp($patient))
                ->count(),
            'readiness_low' => $ancPatients
                ->filter(fn (Patient $patient): bool => $this->hasLowBreastfeedingReadiness($patient))
                ->count(),
            'ttd_pending' => $ancPatients
                ->filter(fn (Patient $patient): bool => $this->needsTtdChecklist($patient))
                ->count(),
        ];
    }

    private function needsEducationFollowUp(Patient $patient): bool
    {
        return blank($patient->latestVisit?->edukasi_diberikan);
    }

    private function hasLowBreastfeedingReadiness(Patient $patient): bool
    {
        $visit = $patient->latestVisit;
        $risk = strtolower((string) $visit?->kategori_risiko);
        $weeks = (int) ($patient->activePregnancy?->usia_kehamilan ?? 0);
        $lowHemoglobin = $visit?->hemoglobin !== null && (float) $visit->hemoglobin < 11;

        return $risk === 'tinggi'
            || ($weeks >= 28 && ($this->needsEducationFollowUp($patient) || $lowHemoglobin));
    }

    private function needsTtdChecklist(Patient $patient): bool
    {
        $visit = $patient->latestVisit;

        if (! $visit) {
            return true;
        }

        $compliance = strtolower(trim((string) $visit->kepatuhan_tablet_fe));
        $tablet = strtolower(trim((string) $visit->tablet_fe));

        if ($compliance === '' && $tablet === '') {
            return true;
        }

        foreach ([$compliance, $tablet] as $value) {
            if (str_contains($value, 'belum')
                || str_contains($value, 'tidak')
                || str_contains($value, 'kurang')
                || str_contains($value, 'lupa')
                || str_contains($value, 'rendah')) {
                return true;
            }
        }

        return false;
    }

    private function hemoglobinLabel(mixed $hemoglobin): string
    {
        if ($hemoglobin === null || $hemoglobin === '') {
            return 'Hb belum diisi';
        }

        return 'Hb '.(is_numeric($hemoglobin) ? number_format((float) $hemoglobin, 1) : $hemoglobin);
    }

    private function reminderAlertText(string $statusKey, ?string $risk): string
    {
        $alerts = [];

        if ($statusKey === 'overdue') {
            $alerts[] = 'ANC terlambat dan perlu konfirmasi jadwal ulang';
        }

        if ($risk === 'tinggi') {
            $alerts[] = 'pasien termasuk risiko tinggi';
        }

        if ($alerts === []) {
            $alerts[] = 'pasien perlu follow up edukasi dan kepatuhan kontrol';
        }

        return ucfirst(implode(', ', $alerts)).'.';
    }

    private function reminderStatus(?Carbon $visitDate, Carbon $today): array
    {
        if (! $visitDate) {
            return ['upcoming', 'Perlu tanggal', 'is-upcoming'];
        }

        if ($visitDate->isBefore($today)) {
            return ['overdue', 'Lewat jadwal', 'is-overdue'];
        }

        if ($visitDate->isSameDay($today)) {
            return ['today', 'Hari ini', 'is-today'];
        }

        if ($visitDate->isSameDay($today->copy()->addDay())) {
            return ['tomorrow', 'Besok', 'is-tomorrow'];
        }

        return ['upcoming', 'Akan datang', 'is-upcoming'];
    }

    private function reminderMessage(?string $name, Schedule $schedule, string $statusLabel): string
    {
        $patientName = $name ?: 'Ibu';
        $date = $schedule->tanggal_kunjungan?->translatedFormat('d M Y') ?? 'tanggal yang sudah dijadwalkan';
        $time = $schedule->jam_kunjungan ? ' pukul '.substr((string) $schedule->jam_kunjungan, 0, 5).' WITA' : '';

        return "Halo {$patientName}, kami mengingatkan jadwal follow up {$statusLabel} pada {$date}{$time}. Mohon konfirmasi kehadiran atau kabari bila perlu dijadwalkan ulang.";
    }

    private function normalizePhoneNumber(?string $phone): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $phone);

        if ($phone === '') {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            return '62'.substr($phone, 1);
        }

        return $phone;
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
            'tinggi' => 'risk-high',
            'sedang' => 'risk-medium',
            default => 'risk-low',
        };
    }
}
