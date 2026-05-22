<x-layouts.staff
    title="Daftar Pasien"
    heading="Daftar Pasien Ibu Hamil"
    description="Kelola data ibu hamil, cari berdasarkan NIK atau nama, lalu buka detail pasien untuk menambah pemeriksaan ANC."
    :show-topbar="false"
    :show-topbar-actions="false"
>
    <style>
        .gp-mobile-topbar {
            position: relative;
            display: none;
            align-items: center;
            min-height: 42px;
            margin-bottom: 10px;
        }

        .gp-mobile-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .gp-mobile-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            color: #0f172a;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .siria-topbar {
            align-items: center;
            padding-block: 1.15rem;
        }

        .siria-topbar-left,
        .siria-topbar-right {
            align-items: center;
        }

        .siria-topbar-title {
            margin-top: 0.15rem;
        }

        .siria-topbar-text {
            margin-top: 0.35rem;
            max-width: 48rem;
        }

        .siria-topbar-meta {
            min-width: 230px;
        }

        .siria-patient-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .siria-toolbar-card,
        .siria-table-card {
            border-radius: 1.75rem;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(226, 232, 240, 0.9);
        }

        .siria-toolbar-card {
            padding: 1.35rem;
        }

        .siria-toolbar {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .siria-toolbar-form {
            display: grid;
            gap: 0.9rem;
            align-items: end;
        }

        .siria-field-group {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .siria-field-label {
            color: #475569;
            font-size: 0.83rem;
            font-weight: 700;
        }

        .siria-input,
        .siria-select {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #0f172a;
            padding: 0.9rem 1rem;
            font-size: 0.92rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .siria-input:focus,
        .siria-select:focus {
            border-color: #f43f9b;
            box-shadow: 0 0 0 4px rgba(244, 63, 155, 0.12);
        }

        .siria-status-dropdown {
            position: relative;
        }

        .siria-status-toggle {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            border-radius: 1rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #0f172a;
            padding: 0.9rem 1rem;
            font-size: 0.92rem;
            text-align: left;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .siria-status-toggle:focus,
        .siria-status-dropdown.is-open .siria-status-toggle {
            border-color: #f43f9b;
            box-shadow: 0 0 0 4px rgba(244, 63, 155, 0.12);
        }

        .siria-status-chevron {
            flex: 0 0 auto;
            color: #0f172a;
        }

        .siria-status-menu {
            position: absolute;
            z-index: 30;
            top: calc(100% + 0.45rem);
            right: 0;
            left: 0;
            display: grid;
            gap: 0.2rem;
            border: 1px solid #dbe1ea;
            border-radius: 0.85rem;
            background: #fff;
            padding: 0.35rem;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
        }

        .siria-status-menu[hidden] {
            display: none;
        }

        .siria-status-option {
            width: 100%;
            border: 0;
            border-radius: 0.65rem;
            background: #fff;
            color: #0f172a;
            padding: 0.68rem 0.85rem;
            text-align: left;
            font-weight: 700;
            cursor: pointer;
        }

        .siria-status-option:hover,
        .siria-status-option.is-selected {
            background: #ff1493;
            color: #fff;
        }

        .siria-toolbar-actions,
        .siria-row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
        }

        .siria-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            padding: 0.9rem 1.1rem;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
            border: 1px solid transparent;
        }

        .siria-btn:hover {
            transform: translateY(-1px);
        }

        .siria-btn-search {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-btn-reset {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-toolbar-actions .siria-btn:active,
        .siria-toolbar-actions .siria-btn.is-pressing,
        .siria-btn-primary:active,
        .siria-btn-primary.is-pressing,
        .siria-btn-empty:active,
        .siria-btn-empty.is-pressing {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 14px 30px rgba(255, 20, 147, 0.18);
        }

        .siria-btn-primary {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-btn-empty {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
            padding-inline: 1.4rem;
        }

        .siria-patient-results {
            transition: opacity 0.18s ease;
        }

        .siria-patient-results.is-loading {
            pointer-events: none;
        }

        .siria-skeleton-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            overflow: hidden;
        }

        .siria-skeleton-head {
            padding: 1.35rem 1.5rem 1rem;
            border-bottom: 1px solid #eef2f7;
            display: grid;
            gap: 0.6rem;
        }

        .siria-skeleton-table {
            padding: 1rem 1.5rem 1.4rem;
            display: grid;
            gap: 0.72rem;
        }

        .siria-skeleton-line {
            height: 0.78rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f8fafc 37%, #e2e8f0 63%);
            background-size: 400% 100%;
            animation: siriaSkeletonShift 1.25s ease-in-out infinite;
        }

        .siria-skeleton-line.title { width: 28%; height: 1rem; }
        .siria-skeleton-line.caption { width: 56%; }

        @keyframes siriaSkeletonShift {
            0% { background-position: 100% 50%; }
            100% { background-position: 0 50%; }
        }

        .siria-table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.35rem 1.5rem 1rem;
        }

        .siria-table-title {
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .siria-table-caption {
            margin-top: 0.25rem;
            color: #64748b;
            font-size: 0.88rem;
        }

        .siria-table-scroll {
            width: 100%;
            overflow: hidden;
        }

        .siria-table {
            min-width: 0;
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: 0.78rem;
            line-height: 1.35;
        }

        .siria-table-col-no { width: 3%; }
        .siria-table-col-rm { width: 10%; }
        .siria-table-col-nik { width: 12.6%; }
        .siria-table-col-name { width: 10%; }
        .siria-table-col-age { width: 4.8%; }
        .siria-table-col-address { width: 11.6%; }
        .siria-table-col-phone { width: 9%; }
        .siria-table-col-pregnancy { width: 8.8%; }
        .siria-table-col-status { width: 6.6%; }
        .siria-table-col-risk { width: 6.8%; }
        .siria-table-col-actions { width: 16.8%; }

        .siria-table th,
        .siria-table td {
            overflow-wrap: anywhere;
        }

        .siria-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.01em;
            padding: 0.72rem 0.65rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: normal;
        }

        .siria-table tbody td {
            padding: 0.72rem 0.65rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }

        .siria-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .siria-table tbody tr:hover {
            background: #fdf2f8;
        }

        .siria-col-name {
            color: #0f172a;
            font-weight: 700;
        }

        .siria-muted {
            color: #64748b;
        }

        .siria-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 0.3rem 0.58rem;
            font-size: 0.66rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .siria-badge-status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-badge-status-inactive {
            background: #e2e8f0;
            color: #475569;
        }

        .siria-badge-risk-low {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-badge-risk-medium {
            background: #ffedd5;
            color: #c2410c;
        }

        .siria-badge-risk-high {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-badge-risk-unknown {
            background: #ede9fe;
            color: #6d28d9;
        }

        .siria-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 2rem;
            border-radius: 0.68rem;
            padding: 0.42rem 0.44rem;
            font-size: 0.66rem;
            font-weight: 800;
            line-height: 1.1;
            text-decoration: none;
            text-align: center;
            border: 1px solid transparent;
            white-space: normal;
        }

        .siria-row-actions {
            display: grid;
            width: 100%;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.38rem;
        }

        .siria-row-actions form {
            min-width: 0;
            margin: 0;
        }

        .siria-action-detail {
            background: #eef2ff;
            color: #4338ca;
        }

        .siria-action-edit {
            background: #eff6ff;
            color: #2563eb;
        }

        .siria-action-anc {
            background: #ecfeff;
            color: #0f766e;
        }

        .siria-action-delete {
            background: #fff1f2;
            color: #e11d48;
        }

        .siria-empty-state {
            display: flex;
            min-height: 320px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 2rem;
            text-align: center;
        }

        .siria-empty-icon {
            display: flex;
            height: 4.75rem;
            width: 4.75rem;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: linear-gradient(135deg, #ffe4f2, #fce7f3);
            color: #ec4899;
        }

        .siria-empty-title {
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .siria-empty-text {
            max-width: 28rem;
            color: #64748b;
            font-size: 0.92rem;
            line-height: 1.7;
        }

        .siria-table-footer {
            border-top: 1px solid #eef2f7;
            padding: 1rem 1.35rem;
        }

        @media (min-width: 768px) {
            .siria-toolbar {
                flex-direction: row;
                align-items: end;
                justify-content: space-between;
            }

            .siria-toolbar-form {
                flex: 1;
                grid-template-columns: minmax(0, 1.5fr) 200px auto;
            }
        }

        @media (max-width: 767px) {
            .siria-topbar-meta {
                min-width: 0;
                width: 100%;
            }
        }

        @media (max-width: 900px) {
            .siria-table-scroll {
                overflow: visible;
                padding: 0 0.85rem 1rem;
            }

            .siria-table,
            .siria-table tbody,
            .siria-table tr,
            .siria-table td {
                display: block;
            }

            .siria-table thead,
            .siria-table colgroup {
                display: none;
            }

            .siria-table tbody {
                display: grid;
                gap: 0.85rem;
            }

            .siria-table tbody tr {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                overflow: hidden;
                border: 1px solid #f3c7dd;
                border-radius: 1rem;
                background: linear-gradient(180deg, #fff8fc 0%, #fff4fa 100%);
                box-shadow: 0 6px 20px rgba(219, 39, 119, 0.08);
            }

            .siria-table tbody td {
                min-width: 0;
                padding: 0.68rem 0.78rem;
                border-bottom: 1px solid #f3d6e5;
            }

            .siria-table tbody td::before {
                content: attr(data-label);
                display: block;
                margin-bottom: 0.2rem;
                color: #8b5a76;
                font-size: 0.64rem;
                font-weight: 900;
                text-transform: uppercase;
            }

            .siria-table tbody td:nth-child(1),
            .siria-table tbody td:nth-child(11) {
                grid-column: 1 / -1;
            }

            .siria-table tbody td:nth-child(1) {
                background: rgba(255, 255, 255, 0.55);
                font-weight: 900;
                color: #be185d;
            }

            .siria-action-btn {
                border-radius: 999px;
                border: 1px solid #f19bc3;
                background: #fff;
                color: #db2777;
            }

            .siria-action-detail,
            .siria-action-edit {
                background: #fff;
                color: #db2777;
            }

            .siria-action-anc {
                border-color: #e11d74;
                background: linear-gradient(135deg, #ff2f92 0%, #e11d74 100%);
                color: #fff;
            }

            .siria-action-delete {
                background: #fff;
                color: #db2777;
            }

            .siria-row-actions {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .siria-table tbody tr {
                grid-template-columns: 1fr;
            }

            .siria-table tbody td:nth-child(1),
            .siria-table tbody td:nth-child(11) {
                grid-column: auto;
            }

            .siria-row-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .siria-topbar--global {
                display: none;
            }
            .gp-mobile-topbar {
                display: flex;
            }
        }
    </style>

    <div class="siria-patient-page">
        <div class="gp-mobile-topbar" aria-label="Header mobile pasien">
            <a href="{{ route('bidan.dashboard') }}" class="gp-mobile-back" aria-label="Kembali ke beranda">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali</span>
            </a>
            <h1 class="gp-mobile-title">Pasien</h1>
        </div>

        <section class="siria-toolbar-card">
            <div class="siria-toolbar">
                <form method="GET" action="{{ route('staff.patients.index') }}" class="siria-toolbar-form" data-patient-filter-form data-no-loader>
                    @if (($filters['kehamilan'] ?? '') === 'aktif')
                        <input type="hidden" name="kehamilan" value="aktif">
                    @endif

                    <label class="siria-field-group">
                        <span class="siria-field-label">Pencarian</span>
                        <input
                            name="q"
                            value="{{ $filters['q'] ?? '' }}"
                            placeholder="Cari No. RM, NIK, nama, atau alamat"
                            class="siria-input"
                            data-patient-auto-search
                        >
                    </label>

                    <div class="siria-field-group">
                        <span class="siria-field-label">Status</span>
                        @php
                            $statusOptions = [
                                '' => 'Semua Status',
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Tidak Aktif',
                            ];
                            $selectedStatus = (string) ($filters['status'] ?? '');
                        @endphp
                        <div class="siria-status-dropdown" data-patient-status-dropdown>
                            <input type="hidden" name="status" value="{{ $selectedStatus }}" data-patient-auto-filter>
                            <button type="button" class="siria-status-toggle" data-patient-status-toggle aria-haspopup="listbox" aria-expanded="false">
                                <span data-patient-status-label>{{ $statusOptions[$selectedStatus] ?? $statusOptions[''] }}</span>
                                <span class="siria-status-chevron" aria-hidden="true">v</span>
                            </button>
                            <div class="siria-status-menu" data-patient-status-menu role="listbox" hidden>
                                @foreach ($statusOptions as $value => $label)
                                    <button
                                        type="button"
                                        class="siria-status-option {{ $selectedStatus === $value ? 'is-selected' : '' }}"
                                        data-patient-status-option
                                        data-value="{{ $value }}"
                                        role="option"
                                        aria-selected="{{ $selectedStatus === $value ? 'true' : 'false' }}"
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="siria-toolbar-actions">
                        <button type="submit" class="siria-btn siria-btn-search">Cari</button>
                        <a href="{{ route('staff.patients.index') }}" class="siria-btn siria-btn-reset" data-patient-filter-link data-no-loader>Reset</a>
                        <a href="{{ route('staff.patients.index', ['show' => 'all']) }}" class="siria-btn siria-btn-reset" data-patient-filter-link data-no-loader>Semua</a>
                    </div>
                </form>

                <a href="{{ route('staff.patients.create') }}" class="siria-btn siria-btn-primary">+ Tambah Pasien</a>
            </div>
        </section>

        <div class="siria-patient-results" data-patient-results data-no-loader-scope aria-live="polite">
            @if ($shouldShowPatients)
                <section class="siria-table-card">
                    <div class="siria-table-head">
                        <div>
                            <h3 class="siria-table-title">Data Pasien Terdaftar</h3>
                            <p class="siria-table-caption">Data tetap berasal dari database aktif dan bisa langsung dipakai untuk operasional layanan ANC.</p>
                        </div>
                    </div>

                    @if ($patients->count())
                        <div class="siria-table-scroll">
                            <table class="siria-table">
                                <colgroup>
                                    <col class="siria-table-col-no">
                                    <col class="siria-table-col-rm">
                                    <col class="siria-table-col-nik">
                                    <col class="siria-table-col-name">
                                    <col class="siria-table-col-age">
                                    <col class="siria-table-col-address">
                                    <col class="siria-table-col-phone">
                                    <col class="siria-table-col-pregnancy">
                                    <col class="siria-table-col-status">
                                    <col class="siria-table-col-risk">
                                    <col class="siria-table-col-actions">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No. RM</th>
                                        <th>NIK</th>
                                        <th>Nama Ibu</th>
                                        <th>Umur</th>
                                        <th>Alamat</th>
                                        <th>No. HP</th>
                                        <th>Usia Kehamilan</th>
                                        <th>Status</th>
                                        <th>Risiko</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patients as $patient)
                                        @php
                                            $risk = $patient->latestVisit?->kategori_risiko;
                                            $riskLabel = $risk ? str($risk)->replace('_', ' ')->title() : 'Tidak Terdeteksi';
                                            $riskClass = match ($risk) {
                                                'tinggi' => 'siria-badge-risk-high',
                                                'sedang' => 'siria-badge-risk-medium',
                                                'tidak_terdeteksi', null => 'siria-badge-risk-unknown',
                                                default => 'siria-badge-risk-low',
                                            };
                                        @endphp
                                        <tr>
                                            <td data-label="No">{{ $patients->firstItem() + $loop->index }}</td>
                                            <td data-label="No. RM">{{ $patient->no_rekam_medis ?: '-' }}</td>
                                            <td data-label="NIK">{{ $patient->nik ?: '-' }}</td>
                                            <td data-label="Nama Ibu" class="siria-col-name">{{ $patient->nama_lengkap }}</td>
                                            <td data-label="Umur">{{ $patient->umur ? $patient->umur.' th' : '-' }}</td>
                                            <td data-label="Alamat" class="siria-muted" title="{{ $patient->alamat }}">{{ \Illuminate\Support\Str::limit($patient->alamat, 36) }}</td>
                                            <td data-label="No. HP">{{ $patient->no_hp ?: '-' }}</td>
                                            <td data-label="Usia Kehamilan">{{ $patient->activePregnancy?->usia_kehamilan ? $patient->activePregnancy->usia_kehamilan.' minggu' : '-' }}</td>
                                            <td data-label="Status">
                                                <span class="siria-badge {{ $patient->status === 'aktif' ? 'siria-badge-status-active' : 'siria-badge-status-inactive' }}">
                                                    {{ $patient->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                                                </span>
                                            </td>
                                            <td data-label="Risiko">
                                                <span class="siria-badge {{ $riskClass }}">
                                                    {{ $riskLabel }}
                                                </span>
                                            </td>
                                            <td data-label="Aksi">
                                                <div class="siria-row-actions">
                                                    <a href="{{ route('staff.patients.show', $patient) }}" class="siria-action-btn siria-action-detail">Detail</a>
                                                    <a href="{{ route('staff.patients.edit', $patient) }}" class="siria-action-btn siria-action-edit">Edit</a>
                                                    @if ($patient->status === 'aktif' && $patient->activePregnancy)
                                                        <a href="{{ route('staff.visits.create', $patient) }}" class="siria-action-btn siria-action-anc">ANC</a>
                                                    @else
                                                        <span class="siria-action-btn siria-action-anc" style="opacity:.45;">ANC</span>
                                                    @endif
                                                    <form action="{{ route('staff.patients.destroy', $patient) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="siria-action-btn siria-action-delete">Hapus/Nonaktifkan</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @unless ($isPreviewList ?? false)
                            <div class="siria-table-footer">
                                {{ $patients->links() }}
                            </div>
                        @endunless
                    @else
                        <div class="siria-empty-state">
                            <div class="siria-empty-icon">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M19 5h-1V4a2 2 0 0 0-2-2H8A2 2 0 0 0 6 4v1H5a2 2 0 0 0-2 2v11a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3V7a2 2 0 0 0-2-2ZM8 4h8v1H8V4Zm10 14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-2h12v2Zm0-4H6V7h12v7Z"/>
                                </svg>
                            </div>
                            <div class="siria-empty-title">Data pasien tidak ditemukan.</div>
                            <div class="siria-empty-text">
                                Tidak ada pasien yang cocok dengan kata kunci pencarian. Coba gunakan No. RM, NIK, nama, alamat, atau nomor HP lain.
                            </div>
                            <a href="{{ route('staff.patients.create') }}" class="siria-btn siria-btn-empty">Tambah Pasien</a>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var pressDuration = 180;
            var form = document.querySelector('[data-patient-filter-form]');
            var searchInput = document.querySelector('[data-patient-auto-search]');
            var statusSelect = document.querySelector('[data-patient-auto-filter]');
            var statusDropdown = document.querySelector('[data-patient-status-dropdown]');
            var statusToggle = document.querySelector('[data-patient-status-toggle]');
            var statusMenu = document.querySelector('[data-patient-status-menu]');
            var statusLabel = document.querySelector('[data-patient-status-label]');
            var statusOptions = Array.from(document.querySelectorAll('[data-patient-status-option]'));
            var results = document.querySelector('[data-patient-results]');
            var filterLinks = Array.from(document.querySelectorAll('[data-patient-filter-link]'));
            var submitTimer = null;
            var activeRequest = null;
            var requestNumber = 0;

            if (!form || !searchInput || !statusSelect || !statusDropdown || !statusToggle || !statusMenu || !statusLabel || !results) {
                return;
            }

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

            var closeStatusMenu = function () {
                statusDropdown.classList.remove('is-open');
                statusMenu.hidden = true;
                statusToggle.setAttribute('aria-expanded', 'false');
            };

            var setStatusValue = function (value) {
                statusSelect.value = value;

                statusOptions.forEach(function (option) {
                    var isSelected = option.dataset.value === value;
                    option.classList.toggle('is-selected', isSelected);
                    option.setAttribute('aria-selected', isSelected ? 'true' : 'false');

                    if (isSelected) {
                        statusLabel.textContent = option.textContent.trim();
                    }
                });
            };

            var syncFormFromUrl = function (targetUrl) {
                var url = new URL(targetUrl, window.location.origin);

                searchInput.value = url.searchParams.get('q') || '';
                setStatusValue(url.searchParams.get('status') || '');
            };

            var renderPatientSkeleton = function () {
                return [
                    '<section class="siria-skeleton-card" aria-hidden="true">',
                    '<div class="siria-skeleton-head">',
                    '<div class="siria-skeleton-line title"></div>',
                    '<div class="siria-skeleton-line caption"></div>',
                    '</div>',
                    '<div class="siria-skeleton-table">',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '<div class="siria-skeleton-line"></div>',
                    '</div>',
                    '</section>'
                ].join('');
            };

            var loadPatientResults = function (targetUrl) {
                window.clearTimeout(submitTimer);
                results.classList.add('is-loading');
                results.innerHTML = renderPatientSkeleton();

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
                            throw new Error('Gagal memuat data pasien.');
                        }

                        return response.text();
                    })
                    .then(function (html) {
                        if (currentRequestNumber !== requestNumber) {
                            return;
                        }

                        var nextDocument = new DOMParser().parseFromString(html, 'text/html');
                        var nextResults = nextDocument.querySelector('[data-patient-results]');

                        if (!nextResults) {
                            throw new Error('Area hasil pasien tidak ditemukan.');
                        }

                        results.innerHTML = nextResults.innerHTML;
                        syncFormFromUrl(targetUrl);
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
                        }
                    });
            };

            var scheduleSubmit = function () {
                window.clearTimeout(submitTimer);
                submitTimer = window.setTimeout(function () {
                    loadPatientResults(buildUrlFromForm());
                }, 450);
            };

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                loadPatientResults(buildUrlFromForm());
            });

            searchInput.addEventListener('input', scheduleSubmit);
            statusToggle.addEventListener('click', function () {
                var shouldOpen = statusMenu.hidden;
                statusDropdown.classList.toggle('is-open', shouldOpen);
                statusMenu.hidden = ! shouldOpen;
                statusToggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            });

            statusOptions.forEach(function (option) {
                option.addEventListener('click', function () {
                    setStatusValue(option.dataset.value || '');
                    closeStatusMenu();
                    loadPatientResults(buildUrlFromForm());
                });
            });

            statusSelect.addEventListener('change', function () {
                loadPatientResults(buildUrlFromForm());
            });

            filterLinks.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    if (
                        event.metaKey ||
                        event.ctrlKey ||
                        event.shiftKey ||
                        event.altKey ||
                        event.button !== 0
                    ) {
                        return;
                    }

                    var href = button.getAttribute('href');

                    event.preventDefault();
                    button.classList.add('is-pressing');
                    syncFormFromUrl(href);

                    window.setTimeout(function () {
                        button.classList.remove('is-pressing');
                        loadPatientResults(href);
                    }, pressDuration);
                });
            });

            document.addEventListener('click', function (event) {
                var createButton = event.target.closest('a.siria-btn-primary, a.siria-btn-empty');
                var paginationLink = event.target.closest('[data-patient-results] .siria-table-footer a[href]');

                if (! event.target.closest('[data-patient-status-dropdown]')) {
                    closeStatusMenu();
                }

                if (createButton) {
                    if (
                        event.metaKey ||
                        event.ctrlKey ||
                        event.shiftKey ||
                        event.altKey ||
                        event.button !== 0
                    ) {
                        return;
                    }

                    var href = createButton.getAttribute('href');
                    createButton.classList.add('is-pressing');
                    event.preventDefault();
                    window.setTimeout(function () {
                        window.location.href = href;
                    }, pressDuration);

                    return;
                }

                if (paginationLink) {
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
                    loadPatientResults(paginationLink.href);
                }
            });

            form.querySelectorAll('.siria-toolbar-actions button').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    if (
                        event.metaKey ||
                        event.ctrlKey ||
                        event.shiftKey ||
                        event.altKey ||
                        event.button !== 0
                    ) {
                        return;
                    }

                    button.classList.add('is-pressing');
                    window.setTimeout(function () {
                        button.classList.remove('is-pressing');
                    }, pressDuration);
                });
            });
        });
    </script>
</x-layouts.staff>
