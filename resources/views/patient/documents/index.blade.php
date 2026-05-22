<x-layouts.app title="Dokumen Saya" heading="Dokumen Saya" eyebrow="Cetak dan Unduh" description="Unduh ringkasan pasien dan hasil ANC dalam format PDF.">
    <div class="grid gap-6 xl:grid-cols-[0.7fr,1.3fr]">
        <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h3 class="text-lg font-semibold text-slate-950">Dokumen utama</h3>
            <div class="mt-5 space-y-4">
                <a href="{{ route('patient.documents.patient-summary') }}" class="patient-action-card-link flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-4 text-sm font-medium text-slate-700">
                    <span>Ringkasan data pasien</span>
                    <span>PDF</span>
                </a>
            </div>
        </div>

        <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h3 class="text-lg font-semibold text-slate-950">Hasil ANC terbaru</h3>
            <div class="mt-5 space-y-4">
                @forelse ($visits as $visit)
                    <a href="{{ route('patient.documents.visit-summary', $visit) }}" class="patient-action-card-link flex flex-col gap-2 rounded-2xl border border-slate-200 px-4 py-4">
                        <span class="font-semibold text-slate-950">Hasil ANC {{ $visit->tanggal_kunjungan?->translatedFormat('d F Y') }}</span>
                        <span class="text-sm text-slate-600">{{ $visit->assessment_otomatis ?: $visit->diagnosis ?: 'Assessment belum dicatat' }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-600">Belum ada dokumen ANC yang tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
