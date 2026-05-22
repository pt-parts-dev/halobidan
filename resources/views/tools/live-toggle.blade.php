<x-layouts.guest title="Env Toggle Local / Live">
    <style>
        .env-toggle-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1rem;
        }
        .env-toggle-card {
            width: min(680px, 100%);
            border-radius: 1.25rem;
            border: 1px solid #f3c6dc;
            background: #fff;
            box-shadow: 0 24px 52px rgba(190, 24, 93, 0.14);
            padding: 1.25rem;
        }
        .env-toggle-title {
            font-size: 1.45rem;
            line-height: 1.2;
            font-weight: 800;
            color: #1f2937;
            margin: 0;
        }
        .env-toggle-subtitle {
            margin: .45rem 0 0;
            color: #64748b;
            font-size: .95rem;
        }
        .env-current {
            margin-top: 1rem;
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            border-radius: 999px;
            padding: .45rem .85rem;
            background: #fff1f7;
            color: #be185d;
            border: 1px solid #f7bfd8;
            font-size: .86rem;
            font-weight: 700;
        }
        .env-options {
            margin-top: 1rem;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .7rem;
        }
        .env-option {
            position: relative;
            border: 1px solid #f5bfd8;
            border-radius: 1rem;
            background: #fff;
            padding: .95rem;
            cursor: pointer;
        }
        .env-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .env-option:has(input:checked) {
            border-color: #ec4899;
            box-shadow: inset 0 0 0 1px #ec4899;
            background: #fff8fc;
        }
        .env-option-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
        }
        .env-option-title {
            margin: 0;
            color: #111827;
            font-weight: 800;
            font-size: 1rem;
        }
        .env-chip {
            border-radius: 999px;
            padding: .23rem .55rem;
            border: 1px solid #f0bfd7;
            background: #fff;
            color: #be185d;
            font-size: .73rem;
            font-weight: 700;
        }
        .env-option-desc {
            margin: .55rem 0 0;
            color: #64748b;
            font-size: .85rem;
            line-height: 1.35;
        }
        .env-summary {
            margin-top: 1rem;
            border: 1px solid #f6dbe8;
            background: #fffafc;
            border-radius: 1rem;
            padding: .85rem;
            display: grid;
            gap: .55rem;
        }
        .env-summary-row {
            display: grid;
            grid-template-columns: 115px 1fr;
            gap: .65rem;
            font-size: .88rem;
            align-items: start;
        }
        .env-summary-label {
            color: #6b7280;
            font-weight: 700;
        }
        .env-summary-value {
            color: #111827;
            overflow-wrap: anywhere;
        }
        .env-input {
            width: 100%;
            border: 1px solid #f1bfd8;
            border-radius: .7rem;
            padding: .5rem .65rem;
            font-size: .88rem;
            color: #111827;
            background: #fff;
        }
        .env-input:disabled {
            background: #f9f9fb;
            color: #9ca3af;
            cursor: not-allowed;
        }
        .env-actions {
            margin-top: 1rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .7rem;
        }
        .env-btn {
            border-radius: .95rem;
            border: 1px solid #f4b5d3;
            padding: .72rem 1rem;
            font-weight: 800;
            font-size: .95rem;
            cursor: pointer;
        }
        .env-btn-primary {
            background: linear-gradient(135deg, #f72585 0%, #ec4899 100%);
            border-color: #ec4899;
            color: #fff;
        }
        .env-btn-ghost {
            background: #fff;
            color: #be185d;
        }
        .env-alert {
            margin-top: 1rem;
            border-radius: .9rem;
            padding: .7rem .85rem;
            font-size: .9rem;
            font-weight: 600;
        }
        .env-alert-success {
            border: 1px solid #98d9ae;
            background: #ecfff2;
            color: #176938;
        }
        .env-alert-error {
            border: 1px solid #f5b3b3;
            background: #fff0f0;
            color: #8f2323;
        }
        @media (max-width: 640px) {
            .env-options,
            .env-actions {
                grid-template-columns: 1fr;
            }
            .env-summary-row {
                grid-template-columns: 1fr;
                gap: .25rem;
            }
        }
    </style>

    <main class="env-toggle-shell">
        <section class="env-toggle-card">
            <h1 class="env-toggle-title">Switch Environment</h1>
            <p class="env-toggle-subtitle">Pilih mode aplikasi lalu simpan. Halaman ini untuk mempermudah ganti <code>local</code> dan <code>live</code>.</p>

            <div class="env-current">
                Mode aktif: <strong>{{ strtoupper($activeMode) }}</strong>
            </div>

            @if ($status === 'success' && $message)
                <div class="env-alert env-alert-success">{{ $message }}</div>
            @elseif ($status === 'error' && $message)
                <div class="env-alert env-alert-error">{{ $message }}</div>
            @endif

            <form method="POST" action="{{ route('env.live') }}" id="envToggleForm">
                @csrf
                <div class="env-options">
                    <label class="env-option">
                        <input type="radio" name="mode" value="local" data-app-url="{{ $localDefaultUrl }}" {{ $activeMode === 'local' ? 'checked' : '' }}>
                        <div class="env-option-head">
                            <h2 class="env-option-title">Local</h2>
                            <span class="env-chip">Development</span>
                        </div>
                        <p class="env-option-desc">`APP_ENV=local`, debug aktif, URL localhost.</p>
                    </label>
                    <label class="env-option">
                        <input type="radio" name="mode" value="live" data-app-url="{{ $liveUrl }}" {{ $activeMode === 'live' ? 'checked' : '' }}>
                        <div class="env-option-head">
                            <h2 class="env-option-title">Live</h2>
                            <span class="env-chip">Production</span>
                        </div>
                        <p class="env-option-desc">`APP_ENV=production`, debug nonaktif, URL domain publik.</p>
                    </label>
                </div>

                <div class="env-summary">
                    <div class="env-summary-row">
                        <span class="env-summary-label">LIVE_URL</span>
                        <input
                            type="url"
                            id="liveUrlInput"
                            name="live_url"
                            class="env-input"
                            value="{{ $liveUrl }}"
                            placeholder="https://halobidan.smartmedic.id"
                        >
                    </div>
                    <div class="env-summary-row">
                        <span class="env-summary-label">APP_URL</span>
                        <span class="env-summary-value" id="appUrlPreview">{{ $appUrl }}</span>
                    </div>
                </div>

                <div class="env-actions">
                    <button type="button" class="env-btn env-btn-ghost" onclick="window.location.reload()">Reset</button>
                    <button type="submit" class="env-btn env-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>

    <script>
        (() => {
            const form = document.getElementById('envToggleForm');
            if (!form) return;

            const appUrlPreview = document.getElementById('appUrlPreview');
            const liveUrlInput = document.getElementById('liveUrlInput');
            const modeRadios = form.querySelectorAll('input[name="mode"]');

            const updateAppUrl = () => {
                const selected = form.querySelector('input[name="mode"]:checked');
                if (!selected || !appUrlPreview) return;
                const isLive = selected.value === 'live';
                if (liveUrlInput) {
                    liveUrlInput.disabled = !isLive;
                }
                const liveUrl = (liveUrlInput?.value || '').trim();
                const selectedUrl = isLive ? (liveUrl || selected.dataset.appUrl || '') : (selected.dataset.appUrl || '');
                appUrlPreview.textContent = selectedUrl;
            };

            modeRadios.forEach((radio) => {
                radio.addEventListener('change', updateAppUrl);
            });
            if (liveUrlInput) {
                liveUrlInput.addEventListener('input', updateAppUrl);
            }

            updateAppUrl();
        })();
    </script>
</x-layouts.guest>
