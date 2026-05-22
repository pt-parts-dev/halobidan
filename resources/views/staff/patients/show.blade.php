<x-layouts.staff
    title="Detail Pasien"
    heading="Detail Pasien"
    description="Pantau profil ibu hamil, kehamilan aktif, risiko terbaru, dan riwayat pemeriksaan ANC dalam satu halaman."
>
    <style>
        .siria-detail-page { display: flex; flex-direction: column; gap: 1.5rem; }
        .siria-detail-hero,
        .siria-detail-card,
        .siria-history-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }
        .siria-detail-hero {
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(255,244,250,0.98));
        }
        .siria-detail-breadcrumb {
            color: #f43f9b;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .siria-detail-title {
            margin-top: .65rem;
            color: #0f172a;
            font-size: clamp(1.65rem, 2vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }
        .siria-detail-subtitle {
            margin-top: .7rem;
            max-width: 58rem;
            color: #64748b;
            font-size: .98rem;
            line-height: 1.7;
        }
        .siria-detail-meta {
            margin-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }
        .siria-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .45rem .9rem;
            font-size: .76rem;
            font-weight: 800;
        }
        .siria-pill-active { background: #dcfce7; color: #15803d; }
        .siria-pill-inactive { background: #e2e8f0; color: #475569; }
        .siria-pill-risk-low { background: #dcfce7; color: #15803d; }
        .siria-pill-risk-medium { background: #ffedd5; color: #c2410c; }
        .siria-pill-risk-high { background: #ffe4e6; color: #be123c; }
        .siria-pill-risk-unknown { background: #ede9fe; color: #6d28d9; }
        .siria-action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
            margin-top: 1.2rem;
        }
        .siria-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            padding: .9rem 1.15rem;
            font-size: .88rem;
            font-weight: 800;
            text-decoration: none;
            border: 1px solid transparent;
        }
        .siria-action-primary { background: linear-gradient(135deg, #ff00a8, #ff5891); color: #fff; box-shadow: 0 14px 30px rgba(255,0,168,.18); }
        .siria-action-soft { background: #fff; color: #475569; border-color: #dbe1ea; }
        .siria-action-disabled { background: #e2e8f0; color: #64748b; }
        .siria-detail-grid {
            display: grid;
            gap: 1.5rem;
        }
        .siria-detail-card { padding: 1.5rem; }
        .siria-card-title { color: #0f172a; font-size: 1.02rem; font-weight: 800; }
        .siria-card-subtitle { margin-top: .3rem; color: #64748b; font-size: .88rem; }
        .siria-info-grid {
            margin-top: 1.25rem;
            display: grid;
            gap: .95rem 1.25rem;
        }
        .siria-info-item {
            border-radius: 1.1rem;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            padding: .95rem 1rem;
        }
        .siria-info-label { color: #64748b; font-size: .76rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; }
        .siria-info-value { margin-top: .35rem; color: #0f172a; font-size: .92rem; line-height: 1.6; font-weight: 600; }
        .siria-history-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.35rem 1.5rem 1rem;
            border-bottom: 1px solid #eef2f7;
        }
        .siria-history-link { color: #f43f9b; font-size: .88rem; font-weight: 800; text-decoration: none; }
        .siria-history-scroll { overflow-x: auto; }
        .siria-history-table {
            width: 100%;
            min-width: 760px;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: .92rem;
        }
        .siria-history-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .78rem;
            font-weight: 800;
            padding: 1rem 1.2rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .siria-history-table tbody td {
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }
        .siria-history-table tbody tr:hover { background: #fdf2f8; }
        .siria-mini-actions { display: flex; flex-wrap: wrap; gap: .55rem; }
        .siria-mini-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .85rem;
            padding: .58rem .8rem;
            font-size: .74rem;
            font-weight: 800;
            text-decoration: none;
        }
        .siria-mini-detail { background: #eef2ff; color: #4338ca; }
        .siria-mini-edit { background: #eff6ff; color: #2563eb; }
        @media (min-width: 900px) {
            .siria-detail-grid { grid-template-columns: minmax(0,1.2fr) minmax(320px,.95fr); }
            .siria-info-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
        }
    </style>

    @php
        $risk = $latestVisit?->kategori_risiko;
        $riskLabel = $risk ? str($risk)->replace('_', ' ')->title() : 'Belum ada hasil';
        $riskClass = match ($risk) {
            'tinggi' => 'siria-pill-risk-high',
            'sedang' => 'siria-pill-risk-medium',
            'tidak_terdeteksi' => 'siria-pill-risk-unknown',
            default => 'siria-pill-risk-low',
        };
    @endphp

    <div class="siria-detail-page">
        <section class="siria-detail-hero">
            <div class="siria-detail-breadcrumb">{{ auth()->user()?->name ?? 'Bidan' }} / Daftar Pasien / Detail Pasien</div>
            <h2 class="siria-detail-title">{{ $patient->nama_lengkap }}</h2>
            <p class="siria-detail-subtitle">Lihat identitas ibu hamil, kehamilan aktif, dan riwayat ANC dalam tampilan yang rapi dan siap dipakai operasional.</p>

            <div class="siria-detail-meta">
                <span class="siria-pill {{ $patient->status === 'aktif' ? 'siria-pill-active' : 'siria-pill-inactive' }}">
                    {{ $patient->status === 'aktif' ? 'Pasien Aktif' : 'Pasien Tidak Aktif' }}
                </span>
                <span class="siria-pill {{ $riskClass }}">{{ $riskLabel }}</span>
                <span class="siria-pill siria-pill-inactive">NIK {{ $patient->nik ?: 'belum diisi' }}</span>
            </div>

            <div class="siria-action-bar">
                @if ($activePregnancy && $patient->status === 'aktif')
                    <a href="{{ route('staff.visits.create', $patient) }}" class="siria-action-btn siria-action-primary">Tambah Pemeriksaan ANC</a>
                @else
                    <span class="siria-action-btn siria-action-disabled">Pasien nonaktif atau belum punya kehamilan aktif</span>
                @endif
                <a href="{{ route('staff.patients.edit', $patient) }}" class="siria-action-btn siria-action-soft">Edit Pasien</a>
                <a href="{{ route('print.patient', $patient) }}" class="siria-action-btn siria-action-soft">Cetak Ringkasan</a>
            </div>
        </section>

        <div class="siria-detail-grid">
            <section class="siria-detail-card">
                <h3 class="siria-card-title">Profil Pasien</h3>
                <p class="siria-card-subtitle">Informasi inti pasien ibu hamil yang tersimpan pada database aktif.</p>
                <div class="siria-info-grid">
                    <div class="siria-info-item">
                        <div class="siria-info-label">Data Istri</div>
                        <div class="siria-info-grid" style="margin-top: .75rem; grid-template-columns: 1fr;">
                            <div class="siria-info-item"><div class="siria-info-label">Nama Ibu</div><div class="siria-info-value">{{ $patient->nama_lengkap }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">No. Rekam Medis</div><div class="siria-info-value">{{ $patient->no_rekam_medis ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">NIK</div><div class="siria-info-value">{{ $patient->nik ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Tempat / Tanggal Lahir</div><div class="siria-info-value">{{ $patient->tempat_lahir }}, {{ optional($patient->tanggal_lahir)->translatedFormat('d M Y') }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Umur</div><div class="siria-info-value">{{ $patient->umur }} tahun</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Nomor HP</div><div class="siria-info-value">{{ $patient->no_hp ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Golongan Darah</div><div class="siria-info-value">{{ $patient->golongan_darah ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Pendidikan Ibu Hamil</div><div class="siria-info-value">{{ $patient->pendidikan ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Pekerjaan Ibu Hamil</div><div class="siria-info-value">{{ $patient->pekerjaan ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Alamat</div><div class="siria-info-value">{{ $patient->alamat }}</div></div>
                        </div>
                    </div>
                    <div class="siria-info-item">
                        <div class="siria-info-label">Data Suami</div>
                        <div class="siria-info-grid" style="margin-top: .75rem; grid-template-columns: 1fr;">
                            <div class="siria-info-item"><div class="siria-info-label">Nama Suami</div><div class="siria-info-value">{{ $patient->nama_suami ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Tempat / Tanggal Lahir Suami</div><div class="siria-info-value">{{ $patient->tempat_lahir_suami ? $patient->tempat_lahir_suami . ($patient->tanggal_lahir_suami ? ', ' . $patient->tanggal_lahir_suami->translatedFormat('d M Y') : '') : ($patient->tanggal_lahir_suami ? $patient->tanggal_lahir_suami->translatedFormat('d M Y') : '-') }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Nomor HP Suami</div><div class="siria-info-value">{{ $patient->no_hp_suami ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Pendidikan Suami</div><div class="siria-info-value">{{ $patient->pendidikan_suami ?: '-' }}</div></div>
                            <div class="siria-info-item"><div class="siria-info-label">Pekerjaan Suami</div><div class="siria-info-value">{{ $patient->pekerjaan_suami ?: '-' }}</div></div>
                        </div>
                    </div>
                    <div class="siria-info-item" style="grid-column: 1 / -1;"><div class="siria-info-label">Status Pasien</div><div class="siria-info-value">{{ ucfirst($patient->status) }}</div></div>
                </div>
            </section>

            <section class="siria-detail-card">
                <h3 class="siria-card-title">Kehamilan Aktif</h3>
                <p class="siria-card-subtitle">Ringkasan kondisi kehamilan aktif yang terhubung dengan pasien ini.</p>
                <div class="siria-info-grid" style="grid-template-columns: 1fr;">
                    <div class="siria-info-item"><div class="siria-info-label">HPHT</div><div class="siria-info-value">{{ optional($activePregnancy?->hpht)->translatedFormat('d M Y') ?: '-' }}</div></div>
                    <div class="siria-info-item"><div class="siria-info-label">HTP</div><div class="siria-info-value">{{ $derived['hpl'] }}</div></div>
                    <div class="siria-info-item"><div class="siria-info-label">Usia Kehamilan</div><div class="siria-info-value">{{ $derived['usia_kehamilan'] !== null ? $derived['usia_kehamilan'].' minggu' : '-' }}</div></div>
                    <div class="siria-info-item"><div class="siria-info-label">Gravida / Para / Abortus</div><div class="siria-info-value">G{{ $activePregnancy?->gravida ?? '-' }} P{{ $activePregnancy?->para ?? '-' }} A{{ $activePregnancy?->abortus ?? '-' }}</div></div>
                    <div class="siria-info-item"><div class="siria-info-label">Riwayat Obstetri</div><div class="siria-info-value">{{ $activePregnancy?->riwayat_obstetri ?: '-' }}</div></div>
                    <div class="siria-info-item"><div class="siria-info-label">Riwayat Penyakit</div><div class="siria-info-value">{{ $activePregnancy?->riwayat_penyakit_dahulu ?: '-' }}</div></div>
                    <div class="siria-info-item"><div class="siria-info-label">Risiko Terbaru</div><div class="siria-info-value"><span class="siria-pill {{ $riskClass }}">{{ $riskLabel }}</span></div></div>
                </div>
            </section>
        </div>

        <section class="siria-history-card">
            <div class="siria-history-head">
                <div>
                    <h3 class="siria-card-title">Riwayat Pemeriksaan ANC</h3>
                    <p class="siria-card-subtitle">Klik detail untuk melihat hasil lengkap dan mencetak ringkasan kunjungan.</p>
                </div>
                <a href="{{ route('staff.visits.index', ['q' => $patient->nama_lengkap]) }}" class="siria-history-link">Lihat semua</a>
            </div>

            <div class="siria-history-scroll">
                <table class="siria-history-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tekanan Darah</th>
                            <th>LILA</th>
                            <th>Risiko</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($visits as $visit)
                            @php
                                $visitRiskClass = match ($visit->kategori_risiko) {
                                    'tinggi' => 'siria-pill-risk-high',
                                    'sedang' => 'siria-pill-risk-medium',
                                    'tidak_terdeteksi' => 'siria-pill-risk-unknown',
                                    default => 'siria-pill-risk-low',
                                };
                            @endphp
                            <tr>
                                <td>{{ optional($visit->tanggal_kunjungan)->translatedFormat('d M Y') }}</td>
                                <td>{{ $visit->tekanan_darah ?: '-' }}</td>
                                <td>{{ $visit->lila ? number_format((float) $visit->lila, 1, ',', '.') . ' cm' : '-' }}</td>
                                <td><span class="siria-pill {{ $visitRiskClass }}">{{ str($visit->kategori_risiko)->replace('_', ' ')->title() }}</span></td>
                                <td>
                                    <div class="siria-mini-actions">
                                        <a href="{{ route('staff.visits.show', $visit) }}" class="siria-mini-btn siria-mini-detail">Detail</a>
                                        <a href="{{ route('staff.visits.edit', $visit) }}" class="siria-mini-btn siria-mini-edit">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 2.5rem 1.2rem; text-align: center; color: #94a3b8;">Belum ada pemeriksaan ANC untuk pasien ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.staff>
