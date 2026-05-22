<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientProfileController extends Controller
{
    private const PHOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function show(): View
    {
        return view('patient.profile.show', [
            'patient' => auth('patient')->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $patient = auth('patient')->user();

        abort_if(! $patient, 404);

        $isAjax = $request->expectsJson();
        $presenceRule = $isAjax ? ['sometimes'] : ['required'];

        // Normalize identity numbers so users can paste values with spaces/dashes safely.
        $request->merge([
            'nik' => preg_replace('/\D+/', '', (string) $request->input('nik', '')),
            'nomor_kk' => preg_replace('/\D+/', '', (string) $request->input('nomor_kk', '')),
            'no_hp' => preg_replace('/\D+/', '', (string) $request->input('no_hp', '')),
            'no_hp_suami' => preg_replace('/\D+/', '', (string) $request->input('no_hp_suami', '')),
        ]);

        $data = $request->validate(
            [
                'nama_lengkap' => array_merge($presenceRule, ['string', 'max:255']),
                'nik' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'digits:16', Rule::unique('pasien', 'nik')->ignore($patient)]),
                'nomor_kk' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'digits:16']),
                'tempat_lahir' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:100']),
                'tanggal_lahir' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'date', 'before:today']),
                'alamat' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string']),
                'no_hp' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:30']),
                'golongan_darah' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', Rule::in(['A', 'B', 'AB', 'O'])]),
                'pendidikan' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:100']),
                'pekerjaan' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:100']),
                'status_pernikahan' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:50']),
                'nama_suami' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:255']),
                'no_hp_suami' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:30']),
                'tempat_lahir_suami' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:100']),
                'tanggal_lahir_suami' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'date', 'before:today']),
                'pendidikan_suami' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:100']),
                'pekerjaan_suami' => array_merge($isAjax ? ['sometimes'] : ['nullable'], ['nullable', 'string', 'max:100']),
            ],
            [
                'nik.digits' => 'NIK harus tepat 16 digit angka.',
                'nik.unique' => 'NIK sudah digunakan oleh pasien lain.',
                'nomor_kk.digits' => 'Nomor KK harus tepat 16 digit angka.',
                'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
                'tanggal_lahir_suami.before' => 'Tanggal lahir suami harus sebelum hari ini.',
            ]
        );

        foreach ([
            'nama_lengkap',
            'nik',
            'nomor_kk',
            'tempat_lahir',
            'alamat',
            'no_hp',
            'golongan_darah',
            'pendidikan',
            'pekerjaan',
            'status_pernikahan',
            'nama_suami',
            'no_hp_suami',
            'tempat_lahir_suami',
            'pendidikan_suami',
            'pekerjaan_suami',
        ] as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $value = is_string($data[$field]) ? trim($data[$field]) : $data[$field];
            $data[$field] = $value === '' ? null : $value;
        }

        if (array_key_exists('tanggal_lahir', $data)) {
            $data['umur'] = filled($data['tanggal_lahir'] ?? null)
                ? Carbon::parse($data['tanggal_lahir'])->age
                : null;
        }

        $patient->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Data pasien berhasil diperbarui.',
            ]);
        }

        return redirect()
            ->route('patient.profile.show')
            ->with('status', 'Data pasien berhasil diperbarui.');
    }

    public function updatePhoto(Request $request): RedirectResponse|JsonResponse
    {
        $patient = auth('patient')->user();
        abort_if(! $patient, 404);

        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photo = $validated['photo'];
        try {
            $rawContent = file_get_contents($photo->getRealPath());
            if ($rawContent === false) {
                throw new \RuntimeException('Gagal membaca file upload.');
            }
            $mime = $photo->getMimeType() ?: 'image/jpeg';
            $base64 = base64_encode($rawContent);
            $dataUri = 'data:'.$mime.';base64,'.$base64;

            $extension = strtolower($photo->extension() ?: $photo->guessExtension() ?: 'jpg');
            $filename = 'profile-'.$patient->id.'.'.$extension;

            $patient->forceFill([
                'foto_profil' => $filename,
                'foto_profil_data' => $dataUri,
            ])->saveQuietly();
        } catch (\Throwable $exception) {
            Log::error('Gagal simpan foto profil pasien', [
                'patient_id' => $patient->id,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Foto gagal disimpan. Silakan coba lagi.',
            ], 422);
        }

        $photoUrl = route('patient.profile.photo.show', ['v' => time()]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Foto profil berhasil diperbarui.',
                'photo_url' => $photoUrl,
            ]);
        }

        return redirect()
            ->route('patient.profile.show')
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function showPhoto(Request $request): Response
    {
        $patient = auth('patient')->user();
        abort_if(! $patient, 404);

        $filename = trim((string) ($patient->foto_profil ?? ''));
        $dataUri = (string) ($patient->foto_profil_data ?? '');
        if ($filename === '' || $dataUri === '') {
            abort(404);
        }
        if (! preg_match('/^data:(image\\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $dataUri, $matches)) {
            abort(404);
        }
        $mime = $matches[1] ?: 'image/jpeg';
        $content = base64_decode($matches[2], true);
        if ($content === false) {
            abort(404);
        }

        return response($content, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=60',
        ]);
    }
}
