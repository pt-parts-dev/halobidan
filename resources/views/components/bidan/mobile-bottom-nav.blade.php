@once
    <style>
        .unified-mobile-bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 30000;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .02rem;
            border: 0;
            background: #fff;
            box-shadow: none;
            padding: .52rem .48rem .66rem;
        }
        .unified-mobile-bottom-link,
        .unified-mobile-bottom-btn {
            display: flex;
            min-height: 3.18rem;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: .16rem;
            border: 0;
            border-radius: .72rem;
            background: transparent;
            color: #b6bcc7;
            text-decoration: none;
            font-size: .72rem;
            font-weight: 500;
            line-height: 1;
            cursor: pointer;
            outline: none;
            box-shadow: none;
            -webkit-tap-highlight-color: transparent;
        }
        .unified-mobile-bottom-link:hover,
        .unified-mobile-bottom-link:focus,
        .unified-mobile-bottom-link:active,
        .unified-mobile-bottom-btn:hover,
        .unified-mobile-bottom-btn:focus,
        .unified-mobile-bottom-btn:active {
            background: transparent !important;
            color: #ec1686 !important;
            border: 0 !important;
            outline: none !important;
            box-shadow: none !important;
        }
        .unified-mobile-bottom-link:hover .unified-mobile-bottom-icon,
        .unified-mobile-bottom-btn:hover .unified-mobile-bottom-icon {
            opacity: 1;
        }
        .unified-mobile-bottom-link.is-active,
        .unified-mobile-bottom-btn.is-open {
            color: #ec1686 !important;
            background: transparent !important;
            box-shadow: none !important;
        }
        .unified-mobile-bottom-nav.is-menu-open .unified-mobile-bottom-link.is-active {
            color: #b6bcc7 !important;
        }
        .unified-mobile-bottom-icon {
            width: 1.42rem;
            height: 1.42rem;
            opacity: .62;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.24rem;
        }
        .unified-mobile-bottom-link.is-active .unified-mobile-bottom-icon,
        .unified-mobile-bottom-btn.is-open .unified-mobile-bottom-icon {
            opacity: 1;
            color: #ec1686;
        }
        .unified-mobile-bottom-nav.is-menu-open .unified-mobile-bottom-link.is-active .unified-mobile-bottom-icon {
            opacity: .62;
        }
        @media (min-width: 1024px) {
            .unified-mobile-bottom-nav {
                display: none !important;
            }
        }
    </style>
@endonce

@php
    $defaultRightItem = [
        'label' => 'Jadwal',
        'route' => 'staff.schedules.index',
        'icon' => 'fa-regular fa-calendar-days',
        'patterns' => ['staff.schedules.*'],
    ];
    $dynamicMenuItems = [
        ['label' => 'Pengaturan', 'route' => 'staff.settings.profile', 'icon' => 'fa-solid fa-gear', 'patterns' => ['staff.settings.*']],
        ['label' => 'Riwayat', 'route' => 'staff.visits.index', 'icon' => 'fa-solid fa-clock-rotate-left', 'patterns' => ['staff.visits.*']],
        ['label' => 'Kalender', 'route' => 'staff.delivery-calendar.index', 'icon' => 'fa-regular fa-calendar-check', 'patterns' => ['staff.delivery-calendar.*']],
        ['label' => 'Monitoring', 'route' => 'staff.breastfeeding.monitoring', 'icon' => 'fa-solid fa-list-check', 'patterns' => ['staff.breastfeeding.monitoring']],
        ['label' => 'Konsultasi', 'route' => 'staff.breastfeeding.counseling', 'icon' => 'fa-regular fa-comments', 'patterns' => ['staff.breastfeeding.counseling']],
        ['label' => 'Reminder', 'route' => 'staff.breastfeeding.reminders', 'icon' => 'fa-regular fa-bell', 'patterns' => ['staff.breastfeeding.reminders', 'staff.breastfeeding.readiness']],
        ['label' => 'Laporan', 'route' => 'reports.index', 'icon' => 'fa-regular fa-file-lines', 'patterns' => ['reports.*']],
    ];
    $activeDynamicMenuItem = collect($dynamicMenuItems)->first(function ($item) {
        return collect($item['patterns'])->contains(fn ($pattern) => request()->routeIs($pattern));
    });
    $rightItem = $activeDynamicMenuItem ?: $defaultRightItem;
    $isRightItemActive = collect($rightItem['patterns'])->contains(fn ($pattern) => request()->routeIs($pattern));
@endphp

<nav class="unified-mobile-bottom-nav hb-mobile-bottom-nav siria-mobile-bottom-nav" aria-label="Navigasi mobile bidan">
    <button type="button" data-soft-nav-target="{{ route('bidan.shell') }}" data-soft-nav-home="1" class="unified-mobile-bottom-link {{ request()->routeIs('bidan.dashboard', 'bidan.shell') ? 'is-active' : '' }}">
        <span class="unified-mobile-bottom-icon"><i class="fa-solid fa-house" aria-hidden="true"></i></span>
        <span>Home</span>
    </button>
    <button type="button" data-soft-nav-target="{{ route('staff.patients.index') }}" class="unified-mobile-bottom-link {{ request()->routeIs('staff.patients.*') ? 'is-active' : '' }}">
        <span class="unified-mobile-bottom-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
        <span>Pasien</span>
    </button>
    <button type="button" class="unified-mobile-bottom-btn hb-mobile-bottom-btn siria-mobile-bottom-btn" data-mobile-menu-open data-hb-mobile-menu-open>
        <span class="unified-mobile-bottom-icon"><i class="fa-solid fa-bars" aria-hidden="true"></i></span>
        <span>Menu</span>
    </button>
    <button type="button" data-soft-nav-target="{{ route('staff.anc.index') }}" data-soft-nav-preset="bidan-pelayanan" class="unified-mobile-bottom-link {{ request()->routeIs('staff.anc.*', 'staff.visits.create') ? 'is-active' : '' }}">
        <span class="unified-mobile-bottom-icon"><i class="fa-solid fa-stethoscope" aria-hidden="true"></i></span>
        <span>Pelayanan</span>
    </button>
    <button type="button" data-soft-nav-target="{{ route($rightItem['route']) }}" class="unified-mobile-bottom-link {{ $isRightItemActive ? 'is-active' : '' }}">
        <span class="unified-mobile-bottom-icon"><i class="{{ $rightItem['icon'] }}" aria-hidden="true"></i></span>
        <span>{{ $rightItem['label'] }}</span>
    </button>
</nav>
