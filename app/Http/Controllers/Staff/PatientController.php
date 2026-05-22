<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreManagedPatientRequest;
use App\Http\Requests\Staff\UpdateManagedPatientRequest;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Services\GestationalAgeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $showAll = $request->query('show') === 'all';
        $hasFilters = $search !== ''
            || $request->filled('status')
            || $request->query('kehamilan') === 'aktif';
        $isPreviewList = ! $showAll && ! $hasFilters;

        $patientQuery = Patient::query()
            ->with(['activePregnancy', 'latestVisit'])
            ->when($search !== '', function ($query) use ($search): void {
                $query
                    ->where(function ($builder) use ($search): void {
                        $builder
                            ->where('no_rekam_medis', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('alamat', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->query('kehamilan') === 'aktif', fn ($query) => $query->whereHas('activePregnancy'))
            ->latest();

        if ($isPreviewList) {
            $previewPatients = $patientQuery->limit(1)->get();

            $patients = new LengthAwarePaginator(
                $previewPatients,
                $previewPatients->count(),
                1,
                1,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ],
            );
        } else {
            $patients = $patientQuery
                ->paginate(10)
                ->withQueryString();
        }

        return view('staff.patients.index', [
            'patients' => $patients,
            'filters' => $request->only(['q', 'status', 'show', 'kehamilan']),
            'shouldShowPatients' => true,
            'isPreviewList' => $isPreviewList,
        ]);
    }

    public function create(GestationalAgeService $gestationalAgeService): View
    {
        return view('staff.patients.create', [
            'patient' => new Patient(),
            'pregnancy' => new Pregnancy(),
            'derived' => $this->pregnancyDerivedState(null, $gestationalAgeService),
        ]);
    }

    public function store(StoreManagedPatientRequest $request, GestationalAgeService $gestationalAgeService): RedirectResponse
    {
        $data = $request->validated();

        $patient = DB::transaction(function () use ($data, $gestationalAgeService): Patient {
            $patient = Patient::query()->create([
                'nama_lengkap' => $data['nama_lengkap'],
                'nik' => $data['nik'],
                'tempat_lahir' => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'umur' => Carbon::parse($data['tanggal_lahir'])->age,
                'alamat' => $data['alamat'],
                'no_hp' => $data['no_hp'],
                'pendidikan' => $data['pendidikan'] ?? null,
                'pekerjaan' => $data['pekerjaan'] ?? null,
                'nama_suami' => $data['nama_suami'] ?? null,
                'no_hp_suami' => $data['no_hp_suami'] ?? null,
                'tempat_lahir_suami' => $data['tempat_lahir_suami'] ?? null,
                'tanggal_lahir_suami' => $data['tanggal_lahir_suami'] ?? null,
                'pendidikan_suami' => $data['pendidikan_suami'] ?? null,
                'pekerjaan_suami' => $data['pekerjaan_suami'] ?? null,
                'golongan_darah' => $data['golongan_darah'] ?? null,
                'status' => $data['status'],
            ]);

            $patient->pregnancies()->create($this->pregnancyPayload($data, $gestationalAgeService));

            return $patient;
        });

        return redirect()
            ->route('staff.patients.show', $patient)
            ->with('status', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Patient $patient, GestationalAgeService $gestationalAgeService): View
    {
        $patient->load([
            'pregnancies' => fn ($query) => $query->latest(),
            'activePregnancy',
            'latestVisit',
            'antenatalVisits' => fn ($query) => $query->with('bidan')->latest('tanggal_kunjungan'),
        ]);

        return view('staff.patients.show', [
            'patient' => $patient,
            'activePregnancy' => $patient->activePregnancy ?? $patient->pregnancies->first(),
            'latestVisit' => $patient->latestVisit,
            'visits' => $patient->antenatalVisits->take(8),
            'derived' => $this->pregnancyDerivedState($patient->activePregnancy ?? $patient->pregnancies->first(), $gestationalAgeService),
        ]);
    }

    public function edit(Patient $patient, GestationalAgeService $gestationalAgeService): View
    {
        $patient->load('activePregnancy');

        return view('staff.patients.edit', [
            'patient' => $patient,
            'pregnancy' => $patient->activePregnancy ?? $patient->pregnancies()->latest()->first() ?? new Pregnancy(),
            'derived' => $this->pregnancyDerivedState($patient->activePregnancy ?? $patient->pregnancies()->latest()->first(), $gestationalAgeService),
        ]);
    }

    public function update(UpdateManagedPatientRequest $request, Patient $patient, GestationalAgeService $gestationalAgeService): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $patient, $gestationalAgeService): void {
            $patient->update([
                'nama_lengkap' => $data['nama_lengkap'],
                'nik' => $data['nik'],
                'tempat_lahir' => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'umur' => Carbon::parse($data['tanggal_lahir'])->age,
                'alamat' => $data['alamat'],
                'no_hp' => $data['no_hp'],
                'pendidikan' => $data['pendidikan'] ?? null,
                'pekerjaan' => $data['pekerjaan'] ?? null,
                'nama_suami' => $data['nama_suami'] ?? null,
                'no_hp_suami' => $data['no_hp_suami'] ?? null,
                'tempat_lahir_suami' => $data['tempat_lahir_suami'] ?? null,
                'tanggal_lahir_suami' => $data['tanggal_lahir_suami'] ?? null,
                'pendidikan_suami' => $data['pendidikan_suami'] ?? null,
                'pekerjaan_suami' => $data['pekerjaan_suami'] ?? null,
                'golongan_darah' => $data['golongan_darah'] ?? null,
                'status' => $data['status'],
            ]);

            $pregnancy = $patient->activePregnancy ?? $patient->pregnancies()->latest()->first();

            if ($pregnancy) {
                $pregnancy->update($this->pregnancyPayload($data, $gestationalAgeService));
            } else {
                $patient->pregnancies()->create($this->pregnancyPayload($data, $gestationalAgeService));
            }
        });

        return redirect()
            ->route('staff.patients.show', $patient)
            ->with('status', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        if ($patient->antenatalVisits()->exists()) {
            $patient->update(['status' => 'nonaktif']);
            $patient->pregnancies()->where('status_kehamilan', 'aktif')->update(['status_kehamilan' => 'selesai']);

            return redirect()
                ->route('staff.patients.index')
                ->with('status', 'Pasien dinonaktifkan karena sudah memiliki riwayat layanan.');
        }

        $patient->delete();

        return redirect()
            ->route('staff.patients.index')
            ->with('status', 'Data pasien berhasil dihapus.');
    }

    protected function pregnancyPayload(array $data, GestationalAgeService $gestationalAgeService): array
    {
        $hpl = $gestationalAgeService->calculateHpl($data['hpht']);

        return [
            'bidan_id' => auth()->id(),
            'gravida' => $data['gravida'],
            'para' => $data['para'],
            'abortus' => $data['abortus'],
            'hpht' => $data['hpht'],
            'hpl' => $hpl?->toDateString(),
            'riwayat_obstetri' => $data['riwayat_obstetri'] ?? null,
            'riwayat_penyakit_dahulu' => $data['riwayat_penyakit_dahulu'] ?? null,
            'status_kehamilan' => $data['status'] === 'aktif' ? 'aktif' : 'selesai',
        ];
    }

    protected function pregnancyDerivedState(?Pregnancy $pregnancy, GestationalAgeService $gestationalAgeService): array
    {
        $hpht = $pregnancy?->hpht;

        return [
            'hpl' => $hpht ? $gestationalAgeService->calculateHpl($hpht)?->translatedFormat('d M Y') : '-',
            'usia_kehamilan' => $hpht ? $gestationalAgeService->calculateWeeksFromHpht($hpht) : null,
        ];
    }
}
