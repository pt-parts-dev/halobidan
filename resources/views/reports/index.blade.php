<x-layouts.staff
    title="Laporan ANC"
    heading="Laporan ANC"
    description="Filter kunjungan ANC, pasien aktif, risiko kehamilan, dan keterlambatan kontrol."
    :show-topbar="false"
>
    <style>
        .siria-report-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .siria-report-intro,
        .siria-report-filter-card,
        .siria-report-table-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .siria-report-intro {
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(255,248,252,.98));
        }

        .siria-report-breadcrumb {
            color: #f43f9b;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .siria-report-title {
            margin-top: .65rem;
            color: #0f172a;
            font-size: clamp(1.7rem, 2vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .siria-report-subtitle {
            margin-top: .7rem;
            max-width: 58rem;
            color: #64748b;
            font-size: .98rem;
            line-height: 1.7;
        }

        .siria-report-filter-card {
            padding: 1.35rem;
        }

        .siria-report-filter-form {
            display: grid;
            gap: .95rem;
            align-items: end;
        }

        .siria-report-field {
            display: flex;
            flex-direction: column;
            gap: .45rem;
        }

        .siria-report-label {
            color: #475569;
            font-size: .82rem;
            font-weight: 800;
        }

        .siria-report-input,
        .siria-report-select {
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

        .siria-report-input:focus,
        .siria-report-select:focus {
            border-color: #f43f9b;
            box-shadow: 0 0 0 4px rgba(244, 63, 155, 0.12);
        }

        .siria-report-filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
        }

        .siria-report-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            padding: .9rem 1.15rem;
            font-size: .88rem;
            font-weight: 800;
            border: 1px solid transparent;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .siria-report-btn:hover {
            transform: translateY(-1px);
        }

        .siria-report-btn-primary {
            background: #ff1493;
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-report-btn-secondary {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-report-filter-btn {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
            box-shadow: none;
        }

        .siria-report-filter-btn.is-active {
            background: #ff1493;
            color: #fff;
            border-color: #ff1493;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-report-summary-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .siria-report-summary-card {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            padding: 1.15rem 1.2rem;
            color: #0f172a;
            border: 1px solid rgba(255,255,255,.4);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .siria-report-summary-card::after {
            content: "";
            position: absolute;
            inset: auto -18px -30px auto;
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: rgba(255,255,255,.22);
        }

        .siria-report-summary-label {
            position: relative;
            z-index: 1;
            font-size: .82rem;
            font-weight: 800;
            color: rgba(15, 23, 42, 0.72);
        }

        .siria-report-summary-value {
            position: relative;
            z-index: 1;
            margin-top: .55rem;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -.04em;
            color: #0f172a;
        }

        .siria-report-summary-hint {
            position: relative;
            z-index: 1;
            margin-top: .2rem;
            font-size: .78rem;
            color: rgba(15, 23, 42, 0.64);
        }

        .siria-report-summary-total {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        }

        .siria-report-summary-active {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        }

        .siria-report-summary-month {
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        }

        .siria-report-summary-risk {
            background: linear-gradient(135deg, #ffe4e6, #fecdd3);
        }

        .siria-report-summary-late {
            background: linear-gradient(135deg, #ffedd5, #fed7aa);
        }

        .siria-report-export-row {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }

        .siria-report-export-btn {
            background: #fff;
            border-color: #dbe1ea;
            color: #334155;
            box-shadow: none;
        }

        .siria-report-export-btn.is-active {
            background: #ff1493;
            color: #fff;
            border-color: #ff1493;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-report-table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.35rem 1.5rem 1rem;
        }

        .siria-report-table-title {
            color: #0f172a;
            font-size: 1.04rem;
            font-weight: 800;
        }

        .siria-report-table-caption {
            margin-top: .25rem;
            color: #64748b;
            font-size: .88rem;
        }

        .siria-report-table-scroll {
            overflow-x: auto;
        }

        .siria-report-table {
            width: 100%;
            min-width: 980px;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: .92rem;
        }

        .siria-report-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .8rem;
            font-weight: 800;
            padding: 1rem 1.15rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .siria-report-table tbody td {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }

        .siria-report-table tbody tr:hover {
            background: #fdf2f8;
        }

        .siria-report-patient {
            color: #0f172a;
            font-weight: 700;
        }

        .siria-report-diagnosis {
            max-width: 28rem;
            line-height: 1.65;
        }

        .siria-report-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .4rem .78rem;
            font-size: .75rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .siria-report-risk-low {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-report-risk-medium {
            background: #ffedd5;
            color: #c2410c;
        }

        .siria-report-risk-high {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-report-risk-unknown {
            background: #ede9fe;
            color: #6d28d9;
        }

        .siria-report-row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
        }

        .siria-report-row-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .88rem;
            padding: .58rem .82rem;
            font-size: .74rem;
            font-weight: 800;
            text-decoration: none;
        }

        .siria-report-row-print {
            background: #eff6ff;
            color: #2563eb;
        }

        .siria-report-table-footer {
            border-top: 1px solid #eef2f7;
            padding: 1rem 1.35rem;
        }

        .siria-report-empty {
            display: flex;
            min-height: 280px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 2rem;
            text-align: center;
        }

        .siria-report-empty-title {
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .siria-report-empty-text {
            max-width: 28rem;
            color: #64748b;
            font-size: .92rem;
            line-height: 1.7;
        }

        @media (min-width: 920px) {
            .siria-report-filter-form {
                grid-template-columns: minmax(0, 1.2fr) repeat(2, minmax(0, .9fr)) minmax(0, 1fr) auto;
            }
        }

        @media (max-width: 767px) {
            .siria-report-intro,
            .siria-report-filter-card,
            .siria-report-table-head,
            .siria-report-table-footer {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .siria-report-filter-actions,
            .siria-report-export-row {
                flex-direction: column;
            }

            .siria-report-btn,
            .siria-report-row-btn {
                width: 100%;
            }
        }
    </style>

    <div class="siria-report-page">
        <section class="siria-report-intro">
            <h2 class="siria-report-title">Laporan ANC</h2>
            <p class="siria-report-subtitle">
                Ringkas laporan kunjungan ANC, pasien aktif, assessment, risiko kehamilan, dan keterlambatan kontrol dalam satu tampilan yang lebih rapi dan mudah dicetak.
            </p>
        </section>

        <section class="siria-report-filter-card">
            <form method="GET" class="siria-report-filter-form">
                <label class="siria-report-field">
                    <span class="siria-report-label">Pasien</span>
                    <select name="patient_id" class="siria-report-select">
                        <option value="">Semua pasien</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" @selected(($filters['patient_id'] ?? null) == $patient->id)>{{ $patient->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="siria-report-field">
                    <span class="siria-report-label">Tanggal Mulai</span>
                    <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}" class="siria-report-input">
                </label>

                <label class="siria-report-field">
                    <span class="siria-report-label">Tanggal Selesai</span>
                    <input type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}" class="siria-report-input">
                </label>

                <label class="siria-report-field">
                    <span class="siria-report-label">Kategori Risiko</span>
                    <select name="kategori_risiko" class="siria-report-select">
                        <option value="">Semua kategori risiko</option>
                        <option value="rendah" @selected(($filters['kategori_risiko'] ?? null) === 'rendah')>Rendah</option>
                        <option value="sedang" @selected(($filters['kategori_risiko'] ?? null) === 'sedang')>Sedang</option>
                        <option value="tinggi" @selected(($filters['kategori_risiko'] ?? null) === 'tinggi')>Tinggi</option>
                        <option value="tidak_terdeteksi" @selected(($filters['kategori_risiko'] ?? null) === 'tidak_terdeteksi')>Tidak Terdeteksi</option>
                    </select>
                </label>

                <div class="siria-report-filter-actions">
                    <button type="submit" data-report-filter-button="apply" class="siria-report-btn siria-report-filter-btn is-active">Terapkan Filter</button>
                    <a href="{{ route('reports.index') }}" data-report-filter-button="reset" class="siria-report-btn siria-report-filter-btn">Reset</a>
                </div>
            </form>
        </section>

        <section class="siria-report-summary-grid">
            <article class="siria-report-summary-card siria-report-summary-total">
                <div class="siria-report-summary-label">Jumlah kunjungan ANC</div>
                <div class="siria-report-summary-value">{{ $summary['jumlah_kunjungan'] }}</div>
                <div class="siria-report-summary-hint">Seluruh kunjungan sesuai filter aktif</div>
            </article>
            <article class="siria-report-summary-card siria-report-summary-active">
                <div class="siria-report-summary-label">Pasien aktif</div>
                <div class="siria-report-summary-value">{{ $summary['pasien_aktif'] }}</div>
                <div class="siria-report-summary-hint">Ibu hamil aktif dalam sistem</div>
            </article>
            <article class="siria-report-summary-card siria-report-summary-month">
                <div class="siria-report-summary-label">ANC bulan ini</div>
                <div class="siria-report-summary-value">{{ $summary['kunjungan_bulan_ini'] }}</div>
                <div class="siria-report-summary-hint">Kunjungan pada bulan berjalan</div>
            </article>
            <article class="siria-report-summary-card siria-report-summary-risk">
                <div class="siria-report-summary-label">Risiko tinggi</div>
                <div class="siria-report-summary-value">{{ $summary['risiko_tinggi'] }}</div>
                <div class="siria-report-summary-hint">Perlu tindak lanjut lebih intensif</div>
            </article>
            <article class="siria-report-summary-card siria-report-summary-late">
                <div class="siria-report-summary-label">Terlambat kontrol</div>
                <div class="siria-report-summary-value">{{ $summary['terlambat_kontrol'] }}</div>
                <div class="siria-report-summary-hint">Jadwal kontrol yang sudah terlewat</div>
            </article>
        </section>

        <section class="siria-report-export-row">
            <a href="{{ route('reports.monthly.pdf', ['bulan' => now()->format('Y-m')]) }}" data-report-export-button="monthly" class="siria-report-btn siria-report-export-btn is-active">
                Export laporan bulanan
            </a>
            <a href="{{ route('reports.high-risk.pdf') }}" data-report-export-button="high-risk" class="siria-report-btn siria-report-export-btn">
                Export pasien risiko tinggi
            </a>
            <a href="{{ route('reports.export.csv', request()->query()) }}" data-report-export-button="csv" class="siria-report-btn siria-report-export-btn">
                Export CSV
            </a>
        </section>

        <section class="siria-report-table-card">
            <div class="siria-report-table-head">
                <div>
                    <h3 class="siria-report-table-title">Rekap Kunjungan ANC</h3>
                    <p class="siria-report-table-caption">Daftar kunjungan ANC yang siap dibuka, ditinjau, dan dicetak berdasarkan filter laporan aktif.</p>
                </div>
            </div>

            @if ($visits->count())
                <div class="siria-report-table-scroll">
                    <table class="siria-report-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Bidan</th>
                                <th>Diagnosis</th>
                                <th>Risiko</th>
                                <th>Cetak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($visits as $visit)
                                @php
                                    $riskClass = match ($visit->kategori_risiko) {
                                        'tinggi' => 'siria-report-risk-high',
                                        'sedang' => 'siria-report-risk-medium',
                                        'tidak_terdeteksi' => 'siria-report-risk-unknown',
                                        default => 'siria-report-risk-low',
                                    };
                                @endphp
                                <tr>
                                    <td>{{ optional($visit->tanggal_kunjungan)->translatedFormat('d M Y') }}</td>
                                    <td class="siria-report-patient">{{ $visit->patient?->nama_lengkap }}</td>
                                    <td>{{ $visit->bidan?->name }}</td>
                                    <td class="siria-report-diagnosis">{{ \Illuminate\Support\Str::limit($visit->assessment_otomatis ?: $visit->diagnosis ?: '-', 72) }}</td>
                                    <td>
                                        <span class="siria-report-badge {{ $riskClass }}">
                                            {{ str($visit->kategori_risiko)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="siria-report-row-actions">
                                            <a href="{{ route('print.visit', $visit) }}" class="siria-report-row-btn siria-report-row-print">PDF</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="siria-report-table-footer">
                    {{ $visits->links() }}
                </div>
            @else
                <div class="siria-report-empty">
                    <div class="siria-report-empty-title">Belum ada data laporan.</div>
                    <div class="siria-report-empty-text">
                        Coba ubah filter pasien, rentang tanggal, atau kategori risiko untuk menampilkan data laporan ANC dari database.
                    </div>
                </div>
            @endif
        </section>
    </div>

    <script>
        (() => {
            const filterButtons = Array.from(document.querySelectorAll('[data-report-filter-button]'));
            const filterStorageKey = 'siria-report-active-filter';
            const exportButtons = Array.from(document.querySelectorAll('[data-report-export-button]'));
            const exportStorageKey = 'siria-report-active-export';

            const setActiveFilterButton = (activeKey) => {
                filterButtons.forEach((button) => {
                    button.classList.toggle('is-active', button.dataset.reportFilterButton === activeKey);
                });
            };

            const setActiveExportButton = (activeKey) => {
                exportButtons.forEach((button) => {
                    button.classList.toggle('is-active', button.dataset.reportExportButton === activeKey);
                });
            };

            try {
                const savedActiveFilterKey = sessionStorage.getItem(filterStorageKey);
                const savedActiveExportKey = sessionStorage.getItem(exportStorageKey);
                if (savedActiveFilterKey) {
                    setActiveFilterButton(savedActiveFilterKey);
                }
                if (savedActiveExportKey) {
                    setActiveExportButton(savedActiveExportKey);
                }
            } catch (error) {
                // sessionStorage can be unavailable in strict browser modes.
            }

            filterButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const activeKey = button.dataset.reportFilterButton;
                    setActiveFilterButton(activeKey);

                    try {
                        sessionStorage.setItem(filterStorageKey, activeKey);
                    } catch (error) {
                        // The visual state still updates for the current page.
                    }
                });
            });

            exportButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const activeKey = button.dataset.reportExportButton;
                    setActiveExportButton(activeKey);

                    try {
                        sessionStorage.setItem(exportStorageKey, activeKey);
                    } catch (error) {
                        // The visual state still updates for the current page.
                    }
                });
            });
        })();
    </script>
</x-layouts.staff>
