<x-layouts.pdf title="Jadwal Kontrol Pasien">
    <div class="section">
        <h3>Identitas Pasien</h3>
        <table class="grid">
            <tr><td>Nama pasien</td><td>{{ $patient->nama_lengkap }}</td></tr>
            <tr><td>No. rekam medis</td><td>{{ $patient->no_rekam_medis ?: '-' }}</td></tr>
            <tr><td>NIK</td><td>{{ $patient->nik ?: '-' }}</td></tr>
            <tr><td>No. HP</td><td>{{ $patient->no_hp ?: '-' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Daftar Jadwal Kontrol</h3>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Jam</th><th>Status</th><th>Bidan</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @forelse ($patient->schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->tanggal_kunjungan?->translatedFormat('d F Y') }}</td>
                        <td>{{ $schedule->jam_kunjungan ?: '-' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $schedule->status)) }}</td>
                        <td>{{ $schedule->bidan?->name ?: '-' }}</td>
                        <td>{{ $schedule->keterangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada jadwal kontrol.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.pdf>
