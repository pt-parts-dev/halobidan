@props([
    'title' => 'Dashboard',
    'heading' => 'Dashboard',
    'description' => null,
    'showTopbarActions' => null,
    'showTopbarBrand' => null,
    'showTopbar' => true,
    'serviceTopbarCount' => 0,
])

@php
    $user = auth()->user();
    $compactTopbarRoutes = ['staff.patients.*', 'staff.anc.*', 'staff.visits.create'];
    $shouldShowTopbarBrand = $showTopbarBrand ?? ! request()->routeIs(...$compactTopbarRoutes);
    $disableSoftNav = false;
    $mainMenuLabel = 'Semua Menu';
    $mainMenuIcon = '<svg class="siria-mobile-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M4 6.5h16"/><path d="M4 12h16"/><path d="M4 17.5h16"/></svg>';
    $mobileMenuItems = [
        ['label' => 'Pengaturan', 'route' => 'staff.settings.profile', 'icon' => 'fa-solid fa-gear', 'tone' => 'slate'],
        ['label' => 'Riwayat Kunjungan', 'route' => 'staff.visits.index', 'icon' => 'fa-solid fa-clock-rotate-left', 'tone' => 'purple'],
        ['label' => 'Jadwal Kunjungan', 'route' => 'staff.schedules.index', 'icon' => 'fa-regular fa-calendar', 'tone' => 'indigo'],
        ['label' => 'Kalender Persalinan', 'route' => 'staff.delivery-calendar.index', 'icon' => 'fa-regular fa-calendar-check', 'tone' => 'pink'],
        ['label' => 'Monitoring', 'route' => 'staff.breastfeeding.monitoring', 'icon' => 'fa-solid fa-list-check', 'tone' => 'teal'],
        ['label' => 'Konsultasi', 'route' => 'staff.breastfeeding.counseling', 'icon' => 'fa-regular fa-comments', 'tone' => 'amber'],
        ['label' => 'Reminder', 'route' => 'staff.breastfeeding.reminders', 'icon' => 'fa-regular fa-bell', 'tone' => 'cyan'],
        ['label' => 'Laporan', 'route' => 'reports.index', 'icon' => 'fa-regular fa-file-lines', 'tone' => 'violet'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest').'?v='.(file_exists(public_path('manifest.webmanifest')) ? filemtime(public_path('manifest.webmanifest')) : time()) }}">
    <meta name="theme-color" content="#ec1686">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}?v={{ file_exists(public_path('assets/vendor/fontawesome/css/all.min.css')) ? filemtime(public_path('assets/vendor/fontawesome/css/all.min.css')) : time() }}">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <x-shared.client-timezone-script />
    <link rel="stylesheet" href="{{ asset('css/siria.css') }}?v={{ file_exists(public_path('css/siria.css')) ? filemtime(public_path('css/siria.css')) : time() }}">
    <x-shared.modern-datepicker-styles />
    <style>
        html, body, * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        *::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }
        .hb-nav-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: grid;
            place-items: center;
            background: rgba(247, 250, 255, .56);
            backdrop-filter: blur(5px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .16s ease, visibility .16s ease;
        }
        .hb-nav-loader.is-visible {
            opacity: 1;
            visibility: visible;
        }
        .hb-nav-loader-dot {
            width: min(560px, calc(100vw - 2rem));
            border-radius: 1.1rem;
            background: #ffffff;
            border: 1px solid #f2dae7;
            box-shadow: 0 18px 42px rgba(15, 23, 42, .12);
            padding: 1rem;
            display: grid;
            gap: .8rem;
        }
        .hb-nav-skeleton-line {
            position: relative;
            overflow: hidden;
            border-radius: .62rem;
            background: #f5f0f4;
            height: .78rem;
        }
        .hb-nav-skeleton-line::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,.75), rgba(255,255,255,0));
            animation: hbNavSkeletonShimmer 1.1s infinite;
        }
        .hb-nav-skeleton-line.is-title { width: 54%; height: 1rem; }
        .hb-nav-skeleton-line.is-medium { width: 86%; }
        .hb-nav-skeleton-line.is-short { width: 62%; }
        .hb-nav-skeleton-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .65rem;
            margin-top: .2rem;
        }
        .hb-nav-skeleton-chip {
            position: relative;
            overflow: hidden;
            border-radius: .8rem;
            height: 2.9rem;
            background: #f7f3f6;
            border: 1px solid #f3e5ec;
        }
        .hb-nav-skeleton-chip::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,.72), rgba(255,255,255,0));
            animation: hbNavSkeletonShimmer 1.1s infinite;
        }
        @keyframes hbNavSkeletonShimmer {
            to { transform: translateX(100%); }
        }
        :root {
            --siria-bg-app: #f4f7fb;
            --siria-bg-surface: #ffffff;
            --siria-bg-soft: #fff1f7;
            --siria-text-main: #172033;
            --siria-text-muted: #64748b;
            --siria-line: #e8edf5;
            --siria-accent: #ec1686;
            --siria-accent-strong: #ff1493;
            --siria-shadow-soft: 0 14px 28px rgba(15, 23, 42, .14);
            --siria-shadow-card: 0 10px 24px rgba(15, 23, 42, .08);
        }
        @media (max-width: 1023px) {
            .siria-mobile-menu {
                display: none;
            }
            .siria-mobile-bottom-nav {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 30000;
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: .02rem;
                border: 1px solid #e5e7eb;
                border-radius: 0;
                background: #ffffff;
                box-shadow: 0 10px 26px rgba(15, 23, 42, .14);
                padding: .32rem .38rem .44rem;
            }
            .siria-mobile-bottom-link,
            .siria-mobile-bottom-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: .16rem;
                min-height: 2.62rem;
                border: 0;
                border-radius: .72rem;
                text-decoration: none;
                background: transparent;
                color: #b6bcc7;
                font-size: .63rem;
                font-weight: 500;
                line-height: 1;
                cursor: pointer;
                position: relative;
                border: 0 !important;
                box-shadow: none !important;
                outline: none !important;
                -webkit-tap-highlight-color: transparent;
            }
            .siria-mobile-bottom-link:hover,
            .siria-mobile-bottom-link:focus,
            .siria-mobile-bottom-link:active,
            .siria-mobile-bottom-btn:hover,
            .siria-mobile-bottom-btn:focus,
            .siria-mobile-bottom-btn:active {
                background: transparent !important;
                border: 0 !important;
                box-shadow: none !important;
                outline: none !important;
                color: #b6bcc7 !important;
            }
            .siria-mobile-bottom-link.is-active,
            .siria-mobile-bottom-btn.is-open {
                color: var(--siria-accent) !important;
            }
            .siria-mobile-bottom-nav.is-menu-open .siria-mobile-bottom-link.is-active {
                color: #b6bcc7;
            }
            .siria-mobile-bottom-nav.is-menu-open .siria-mobile-bottom-link.is-active .siria-mobile-bottom-icon {
                opacity: .62;
            }
            
            .siria-mobile-bottom-icon {
                font-size: 1rem;
                line-height: 1;
                opacity: .62;
            }
            .siria-mobile-bottom-link.is-active .siria-mobile-bottom-icon,
            .siria-mobile-bottom-btn.is-open .siria-mobile-bottom-icon { opacity: 1; }
            .siria-mobile-bottom-btn.is-open {
                color: var(--siria-accent);
            }
            .siria-mobile-bottom-icon::before { font-family: "Font Awesome 6 Free"; font-weight: 900; }
            .siria-mobile-bottom-icon.is-home::before { content: "\f015"; }
            .siria-mobile-bottom-icon.is-patients::before { content: "\f0c0"; }
            .siria-mobile-bottom-icon.is-anc::before { content: "\f0f1"; }
            .siria-mobile-bottom-icon.is-schedule::before { content: "\f073"; font-weight: 400; }
            .siria-mobile-bottom-icon.is-menu::before { content: "\f0c9"; }
            .siria-mobile-menu-modal[hidden] {
                display: none;
            }
            .siria-mobile-menu-modal {
                position: fixed;
                inset: 0;
                z-index: 95;
            }
            .siria-mobile-menu-backdrop {
                position: absolute;
                inset: 0 0 4.2rem 0;
                background: rgba(15, 23, 42, .42);
            }
            .siria-mobile-menu-sheet {
                position: absolute;
                left: .7rem;
                right: .7rem;
                bottom: 4.2rem;
                max-height: min(62vh, 540px);
                overflow-y: auto;
                border: 1px solid #edf1f7;
                border-radius: 1.18rem;
                background:
                    radial-gradient(120% 80% at 100% -10%, rgba(236, 22, 134, .09) 0%, rgba(236, 22, 134, 0) 55%),
                    #fff;
                box-shadow: 0 24px 56px rgba(15, 23, 42, .22);
                padding: .88rem .76rem .88rem;
            }
            .siria-mobile-menu-sheet::before {
                content: "";
                display: block;
                width: 2.4rem;
                height: .28rem;
                margin: 0 auto .62rem;
                border-radius: 999px;
                background: #d8e0ec;
            }
            .siria-mobile-menu-sheet h3 {
                margin: 0 .14rem .68rem;
                color: var(--siria-text-main);
                font-size: 1.08rem;
                font-weight: 900;
                letter-spacing: -.01em;
            }
            .siria-mobile-menu-list {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: .52rem .3rem;
            }
            .siria-mobile-menu-item {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: .32rem;
                border: none;
                border-radius: .64rem;
                background: transparent;
                color: #25324a;
                padding: .38rem .18rem;
                text-decoration: none;
                font-size: .77rem;
                font-weight: 650;
                text-align: center;
                min-height: 4.6rem;
            }
            .siria-mobile-menu-item-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.82rem;
                height: 2.82rem;
                border-radius: .9rem;
                color: #fff;
                font-size: 1.02rem;
                font-weight: 900;
                flex: 0 0 2.82rem;
                box-shadow: 0 10px 20px rgba(236, 22, 134, .26);
            }
            .siria-mobile-menu-item-icon.is-green { background: linear-gradient(135deg, #16a34a, #22c55e); }
            .siria-mobile-menu-item-icon.is-blue { background: linear-gradient(135deg, #2563eb, #3b82f6); }
            .siria-mobile-menu-item-icon.is-orange { background: linear-gradient(135deg, #ea580c, #f59e0b); }
            .siria-mobile-menu-item-icon.is-purple { background: linear-gradient(135deg, #7c3aed, #a855f7); }
            .siria-mobile-menu-item-icon.is-indigo { background: linear-gradient(135deg, #4f46e5, #6366f1); }
            .siria-mobile-menu-item-icon.is-pink { background: linear-gradient(135deg, #db2777, #f472b6); }
            .siria-mobile-menu-item-icon.is-teal { background: linear-gradient(135deg, #0f766e, #14b8a6); }
            .siria-mobile-menu-item-icon.is-amber { background: linear-gradient(135deg, #d97706, #f59e0b); }
            .siria-mobile-menu-item-icon.is-cyan { background: linear-gradient(135deg, #0891b2, #06b6d4); }
            .siria-mobile-menu-item-icon.is-violet { background: linear-gradient(135deg, #6d28d9, #8b5cf6); }
            .siria-mobile-menu-item-icon.is-slate { background: linear-gradient(135deg, #475569, #64748b); }
            .siria-mobile-menu-item-label {
                line-height: 1.12;
                letter-spacing: 0;
            }
            .siria-mobile-menu-item.is-active {
                color: var(--siria-accent);
            }
            .siria-mobile-menu-list form {
                margin: 0;
            }
            .siria-mobile-menu-item-button {
                width: 100%;
                border: 0;
                appearance: none;
                cursor: pointer;
            }
            .siria-mobile-menu-logout {
                width: 100%;
                margin-top: .45rem;
                border: 1px solid #fecdd3;
                border-radius: .72rem;
                background: #fff1f2;
                color: #be123c;
                padding: .58rem .65rem;
                font-size: .76rem;
                font-weight: 900;
                text-align: left;
                cursor: pointer;
            }
            body,
            .siria-layout {
                background: #d8dfce;
            }
            .siria-content {
                margin-left: 0;
                width: 100%;
                min-height: 100vh;
                margin: 0;
                border-radius: 0;
                border: 0;
                background: var(--siria-bg-app);
                box-shadow: none;
                padding: .9rem .85rem 1rem;
            }
            .siria-topbar {
                margin-bottom: .9rem;
                padding: .9rem;
                border-radius: 1.35rem;
                box-shadow: var(--siria-shadow-card);
            }
            .siria-topbar-title {
                margin-top: .15rem;
                font-size: 1.42rem;
            }
            .siria-topbar-text {
                margin-top: .3rem;
                font-size: .98rem;
                line-height: 1.45;
            }
            .siria-topbar-brand {
                display: none;
            }
            .siria-topbar-right {
                gap: .45rem;
            }
            .siria-topbar-date-pill,
            .siria-topbar-icon-button,
            .siria-topbar-avatar {
                min-height: 2.62rem
                height: 2.55rem;
                border-radius: .9rem;
                box-shadow: 0 8px 18px rgba(15, 23, 42, .08);
            }
            .siria-topbar-date-pill {
                padding: 0 .72rem;
                gap: .42rem;
                font-size: .9rem;
            }
            .siria-topbar-date-icon {
                width: 1.05rem;
                height: 1.05rem;
            }
            .siria-topbar-avatar,
            .siria-topbar-avatar img,
            .siria-topbar-avatar-illustration,
            .siria-topbar-avatar-initial {
                width: 2.55rem;
                height: 2.55rem;
            }
            .siria-page-shell {
                border-radius: 1.35rem;
                padding: .2rem;
            }
            .siria-card {
                border-radius: 1.1rem;
            }
            .siria-topbar,
            .siria-topbar-date-pill,
            .siria-topbar-icon-button,
            .siria-topbar-avatar,
            .siria-btn,
            .siria-nav-link,
            .siria-card {
                transition: none !important;
                transform: none !important;
            }
            .siria-topbar:hover,
            .siria-topbar-date-pill:hover,
            .siria-topbar-icon-button:hover,
            .siria-topbar-avatar:hover,
            .siria-btn:hover,
            .siria-nav-link:hover,
            .siria-card:hover {
                transform: none !important;
            }
        }
        @media (min-width: 1024px) {
            .siria-mobile-bottom-nav,
            .siria-mobile-menu-modal {
                display: none !important;
            }
        }
    </style>
</head>
<body data-soft-nav-enabled="{{ $disableSoftNav ? '0' : '1' }}" data-soft-nav-background-revalidate="0" data-soft-nav-content-selector="[data-soft-nav-content]" data-soft-nav-sync-selector="[data-soft-nav-sync]" data-soft-nav-shell-url="{{ route('bidan.shell') }}">
    <div class="siria-layout">
        <x-layouts.sidebar :with-backdrop="true" />

        <main class="siria-content">
            <section data-soft-nav-content>
            @if (request()->routeIs('staff.anc.*'))
                <div class="siria-top-mask" aria-hidden="true"></div>
                <div class="siria-fixed-top" aria-label="Header mobile pelayanan">
                    <div class="siria-fixed-top-inner">
                        <div class="siria-mobile-page-header gp-mobile-topbar">
                            <a href="{{ route('bidan.shell') }}" class="gp-mobile-back" aria-label="Kembali ke beranda">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                <span>Kembali</span>
                            </a>
                            <h1 class="gp-mobile-title">Pelayanan</h1>
                        </div>
                        <section class="cb-search-panel" aria-label="Cari pasien pendaftar layanan">
                            <div class="cb-search-wrap">
                                <span class="cb-search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
                                <input
                                    type="search"
                                    class="cb-search-input"
                                    placeholder="Cari nama pasien, nomor RM, alamat, atau nomor HP..."
                                    data-reg-search-input
                                >
                            </div>
                        </section>
                        <div class="cb-toolbar">
                            <div class="cb-count" data-reg-count>Menampilkan {{ (int) $serviceTopbarCount }} pasien.</div>
                            <div class="cb-filters" aria-label="Filter status pendaftaran" data-reg-filter-wrap>
                                <button type="button" class="cb-chip is-active cb-filter-trigger" data-reg-filter-trigger aria-haspopup="listbox" aria-expanded="false">
                                    <span class="cb-filter-dot is-all" data-reg-filter-dot></span>
                                    <span data-reg-filter-label>Semua</span>
                                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                </button>
                                <div class="cb-filter-menu" role="listbox" aria-label="Pilih status pendaftaran">
                                    <button type="button" class="cb-filter-option is-active" data-reg-filter="all" data-filter-label="Semua"><span class="cb-filter-dot is-all"></span>Semua</button>
                                    <button type="button" class="cb-filter-option" data-reg-filter="menunggu" data-filter-label="Menunggu"><span class="cb-filter-dot is-pending"></span>Menunggu</button>
                                    <button type="button" class="cb-filter-option" data-reg-filter="accepted" data-filter-label="Dijadwalkan"><span class="cb-filter-dot is-accepted"></span>Dijadwalkan</button>
                                    <button type="button" class="cb-filter-option" data-reg-filter="rejected" data-filter-label="Ditolak"><span class="cb-filter-dot is-rejected"></span>Ditolak</button>
                                    <button type="button" class="cb-filter-option" data-reg-filter="cancelled" data-filter-label="Dibatalkan"><span class="cb-filter-dot is-rejected"></span>Dibatalkan</button>
                                    <button type="button" class="cb-filter-option" data-reg-filter="completed" data-filter-label="Selesai"><span class="cb-filter-dot is-completed"></span>Selesai</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if ($showTopbar)
                <header class="siria-topbar">
                    <div class="siria-topbar-left">
                        <button type="button" class="siria-mobile-menu" aria-label="Buka {{ $mainMenuLabel }}" onclick="window.siriaOpenSidebar && window.siriaOpenSidebar()">
                            {!! $mainMenuIcon !!}
                            <span>{{ $mainMenuLabel }}</span>
                        </button>
                        <div>
                            @if ($shouldShowTopbarBrand)
                                <div class="siria-topbar-brand">{{ $user?->name }}</div>
                            @endif
                            <h1 class="siria-topbar-title">{{ $heading }}</h1>
                            @if ($description)
                                <p class="siria-topbar-text">{{ $description }}</p>
                            @endif
                        </div>
                    </div>
                    <x-layouts.topbar-actions />
                </header>
            @elseif (! request()->routeIs('staff.anc.*'))
                <header class="siria-topbar siria-topbar--global">
                    <div class="siria-topbar-left siria-topbar-left--compact">
                        <button type="button" class="siria-mobile-menu" aria-label="Buka {{ $mainMenuLabel }}" onclick="window.siriaOpenSidebar && window.siriaOpenSidebar()">
                            {!! $mainMenuIcon !!}
                            <span>{{ $mainMenuLabel }}</span>
                        </button>
                        <div class="siria-compact-mobile-title">
                            <h1>{{ $heading }}</h1>
                            @if ($description)
                                <p>{{ $description }}</p>
                            @endif
                        </div>
                    </div>
                    <x-layouts.topbar-actions />
                </header>
            @endif

            @if (session('status'))
                <div class="siria-alert siria-alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="siria-alert siria-alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="siria-page-shell">
                {{ $slot }}
            </div>
            </section>
            <div data-soft-nav-sync="bottom-nav">
                <x-bidan.mobile-bottom-nav />
            </div>
        </main>
    </div>

    <div class="siria-mobile-menu-modal" data-mobile-menu-modal hidden>
        <div class="siria-mobile-menu-backdrop" data-mobile-menu-close></div>
        <div class="siria-mobile-menu-sheet" role="dialog" aria-modal="true" aria-label="Menu utama bidan">
            <h3>Semua Menu</h3>
            <div class="siria-mobile-menu-list">
                @foreach ($mobileMenuItems as $item)
                    <a href="{{ route($item['route']) }}" class="siria-mobile-menu-item {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']) ? 'is-active' : '' }}">
                        <span class="siria-mobile-menu-item-icon is-{{ $item['tone'] }}"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></span>
                        <span class="siria-mobile-menu-item-label">{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="siria-mobile-menu-item siria-mobile-menu-item-button">
                        <span class="siria-mobile-menu-item-icon is-slate"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></span>
                        <span class="siria-mobile-menu-item-label">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="hb-nav-loader" data-hb-nav-loader aria-hidden="true" hidden>
        <div class="hb-nav-loader-dot" role="presentation">
            <span class="hb-nav-skeleton-line is-title"></span>
            <span class="hb-nav-skeleton-line is-medium"></span>
            <span class="hb-nav-skeleton-line is-short"></span>
            <div class="hb-nav-skeleton-grid">
                <span class="hb-nav-skeleton-chip"></span>
                <span class="hb-nav-skeleton-chip"></span>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/sweetalert2@10.js') }}?v={{ file_exists(public_path('assets/js/sweetalert2@10.js')) ? filemtime(public_path('assets/js/sweetalert2@10.js')) : time() }}"></script>
    <script>
        window.Swal = window.Swal || window.Sweetalert2 || null;
    </script>
    <style>
        .swal2-container {
            z-index: 20050 !important;
        }
        .swal2-popup {
            border-radius: 22px !important;
            border: 1px solid #f3c8dd !important;
            background: linear-gradient(180deg, #ffffff 0%, #fff7fb 100%) !important;
            box-shadow: 0 28px 56px rgba(190, 24, 93, 0.2) !important;
            padding: 1.5rem 1.3rem 1.2rem !important;
        }
        .swal2-title {
            color: #0f172a !important;
            font-weight: 900 !important;
            letter-spacing: -0.02em !important;
        }
        .swal2-html-container {
            color: #475569 !important;
            font-size: 1.02rem !important;
            line-height: 1.45 !important;
            font-weight: 600 !important;
        }
        .swal2-icon.swal2-success {
            border-color: #f4b7d4 !important;
            color: #e11d74 !important;
        }
        .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: #e11d74 !important;
        }
        .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(225, 29, 116, 0.26) !important;
        }
        .swal2-icon.swal2-error {
            border-color: #fecdd3 !important;
            color: #be123c !important;
        }
        .swal2-icon.swal2-error [class^='swal2-x-mark-line'] {
            background-color: #be123c !important;
        }
        .swal2-confirm {
            border: 1px solid #ec4899 !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%) !important;
            color: #fff !important;
            font-weight: 800 !important;
            padding: .72rem 1.3rem !important;
            box-shadow: 0 10px 22px rgba(225, 29, 116, 0.28) !important;
        }
        .swal2-popup.cb-swal-popup {
            border-radius: 22px;
            border: 1px solid #f3c8dd;
            background: linear-gradient(180deg, #ffffff 0%, #fff7fb 100%);
            box-shadow: 0 28px 56px rgba(190, 24, 93, 0.2);
            padding: 1.5rem 1.3rem 1.2rem;
        }
        .cb-swal-title {
            color: #0f172a !important;
            font-weight: 900 !important;
            letter-spacing: -0.02em;
        }
        .cb-swal-text {
            color: #475569 !important;
            font-size: 1.02rem !important;
            line-height: 1.45 !important;
            font-weight: 600 !important;
        }
        .swal2-icon.swal2-success.cb-swal-icon {
            border-color: #f4b7d4 !important;
            color: #e11d74 !important;
        }
        .swal2-icon.swal2-success.cb-swal-icon [class^='swal2-success-line'] {
            background-color: #e11d74 !important;
        }
        .swal2-icon.swal2-success.cb-swal-icon .swal2-success-ring {
            border-color: rgba(225, 29, 116, 0.26) !important;
        }
        .swal2-icon.swal2-error.cb-swal-icon {
            border-color: #fecdd3 !important;
            color: #be123c !important;
        }
        .swal2-icon.swal2-error.cb-swal-icon [class^='swal2-x-mark-line'] {
            background-color: #be123c !important;
        }
        .swal2-confirm.cb-swal-confirm {
            border: 1px solid #ec4899 !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%) !important;
            color: #fff !important;
            font-weight: 800 !important;
            padding: .72rem 1.3rem !important;
            box-shadow: 0 10px 22px rgba(225, 29, 116, 0.28) !important;
        }
    </style>
    <script>
        window.siriaSwal = window.siriaSwal || function (options) {
            var sweet = window.Swal || window.Sweetalert2 || null;
            if (!sweet || typeof sweet.fire !== 'function') return Promise.resolve(null);
            var opts = Object.assign({
                buttonsStyling: false,
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'cb-swal-popup',
                    title: 'cb-swal-title',
                    htmlContainer: 'cb-swal-text',
                    icon: 'cb-swal-icon',
                    confirmButton: 'cb-swal-confirm',
                },
            }, options || {});
            return sweet.fire(opts);
        };
        window.siriaNotify = window.siriaNotify || function (type, title, message, extraOptions) {
            var icon = type === 'success' ? 'success' : (type === 'warning' ? 'warning' : 'error');
            var base = {
                icon: icon,
                title: title || (icon === 'success' ? 'Berhasil' : 'Gagal'),
                text: message || '-',
            };
            return window.siriaSwal(Object.assign(base, extraOptions || {}));
        };
    </script>

    <script>
        window.siriaOpenSidebar = function () {
            document.getElementById('siria-sidebar')?.classList.add('is-open');
            document.getElementById('siria-sidebar-backdrop')?.classList.add('is-visible');
        };

        window.siriaCloseSidebar = function () {
            document.getElementById('siria-sidebar')?.classList.remove('is-open');
            document.getElementById('siria-sidebar-backdrop')?.classList.remove('is-visible');
        };

        document.addEventListener('click', function (event) {
            document.querySelectorAll('[data-siria-menu][open]').forEach(function (menu) {
                if (!menu.contains(event.target)) {
                    menu.removeAttribute('open');
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('[data-siria-menu][open]').forEach(function (menu) {
                    menu.removeAttribute('open');
                });
            }
        });

        if (window.location.search) {
            window.history.replaceState(null, document.title, window.location.pathname + window.location.hash);
        }

        var openMobileMenu = function () {
            var mobileMenuModal = document.querySelector('[data-mobile-menu-modal]');
            var mobileMenuOpenButtons = document.querySelectorAll('[data-mobile-menu-open]');
            var mobileBottomNav = document.querySelector('.siria-mobile-bottom-nav');
            if (!mobileMenuModal) return;
            mobileMenuModal.hidden = false;
            if (mobileBottomNav) {
                mobileBottomNav.classList.add('is-menu-open');
            }
            mobileMenuOpenButtons.forEach(function (button) {
                button.classList.add('is-open');
            });
        };
        var closeMobileMenu = function () {
            var mobileMenuModal = document.querySelector('[data-mobile-menu-modal]');
            var mobileMenuOpenButtons = document.querySelectorAll('[data-mobile-menu-open]');
            var mobileBottomNav = document.querySelector('.siria-mobile-bottom-nav');
            if (!mobileMenuModal) return;
            mobileMenuModal.hidden = true;
            if (mobileBottomNav) {
                mobileBottomNav.classList.remove('is-menu-open');
            }
            mobileMenuOpenButtons.forEach(function (button) {
                button.classList.remove('is-open');
            });
        };
        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-mobile-menu-open]')) {
                openMobileMenu();
            }
            if (event.target.closest('[data-mobile-menu-close]')) {
                closeMobileMenu();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });
    </script>
    <x-shared.instant-navigation-scripts />
    <x-shared.modern-datepicker-scripts />
</body>
</html>
