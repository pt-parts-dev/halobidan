<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreManagedVisitRequest;
use App\Http\Requests\Staff\UpdateManagedVisitRequest;
use App\Models\AntenatalVisit;
use App\Models\InternalNotification;
use App\Models\MidwifeServiceRegistration;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\Schedule;
use App\Models\SkriningKehamilan;
use App\Services\PlanningGenerationService;
use App\Services\RiskScoringService;
use App\Services\SoapGenerationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VisitController extends Controller
{
    public function latestScreening(Request $request): JsonResponse
    {
        $patientId = $this->resolvePatientIdFromRequest($request);

        $latest = SkriningKehamilan::query()
            ->where('patient_id', $patientId)
            ->whereNotNull('screened_at')
            ->orderByDesc('screened_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('created_at')
            ->first();

        if (! $latest) {
            return response()->json([
                'ok' => true,
                'exists' => false,
                'patientId' => $patientId,
            ]);
        }

        $risk = strtolower((string) ($latest->kategori_risiko ?? ''));
        $riskLabel = match ($risk) {
            'tinggi' => 'Risiko tinggi',
            'sedang' => 'Risiko sedang',
            'rendah' => 'Risiko rendah',
            default => 'Skrining tersimpan',
        };
        $riskLevel = match ($risk) {
            'tinggi' => 'high',
            'sedang' => 'medium',
            default => 'low',
        };
        $savedAt = $latest->screened_at ?: $latest->updated_at ?: $latest->created_at;

        return response()->json([
            'ok' => true,
            'exists' => true,
            'patientId' => $patientId,
            'riskLabel' => $riskLabel,
            'riskLevel' => $riskLevel,
            'savedAtLabel' => $savedAt ? $savedAt->translatedFormat('d M Y H:i') : '-',
            'riskNote' => trim((string) ($latest->kesimpulan_risiko ?? '')) !== ''
                ? (string) $latest->kesimpulan_risiko
                : 'Data skrining pasien sudah tersimpan.',
        ]);
    }

    public function storeScreening(Request $request): JsonResponse
    {
        $data = $request->validate([
            'patient_id' => ['nullable', 'uuid', 'exists:pasien,id'],
            'patient_ref' => ['nullable', 'string'],
            'pregnancy_id' => ['nullable', 'uuid', 'exists:kehamilan,id'],
            'hpht' => ['required', 'date'],
            'hpl' => ['nullable', 'date'],
            'kehamilan_direncanakan' => ['nullable', 'boolean'],
            'jarak_kehamilan_tahun' => ['nullable', 'integer', 'min:0'],
            'gravida' => ['nullable', 'integer', 'min:0'],
            'para' => ['nullable', 'integer', 'min:0'],
            'abortus' => ['nullable', 'integer', 'min:0'],
            'berat_badan' => ['required', 'numeric', 'gt:0'],
            'tinggi_badan' => ['required', 'numeric', 'gt:0'],
            'imt' => ['nullable', 'numeric', 'min:0'],
            'riwayat_obstetri' => ['nullable', 'array'],
            'riwayat_penyakit_ibu' => ['nullable', 'array'],
            'riwayat_penyakit_keluarga' => ['nullable', 'array'],
            'riwayat_operasi' => ['nullable', 'array'],
            'riwayat_alergi' => ['nullable', 'array'],
            'riwayat_sosial_kebiasaan' => ['nullable', 'array'],
            'faktor_risiko' => ['nullable', 'array'],
            'jumlah_faktor_risiko' => ['nullable', 'integer', 'min:0'],
            'skor_risiko' => ['nullable', 'integer', 'min:0'],
            'kategori_risiko' => ['nullable', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'kesimpulan_risiko' => ['nullable', 'string'],
        ]);

        $data['patient_id'] = $this->resolvePatientIdFromPayload($data);

        $data['riwayat_alergi'] = $this->normalizeAlergiLabels($data['riwayat_alergi'] ?? []);
        $serverRisk = $this->calculateScreeningRisk($data);
        $data['skor_risiko'] = $serverRisk['score'];
        $data['kategori_risiko'] = $serverRisk['category'];
        $data['kesimpulan_risiko'] = $serverRisk['note'];
        $data['jumlah_faktor_risiko'] = is_array($data['faktor_risiko'] ?? null)
            ? count(array_filter($data['faktor_risiko']))
            : 0;

        $resolvedPregnancyId = $data['pregnancy_id'] ?? null;
        if ($resolvedPregnancyId === null) {
            $resolvedPregnancyId = Pregnancy::query()
                ->where('patient_id', $data['patient_id'])
                ->whereNull('kehamilan_id')
                ->where('status_kehamilan', 'aktif')
                ->value('id');
        }

        if ($resolvedPregnancyId === null) {
            $resolvedPregnancyId = Pregnancy::query()
                ->where('patient_id', $data['patient_id'])
                ->whereNull('kehamilan_id')
                ->orderByDesc('created_at')
                ->value('id');
        }

        if ($resolvedPregnancyId === null) {
            $hpht = isset($data['hpht']) && $data['hpht'] ? Carbon::parse($data['hpht']) : null;
            $hpl = isset($data['hpl']) && $data['hpl'] ? Carbon::parse($data['hpl']) : ($hpht ? (clone $hpht)->addDays(280) : null);
            $createPayload = [
                'patient_id' => $data['patient_id'],
                'bidan_id' => auth()->id(),
                'gravida' => (int) ($data['gravida'] ?? 1),
                'para' => (int) ($data['para'] ?? 0),
                'abortus' => (int) ($data['abortus'] ?? 0),
                'hpht' => $hpht,
                'hpl' => $hpl,
                'status_kehamilan' => 'aktif',
            ];

            try {
                $pregnancy = Pregnancy::query()->create($createPayload);
            } catch (QueryException $exception) {
                // Recover from out-of-sync PostgreSQL sequence on renamed table (`kehamilan`).
                if (str_contains(strtolower($exception->getMessage()), 'duplicate key value violates unique constraint')) {
                    $sequenceName = DB::table('pg_class as c')
                        ->join('pg_namespace as n', 'n.oid', '=', 'c.relnamespace')
                        ->whereRaw("c.relkind = 'S'")
                        ->where(function ($query): void {
                            $query->where('c.relname', 'kehamilan_id_seq')
                                ->orWhere('c.relname', 'pregnancies_id_seq');
                        })
                        ->value(DB::raw("quote_ident(n.nspname) || '.' || quote_ident(c.relname)"));

                    if ($sequenceName) {
                        DB::statement("SELECT setval('{$sequenceName}', COALESCE((SELECT MAX(id) FROM kehamilan), 0) + 1, false)");
                    } else {
                        DB::statement("SELECT setval(pg_get_serial_sequence('kehamilan', 'id'), COALESCE((SELECT MAX(id) FROM kehamilan), 0) + 1, false)");
                    }

                    try {
                        $pregnancy = Pregnancy::query()->create($createPayload);
                    } catch (QueryException $retryException) {
                        $existingPregnancyId = Pregnancy::query()
                            ->where('patient_id', $data['patient_id'])
                            ->whereNull('kehamilan_id')
                            ->orderByDesc('created_at')
                            ->value('id');

                        if (! $existingPregnancyId) {
                            throw $retryException;
                        }

                        $pregnancy = Pregnancy::query()->findOrFail($existingPregnancyId);
                    }
                } else {
                    throw $exception;
                }
            }

            $resolvedPregnancyId = $pregnancy->id;
        }

        if ($resolvedPregnancyId !== null) {
            $pregnancy = Pregnancy::query()->findOrFail($resolvedPregnancyId);
            if ((string) $pregnancy->patient_id !== (string) $data['patient_id']) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Data pasien dan kehamilan tidak sesuai.',
                ], 422);
            }
            if (! $pregnancy->bidan_id && auth()->check()) {
                $pregnancy->forceFill(['bidan_id' => auth()->id()])->save();
            }
        }

        $payload = [
            ...$data,
            'bidan_id' => auth()->id(),
            'kehamilan_id' => $resolvedPregnancyId,
            'screened_at' => now(),
        ];
        unset($payload['pregnancy_id']);
        $screening = SkriningKehamilan::query()->create($payload);

        if ($resolvedPregnancyId === null && ! empty($data['kategori_risiko'])) {
            MidwifeServiceRegistration::query()
                ->where('patient_id', $data['patient_id'])
                ->where('midwife_id', auth()->id())
                ->where('status', 'accepted')
                ->latest('id')
                ->limit(1)
                ->update(['tingkat_risiko' => $data['kategori_risiko']]);
        }

        return response()->json([
            'ok' => true,
            'id' => $screening->id,
            'pregnancy_id' => $resolvedPregnancyId,
            'kategori_risiko' => $screening->kategori_risiko,
            'skor_risiko' => $screening->skor_risiko,
        ]);
    }

    private function normalizeAlergiLabels(array $items): array
    {
        $map = [
            'obat' => 'Alergi obat',
            'alergi obat' => 'Alergi obat',
            'makanan' => 'Alergi makanan',
            'alergi makanan' => 'Alergi makanan',
            'lateks' => 'Alergi lateks',
            'alergi lateks' => 'Alergi lateks',
            'lingkungan' => 'Alergi lingkungan',
            'alergi lingkungan' => 'Alergi lingkungan',
        ];

        $normalized = collect($items)
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(function ($value) use ($map) {
                $key = strtolower(trim($value));
                return $map[$key] ?? trim($value);
            })
            ->unique()
            ->values()
            ->all();

        return $normalized;
    }

    private function resolvePatientIdFromRequest(Request $request): string
    {
        return $this->resolvePatientIdFromPayload($request->all());
    }

    private function resolvePatientIdFromPayload(array $payload): string
    {
        $patientRef = isset($payload['patient_ref']) ? trim((string) $payload['patient_ref']) : '';
        if ($patientRef !== '') {
            $decrypted = null;
            try {
                $decrypted = Crypt::decryptString($patientRef);
            } catch (\Throwable) {
                try {
                    // Backward-compatible: support payload encrypted via `encrypt()`.
                    $legacy = Crypt::decrypt($patientRef);
                    $decrypted = is_scalar($legacy) ? (string) $legacy : null;
                } catch (\Throwable) {
                    throw ValidationException::withMessages([
                        'patient_ref' => 'Referensi pasien tidak valid.',
                    ]);
                }
            }

            if (! is_string($decrypted) || trim($decrypted) === '') {
                throw ValidationException::withMessages([
                    'patient_ref' => 'Referensi pasien tidak valid.',
                ]);
            }

            $patientId = trim($decrypted);
            $exists = Patient::query()->whereKey($patientId)->exists();
            if (! $exists) {
                throw ValidationException::withMessages([
                    'patient_ref' => 'Data pasien tidak ditemukan.',
                ]);
            }

            return $patientId;
        }

        $patientId = isset($payload['patient_id']) ? trim((string) $payload['patient_id']) : '';
        if ($patientId === '') {
            throw ValidationException::withMessages([
                'patient_id' => 'Data pasien wajib diisi.',
            ]);
        }

        return $patientId;
    }

    private function calculateScreeningRisk(array $data): array
    {
        $score = 0;
        $major = 0;

        $toLowerText = function (array $items): string {
            return strtolower(implode(' | ', array_map(static fn ($v) => (string) $v, $items)));
        };
        $containsAny = function (array $items, array $terms) use ($toLowerText): bool {
            $text = $toLowerText($items);
            foreach ($terms as $term) {
                if (str_contains($text, strtolower($term))) {
                    return true;
                }
            }
            return false;
        };

        $faktorRisiko = is_array($data['faktor_risiko'] ?? null) ? $data['faktor_risiko'] : [];
        $obstetri = is_array($data['riwayat_obstetri'] ?? null) ? $data['riwayat_obstetri'] : [];
        $penyakitIbu = is_array($data['riwayat_penyakit_ibu'] ?? null) ? $data['riwayat_penyakit_ibu'] : [];
        $sosial = is_array($data['riwayat_sosial_kebiasaan'] ?? null) ? $data['riwayat_sosial_kebiasaan'] : [];
        $alergi = is_array($data['riwayat_alergi'] ?? null) ? $data['riwayat_alergi'] : [];

        $score += max(0, (int) ($data['para'] ?? 0) >= 4 ? 2 : 0);
        $score += max(0, (int) ($data['abortus'] ?? 0) >= 2 ? 1 : 0);
        $score += collect($faktorRisiko)->filter()->count();

        if ($containsAny($obstetri, ['sc', 'seksio', 'preeklamsia', 'perdarahan', 'iufd', 'ektopik'])) {
            $score += 2;
            $major++;
        }
        if ($containsAny($penyakitIbu, ['hipertensi', 'diabetes', 'jantung', 'ginjal', 'hiv', 'tb'])) {
            $score += 2;
            $major++;
        }
        if ($containsAny($sosial, ['merokok', 'alkohol', 'napza', 'kekerasan'])) {
            $score += 1;
        }
        if ($containsAny($alergi, ['alergi obat', 'alergi makanan', 'alergi lateks', 'alergi lingkungan'])) {
            $score += 1;
        }

        $category = 'rendah';
        $note = 'Lanjutkan ANC rutin sesuai jadwal.';
        if ($score >= 7 || $major >= 2) {
            $category = 'tinggi';
            $note = 'Perlu evaluasi dokter segera dan pertimbangan rujukan berjenjang.';
        } elseif ($score >= 3 || $major >= 1) {
            $category = 'sedang';
            $note = 'Perlu pemantauan ANC lebih sering dan skrining lanjutan.';
        }

        return [
            'score' => $score,
            'category' => $category,
            'note' => $note,
        ];
    }

    public function markNotificationRead(InternalNotification $notification): JsonResponse
    {
        abort_unless((string) $notification->user_id === (string) auth()->id(), 403);

        $notification->update(['is_read' => true]);
        Cache::forget('staff:topbar:'.auth()->id());

        return response()->json([
            'ok' => true,
            'id' => $notification->id,
        ]);
    }

    public function updateRegistrationStatus(Request $request, MidwifeServiceRegistration $registration): JsonResponse
    {
        abort_unless((string) $registration->midwife_id === (string) auth()->id(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'rejected', 'cancelled', 'completed'])],
            'visit_date' => ['nullable', 'date'],
            'visit_day' => ['nullable', 'string', 'max:30'],
            'visit_time' => ['nullable', 'string', 'max:30'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
            'additional_note' => ['nullable', 'string', 'max:500'],
            'midwife_note' => ['nullable', 'string', 'max:500'],
        ]);

        $visitDate = trim((string) ($data['visit_date'] ?? ''));
        $visitDay = trim((string) ($data['visit_day'] ?? ''));
        $visitTime = trim((string) ($data['visit_time'] ?? ''));
        if ($data['status'] === 'accepted' && ($visitDate === '' || $visitDay === '' || $visitTime === '')) {
            return response()->json([
                'ok' => false,
                'message' => 'Tanggal, hari, dan jam kunjungan wajib diisi.',
            ], 422);
        }

        $registration->update([
            'status' => $data['status'],
            'visit_date' => $visitDate !== '' ? $visitDate : $registration->visit_date,
            'visit_day' => $visitDay !== '' ? $visitDay : $registration->visit_day,
            'visit_time' => $visitTime !== '' ? $visitTime : $registration->visit_time,
            'midwife_note' => trim((string) ($data['midwife_note'] ?? $data['rejection_reason'] ?? '')) !== ''
                ? trim((string) ($data['midwife_note'] ?? $data['rejection_reason']))
                : $registration->midwife_note,
        ]);
        if ($registration->status === 'accepted') {
            Schedule::query()->updateOrCreate(
                [
                    'patient_id' => $registration->patient_id,
                    'layanan_id' => $registration->id,
                    'bidan_id' => $registration->midwife_id,
                    'tanggal_kunjungan' => $registration->visit_date,
                    'jam_kunjungan' => $registration->visit_time,
                ],
                [
                    'layanan_id' => $registration->id,
                    'status' => 'menunggu',
                    'keterangan' => trim((string) ($registration->midwife_note ?? '')) !== ''
                        ? trim((string) $registration->midwife_note)
                        : null,
                ],
            );
        }

        if (in_array($registration->status, ['rejected', 'cancelled'], true)) {
            $midwifeName = (string) (auth()->user()?->name ?? 'Bidan');
            $reason = trim((string) ($data['rejection_reason'] ?? $data['midwife_note'] ?? $registration->midwife_note ?? ''));
            $statusLabel = $registration->status === 'cancelled' ? 'dibatalkan' : 'ditolak';
            $message = sprintf(
                'Permintaan layanan Anda %s oleh Bidan %s.%s',
                $statusLabel,
                $midwifeName,
                $reason !== '' ? ' Alasan: '.$reason : ''
            );

            
        }

        return response()->json([
            'ok' => true,
            'id' => $registration->id,
            'status' => $registration->status,
            'status_label' => match ($registration->status) {
                'accepted' => 'Diterima',
                'cancelled' => 'Dibatalkan',
                'completed' => 'Selesai',
                default => 'Ditolak',
            },
            'visit_date' => $registration->visit_date?->format('Y-m-d'),
            'visit_day' => $registration->visit_day,
            'visit_time' => $registration->visit_time,
            'midwife_note' => $registration->midwife_note,
        ]);
    }

    public function patientPicker(Request $request): View
    {
        $serviceCodes = ['ANC', 'INC', 'PNC', 'BBL', 'KB', 'HML', 'SKR'];
        $selectedService = strtoupper((string) $request->string('service', 'ANC'));
        if (! in_array($selectedService, $serviceCodes, true)) {
            $selectedService = 'ANC';
        }

        $search = trim((string) $request->string('q'));
        $showAll = $request->query('show') === 'all';
        $shouldShowPatients = $showAll || $search !== '';

        $patients = null;

        if ($shouldShowPatients) {
            $patients = Patient::query()
                ->with(['activePregnancy.skriningAwal', 'latestVisit', 'latestSkriningKehamilan'])
                ->where('status', 'aktif')
                ->whereHas('activePregnancy')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($builder) use ($search): void {
                        $builder
                            ->where('no_rekam_medis', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('alamat', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    });
                })
                ->orderBy('nama_lengkap')
                ->paginate(10)
                ->withQueryString();
        }

        $serviceRegistrations = MidwifeServiceRegistration::query()
            ->with(['patient.activePregnancy.skriningAwal', 'patient.latestVisit', 'patient.latestSkriningKehamilan', 'patient.pregnancies'])
            ->where('midwife_id', (string) auth()->id())
            ->where('service_code', $selectedService)
            ->latest('registered_at')
            ->paginate(10, ['*'], 'registrations_page')
            ->withQueryString();

        return view('staff.visits.patient-picker', [
            'patients' => $patients,
            'serviceRegistrations' => $serviceRegistrations,
            'selectedService' => $selectedService,
            'serviceCodes' => $serviceCodes,
            'filters' => [
                'q' => $search,
                'show' => $showAll ? 'all' : null,
            ],
            'shouldShowPatients' => $shouldShowPatients,
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $showAll = $request->query('show') === 'all';
        $hasFilters = $search !== ''
            || $request->filled('kategori_risiko')
            || $request->query('periode') === 'bulan_ini';
        $shouldShowVisits = $showAll || $hasFilters;

        $visits = null;

        if ($shouldShowVisits) {
            $visits = AntenatalVisit::query()
                ->with(['patient', 'bidan', 'pregnancy'])
                ->when($search !== '', function ($query) use ($search): void {
                    $query->whereHas('patient', function ($builder) use ($search): void {
                        $builder->where('nama_lengkap', 'like', "%{$search}%");
                    });
                })
                ->when($request->filled('kategori_risiko'), fn ($query) => $query->where('kategori_risiko', $request->string('kategori_risiko')))
                ->when($request->query('periode') === 'bulan_ini', function ($query): void {
                    $query
                        ->whereMonth('tanggal_kunjungan', now()->month)
                        ->whereYear('tanggal_kunjungan', now()->year);
                })
                ->latest('tanggal_kunjungan')
                ->paginate(12)
                ->withQueryString();
        }

        return view('staff.visits.index', [
            'visits' => $visits,
            'filters' => [
                ...$request->only(['q', 'kategori_risiko', 'periode']),
                'show' => $showAll ? 'all' : null,
            ],
            'shouldShowVisits' => $shouldShowVisits,
        ]);
    }

    public function results(Request $request): View
    {
        $visits = AntenatalVisit::query()
            ->with(['patient', 'bidan', 'pregnancy'])
            ->latest('tanggal_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('staff.results.index', [
            'visits' => $visits,
        ]);
    }

    public function create(Patient $patient): View
    {
        $patient->load('activePregnancy');

        abort_unless($patient->activePregnancy, 404, 'Pasien belum memiliki data kehamilan aktif.');

        return view('staff.visits.create', [
            'patient' => $patient,
            'visit' => new AntenatalVisit([
                'tanggal_kunjungan' => now()->toDateString(),
                'kunjungan_ke' => (int) $patient->antenatalVisits()->count() + 1,
            ]),
            'activePregnancy' => $patient->activePregnancy,
            'usiaKehamilan' => $this->calculateVisitWeeks($patient->activePregnancy->hpht, now()),
        ]);
    }

    public function store(StoreManagedVisitRequest $request, Patient $patient): RedirectResponse
    {
        $patient->load('activePregnancy');

        abort_unless($patient->activePregnancy, 404, 'Pasien belum memiliki data kehamilan aktif.');

        $data = $request->validated();
        $resolvedLayananId = $data['layanan_id'] ?? MidwifeServiceRegistration::query()
            ->where('patient_id', $patient->id)
            ->where('midwife_id', auth()->id())
            ->latest('registered_at')
            ->value('id');
        $weeks = $this->calculateVisitWeeks($patient->activePregnancy->hpht, $data['tanggal_kunjungan']);
        $ppiaData = $this->buildPpiaData($data, $request);

        $visitData = [
            'layanan_id' => $resolvedLayananId,
            'pregnancy_id' => $patient->activePregnancy->id,
            'bidan_id' => auth()->id(),
            'tanggal_kunjungan' => $data['tanggal_kunjungan'],
            'trimester' => $data['trimester'],
            'kunjungan_ke' => (int) $patient->antenatalVisits()->count() + 1,
            'jenis_kunjungan' => 'ANC rutin',
            'keluhan_utama' => $data['keluhan_utama'],
            'tekanan_darah' => $this->formatBloodPressure($data),
            'tekanan_darah_sistolik' => $data['tekanan_darah_sistolik'],
            'tekanan_darah_diastolik' => $data['tekanan_darah_diastolik'],
            'berat_badan' => $data['berat_badan'] ?? null,
            'tinggi_badan' => $data['tinggi_badan'] ?? null,
            'lila' => $data['lila'],
            'tinggi_fundus' => $data['tinggi_fundus'] ?? null,
            'djj' => $data['djj'] ?? null,
            'letak_janin' => $data['letak_janin'] ?? null,
            'riwayat_kehamilan_sekarang' => $data['riwayat_obstetri'] ?? null,
            'tanda_bahaya' => $data['riwayat_penyakit_dahulu'] ?? null,
            'catatan_kebidanan' => $data['catatan_kebidanan'] ?? null,
            'tablet_fe' => $data['tablet_fe'] ?? null,
            'usg' => $data['usg'] ?? null,
            'hemoglobin' => $data['hemoglobin'] ?? null,
            'golongan_darah' => $data['golongan_darah'] ?? null,
            'protein_urin' => $data['protein_urin'] ?? null,
            'gula_darah' => $data['gula_darah'] ?? null,
            'ppia' => $this->formatPpiaSummary($ppiaData),
            'ppia_konseling_hiv' => $ppiaData['konseling_hiv'],
            'ppia_tes_hiv' => $ppiaData['tes_hiv'],
            'ppia_hasil_hiv' => $ppiaData['hasil_hiv'],
            'ppia_tanggal_tes' => $ppiaData['tanggal_tes'],
            'ppia_tindak_lanjut' => $ppiaData['tindak_lanjut'],
            'tata_laksana_kasus' => $data['tata_laksana_kasus'] ?? null,
            'tindakan' => $data['tindakan'] ?? null,
            'konseling' => $data['konseling'] ?? null,
            'edukasi_diberikan' => $data['edukasi_diberikan'] ?? null,
            'terapi' => $data['terapi'] ?? null,
            'rencana_tindak_lanjut' => $data['rencana_tindak_lanjut'] ?? null,
            'jadwal_kunjungan_berikutnya' => $data['jadwal_kunjungan_berikutnya'] ?? null,
            'rujukan' => $data['rujukan'] ?? null,
            'catatan_tambahan' => $data['catatan_tambahan'] ?? null,
            'pelayanan_trimester' => $this->normalizeTrimesterChecklist(
                $this->mergeChecklistWithFilledResults(
                    $data['pelayanan_trimester'] ?? [],
                    $this->normalizeTrimesterResults($data['hasil_pelayanan_trimester'] ?? []),
                ),
            ),
            'hasil_pelayanan_trimester' => $this->normalizeTrimesterResults($data['hasil_pelayanan_trimester'] ?? []),
        ];

        $visitData = $this->applyAutomatedAssessmentAndSoap($visitData, $weeks, $patient->activePregnancy);

        $visit = $patient->antenatalVisits()->create($visitData);
        $this->syncFollowUpSchedule($visit);

        return redirect()
            ->route('staff.visits.show', $visit)
            ->with('status', 'Pemeriksaan ANC berhasil disimpan.');
    }

    public function show(AntenatalVisit $visit): View
    {
        $visit->load(['patient', 'pregnancy', 'bidan']);

        return view('staff.visits.show', [
            'visit' => $visit,
            'usiaKehamilan' => $this->calculateVisitWeeks($visit->pregnancy?->hpht, $visit->tanggal_kunjungan),
        ]);
    }

    public function edit(AntenatalVisit $visit): View
    {
        $visit->load(['patient', 'pregnancy']);

        return view('staff.visits.edit', [
            'visit' => $visit,
            'patient' => $visit->patient,
            'activePregnancy' => $visit->pregnancy,
            'usiaKehamilan' => $this->calculateVisitWeeks($visit->pregnancy?->hpht, $visit->tanggal_kunjungan),
        ]);
    }

    public function update(UpdateManagedVisitRequest $request, AntenatalVisit $visit): RedirectResponse
    {
        $data = $request->validated();
        $visit->load('pregnancy');
        $resolvedLayananId = $data['layanan_id'] ?? $visit->layanan_id;
        $weeks = $this->calculateVisitWeeks($visit->pregnancy?->hpht, $data['tanggal_kunjungan']);
        $ppiaData = $this->buildPpiaData($data, $request);

        $visitData = [
            'layanan_id' => $resolvedLayananId,
            'tanggal_kunjungan' => $data['tanggal_kunjungan'],
            'trimester' => $data['trimester'],
            'keluhan_utama' => $data['keluhan_utama'],
            'tekanan_darah' => $this->formatBloodPressure($data),
            'tekanan_darah_sistolik' => $data['tekanan_darah_sistolik'],
            'tekanan_darah_diastolik' => $data['tekanan_darah_diastolik'],
            'berat_badan' => $data['berat_badan'] ?? null,
            'tinggi_badan' => $data['tinggi_badan'] ?? null,
            'lila' => $data['lila'],
            'tinggi_fundus' => $data['tinggi_fundus'] ?? null,
            'djj' => $data['djj'] ?? null,
            'letak_janin' => $data['letak_janin'] ?? null,
            'riwayat_kehamilan_sekarang' => $data['riwayat_obstetri'] ?? null,
            'tanda_bahaya' => $data['riwayat_penyakit_dahulu'] ?? null,
            'catatan_kebidanan' => $data['catatan_kebidanan'] ?? null,
            'tablet_fe' => $data['tablet_fe'] ?? null,
            'usg' => $data['usg'] ?? null,
            'hemoglobin' => $data['hemoglobin'] ?? null,
            'golongan_darah' => $data['golongan_darah'] ?? null,
            'protein_urin' => $data['protein_urin'] ?? null,
            'gula_darah' => $data['gula_darah'] ?? null,
            'ppia' => $this->formatPpiaSummary($ppiaData),
            'ppia_konseling_hiv' => $ppiaData['konseling_hiv'],
            'ppia_tes_hiv' => $ppiaData['tes_hiv'],
            'ppia_hasil_hiv' => $ppiaData['hasil_hiv'],
            'ppia_tanggal_tes' => $ppiaData['tanggal_tes'],
            'ppia_tindak_lanjut' => $ppiaData['tindak_lanjut'],
            'tata_laksana_kasus' => $data['tata_laksana_kasus'] ?? null,
            'tindakan' => $data['tindakan'] ?? null,
            'konseling' => $data['konseling'] ?? null,
            'edukasi_diberikan' => $data['edukasi_diberikan'] ?? null,
            'terapi' => $data['terapi'] ?? null,
            'rencana_tindak_lanjut' => $data['rencana_tindak_lanjut'] ?? null,
            'jadwal_kunjungan_berikutnya' => $data['jadwal_kunjungan_berikutnya'] ?? null,
            'rujukan' => $data['rujukan'] ?? null,
            'catatan_tambahan' => $data['catatan_tambahan'] ?? null,
        ];

        if ($request->has('pelayanan_trimester') || $request->has('hasil_pelayanan_trimester')) {
            $normalizedTrimesterResults = $this->preserveSourcedTrimesterResults(
                $visit->hasil_pelayanan_trimester,
                $this->normalizeTrimesterResults($data['hasil_pelayanan_trimester'] ?? []),
                $data['pelayanan_trimester'] ?? [],
            );

            $visitData['pelayanan_trimester'] = $this->normalizeTrimesterChecklist(
                $this->mergeChecklistWithFilledResults($data['pelayanan_trimester'] ?? [], $normalizedTrimesterResults),
            );
            $visitData['hasil_pelayanan_trimester'] = $normalizedTrimesterResults;
        }

        $visitData = $this->applyAutomatedAssessmentAndSoap($visitData, $weeks, $visit->pregnancy);

        $visit->update($visitData);
        $this->syncFollowUpSchedule($visit->refresh());

        return redirect()
            ->route('staff.visits.show', $visit)
            ->with('status', 'Pemeriksaan ANC berhasil diperbarui.');
    }

    public function updateTrimesterChecklist(Request $request, AntenatalVisit $visit): RedirectResponse
    {
        $checklistItemKeys = array_keys(config('anc.pelayanan_anc_items', []));
        $validTrimesterKeys = array_keys(config('anc.trimester_checklist', []));

        $data = $request->validate([
            'pelayanan_trimester' => ['nullable', 'array'],
            'pelayanan_trimester.*' => ['array'],
            'pelayanan_trimester.*.*' => ['string', Rule::in($checklistItemKeys)],
            'hasil_pelayanan_trimester' => ['nullable', 'array'],
            'hasil_pelayanan_trimester.*' => ['array'],
            'hasil_pelayanan_trimester.*.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $submittedTrimesterKeys = array_keys((array) ($data['pelayanan_trimester'] ?? []));
        $submittedResultTrimesterKeys = array_keys((array) ($data['hasil_pelayanan_trimester'] ?? []));

        abort_if(array_diff($submittedTrimesterKeys, $validTrimesterKeys) !== [], 422, 'Pilihan trimester tidak sesuai.');
        abort_if(array_diff($submittedResultTrimesterKeys, $validTrimesterKeys) !== [], 422, 'Pilihan trimester tidak sesuai.');

        foreach ((array) ($data['hasil_pelayanan_trimester'] ?? []) as $submittedResults) {
            abort_if(array_diff(array_keys((array) $submittedResults), $checklistItemKeys) !== [], 422, 'Pilihan layanan trimester tidak sesuai.');
        }

        $normalizedResults = $this->preserveSourcedTrimesterResults(
            $visit->hasil_pelayanan_trimester,
            $this->normalizeTrimesterResults($data['hasil_pelayanan_trimester'] ?? []),
            $data['pelayanan_trimester'] ?? [],
        );
        $normalizedChecklist = $this->normalizeTrimesterChecklist(
            $this->mergeChecklistWithFilledResults($data['pelayanan_trimester'] ?? [], $normalizedResults),
        );

        $visit->update([
            'pelayanan_trimester' => $normalizedChecklist,
            'hasil_pelayanan_trimester' => $normalizedResults,
        ]);

        return redirect()
            ->to(route('staff.visits.show', $visit).'#checklist-trimester')
            ->with('status', 'Checklist trimester berhasil disimpan.');
    }

    public function print(AntenatalVisit $visit): Response
    {
        return Pdf::loadView('pdf.visit-summary', [
            'visit' => $visit->load(['patient', 'pregnancy', 'bidan']),
        ])->stream('hasil-pemeriksaan-anc-'.$visit->id.'.pdf');
    }

    public function exportPdf(AntenatalVisit $visit): Response
    {
        return Pdf::loadView('pdf.visit-summary', [
            'visit' => $visit->load(['patient', 'pregnancy', 'bidan']),
        ])->download('hasil-pemeriksaan-anc-'.$visit->id.'.pdf');
    }

    protected function calculateVisitWeeks(mixed $hpht, mixed $date): ?int
    {
        if (! $hpht || ! $date) {
            return null;
        }

        $days = Carbon::parse($hpht)->diffInDays(Carbon::parse($date), false);

        if ($days < 0) {
            return null;
        }

        return (int) floor($days / 7);
    }

    protected function formatBloodPressure(array $data): string
    {
        return ((int) $data['tekanan_darah_sistolik']).'/'.((int) $data['tekanan_darah_diastolik']);
    }

    protected function syncFollowUpSchedule(AntenatalVisit $visit): void
    {
        $schedule = Schedule::query()
            ->where('antenatal_visit_id', $visit->id)
            ->first();

        if (! $visit->jadwal_kunjungan_berikutnya) {
            if ($schedule?->status === 'menunggu') {
                $schedule->delete();
            }

            return;
        }

        $schedule ??= new Schedule([
            'antenatal_visit_id' => $visit->id,
            'status' => 'menunggu',
        ]);

        $schedule->fill([
            'patient_id' => $visit->patient_id,
            'bidan_id' => $visit->bidan_id ?: auth()->id(),
            'tanggal_kunjungan' => $visit->jadwal_kunjungan_berikutnya,
            'jam_kunjungan' => $schedule->jam_kunjungan ?: '09:00',
            'keterangan' => 'Jadwal otomatis dari planning kunjungan ANC.',
        ]);

        $schedule->save();
    }

    protected function applyAutomatedAssessmentAndSoap(array $visitData, ?int $weeks, ?Pregnancy $pregnancy = null): array
    {
        $assessmentSource = array_merge($visitData, [
            'gravida' => $pregnancy?->gravida,
            'para' => $pregnancy?->para,
            'abortus' => $pregnancy?->abortus,
            'usia_kehamilan' => $weeks,
        ]);
        $assessment = app(RiskScoringService::class)->automatedAssessmentText($assessmentSource, $pregnancy);

        $visitData['assessment_otomatis'] = $assessment;
        $visitData['diagnosis'] = $assessment;
        $visitData['masalah'] = $weeks !== null ? 'Usia kehamilan '.$weeks.' minggu' : null;

        $planning = app(PlanningGenerationService::class)->generate(array_merge($assessmentSource, $visitData));

        foreach (['tata_laksana_kasus', 'tindakan', 'terapi', 'konseling', 'edukasi_diberikan', 'rencana_tindak_lanjut', 'rujukan'] as $field) {
            if (blank($visitData[$field] ?? null) && filled($planning[$field] ?? null)) {
                $visitData[$field] = $planning[$field];
            }
        }

        $soap = app(SoapGenerationService::class)->generate($visitData);

        foreach ($soap as $field => $value) {
            $visitData[$field] = $value;
        }

        return $visitData;
    }

    protected function buildPpiaData(array $data, Request $request): array
    {
        return [
            'konseling_hiv' => $request->boolean('ppia_konseling_hiv'),
            'tes_hiv' => $request->boolean('ppia_tes_hiv'),
            'hasil_hiv' => $data['ppia_hasil_hiv'] ?? null,
            'tanggal_tes' => $data['ppia_tanggal_tes'] ?? null,
            'tindak_lanjut' => trim((string) ($data['ppia_tindak_lanjut'] ?? '')) ?: null,
        ];
    }

    protected function formatPpiaSummary(array $ppiaData): ?string
    {
        $hasPpiaData = $ppiaData['konseling_hiv']
            || $ppiaData['tes_hiv']
            || filled($ppiaData['hasil_hiv'])
            || filled($ppiaData['tanggal_tes'])
            || filled($ppiaData['tindak_lanjut']);

        if (! $hasPpiaData) {
            return null;
        }

        $lines = [
            'Konseling HIV: '.($ppiaData['konseling_hiv'] ? 'Sudah' : 'Belum'),
            'Tes HIV: '.($ppiaData['tes_hiv'] ? 'Dilakukan' : 'Belum dilakukan'),
        ];

        if (filled($ppiaData['hasil_hiv'])) {
            $lines[] = 'Hasil HIV: '.$this->formatPpiaHasilHiv($ppiaData['hasil_hiv']);
        }

        if (filled($ppiaData['tanggal_tes'])) {
            $lines[] = 'Tanggal tes: '.Carbon::parse($ppiaData['tanggal_tes'])->format('d-m-Y');
        }

        if (filled($ppiaData['tindak_lanjut'])) {
            $lines[] = 'Tindak lanjut: '.$ppiaData['tindak_lanjut'];
        }

        return implode(PHP_EOL, $lines);
    }

    protected function formatPpiaHasilHiv(?string $value): string
    {
        return config("anc.ppia_hasil_hiv_options.{$value}", '-');
    }

    protected function normalizeTrimesterChecklist(array $submittedChecklist): ?array
    {
        $trimesterChecklist = config('anc.trimester_checklist', []);
        $normalized = [];

        foreach ($trimesterChecklist as $trimesterKey => $trimester) {
            $validItems = array_keys($trimester['items'] ?? []);
            $submittedItems = (array) ($submittedChecklist[$trimesterKey] ?? []);

            $normalized[$trimesterKey] = array_values(array_unique(array_intersect($submittedItems, $validItems)));
        }

        $hasSelectedItem = collect($normalized)->contains(fn (array $items): bool => $items !== []);

        return $hasSelectedItem ? $normalized : null;
    }

    protected function normalizeTrimesterResults(array $submittedResults): ?array
    {
        $trimesterChecklist = config('anc.trimester_checklist', []);
        $normalized = [];

        foreach ($trimesterChecklist as $trimesterKey => $trimester) {
            $validItems = array_keys($trimester['items'] ?? []);
            $submittedItems = (array) ($submittedResults[$trimesterKey] ?? []);

            foreach ($validItems as $itemKey) {
                $value = trim((string) ($submittedItems[$itemKey] ?? ''));

                if ($value !== '') {
                    $normalized[$trimesterKey][$itemKey] = $value;
                }
            }
        }

        return $normalized !== [] ? $normalized : null;
    }

    protected function mergeChecklistWithFilledResults(array $submittedChecklist, ?array $normalizedResults): array
    {
        foreach (($normalizedResults ?? []) as $trimesterKey => $results) {
            $submittedChecklist[$trimesterKey] = array_values(array_unique(array_merge(
                (array) ($submittedChecklist[$trimesterKey] ?? []),
                array_keys($results),
            )));
        }

        return $submittedChecklist;
    }

    protected function preserveSourcedTrimesterResults(?array $existingResults, ?array $normalizedResults, array $submittedChecklist): ?array
    {
        $sourceItemKeys = array_keys(config('anc.pelayanan_anc_result_sources', []));
        $merged = $normalizedResults ?? [];

        foreach (($existingResults ?? []) as $trimesterKey => $results) {
            $selectedItems = (array) ($submittedChecklist[$trimesterKey] ?? []);

            foreach ((array) $results as $itemKey => $value) {
                if (
                    in_array($itemKey, $sourceItemKeys, true) &&
                    in_array($itemKey, $selectedItems, true) &&
                    trim((string) $value) !== ''
                ) {
                    $merged[$trimesterKey][$itemKey] = $value;
                }
            }
        }

        return $merged !== [] ? $merged : null;
    }
}
