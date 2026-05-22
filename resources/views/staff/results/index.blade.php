<x-layouts.staff
    title="Hasil Pemeriksaan"
    heading="Hasil Pemeriksaan ANC"
    description="Menampilkan hasil ANC terbaru dalam format ringkas, siap dibuka detailnya, dicetak, atau diunduh dalam bentuk PDF."
>
    <style>
        .siria-result-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .siria-result-intro,
        .siria-result-table-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .siria-result-intro {
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(248,250,255,.98));
        }

        .siria-result-breadcrumb {
            color: #3b82c4;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .siria-result-title {
            margin-top: .65rem;
            color: #0f172a;
            font-size: clamp(1.7rem, 2vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .siria-result-subtitle {
            margin-top: .7rem;
            max-width: 56rem;
            color: #64748b;
            font-size: .98rem;
            line-height: 1.7;
        }

        .siria-result-table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.35rem 1.5rem 1rem;
        }

        .siria-result-table-title {
            color: #0f172a;
            font-size: 1.04rem;
            font-weight: 800;
        }

        .siria-result-table-caption {
            margin-top: .25rem;
            color: #64748b;
            font-size: .88rem;
        }

        .siria-result-table-scroll {
            overflow-x: auto;
        }

        .siria-result-table {
            width: 100%;
            min-width: 940px;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: .92rem;
        }

        .siria-result-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .8rem;
            font-weight: 800;
            padding: 1rem 1.15rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .siria-result-table tbody td {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }

        .siria-result-table tbody tr:hover {
            background: #fdf2f8;
        }

        .siria-result-patient {
            color: #0f172a;
            font-weight: 700;
        }

        .siria-result-diagnosis {
            max-width: 28rem;
            color: #475569;
            line-height: 1.65;
        }

        .siria-result-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .4rem .78rem;
            font-size: .75rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .siria-result-risk-low {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-result-risk-medium {
            background: #ffedd5;
            color: #c2410c;
        }

        .siria-result-risk-high {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-result-risk-unknown {
            background: #ede9fe;
            color: #6d28d9;
        }

        .siria-result-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
        }

        .siria-result-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .88rem;
            padding: .58rem .82rem;
            font-size: .74rem;
            font-weight: 800;
            text-decoration: none;
        }

        .siria-result-detail {
            background: #eef2ff;
            color: #4338ca;
        }

        .siria-result-print {
            background: #eff6ff;
            color: #2563eb;
        }

        .siria-result-pdf {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .siria-result-table-footer {
            border-top: 1px solid #eef2f7;
            padding: 1rem 1.35rem;
        }

        .siria-result-empty {
            display: flex;
            min-height: 280px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 2rem;
            text-align: center;
        }

        .siria-result-empty-title {
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .siria-result-empty-text {
            max-width: 28rem;
            color: #64748b;
            font-size: .92rem;
            line-height: 1.7;
        }
    </style>

    <div class="siria-result-page">
        <section class="siria-result-intro">
            <div class="siria-result-breadcrumb">{{ auth()->user()?->name ?? 'Bidan' }} / Hasil Pemeriksaan</div>
            <h2 class="siria-result-title">Hasil Pemeriksaan ANC</h2>
            <p class="siria-result-subtitle">
                Menampilkan hasil ANC terbaru dalam format ringkas, siap dibuka detailnya, dicetak, atau diunduh dalam bentuk PDF.
            </p>
        </section>

        <section class="siria-result-table-card">
            <div class="siria-result-table-head">
                <div>
                    <h3 class="siria-result-table-title">Daftar Hasil ANC Terbaru</h3>
                    <p class="siria-result-table-caption">Ringkasan hasil pemeriksaan ANC terbaru dari database aktif, lengkap dengan diagnosis dan status risiko.</p>
                </div>
            </div>

            @if ($visits->count())
                <div class="siria-result-table-scroll">
                    <table class="siria-result-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Diagnosis</th>
                                <th>Risiko</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($visits as $visit)
                                @php
                                    $riskClass = match ($visit->kategori_risiko) {
                                        'tinggi' => 'siria-result-risk-high',
                                        'sedang' => 'siria-result-risk-medium',
                                        'tidak_terdeteksi' => 'siria-result-risk-unknown',
                                        default => 'siria-result-risk-low',
                                    };
                                @endphp
                                <tr>
                                    <td>{{ optional($visit->tanggal_kunjungan)->translatedFormat('d M Y') }}</td>
                                    <td class="siria-result-patient">{{ $visit->patient?->nama_lengkap }}</td>
                                    <td class="siria-result-diagnosis">{{ \Illuminate\Support\Str::limit($visit->assessment_otomatis ?: $visit->diagnosis ?: $visit->keluhan_utama, 72) }}</td>
                                    <td>
                                        <span class="siria-result-badge {{ $riskClass }}">
                                            {{ str($visit->kategori_risiko)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="siria-result-actions">
                                            <a href="{{ route('staff.visits.show', $visit) }}" class="siria-result-btn siria-result-detail">Detail</a>
                                            <a href="{{ route('staff.visits.print', $visit) }}" class="siria-result-btn siria-result-print">Cetak</a>
                                            <a href="{{ route('staff.visits.pdf', $visit) }}" class="siria-result-btn siria-result-pdf">PDF</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="siria-result-table-footer">
                    {{ $visits->links() }}
                </div>
            @else
                <div class="siria-result-empty">
                    <div class="siria-result-empty-title">Belum ada hasil pemeriksaan.</div>
                    <div class="siria-result-empty-text">
                        Data hasil ANC akan tampil di sini setelah pemeriksaan dicatat oleh bidan.
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-layouts.staff>
