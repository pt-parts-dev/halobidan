<x-layouts.app title="Detail Kehamilan" heading="Detail Kehamilan" eyebrow="Riwayat Kehamilan" description="Ringkasan status kehamilan, riwayat, dan kunjungan ANC pada kehamilan ini.">
    <div class="grid gap-6 xl:grid-cols-[0.9fr,1.1fr]">
        <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h3 class="text-lg font-semibold text-slate-950">Informasi Kehamilan</h3>
            <table class="mt-5 w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-3 text-slate-500">GPA</td><td class="py-3 font-medium text-slate-950">G{{ $pregnancy->gravida }} P{{ $pregnancy->para }} A{{ $pregnancy->abortus }}</td></tr>
                    <tr><td class="py-3 text-slate-500">HPHT</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->hpht?->translatedFormat('d F Y') ?? '-' }}</td></tr>
                    <tr><td class="py-3 text-slate-500">HPL</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->hpl?->translatedFormat('d F Y') ?? '-' }}</td></tr>
                    <tr><td class="py-3 text-slate-500">Usia kehamilan</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->usia_kehamilan ? $pregnancy->usia_kehamilan.' minggu' : '-' }}</td></tr>
                    <tr><td class="py-3 text-slate-500">Status</td><td class="py-3 font-medium text-slate-950">{{ ucfirst($pregnancy->status_kehamilan) }}</td></tr>
                    <tr><td class="py-3 text-slate-500">Riwayat obstetri</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->riwayat_obstetri ?: '-' }}</td></tr>
                    <tr><td class="py-3 text-slate-500">Riwayat penyakit dahulu</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->riwayat_penyakit_dahulu ?: '-' }}</td></tr>
                    <tr><td class="py-3 text-slate-500">Riwayat penyakit keluarga</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->riwayat_penyakit_keluarga ?: '-' }}</td></tr>
                    <tr><td class="py-3 text-slate-500">Alergi</td><td class="py-3 font-medium text-slate-950">{{ $pregnancy->riwayat_alergi ?: '-' }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-950">Riwayat ANC pada kehamilan ini</h3>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $pregnancy->antenatalVisits->count() }} kunjungan</span>
            </div>
            <div class="mt-5 space-y-4">
                @forelse ($pregnancy->antenatalVisits as $visit)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-semibold text-slate-950">Kunjungan ANC ke-{{ $visit->kunjungan_ke }}</p>
                                <p class="text-sm text-slate-600">{{ $visit->tanggal_kunjungan?->translatedFormat('d F Y') }} | {{ $visit->assessment_otomatis ?: $visit->diagnosis ?: 'Assessment belum ditulis' }}</p>
                            </div>
                            <a href="{{ route('patient.visits.show', $visit) }}" class="patient-action-btn">Lihat detail</a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-600">Belum ada kunjungan ANC untuk kehamilan ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
