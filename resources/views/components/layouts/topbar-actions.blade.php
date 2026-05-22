@props([
    'dateFormat' => 'l, d F Y',
])

@php
    $user = auth()->user();
    $bidanAvatarUrl = asset('assets/img/logo.png');
    if ($user && filled($user->foto_profil_data ?? null)) {
        $bidanAvatarUrl = (string) $user->foto_profil_data;
    } elseif ($user) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $candidateAvatarPath = public_path('assets/img/bidan/profile-'.$user->id.'.'.$extension);
            if (file_exists($candidateAvatarPath)) {
                $bidanAvatarUrl = asset('assets/img/bidan/'.basename($candidateAvatarPath));
                break;
            }
        }
    }

    $topbarCache = $user
        ? \Illuminate\Support\Facades\Cache::remember(
            'staff:topbar:'.$user->id,
            now()->addSeconds(20),
            function () use ($user) {
                return [
                    'high_risk_count' => \App\Models\AntenatalVisit::query()
                        ->where('bidan_id', $user->id)
                        ->where('kategori_risiko', 'tinggi')
                        ->count(),
                    'late_anc_count' => \App\Models\Schedule::query()
                        ->where('bidan_id', $user->id)
                        ->where('status', 'menunggu')
                        ->whereDate('tanggal_kunjungan', '<', now()->toDateString())
                        ->count(),
                    'incoming_registration_count' => \App\Models\InternalNotification::query()
                        ->where('user_id', $user->id)
                        ->where('is_read', false)
                        ->where('related_type', \App\Models\MidwifeServiceRegistration::class)
                        ->count(),
                    'incoming_registration_notifications' => \App\Models\InternalNotification::query()
                        ->where('user_id', $user->id)
                        ->where('is_read', false)
                        ->where('related_type', \App\Models\MidwifeServiceRegistration::class)
                        ->latest()
                        ->take(5)
                        ->get(),
                ];
            }
        )
        : [];
    $topbarHighRiskCount = (int) ($topbarCache['high_risk_count'] ?? 0);
    $topbarLateAncCount = (int) ($topbarCache['late_anc_count'] ?? 0);
    $topbarIncomingRegistrationCount = (int) ($topbarCache['incoming_registration_count'] ?? 0);
    $topbarIncomingRegistrationNotifications = $topbarCache['incoming_registration_notifications'] ?? collect();
    $topbarPriorityNotifications = collect([
        $topbarHighRiskCount > 0 ? [
            'title' => 'Risiko tinggi',
            'message' => $topbarHighRiskCount.' pasien dengan kategori risiko tinggi',
            'count' => $topbarHighRiskCount,
            'href' => route('staff.visits.index', ['kategori_risiko' => 'tinggi']),
        ] : null,
        $topbarLateAncCount > 0 ? [
            'title' => 'ANC terlambat',
            'message' => $topbarLateAncCount.' jadwal menunggu lewat dari hari ini',
            'count' => $topbarLateAncCount,
            'href' => route('staff.schedules.index'),
        ] : null,
    ])->filter()->values();
    $topbarNotificationTotal = $topbarHighRiskCount + $topbarLateAncCount + $topbarIncomingRegistrationCount;

    $iconCalendar = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3.5 9h17"/><path d="M5.5 4h13a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>';
    $iconBell = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>';
    $iconSettings = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7Z"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.04 1.56V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.04-1.56 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.56-1.04H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.65 8.9a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9.01 4.6a1.7 1.7 0 0 0 1.04-1.56V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1.04 1.56 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 8.9c.16.38.25.79.25 1.2s-.09.82-.25 1.2Z"/></svg>';
    $iconLogout = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M21 4v16"/></svg>';
@endphp

<div {{ $attributes->merge(['class' => 'siria-topbar-right siria-topbar-actions']) }}>
    <div class="siria-topbar-date-pill" aria-label="Tanggal hari ini">
        <span class="siria-topbar-date-icon">{!! $iconCalendar !!}</span>
        <span>{{ now()->translatedFormat($dateFormat) }}</span>
    </div>

    <details class="siria-topbar-notification" data-siria-menu>
        <summary class="siria-topbar-icon-button {{ $topbarNotificationTotal > 0 ? 'has-unread' : '' }}" aria-label="Notifikasi" data-notif-bell>
            {!! $iconBell !!}
            <span class="siria-topbar-notification-count" data-topbar-notif-total>{{ $topbarNotificationTotal }}</span>
        </summary>
        <button type="button" class="siria-topbar-notification-overlay" aria-label="Tutup notifikasi" data-siria-notif-close></button>
        <div class="siria-topbar-notification-panel">
            <div class="siria-topbar-notification-head">
                <div class="siria-topbar-notification-title">Notifikasi</div>
                <button type="button" class="siria-topbar-notification-close" aria-label="Tutup notifikasi" data-siria-notif-close>&times;</button>
            </div>
            @foreach ($topbarPriorityNotifications as $priorityNotification)
                <a href="{{ $priorityNotification['href'] }}" class="siria-topbar-notification-item is-priority has-badge">
                    <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    </span>
                    <span class="siria-topbar-notification-item-copy">
                        <strong>{{ $priorityNotification['title'] }}</strong>
                        <small>{{ $priorityNotification['message'] }}</small>
                    </span>
                    <b class="siria-topbar-notification-item-badge">{{ $priorityNotification['count'] }}</b>
                </a>
            @endforeach
            @if ($topbarIncomingRegistrationNotifications->count())
                @foreach ($topbarIncomingRegistrationNotifications as $notification)
                    @php
                        $normalizedNotificationMessage = str_ireplace(
                            ['pemeriksaan ANC', 'layanan ANC'],
                            ['pemeriksaan', 'layanan'],
                            $notification->message ?? ''
                        );
                    @endphp
                    <a
                        href="{{ route('staff.anc.index') }}"
                        class="siria-topbar-notification-item"
                        data-mark-notif-read
                        data-notif-id="{{ $notification->id }}"
                        data-notif-read-url="{{ route('staff.notifications.read', $notification) }}"
                    >
                        <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        </span>
                        <span class="siria-topbar-notification-item-copy">
                            <strong>{{ $notification->title }}</strong>
                            <small>{{ $normalizedNotificationMessage }}</small>
                            <small>{{ $notification->created_at?->translatedFormat('d M Y H:i') }}</small>
                        </span>
                    </a>
                @endforeach
            @endif
            @if ($topbarNotificationTotal === 0)
                <div class="siria-topbar-notification-item is-empty">
                    <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    </span>
                    <span class="siria-topbar-notification-item-copy">
                        <strong>Belum ada notifikasi baru.</strong>
                    </span>
                </div>
            @endif
        </div>
    </details>

    <details class="siria-topbar-profile-menu" data-siria-menu>
        <summary class="siria-topbar-avatar" aria-label="Buka menu profil">
            <img src="{{ $bidanAvatarUrl }}" alt="Foto profil bidan">
            <span class="siria-topbar-status" aria-hidden="true"></span>
            <span class="siria-topbar-avatar-arrow" aria-hidden="true"></span>
        </summary>
        <div class="siria-topbar-profile-panel">
            <div class="siria-topbar-profile-name">
                <span>Profil Akun</span>
                <strong>{{ $user?->name }}</strong>
            </div>
            <a href="{{ route('staff.settings.profile') }}" class="siria-topbar-profile-action">
                <span class="siria-topbar-profile-action-icon">{!! $iconSettings !!}</span>
                <span>Pengaturan</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="siria-topbar-profile-action siria-topbar-profile-logout">
                    <span class="siria-topbar-profile-action-icon">{!! $iconLogout !!}</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </details>
</div>

<script>
    (function () {
        const csrf = @json(csrf_token());
        document.querySelectorAll('.siria-topbar-notification').forEach((menu) => {
            menu.querySelectorAll('[data-siria-notif-close]').forEach((button) => {
                button.addEventListener('click', () => {
                    menu.removeAttribute('open');
                });
            });
        });

        document.querySelectorAll('[data-mark-notif-read]').forEach((item) => {
            item.addEventListener('click', async (event) => {
                const url = item.getAttribute('data-notif-read-url');
                const notifTotalEls = document.querySelectorAll('[data-topbar-notif-total]');
                if (!url) return;

                event.preventDefault();

                try {
                    const response = await fetch(url, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('Gagal menandai notifikasi dibaca.');
                    }

                    item.remove();

                    notifTotalEls.forEach((notifTotalEl) => {
                        const current = Number.parseInt(notifTotalEl.textContent || '0', 10);
                        notifTotalEl.textContent = String(Math.max(0, current - 1));
                    });

                    const hasUnread = Array.from(notifTotalEls).some((el) => Number.parseInt(el.textContent || '0', 10) > 0);
                    document.querySelectorAll('[data-notif-bell]').forEach((bell) => {
                        bell.classList.toggle('has-unread', hasUnread);
                    });
                } catch (error) {
                    console.error('Gagal menandai notifikasi dibaca:', error);
                }

                window.location.href = item.getAttribute('href');
            });
        });
    })();
</script>
