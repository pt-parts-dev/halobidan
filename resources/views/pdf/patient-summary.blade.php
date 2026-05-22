<x-layouts.pdf title="Ringkasan Data Pasien">
    <div class="section">
        <h3>Identitas Pasien</h3>
        <table class="grid">
            <tr><td>Nama lengkap</td><td>{{ $patient->nama_lengkap }}</td></tr>
            <tr><td>No. rekam medis</td><td>{{ $patient->no_rekam_medis ?: '-' }}</td></tr>
            <tr><td>NIK</td><td>{{ $patient->nik ?: '-' }}</td></tr>
            <tr><td>No. HP</td><td>{{ $patient->no_hp ?: '-' }}</td></tr>
            <tr><td>Alamat</td><td>{{ $patient->alamat ?: '-' }}</td></tr>
            <tr><td>Nama suami</td><td>{{ $patient->nama_suami ?: '-' }}</td></tr>
            <tr><td>No. HP suami</td><td>{{ $patient->no_hp_suami ?: '-' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Kehamilan Aktif</h3>
        <table class="grid">
            <tr><td>GPA</td><td>{{ $patient->activePregnancy ? 'G'.$patient->activePregnancy->gravida.' P'.$patient->activePregnancy->para.' A'.$patient->activePregnancy->abortus : '-' }}</td></tr>
            <tr><td>HPHT</td><td>{{ $patient->activePregnancy?->hpht?->translatedFormat('d F Y') ?? '-' }}</td></tr>
            <tr><td>HPL</td><td>{{ $patient->activePregnancy?->hpl?->translatedFormat('d F Y') ?? '-' }}</td></tr>
            <tr><td>Usia kehamilan</td><td>{{ $patient->activePregnancy?->usia_kehamilan ? $patient->activePregnancy->usia_kehamilan.' minggu' : '-' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Kunjungan dan Jadwal Terbaru</h3>
        <table class="grid">
            <tr><td>Kunjungan ANC terakhir</td><td>{{ $patient->latestVisit?->tanggal_kunjungan?->translatedFormat('d F Y') ?? '-' }}</td></tr>
            <tr><td>Risiko terakhir</td><td>{{ $patient->latestVisit?->kategori_risiko ? ucfirst($patient->latestVisit->kategori_risiko) : '-' }}</td></tr>
            <tr><td>Pesan bidan</td><td>{{ $patient->latestVisit?->pesan_untuk_ibu ?: '-' }}</td></tr>
        </table>
    </div>

    <div class="footer">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>(________________________)</p>
        <p>Bidan pemeriksa</p>
    </div>
</x-layouts.pdf>
