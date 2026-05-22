<x-layouts.guest title="Registrasi Bidan KIA Care">
    <div class="mx-auto flex min-h-screen max-w-4xl items-center px-3 py-4 sm:px-5 sm:py-6">
        <div class="relative w-full overflow-hidden rounded-[1.75rem] border border-rose-100/80 bg-[linear-gradient(145deg,rgba(255,255,255,0.97)_0%,rgba(255,248,251,0.93)_100%)] p-5 shadow-[0_22px_80px_rgba(244,63,94,0.12)] backdrop-blur lg:p-7">
            <div class="pointer-events-none absolute -top-20 -right-16 h-56 w-56 rounded-full bg-rose-200/45 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 h-60 w-60 rounded-full bg-pink-200/40 blur-3xl"></div>

            <div class="relative mb-5">
                <div class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-rose-600">Registrasi Bidan</div>
                <h1 class="mt-3 text-[2.15rem] font-semibold tracking-tight text-slate-900 sm:text-4xl">Buat akun portal bidan</h1>
                <p class="mt-2 max-w-2xl text-[0.95rem] leading-6 text-slate-600">Lengkapi data berikut untuk membuat akun bidan dan mulai akses dashboard Halo Bidan.</p>
            </div>

            <form id="register-form" action="{{ route('register.store') }}" method="POST" class="relative grid gap-3.5 md:grid-cols-2">
                @csrf
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap bidan</label>
                    <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Nomor HP</label>
                    <input name="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Nomor STR</label>
                    <input name="no_str_bidan" value="{{ old('no_str_bidan') }}" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 text-sm uppercase tracking-wide text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" placeholder="Contoh: STRB-2026-00123" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">NIPB</label>
                    <input name="nipb" value="{{ old('nipb') }}" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 text-sm uppercase tracking-wide text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" placeholder="Nomor Induk Praktik Bidan" required>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Kota/Kabupaten</label>
                    <input id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten') }}" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" placeholder="Contoh: Kab Sleman / Makassar / Kota Bandung" required>
                    <div id="ai-city-suggestions" class="mt-2 hidden flex-wrap gap-2"></div>
                    <p id="ai-city-feedback" class="mt-2 text-xs text-slate-500">Ketik nama wilayah, sugesti kota/kabupaten akan muncul otomatis.</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 pr-12 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" required>
                        <button type="button" data-toggle-password="password" tabindex="-1" class="absolute inset-y-0 right-0 z-20 inline-flex items-center px-3 text-slate-400 hover:text-slate-600" aria-label="Tampilkan password">
                            <svg data-eye-icon viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                        <div id="password-tooltip" class="pointer-events-none absolute bottom-full left-0 z-10 mb-2 hidden rounded-2xl border border-white/60 bg-white/55 px-3 py-2 text-xs text-slate-700 shadow-[0_10px_30px_rgba(15,23,42,0.14)] backdrop-blur-xl">
                            Password belum kuat. Gunakan minimal 8 karakter dengan huruf besar, huruf kecil, angka, dan simbol.
                        </div>
                    </div>
                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                        <div id="password-progress-bar" class="h-full w-0 rounded-full bg-rose-400 transition-all duration-300"></div>
                    </div>
                    <p id="password-progress-label" class="mt-1 text-[0.8rem] text-slate-500">Kekuatan password: 0%</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi password</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" class="w-full rounded-[1.05rem] border border-slate-200/90 bg-white px-4 py-2.5 pr-12 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-rose-300 focus:ring-3 focus:ring-rose-100 focus:outline-none" required>
                        <button type="button" data-toggle-password="password_confirmation" tabindex="-1" class="absolute inset-y-0 right-0 z-20 inline-flex items-center px-3 text-slate-400 hover:text-slate-600" aria-label="Tampilkan konfirmasi password">
                            <svg data-eye-icon viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                        <div id="password-confirmation-tooltip" class="pointer-events-none absolute bottom-full left-0 z-10 mb-2 hidden rounded-2xl border border-white/60 bg-white/55 px-3 py-2 text-xs text-slate-700 shadow-[0_10px_30px_rgba(15,23,42,0.14)] backdrop-blur-xl">
                            Konfirmasi password belum sama.
                        </div>
                    </div>
                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                        <div id="password-confirm-progress-bar" class="h-full w-0 rounded-full bg-amber-400 transition-all duration-300"></div>
                    </div>
                    <p id="password-confirm-progress-label" class="mt-1 text-[0.8rem] text-slate-500">Kecocokan konfirmasi: 0%</p>
                </div>
                <div class="md:col-span-2">
                    <button id="register-submit" type="submit" class="w-full rounded-[1.05rem] bg-gradient-to-r from-rose-500 to-pink-500 px-5 py-2.5 text-[0.98rem] font-semibold text-white shadow-[0_10px_24px_rgba(244,63,94,0.24)] transition hover:from-rose-600 hover:to-pink-600 focus:outline-none focus:ring-3 focus:ring-rose-200 disabled:cursor-not-allowed disabled:opacity-80">Daftar Sekarang</button>
                </div>
            </form>

            <p class="relative mt-4 text-center text-sm text-slate-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-rose-600 hover:text-rose-700">Masuk di sini</a></p>
        </div>
    </div>
    <script>
        const passwordInput = document.getElementById('password');
        const passwordConfirmationInput = document.getElementById('password_confirmation');
        const passwordProgressBar = document.getElementById('password-progress-bar');
        const passwordProgressLabel = document.getElementById('password-progress-label');
        const passwordConfirmProgressBar = document.getElementById('password-confirm-progress-bar');
        const passwordConfirmProgressLabel = document.getElementById('password-confirm-progress-label');
        const passwordTooltip = document.getElementById('password-tooltip');
        const passwordConfirmationTooltip = document.getElementById('password-confirmation-tooltip');
        const registerForm = document.getElementById('register-form');
        const registerSubmit = document.getElementById('register-submit');
        const cityInput = document.getElementById('kota_kabupaten');
        const aiCityFeedback = document.getElementById('ai-city-feedback');
        const aiCitySuggestions = document.getElementById('ai-city-suggestions');
        let passwordTooltipTimer = null;
        let passwordConfirmationTooltipTimer = null;
        let citySuggestDebounce = null;
        let isSubmitting = false;
        let isSubmissionDone = false;
        let beaconSent = false;
        let redirectTimer = null;

        const strongPasswordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/;

        function updateProgressBar(progressBar, progressLabel, percent, theme) {
            if (!progressBar || !progressLabel) return;
            progressBar.style.width = `${percent}%`;
            progressLabel.textContent = `${theme}: ${percent}%`;
        }

        function passwordStrengthPercent(password) {
            if (!password) return 0;
            if (strongPasswordRegex.test(password)) return 100;
            let score = 0;
            if (password.length >= 8) score += 20;
            if (password.length >= 12) score += 10;
            if (/[a-z]/.test(password)) score += 20;
            if (/[A-Z]/.test(password)) score += 20;
            if (/\d/.test(password)) score += 15;
            if (/[^A-Za-z\d]/.test(password)) score += 15;
            return Math.min(score, 100);
        }

        function setFieldState(input, feedbackEl, isValid, message) {
            if (!input) return;
            input.classList.toggle('border-rose-400', !isValid && message !== '');
            input.classList.toggle('focus:border-rose-400', !isValid && message !== '');
            if (!feedbackEl) return;
            feedbackEl.textContent = message;
            feedbackEl.classList.toggle('hidden', message === '');
        }

        function confirmationSimilarityPercent(password, confirmation) {
            if (!password || !confirmation) return 0;
            const maxLength = Math.max(password.length, confirmation.length);
            let same = 0;
            for (let i = 0; i < Math.min(password.length, confirmation.length); i++) {
                if (password[i] === confirmation[i]) same++;
            }
            return Math.max(0, Math.min(100, Math.floor((same / maxLength) * 100)));
        }

        function validatePasswords() {
            const password = passwordInput?.value ?? '';
            const confirmation = passwordConfirmationInput?.value ?? '';
            const strength = passwordStrengthPercent(password);

            updateProgressBar(passwordProgressBar, passwordProgressLabel, strength, 'Kekuatan password');

            if (password.length === 0) {
                setFieldState(passwordInput, null, true, '');
            } else if (!strongPasswordRegex.test(password)) {
                setFieldState(passwordInput, null, false, 'Password belum kuat. Gunakan minimal 8 karakter dengan huruf besar, huruf kecil, angka, dan simbol.');
            } else {
                setFieldState(passwordInput, null, true, '');
            }

            if (passwordProgressBar) {
                passwordProgressBar.className = `h-full rounded-full transition-all duration-300 ${
                    strength < 60 ? 'bg-rose-400' : strength < 100 ? 'bg-amber-400' : 'bg-emerald-500'
                }`;
            }

            const confirmPercent = confirmationSimilarityPercent(password, confirmation);

            if (confirmation.length === 0) {
                setFieldState(passwordConfirmationInput, null, true, '');
            } else if (confirmation !== password) {
                setFieldState(passwordConfirmationInput, null, false, 'Konfirmasi password belum sama.');
            } else {
                setFieldState(passwordConfirmationInput, null, true, '');
            }

            const confirmMatchPercent = confirmation === password && confirmation.length > 0 ? 100 : confirmPercent;
            updateProgressBar(passwordConfirmProgressBar, passwordConfirmProgressLabel, confirmMatchPercent, 'Kecocokan konfirmasi');
            if (passwordConfirmProgressBar) {
                passwordConfirmProgressBar.className = `h-full rounded-full transition-all duration-300 ${
                    confirmMatchPercent < 100 ? 'bg-amber-400' : 'bg-emerald-500'
                }`;
            }
        }

        function applySubmittingState(isLoading, text) {
            if (!registerSubmit) return;
            registerSubmit.disabled = isLoading;
            registerSubmit.textContent = text;
        }

        function collectErrorMessage(payload) {
            if (!payload) return '';
            if (typeof payload.message === 'string' && payload.message.trim() !== '') return payload.message;
            if (payload.errors && typeof payload.errors === 'object') {
                const firstKey = Object.keys(payload.errors)[0];
                if (firstKey && Array.isArray(payload.errors[firstKey]) && payload.errors[firstKey][0]) {
                    return payload.errors[firstKey][0];
                }
            }
            return '';
        }

        function renderCitySuggestions(items) {
            if (!aiCitySuggestions) return;
            aiCitySuggestions.innerHTML = '';

            if (!Array.isArray(items) || items.length === 0) {
                aiCitySuggestions.classList.add('hidden');
                return;
            }

            items.forEach((item) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'rounded-full border border-rose-200 bg-white px-3 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-50';
                button.textContent = item;
                button.addEventListener('click', () => {
                    if (cityInput) cityInput.value = item;
                    aiCitySuggestions.classList.add('hidden');
                    if (aiCityFeedback) {
                        aiCityFeedback.textContent = '';
                    }
                });
                aiCitySuggestions.appendChild(button);
            });

            aiCitySuggestions.classList.remove('hidden');
            aiCitySuggestions.classList.add('flex');
        }

        async function suggestCityWithGroq(auto = false) {
            const raw = (cityInput?.value || '').trim();
            if (!raw || raw.length < 3) {
                renderCitySuggestions([]);
                if (aiCityFeedback) {
                    aiCityFeedback.textContent = 'Isi minimal 3 karakter agar AI bisa membantu.';
                    aiCityFeedback.className = 'mt-2 text-xs text-amber-600';
                }
                return;
            }

            if (aiCityFeedback) {
                aiCityFeedback.textContent = auto ? 'Mencari sugesti wilayah...' : 'AI sedang merapikan nama wilayah...';
                aiCityFeedback.className = 'mt-2 text-xs text-slate-500';
            }

            try {
                const response = await fetch('{{ route('register.ai.city') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    },
                    body: JSON.stringify({ query: raw }),
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(collectErrorMessage(payload) || payload.message || 'AI belum bisa memproses data wilayah.');
                }

                const normalizedCity = (payload.kota_kabupaten || '').toString().trim();
                const suggestions = Array.isArray(payload.suggestions) ? payload.suggestions : [];
                renderCitySuggestions(suggestions);

                if (!auto && cityInput && normalizedCity) {
                    cityInput.value = normalizedCity;
                }
                if (aiCityFeedback) {
                    aiCityFeedback.textContent = suggestions.length > 0
                        ? 'Pilih saran kota/kabupaten di bawah.'
                        : (normalizedCity ? `Saran AI: ${normalizedCity}` : 'AI tidak memberi saran baru. Gunakan data wilayah Anda.');
                    aiCityFeedback.className = 'mt-2 text-xs text-emerald-600';
                }
            } catch (error) {
                renderCitySuggestions([]);
                if (aiCityFeedback) {
                    aiCityFeedback.textContent = error.message || 'Gagal memakai AI Groq.';
                    aiCityFeedback.className = 'mt-2 text-xs text-rose-600';
                }
            }
        }

        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const inputId = button.getAttribute('data-toggle-password');
                const input = document.getElementById(inputId);
                if (!input) return;
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
                const icon = button.querySelector('[data-eye-icon]');
                if (icon) {
                    icon.innerHTML = isPassword
                        ? '<path d="M3 3l18 18"></path><path d="M10.6 10.6A3 3 0 0 0 12 15a3 3 0 0 0 2.39-1.2"></path><path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a18.7 18.7 0 0 1-3.2 4.2"></path><path d="M6.7 6.7C3.8 8.4 2 12 2 12s3.5 6 10 6c1.6 0 3-.3 4.2-.8"></path>'
                        : '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path><circle cx="12" cy="12" r="3"></circle>';
                }
            });
        });

        passwordInput?.addEventListener('input', validatePasswords);
        passwordConfirmationInput?.addEventListener('input', validatePasswords);
        passwordInput?.addEventListener('input', () => {
            if (!passwordTooltip) return;
            const password = passwordInput?.value ?? '';
            if (!password || strongPasswordRegex.test(password)) {
                passwordTooltip.classList.add('hidden');
                return;
            }
            passwordTooltip.classList.remove('hidden');
            if (passwordTooltipTimer) clearTimeout(passwordTooltipTimer);
            passwordTooltipTimer = setTimeout(() => {
                passwordTooltip.classList.add('hidden');
            }, 1200);
        });
        passwordInput?.addEventListener('blur', () => {
            if (!passwordTooltip) return;
            passwordTooltip.classList.add('hidden');
        });
        passwordConfirmationInput?.addEventListener('input', () => {
            if (!passwordConfirmationTooltip) return;
            const password = passwordInput?.value ?? '';
            const confirmation = passwordConfirmationInput?.value ?? '';
            if (!confirmation || confirmation === password) {
                passwordConfirmationTooltip.classList.add('hidden');
                return;
            }
            passwordConfirmationTooltip.classList.remove('hidden');
            if (passwordConfirmationTooltipTimer) clearTimeout(passwordConfirmationTooltipTimer);
            passwordConfirmationTooltipTimer = setTimeout(() => {
                passwordConfirmationTooltip.classList.add('hidden');
            }, 1200);
        });
        passwordConfirmationInput?.addEventListener('blur', () => {
            if (!passwordConfirmationTooltip) return;
            passwordConfirmationTooltip.classList.add('hidden');
        });

        if (registerForm && registerSubmit) {
            const submitDefaultText = registerSubmit.textContent;

            registerForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (isSubmitting) return;

                isSubmitting = true;
                isSubmissionDone = false;
                beaconSent = false;
                applySubmittingState(true, 'Mengirim registrasi...');

                const formData = new FormData(registerForm);

                try {
                    const response = await fetch(registerForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content') || '',
                        },
                        body: formData,
                        keepalive: true,
                    });

                    const payload = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw new Error(collectErrorMessage(payload) || 'Registrasi gagal. Silakan cek data Anda.');
                    }

                    isSubmissionDone = true;
                    applySubmittingState(true, 'Registrasi berhasil.');

                    const email = (payload.verification_email || formData.get('email') || '').toString().trim();
                    const loginUrl = payload.redirect || '{{ route('login') }}';
                    const message = email
                        ? `Akun telah terdaftar. Cek email ${email} untuk verifikasi akun agar dapat digunakan.`
                        : 'Akun telah terdaftar. Cek email Anda untuk verifikasi akun agar dapat digunakan.';

                    window.hbAlert?.({
                        type: 'success',
                        title: 'Informasi',
                        message,
                        actionLabel: 'Ke Halaman Login',
                        actionUrl: loginUrl,
                        actionTarget: '_self',
                    });

                    redirectTimer = window.setTimeout(() => {
                        window.location.assign(loginUrl);
                    }, 5000);
                } catch (error) {
                    isSubmitting = false;
                    applySubmittingState(false, submitDefaultText);
                    window.hbAlert?.({
                        type: 'error',
                        title: 'Failed!',
                        message: error.message || 'Terjadi kesalahan saat registrasi.',
                    });
                }
            });

            window.addEventListener('pagehide', () => {
                if (redirectTimer) {
                    window.clearTimeout(redirectTimer);
                }
                if (!isSubmitting || isSubmissionDone || beaconSent || !navigator.sendBeacon) return;
                const beaconData = new URLSearchParams(new FormData(registerForm));
                beaconSent = navigator.sendBeacon(registerForm.action, beaconData);
            });
        }

        cityInput?.addEventListener('input', () => {
            if (citySuggestDebounce) window.clearTimeout(citySuggestDebounce);
            citySuggestDebounce = window.setTimeout(() => {
                suggestCityWithGroq(true);
            }, 550);
        });
        cityInput?.addEventListener('blur', () => {
            window.setTimeout(() => {
                aiCitySuggestions?.classList.add('hidden');
            }, 180);
        });

        validatePasswords();
    </script>
</x-layouts.guest>
