<?php

namespace App\Http\Controllers;

use App\Mail\BidanRegistrationSubmittedMail;
use App\Mail\PatientGoogleRegistrationMail;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->boolean('force_guest')) {
            $request->session()->regenerateToken();

            return view('auth.login');
        }

        if (Auth::guard('patient')->check()) {
            return redirect()->route('patient.dashboard');
        }

        if (Auth::guard('admin_web')->check()) {
            return redirect()->route('administrator');
        }

        if (Auth::guard('web')->check()) {
            /** @var \App\Models\User|null $user */
            $user = Auth::guard('web')->user();

            if ($user?->isStaff()) {
                return redirect()->route('bidan.dashboard');
            }
        }

        return view('auth.login');
    }

    public function adminLogin(): View|RedirectResponse
    {
        $this->ensureDefaultAdministratorExists();

        $currentUser = Auth::guard('admin_web')->user();

        if (! $currentUser) {
            $webUser = Auth::guard('web')->user();

            if ($webUser && $webUser->isStaff()) {
                Auth::guard('admin_web')->login($webUser, true);
                $currentUser = Auth::guard('admin_web')->user();
            }
        }

        if (! $currentUser) {
            return view('auth.admin-login');
        }

        if (! $currentUser->isStaff()) {
            Auth::guard('admin_web')->logout();

            return redirect()->route('login')->withErrors([
                'identifier' => 'Halaman administrator hanya untuk staff.',
            ]);
        }

        $users = User::query()
            ->whereIn('role', ['superadmin', 'admin', 'bidan'])
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'users_page');

        $patients = Patient::query()
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'patients_page');

        return view('auth.administrator', compact('users', 'patients', 'currentUser'));
    }

    public function adminDeleteUser(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $adminUser = Auth::guard('admin_web')->user();

        if (! $adminUser?->isStaff()) {
            abort(403);
        }

        if ($adminUser->is($user)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun yang sedang dipakai login tidak bisa dihapus.',
                ], 422);
            }

            return back()->withErrors([
                'administrator' => 'Akun yang sedang dipakai login tidak bisa dihapus.',
            ]);
        }

        DB::transaction(function () use ($user): void {
            $user->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data user berhasil dihapus.',
            ]);
        }

        return back()->with('status', 'Data user berhasil dihapus.');
    }

    public function adminDeletePatient(Request $request, Patient $patient): RedirectResponse|JsonResponse
    {
        if (! Auth::guard('admin_web')->user()?->isStaff()) {
            abort(403);
        }

        $patient->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data pasien berhasil dihapus.',
            ]);
        }

        return back()->with('status', 'Data pasien berhasil dihapus.');
    }

    public function adminUserStatuses(Request $request): JsonResponse
    {
        if (! Auth::guard('admin_web')->user()?->isStaff()) {
            abort(403);
        }

        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(static fn (string $id): int => (int) trim($id))
            ->filter(static fn (int $id): bool => $id > 0)
            ->unique()
            ->take(100)
            ->values();

        if ($ids->isEmpty()) {
            return response()->json(['users' => []]);
        }

        $users = User::query()
            ->whereIn('id', $ids)
            ->get(['id', 'email_verified_at'])
            ->map(static fn (User $user): array => [
                'id' => $user->id,
                'is_verified' => (bool) $user->email_verified_at,
                'status_label' => $user->email_verified_at ? 'Aktif' : 'Menunggu Verifikasi',
            ])
            ->values();

        return response()->json(['users' => $users]);
    }

    public function adminUsersSnapshot(Request $request): JsonResponse
    {
        if (! Auth::guard('admin_web')->user()?->isStaff()) {
            abort(403);
        }

        $users = User::query()
            ->whereIn('role', ['superadmin', 'admin', 'bidan'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['id', 'name', 'username', 'email', 'role', 'email_verified_at'])
            ->map(function (User $user): array {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username ?: '-',
                    'email' => $user->email,
                    'role_label' => $user->roleLabel(),
                    'is_verified' => (bool) $user->email_verified_at,
                    'status_label' => $user->email_verified_at ? 'Aktif' : 'Menunggu Verifikasi',
                    'delete_url' => route('administrator.users.destroy', $user),
                ];
            })
            ->values();

        return response()->json(['users' => $users]);
    }

    public function adminLogout(Request $request): RedirectResponse
    {
        Auth::guard('admin_web')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('administrator');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $wantsJson = $request->expectsJson() || $request->ajax();
        $role = $request->validate([
            'role' => ['required', 'in:staff,pasien'],
        ])['role'];

        try {
            if ($role === 'pasien') {
                $credentials = $request->validate([
                    'role' => ['required', 'in:staff,pasien'],
                    'email' => ['required', 'email'],
                    'password' => ['required', 'string'],
                ]);

                if (! Auth::attempt([
                    'role' => 'pasien',
                    'email' => $credentials['email'],
                    'password' => $credentials['password'],
                ], true)) {
                    $message = 'Email atau password pasien tidak sesuai.';

                    if ($wantsJson) {
                        return response()->json([
                            'message' => $message,
                        ], 422);
                    }

                    return back()->withInput()->withErrors([
                        'email' => $message,
                    ]);
                }

                $request->session()->regenerate();

                if ($wantsJson) {
                    return response()->json([
                        'message' => 'Login berhasil.',
                        'redirect' => route('patient.dashboard'),
                    ]);
                }

                return redirect()->route('patient.dashboard');
            }

            $data = $request->validate([
                'identifier' => ['required', 'string', 'max:255'],
                'password' => ['required', 'string'],
                'role' => ['required', 'in:staff,pasien'],
            ]);

            $identifier = trim($data['identifier']);
            $identifierLower = strtolower($identifier);
            $normalizedPhone = $this->normalizePhone($identifier);
            $hasUsernameColumn = Schema::hasColumn('bidan', 'username');
            $phoneColumns = collect(['no_hp', 'wa'])
                ->filter(fn (string $column): bool => Schema::hasColumn('bidan', $column))
                ->values();

            $user = User::query()
                ->whereIn('role', ['superadmin', 'admin', 'bidan'])
                ->where(function ($query) use ($identifier, $identifierLower, $normalizedPhone, $hasUsernameColumn, $phoneColumns): void {
                    $query->whereRaw('LOWER(email) = ?', [$identifierLower]);

                    if ($hasUsernameColumn) {
                        $query->orWhere('username', $identifier);
                    }

                    if ($normalizedPhone !== null) {
                        $phoneColumns->each(function (string $column) use ($query, $normalizedPhone): void {
                            $query->orWhere($column, $normalizedPhone);
                        });
                    }
                })
                ->first();

            if (! $user || ! Hash::check($data['password'], $user->password)) {
                $message = $hasUsernameColumn && $phoneColumns->isNotEmpty()
                    ? 'Akun bidan tidak ditemukan atau password salah. Gunakan email, username, atau nomor WhatsApp yang terdaftar.'
                    : 'Akun bidan tidak ditemukan atau password salah.';

                if ($wantsJson) {
                    return response()->json([
                        'message' => $message,
                    ], 422);
                }

                return back()->withInput()->withErrors([
                    'identifier' => $message,
                ]);
            }

            if ($user->role === 'bidan' && ! $user->hasVerifiedEmail()) {
                $message = 'Akun belum aktif. Silakan verifikasi email terlebih dahulu melalui link yang kami kirim.';

                if ($wantsJson) {
                    return response()->json([
                        'message' => $message,
                        'unverified' => true,
                        'verification_email' => $user->email,
                    ], 403);
                }

                return back()->withInput()->withErrors([
                    'identifier' => $message,
                ])->with('verification_email', $user->email);
            }

            if ($request->boolean('from_administrator')) {
                Auth::guard('admin_web')->login($user, true);
                $request->session()->regenerate();

                if ($wantsJson) {
                    return response()->json([
                        'message' => 'Login berhasil.',
                        'redirect' => route('administrator'),
                    ]);
                }

                return redirect()->route('administrator');
            }

            Auth::guard('web')->login($user, true);
            $request->session()->regenerate();

            if ($wantsJson) {
                return response()->json([
                    'message' => 'Login berhasil.',
                    'redirect' => $this->redirectByRole($user)->getTargetUrl(),
                ]);
            }

            return $this->redirectByRole($user);
        } catch (QueryException $exception) {
            $message = 'Koneksi database sedang bermasalah. Pastikan MySQL XAMPP aktif, lalu coba login lagi.';

            if (app()->isLocal()) {
                $connection = config('database.connections.pgsql', []);
                $via = ! empty($connection['unix_socket'])
                    ? 'socket: '.$connection['unix_socket']
                    : 'host: '.($connection['host'] ?? '-').':'.($connection['port'] ?? '-');

                $message .= ' ['.$via.'] '.$exception->getMessage();
            }

            if ($wantsJson) {
                return response()->json([
                    'message' => $message,
                ], 500);
            }

            return back()->withInput()->withErrors([
                'identifier' => $message,
            ]);
        }
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'uuid', 'exists:public.bidan,id'],
            'otp' => ['required', 'digits:6'],
        ]);

        $user = User::query()->findOrFail($data['user_id']);
        $otp = Cache::get($this->otpCacheKey($user->id));

        if (! $otp) {
            return back()->withErrors([
                'otp' => 'OTP sudah kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        if ($data['otp'] !== $otp) {
            return back()->withErrors([
                'otp' => 'Kode OTP tidak sesuai.',
            ]);
        }

        Cache::forget($this->otpCacheKey($user->id));

        Auth::login($user, true);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        if (! $this->googleCredentialsAreConfigured()) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, dan GOOGLE_REDIRECT_URI di file .env.',
                ]);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->googleRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ], '', '&', PHP_QUERY_RFC3986);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Login Google dibatalkan atau ditolak.']);
        }

        $expectedState = $request->session()->pull('google_oauth_state');

        if (! $expectedState || ! hash_equals($expectedState, (string) $request->query('state'))) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Sesi login Google tidak valid. Silakan coba lagi.']);
        }

        if (! $this->googleCredentialsAreConfigured() || ! $request->filled('code')) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Kode login Google tidak valid. Silakan coba lagi.']);
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'code' => $request->string('code')->toString(),
            'grant_type' => 'authorization_code',
            'redirect_uri' => $this->googleRedirectUri(),
        ]);

        if ($tokenResponse->failed() || blank($tokenResponse->json('access_token'))) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Gagal mengambil token Google. Periksa credential OAuth dan redirect URI.']);
        }

        $googleUserResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if ($googleUserResponse->failed()) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Gagal mengambil profil Google. Silakan coba lagi.']);
        }

        $googleUser = $googleUserResponse->json();
        $email = strtolower((string) ($googleUser['email'] ?? ''));

        if ($email === '' || ($googleUser['email_verified'] ?? false) !== true) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Email Google belum terverifikasi. Gunakan akun Google lain.']);
        }

        $isNewGooglePatient = false;
        $googleSub = (string) ($googleUser['sub'] ?? '');

        $name = $this->googlePatientName($googleUser, $email);
        $payload = [
            'google_sub' => $googleSub !== '' ? $googleSub : null,
            'google_email' => $email,
            'nama_lengkap' => $name,
            'nik' => null,
            'status' => 'aktif',
            'email_verified_at' => now(),
        ];

        $attempt = 0;
        startGooglePatientTransaction:
        $attempt++;

        try {
            $patient = DB::transaction(function () use ($googleSub, $email, $name, $payload, &$isNewGooglePatient): Patient {
                $patient = Patient::query()
                    ->when($googleSub !== '', fn ($query) => $query->where('google_sub', $googleSub))
                    ->orWhere('google_email', $email)
                    ->first();

                if (! $patient) {
                    $patient = Patient::query()->create($payload);
                    $isNewGooglePatient = true;
                } else {
                    $patient->forceFill([
                        'google_sub' => $googleSub !== '' ? $googleSub : $patient->google_sub,
                        'google_email' => $email,
                        'nama_lengkap' => $name,
                        'email_verified_at' => $patient->email_verified_at ?: now(),
                    ])->save();
                }

                return $patient->fresh() ?? $patient;
            });
        } catch (QueryException $exception) {
            if ($attempt < 3 && $this->isPasienPrimaryKeyConflict($exception)) {
                $this->syncPostgresIdSequence('pasien');
                goto startGooglePatientTransaction;
            }

            throw $exception;
        }

        if ($isNewGooglePatient) {
            try {
                Mail::to($patient->google_email)->send(new PatientGoogleRegistrationMail($patient));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        Auth::guard('patient')->login($patient, true);
        $request->session()->regenerate();

        if (blank($patient->no_hp)) {
            return redirect()
                ->route('patient.profile.show')
                ->with('status', 'Akun berhasil masuk. Silakan lengkapi nomor WhatsApp aktif terlebih dahulu.');
        }

        return redirect()->route('patient.dashboard');
    }

    public function register(): View|RedirectResponse
    {
        return view('auth.register');
    }

    public function persist(Request $request): RedirectResponse|JsonResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'no_hp' => trim((string) $request->input('no_hp')),
            'no_str_bidan' => strtoupper(trim((string) $request->input('no_str_bidan'))),
            'nipb' => strtoupper(trim((string) $request->input('nipb'))),
            'kota_kabupaten' => $this->normalizeCityRegency((string) $request->input('kota_kabupaten')),
        ]);

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:public.bidan,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30', 'unique:public.bidan,no_hp'],
            'kota_kabupaten' => ['required', 'string', 'max:120'],
            'no_str_bidan' => ['required', 'string', 'max:60', 'unique:public.bidan,no_str_bidan'],
            'nipb' => ['required', 'string', 'max:60', 'unique:public.bidan,nipb'],
        ]);

        $baseUsername = Str::slug(Str::before($data['email'], '@'), '_');
        $baseUsername = $baseUsername !== '' ? $baseUsername : 'bidan';
        $username = $baseUsername;
        $suffix = 1;
        while (User::query()->where('username', $username)->exists()) {
            $username = $baseUsername.'_'.$suffix;
            $suffix++;
        }

        $attempt = 0;
        startBidanRegisterTransaction:
        $attempt++;

        try {
            $user = DB::transaction(function () use ($data, $username): User {
                return User::query()->create([
                    'role' => 'bidan',
                    'name' => $data['nama_lengkap'],
                    'username' => $username,
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp'],
                    'kota_kabupaten' => $this->normalizeCityRegency($data['kota_kabupaten']),
                    'no_str_bidan' => strtoupper(trim($data['no_str_bidan'])),
                    'nipb' => strtoupper(trim($data['nipb'])),
                    'password' => $data['password'],
                ]);
            });
        } catch (QueryException $exception) {
            if ($attempt < 3 && $this->isPenggunaPrimaryKeyConflict($exception)) {
                $this->syncPostgresIdSequence('bidan');
                goto startBidanRegisterTransaction;
            }

            $conflictMessage = $this->registerUniqueConflictMessage($exception);
            if ($conflictMessage !== null) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['message' => $conflictMessage], 422);
                }

                return back()->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['email' => $conflictMessage]);
            }

            report($exception);

            $message = 'Registrasi sedang sibuk. Silakan coba lagi beberapa saat.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => $message]);
        }

        try {
            Mail::to($user->email)->send(new BidanRegistrationSubmittedMail($user, $this->verificationUrl($user)));
        } catch (\Throwable $exception) {
            report($exception);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Registrasi berhasil. Silakan cek email untuk verifikasi akun sebelum login.',
                'verification_email' => $user->email,
                'redirect' => route('login'),
            ]);
        }

        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil. Kami sudah kirim link verifikasi ke email Anda. Verifikasi dulu agar akun bisa dipakai login.')
            ->with('registration_success', true)
            ->with('verification_email', $user->email)
            ->with('email_check_url', $this->emailInboxUrl($user->email));
    }

    public function suggestCityRegency(Request $request): JsonResponse
    {
        $data = $request->validate([
            'query' => ['required', 'string', 'min:3', 'max:120'],
        ]);

        $apiKey = (string) config('services.groq.api_key');
        if ($apiKey === '') {
            throw ValidationException::withMessages([
                'query' => 'Fitur AI belum aktif. Tambahkan GROQ_API_KEY di .env.',
            ]);
        }

        $prompt = "Tugas: normalisasi nama kota/kabupaten di Indonesia.\n".
            "Input pengguna: ".$data['query']."\n".
            "Aturan:\n".
            "- Output JSON valid saja, tanpa teks lain.\n".
            "- Format: {\"kota_kabupaten\":\"...\",\"suggestions\":[\"...\",\"...\",\"...\"]}\n".
            "- Hanya isi nama resmi, awali dengan \"Kota\" atau \"Kabupaten\" bila sesuai.\n".
            "- Berikan maksimal 5 suggestions yang berbeda.\n".
            "- Jika tidak yakin, kembalikan versi paling masuk akal dari input.";

        $response = Http::timeout(12)
            ->withToken($apiKey)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.model', 'llama-3.1-8b-instant'),
                'temperature' => 0.1,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => 'Kamu asisten validasi data wilayah Indonesia.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'AI Groq tidak merespons. Coba lagi sebentar.',
            ], 422);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $decoded = json_decode($content, true);
        $city = is_array($decoded) ? (string) ($decoded['kota_kabupaten'] ?? '') : '';
        $city = $this->normalizeCityRegency($city !== '' ? $city : $data['query']);
        $suggestions = collect(is_array($decoded) ? ($decoded['suggestions'] ?? []) : [])
            ->filter(fn ($item): bool => is_string($item) && trim($item) !== '')
            ->map(fn (string $item): string => $this->normalizeCityRegency($item))
            ->prepend($city)
            ->unique()
            ->take(5)
            ->values()
            ->all();

        return response()->json([
            'kota_kabupaten' => $city,
            'suggestions' => $suggestions,
        ]);
    }

    public function verifyEmail(Request $request, int $id, string $hash): RedirectResponse
    {
        $this->logoutCurrentSession($request);

        $user = User::query()->findOrFail($id);

        if (! $request->hasValidSignature() || ! hash_equals(sha1($user->email), $hash)) {
            return redirect()->route('login')->withErrors([
                'identifier' => 'Link verifikasi tidak valid atau sudah kedaluwarsa. Silakan kirim ulang link verifikasi.',
            ])->with('verification_email', $user->email);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        return redirect()->route('login')->with('status', 'Email berhasil diverifikasi. Akun Anda sudah aktif dan siap dipakai login.');
    }

    public function resendVerification(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::query()
            ->where('email', strtolower(trim($data['email'])))
            ->where('role', 'bidan')
            ->first();

        if (! $user) {
            $message = 'Akun bidan tidak ditemukan.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $message], 404);
            }

            return back()->withErrors(['identifier' => $message]);
        }

        if ($user->hasVerifiedEmail()) {
            $message = 'Email sudah terverifikasi. Silakan login.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $message]);
            }

            return back()->with('status', $message);
        }

        try {
            Mail::to($user->email)->send(new BidanRegistrationSubmittedMail($user, $this->verificationUrl($user)));
        } catch (\Throwable $exception) {
            report($exception);
        }

        $message = 'Link verifikasi baru sudah dikirim. Cek inbox/spam email Anda.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message)->with('verification_email', $user->email);
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($request->routeIs('patient.*') || str_starts_with(trim($request->path(), '/'), 'pasien')) {
            Auth::guard('patient')->logout();
        } elseif (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            Auth::guard('admin_web')->logout();
        } elseif (Auth::guard('patient')->check()) {
            Auth::guard('patient')->logout();
        }

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function destroyFromGet(Request $request): RedirectResponse
    {
        return $this->destroy($request);
    }

    protected function redirectByRole(User $user): RedirectResponse
    {
        return $user->role === 'pasien'
            ? redirect()->route('patient.dashboard')
            : redirect()->route('bidan.dashboard');
    }

    protected function googleCredentialsAreConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled($this->googleRedirectUri());
    }

    protected function googleRedirectUri(): string
    {
        return config('services.google.redirect') ?: route('login.google.callback');
    }

    protected function googlePatientName(array $googleUser, string $email): string
    {
        $name = trim((string) ($googleUser['name'] ?? ''));

        if ($name !== '') {
            return $name;
        }

        $localPart = Str::of($email)
            ->before('@')
            ->replace(['.', '_', '-'], ' ')
            ->squish()
            ->title()
            ->toString();

        return $localPart !== '' ? $localPart : 'Pasien Google';
    }

    protected function otpCacheKey(int $userId): string
    {
        return 'login_otp_'.$userId;
    }

    protected function normalizePhone(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', $value);

        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        return str_starts_with($digits, '0') ? $digits : null;
    }

    protected function ensureDefaultAdministratorExists(): void
    {
        $admin = User::query()
            ->where('username', 'admin')
            ->orWhere('email', 'admin@halobidan.local')
            ->first();

        if (! $admin) {
            User::query()->create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@halobidan.local',
                'password' => 'admin1234',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            return;
        }

        $admin->forceFill([
            'name' => $admin->name ?: 'Administrator',
            'username' => 'admin',
            'email' => $admin->email ?: 'admin@halobidan.local',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'email_verified_at' => $admin->email_verified_at ?: now(),
        ])->save();
    }

    protected function verificationUrl(User $user): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ]
        );
    }

    protected function emailInboxUrl(string $email): string
    {
        $domain = strtolower((string) Str::of($email)->after('@'));

        return match ($domain) {
            'gmail.com', 'googlemail.com' => 'https://mail.google.com',
            'yahoo.com', 'yahoo.co.id', 'yahoo.co.uk' => 'https://mail.yahoo.com',
            'outlook.com', 'hotmail.com', 'live.com' => 'https://outlook.live.com/mail/0/',
            'icloud.com', 'me.com', 'mac.com' => 'https://www.icloud.com/mail',
            default => 'https://www.google.com/search?q=cek+inbox+email',
        };
    }

    protected function logoutCurrentSession(Request $request): void
    {
        Auth::guard('web')->logout();
        Auth::guard('patient')->logout();
    }

    protected function syncPostgresIdSequence(string $table): void
    {
        if (config('database.default') !== 'pgsql') {
            return;
        }

        try {
            $sequence = DB::selectOne("SELECT pg_get_serial_sequence('{$table}', 'id') AS sequence_name");
            $sequenceName = $sequence->sequence_name ?? null;

            if (! $sequenceName) {
                return;
            }

            $maxId = (int) (DB::table($table)->max('id') ?? 0);
            $next = max(1, $maxId);
            DB::statement("SELECT setval('{$sequenceName}', {$next}, ".($maxId > 0 ? 'true' : 'false').')');
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    protected function isPasienPrimaryKeyConflict(QueryException $exception): bool
    {
        return (string) $exception->getCode() === '23505'
            && str_contains(strtolower($exception->getMessage()), 'pasien_pkey');
    }

    protected function isPenggunaPrimaryKeyConflict(QueryException $exception): bool
    {
        return (string) $exception->getCode() === '23505'
            && str_contains(strtolower($exception->getMessage()), 'bidan_pkey');
    }

    protected function normalizeCityRegency(string $value): string
    {
        $city = trim(preg_replace('/\s+/', ' ', $value) ?? '');
        $city = str_ireplace(['kab.', 'kabupaten.'], 'Kabupaten ', $city);
        $city = str_ireplace(['kota.'], 'Kota ', $city);

        return Str::title(trim(preg_replace('/\s+/', ' ', $city) ?? $city));
    }

    protected function registerUniqueConflictMessage(QueryException $exception): ?string
    {
        if ((string) $exception->getCode() !== '23505') {
            return null;
        }

        $message = strtolower($exception->getMessage());

        return match (true) {
            str_contains($message, 'bidan_email_unique') => 'Email sudah terdaftar. Gunakan email lain.',
            str_contains($message, 'bidan_no_hp_unique') => 'Nomor HP sudah terdaftar. Gunakan nomor lain.',
            str_contains($message, 'bidan_no_str_bidan_unique') => 'No STR Bidan sudah terdaftar.',
            str_contains($message, 'bidan_nipb_unique') => 'NIPB sudah terdaftar.',
            default => 'Data registrasi sudah digunakan. Cek kembali email, nomor HP, STR, atau NIPB.',
        };
    }
}
