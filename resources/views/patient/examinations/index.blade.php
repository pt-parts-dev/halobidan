<x-layouts.app title="Pemeriksaan" heading="Pemeriksaan" eyebrow="" description="Pantau status pendaftaran layanan dan pemeriksaan Anda bersama bidan.">
    <style>
        .ex-wrap { color: #334155; }
        .ex-topbar {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 42px;
            margin-bottom: 10px;
        }
        .ex-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }
        .ex-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            color: #0f172a;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .ex-search-panel { background: transparent; border: 0; border-radius: 0; padding: 0; }
        .ex-search-wrap { position: relative; }
        .ex-search-input {
            width: 100%;
            height: 42px;
            border: 1px solid #d8dee7;
            border-radius: 12px;
            background: #fff;
            padding: 0 14px 0 38px;
            font-size: 15px;
            color: #64748b;
            outline: none;
        }
        .ex-search-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #9ca3af;
            pointer-events: none;
        }
        .ex-toolbar {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .ex-count { font-size: 13px; font-weight: 700; color: #64748b; }
        .ex-filters { position: relative; }
        .ex-filter-trigger { border: 0; background: transparent; padding: 0; }
        .ex-filter-pill {
            border: 1px solid #f0b8d6;
            min-width: 132px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%);
            color: #fff;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 800;
            line-height: 1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(225, 29, 116, 0.22), inset 0 1px 0 rgba(255,255,255,.25);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .ex-filter-pill:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(225, 29, 116, 0.28), inset 0 1px 0 rgba(255,255,255,.32);
        }
        .ex-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f472b6;
            display: inline-block;
            flex-shrink: 0;
        }
        .ex-filter-chevron {
            width: 8px;
            height: 8px;
            border-right: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(45deg) translateY(-1px);
            transition: transform .2s ease;
        }
        .ex-filters.is-open .ex-filter-chevron { transform: rotate(-135deg) translateY(-1px); }
        .ex-filter-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: min(210px, calc(100vw - 36px));
            background: #fff;
            border: 1px solid #f2c9de;
            border-radius: 16px;
            padding: 10px;
            box-shadow: 0 18px 32px rgba(15, 23, 42, 0.14);
            display: none;
            z-index: 35;
        }
        .ex-filters.is-open .ex-filter-menu { display: grid; gap: 6px; }
        .ex-filter-option {
            border: 0;
            border-radius: 10px;
            background: transparent;
            padding: 10px 11px;
            display: flex;
            align-items: center;
            gap: 9px;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }
        .ex-filter-option.is-active { background: #f9e7f2; color: #be185d; }
        .ex-filter-option:hover { background: #fff1f7; color: #be185d; }
        .ex-filter-option-dot { width: 8px; height: 8px; border-radius: 50%; background: #ec4899; flex-shrink: 0; }
        .ex-filter-option[data-filter="pending"] .ex-filter-option-dot { background: #f59e0b; }
        .ex-filter-option[data-filter="accepted"] .ex-filter-option-dot { background: #22c55e; }
        .ex-filter-option[data-filter="rejected"] .ex-filter-option-dot { background: #ef4444; }

        .ex-head { margin-top: 8px; }
        .ex-head h3 {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .ex-head p { margin: .35rem 0 0; font-size: 1rem; color: #475569; }

        .ex-list { margin-top: 1rem; display: grid; gap: .9rem; }
        .ex-item {
            border: 0;
            border-radius: 1.9rem;
            background:
                radial-gradient(120% 95% at 100% 0%, rgba(255, 117, 181, 0.14) 0%, rgba(255, 117, 181, 0) 42%),
                linear-gradient(180deg, #fffefe 0%, #fff7fb 100%);
            padding: 1.05rem;
            box-shadow:
                0 2px 4px rgba(15, 23, 42, 0.04),
                0 14px 30px rgba(219, 39, 119, 0.1);
            display: grid;
            gap: .9rem;
        }
        .ex-item-profile {
            display: grid;
            grid-template-columns: 84px minmax(0, 1fr);
            gap: .82rem;
            align-items: start;
        }
        .ex-item-avatar {
            width: 84px;
            height: 84px;
            border-radius: 1.2rem;
            background: #fce7f3;
            border: 1px solid #f4c9de;
            object-fit: cover;
        }
        .ex-item-head { display:flex; justify-content:space-between; align-items:flex-start; gap:.65rem; }
        .ex-item-title { margin:0; color:#0f172a; font-size:1.15rem; font-weight:900; line-height:1.2; letter-spacing:-.01em; }
        .ex-item-date { margin:.22rem 0 0; color:#64748b; font-size:.8rem; font-weight:600; }
        .ex-bidan-chip {
            margin-top: .45rem;
            display: inline-flex;
            align-items: center;
            gap: .42rem;
            border: 1px solid #f6d5e7;
            background: #fff3fa;
            color: #475569;
            border-radius: 999px;
            padding: .32rem .64rem;
            font-size: .82rem;
            font-weight: 700;
        }
        .ex-bidan-chip i { color: #ec4899; font-size: .8rem; }
        .ex-status { border-radius:999px; padding:.35rem .72rem; font-size:.78rem; font-weight:800; }
        .ex-divider {
            border-top: 1px solid #f3dce8;
            margin-top: .1rem;
            padding-top: .85rem;
        }
        .ex-tiles {
            display: grid;
            grid-template-columns: 1fr;
            gap: .72rem;
        }
        .ex-tile {
            border: 0;
            border-radius: 0;
            background: transparent;
            padding: .7rem .72rem;
            display: flex;
            gap: .62rem;
            align-items: flex-start;
        }
        .ex-tile-icon {
            width: 2rem;
            height: 2rem;
            border-radius: .7rem;
            display: grid;
            place-items: center;
            font-size: .92rem;
            flex-shrink: 0;
        }
        .ex-tile-icon.keluhan { background: #efe8ff; color: #7c3aed; }
        .ex-tile-icon.risiko { background: #fff2e8; color: #f97316; }
        .ex-tile-icon.kunjungan { background: #eaf5ff; color: #0284c7; }
        .ex-tile small {
            display: block;
            color: #64748b;
            font-size: .54rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
            margin-bottom: .12rem;
        }
        .ex-tile b {
            display: block;
            color: #0f172a;
            font-size: .66rem;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }
        .ex-empty { margin-top:1rem; border-radius:.9rem; border:1px dashed #d1d5db; background:#f8fafc; padding:.9rem; font-size:.9rem; color:#64748b; }
        .ex-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .6rem;
            margin-top: .4rem;
        }
        .ex-btn {
            border-radius: .85rem;
            min-height: 2.7rem;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            text-decoration: none;
            font-size: .86rem;
            font-weight: 800;
        }
        .ex-btn-wa {
            background: #fff;
            border-color: #f2bfd8;
            color: #be185d;
        }
        .ex-btn-result {
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%);
            color: #fff;
            box-shadow: 0 8px 16px rgba(225, 29, 116, 0.2);
        }

        @media (max-width: 1024px) {
            .patient-topbar-actions { display:none !important; }
            .ex-head h3 { font-size: 1.55rem; }
            .ex-head p { font-size: .93rem; }
            .ex-tiles {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0;
            }
            .ex-tile {
                border: 0;
                border-right: 1px solid #d7dee8;
                border-radius: 0;
                min-height: 86px;
                padding: .58rem .5rem;
            }
            .ex-tile:last-child { border-right: 0; }
            .ex-tile b { font-size: .66rem; line-height: 1.2; }
            .ex-tile small { font-size: .52rem; }
            .ex-head { display: none; }
            .ex-item-profile { grid-template-columns: 72px minmax(0, 1fr); }
            .ex-item-avatar { width: 72px; height: 72px; border-radius: 1rem; }
            .ex-item-title { font-size: 1.04rem; }
            .ex-actions { grid-template-columns: 1fr; }
        }
        @media (min-width: 1025px) {
            .ex-tiles {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0;
            }
            .ex-tile {
                border: 0;
                border-right: 1px solid #d7dee8;
                border-radius: 0;
                min-height: 82px;
            }
            .ex-tile:last-child {
                border-right: 0;
            }
        }
    </style>

    <div class="ex-wrap cb-wrap">
        <div class="cb-topbar">
            <a href="{{ route('patient.dashboard') }}" class="cb-back" aria-label="Kembali ke beranda">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali</span>
            </a>
            <h1 class="cb-title">Pemeriksaan</h1>
        </div>

        <section class="cb-search-panel">
            <form id="exSearchForm" onsubmit="return false;">
                <label class="sr-only" for="exQ">Cari pendaftaran</label>
                <div class="cb-search-wrap">
                    <span class="cb-search-icon">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </span>
                    <input id="exQ" type="search" class="cb-search-input" placeholder="Cari nama pasien, nomor RM, alamat, atau nomor HP...">
                </div>

                <div class="cb-toolbar">
                    <p class="cb-count" id="exCount">Menampilkan {{ $serviceRegistrations->count() }} pasien.</p>
                    <div class="cb-filters" id="exFilters">
                        <div class="cb-filter-trigger">
                            <button type="button" class="cb-filter-pill" id="exFilterToggle" aria-haspopup="true" aria-expanded="false">
                                <span class="cb-filter-dot"></span>
                                <span id="exFilterActiveLabel">Semua</span>
                                <span class="cb-filter-chevron" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="cb-filter-menu">
                            <button type="button" class="cb-filter-option is-active" data-filter="all"><span class="cb-filter-option-dot"></span>Semua</button>
                            <button type="button" class="cb-filter-option" data-filter="pending"><span class="cb-filter-option-dot"></span>Pending</button>
                            <button type="button" class="cb-filter-option" data-filter="accepted"><span class="cb-filter-option-dot"></span>Diterima</button>
                            <button type="button" class="cb-filter-option" data-filter="rejected"><span class="cb-filter-option-dot"></span>Ditolak</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section class="ex-head">
            <h3>Riwayat Pendaftaran Layanan Bidan</h3>
            <p>Riwayat ini muncul saat Anda klik daftar di menu Cari Bidan.</p>
        </section>

        @if ($serviceRegistrations->count())
            <section class="ex-list" id="exList">
                @foreach ($serviceRegistrations as $registration)
                    @php
                        $statusClass = match ($registration->status) {
                            'accepted' => 'bg-emerald-100 text-emerald-700',
                            'rejected' => 'bg-rose-100 text-rose-700',
                            default => 'bg-amber-100 text-amber-700',
                        };
                        $midwifeId = (int) ($registration->midwife?->id ?? 0);
                        $midwifeAvatar = asset('assets/img/logo.png');
                        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                            $candidate = public_path('assets/img/bidan/profile-'.$midwifeId.'.'.$ext);
                            if ($midwifeId > 0 && file_exists($candidate)) {
                                $midwifeAvatar = asset('assets/img/bidan/profile-'.$midwifeId.'.'.$ext);
                                break;
                            }
                        }
                        $keluhan = trim((string) ($registration->keluhan ?? $registration->complaint ?? '-'));
                        $risiko = trim((string) ($registration->tingkat_risiko ?? $registration->risk_level ?? 'Risiko Sedang'));
                        $kunjungan = trim((string) ($registration->jenis_kunjungan ?? $registration->visit_type ?? $registration->service_code ?? '-'));
                        $searchBlob = strtolower(trim(
                            ($registration->service_code ?? '') . ' ' .
                            ($keluhan ?? '') . ' ' .
                            ($registration->midwife?->name ?? '') . ' ' .
                            ($registration->midwife?->no_hp ?? '') . ' ' .
                            ($registration->registered_at?->translatedFormat('d M Y H:i') ?? '') . ' ' .
                            ($registration->status ?? '')
                        ));
                    @endphp
                    <article class="ex-item" data-status="{{ strtolower($registration->status ?? 'pending') }}" data-search="{{ $searchBlob }}">
                            <div class="ex-item-profile">
                                <img src="{{ $midwifeAvatar }}" alt="Foto bidan" class="ex-item-avatar">
                                <div>
                            <div class="ex-item-head">
                                <div>
                                    <p class="ex-item-date">{{ $registration->registered_at?->translatedFormat('d M Y H:i') ?? '-' }}</p>
                                    <div class="ex-bidan-chip"><i class="fa-solid fa-user-nurse" aria-hidden="true"></i>{{ $registration->midwife?->name ?? '-' }}</div>
                                </div>
                                <span class="ex-status {{ $statusClass }}">{{ ucfirst($registration->status) }}</span>
                            </div>
                                </div>
                            </div>
                            <div class="ex-divider">
                            <div class="ex-tiles">
                                <div class="ex-tile">
                                    <span class="ex-tile-icon keluhan"><i class="fa-solid fa-stethoscope" aria-hidden="true"></i></span>
                                    <div><small>Keluhan</small><b>{{ $keluhan !== '' ? $keluhan : '-' }}</b></div>
                                </div>
                                <div class="ex-tile">
                                    <span class="ex-tile-icon risiko"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
                                    <div><small>Risiko</small><b>{{ $risiko }}</b></div>
                                </div>
                                <div class="ex-tile">
                                    <span class="ex-tile-icon kunjungan"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
                                    <div><small>Jenis Kunjungan</small><b>{{ $kunjungan }}</b></div>
                                </div>
                            </div>
                            <div class="ex-actions">
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', (string) ($registration->midwife?->no_hp ?? '')) }}" target="_blank" rel="noopener" class="ex-btn ex-btn-wa">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                    <span>Hubungi Bidan</span>
                                </a>
                                <a href="{{ route('patient.documents.index') }}" class="ex-btn ex-btn-result">
                                    <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                                    <span>Hasil Pemeriksaan</span>
                                </a>
                            </div>
                            </div>
                        </article>
                    @endforeach
            </section>

            <div class="mt-4">{{ $serviceRegistrations->links() }}</div>
        @else
            <div class="ex-empty">Belum ada riwayat pendaftaran layanan bidan.</div>
        @endif
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('exQ');
            const listEl = document.getElementById('exList');
            const countEl = document.getElementById('exCount');
            const filtersEl = document.getElementById('exFilters');
            const filterToggle = document.getElementById('exFilterToggle');
            const activeLabelEl = document.getElementById('exFilterActiveLabel');
            const filterOptions = document.querySelectorAll('.cb-filter-option');
            if (!listEl) return;

            let activeFilter = 'all';
            const labels = { all: 'Semua', pending: 'Pending', accepted: 'Diterima', rejected: 'Ditolak' };

            const applyFilter = () => {
                const q = (searchInput?.value || '').toLowerCase().trim();
                const cards = listEl.querySelectorAll('.ex-item');
                let visible = 0;
                cards.forEach((card) => {
                    const status = card.dataset.status || 'pending';
                    const blob = card.dataset.search || '';
                    const statusMatch = activeFilter === 'all' || status === activeFilter;
                    const queryMatch = q === '' || blob.includes(q);
                    const show = statusMatch && queryMatch;
                    card.style.display = show ? '' : 'none';
                    if (show) visible += 1;
                });
                if (countEl) countEl.textContent = `Menampilkan ${visible} pasien.`;
            };

            searchInput?.addEventListener('input', applyFilter);
            filterOptions.forEach((button) => {
                button.addEventListener('click', () => {
                    activeFilter = button.dataset.filter || 'all';
                    filterOptions.forEach((opt) => opt.classList.remove('is-active'));
                    button.classList.add('is-active');
                    if (activeLabelEl) activeLabelEl.textContent = labels[activeFilter] || labels.all;
                    filtersEl?.classList.remove('is-open');
                    filterToggle?.setAttribute('aria-expanded', 'false');
                    applyFilter();
                });
            });
            filterToggle?.addEventListener('click', () => {
                const isOpen = filtersEl?.classList.toggle('is-open');
                filterToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            document.addEventListener('click', (event) => {
                if (!filtersEl) return;
                if (!filtersEl.contains(event.target)) {
                    filtersEl.classList.remove('is-open');
                    filterToggle?.setAttribute('aria-expanded', 'false');
                }
            });
            applyFilter();
        })();
    </script>
</x-layouts.app>
