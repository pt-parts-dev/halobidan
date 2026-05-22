<x-layouts.guest title="Halo Bidan">
    <style>
        @keyframes cardFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes softPulse {
            0%, 100% { opacity: .55; transform: scale(1); }
            50% { opacity: .9; transform: scale(1.06); }
        }

        .hb-login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            background:
                radial-gradient(circle at top left, rgba(255,222,232,0.95), transparent 26%),
                radial-gradient(circle at 85% 20%, rgba(255,235,242,0.92), transparent 24%),
                linear-gradient(135deg, #fff8fb 0%, #fff5f8 42%, #fffafd 100%);
        }

        .hb-login-grid {
            width: 100%;
            max-width: 1600px;
            min-height: calc(100vh - 24px);
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            align-items: center;
            overflow: hidden;
            background: transparent;
        }

        .hb-login-visual {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 4rem;
            pointer-events: none;
            background: inherit;
        }

        .hb-login-visual img {
            width: 100%;
            max-width: 660px;
            max-height: 68vh;
            object-fit: contain;
            filter: drop-shadow(0 24px 50px rgba(244, 114, 182, 0.18));
        }

        .hb-login-card {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
            padding: 1.2rem 1.9rem 1.9rem;
            border-radius: 1.85rem;
            border: 1px solid rgba(255, 255, 255, 0.72);
            background:
                linear-gradient(140deg, rgba(255,255,255,0.97) 0%, rgba(255,250,252,0.96) 100%);
            box-shadow:
                0 30px 60px rgba(190, 24, 93, 0.15),
                0 10px 24px rgba(15, 23, 42, 0.06),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .hb-login-form-panel {
            width: 100%;
            max-width: 560px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            justify-self: end;
            padding: 2rem 1.5rem;
        }

        .hb-login-card.is-otp {
            max-width: 430px;
            padding-top: 0.85rem;
        }

        .hb-top-alert {
            margin-bottom: 1rem;
            border-radius: 0.6rem;
            background: #d9f5ff;
            color: #25566b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .hb-close-x {
            color: #6f8c99;
            font-size: 1.65rem;
            line-height: 1;
            font-weight: 300;
        }

        .hb-remember-row {
            margin-top: 1.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-radius: 999px;
            background: #fafafa;
            color: #535353;
            font-size: 0.92rem;
            font-weight: 700;
        }

        .hb-switch {
            position: relative;
            width: 3.45rem;
            height: 2rem;
            border-radius: 999px;
            background: #d8d8d8;
            flex: 0 0 auto;
        }

        .hb-switch::after {
            content: "";
            position: absolute;
            top: 0.18rem;
            left: 0.18rem;
            width: 1.64rem;
            height: 1.64rem;
            border-radius: 999px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
        }

        .hb-otp-note {
            margin: 1rem 0 1.3rem;
            text-align: center;
            color: #656565;
            font-size: 0.95rem;
        }

        .hb-otp-meta {
            margin-top: 1rem;
            text-align: center;
            color: #767676;
            font-size: 0.9rem;
        }

        .hb-otp-reset {
            margin-top: 1rem;
            text-align: center;
            color: #5f5f5f;
            font-size: 0.95rem;
        }

        .hb-otp-reset a {
            color: #dd2e75;
            font-weight: 700;
            text-decoration: none;
        }

        .hb-subtitle {
            margin: 0.95rem auto 0;
            max-width: 19rem;
            text-align: center;
            color: #676767;
            font-size: 0.96rem;
            line-height: 1.6;
        }

        .hb-tabs {
            margin: 1.4rem 0 1.25rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
        }

        .hb-tab-btn {
            border-radius: 999px;
            border: 1.5px solid #f39ab9;
            background: #fff;
            color: #ea4a85;
            padding: 0.9rem 1rem;
            font-size: 1rem;
            font-weight: 700;
            transition: .2s ease;
        }

        .hb-tab-btn.active {
            background: #dd2e75;
            border-color: #dd2e75;
            color: #fff;
            box-shadow: 0 10px 24px rgba(225, 29, 72, 0.2);
        }

        .hb-field {
            width: 100%;
            border-radius: 1rem;
            border: 1.5px solid #f39ab9;
            background: #fff;
            padding: 0.95rem 1rem;
            font-size: 0.98rem;
            color: #232323;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255,255,255,0);
            transition: .2s ease;
        }

        .hb-field:focus {
            border-color: #ea4a85;
            box-shadow: 0 0 0 4px rgba(244, 114, 182, 0.12);
        }

        .hb-primary-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 1rem;
            background: #dd2e75;
            color: #fff;
            padding: 0.95rem 1rem;
            font-size: 1rem;
            font-weight: 700;
            box-shadow: 0 14px 30px rgba(225,29,72,.2);
            transition: .2s ease;
        }

        .hb-primary-btn:hover {
            background: #c82367;
        }

        .hb-primary-btn.is-loading,
        .hb-primary-btn:disabled {
            opacity: 0.78;
            cursor: not-allowed;
        }

        .hb-verification-panel {
            margin-bottom: 1rem;
            border-radius: 1rem;
            border: 1px solid #fbcfe8;
            background: linear-gradient(135deg, #fff1f7 0%, #fff8fb 100%);
            padding: 0.9rem 1rem;
            font-size: 0.88rem;
            color: #9d174d;
        }

        .hb-verify-btn {
            margin-top: 0.6rem;
            border: 0;
            border-radius: 999px;
            background: #db2777;
            color: #fff;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 0.5rem 0.95rem;
            cursor: pointer;
        }

        .hb-verify-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .hb-password-wrap {
            position: relative;
        }

        .hb-password-wrap .hb-field {
            padding-right: 2.8rem;
        }

        .hb-password-toggle {
            position: absolute;
            top: 50%;
            right: 0.8rem;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            font-size: 1rem;
            line-height: 1;
            padding: 0.2rem;
        }

        .hb-google-btn {
            display: none;
            width: 100%;
            align-items: center;
            justify-content: center;
            gap: 0.72rem;
            border-radius: 1rem;
            border: 1.5px solid #e5e7eb;
            background: #fff;
            color: #1f2937;
            padding: 0.92rem 1rem;
            font-size: 0.98rem;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            transition: .2s ease;
        }

        .hb-google-btn:hover {
            border-color: #f39ab9;
            color: #dd2e75;
            transform: translateY(-1px);
        }

        .hb-google-icon {
            display: inline-grid;
            width: 1.22rem;
            height: 1.22rem;
            place-items: center;
            flex: 0 0 1.22rem;
            border-radius: 999px;
            background: conic-gradient(from -45deg, #4285f4 0 25%, #34a853 0 50%, #fbbc05 0 75%, #ea4335 0);
            color: #fff;
            font-size: .72rem;
            font-weight: 900;
        }

        .hb-login-divider {
            display: none;
            align-items: center;
            gap: .75rem;
            color: #94a3b8;
            font-size: .78rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .hb-login-divider::before,
        .hb-login-divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #f1f5f9;
        }

        .hb-pwa-install-gate[hidden] { display: none; }
        .hb-pwa-install-gate {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: grid;
            place-items: center;
            padding: 1rem;
            background: rgba(15, 23, 42, .46);
            backdrop-filter: blur(3px);
        }
        .hb-pwa-install-card {
            width: min(92vw, 430px);
            border-radius: 1rem;
            border: 1px solid #ffd3e5;
            background: #fff;
            padding: 1rem;
            box-shadow: 0 20px 48px rgba(15, 23, 42, .24);
        }
        .hb-pwa-install-card strong {
            display: block;
            font-size: 1rem;
            color: #1e293b;
        }
        .hb-pwa-install-card p {
            margin: .5rem 0 0;
            color: #64748b;
            font-size: .9rem;
            line-height: 1.45;
        }
        .hb-pwa-install-actions {
            margin-top: .9rem;
            display: flex;
            gap: .55rem;
        }
        .hb-pwa-install-btn {
            border: 0;
            border-radius: .75rem;
            background: #dd2e75;
            color: #fff;
            font-weight: 800;
            padding: .62rem .9rem;
            cursor: pointer;
        }
        .hb-pwa-later-btn {
            border: 1px solid #e2e8f0;
            border-radius: .75rem;
            background: #fff;
            color: #475569;
            font-weight: 700;
            padding: .62rem .9rem;
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .hb-login-shell {
                padding: 0;
            }

            .hb-login-grid {
                display: block;
                min-height: 100vh;
                border-radius: 0;
                box-shadow: none;
                background: transparent;
            }

            .hb-login-visual {
                display: none;
            }

            .hb-login-form-panel {
                max-width: 100%;
                padding: 1rem 1.25rem;
            }

            .hb-login-card {
                max-width: 680px;
                padding: 0;
                border-radius: 0;
                border: 0;
                background: transparent;
                box-shadow: none;
            }
        }
    </style>

    <div class="hb-login-shell">
        <div class="hb-pwa-install-gate" id="hb-pwa-install-gate" hidden>
            <div class="hb-pwa-install-card">
                <strong>Install Halo Bidan dulu</strong>
                <p id="hb-pwa-install-text">Agar akses lebih mudah, pasang aplikasi Halo Bidan di perangkat ini.</p>
                <div class="hb-pwa-install-actions">
                    <button type="button" id="hb-pwa-install-btn" class="hb-pwa-install-btn">Install Aplikasi</button>
                    <button type="button" id="hb-pwa-later-btn" class="hb-pwa-later-btn">Nanti Saja</button>
                </div>
            </div>
        </div>

        <div class="hb-login-grid">
            <div class="hb-login-visual">
                <div class="absolute left-[10%] top-[9%] h-40 w-40 rounded-full bg-rose-200/40 blur-3xl" style="animation: softPulse 7s ease-in-out infinite;"></div>
                <div class="absolute bottom-[8%] right-[12%] h-52 w-52 rounded-full bg-pink-100/60 blur-3xl" style="animation: softPulse 9s ease-in-out infinite;"></div>
                <div class="relative flex w-full items-center justify-center">
                    <div class="flex w-full max-w-3xl justify-center" style="animation: cardFloat 7s ease-in-out infinite;">
                        <img src="assets/img/kebidanan.png" alt="Ilustrasi Kebidanan" class="h-auto max-h-[42vh] w-full max-w-[660px] object-contain drop-shadow-[0_24px_50px_rgba(244,114,182,0.18)] sm:max-h-[48vh] lg:max-h-[68vh]">
                    </div>
                </div>
            </div>

            <section class="hb-login-form-panel">
                <div class="hb-login-card {{ session('otp_user_id') ? 'is-otp' : '' }}">
                    @if (session('otp_user_id'))
                        <div class="hb-top-alert">
                            <span>Kode OTP dikirim ke WhatsApp 0822*****4</span>
                            <span class="hb-close-x">×</span>
                        </div>
                    @endif

                    <div class="mb-7 text-center">
                        <img src="assets/img/logo.png" alt="Halo Bidan" class="mx-auto h-28 w-28 object-contain sm:h-32 sm:w-32">
                        <h1 class="mt-4 text-[2.15rem] font-bold tracking-[-0.03em] text-rose-600">Halo Bidan</h1>
                        @if (! session('otp_user_id'))
                            <p class="hb-subtitle">Platform digital untuk bidan dalam memberikan layanan kesehatan ibu dan anak.</p>
                        @endif
                    </div>

                    <input type="hidden" id="verification-email-input" value="{{ session('verification_email') }}">

                    @if (! session('otp_user_id'))
                        <div class="hb-tabs">
                            <button type="button" id="btn-bidan" class="hb-tab-btn active">Bidan</button>
                            <button type="button" id="btn-pasien" class="hb-tab-btn">Pasien</button>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" id="login-form" data-no-loader class="space-y-5 {{ session('otp_user_id') ? 'hidden' : '' }}">
                        @csrf
                        <input type="hidden" name="role" id="role" value="{{ old('role', 'staff') }}">

                        <div id="bidan-fields" class="space-y-5">
                            <div>
                                <label for="bidan-email" class="sr-only">Email, Username, atau Nomor WhatsApp Bidan</label>
                                <input id="bidan-email" name="identifier" type="text" value="{{ old('identifier', old('email')) }}" class="hb-field" placeholder="Email, username, atau nomor WhatsApp">
                            </div>
                            <div>
                                <label for="staff-password" class="sr-only">Password Bidan</label>
                                <div class="hb-password-wrap">
                                    <input id="staff-password" name="password" type="password" class="hb-field" placeholder="Password">
                                    <button type="button" id="toggle-staff-password" class="hb-password-toggle" aria-label="Tampilkan password">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="pasien-fields" class="hidden">
                            <p class="text-sm text-slate-500">Masuk sebagai pasien menggunakan Google.</p>
                        </div>

                        <button type="submit" id="submit-label" class="hb-primary-btn">Masuk dengan akun bidan</button>
                    </form>

                    <div id="pasien-google-login" class="mt-4 space-y-4 hidden">
                        <a href="{{ route('login.google') }}" class="hb-google-btn">
                            <span class="hb-google-icon" aria-hidden="true">G</span>
                            <span>Masuk dengan Google</span>
                        </a>
                        <p class="text-xs leading-6 text-slate-500">
                            Dengan login Google, akun pasien akan terikat ke email tersebut. Login berikutnya wajib menggunakan email Google yang sama dan nomor WhatsApp pasien wajib terdaftar/aktif untuk verifikasi layanan.
                        </p>
                    </div>
                    <p id="bidan-register-link" class="mt-6 text-center text-sm text-slate-600">
                        Belum punya akun bidan? <a href="{{ route('register') }}" class="font-semibold text-rose-600 hover:text-rose-700">Daftar akun bidan</a>
                    </p>

                    @if (session('otp_user_id'))
                        <div class="hb-remember-row">
                            <span>🔒 Ingat Perangkat ini</span>
                            <span class="hb-switch" aria-hidden="true"></span>
                        </div>

                        <p class="hb-otp-note">Masukkan OTP untuk masuk sebagai Bidan</p>

                        <form action="{{ route('login.verify') }}" method="POST" class="mt-2">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ session('otp_user_id') }}">
                            <div class="mt-4">
                                <label for="otp" class="sr-only">Kode OTP</label>
                                <input id="otp" name="otp" inputmode="numeric" maxlength="6" class="hb-field" placeholder="Masukkan Kode OTP">
                            </div>
                            <p class="hb-otp-meta">Kode OTP berlaku selama 1:50</p>
                            <p class="hb-otp-reset">Tidak dapat mengakses WhatsApp? <a href="{{ route('login') }}">Reset</a></p>
                            <button type="submit" class="hb-primary-btn mt-4">Verifikasi</button>
                            <p class="mt-4 text-center text-xs text-slate-400">Mode lokal aktif. OTP demo: <span class="font-bold text-slate-600">{{ session('dev_otp') }}</span></p>
                        </form>
                    @endif

                    <p class="mt-2 text-center text-xs leading-6 text-slate-400">© 2026 Halo Bidan<br>by Parama Teknologi Solutama</p>
                </div>
            </section>
        </div>
    </div>

    <script>
        const roleField = document.getElementById('role');
        const bidanFields = document.getElementById('bidan-fields');
        const pasienFields = document.getElementById('pasien-fields');
        const bidanButton = document.getElementById('btn-bidan');
        const pasienButton = document.getElementById('btn-pasien');
        const submitLabel = document.getElementById('submit-label');
        const bidanEmail = document.getElementById('bidan-email');
        const staffPassword = document.getElementById('staff-password');
        const toggleStaffPassword = document.getElementById('toggle-staff-password');
        const pasienGoogleLogin = document.getElementById('pasien-google-login');
        const pasienGoogleButton = pasienGoogleLogin?.querySelector('.hb-google-btn');
        const bidanRegisterLink = document.getElementById('bidan-register-link');
        const loginForm = document.getElementById('login-form');
        const verificationEmailInput = document.getElementById('verification-email-input');
        const submitDefaultText = submitLabel ? submitLabel.textContent : 'Masuk dengan akun bidan';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function showVerificationPanel(email) {
            if (verificationEmailInput) verificationEmailInput.value = email || '';
            const safeEmail = (email || '').trim();
            const message = safeEmail
                ? `Akun telah terdaftar. Cek email ${safeEmail} untuk verifikasi akun agar dapat digunakan.`
                : 'Akun telah terdaftar. Cek email Anda untuk verifikasi akun agar dapat digunakan.';
            window.hbAlert?.({
                type: 'success',
                title: 'Informasi',
                message,
            });
        }

        function setRole(role) {
            roleField.value = role;
            const isBidan = role === 'staff';
            bidanFields.style.display = isBidan ? 'block' : 'none';
            pasienFields.style.display = isBidan ? 'none' : 'block';
            bidanButton.className = isBidan ? 'hb-tab-btn active' : 'hb-tab-btn';
            pasienButton.className = !isBidan ? 'hb-tab-btn active' : 'hb-tab-btn';
            submitLabel.style.display = isBidan ? 'inline-flex' : 'none';
            bidanEmail.name = isBidan ? 'identifier' : 'bidan_identifier_unused';
            staffPassword.name = isBidan ? 'password' : 'staff_password_unused';
            staffPassword.disabled = !isBidan;
            pasienGoogleLogin.classList.toggle('hidden', isBidan);
            if (pasienGoogleButton) {
                pasienGoogleButton.style.display = isBidan ? 'none' : 'inline-flex';
            }
            if (bidanRegisterLink) {
                bidanRegisterLink.style.display = isBidan ? 'block' : 'none';
            }
        }

        if (bidanButton && pasienButton) {
            setRole(@json(old('role', 'staff')));
            bidanButton.addEventListener('click', () => setRole('staff'));
            pasienButton.addEventListener('click', () => setRole('pasien'));
        }

        if (toggleStaffPassword && staffPassword) {
            toggleStaffPassword.addEventListener('click', () => {
                const isPassword = staffPassword.type === 'password';
                staffPassword.type = isPassword ? 'text' : 'password';
                toggleStaffPassword.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
                const icon = toggleStaffPassword.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye', !isPassword);
                    icon.classList.toggle('fa-eye-slash', isPassword);
                }
            });
        }

        if (loginForm && submitLabel) {
            loginForm.addEventListener('submit', async (event) => {
                event.preventDefault();

                submitLabel.disabled = true;
                submitLabel.classList.add('is-loading');
                submitLabel.textContent = 'Sedang masuk...';

                try {
                    const response = await fetch(loginForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: new FormData(loginForm),
                    });

                    const payload = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        if (response.status === 419) {
                            window.hbAlert?.({
                                type: 'error',
                                title: 'Sesi Kedaluwarsa',
                                message: 'Sesi lama akan dibersihkan, lalu halaman login dibuka ulang.',
                            });
                            window.setTimeout(() => {
                                const forceGuestUrl = new URL(@json(route('login')));
                                forceGuestUrl.searchParams.set('force_guest', '1');
                                forceGuestUrl.searchParams.set('csrf_retry', '1');
                                window.location.assign(forceGuestUrl.toString());
                            }, 700);
                            return;
                        }
                        if (payload.unverified) {
                            showVerificationPanel(payload.verification_email || bidanEmail?.value || '');
                            submitLabel.disabled = false;
                            submitLabel.classList.remove('is-loading');
                            submitLabel.textContent = submitDefaultText;
                            return;
                        }
                        throw new Error(payload.message || 'Login gagal. Silakan coba lagi.');
                    }

                    submitLabel.textContent = 'Login berhasil, mengarahkan...';
                    window.location.assign(payload.redirect || '/');
                } catch (error) {
                    const rawMessage = String(error?.message || '').trim();
                    const isNetworkError =
                        rawMessage.toLowerCase() === 'failed to fetch' ||
                        rawMessage.toLowerCase().includes('networkerror') ||
                        rawMessage.toLowerCase().includes('load failed');
                    const userMessage = isNetworkError
                        ? 'Tidak bisa terhubung ke server. Periksa koneksi internet, lalu coba lagi.'
                        : (rawMessage || 'Terjadi kesalahan saat login.');
                    window.hbAlert?.({
                        type: 'error',
                        title: 'Failed!',
                        message: userMessage,
                    });
                    submitLabel.disabled = false;
                    submitLabel.classList.remove('is-loading');
                    submitLabel.textContent = submitDefaultText;
                }
            });
        }

        const urlParams = new URLSearchParams(window.location.search);
        const isRegistered = urlParams.get('registered') === '1';
        const verificationEmailFromQuery = (urlParams.get('verification_email') || '').trim();
        const verificationEmailFromSession = (verificationEmailInput?.value || '').trim();
        if (isRegistered) {
            showVerificationPanel(verificationEmailFromQuery || verificationEmailFromSession);

            const cleanUrl = new URL(window.location.href);
            cleanUrl.searchParams.delete('registered');
            cleanUrl.searchParams.delete('verification_email');
            window.history.replaceState({}, document.title, cleanUrl.toString());
        }

        if (!isRegistered && verificationEmailFromSession) {
            showVerificationPanel(verificationEmailFromSession);
        }

        if (urlParams.get('csrf_retry') === '1') {
            window.hbAlert?.({
                type: 'success',
                title: 'Sesi Diperbarui',
                message: 'Silakan login kembali. Token keamanan sudah diperbarui.',
            });
            const cleanUrl = new URL(window.location.href);
            cleanUrl.searchParams.delete('csrf_retry');
            cleanUrl.searchParams.delete('force_guest');
            window.history.replaceState({}, document.title, cleanUrl.toString());
        }

        (function initPwaInstallGate() {
            const gate = document.getElementById('hb-pwa-install-gate');
            const installBtn = document.getElementById('hb-pwa-install-btn');
            const laterBtn = document.getElementById('hb-pwa-later-btn');
            const text = document.getElementById('hb-pwa-install-text');
            if (!gate || !installBtn || !laterBtn) return;
            const isMobile = /android|iphone|ipad|ipod|mobile/i.test(window.navigator.userAgent || '');
            if (!isMobile) return;

            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            const fromAndroidApp = document.referrer && document.referrer.startsWith('android-app://');
            if (isStandalone || fromAndroidApp) {
                return;
            }

            let deferredPrompt = null;
            const isIOS = /iphone|ipad|ipod/i.test(window.navigator.userAgent || '');

            window.addEventListener('beforeinstallprompt', (event) => {
                event.preventDefault();
                deferredPrompt = event;
                gate.hidden = false;
            });

            installBtn.addEventListener('click', async () => {
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    const result = await deferredPrompt.userChoice.catch(() => null);
                    if (result && result.outcome === 'accepted') {
                        gate.hidden = true;
                    }
                    deferredPrompt = null;
                    return;
                }

                text.textContent = 'Gunakan menu browser lalu pilih "Install App" atau "Tambahkan ke layar utama".';
            });

            laterBtn.addEventListener('click', () => {
                gate.hidden = true;
            });

            window.addEventListener('appinstalled', () => {
                gate.hidden = true;
            });

            if (isIOS) {
                gate.hidden = false;
                text.textContent = 'Agar akses lebih mudah, buka Share lalu pilih "Add to Home Screen".';
            }
        })();
    </script>
</x-layouts.guest>
