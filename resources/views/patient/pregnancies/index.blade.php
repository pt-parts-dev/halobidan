<x-layouts.app title="Kehamilan Saya" heading="Kehamilan Saya" eyebrow="Riwayat Kehamilan" description="Daftar kehamilan aktif dan histori kehamilan yang pernah tercatat dalam sistem.">
    <div class="space-y-4">
        @forelse ($pregnancies as $pregnancy)
            <article class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-lg font-semibold text-slate-950">{{ $pregnancy->summary_label }}</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pregnancy->status_kehamilan === 'aktif' ? 'bg-emerald-100 text-emerald-700' : ($pregnancy->status_kehamilan === 'rujuk' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700') }}">{{ ucfirst($pregnancy->status_kehamilan) }}</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">HPHT: {{ $pregnancy->hpht?->translatedFormat('d F Y') ?? '-' }} | HPL: {{ $pregnancy->hpl?->translatedFormat('d F Y') ?? '-' }} | Usia kehamilan: {{ $pregnancy->usia_kehamilan ? $pregnancy->usia_kehamilan.' minggu' : '-' }}</p>
                    </div>
                    <a href="{{ route('patient.pregnancies.show', $pregnancy) }}" class="patient-action-btn is-solid">Lihat detail</a>
                </div>
            </article>
        @empty
            <div class="rounded-[2rem] bg-white p-6 text-sm text-slate-600 shadow-sm ring-1 ring-slate-200">Belum ada data kehamilan yang tercatat.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $pregnancies->links() }}</div>

    <section class="mt-8 rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-semibold text-slate-950">Riwayat Pendaftaran Layanan Bidan</h3>
                <p class="mt-1 text-sm text-slate-600">Riwayat ini muncul saat Anda klik daftar di menu Cari Bidan.</p>
            </div>
        </div>

        @if ($serviceRegistrations->count())
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                            <th class="px-2 py-3">Tanggal</th>
                            <th class="px-2 py-3">Layanan</th>
                            <th class="px-2 py-3">Bidan</th>
                            <th class="px-2 py-3">No HP Bidan</th>
                            <th class="px-2 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($serviceRegistrations as $registration)
                            @php
                                $statusClass = match ($registration->status) {
                                    'accepted' => 'bg-emerald-100 text-emerald-700',
                                    'rejected' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-amber-100 text-amber-700',
                                };
                            @endphp
                            <tr class="border-b border-slate-100 text-slate-700">
                                <td class="px-2 py-3">{{ $registration->registered_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                <td class="px-2 py-3 font-semibold">{{ $registration->service_code }}</td>
                                <td class="px-2 py-3">{{ $registration->midwife?->name ?? '-' }}</td>
                                <td class="px-2 py-3">{{ $registration->midwife?->no_hp ?? '-' }}</td>
                                <td class="px-2 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($registration->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $serviceRegistrations->links() }}</div>
        @else
            <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                Belum ada riwayat pendaftaran layanan bidan.
            </div>
        @endif
    </section>
</x-layouts.app>
