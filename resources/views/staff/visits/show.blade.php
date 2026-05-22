<x-layouts.staff
    title="Detail Pemeriksaan ANC"
    heading="Detail Pemeriksaan ANC"
    description="Lihat ringkasan pemeriksaan, status risiko, tindak lanjut, dan cetak dokumen hasil layanan ANC."
>
    <style>
        .siria-visit-detail-page { display: flex; flex-direction: column; gap: 1.5rem; }
        .siria-visit-detail-hero,
        .siria-visit-detail-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226,232,240,.9);
            box-shadow: 0 10px 30px rgba(15,23,42,.06);
        }
        .siria-visit-detail-hero {
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(239,246,255,.98));
        }
        .siria-visit-detail-breadcrumb {
            color: #3b82c4;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .siria-visit-detail-title {
            margin-top: .6rem;
            color: #0f172a;
            font-size: clamp(1.6rem, 2vw, 2.05rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }
        .siria-visit-detail-text {
            margin-top: .7rem;
            color: #64748b;
            font-size: .95rem;
            line-height: 1.7;
            max-width: 58rem;
        }
        .siria-visit-detail-actions {
            margin-top: 1.15rem;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }
        .siria-visit-detail-btn {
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
        .siria-visit-detail-btn-primary { background: linear-gradient(135deg, #3b82c4, #2b6fad); color: #fff; box-shadow: 0 14px 30px rgba(59,130,196,.16); }
        .siria-visit-detail-btn-soft { background: #fff; color: #475569; border-color: #dbe1ea; }
        .siria-visit-detail-grid { display: grid; gap: 1.5rem; }
        .siria-visit-detail-card { padding: 1.5rem; }
        .siria-visit-card-title { color: #0f172a; font-size: 1.02rem; font-weight: 800; }
        .siria-visit-card-subtitle { margin-top: .35rem; color: #64748b; font-size: .88rem; }
        .siria-visit-info-grid { margin-top: 1.25rem; display: grid; gap: .95rem 1.15rem; }
        .siria-visit-info-item {
            border-radius: 1.1rem;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            padding: .95rem 1rem;
        }
        .siria-visit-info-label { color: #64748b; font-size: .76rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; }
        .siria-visit-info-value { margin-top: .35rem; color: #0f172a; font-size: .92rem; font-weight: 600; line-height: 1.6; }
        .siria-visit-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .48rem .95rem;
            font-size: .78rem;
            font-weight: 800;
        }
        .siria-visit-risk-low { background: #dcfce7; color: #15803d; }
        .siria-visit-risk-medium { background: #ffedd5; color: #c2410c; }
        .siria-visit-risk-high { background: #ffe4e6; color: #be123c; }
        .siria-visit-risk-unknown { background: #ede9fe; color: #6d28d9; }
        .siria-visit-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
        }
        .siria-visit-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            border-radius: .9rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #475569;
            padding: .7rem .9rem;
            font-size: .78rem;
            font-weight: 800;
            text-decoration: none;
        }
        .siria-trimester-checklist-form { margin-top: 1.25rem; }
        .siria-trimester-result-grid { margin-top: 1.25rem; display: grid; gap: 1rem; }
        .siria-trimester-result-panel {
            border-radius: 1.15rem;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            overflow: hidden;
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .siria-trimester-result-panel[open],
        .siria-trimester-result-panel:hover {
            border-color: #bfdbfe;
            box-shadow: 0 14px 26px rgba(15,23,42,.06);
            transform: translateY(-1px);
        }
        .siria-trimester-result-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            cursor: pointer;
            list-style: none;
            padding: 1rem;
        }
        .siria-trimester-result-summary::-webkit-details-marker { display: none; }
        .siria-trimester-result-title { color: #0f172a; font-size: .95rem; font-weight: 800; }
        .siria-trimester-result-meta { margin-top: .45rem; color: #94a3b8; font-size: .78rem; font-weight: 700; }
        .siria-trimester-result-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            background: #fff;
            color: #3b82c4;
            border: 1px solid #dbeafe;
            font-weight: 900;
            transition: transform .18s ease;
        }
        .siria-trimester-result-panel[open] .siria-trimester-result-toggle { transform: rotate(45deg); }
        .siria-trimester-result-body {
            border-top: 1px solid #e2e8f0;
            padding: .95rem 1rem 1rem;
            background: #fff;
        }
        .siria-trimester-result-list {
            display: grid;
            gap: .65rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .siria-trimester-result-item,
        .siria-trimester-result-check {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
        }
        .siria-trimester-result-item {
            align-items: stretch;
            border-radius: .9rem;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            flex-direction: column;
            padding: .7rem .75rem;
        }
        .siria-trimester-result-check {
            flex: 1 1 auto;
            color: #334155;
            cursor: pointer;
            font-size: .84rem;
            font-weight: 700;
            line-height: 1.45;
            min-width: 0;
            width: 100%;
        }
        .siria-trimester-result-check input {
            width: 1.05rem;
            height: 1.05rem;
            flex: 0 0 auto;
            accent-color: #3b82c4;
        }
        .siria-trimester-result-input {
            width: 100%;
            border-radius: .85rem;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #0f172a;
            padding: .72rem .8rem;
            font-size: .84rem;
            font-weight: 600;
            outline: none;
        }
        .siria-trimester-result-input:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(147,197,253,.25);
        }
        .siria-trimester-result-source {
            border-radius: .85rem;
            border: 1px solid #dbeafe;
            background: #eff6ff;
            color: #475569;
            padding: .72rem .8rem;
            font-size: .82rem;
            font-weight: 700;
            line-height: 1.55;
        }
        .siria-trimester-result-source strong {
            color: #1e3a8a;
            font-weight: 900;
        }
        .siria-trimester-result-status {
            flex: 0 0 auto;
            border-radius: 999px;
            padding: .28rem .55rem;
            font-size: .68rem;
            font-weight: 900;
            text-transform: uppercase;
        }
        .siria-trimester-result-status-done { background: #dcfce7; color: #15803d; }
        .siria-trimester-result-status-empty { background: #f1f5f9; color: #64748b; }
        .siria-trimester-result-empty { margin: 0 0 .85rem; color: #94a3b8; font-size: .86rem; line-height: 1.6; }
        .siria-trimester-save-row {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .75rem;
            margin-top: 1rem;
        }
        .siria-trimester-save-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 1rem;
            background: linear-gradient(135deg, #3b82c4, #2b6fad);
            color: #fff;
            cursor: pointer;
            padding: .85rem 1rem;
            font-size: .84rem;
            font-weight: 900;
            box-shadow: 0 14px 30px rgba(59,130,196,.16);
        }
        @media (min-width: 960px) {
            .siria-visit-detail-grid-main { grid-template-columns: minmax(0,1.2fr) minmax(320px,.95fr); }
            .siria-visit-detail-grid-half { grid-template-columns: repeat(2, minmax(0,1fr)); }
            .siria-visit-info-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
            .siria-trimester-result-grid { grid-template-columns: repeat(3, minmax(0,1fr)); }
        }
    </style>

    @php
        $riskClass = match ($visit->kategori_risiko) {
            'tinggi' => 'siria-visit-risk-high',
            'sedang' => 'siria-visit-risk-medium',
            'tidak_terdeteksi' => 'siria-visit-risk-unknown',
            default => 'siria-visit-risk-low',
        };
        $ancTrimesterChecklist = config('anc.trimester_checklist', []);
        $ancResultSources = config('anc.pelayanan_anc_result_sources', []);
        $selectedTrimesterChecklist = $visit->pelayanan_trimester ?? [];
        $trimesterResults = $visit->hasil_pelayanan_trimester ?? [];
        $formatAncSourceResult = function (array $source) use ($visit): string {
            $parts = [];

            foreach (($source['fields'] ?? []) as $field => $label) {
                $value = $visit->{$field} ?? null;

                if ($value !== null && $value !== '') {
                    $suffix = $source['suffixes'][$field] ?? '';
                    $parts[] = $label.': '.$value.($suffix !== '' ? ' '.$suffix : '');
                }
            }

            return $parts !== [] ? implode(' | ', $parts) : 'Belum diisi di field utama';
        };
        $trimesterLabel = $visit->trimester ? config("anc.trimester_options.{$visit->trimester}", 'Trimester '.$visit->trimester) : '-';
        $ppiaHasilHivLabel = $visit->ppia_hasil_hiv
            ? config("anc.ppia_hasil_hiv_options.{$visit->ppia_hasil_hiv}", $visit->ppia_hasil_hiv)
            : '-';
    @endphp

    <div class="siria-visit-detail-page">
        <section class="siria-visit-detail-hero">
            <div class="siria-visit-detail-breadcrumb">{{ auth()->user()?->name ?? 'Bidan' }} / Riwayat Kunjungan / Detail Pemeriksaan ANC</div>
            <h2 class="siria-visit-detail-title">{{ $visit->patient?->nama_lengkap }}</h2>
            <p class="siria-visit-detail-text">Detail hasil pemeriksaan ANC tersusun rapi untuk dibaca, ditinjau ulang, dan langsung dicetak sebagai dokumen layanan.</p>

            <div class="siria-visit-detail-actions">
                <a href="{{ route('staff.visits.edit', $visit) }}" class="siria-visit-detail-btn siria-visit-detail-btn-soft">Edit</a>
                <a href="{{ route('staff.visits.print', $visit) }}" class="siria-visit-detail-btn siria-visit-detail-btn-soft">Cetak</a>
            </div>
        </section>

        <div class="siria-visit-detail-grid siria-visit-detail-grid-main">
            <section class="siria-visit-detail-card">
                <h3 class="siria-visit-card-title">Informasi Pemeriksaan</h3>
                <p class="siria-visit-card-subtitle">Ringkasan data pemeriksaan ibu hamil dari kunjungan ANC yang dipilih.</p>
                <div class="siria-visit-info-grid">
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Nama Pasien</div><div class="siria-visit-info-value">{{ $visit->patient?->nama_lengkap }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tanggal Pemeriksaan</div><div class="siria-visit-info-value">{{ optional($visit->tanggal_kunjungan)->translatedFormat('d M Y') }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Usia Kehamilan</div><div class="siria-visit-info-value">{{ $usiaKehamilan !== null ? $usiaKehamilan.' minggu' : '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Trimester</div><div class="siria-visit-info-value">{{ $trimesterLabel }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Bidan</div><div class="siria-visit-info-value">{{ $visit->bidan?->name }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tablet Tambah Darah</div><div class="siria-visit-info-value">{{ $visit->tablet_fe ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Berat Badan</div><div class="siria-visit-info-value">{{ $visit->berat_badan ? number_format((float) $visit->berat_badan, 1, ',', '.') . ' kg' : '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tinggi Badan</div><div class="siria-visit-info-value">{{ $visit->tinggi_badan ? number_format((float) $visit->tinggi_badan, 1, ',', '.') . ' cm' : '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tekanan Darah</div><div class="siria-visit-info-value">{{ $visit->tekanan_darah ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">LILA</div><div class="siria-visit-info-value">{{ $visit->lila ? number_format((float) $visit->lila, 1, ',', '.') . ' cm' : '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tinggi Fundus Uteri</div><div class="siria-visit-info-value">{{ $visit->tinggi_fundus ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">DJJ</div><div class="siria-visit-info-value">{{ $visit->djj ?: '-' }}</div></div>
                    <div class="siria-visit-info-item" style="grid-column: 1 / -1;"><div class="siria-visit-info-label">Letak Janin</div><div class="siria-visit-info-value">{{ $visit->letak_janin ?: '-' }}</div></div>
                </div>
            </section>

            <section class="siria-visit-detail-card">
                <h3 class="siria-visit-card-title">Status Risiko</h3>
                <p class="siria-visit-card-subtitle">Hasil klasifikasi otomatis berdasarkan data pemeriksaan terbaru.</p>
                <div class="siria-visit-info-grid" style="grid-template-columns: 1fr;">
                    <div class="siria-visit-info-item">
                        <div class="siria-visit-info-label">Kategori Risiko</div>
                        <div class="siria-visit-info-value"><span class="siria-visit-badge {{ $riskClass }}">{{ str($visit->kategori_risiko)->replace('_', ' ')->title() }}</span></div>
                    </div>
                    <div class="siria-visit-info-item">
                        <div class="siria-visit-info-label">Assessment (AUTO)</div>
                        <div class="siria-visit-info-value">{{ $visit->assessment_otomatis ?: $visit->diagnosis ?: '-' }}</div>
                    </div>
                    <div class="siria-visit-info-item">
                        <div class="siria-visit-info-label">Faktor Risiko Ringkas</div>
                        <div class="siria-visit-info-value">{{ $visit->faktor_risiko_ringkas ?: 'Belum ada faktor risiko yang dicatat.' }}</div>
                    </div>
                    <div class="siria-visit-info-item">
                        <div class="siria-visit-info-label">Skor Risiko</div>
                        <div class="siria-visit-info-value">{{ $visit->total_skor_risiko }}</div>
                    </div>
                    <div class="siria-visit-info-item">
                        <div class="siria-visit-info-label">Jadwal Berikutnya</div>
                        <div class="siria-visit-info-value">{{ optional($visit->jadwal_kunjungan_berikutnya)->translatedFormat('d M Y') ?: '-' }}</div>
                    </div>
                </div>
            </section>
        </div>

        <section class="siria-visit-detail-card" id="checklist-trimester">
            <div class="siria-visit-card-header">
                <div>
                    <h3 class="siria-visit-card-title">Checklist Pelayanan ANC per Trimester</h3>
                    <p class="siria-visit-card-subtitle">Hasil pelayanan ANC berdasarkan trimester kehamilan.</p>
                </div>
                <a href="{{ route('staff.visits.edit', $visit) }}" class="siria-visit-card-action">Edit Data Lengkap</a>
            </div>

            <form action="{{ route('staff.visits.trimester-checklist.update', $visit) }}" method="POST" class="siria-trimester-checklist-form">
                @csrf
                @method('PUT')

                <div class="siria-trimester-result-grid">
                    @foreach ($ancTrimesterChecklist as $trimesterKey => $trimester)
                        @php
                            $selectedItems = (array) ($selectedTrimesterChecklist[$trimesterKey] ?? []);
                            $resultItems = array_filter((array) ($trimesterResults[$trimesterKey] ?? []), fn ($value): bool => trim((string) $value) !== '');
                            $selectedCount = count(array_unique(array_merge($selectedItems, array_keys($resultItems))));
                        @endphp
                        <details class="siria-trimester-result-panel" data-trimester-panel open>
                            <summary class="siria-trimester-result-summary">
                                <span>
                                    <span class="siria-trimester-result-title">{{ $trimester['label'] }}</span>
                                    <span class="siria-trimester-result-meta" data-trimester-count>{{ $selectedCount }} layanan dicentang</span>
                                </span>
                                <span class="siria-trimester-result-toggle" aria-hidden="true">+</span>
                            </summary>
                            <div class="siria-trimester-result-body">
                                @if ($selectedItems === [])
                                    <p class="siria-trimester-result-empty">Belum ada layanan yang dicentang.</p>
                                @endif
                                <ul class="siria-trimester-result-list">
                                    @foreach (($trimester['items'] ?? []) as $itemKey => $itemLabel)
                                        @php
                                            $source = $ancResultSources[$itemKey] ?? null;
                                            $currentResult = old("hasil_pelayanan_trimester.{$trimesterKey}.{$itemKey}", $trimesterResults[$trimesterKey][$itemKey] ?? '');
                                            $isSelected = in_array($itemKey, $selectedItems, true) || (! $source && trim((string) $currentResult) !== '');
                                        @endphp
                                        <li class="siria-trimester-result-item">
                                            <label class="siria-trimester-result-check">
                                                <input
                                                    type="checkbox"
                                                    name="pelayanan_trimester[{{ $trimesterKey }}][]"
                                                    value="{{ $itemKey }}"
                                                    data-trimester-checkbox
                                                    @checked($isSelected)
                                                >
                                                <span>{{ $itemLabel }}</span>
                                                <span
                                                    class="siria-trimester-result-status {{ $isSelected ? 'siria-trimester-result-status-done' : 'siria-trimester-result-status-empty' }}"
                                                    data-trimester-status
                                                >
                                                    {{ $isSelected ? 'Sudah' : 'Belum' }}
                                                </span>
                                            </label>
                                            @if ($source)
                                                <div class="siria-trimester-result-source">
                                                    <strong>{{ $source['label'] }}</strong><br>
                                                    {{ $formatAncSourceResult($source) }}
                                                </div>
                                            @else
                                                <input
                                                    type="text"
                                                    name="hasil_pelayanan_trimester[{{ $trimesterKey }}][{{ $itemKey }}]"
                                                    value="{{ $currentResult }}"
                                                    class="siria-trimester-result-input"
                                                    placeholder="Isi hasil/catatan {{ strtolower($itemLabel) }}"
                                                    data-trimester-result
                                                >
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </details>
                    @endforeach
                </div>

                <div class="siria-trimester-save-row">
                    <button type="submit" class="siria-trimester-save-btn">Simpan Hasil Trimester</button>
                </div>
            </form>
        </section>

        <div class="siria-visit-detail-grid siria-visit-detail-grid-half">
            <article class="siria-visit-detail-card">
                <h3 class="siria-visit-card-title">Anamnesis</h3>
                <p class="siria-visit-card-subtitle">Keluhan dan riwayat sesuai form pemeriksaan ANC.</p>
                <div class="siria-visit-info-grid" style="grid-template-columns: 1fr;">
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Keluhan</div><div class="siria-visit-info-value">{{ $visit->keluhan_utama ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Riwayat Penyakit</div><div class="siria-visit-info-value">{{ $visit->tanda_bahaya ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Riwayat Obstetri</div><div class="siria-visit-info-value">{{ $visit->riwayat_kehamilan_sekarang ?: '-' }}</div></div>
                </div>
            </article>

            <article class="siria-visit-detail-card">
                <h3 class="siria-visit-card-title">Tindak Lanjut</h3>
                <p class="siria-visit-card-subtitle">Intervensi, implementasi, evaluasi, edukasi, skrining dokter, dan rencana kontrol sesuai form pemeriksaan ANC.</p>
                <div class="siria-visit-info-grid" style="grid-template-columns: 1fr;">
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Hasil Pemeriksaan Fisik</div><div class="siria-visit-info-value">{{ $visit->catatan_kebidanan ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Intervensi</div><div class="siria-visit-info-value">{!! $visit->tindakan ? nl2br(e($visit->tindakan)) : '-' !!}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Implementasi</div><div class="siria-visit-info-value">{!! $visit->terapi ? nl2br(e($visit->terapi)) : '-' !!}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Evaluasi</div><div class="siria-visit-info-value">{!! $visit->rencana_tindak_lanjut ? nl2br(e($visit->rencana_tindak_lanjut)) : '-' !!}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Konseling</div><div class="siria-visit-info-value">{{ $visit->konseling ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Edukasi</div><div class="siria-visit-info-value">{{ $visit->edukasi_diberikan ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">USG</div><div class="siria-visit-info-value">{{ $visit->usg ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Test Lab Hemoglobin (Hb)</div><div class="siria-visit-info-value">{{ $visit->hemoglobin ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tes Golongan Darah</div><div class="siria-visit-info-value">{{ $visit->golongan_darah ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Test Lab Protein Urine</div><div class="siria-visit-info-value">{{ $visit->protein_urin ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tes Lab Gula Darah</div><div class="siria-visit-info-value">{{ $visit->gula_darah ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">PPIA</div><div class="siria-visit-info-value">{!! $visit->ppia ? nl2br(e($visit->ppia)) : '-' !!}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">PPIA - Konseling HIV</div><div class="siria-visit-info-value">{{ $visit->ppia_konseling_hiv ? 'Sudah dilakukan' : 'Belum dilakukan' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">PPIA - Tes HIV</div><div class="siria-visit-info-value">{{ $visit->ppia_tes_hiv ? 'Dilakukan' : 'Belum dilakukan' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">PPIA - Hasil HIV</div><div class="siria-visit-info-value">{{ $ppiaHasilHivLabel }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">PPIA - Tanggal Tes</div><div class="siria-visit-info-value">{{ optional($visit->ppia_tanggal_tes)->translatedFormat('d M Y') ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">PPIA - Tindak Lanjut</div><div class="siria-visit-info-value">{{ $visit->ppia_tindak_lanjut ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Tata Laksana Kasus</div><div class="siria-visit-info-value">{{ $visit->tata_laksana_kasus ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Jadwal Kunjungan Berikutnya</div><div class="siria-visit-info-value">{{ optional($visit->jadwal_kunjungan_berikutnya)->translatedFormat('d M Y') ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Rujukan</div><div class="siria-visit-info-value">{{ $visit->rujukan ?: '-' }}</div></div>
                    <div class="siria-visit-info-item"><div class="siria-visit-info-label">Catatan Bidan</div><div class="siria-visit-info-value">{{ $visit->catatan_tambahan ?: '-' }}</div></div>
                </div>
            </article>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-trimester-panel]').forEach(function (panel) {
            var countLabel = panel.querySelector('[data-trimester-count]');
            var checkboxes = Array.from(panel.querySelectorAll('[data-trimester-checkbox]'));

            function syncPanel() {
                var selectedCount = checkboxes.filter(function (checkbox) {
                    return checkbox.checked;
                }).length;

                countLabel.textContent = selectedCount + ' layanan dicentang';

                checkboxes.forEach(function (checkbox) {
                    var status = checkbox.closest('.siria-trimester-result-check').querySelector('[data-trimester-status]');

                    status.textContent = checkbox.checked ? 'Sudah' : 'Belum';
                    status.classList.toggle('siria-trimester-result-status-done', checkbox.checked);
                    status.classList.toggle('siria-trimester-result-status-empty', ! checkbox.checked);
                });
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', syncPanel);
            });

            panel.querySelectorAll('[data-trimester-result]').forEach(function (input) {
                input.addEventListener('input', function () {
                    var checkbox = input.closest('.siria-trimester-result-item').querySelector('[data-trimester-checkbox]');

                    if (input.value.trim() !== '') {
                        checkbox.checked = true;
                    }

                    syncPanel();
                });
            });
        });
    </script>
</x-layouts.staff>
