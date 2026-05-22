<x-layouts.app title="Detail Hasil ANC" heading="Detail Hasil ANC" eyebrow="Pelayanan ANC" description="Rangkuman subjektif, objektif, SOAP, risiko, dan penatalaksanaan pada kunjungan ANC.">
    <div class="grid gap-6 xl:grid-cols-[0.95fr,1.05fr]">
        <div class="space-y-6">
            <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-950">Informasi kunjungan</h3>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $visit->kategori_risiko === 'tinggi' ? 'bg-rose-100 text-rose-700' : ($visit->kategori_risiko === 'sedang' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">{{ ucfirst($visit->kategori_risiko) }}</span>
                </div>
                <table class="mt-5 w-full text-sm">
                    <tbody class="divide-y divide-slate-100">
                        <tr><td class="py-3 text-slate-500">Tanggal kunjungan</td><td class="py-3 font-medium text-slate-950">{{ $visit->tanggal_kunjungan?->translatedFormat('d F Y') }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Jenis kunjungan</td><td class="py-3 font-medium text-slate-950">{{ $visit->jenis_kunjungan ?: '-' }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Keluhan utama</td><td class="py-3 font-medium text-slate-950">{{ $visit->keluhan_utama ?: '-' }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Bidan</td><td class="py-3 font-medium text-slate-950">{{ $visit->bidan?->name ?: '-' }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Tekanan darah</td><td class="py-3 font-medium text-slate-950">{{ $visit->tekanan_darah ?: '-' }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Berat badan</td><td class="py-3 font-medium text-slate-950">{{ $visit->berat_badan ?: '-' }} kg</td></tr>
                        <tr><td class="py-3 text-slate-500">DJJ</td><td class="py-3 font-medium text-slate-950">{{ $visit->djj ?: '-' }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Assessment</td><td class="py-3 font-medium text-slate-950">{{ $visit->assessment_otomatis ?: '-' }}</td></tr>
                        <tr><td class="py-3 text-slate-500">Diagnosis</td><td class="py-3 font-medium text-slate-950">{{ $visit->diagnosis ?: '-' }}</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-lg font-semibold text-slate-950">Faktor risiko</h3>
                <div class="mt-4 flex flex-wrap gap-3">
                    @forelse ($visit->riskFactors as $riskFactor)
                        <span class="rounded-full bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-800">{{ $riskFactor->nama_faktor }} ({{ $riskFactor->pivot->skor }})</span>
                    @empty
                        <p class="text-sm text-slate-600">Tidak ada faktor risiko yang dipilih.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-lg font-semibold text-slate-950">SOAP Kebidanan</h3>
                <div class="mt-5 space-y-4 text-sm leading-7 text-slate-700">
                    <div><p class="font-semibold text-slate-950">S</p><p>{{ $visit->soap_subjective ?: '-' }}</p></div>
                    <div><p class="font-semibold text-slate-950">O</p><p>{{ $visit->soap_objective ?: '-' }}</p></div>
                    <div><p class="font-semibold text-slate-950">A</p><p>{{ $visit->soap_assessment ?: '-' }}</p></div>
                    <div><p class="font-semibold text-slate-950">P</p><p>{{ $visit->soap_plan ?: '-' }}</p></div>
                </div>
            </div>

            <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-lg font-semibold text-slate-950">Rencana tindak lanjut</h3>
                <div class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                    <p><span class="font-semibold text-slate-950">Intervensi:</span> {!! $visit->tindakan ? nl2br(e($visit->tindakan)) : '-' !!}</p>
                    <p><span class="font-semibold text-slate-950">Implementasi:</span> {!! $visit->terapi ? nl2br(e($visit->terapi)) : '-' !!}</p>
                    <p><span class="font-semibold text-slate-950">Evaluasi:</span> {!! $visit->rencana_tindak_lanjut ? nl2br(e($visit->rencana_tindak_lanjut)) : '-' !!}</p>
                    <p><span class="font-semibold text-slate-950">Konseling:</span> {{ $visit->konseling ?: '-' }}</p>
                    <p><span class="font-semibold text-slate-950">Edukasi:</span> {{ $visit->edukasi_diberikan ?: '-' }}</p>
                    <p><span class="font-semibold text-slate-950">Rujukan:</span> {{ $visit->rujukan ?: '-' }}</p>
                    <p><span class="font-semibold text-slate-950">Pesan untuk ibu:</span> {{ $visit->pesan_untuk_ibu ?: '-' }}</p>
                    <p><span class="font-semibold text-slate-950">Jadwal berikutnya:</span> {{ $visit->jadwal_kunjungan_berikutnya?->translatedFormat('d F Y') ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
