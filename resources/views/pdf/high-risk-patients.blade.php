<x-layouts.pdf title="Daftar Pasien Risiko Tinggi">
    <div class="section">
        <h3>Pasien Risiko Tinggi</h3>
        <table>
            <thead>
                <tr><th>Tanggal ANC</th><th>Pasien</th><th>Diagnosis</th><th>Skor</th><th>Bidan</th></tr>
            </thead>
            <tbody>
                @forelse ($visits as $visit)
                    <tr>
                        <td>{{ $visit->tanggal_kunjungan?->translatedFormat('d M Y') }}</td>
                        <td>{{ $visit->patient?->nama_lengkap }}</td>
                        <td>{{ $visit->assessment_otomatis ?: $visit->diagnosis ?: '-' }}</td>
                        <td>{{ $visit->total_skor_risiko }}</td>
                        <td>{{ $visit->bidan?->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pasien risiko tinggi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.pdf>
