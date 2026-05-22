<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Models\AntenatalVisit;
use App\Models\InternalNotification;
use App\Models\MidwifeServiceRegistration;
use App\Models\User;
use App\Services\GlobalDataVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientVisitController extends Controller
{
    public function __construct(
        private readonly GlobalDataVersionService $globalDataVersionService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->string('q'));
        $sort = (string) $request->string('sort', 'default');
        if (! in_array($sort, ['default', 'nearest', 'popular'], true)) {
            $sort = 'default';
        }

        $isSoftNavigation = $request->header('X-Soft-Navigation') === '1';

        if (! $isSoftNavigation && ($request->expectsJson() || $request->ajax())) {
            $since = trim((string) $request->string('since', ''));
            $mode = (string) $request->string('mode', 'list');

            $version = $this->midwifeVersion();
            $ifVersion = trim((string) $request->string('if_version', ''));

            if (
                $mode === 'list'
                && $ifVersion !== ''
                && $ifVersion === $version['version']
                && $search === ''
                && $sort === 'default'
            ) {
                return response()->json([
                    'unchanged' => true,
                    'midwives' => [],
                    'version' => $version['version'],
                    'total' => $version['total'],
                    'latest_updated_at' => $version['latest_updated_at'],
                ]);
            }

            $useDelta = $mode === 'delta' && $search === '' && $sort === 'default' && $since !== '';
            $midwives = $this->queryMidwives($search, $sort, $since, $useDelta);

            return response()->json([
                'unchanged' => false,
                'midwives' => $midwives,
                'version' => $version['version'],
                'total' => $version['total'],
                'latest_updated_at' => $version['latest_updated_at'],
                'mode' => $useDelta ? 'delta' : 'list',
            ]);
        }

        $midwives = $this->queryMidwives($search, $sort);

        return view('patient.visits.index', [
            'midwives' => $midwives,
            'search' => $search,
            'sort' => $sort,
            'lazyInitial' => false,
        ]);
    }

    public function version(): JsonResponse
    {
        return response()->json($this->midwifeVersion());
    }

    private function queryMidwives(string $search, string $sort, string $since = '', bool $deltaOnly = false)
    {
        $patient = auth('patient')->user();
        $facilitySettings = $this->staffFacilitySettings();

        $query = User::query()
            ->midwives()
            ->select(['id', 'name', 'email', 'no_hp', 'updated_at'])
            ->withCount('antenatalVisits')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when($deltaOnly, function ($query) use ($since) {
                try {
                    $sinceAt = Carbon::parse($since);
                    $query->where('updated_at', '>', $sinceAt);
                } catch (\Throwable) {
                    // Ignore invalid since value and continue with regular list query.
                }
            })
            ->orderBy('name')
            ->limit($deltaOnly ? 100 : 30);

        $midwives = $query
            ->get()
            ->map(function (User $midwife) use ($facilitySettings, $patient) {
                $settings = $facilitySettings[(string) $midwife->id]['facility'] ?? [];
                $address = trim((string) ($settings['address'] ?? ''));
                $address = $address !== '' && $address !== '-' ? $address : 'Alamat praktik belum ditambahkan';

                $visits = (int) ($midwife->antenatal_visits_count ?? 0);
                $reviews = $visits;
                $rating = $reviews > 0 ? min(5, round(3.8 + min(1.2, $reviews / 120), 1)) : 0.0;
                $distanceKm = $this->estimateDistanceKm((string) ($patient->alamat ?? ''), $address, $midwife->id);

                return [
                    'id' => $midwife->id,
                    'name' => $midwife->name,
                    'email' => $midwife->email,
                    'no_hp' => $midwife->no_hp,
                    'avatar_url' => $this->resolveMidwifeAvatarUrl($midwife->id),
                    'address' => $address,
                    'rating' => round($rating, 1),
                    'reviews' => $reviews,
                    'distance_km' => $distanceKm,
                    'distance' => $distanceKm === null ? 'Jarak belum tersedia' : number_format($distanceKm, 1, ',', '.').' km dari lokasi Anda',
                    'updated_at' => $midwife->updated_at?->toISOString(),
                ];
            })
            ->values();

        if ($sort === 'nearest') {
            $midwives = $midwives
                ->sortBy(fn (array $item) => $item['distance_km'] ?? 9999)
                ->values();
        } elseif ($sort === 'popular') {
            $midwives = $midwives
                ->sortByDesc(fn (array $item) => $item['reviews'] ?? 0)
                ->values();
        }

        return $midwives;
    }

    private function midwifeVersion(): array
    {
        return $this->globalDataVersionService->getMidwifeSummary();
    }

    /**
     * @return array<string, mixed>
     */
    private function staffFacilitySettings(): array
    {
        $path = storage_path('app/private/staff-settings.json');

        if (! File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function estimateDistanceKm(string $patientAddress, string $facilityAddress, string $seed): ?float
    {
        if ($facilityAddress === '' || $facilityAddress === 'Alamat praktik belum ditambahkan') {
            return null;
        }

        $base = (crc32(strtolower($patientAddress.'|'.$facilityAddress.'|'.$seed)) % 180) / 10;
        $km = 0.8 + $base;

        return round($km, 1);
    }

    private function resolveMidwifeAvatarUrl(string $midwifeId): string
    {
        $midwife = \App\Models\User::query()
            ->select(['id', 'foto_profil_data'])
            ->find($midwifeId);
        if ($midwife && filled($midwife->foto_profil_data ?? null)) {
            return (string) $midwife->foto_profil_data;
        }

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $candidateAvatarPath = public_path('assets/img/bidan/profile-'.$midwifeId.'.'.$extension);
            if (File::exists($candidateAvatarPath)) {
                return asset('assets/img/bidan/'.basename($candidateAvatarPath));
            }
        }

        return asset('assets/img/logo.png');
    }

    public function show(AntenatalVisit $visit): View
    {
        abort_unless($visit->patient_id === auth('patient')->id(), 403);

        return view('patient.visits.show', [
            'visit' => $visit->load('bidan', 'pregnancy'),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $patient = auth('patient')->user();

        $data = $request->validate([
            'midwife_id' => ['required', 'uuid', Rule::exists('bidan', 'id')->where(fn ($query) => $query->where('role', 'bidan'))],
            'service_code' => ['nullable', 'string', Rule::in(['ANC', 'INC', 'PNC', 'BBL', 'KB', 'HML', 'SKR'])],
            'visit_type' => ['nullable', 'string', 'max:50'],
            'complaint' => ['nullable', 'string', 'max:1000'],
            'visit_date' => ['nullable', 'date'],
            'visit_day' => ['nullable', 'string', 'max:20'],
            'visit_time' => ['nullable', 'string', 'max:30'],
            'client_timezone' => ['nullable', 'string', 'max:100'],
            'additional_note' => ['nullable', 'string', 'max:1000'],
            'symptoms' => ['nullable', 'array'],
            'symptoms.*' => ['nullable', 'string', 'max:100'],
        ]);

        $serviceCode = strtoupper((string) ($data['service_code'] ?? 'ANC'));
        $visitType = trim((string) ($data['visit_type'] ?? ''));
        $complaint = trim((string) ($data['complaint'] ?? ''));
        $visitDate = $data['visit_date'] ?? null;
        $visitDay = trim((string) ($data['visit_day'] ?? ''));
        $visitTime = trim((string) ($data['visit_time'] ?? ''));
        $clientTimezoneRaw = trim((string) ($data['client_timezone'] ?? ''));
        $clientTimezone = in_array($clientTimezoneRaw, timezone_identifiers_list(), true)
            ? $clientTimezoneRaw
            : config('app.timezone', 'UTC');
        $resolvedVisitDay = $visitDate
            ? ucfirst(Carbon::parse($visitDate, $clientTimezone)->locale('id')->dayName)
            : ($visitDay !== '' ? $visitDay : null);
        $additionalNote = trim((string) ($data['additional_note'] ?? ''));
        $symptoms = collect($data['symptoms'] ?? [])
            ->map(fn ($item) => trim((string) $item))
            ->filter(fn ($item) => $item !== '')
            ->values()
            ->all();

        $midwifeId = (string) $data['midwife_id'];
        User::query()->findOrFail($midwifeId);
        $activePregnancyId = $patient->activePregnancy?->id;

        $registration = DB::transaction(function () use (
            $patient,
            $midwifeId,
            $activePregnancyId,
            $serviceCode,
            $visitType,
            $complaint,
            $visitDate,
            $resolvedVisitDay,
            $visitTime,
            $clientTimezone,
            $additionalNote,
            $symptoms
        ): MidwifeServiceRegistration {
            $registration = MidwifeServiceRegistration::query()->updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'midwife_id' => $midwifeId,
                    'service_code' => $serviceCode,
                ],
                [
                    'status' => 'pending',
                    'pregnancy_id' => $activePregnancyId,
                    'registered_at' => now(),
                    'visit_type' => $visitType !== '' ? $visitType : null,
                    'jenis_kunjungan' => $visitType !== '' ? $visitType : null,
                    'complaint' => $complaint !== '' ? $complaint : null,
                    'keluhan' => $complaint !== '' ? $complaint : null,
                    'visit_date' => $visitDate,
                    'visit_day' => $resolvedVisitDay,
                    'visit_time' => $visitTime !== '' ? $visitTime : null,
                    'additional_note' => $additionalNote !== '' ? $additionalNote : null,
                    'symptoms' => $symptoms,
                ],
            );

            $whenParts = array_filter([
                $visitDate ? \Illuminate\Support\Carbon::parse($visitDate, $clientTimezone)->locale('id')->translatedFormat('d M Y') : null,
                $resolvedVisitDay,
                $visitTime !== '' ? $visitTime : null,
            ]);
            $whenText = $whenParts !== [] ? implode(' | ', $whenParts) : '-';
            $complaintText = $complaint !== '' ? $complaint : '-';
            $noteText = $additionalNote !== '' ? $additionalNote : '-';

            $message = sprintf(
                "Pasien %s mendaftar untuk dilakukan pelayanan.\nKeluhan: %s\nJadwal: %s\nCatatan: %s",
                $patient->nama_lengkap ?? 'Pasien',
                $complaintText,
                $whenText,
                $noteText
            );

            InternalNotification::query()->create([
                'user_id' => $midwifeId,
                'title' => 'Pendaftaran layanan baru',
                'message' => $message,
                'type' => 'info',
                'is_read' => false,
                'related_type' => MidwifeServiceRegistration::class,
                'related_id' => $registration->id,
            ]);

            return $registration;
        });

        return response()->json([
            'ok' => true,
            'message' => 'Pendaftaran layanan berhasil dikirim.',
            'registration_id' => $registration->id,
        ]);
    }
}
