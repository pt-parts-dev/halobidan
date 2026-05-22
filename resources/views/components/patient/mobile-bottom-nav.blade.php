@props([
    'items' => [],
    'iconMap' => [],
    'isMenuActive' => false,
])

<nav class="patient-mobile-nav" aria-label="Menu portal pasien">
    @foreach ($items as $item)
        @php($isActive = is_array($item['pattern']) ? request()->routeIs(...$item['pattern']) : request()->routeIs($item['pattern']))
        @php($softPreset = match ($item['route']) {
            'patient.visits.index' => 'cari-bidan',
            'patient.schedules.index' => 'jadwal',
            default => '',
        })
        @php($targetRoute = ($item['route'] ?? '') === 'patient.dashboard' ? 'patient.shell' : $item['route'])
        <button
            type="button"
            data-soft-nav-target="{{ route($targetRoute) }}"
            @if (($item['route'] ?? '') === 'patient.dashboard') data-soft-nav-home="1" @endif
            @if ($softPreset !== '') data-soft-nav-preset="{{ $softPreset }}" @endif
            class="{{ $isActive ? 'is-active' : '' }}"
            @if ($isActive) aria-current="page" @endif
        >
            <span class="patient-nav-icon">{!! $iconMap[$item['icon']] !!}</span>
            <span class="patient-mobile-label">{{ $item['mobile_label'] ?? $item['label'] }}</span>
        </button>
        @if ($loop->index === 1)
            <button type="button" class="patient-mobile-menu-btn {{ $isMenuActive ? 'is-active' : '' }}" data-patient-menu-open @if ($isMenuActive) aria-current="page" @endif>
                <span class="patient-nav-icon">{!! $iconMap['menu'] !!}</span>
                <span>Menu</span>
            </button>
        @endif
    @endforeach
</nav>
