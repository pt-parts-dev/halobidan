<x-layouts.staff
    title="Riwayat Kunjungan"
    heading="Riwayat Kunjungan ANC"
    description="Filter kunjungan berdasarkan nama pasien, tanggal, dan status risiko, lalu buka detail untuk melihat hasil lengkap."
    :show-topbar="false"
>
    <style>
        .siria-visit-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .siria-visit-intro,
        .siria-visit-filter-card,
        .siria-visit-table-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .siria-visit-intro {
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(255,248,252,.98));
        }

        .siria-visit-title {
            color: #0f172a;
            font-size: clamp(1.7rem, 2vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .siria-visit-subtitle {
            margin-top: .7rem;
            max-width: 58rem;
            color: #64748b;
            font-size: .98rem;
            line-height: 1.7;
        }

        .siria-visit-filter-card {
            padding: 1rem;
        }

        .siria-visit-filter-form {
            display: grid;
            gap: .75rem;
            align-items: center;
        }

        .siria-visit-field {
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .siria-visit-input,
        .siria-visit-select {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #0f172a;
            min-height: 3rem;
            padding: .85rem 1rem;
            font-size: .9rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .siria-visit-input:focus,
        .siria-visit-select:focus {
            border-color: #f43f9b;
            box-shadow: 0 0 0 4px rgba(244, 63, 155, 0.12);
        }

        .siria-visit-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .65rem;
        }

        .siria-visit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            min-height: 3rem;
            padding: .85rem 1.05rem;
            font-size: .86rem;
            font-weight: 800;
            border: 1px solid transparent;
            text-decoration: none;
            transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease, color .2s ease;
        }

        .siria-visit-btn-primary {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 14px 28px rgba(255, 20, 147, 0.2);
        }

        .siria-visit-btn-secondary {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-visit-btn.is-active {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 14px 28px rgba(255, 20, 147, 0.2);
        }

        .siria-visit-table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.35rem 1.5rem 1rem;
        }

        .siria-visit-table-title {
            color: #0f172a;
            font-size: 1.04rem;
            font-weight: 800;
        }

        .siria-visit-table-caption {
            margin-top: .25rem;
            color: #64748b;
            font-size: .88rem;
        }

        .siria-visit-table-scroll {
            overflow-x: auto;
        }

        .siria-visit-table {
            width: 100%;
            min-width: 920px;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: .92rem;
        }

        .siria-visit-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .8rem;
            font-weight: 800;
            padding: 1rem 1.15rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .siria-visit-table tbody td {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }

        .siria-visit-table tbody tr:hover {
            background: #fdf2f8;
        }

        .siria-visit-name {
            color: #0f172a;
            font-weight: 700;
        }

        .siria-visit-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .4rem .78rem;
            font-size: .75rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .siria-visit-risk-low {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-visit-risk-medium {
            background: #ffedd5;
            color: #c2410c;
        }

        .siria-visit-risk-high {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-visit-risk-unknown {
            background: #ede9fe;
            color: #6d28d9;
        }

        .siria-visit-row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
        }

        .siria-visit-row-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .88rem;
            padding: .58rem .8rem;
            font-size: .74rem;
            font-weight: 800;
            text-decoration: none;
        }

        .siria-visit-detail-btn {
            background: #eef2ff;
            color: #4338ca;
        }

        .siria-visit-print-btn {
            background: #eff6ff;
            color: #2563eb;
        }

        .siria-visit-table-footer {
            border-top: 1px solid #eef2f7;
            padding: 1rem 1.35rem;
        }

        .siria-visit-results {
            transition: opacity .18s ease;
        }

        .siria-visit-results.is-loading {
            pointer-events: none;
        }

        .siria-visit-skeleton-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            overflow: hidden;
        }

        .siria-visit-skeleton-head {
            padding: 1.2rem 1.35rem .9rem;
            border-bottom: 1px solid #eef2f7;
            display: grid;
            gap: .55rem;
        }

        .siria-visit-skeleton-body {
            padding: 1rem 1.35rem 1.3rem;
            display: grid;
            gap: .72rem;
        }

        .siria-visit-skeleton-line {
            height: .78rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f8fafc 37%, #e2e8f0 63%);
            background-size: 400% 100%;
            animation: siriaVisitSkeletonShift 1.25s ease-in-out infinite;
        }

        .siria-visit-skeleton-line.title { width: 30%; height: 1rem; }
        .siria-visit-skeleton-line.caption { width: 52%; }

        @keyframes siriaVisitSkeletonShift {
            0% { background-position: 100% 50%; }
            100% { background-position: 0 50%; }
        }

        .siria-visit-empty {
            display: flex;
            min-height: 280px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 2rem;
            text-align: center;
        }

        .siria-visit-empty-title {
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .siria-visit-empty-text {
            max-width: 28rem;
            color: #64748b;
            font-size: .92rem;
            line-height: 1.7;
        }

        @media (min-width: 768px) {
            .siria-visit-filter-form {
                grid-template-columns: minmax(0, 1fr) 220px auto;
            }
        }
    </style>

    <div class="siria-visit-page">
        <section class="siria-visit-intro">
            <h2 class="siria-visit-title">Riwayat Kunjungan ANC</h2>
            <p class="siria-visit-subtitle">
                Filter kunjungan berdasarkan nama pasien, tanggal, dan status risiko, lalu buka detail untuk melihat hasil lengkap.
            </p>
        </section>

        <section class="siria-visit-filter-card">
            @php
                $activeVisitAction = ($filters['periode'] ?? '') === 'bulan_ini' ? 'month' : null;
            @endphp

            <form method="GET" action="{{ route('staff.visits.index') }}" class="siria-visit-filter-form" data-visit-filter-form data-no-loader>
                <input type="hidden" name="periode" value="{{ $filters['periode'] ?? '' }}" data-visit-period-filter>

                <label class="siria-visit-field">
                    <input
                        type="search"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        class="siria-visit-input"
                        placeholder="Cari nama pasien"
                        aria-label="Cari nama pasien"
                        data-visit-auto-search
                    >
                </label>

                <label class="siria-visit-field">
                    <select name="kategori_risiko" class="siria-visit-select" aria-label="Filter risiko" data-visit-auto-filter>
                        <option value="">Semua risiko</option>
                        @foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'tidak_terdeteksi' => 'Tidak Terdeteksi'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['kategori_risiko'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="siria-visit-actions">
                    <button type="submit" data-visit-action="search" class="siria-visit-btn siria-visit-btn-secondary {{ $activeVisitAction === 'search' ? 'is-active' : '' }}">Cari</button>
                    <a href="{{ route('staff.visits.index', ['periode' => 'bulan_ini']) }}" data-visit-action="month" data-visit-filter-link data-no-loader class="siria-visit-btn siria-visit-btn-secondary {{ $activeVisitAction === 'month' ? 'is-active' : '' }}">Bulan Ini</a>
                    <a href="{{ route('staff.visits.index', ['show' => 'all']) }}" data-visit-action="all" data-visit-filter-link data-no-loader class="siria-visit-btn siria-visit-btn-secondary {{ $activeVisitAction === 'all' ? 'is-active' : '' }}">Semua</a>
                    <a href="{{ route('staff.visits.index') }}" data-visit-action="reset" data-visit-filter-link data-no-loader class="siria-visit-btn siria-visit-btn-secondary {{ $activeVisitAction === 'reset' ? 'is-active' : '' }}">Reset</a>
                </div>
            </form>
        </section>

        <div class="siria-visit-results" data-visit-results data-no-loader-scope aria-live="polite">
            @if ($shouldShowVisits)
                <section class="siria-visit-table-card">
                    <div class="siria-visit-table-head">
                        <div>
                            <h3 class="siria-visit-table-title">Daftar Kunjungan ANC</h3>
                            <p class="siria-visit-table-caption">Data kunjungan terbaru dari database aktif, lengkap dengan tekanan darah, bidan, dan risiko.</p>
                        </div>
                    </div>

                    @if ($visits->count())
                        <div class="siria-visit-table-scroll">
                            <table class="siria-visit-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Pasien</th>
                                        <th>Tekanan Darah</th>
                                        <th>Bidan</th>
                                        <th>Risiko</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($visits as $visit)
                                        @php
                                            $riskClass = match ($visit->kategori_risiko) {
                                                'tinggi' => 'siria-visit-risk-high',
                                                'sedang' => 'siria-visit-risk-medium',
                                                'tidak_terdeteksi' => 'siria-visit-risk-unknown',
                                                default => 'siria-visit-risk-low',
                                            };
                                        @endphp
                                        <tr>
                                            <td>{{ optional($visit->tanggal_kunjungan)->translatedFormat('d M Y') }}</td>
                                            <td class="siria-visit-name">{{ $visit->patient?->nama_lengkap }}</td>
                                            <td>{{ $visit->tekanan_darah ?: '-' }}</td>
                                            <td>{{ $visit->bidan?->name ?: '-' }}</td>
                                            <td>
                                                <span class="siria-visit-badge {{ $riskClass }}">
                                                    {{ str($visit->kategori_risiko)->replace('_', ' ')->title() }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="siria-visit-row-actions">
                                                    <a href="{{ route('staff.visits.show', $visit) }}" class="siria-visit-row-btn siria-visit-detail-btn">Detail</a>
                                                    <a href="{{ route('staff.visits.print', $visit) }}" class="siria-visit-row-btn siria-visit-print-btn">Cetak</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="siria-visit-table-footer">
                            {{ $visits->links() }}
                        </div>
                    @else
                        <div class="siria-visit-empty">
                            <div class="siria-visit-empty-title">Belum ada kunjungan ANC.</div>
                            <div class="siria-visit-empty-text">
                                Data kunjungan akan tampil di sini setelah pemeriksaan ANC dicatat oleh bidan.
                            </div>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('[data-visit-filter-form]');
            var searchInput = document.querySelector('[data-visit-auto-search]');
            var riskSelect = document.querySelector('[data-visit-auto-filter]');
            var periodInput = document.querySelector('[data-visit-period-filter]');
            var results = document.querySelector('[data-visit-results]');
            var filterLinks = Array.from(document.querySelectorAll('[data-visit-filter-link]'));

            if (!form || !searchInput || !riskSelect || !periodInput || !results) {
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

            var buildUrlFromForm = function () {
                var params = new URLSearchParams(new FormData(form));
                cleanParams(params);

                return form.action + (params.toString() ? '?' + params.toString() : '');
            };

            var syncFormFromUrl = function (targetUrl) {
                var url = new URL(targetUrl, window.location.origin);

                searchInput.value = url.searchParams.get('q') || '';
                riskSelect.value = url.searchParams.get('kategori_risiko') || '';
                periodInput.value = url.searchParams.get('periode') || '';
            };

            var setActiveButton = function (activeAction) {
                form.querySelectorAll('[data-visit-action]').forEach(function (button) {
                    button.classList.toggle('is-active', button.dataset.visitAction === activeAction);
                });
            };

            var renderVisitSkeleton = function () {
                return [
                    '<section class="siria-visit-skeleton-card" aria-hidden="true">',
                    '<div class="siria-visit-skeleton-head">',
                    '<div class="siria-visit-skeleton-line title"></div>',
                    '<div class="siria-visit-skeleton-line caption"></div>',
                    '</div>',
                    '<div class="siria-visit-skeleton-body">',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '<div class="siria-visit-skeleton-line"></div>',
                    '</div>',
                    '</section>'
                ].join('');
            };

            var loadVisitResults = function (targetUrl, activeAction) {
                window.clearTimeout(submitTimer);
                setActiveButton(activeAction || null);
                results.classList.add('is-loading');
                results.innerHTML = renderVisitSkeleton();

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
                            throw new Error('Gagal memuat hasil pencarian.');
                        }

                        return response.text();
                    })
                    .then(function (html) {
                        if (currentRequestNumber !== requestNumber) {
                            return;
                        }

                        var nextDocument = new DOMParser().parseFromString(html, 'text/html');
                        var nextResults = nextDocument.querySelector('[data-visit-results]');

                        if (!nextResults) {
                            window.location.href = targetUrl;
                            return;
                        }

                        results.innerHTML = nextResults.innerHTML;
                        syncFormFromUrl(targetUrl);

                    })
                    .catch(function (error) {
                        if (error.name !== 'AbortError') {
                            window.location.href = targetUrl;
                        }
                    })
                    .finally(function () {
                        if (currentRequestNumber === requestNumber) {
                            results.classList.remove('is-loading');
                            activeRequest = null;
                            setActiveButton(activeAction || null);
                        }
                    });
            };

            var scheduleSubmit = function () {
                window.clearTimeout(submitTimer);
                submitTimer = window.setTimeout(function () {
                    loadVisitResults(buildUrlFromForm());
                }, 450);
            };

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                loadVisitResults(buildUrlFromForm(), 'search');
            });

            searchInput.addEventListener('input', scheduleSubmit);
            riskSelect.addEventListener('change', function () {
                loadVisitResults(buildUrlFromForm());
            });

            filterLinks.forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    syncFormFromUrl(link.href);
                    loadVisitResults(link.href, link.dataset.visitAction);
                });
            });

            results.addEventListener('click', function (event) {
                var paginationLink = event.target.closest('.siria-visit-table-footer a[href]');

                if (!paginationLink) {
                    return;
                }

                event.preventDefault();
                loadVisitResults(paginationLink.href);
            });
        });
    </script>
</x-layouts.staff>
