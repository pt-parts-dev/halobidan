<x-layouts.staff
    title="Jadwal ANC"
    heading="Jadwal ANC"
    description="Daftar jadwal kontrol ANC pasien yang sudah dibuat dari hasil pemeriksaan atau input jadwal."
    :show-topbar="false"
>
    <style>
        .siria-schedule-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .siria-schedule-intro,
        .siria-schedule-filter-card,
        .siria-schedule-table-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .siria-schedule-intro {
            padding: 1rem 1.15rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(255,248,252,.98));
        }

        .siria-schedule-title {
            color: #0f172a;
            font-size: clamp(1.35rem, 1.7vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .siria-schedule-subtitle {
            margin-top: .45rem;
            max-width: 58rem;
            color: #64748b;
            font-size: .9rem;
            line-height: 1.55;
        }

        .siria-schedule-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: .75rem;
        }

        .siria-schedule-summary-card {
            border-radius: 1rem;
            padding: .85rem 1rem;
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }

        .siria-schedule-summary-label {
            color: #64748b;
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .siria-schedule-summary-value {
            margin-top: .35rem;
            color: #0f172a;
            font-size: 1.55rem;
            font-weight: 800;
        }

        .siria-schedule-filter-card {
            padding: 1.35rem;
        }

        .siria-schedule-filter-form {
            display: grid;
            gap: .95rem;
            align-items: end;
        }

        .siria-schedule-field {
            display: flex;
            flex-direction: column;
            gap: .45rem;
        }

        .siria-schedule-label {
            color: #475569;
            font-size: .82rem;
            font-weight: 800;
        }

        .siria-schedule-input,
        .siria-schedule-select {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #0f172a;
            padding: .9rem 1rem;
            font-size: .92rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .siria-schedule-input:focus,
        .siria-schedule-select:focus {
            border-color: #ff1493;
            box-shadow: 0 0 0 4px rgba(255, 20, 147, 0.12);
        }

        .siria-schedule-actions,
        .siria-schedule-row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
        }

        .siria-schedule-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            padding: .9rem 1.1rem;
            font-size: .88rem;
            font-weight: 800;
            border: 1px solid transparent;
            text-decoration: none;
        }

        .siria-schedule-btn-primary {
            background: #ff1493;
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-schedule-btn-secondary {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-schedule-filter-btn {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
            transition: background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .2s ease;
        }

        .siria-schedule-filter-btn:hover {
            border-color: #ff1493;
            color: #ff1493;
        }

        .siria-schedule-filter-btn.is-active,
        .siria-schedule-filter-btn.is-active:hover {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-schedule-table-head {
            padding: 1.35rem 1.5rem 1rem;
        }

        .siria-schedule-table-title {
            color: #0f172a;
            font-size: 1.04rem;
            font-weight: 800;
        }

        .siria-schedule-table-caption {
            margin-top: .25rem;
            color: #64748b;
            font-size: .88rem;
        }

        .siria-schedule-table-scroll {
            overflow-x: auto;
        }

        .siria-schedule-table {
            width: 100%;
            min-width: 920px;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: .92rem;
        }

        .siria-schedule-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .8rem;
            font-weight: 800;
            padding: 1rem 1.15rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .siria-schedule-table tbody td {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }

        .siria-schedule-table tbody tr:hover {
            background: #fdf2f8;
        }

        .siria-schedule-name {
            color: #0f172a;
            font-weight: 800;
        }

        .siria-schedule-muted {
            margin-top: .25rem;
            color: #94a3b8;
            font-size: .8rem;
            font-weight: 700;
        }

        .siria-schedule-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .4rem .78rem;
            font-size: .75rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .siria-schedule-status-waiting {
            background: #fef3c7;
            color: #92400e;
        }

        .siria-schedule-status-present,
        .siria-schedule-status-done {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-schedule-status-missed {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-schedule-status-canceled {
            background: #e2e8f0;
            color: #475569;
        }

        .siria-schedule-risk-low {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-schedule-risk-medium {
            background: #ffedd5;
            color: #c2410c;
        }

        .siria-schedule-risk-high {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-schedule-row-detail {
            background: #ff1493;
            color: #fff;
            padding: .6rem .82rem;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-schedule-row-detail:hover {
            background: #e6007e;
            color: #fff;
        }

        .siria-schedule-empty {
            padding: 2rem 1.5rem;
            color: #64748b;
            text-align: center;
        }

        .siria-schedule-table-footer {
            padding: 1rem 1.5rem 1.35rem;
        }

        .siria-schedule-results {
            transition: opacity .18s ease;
        }

        .siria-schedule-results.is-loading {
            pointer-events: none;
        }

        .siria-schedule-loader {
            min-height: 14rem;
            display: grid;
            place-items: center;
            text-align: center;
            gap: .7rem;
            color: #64748b;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.2rem;
        }

        .siria-schedule-spinner {
            width: 2.2rem;
            height: 2.2rem;
            border-radius: 999px;
            border: 3px solid #fbcfe8;
            border-top-color: #ff1493;
            animation: siriaScheduleSpin .85s linear infinite;
        }

        .siria-schedule-loader span {
            font-size: .82rem;
            font-weight: 700;
        }

        @keyframes siriaScheduleSpin {
            to { transform: rotate(360deg); }
        }

        @media (min-width: 920px) {
            .siria-schedule-filter-form {
                grid-template-columns: minmax(0, 1.2fr) repeat(3, minmax(0, .9fr)) auto;
            }
        }

        @media (max-width: 767px) {
            .siria-schedule-intro,
            .siria-schedule-filter-card,
            .siria-schedule-table-head,
            .siria-schedule-table-footer {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .siria-schedule-actions,
            .siria-schedule-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $hasScheduleFilter = collect($filters ?? [])
            ->filter(fn ($value) => filled($value))
            ->isNotEmpty();
        $activeScheduleAction = ($filters['show'] ?? '') === 'all' ? 'all' : null;
    @endphp

    <div class="siria-schedule-page">
        <section class="siria-schedule-intro">
            <h2 class="siria-schedule-title">Jadwal ANC</h2>
            <p class="siria-schedule-subtitle">Pantau jadwal kontrol ANC, pasien yang perlu hadir, dan status kehadiran dalam satu daftar.</p>
        </section>

        <section class="siria-schedule-summary-grid">
            <article class="siria-schedule-summary-card">
                <div class="siria-schedule-summary-label">Total Jadwal</div>
                <div class="siria-schedule-summary-value">{{ $summary['total'] }}</div>
            </article>
            <article class="siria-schedule-summary-card">
                <div class="siria-schedule-summary-label">Hari Ini</div>
                <div class="siria-schedule-summary-value">{{ $summary['today'] }}</div>
            </article>
            <article class="siria-schedule-summary-card">
                <div class="siria-schedule-summary-label">Akan Datang</div>
                <div class="siria-schedule-summary-value">{{ $summary['upcoming'] }}</div>
            </article>
            <article class="siria-schedule-summary-card">
                <div class="siria-schedule-summary-label">Terlambat</div>
                <div class="siria-schedule-summary-value">{{ $summary['overdue'] }}</div>
            </article>
        </section>

        <section class="siria-schedule-filter-card">
            <form action="{{ route('staff.schedules.index') }}" method="GET" class="siria-schedule-filter-form" data-schedule-filter-form data-no-loader>
                <label class="siria-schedule-field">
                    <span class="siria-schedule-label">Cari Pasien</span>
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, NIK, atau nomor HP" class="siria-schedule-input" data-schedule-filter-control>
                </label>

                <label class="siria-schedule-field">
                    <span class="siria-schedule-label">Status</span>
                    <select name="status" class="siria-schedule-select" data-schedule-filter-control>
                        <option value="">Semua status</option>
                        <option value="menunggu" @selected(($filters['status'] ?? null) === 'menunggu')>Menunggu</option>
                        <option value="hadir" @selected(($filters['status'] ?? null) === 'hadir')>Hadir</option>
                        <option value="tidak_hadir" @selected(($filters['status'] ?? null) === 'tidak_hadir')>Tidak hadir</option>
                        <option value="selesai" @selected(($filters['status'] ?? null) === 'selesai')>Selesai</option>
                        <option value="dibatalkan" @selected(($filters['status'] ?? null) === 'dibatalkan')>Dibatalkan</option>
                    </select>
                </label>

                <label class="siria-schedule-field">
                    <span class="siria-schedule-label">Tanggal Mulai</span>
                    <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}" class="siria-schedule-input" data-schedule-filter-control>
                </label>

                <label class="siria-schedule-field">
                    <span class="siria-schedule-label">Tanggal Selesai</span>
                    <input type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}" class="siria-schedule-input" data-schedule-filter-control>
                </label>

                <div class="siria-schedule-actions">
                    <button
                        type="submit"
                        name="show"
                        value="all"
                        class="siria-schedule-btn siria-schedule-filter-btn {{ $activeScheduleAction === 'all' ? 'is-active' : '' }}"
                        data-schedule-show-all
                        data-schedule-action-button
                    >Semua</button>
                    <a href="{{ route('staff.schedules.index') }}" class="siria-schedule-btn siria-schedule-filter-btn" data-schedule-reset data-schedule-action-button data-no-loader>Reset</a>
                </div>
            </form>
        </section>

        <div class="siria-schedule-results" data-schedule-results data-no-loader-scope aria-live="polite">
            @if ($hasScheduleFilter)
                <section class="siria-schedule-table-card">
                    <div class="siria-schedule-table-head">
                        <h3 class="siria-schedule-table-title">Daftar Jadwal Kontrol</h3>
                        <p class="siria-schedule-table-caption">Jadwal diurutkan dari tanggal terdekat.</p>
                    </div>

                    @if ($schedules->count())
                        <div class="siria-schedule-table-scroll">
                            <table class="siria-schedule-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Pasien</th>
                                        <th>Bidan</th>
                                        <th>Status</th>
                                        <th>Risiko</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($schedules as $schedule)
                                        @php
                                            $statusLabel = match ($schedule->status) {
                                                'hadir' => 'Hadir',
                                                'tidak_hadir' => 'Tidak hadir',
                                                'selesai' => 'Selesai',
                                                'dibatalkan' => 'Dibatalkan',
                                                default => 'Menunggu',
                                            };
                                            $statusClass = match ($schedule->status) {
                                                'hadir' => 'siria-schedule-status-present',
                                                'selesai' => 'siria-schedule-status-done',
                                                'tidak_hadir' => 'siria-schedule-status-missed',
                                                'dibatalkan' => 'siria-schedule-status-canceled',
                                                default => 'siria-schedule-status-waiting',
                                            };
                                            $risk = $schedule->patient?->latestVisit?->kategori_risiko;
                                            $riskLabel = match ($risk) {
                                                'tinggi' => 'Risiko Tinggi',
                                                'sedang' => 'Risiko Sedang',
                                                default => 'Risiko Normal',
                                            };
                                            $riskClass = match ($risk) {
                                                'tinggi' => 'siria-schedule-risk-high',
                                                'sedang' => 'siria-schedule-risk-medium',
                                                default => 'siria-schedule-risk-low',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="siria-schedule-name">{{ $schedule->tanggal_kunjungan?->translatedFormat('d M Y') ?? '-' }}</div>
                                                <div class="siria-schedule-muted">{{ $schedule->jam_kunjungan ?: 'Jam belum diisi' }}</div>
                                            </td>
                                            <td>
                                                <div class="siria-schedule-name">{{ $schedule->patient?->nama_lengkap ?? '-' }}</div>
                                                <div class="siria-schedule-muted">{{ $schedule->patient?->nik ?: 'NIK belum diisi' }}</div>
                                            </td>
                                            <td>{{ $schedule->bidan?->name ?? '-' }}</td>
                                            <td><span class="siria-schedule-badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                            <td><span class="siria-schedule-badge {{ $riskClass }}">{{ $riskLabel }}</span></td>
                                            <td>
                                                <div class="siria-schedule-row-actions">
                                                    @if ($schedule->patient)
                                                        <a href="{{ route('staff.patients.show', $schedule->patient) }}" class="siria-schedule-btn siria-schedule-row-detail">Detail</a>
                                                    @else
                                                        <span class="siria-schedule-muted">-</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="siria-schedule-table-footer">
                            {{ $schedules->links() }}
                        </div>
                    @else
                        <div class="siria-schedule-empty">Belum ada jadwal ANC yang cocok dengan filter saat ini.</div>
                    @endif
                </section>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('[data-schedule-filter-form]');
            var results = document.querySelector('[data-schedule-results]');
            var showAll = document.querySelector('[data-schedule-show-all]');
            var reset = document.querySelector('[data-schedule-reset]');
            var controls = Array.from(document.querySelectorAll('[data-schedule-filter-control]'));
            var actionButtons = Array.from(document.querySelectorAll('[data-schedule-action-button]'));

            if (!form || !results) {
                return;
            }

            var submitTimer = null;
            var activeRequest = null;
            var requestNumber = 0;

            var cleanParams = function (params) {
                Array.from(params.keys()).forEach(function (key) {
                    if ((params.get(key) || '').trim() === '') {
                        params.delete(key);
                    }
                });

                return params;
            };

            var buildUrlFromForm = function (submitter) {
                var formData;

                try {
                    formData = submitter ? new FormData(form, submitter) : new FormData(form);
                } catch (error) {
                    formData = new FormData(form);

                    if (submitter && submitter.name) {
                        formData.set(submitter.name, submitter.value);
                    }
                }

                var params = cleanParams(new URLSearchParams(formData));
                return form.action + (params.toString() ? '?' + params.toString() : '');
            };

            var clearControls = function () {
                controls.forEach(function (control) {
                    control.value = '';
                });
            };

            var setActiveButton = function (activeButton) {
                actionButtons.forEach(function (button) {
                    button.classList.toggle('is-active', button === activeButton);
                });
            };

            var renderScheduleSkeleton = function () {
                return [
                    '<section class="siria-schedule-loader" aria-live="polite">',
                    '<div class="siria-schedule-spinner" aria-hidden="true"></div>',
                    '<span>Memuat data jadwal...</span>',
                    '</section>'
                ].join('');
            };

            var loadScheduleResults = function (targetUrl, resetActiveAfterLoad) {
                window.clearTimeout(submitTimer);
                results.classList.add('is-loading');
                results.innerHTML = renderScheduleSkeleton();

                if (activeRequest) {
                    activeRequest.abort();
                }

                activeRequest = new AbortController();
                requestNumber += 1;
                var currentRequestNumber = requestNumber;

                fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: activeRequest.signal,
                })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal memuat jadwal ANC.');
                        }

                        return response.text();
                    })
                    .then(function (html) {
                        if (currentRequestNumber !== requestNumber) {
                            return;
                        }

                        var nextDocument = new DOMParser().parseFromString(html, 'text/html');
                        var nextResults = nextDocument.querySelector('[data-schedule-results]');

                        if (!nextResults) {
                            throw new Error('Area hasil jadwal ANC tidak ditemukan.');
                        }

                        results.innerHTML = nextResults.innerHTML;
                    })
                    .catch(function (error) {
                        if (error.name !== 'AbortError') {
                            console.error(error);
                        }
                    })
                    .finally(function () {
                        if (currentRequestNumber === requestNumber) {
                            results.classList.remove('is-loading');
                            activeRequest = null;

                            if (resetActiveAfterLoad) {
                                setActiveButton(null);
                            }
                        }
                    });
            };

            var scheduleLoad = function () {
                window.clearTimeout(submitTimer);
                submitTimer = window.setTimeout(function () {
                    setActiveButton(null);
                    loadScheduleResults(buildUrlFromForm());
                }, 300);
            };

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                if (event.submitter && event.submitter.matches('[data-schedule-show-all]')) {
                    clearControls();
                    setActiveButton(event.submitter);
                    loadScheduleResults(buildUrlFromForm(event.submitter));
                    return;
                }

                setActiveButton(null);
                loadScheduleResults(buildUrlFromForm());
            });

            controls.forEach(function (control) {
                control.addEventListener('input', scheduleLoad);
                control.addEventListener('change', scheduleLoad);
            });

            if (showAll) {
                showAll.addEventListener('click', function (event) {
                    event.preventDefault();
                    clearControls();
                    setActiveButton(showAll);
                    loadScheduleResults(buildUrlFromForm(showAll));
                });
            }

            if (reset) {
                reset.addEventListener('click', function (event) {
                    event.preventDefault();
                    clearControls();
                    setActiveButton(reset);
                    loadScheduleResults(reset.href, true);
                });
            }

            results.addEventListener('click', function (event) {
                var paginationLink = event.target.closest('.siria-schedule-table-footer a[href]');

                if (!paginationLink) {
                    return;
                }

                if (
                    event.metaKey ||
                    event.ctrlKey ||
                    event.shiftKey ||
                    event.altKey ||
                    event.button !== 0
                ) {
                    return;
                }

                event.preventDefault();
                loadScheduleResults(paginationLink.href);
            });
        });
    </script>
</x-layouts.staff>
