<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private const EDITABLE_SETTINGS = [
        'security' => ['password', 'logout_devices', 'otp_login'],
        'facility' => ['facility_name', 'address', 'logo', 'contact'],
        'notifications' => ['anc_reminder', 'high_risk_alert', 'daily_summary', 'whatsapp'],
        'appearance' => ['theme_color', 'display_mode', 'font_size', 'sidebar'],
    ];

    public function profile(): View
    {
        return $this->show('profile');
    }

    public function security(): View
    {
        return $this->show('security');
    }

    public function facility(): View
    {
        return $this->show('facility');
    }

    public function notifications(): View
    {
        return $this->show('notifications');
    }

    public function appearance(): View
    {
        return $this->show('appearance');
    }

    public function updateProfile(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $field = (string) $request->input('field');

        abort_unless(in_array($field, ['name', 'username', 'no_hp', 'email'], true), 422);

        $rules = match ($field) {
            'name' => ['value' => ['required', 'string', 'max:255']],
            'username' => ['value' => ['nullable', 'string', 'max:255', Rule::unique('public.bidan', 'username')->ignore($user->id)]],
            'no_hp' => ['value' => ['nullable', 'string', 'max:30', Rule::unique('public.bidan', 'no_hp')->ignore($user->id)]],
            'email' => ['value' => ['required', 'email', 'max:255', Rule::unique('public.bidan', 'email')->ignore($user->id)]],
        };

        $validated = $request->validate([
            'field' => ['required', Rule::in(['name', 'username', 'no_hp', 'email'])],
            ...$rules,
        ]);

        $value = trim((string) $validated['value']);

        $user->forceFill([
            $field => $value !== '' ? $value : null,
        ])->save();

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Profil berhasil diperbarui.',
                'field' => $field,
                'value' => $user->{$field} ?? '-',
            ]);
        }

        return redirect()
            ->route('staff.settings.profile')
            ->with('status', 'Profil berhasil diperbarui.')
            ->with('settings_detail_section', 'profile');
    }

    public function updateProfilePhoto(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $photo = $validated['photo'];

        try {
            $rawContent = file_get_contents($photo->getRealPath());
            if ($rawContent === false) {
                throw new \RuntimeException('Gagal membaca file upload.');
            }

            $mime = $photo->getMimeType() ?: 'image/jpeg';
            $extension = strtolower($photo->extension() ?: $photo->guessExtension() ?: 'jpg');
            $filename = 'profile-'.$user->id.'.'.$extension;
            $dataUri = 'data:'.$mime.';base64,'.base64_encode($rawContent);

            $user->forceFill([
                'foto_profil' => $filename,
                'foto_profil_data' => $dataUri,
            ])->save();
        } catch (\Throwable $exception) {
            Log::error('Gagal simpan foto profil bidan', [
                'user_id' => $user?->id,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Foto gagal disimpan. Silakan coba lagi.',
            ], 422);
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Foto profil berhasil diperbarui.',
                'avatar_url' => $dataUri,
            ]);
        }

        return redirect()
            ->route('staff.settings.profile')
            ->with('status', 'Foto profil berhasil diperbarui.')
            ->with('settings_detail_section', 'profile');
    }

    public function updateItem(Request $request): RedirectResponse|JsonResponse
    {
        $section = (string) $request->input('section');
        $key = (string) $request->input('key');

        abort_unless(array_key_exists($section, self::EDITABLE_SETTINGS), 422);
        abort_unless(in_array($key, self::EDITABLE_SETTINGS[$section], true), 422);

        $validated = $request->validate([
            'section' => ['required', Rule::in(array_keys(self::EDITABLE_SETTINGS))],
            'key' => ['required', Rule::in(self::EDITABLE_SETTINGS[$section])],
            'value' => ['nullable', 'string', 'max:1000'],
        ]);

        $settings = $this->allStoredSettings();
        $userId = (string) $request->user()->id;
        $value = trim((string) ($validated['value'] ?? ''));

        $settings[$userId][$section][$key] = $value !== '' ? $value : '-';
        $this->saveStoredSettings($settings);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pengaturan berhasil diperbarui.',
                'section' => $section,
                'key' => $key,
                'value' => $settings[$userId][$section][$key],
            ]);
        }

        return redirect()
            ->route('staff.settings.'.$section)
            ->with('status', 'Pengaturan berhasil diperbarui.')
            ->with('settings_detail_section', $section);
    }

    private function show(string $activeSection): View
    {
        $sections = [
            'profile' => [
                'title' => 'Profil Saya',
                'description' => 'Data akun bidan yang sedang digunakan.',
            ],
            'security' => [
                'title' => 'Keamanan',
                'description' => 'Pengaturan sandi dan akses akun.',
            ],
            'facility' => [
                'title' => 'Fasilitas Kesehatan',
                'description' => 'Identitas fasilitas layanan.',
            ],
            'notifications' => [
                'title' => 'Notifikasi',
                'description' => 'Preferensi pemberitahuan layanan.',
            ],
            'appearance' => [
                'title' => 'Tampilan',
                'description' => 'Preferensi tampilan aplikasi.',
            ],
        ];

        return view('staff.settings.show', [
            'activeSection' => $activeSection,
            'section' => $sections[$activeSection],
            'sections' => $sections,
            'storedSettings' => $this->storedSettings((string) auth()->id()),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function allStoredSettings(): array
    {
        $path = $this->settingsPath();

        if (! File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array<string, mixed>
     */
    private function storedSettings(string $userId): array
    {
        $settings = $this->allStoredSettings();
        $userSettings = $settings[$userId] ?? [];

        return is_array($userSettings) ? $userSettings : [];
    }

    /**
     * @param array<string, mixed> $settings
     */
    private function saveStoredSettings(array $settings): void
    {
        $path = $this->settingsPath();

        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function settingsPath(): string
    {
        return storage_path('app/private/staff-settings.json');
    }
}
