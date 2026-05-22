<x-layouts.pdf title="Laporan ANC Bulanan">
    <div class="section">
        <h3>Periode Laporan</h3>
        <p>{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</p>
    </div>

    <div class="section">
        <h3>Daftar Kunjungan</h3>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Pasien</th><th>Bidan</th><th>Diagnosis</th><th>Risiko</th></tr>
            </thead>
            <tbody>
                @forelse ($visits as $visit)
                    <tr>
                        <td>{{ $visit->tanggal_kunjungan?->translatedFormat('d M Y') }}</td>
                        <td>{{ $visit->patient?->nama_lengkap }}</td>
                        <td>{{ $visit->bidan?->name }}</td>
                        <td>{{ $visit->assessment_otomatis ?: $visit->diagnosis ?: '-' }}</td>
                        <td>{{ ucfirst($visit->kategori_risiko) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada data untuk periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.pdf>
