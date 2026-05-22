@props([
    'variant' => 'fixed',
    'id' => 'siria-sidebar',
    'withBackdrop' => false,
    'backdropId' => 'siria-sidebar-backdrop',
])

@php
    $user = auth()->user();
    $isStatic = $variant === 'static';
    $mainMenuLabel = 'Menu Utama';

    $menu = [
        ['label' => 'Halaman Awal', 'route' => 'bidan.shell', 'patterns' => ['bidan.shell', 'bidan.dashboard'], 'icon' => 'home'],
        ['label' => 'Daftar Pasien', 'route' => 'staff.patients.index', 'pattern' => 'staff.patients.*', 'icon' => 'patients'],
        ['label' => 'Pelayanan', 'route' => 'staff.anc.index', 'patterns' => ['staff.anc.*', 'staff.visits.create'], 'icon' => 'stethoscope'],
        ['label' => 'Riwayat Kunjungan', 'route' => 'staff.visits.index', 'patterns' => ['staff.visits.index', 'staff.visits.show', 'staff.visits.edit', 'staff.results.*'], 'icon' => 'history'],
        ['label' => 'Jadwal Kunjungan', 'route' => 'staff.schedules.index', 'pattern' => 'staff.schedules.*', 'icon' => 'calendar'],
        ['label' => 'Kalender Persalinan', 'route' => 'staff.delivery-calendar.index', 'pattern' => 'staff.delivery-calendar.*', 'icon' => 'delivery-calendar'],
        ['label' => 'Monitoring', 'route' => 'staff.breastfeeding.monitoring', 'patterns' => ['staff.breastfeeding.monitoring', 'staff.breastfeeding.materials', 'staff.breastfeeding.readiness'], 'icon' => 'checklist'],
        ['label' => 'Konsultasi', 'route' => 'staff.breastfeeding.counseling', 'patterns' => ['staff.breastfeeding.counseling', 'staff.breastfeeding.consultation'], 'icon' => 'consultation'],
        ['label' => 'Reminder', 'route' => 'staff.breastfeeding.reminders', 'pattern' => 'staff.breastfeeding.reminders', 'icon' => 'reminder'],
        ['label' => 'Laporan', 'route' => 'reports.index', 'pattern' => 'reports.*', 'icon' => 'report'],
        [
            'label' => 'Pengaturan',
            'route' => 'staff.settings.profile',
            'patterns' => ['staff.settings.*'],
            'icon' => 'settings',
        ],
    ];

    $iconMap = [
        'menu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 6.5h16"/><path d="M4 12h16"/><path d="M4 17.5h16"/></svg>',
        'home' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 3.8 3.5 10.6a1 1 0 0 0 .63 1.77H6V19a2 2 0 0 0 2 2h2.75v-5.25h2.5V21H16a2 2 0 0 0 2-2v-6.63h1.87a1 1 0 0 0 .63-1.77z"/></svg>',
        'user' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4.25 4.25 0 1 0-4.25-4.25A4.25 4.25 0 0 0 12 12Zm0 2c-4.05 0-7.5 2.05-7.5 4.58 0 .78.64 1.42 1.42 1.42h12.16c.78 0 1.42-.64 1.42-1.42C19.5 16.05 16.05 14 12 14Z"/></svg>',
        'patients' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="3.5"/><path d="M20 8.5a3 3 0 0 1 0 6"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>',
        'alert' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>',
        'stethoscope' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3v6a4 4 0 0 0 8 0V3"/><path d="M10 3v6"/><path d="M14 3v6"/><path d="M18 10a2 2 0 1 1 4 0v2a6 6 0 0 1-6 6h-1a4 4 0 0 1-4-4v-1"/></svg>',
        'history' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v5h5"/><path d="M3.05 13A9 9 0 1 0 6 6.3L3 8"/><path d="M12 7v5l3 2"/></svg>',
        'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3.5 9h17"/><path d="M5.5 4h13a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M8 13h.01"/><path d="M12 13h.01"/><path d="M16 13h.01"/><path d="M8 17h.01"/><path d="M12 17h.01"/></svg>',
        'delivery-calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3.5 9h17"/><path d="M5.5 4h13a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M12 13.4c-1.2-1.4-3.6-.6-3.6 1.4 0 2 2.5 3.2 3.6 4.2 1.1-1 3.6-2.2 3.6-4.2 0-2-2.4-2.8-3.6-1.4Z"/></svg>',
        'education' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5V5.8A2.8 2.8 0 0 1 6.8 3H20v16H6.8A2.8 2.8 0 0 0 4 21.8V19.5Z"/><path d="M8 7h8"/><path d="M8 10.5h7"/><path d="M8 14h5"/></svg>',
        'checklist' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 6h11"/><path d="M9 12h11"/><path d="M9 18h11"/><path d="m3.8 6 1.2 1.2L7.4 4.8"/><path d="m3.8 12 1.2 1.2 2.4-2.4"/><path d="m3.8 18 1.2 1.2 2.4-2.4"/></svg>',
        'reminder' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/><path d="m9 12 1.8 1.8L15 9.6"/></svg>',
        'consultation' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a7.5 7.5 0 0 1-8.8 7.38L6 21l1.56-4.68A7.5 7.5 0 1 1 21 11.5Z"/><path d="M8 10h8"/><path d="M8 13h5"/></svg>',
        'report' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7Z"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.04 1.56V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.04-1.56 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.56-1.04H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.65 8.9a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9.01 4.6a1.7 1.7 0 0 0 1.04-1.56V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1.04 1.56 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 8.9c.16.38.25.79.25 1.2s-.09.82-.25 1.2Z"/></svg>',
        'profile' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>',
        'security' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 5 6v5c0 4.5 2.9 8.3 7 10 4.1-1.7 7-5.5 7-10V6l-7-3Z"/><path d="m9.5 12 1.8 1.8 3.5-4"/></svg>',
        'facility' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 21V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v15"/><path d="M9 21v-5h6v5"/><path d="M9 9h6"/><path d="M12 6v6"/></svg>',
        'notification' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>',
        'appearance' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Z"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>',
    ];
@endphp

@if ($withBackdrop)
    <div id="{{ $backdropId }}" class="siria-sidebar-backdrop" onclick="window.siriaCloseSidebar && window.siriaCloseSidebar()"></div>
@endif

<aside id="{{ $id }}" class="siria-sidebar {{ $isStatic ? 'siria-sidebar--static' : '' }}">
    <div class="siria-sidebar-menu-header">
        <span class="siria-sidebar-menu-icon">{!! $iconMap['menu'] !!}</span>
        <span class="siria-sidebar-menu-label">{{ $mainMenuLabel }}</span>
    </div>

    <div class="siria-user-card">
        <div class="siria-user-brand-mark">
            {!! $iconMap['consultation'] !!}
        </div>
        <div class="siria-user-meta">
            <div class="siria-user-name">{{ $user?->name }}</div>
            <div class="siria-user-status">Online</div>
        </div>
    </div>

    <nav class="siria-nav">
        @foreach ($menu as $item)
            @php
                $patterns = $item['patterns'] ?? array_filter([$item['pattern'] ?? null]);
                $isActive = collect($patterns)->contains(fn ($pattern) => filled($pattern) && request()->routeIs($pattern));
                $href = $item['url'] ?? route($item['route']);
                $hash = parse_url($href, PHP_URL_FRAGMENT);
                $children = $item['children'] ?? [];
            @endphp
            <div class="siria-nav-item {{ $children ? 'has-children' : '' }}">
                <a
                    href="{{ $href }}"
                    @if ($isActive) aria-current="page" @endif
                    data-siria-nav-link
                    data-siria-nav-route-active="{{ $isActive ? 'true' : 'false' }}"
                    @if ($hash) data-siria-nav-hash="#{{ $hash }}" @endif
                    class="siria-nav-link {{ $isActive ? 'is-active' : '' }}"
                >
                    <span class="siria-nav-link-main">
                        <span class="siria-nav-icon">{!! $iconMap[$item['icon']] !!}</span>
                        <span class="siria-nav-link-label">{{ $item['label'] }}</span>
                    </span>
                </a>

                @if ($children && $isActive)
                    <div class="siria-nav-children">
                        @foreach ($children as $child)
                            @php
                                $childPatterns = $child['patterns'] ?? array_filter([$child['pattern'] ?? null]);
                                $isChildActive = collect($childPatterns)->contains(fn ($pattern) => filled($pattern) && request()->routeIs($pattern));
                                $childHref = $child['url'] ?? route($child['route']);
                                $childHash = parse_url($childHref, PHP_URL_FRAGMENT);
                            @endphp
                            <a
                                href="{{ $childHref }}"
                                @if ($isChildActive) aria-current="page" @endif
                                data-siria-nav-link
                                data-siria-nav-route-active="{{ $isChildActive ? 'true' : 'false' }}"
                                @if ($childHash) data-siria-nav-hash="#{{ $childHash }}" @endif
                                class="siria-nav-link siria-nav-link-child {{ $isChildActive ? 'is-active' : '' }}"
                            >
                                <span class="siria-nav-link-main">
                                    <span class="siria-nav-icon">{!! $iconMap[$child['icon']] !!}</span>
                                    <span class="siria-nav-link-label">{{ $child['label'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </nav>

    <div class="siria-sidebar-help">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Halo Bidan">
        <div>
            <strong>Butuh bantuan?</strong>
            <span>Hubungi support kami</span>
            <a href="{{ route('staff.settings.profile') }}">Hubungi Sekarang</a>
        </div>
    </div>
</aside>

<script>
    (function () {
        var navLinks = Array.from(document.querySelectorAll('[data-siria-nav-link]'));

        if (!navLinks.length) {
            return;
        }

        var setActiveLink = function (activeLink) {
            navLinks.forEach(function (link) {
                link.classList.toggle('is-active', link === activeLink);
            });
        };

        var restoreRouteActiveLink = function () {
            navLinks.forEach(function (link) {
                link.classList.toggle('is-active', link.dataset.siriaNavRouteActive === 'true');
            });
        };

        var syncHashActiveLink = function () {
            var activeHash = window.location.hash;
            var hashLink = activeHash ? navLinks.find(function (link) {
                return link.dataset.siriaNavHash === activeHash && link.pathname === window.location.pathname;
            }) : null;

            if (hashLink) {
                setActiveLink(hashLink);
                return;
            }

            restoreRouteActiveLink();
        };

        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (link.dataset.siriaNavHash && link.pathname === window.location.pathname) {
                    setActiveLink(link);
                }
            });
        });

        syncHashActiveLink();
        window.addEventListener('hashchange', syncHashActiveLink);
    })();
</script>
