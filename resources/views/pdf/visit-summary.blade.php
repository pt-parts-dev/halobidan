<x-layouts.pdf title="Hasil Pemeriksaan ANC">
    <div class="section">
        <h3>Identitas</h3>
        <table class="grid">
            <tr><td>Nama pasien</td><td>{{ $visit->patient?->nama_lengkap }}</td></tr>
            <tr><td>No. rekam medis</td><td>{{ $visit->patient?->no_rekam_medis ?: '-' }}</td></tr>
            <tr><td>Tanggal kunjungan</td><td>{{ $visit->tanggal_kunjungan?->translatedFormat('d F Y') }}</td></tr>
            <tr><td>Trimester</td><td>{{ $visit->trimester ? config("anc.trimester_options.{$visit->trimester}", 'Trimester '.$visit->trimester) : '-' }}</td></tr>
            <tr><td>Bidan</td><td>{{ $visit->bidan?->name }}</td></tr>
            <tr><td>Kunjungan ke</td><td>{{ $visit->kunjungan_ke }}</td></tr>
            <tr><td>Jenis kunjungan</td><td>{{ $visit->jenis_kunjungan ?: '-' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Hasil Pemeriksaan</h3>
        <table class="grid">
            <tr><td>Keluhan utama</td><td>{{ $visit->keluhan_utama ?: '-' }}</td></tr>
            <tr><td>Tekanan darah</td><td>{{ $visit->tekanan_darah ?: '-' }}</td></tr>
            <tr><td>Berat badan</td><td>{{ $visit->berat_badan ?: '-' }} kg</td></tr>
            <tr><td>DJJ</td><td>{{ $visit->djj ?: '-' }}</td></tr>
            <tr><td>Tablet tambah darah</td><td>{{ $visit->tablet_fe ?: '-' }}</td></tr>
            <tr><td>USG</td><td>{{ $visit->usg ?: '-' }}</td></tr>
            <tr><td>Hb</td><td>{{ $visit->hemoglobin ?: '-' }}</td></tr>
            <tr><td>Golongan darah</td><td>{{ $visit->golongan_darah ?: '-' }}</td></tr>
            <tr><td>Protein urine</td><td>{{ $visit->protein_urin ?: '-' }}</td></tr>
            <tr><td>Gula darah</td><td>{{ $visit->gula_darah ?: '-' }}</td></tr>
            <tr><td>PPIA</td><td>{!! $visit->ppia ? nl2br(e($visit->ppia)) : '-' !!}</td></tr>
            <tr><td>Tata laksana kasus</td><td>{{ $visit->tata_laksana_kasus ?: '-' }}</td></tr>
            <tr><td>Assessment otomatis</td><td>{{ $visit->assessment_otomatis ?: '-' }}</td></tr>
            <tr><td>Diagnosis</td><td>{{ $visit->diagnosis ?: '-' }}</td></tr>
            <tr><td>Kategori risiko</td><td>{{ ucfirst($visit->kategori_risiko) }}</td></tr>
            <tr><td>Intervensi</td><td>{!! $visit->tindakan ? nl2br(e($visit->tindakan)) : '-' !!}</td></tr>
            <tr><td>Implementasi</td><td>{!! $visit->terapi ? nl2br(e($visit->terapi)) : '-' !!}</td></tr>
            <tr><td>Evaluasi</td><td>{!! $visit->rencana_tindak_lanjut ? nl2br(e($visit->rencana_tindak_lanjut)) : '-' !!}</td></tr>
            <tr><td>Edukasi</td><td>{{ $visit->edukasi_diberikan ?: '-' }}</td></tr>
            <tr><td>Rujukan</td><td>{{ $visit->rujukan ?: '-' }}</td></tr>
        </table>
    </div>

    @php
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

            return implode(' | ', $parts);
        };
    @endphp

    <div class="section">
        <h3>Hasil Pelayanan ANC per Trimester</h3>
        <table class="grid">
            @foreach ($ancTrimesterChecklist as $trimesterKey => $trimester)
                @php
                    $selectedItems = (array) ($selectedTrimesterChecklist[$trimesterKey] ?? []);
                    $results = (array) ($trimesterResults[$trimesterKey] ?? []);
                    $selectedLabels = collect(array_unique(array_merge($selectedItems, array_keys($results))))
                        ->map(function (string $itemKey) use ($trimester, $results, $ancResultSources, $formatAncSourceResult): ?string {
                            if (! isset($trimester['items'][$itemKey])) {
                                return null;
                            }

                            $result = isset($ancResultSources[$itemKey])
                                ? $formatAncSourceResult($ancResultSources[$itemKey])
                                : trim((string) ($results[$itemKey] ?? ''));

                            return $result !== ''
                                ? $trimester['items'][$itemKey].': '.$result
                                : $trimester['items'][$itemKey];
                        })
                        ->filter()
                        ->implode(', ');
                @endphp
                <tr><td>{{ $trimester['label'] }}</td><td>{{ $selectedLabels !== '' ? $selectedLabels : '-' }}</td></tr>
            @endforeach
        </table>
    </div>
</x-layouts.pdf>
