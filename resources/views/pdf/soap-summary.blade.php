<x-layouts.pdf title="Dokumen SOAP Kebidanan">
    <div class="section">
        <h3>Data Pasien</h3>
        <table class="grid">
            <tr><td>Nama pasien</td><td>{{ $visit->patient?->nama_lengkap }}</td></tr>
            <tr><td>No. rekam medis</td><td>{{ $visit->patient?->no_rekam_medis ?: '-' }}</td></tr>
            <tr><td>Tanggal kunjungan</td><td>{{ $visit->tanggal_kunjungan?->translatedFormat('d F Y') }}</td></tr>
            <tr><td>Bidan</td><td>{{ $visit->bidan?->name }}</td></tr>
        </table>
    </div>

    <div class="section"><h3>S - Subjective</h3><p>{{ $visit->soap_subjective ?: '-' }}</p></div>
    <div class="section"><h3>O - Objective</h3><p>{{ $visit->soap_objective ?: '-' }}</p></div>
    <div class="section"><h3>A - Assessment</h3><p>{{ $visit->soap_assessment ?: '-' }}</p></div>
    <div class="section"><h3>P - Plan</h3><p>{{ $visit->soap_plan ?: '-' }}</p></div>
</x-layouts.pdf>
