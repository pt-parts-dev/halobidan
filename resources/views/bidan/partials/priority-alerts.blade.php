<section id="{{ ($desktop ?? false) ? 'perlu-perhatian' : 'perlu-perhatian-mobile' }}" data-priority-alert-section class="hidden {{ ($desktop ?? false) ? 'mt-2.5 rounded-[1rem]' : 'rounded-[1.35rem]' }} overflow-hidden border border-pink-200 bg-white shadow-sm ring-1 ring-pink-100">
    <div class="flex items-center gap-2 bg-[linear-gradient(90deg,#ff1493_0%,#e6007e_100%)] px-4 py-3 text-white">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/20 text-base">!</span>
        <h3 class="text-sm font-black tracking-[-0.01em]">Perlu Perhatian Hari Ini</h3>
    </div>

    <div class="{{ ($desktop ?? false) ? 'grid grid-cols-4 gap-2' : 'space-y-2' }} p-3">
        @foreach ($priorityAlerts as $alert)
            <button type="button" data-priority-alert-trigger="{{ $alert['key'] }}" aria-expanded="false" class="flex {{ ($desktop ?? false) ? 'min-h-[4.75rem]' : 'min-h-12' }} w-full items-center gap-3 rounded-[1rem] border px-3 py-2.5 text-left shadow-sm transition hover:-translate-y-0.5 {{ $alert['tone'] === 'red' ? 'border-rose-200 bg-rose-50 text-rose-900 hover:bg-rose-100' : 'border-amber-200 bg-amber-50 text-amber-900 hover:bg-amber-100' }}">
                <span class="flex h-9 min-w-9 items-center justify-center rounded-full text-sm font-black text-white {{ $alert['tone'] === 'red' ? 'bg-rose-600' : 'bg-amber-500' }}">{{ $alert['value'] }}</span>
                <span class="text-sm font-bold leading-tight">{{ $alert['label'] }}</span>
            </button>
        @endforeach
    </div>

    <div data-priority-alert-panel class="hidden border-t border-slate-100 bg-white p-3">
        @foreach ($priorityAlertActionLists as $key => $list)
            <div data-priority-alert-group="{{ $key }}" class="hidden">
                <div class="mb-2 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h4 class="text-sm font-black text-slate-900">{{ $list['title'] }}</h4>
                        <p class="mt-0.5 text-[0.72rem] font-semibold leading-4 text-slate-500">{{ $list['description'] }}</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap items-center justify-end gap-2">
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[0.68rem] font-black text-slate-700">{{ count($list['patients']) }} pasien</span>
                        <button type="button" data-priority-alert-close class="rounded-full bg-white px-2.5 py-1 text-[0.68rem] font-black text-slate-500 ring-1 ring-slate-200 transition hover:bg-slate-100">Tutup</button>
                    </div>
                </div>

                <div class="{{ ($desktop ?? false) ? 'grid max-h-[14rem] gap-2 overflow-y-auto md:grid-cols-2' : 'max-h-[16rem] space-y-2 overflow-y-auto pr-1' }}">
                    @forelse ($list['patients'] as $patient)
                        <article class="rounded-[0.9rem] border border-slate-100 bg-slate-50 px-3 py-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-black text-slate-900">{{ $patient['name'] }}</p>
                                    <p class="mt-0.5 text-[0.72rem] font-semibold text-slate-500">{{ $patient['meta'] }}</p>
                                    <span class="mt-1.5 inline-flex rounded-full px-2.5 py-1 text-[0.65rem] font-black {{ $patient['risk_class'] }}">{{ $patient['risk_label'] }}</span>
                                </div>
                                <div class="flex shrink-0 flex-col gap-1.5">
                                    <a href="{{ $patient['detail_href'] }}" class="rounded-[0.65rem] bg-slate-900 px-2.5 py-1.5 text-center text-[0.68rem] font-black text-white">Detail</a>
                                    @if ($patient['can_create_anc'] ?? true)
                                        <a href="{{ $patient['anc_href'] }}" class="rounded-[0.65rem] bg-indigo-600 px-2.5 py-1.5 text-center text-[0.68rem] font-black text-white">Input ANC</a>
                                    @else
                                        <span class="rounded-[0.65rem] bg-slate-200 px-2.5 py-1.5 text-center text-[0.68rem] font-black text-slate-400">Input ANC</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-[0.85rem] bg-slate-50 px-3 py-6 text-center text-sm font-semibold text-slate-400 {{ ($desktop ?? false) ? 'md:col-span-2' : '' }}">Tidak ada pasien pada kategori ini.</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</section>
