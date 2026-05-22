<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidanDashboardController;
use App\Http\Controllers\BidanReportController;
use App\Http\Controllers\Staff\BreastfeedingController as StaffBreastfeedingController;
use App\Http\Controllers\Staff\PatientController as StaffPatientController;
use App\Http\Controllers\Staff\ScheduleController as StaffScheduleController;
use App\Http\Controllers\Staff\SettingController as StaffSettingController;
use App\Http\Controllers\Staff\VisitController as StaffVisitController;
use App\Http\Controllers\PatientPortal\PatientDashboardController;
use App\Http\Controllers\PatientPortal\PatientDocumentController;
use App\Http\Controllers\PatientPortal\PatientEducationController;
use App\Http\Controllers\PatientPortal\PatientExaminationController;
use App\Http\Controllers\PatientPortal\PatientPregnancyController;
use App\Http\Controllers\PatientPortal\PatientProfileController;
use App\Http\Controllers\PatientPortal\PatientScheduleController;
use App\Http\Controllers\PatientPortal\PatientVisitController;
use App\Http\Controllers\PatientPortal\GlobalDataVersionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth('patient')->check()) {
        return redirect()->route('patient.dashboard');
    }

    if (auth()->check()) {
        return redirect()->route('bidan.shell');
    }

    return redirect()->route('login');
});

Route::match(['get', 'post'], '/live', function (Request $request) {
    if (! app()->environment('local')) {
        abort(403, 'Halaman ini hanya tersedia di local environment.');
    }

    $envPath = base_path('.env');
    $status = null;
    $message = null;

    if ($request->isMethod('post')) {
        $mode = (string) $request->input('mode', '');
        $localDefaultUrl = 'http://localhost/bidan';
        $liveDefaultUrl = 'https://halobidan.smartmedic.id';
        $liveUrlInput = trim((string) $request->input('live_url', $liveDefaultUrl));

        if ($mode === 'live') {
            if ($liveUrlInput === '' || filter_var($liveUrlInput, FILTER_VALIDATE_URL) === false) {
                return redirect()->route('env.live')->with('status', 'error')->with('message', 'URL Live tidak valid.');
            }

            $liveHost = parse_url($liveUrlInput, PHP_URL_HOST);
            if (! is_string($liveHost) || $liveHost === '') {
                return redirect()->route('env.live')->with('status', 'error')->with('message', 'Domain URL Live tidak valid.');
            }
        } else {
            $liveHost = parse_url($liveDefaultUrl, PHP_URL_HOST) ?: 'halobidan.smartmedic.id';
        }

        $liveBaseUrl = $mode === 'live' ? rtrim($liveUrlInput, '/') : rtrim($liveDefaultUrl, '/');
        $liveHost = is_string($liveHost) ? $liveHost : 'halobidan.smartmedic.id';

        $profiles = [
            'local' => [
                'ENV_PROFILE' => 'local',
                'APP_ENV' => 'local',
                'APP_DEBUG' => 'true',
                'APP_URL' => $localDefaultUrl,
                'ASSET_URL' => '/bidan',
                'SESSION_DOMAIN' => 'null',
                'SESSION_SECURE_COOKIE' => 'false',
                'SESSION_SAME_SITE' => 'lax',
                'GOOGLE_REDIRECT_URI' => rtrim($localDefaultUrl, '/') . '/login/google/callback',
            ],
            'live' => [
                'ENV_PROFILE' => 'live',
                'APP_ENV' => 'production',
                'APP_DEBUG' => 'false',
                'APP_URL' => $liveBaseUrl,
                'ASSET_URL' => $liveBaseUrl,
                'SESSION_DOMAIN' => $liveHost,
                'SESSION_SECURE_COOKIE' => 'true',
                'SESSION_SAME_SITE' => 'lax',
                'GOOGLE_REDIRECT_URI' => $liveBaseUrl . '/login/google/callback',
            ],
        ];

        if (! isset($profiles[$mode])) {
            return redirect()->route('env.live')->with('status', 'error')->with('message', 'Mode tidak valid.');
        }

        if (! File::exists($envPath)) {
            return redirect()->route('env.live')->with('status', 'error')->with('message', 'File .env tidak ditemukan.');
        }

        $content = File::get($envPath);
        $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
        $next = [];
        $used = [];
        foreach ($lines as $line) {
            $trimmed = ltrim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || ! str_contains($line, '=')) {
                $next[] = $line;
                continue;
            }
            [$rawKey] = explode('=', $line, 2);
            $key = trim($rawKey);
            if (array_key_exists($key, $profiles[$mode])) {
                $value = $profiles[$mode][$key];
                $quoted = str_contains($value, ' ') ? '"' . addcslashes($value, '"') . '"' : $value;
                $next[] = $key . '=' . $quoted;
                $used[$key] = true;
            } else {
                $next[] = $line;
            }
        }
        foreach ($profiles[$mode] as $key => $value) {
            if (isset($used[$key])) {
                continue;
            }
            $quoted = str_contains($value, ' ') ? '"' . addcslashes($value, '"') . '"' : $value;
            $next[] = $key . '=' . $quoted;
        }
        $written = File::put($envPath, implode(PHP_EOL, $next) . PHP_EOL);
        if ($written === false) {
            return redirect()->route('env.live')->with('status', 'error')->with('message', 'Gagal menyimpan perubahan ke file .env.');
        }

        try {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
        } catch (\Throwable) {
            // ignore
        }

        $targetUrl = rtrim($profiles[$mode]['APP_URL'], '/') . '/live';
        return redirect()->away($targetUrl)->with('status', 'success')->with('message', 'Mode ' . strtoupper($mode) . ' berhasil diaktifkan.');
    }

    $envProfile = (string) env('ENV_PROFILE', '');
    $activeMode = $envProfile === 'live' ? 'live' : 'local';

    return view('tools.live-toggle', [
        'activeMode' => $activeMode,
        'appUrl' => (string) config('app.url'),
        'localDefaultUrl' => 'http://localhost/bidan',
        'liveUrl' => $activeMode === 'live'
            ? (string) config('app.url')
            : 'https://halobidan.smartmedic.id',
        'status' => session('status', $status),
        'message' => session('message', $message),
    ]);
})->name('env.live');

Route::controller(AuthController::class)->group(function (): void {
    Route::get('/login', 'create')->name('login');
    Route::get('/administrator', 'adminLogin')->name('administrator');
    Route::post('/administrator/logout', 'adminLogout')->name('administrator.logout');
    Route::redirect('/bidan/administrator', '/administrator', 301)->name('login.admin');
    Route::delete('/administrator/users/{user}', 'adminDeleteUser')->middleware(['auth:admin_web'])->name('administrator.users.destroy.alias');
    Route::get('/administrator/users/statuses', 'adminUserStatuses')->middleware(['auth:admin_web'])->name('administrator.users.statuses');
    Route::get('/administrator/users/snapshot', 'adminUsersSnapshot')->middleware(['auth:admin_web'])->name('administrator.users.snapshot');
    Route::delete('/administrator/patients/{patient}', 'adminDeletePatient')->middleware(['auth:admin_web'])->name('administrator.patients.destroy.alias');
    Route::delete('/bidan/administrator/users/{user}', 'adminDeleteUser')->middleware(['auth:admin_web'])->name('administrator.users.destroy');
    Route::delete('/bidan/administrator/patients/{patient}', 'adminDeletePatient')->middleware(['auth:admin_web'])->name('administrator.patients.destroy');
    Route::post('/login', 'store')->middleware('throttle:login-store')->name('login.store');
    Route::post('/login/verify', 'verify')->middleware('throttle:login-verify')->name('login.verify');
    Route::get('/login/google', 'redirectToGoogle')->name('login.google');
    Route::get('/login/google/callback', 'handleGoogleCallback')->middleware('throttle:google-login-callback')->name('login.google.callback');
    Route::get('/reg', 'register')->name('register');
    Route::post('/reg', 'persist')->middleware('throttle:register-store')->name('register.store');
    Route::post('/reg/ai/kota-kabupaten', 'suggestCityRegency')->middleware('throttle:register-ai-city')->name('register.ai.city');
    Route::get('/email/verify/{id}/{hash}', 'verifyEmail')->name('verification.verify');
    Route::post('/email/verification-notification', 'resendVerification')->middleware('throttle:verification-resend')->name('verification.send');
    Route::post('/logout', 'destroy')->name('logout');
    Route::get('/logout', 'destroyFromGet');
    Route::get('/exit', 'destroyFromGet')->name('logout.legacy');
});

Route::middleware(['auth:patient'])->prefix('pasien')->name('patient.')->group(function (): void {
    Route::get('/', PatientDashboardController::class)->name('shell');
    Route::get('/dashboard', PatientDashboardController::class)->name('dashboard');
    Route::get('/dashboard/data', [PatientDashboardController::class, 'data'])->name('dashboard.data');
    Route::get('/global/versions', [GlobalDataVersionController::class, 'index'])->name('global.versions');
    Route::post('/global/versions/check', [GlobalDataVersionController::class, 'check'])->name('global.versions.check');
    Route::get('/profil', [PatientProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/foto/view', [PatientProfileController::class, 'showPhoto'])->name('profile.photo.show');
    Route::put('/profil', [PatientProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/foto', [PatientProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::get('/kehamilan', [PatientPregnancyController::class, 'index'])->name('pregnancies.index');
    Route::get('/kehamilan/{pregnancy}', [PatientPregnancyController::class, 'show'])->name('pregnancies.show');
    Route::get('/pemeriksaan', [PatientExaminationController::class, 'index'])->name('examinations.index');
    Route::get('/cari-bidan', [PatientVisitController::class, 'index'])->name('visits.index');
    Route::get('/cari-bidan/version', [PatientVisitController::class, 'version'])->name('visits.version');
    Route::post('/cari-bidan/daftar', [PatientVisitController::class, 'register'])->name('visits.register');
    Route::redirect('/hasil-pemeriksaan', 'pemeriksaan', 301);
    Route::get('/hasil-pemeriksaan/{visit}', [PatientVisitController::class, 'show'])->name('visits.show');
    Route::get('/jadwal', [PatientScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/edukasi', [PatientEducationController::class, 'index'])->name('education.index');
    Route::get('/edukasi/{article:slug}', [PatientEducationController::class, 'show'])->name('education.show');
    Route::get('/dokumen', [PatientDocumentController::class, 'index'])->name('documents.index');
    Route::get('/dokumen/ringkasan-pasien', [PatientDocumentController::class, 'patientSummary'])->name('documents.patient-summary');
    Route::get('/dokumen/hasil-anc/{visit}', [PatientDocumentController::class, 'visitSummary'])->name('documents.visit-summary');
});

Route::middleware(['auth:patient'])->prefix('portal')->group(function (): void {
    Route::redirect('/dashboard', '/pasien/dashboard', 301);
    Route::redirect('/profil', '/pasien/profil', 301);
    Route::redirect('/kehamilan', '/pasien/kehamilan', 301);
    Route::redirect('/hasil-pemeriksaan', '/pasien/pemeriksaan', 301);
    Route::redirect('/jadwal', '/pasien/jadwal', 301);
    Route::redirect('/edukasi', '/pasien/edukasi', 301);
    Route::redirect('/dokumen', '/pasien/dokumen', 301);
});

Route::middleware(['auth', 'role:staff'])->group(function (): void {
    Route::get('/bidan', BidanDashboardController::class)->name('bidan.shell');
    Route::get('/bidan/pelayanan', [StaffVisitController::class, 'patientPicker'])->name('staff.anc.index');
    Route::redirect('/dashboard', '/bidan', 301)->name('bidan.dashboard');
    Route::get('/dashboard/realtime', [BidanDashboardController::class, 'realtime'])->name('bidan.dashboard.realtime');
    Route::redirect('/bidan/dashboard', '/bidan/home', 301);
    Route::redirect('/bidan/home', '/bidan', 301);
    Route::put('/bidan/pelayanan/registrations/{registration}', [StaffVisitController::class, 'updateRegistrationStatus'])->name('staff.anc.registrations.update');
    Route::post('/bidan/pelayanan/skrining', [StaffVisitController::class, 'storeScreening'])->name('staff.screening.store');
    Route::post('/bidan/pelayanan/skrining/terakhir', [StaffVisitController::class, 'latestScreening'])->name('staff.screening.latest');
    Route::redirect('/pelayanan', '/bidan/pelayanan', 301);
    Route::redirect('/pelayanan-anc', '/bidan/pelayanan', 301);
    Route::put('/pelayanan/registrations/{registration}', [StaffVisitController::class, 'updateRegistrationStatus']);
    Route::put('/pelayanan-anc/registrations/{registration}', [StaffVisitController::class, 'updateRegistrationStatus']);
    Route::put('/notifikasi/{notification}/read', [StaffVisitController::class, 'markNotificationRead'])->name('staff.notifications.read');
    Route::get('/bidan/pasien', [StaffPatientController::class, 'index'])->name('staff.patients.index');
    Route::get('/bidan/pasien/tambah', [StaffPatientController::class, 'create'])->name('staff.patients.create');
    Route::post('/bidan/pasien', [StaffPatientController::class, 'store'])->name('staff.patients.store');
    Route::get('/bidan/pasien/{patient}', [StaffPatientController::class, 'show'])->name('staff.patients.show');
    Route::get('/bidan/pasien/{patient}/edit', [StaffPatientController::class, 'edit'])->name('staff.patients.edit');
    Route::put('/bidan/pasien/{patient}', [StaffPatientController::class, 'update'])->name('staff.patients.update');
    Route::delete('/bidan/pasien/{patient}', [StaffPatientController::class, 'destroy'])->name('staff.patients.destroy');

    Route::get('/bidan/pasien/{patient}/anc/tambah', [StaffVisitController::class, 'create'])->name('staff.visits.create');
    Route::post('/bidan/pasien/{patient}/anc', [StaffVisitController::class, 'store'])->name('staff.visits.store');
    Route::get('/kunjungan', [StaffVisitController::class, 'index'])->name('staff.visits.index');
    Route::get('/hasil-pemeriksaan', [StaffVisitController::class, 'results'])->name('staff.results.index');
    Route::get('/kunjungan/{visit}', [StaffVisitController::class, 'show'])->name('staff.visits.show');
    Route::get('/kunjungan/{visit}/edit', [StaffVisitController::class, 'edit'])->name('staff.visits.edit');
    Route::put('/kunjungan/{visit}', [StaffVisitController::class, 'update'])->name('staff.visits.update');
    Route::put('/kunjungan/{visit}/trimester-checklist', [StaffVisitController::class, 'updateTrimesterChecklist'])->name('staff.visits.trimester-checklist.update');
    Route::get('/kunjungan/{visit}/cetak', [StaffVisitController::class, 'print'])->name('staff.visits.print');
    Route::get('/kunjungan/{visit}/pdf', [StaffVisitController::class, 'exportPdf'])->name('staff.visits.pdf');

    Route::get('/jadwal-anc', [StaffScheduleController::class, 'index'])->name('staff.schedules.index');
    Route::get('/kalender-persalinan', [StaffScheduleController::class, 'deliveryCalendar'])->name('staff.delivery-calendar.index');
    Route::get('/aktivitas-edukasi', [StaffBreastfeedingController::class, 'education'])->name('staff.breastfeeding.education');
    Route::get('/konsultasi', [StaffBreastfeedingController::class, 'counseling'])->name('staff.breastfeeding.counseling');
    Route::get('/monitoring-asi', [StaffBreastfeedingController::class, 'monitoring'])->name('staff.breastfeeding.monitoring');
    Route::get('/monitoring-asi/materi-edukasi', [StaffBreastfeedingController::class, 'materials'])->name('staff.breastfeeding.materials');
    Route::get('/monitoring-asi/kesiapan-menyusui', [StaffBreastfeedingController::class, 'readiness'])->name('staff.breastfeeding.readiness');
    Route::get('/reminder-follow-up', [StaffBreastfeedingController::class, 'reminders'])->name('staff.breastfeeding.reminders');
    Route::get('/analitik-penelitian', [StaffBreastfeedingController::class, 'consultation'])->name('staff.breastfeeding.consultation');

    Route::prefix('pengaturan')->name('staff.settings.')->group(function (): void {
        Route::get('/', [StaffSettingController::class, 'profile'])->name('profile');
        Route::get('/profil-saya', function () {
            return redirect()->route('staff.settings.profile');
        });
        Route::put('/profil-saya', [StaffSettingController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profil-saya/foto', [StaffSettingController::class, 'updateProfilePhoto'])->name('profile.photo.update');
        Route::put('/item', [StaffSettingController::class, 'updateItem'])->name('item.update');
        Route::get('/keamanan', function () {
            return redirect()->route('staff.settings.profile');
        })->name('security');
        Route::get('/fasilitas-kesehatan', function () {
            return redirect()->route('staff.settings.profile');
        })->name('facility');
        Route::get('/notifikasi', function () {
            return redirect()->route('staff.settings.profile');
        })->name('notifications');
        Route::get('/tampilan', function () {
            return redirect()->route('staff.settings.profile');
        })->name('appearance');
    });

    Route::get('/laporan', [BidanReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export/anc-bulanan', [BidanReportController::class, 'exportMonthlyPdf'])->name('reports.monthly.pdf');
    Route::get('/laporan/export/risiko-tinggi', [BidanReportController::class, 'exportHighRiskPdf'])->name('reports.high-risk.pdf');
    Route::get('/laporan/export/csv', [BidanReportController::class, 'exportCsv'])->name('reports.export.csv');
    Route::get('/cetak/pasien/{patient}', [BidanReportController::class, 'patientSummary'])->name('print.patient');
    Route::get('/cetak/anc/{visit}', [BidanReportController::class, 'visitSummary'])->name('print.visit');
    Route::get('/cetak/soap/{visit}', [BidanReportController::class, 'soapSummary'])->name('print.soap');
    Route::get('/cetak/jadwal/{patient}', [BidanReportController::class, 'scheduleSummary'])->name('print.schedule');
});
