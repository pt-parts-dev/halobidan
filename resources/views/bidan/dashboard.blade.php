<x-layouts.guest title="Dashboard Bidan" :siria-styles="true">
    @php
        $icons = [
            'home' => '<svg viewBox="0 0 24 24"><path d="M12 3.7 3.7 10.4a1 1 0 0 0 .63 1.78H6V20a1 1 0 0 0 1 1h3.1v-5.4h3.8V21H17a1 1 0 0 0 1-1v-7.82h1.67a1 1 0 0 0 .63-1.78L12 3.7Z"/></svg>',
            'patients' => '<svg viewBox="0 0 24 24"><path d="M16 21v-1.6a4.4 4.4 0 0 0-4.4-4.4H7.4A4.4 4.4 0 0 0 3 19.4V21"/><circle cx="9.5" cy="7.5" r="3.5"/><path d="M20 8.5a3.2 3.2 0 0 1 0 6.2"/><path d="M21 21v-1.6a4.2 4.2 0 0 0-2.6-3.9"/></svg>',
            'stethoscope' => '<svg viewBox="0 0 24 24"><path d="M6 3v6a4 4 0 0 0 8 0V3"/><path d="M10 3v6"/><path d="M14 3v6"/><path d="M18 10a2 2 0 1 1 4 0v2a6 6 0 0 1-6 6h-1a4 4 0 0 1-4-4v-1"/></svg>',
            'history' => '<svg viewBox="0 0 24 24"><path d="M3 3v5h5"/><path d="M3.1 13A9 9 0 1 0 6 6.3L3 8"/><path d="M12 7v5l3 2"/></svg>',
            'calendar' => '<svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3.5 9h17"/><rect x="4" y="4" width="16" height="17" rx="2"/><path d="M8 13h.01M12 13h.01M16 13h.01M8 17h.01M12 17h.01"/></svg>',
            'delivery' => '<svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3.5 9h17"/><rect x="4" y="4" width="16" height="17" rx="2"/><path d="M12 13.2c-1.2-1.3-3.4-.6-3.4 1.3 0 1.8 2.2 2.9 3.4 4 1.2-1.1 3.4-2.2 3.4-4 0-1.9-2.2-2.6-3.4-1.3Z"/></svg>',
            'monitoring' => '<svg viewBox="0 0 24 24"><path d="M9 6h11"/><path d="M9 12h11"/><path d="M9 18h11"/><path d="m3.8 6 1.2 1.2 2.3-2.5"/><path d="m3.8 12 1.2 1.2 2.3-2.5"/><path d="m3.8 18 1.2 1.2 2.3-2.5"/></svg>',
            'chat' => '<svg viewBox="0 0 24 24"><path d="M21 11.5a7.5 7.5 0 0 1-8.9 7.4L6 21l1.6-4.7A7.5 7.5 0 1 1 21 11.5Z"/><path d="M8 10h8"/><path d="M8 13h5"/></svg>',
            'bell' => '<svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>',
            'report' => '<svg viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="M9 13h6"/><path d="M9 17h4"/></svg>',
            'settings' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3.3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.04 1.56V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.04-1.56 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.56-1.04H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.65 8.9a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9.01 4.6a1.7 1.7 0 0 0 1.04-1.56V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1.04 1.56 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 8.9c.16.38.25.79.25 1.2s-.09.82-.25 1.2Z"/></svg>',
            'plus' => '<svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg>',
            'warning' => '<svg viewBox="0 0 24 24"><path d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
            'pregnant' => '<svg viewBox="0 0 24 24"><path d="M12 5.5a2.7 2.7 0 1 0 0-5.4 2.7 2.7 0 0 0 0 5.4Z"/><path d="M9.2 8.5c0-1.5 1.2-2.7 2.7-2.7h.2c1.5 0 2.7 1.2 2.7 2.7v2.1a4.5 4.5 0 0 1 2.2 3.8c0 2.7-2.2 4.9-5 4.9s-5-2.2-5-4.9c0-1.6.8-3 2.1-3.9v-2Z"/><path d="M8.4 22h7.2"/></svg>',
            'search' => '<svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>',
            'logout' => '<svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M21 5v14"/></svg>',
        ];

        $sidebarItems = [
            ['label' => 'Halaman Awal', 'href' => route('bidan.shell'), 'icon' => 'home', 'active' => true],
            ['label' => 'Daftar Pasien', 'href' => route('staff.patients.index'), 'icon' => 'patients'],
            ['label' => 'Pelayanan', 'href' => route('staff.anc.index'), 'icon' => 'stethoscope'],
            ['label' => 'Riwayat Kunjungan', 'href' => route('staff.visits.index'), 'icon' => 'history'],
            ['label' => 'Jadwal Kunjungan', 'href' => route('staff.schedules.index'), 'icon' => 'calendar'],
            ['label' => 'Kalender Persalinan', 'href' => route('staff.delivery-calendar.index'), 'icon' => 'delivery'],
            ['label' => 'Monitoring', 'href' => route('staff.breastfeeding.monitoring'), 'icon' => 'monitoring'],
            ['label' => 'Konsultasi', 'href' => route('staff.breastfeeding.counseling'), 'icon' => 'chat'],
            ['label' => 'Reminder', 'href' => route('staff.breastfeeding.reminders'), 'icon' => 'bell'],
            ['label' => 'Laporan', 'href' => route('reports.index'), 'icon' => 'report'],
            ['label' => 'Pengaturan', 'href' => route('staff.settings.profile'), 'icon' => 'settings'],
        ];
        $menuToneByIcon = [
            'home' => 'green',
            'patients' => 'blue',
            'stethoscope' => 'orange',
            'history' => 'purple',
            'calendar' => 'indigo',
            'delivery' => 'pink',
            'monitoring' => 'teal',
            'chat' => 'amber',
            'bell' => 'cyan',
            'report' => 'violet',
            'settings' => 'slate',
        ];

        $statCards = collect($statCards ?? [])->values();
        $serviceScheduleAvatars = collect($serviceScheduleAvatars ?? [])->values();
        $monthlySummaryCards = collect($monthlySummaryCards ?? [])->values();
        $nearestScheduleCards = collect($nearestScheduleCards ?? [])->values();
        $monitorScheduleCards = collect($allAncSchedules ?? [])
            ->take(5)
            ->map(function ($schedule) {
                $phone = preg_replace('/\D+/', '', (string) ($schedule['phone'] ?? ''));
                if (str_starts_with($phone, '0')) {
                    $phone = '62'.substr($phone, 1);
                }
                if ($phone !== '' && ! str_starts_with($phone, '62')) {
                    $phone = '62'.$phone;
                }
                return [
                    'name' => $schedule['name'] ?? 'Pasien',
                    'date_label' => $schedule['date_label'] ?? '-',
                    'time_label' => $schedule['time_label'] ?? '-',
                    'status' => $schedule['schedule_status_label'] ?? 'Aman',
                    'risk' => $schedule['risk_label'] ?? '-',
                    'wa_href' => $phone !== '' ? 'https://wa.me/'.$phone : null,
                    'avatar' => $schedule['avatar']
                        ?? $schedule['avatar_url']
                        ?? $schedule['patient_photo']
                        ?? asset('assets/img/logo.png'),
                    'href' => $schedule['href'] ?? route('staff.schedules.index'),
                ];
            })
            ->values();

        $activeNotifications = collect($activeNotifications ?? [])->values();
        $highRiskPatients = collect($highRiskPatients ?? [])->values();
        $bidanAvatarUrl = $bidanAvatarUrl ?? asset('assets/img/logo.png');
        $notificationTotal = (int) ($notificationTotal ?? 0);
        $lazyInitial = false;
    @endphp

    <section data-soft-nav-content>
    <style>
        .hb-dashboard, .hb-dashboard * { box-sizing: border-box; }
        .hb-dashboard {
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .hb-learn-home { display: none; }
        .hb-dashboard { height: 100vh; overflow: hidden; background: #f7f9fd; color: #172033; font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif; }
        .hb-shell { display: grid; grid-template-columns: 292px minmax(0, 1fr); height: 100vh; min-height: 0; }
        .hb-sidebar { position: sticky; top: 0; height: 100vh; min-height: 0; display: flex; flex-direction: column; gap: .7rem; overflow-y: auto; border-right: 1px solid #e6ebf3; background: #fff; padding: 1.08rem 1.15rem; }
        .hb-brand { display: flex; align-items: center; gap: .92rem; }
        .hb-brand-mark { display: grid; width: 3.48rem; height: 3.48rem; place-items: center; border-radius: 1.08rem; background: linear-gradient(135deg, #ff2c93, #d81b7f); color: #fff; box-shadow: 0 14px 30px rgba(226, 33, 125, .25); overflow: hidden; }
        .hb-brand-mark img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .hb-brand-mark svg { width: 1.68rem; height: 1.68rem; fill: none; stroke: currentColor; stroke-width: 1.8; }
        .hb-brand-name { margin: 0; font-size: 1rem; line-height: 1.12; font-weight: 900; color: #141d30; }
        .hb-online { display: flex; align-items: center; gap: .42rem; margin-top: .22rem; color: #64748b; font-size: .82rem; font-weight: 700; }
        .hb-online::before { content: ""; width: .45rem; height: .45rem; border-radius: 999px; background: #20c779; }
        .hb-nav { display: grid; gap: .2rem; overflow: visible; padding-right: .12rem; }
        .hb-nav-link { display: flex; align-items: center; gap: .86rem; min-height: 2.62rem; border-radius: .84rem; padding: .55rem .86rem; color: #334155; text-decoration: none; font-size: .9rem; font-weight: 800; }
        .hb-nav-link:hover { background: #fff1f7; color: #ec1686; }
        .hb-nav-link.is-active { position: relative; background: linear-gradient(90deg, #fff0f7, #fff8fb); color: #ec1686; }
        .hb-nav-link.is-active::after { content: ""; position: absolute; top: .4rem; right: -.85rem; width: .2rem; height: calc(100% - .8rem); border-radius: 999px; background: #ec1686; }
        .hb-icon { display: grid; width: 1.34rem; height: 1.34rem; place-items: center; flex: 0 0 auto; }
        .hb-icon svg { width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .hb-nav-link .hb-icon:first-child svg, .hb-brand-mark .hb-icon svg { fill: none; }
        .hb-help { margin-top: .58rem; display: grid; grid-template-columns: 3rem 1fr; gap: .7rem; align-items: center; border: 1px solid #ffd1e7; border-radius: .98rem; background: #fff7fb; padding: .72rem; }
        .hb-help img { width: 2.95rem; height: 3.15rem; object-fit: contain; align-self: center; }
        .hb-help strong { display: block; font-size: .82rem; color: #152034; }
        .hb-help span { display: block; margin-top: .12rem; color: #64748b; font-size: .68rem; font-weight: 700; }
        .hb-help a { display: inline-block; margin-top: .3rem; color: #ec1686; font-size: .7rem; font-weight: 900; text-decoration: none; }
        .hb-main { min-width: 0; height: 100vh; min-height: 0; display: flex; flex-direction: column; overflow: hidden; padding: .58rem .82rem .68rem; }
        .hb-topbar { display: flex; justify-content: space-between; gap: 1.2rem; align-items: flex-start; }
        .hb-title h1 { margin: 0; color: #111827; font-size: 1.08rem; line-height: 1.08; letter-spacing: 0; font-weight: 900; }
        .hb-title p { margin: .18rem 0 0; color: #718099; font-size: .68rem; font-weight: 700; }
        .hb-top-actions { display: flex; align-items: center; gap: .75rem; }
        .hb-pill, .hb-bell, .hb-avatar { display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e8edf5; background: #fff; box-shadow: 0 8px 24px rgba(15,23,42,.04); }
        .hb-pill {
            position: relative;
            gap: .42rem;
            min-height: 2rem;
            overflow: hidden;
            border-radius: .62rem;
            padding: 0 .68rem;
            color: #152034;
            font-size: .65rem;
            font-weight: 900;
            white-space: nowrap;
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease, color .18s ease;
        }
        .hb-pill::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: .18rem;
            background: #ff1493;
            opacity: 0;
            transition: opacity .18s ease;
        }
        .hb-pill:hover {
            border-color: #ff1493;
            box-shadow: 0 16px 30px rgba(255, 20, 147, .2);
            color: #ec1686;
            transform: translateY(-3px);
        }
        .hb-pill:hover::before,
        .hb-pill:active::before {
            opacity: 1;
        }
        .hb-pill:active {
            border-color: #ff1493;
            box-shadow: 0 8px 18px rgba(255, 20, 147, .16);
            transform: translateY(-1px);
        }
        .hb-notification { position: relative; }
        .hb-notification > summary { list-style: none; }
        .hb-notification > summary::-webkit-details-marker { display: none; }
        .hb-notification-overlay {
            position: fixed;
            inset: 0;
            z-index: 52;
            background: rgba(15, 23, 42, .22);
            opacity: 0;
            pointer-events: none;
            transition: opacity .24s ease;
        }
        .hb-bell { position: relative; width: 2rem; height: 2rem; border-radius: 999px; color: #172033; cursor: pointer; }
        .hb-bell:hover,
        .hb-bell:focus-visible,
        .hb-notification[open] .hb-bell {
            border-color: #ff1493;
            box-shadow: 0 16px 30px rgba(255, 20, 147, .2);
            color: #172033;
            outline: none;
            transform: translateY(-3px);
        }
        .hb-bell.has-unread .hb-icon svg {
            animation: hb-bell-ring 3.2s ease-in-out infinite;
            transform-origin: top center;
        }
        @keyframes hb-bell-ring {
            0%, 88%, 100% { transform: rotate(0deg); }
            90% { transform: rotate(12deg); }
            92% { transform: rotate(-12deg); }
            94% { transform: rotate(8deg); }
            96% { transform: rotate(-8deg); }
            98% { transform: rotate(4deg); }
        }
        .hb-bell b { position: absolute; right: -.2rem; top: -.28rem; display: grid; min-width: 1.15rem; height: 1.15rem; place-items: center; border-radius: 999px; background: #f01888; color: #fff; font-size: .65rem; line-height: 1; border: 2px solid #fff; }
        .hb-notification-panel {
            position: fixed;
            top: 0;
            right: 0;
            z-index: 53;
            width: min(24rem, 100vw);
            height: 100dvh;
            border-left: 1px solid #ffd1e7;
            background: #fff;
            padding: .8rem .65rem;
            box-shadow: -18px 0 44px rgba(15, 23, 42, .14);
            transform: translateX(100%);
            transition: transform .28s ease;
            overflow-y: auto;
        }
        .hb-notification[open] .hb-notification-overlay { opacity: 1; pointer-events: auto; }
        .hb-notification[open] .hb-notification-panel { transform: translateX(0); }
        .hb-notification-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            padding: .1rem .2rem .65rem;
            border-bottom: 1px solid #f0f3f8;
        }
        .hb-notification-head strong { color: #152034; font-size: .72rem; font-weight: 900; }
        .hb-notification-head span { color: #ec1686; font-size: .58rem; font-weight: 900; white-space: nowrap; }
        .hb-notification-close {
            width: 2rem;
            height: 2rem;
            border: 1px solid #dbe2eb;
            border-radius: .72rem;
            background: #f8fafc;
            color: #64748b;
            font-size: 1.2rem;
            line-height: 1;
            cursor: pointer;
        }
        .hb-notification-list { display: grid; gap: .38rem; padding-top: .42rem; }
        .hb-notification-list .siria-topbar-notification-item {
            display: grid;
            grid-template-columns: 2rem minmax(0, 1fr);
            align-items: start;
            gap: .65rem;
            padding: .78rem;
            border-radius: .95rem;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            color: #0f172a;
            text-decoration: none;
        }
        .hb-notification-list .siria-topbar-notification-item-icon {
            width: 2rem;
            height: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #fff1f7;
            color: #ec1686;
        }
        .hb-notification-list .siria-topbar-notification-item-icon svg {
            width: 1rem;
            height: 1rem;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .hb-notification-list .siria-topbar-notification-item-copy {
            min-width: 0;
        }
        .hb-notification-list .siria-topbar-notification-item strong {
            display: block;
            font-size: .82rem;
            font-weight: 900;
            color: #0f172a;
        }
        .hb-notification-list .siria-topbar-notification-item small {
            display: block;
            margin-top: .18rem;
            color: #64748b;
            font-size: .74rem;
            line-height: 1.35;
            font-weight: 800;
            white-space: pre-line;
        }
        .hb-notification-list .siria-topbar-notification-item-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.05rem;
            height: 2.05rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: .82rem;
            font-weight: 900;
        }
        .hb-notification-empty {
            display: grid;
            place-items: center;
            gap: .45rem;
            padding: 1.05rem .5rem .55rem;
            text-align: center;
            color: #64748b;
        }
        .hb-notification-empty-icon {
            width: 2.1rem;
            height: 2.1rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff1f7;
            color: #ec1686;
        }
        .hb-notification-empty-icon svg {
            width: 1rem;
            height: 1rem;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .hb-notification-empty-text {
            font-size: .72rem;
            font-weight: 800;
            line-height: 1.38;
        }
        .hb-profile-menu { position: relative; }
        .hb-profile-menu > summary { list-style: none; }
        .hb-profile-menu > summary::-webkit-details-marker { display: none; }
        .hb-avatar {
            position: relative;
            gap: .42rem;
            width: 5.35rem;
            min-height: 2rem;
            overflow: hidden;
            border-radius: 999px;
            padding: .16rem .52rem .16rem .22rem;
            color: #172033;
            cursor: pointer;
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease, color .18s ease;
        }
        .hb-avatar::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: .18rem;
            background: #ff1493;
            opacity: 0;
            transition: opacity .18s ease;
        }
        .hb-avatar:hover,
        .hb-avatar:focus-visible,
        .hb-profile-menu[open] .hb-avatar {
            border-color: #ff1493;
            box-shadow: 0 16px 30px rgba(255, 20, 147, .2);
            color: #ec1686;
            outline: none;
            transform: translateY(-3px);
        }
        .hb-avatar:hover::before,
        .hb-avatar:focus-visible::before,
        .hb-profile-menu[open] .hb-avatar::before {
            opacity: 1;
        }
        .hb-avatar:active {
            border-color: #ff1493;
            box-shadow: 0 8px 18px rgba(255, 20, 147, .16);
            transform: translateY(-1px);
        }
        .hb-avatar img { display: block; width: 1.68rem; height: 1.68rem; border-radius: 999px; object-fit: cover; background: #ffe5f1; }
        .hb-avatar i { width: .46rem; height: .46rem; border-radius: 999px; background: #22c55e; box-shadow: 0 0 0 3px #fff; }
        .hb-profile-arrow {
            width: .42rem;
            height: .42rem;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: translateY(-.08rem) rotate(45deg);
            transition: transform .18s ease;
        }
        .hb-profile-menu[open] .hb-profile-arrow {
            transform: translateY(.08rem) rotate(225deg);
        }
        .hb-profile-panel {
            position: absolute;
            top: calc(100% + .6rem);
            right: 0;
            z-index: 30;
            width: 11.8rem;
            border: 1px solid #ffd1e7;
            border-radius: .9rem;
            background: #fff;
            padding: .45rem;
            box-shadow: 0 22px 48px rgba(15, 23, 42, .16);
        }
        .hb-profile-action {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            min-height: 2.3rem;
            border: 1px solid transparent;
            border-radius: .68rem;
            background: #fff;
            color: #334155;
            padding: 0 .68rem;
            font: inherit;
            font-size: .68rem;
            font-weight: 900;
            text-align: left;
            text-decoration: none;
        }
        .hb-profile-action:hover,
        .hb-profile-action:focus-visible {
            border-color: #ff1493 !important;
            background: #fff7fb;
            color: #ec1686;
            box-shadow: 0 12px 24px rgba(255, 20, 147, .14);
            outline: none;
            transform: translateY(-1px);
        }
        .hb-profile-logout { cursor: pointer; }
        .hb-search-actions { display: grid; grid-template-columns: minmax(260px, 1fr) minmax(330px, .95fr); gap: .58rem; margin-top: .52rem; }
        .hb-card { border: 1px solid #e5ebf4; border-radius: .95rem; background: #fff; box-shadow: 0 12px 34px rgba(15, 23, 42, .045); }
        .hb-classic-card {
            border: 1px solid rgba(255, 255, 255, 0.78) !important;
            border-radius: 1.2rem !important;
            background:
                radial-gradient(120% 120% at 0% 0%, rgba(255, 232, 244, 0.86) 0%, rgba(255, 255, 255, 0.95) 46%, #ffffff 100%) !important;
            backdrop-filter: blur(6px);
            box-shadow:
                0 1px 1px rgba(17, 24, 39, 0.03),
                0 12px 30px rgba(17, 24, 39, 0.07),
                inset 0 1px 0 rgba(255, 255, 255, 0.75) !important;
        }
        .hb-dashboard a,
        .hb-dashboard button {
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease, background-color .18s ease, color .18s ease;
        }
        .hb-dashboard a:hover,
        .hb-dashboard button:hover,
        .hb-dashboard a:focus-visible,
        .hb-dashboard button:focus-visible {
            border-color: #ff1493 !important;
            box-shadow: 0 16px 30px rgba(255, 20, 147, .2);
            color: #ec1686;
            outline: none;
            transform: translateY(-3px);
        }
        .hb-dashboard a:active,
        .hb-dashboard button:active {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(255, 20, 147, .16);
        }
        .hb-search-card { display: flex; align-items: center; gap: .52rem; padding: .48rem .58rem; }
        .hb-search-card label {
            display: flex;
            align-items: center;
            gap: .52rem;
            min-width: 0;
            flex: 1;
            height: 1.92rem;
            border: 1px solid #e5ebf4;
            border-radius: .55rem;
            background: #fff;
            padding: 0 .62rem;
            color: #a3afc2;
            transition: border-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease;
        }
        .hb-search-card label:hover,
        .hb-search-card label:focus-within {
            border-color: #ff1493;
            box-shadow: 0 16px 30px rgba(255, 20, 147, .18);
            color: #ec1686;
            transform: translateY(-3px);
        }
        .hb-search-card label:active {
            border-color: #ff1493;
            box-shadow: 0 8px 18px rgba(255, 20, 147, .16);
            transform: translateY(-1px);
        }
        .hb-search-card input { min-width: 0; width: 100%; border: 0; outline: 0; color: #172033; font-size: .74rem; font-weight: 700; }
        .hb-search-card button, .hb-primary-btn { border: 1px solid #ed1887; border-radius: .62rem; background: #ed1887; color: #fff; font-size: .7rem; font-weight: 900; cursor: pointer; }
        .hb-search-card button:hover,
        .hb-search-card button:focus-visible,
        .hb-primary-btn:hover,
        .hb-primary-btn:focus-visible {
            background: #ff1493;
            color: #fff;
        }
        .hb-search-card button { height: 1.92rem; padding: 0 .78rem; }
        .hb-quick { padding: .48rem .58rem; }
        .hb-section-label { margin: 0 0 .32rem; color: #152034; font-size: .66rem; font-weight: 900; }
        .hb-quick-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .42rem; }
        .hb-quick a { display: inline-flex; align-items: center; justify-content: center; gap: .32rem; min-height: 1.62rem; border: 1px solid #e5ebf4; border-radius: .46rem; color: #172033; text-decoration: none; font-size: .62rem; font-weight: 900; }
        .hb-quick a:hover { color: #ed1887; border-color: #ffd1e7; background: #fff7fb; }
        .hb-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .72rem;
            margin-top: .74rem;
        }
        .hb-stat {
            position: relative;
            display: grid;
            grid-template-columns: 2.7rem 1fr;
            gap: .7rem;
            align-items: center;
            min-height: 5.2rem;
            padding: .78rem .84rem;
            border-radius: 1rem;
            overflow: hidden;
            color: inherit;
            text-decoration: none;
            border-color: transparent;
            box-shadow: 0 18px 36px rgba(15, 23, 42, .08);
        }
        .hb-stat::after {
            content: "";
            position: absolute;
            inset: 0 0 auto;
            height: .2rem;
            background: linear-gradient(90deg, rgba(255,255,255,.86), rgba(255,255,255,.28));
        }
        .hb-stat:hover, .hb-stat:focus-visible { text-decoration: none; }
        .hb-stat-icon {
            display: grid;
            width: 2.55rem;
            height: 2.55rem;
            place-items: center;
            border-radius: .88rem;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.52);
        }
        .hb-stat h3 { margin: 0; color: #152034; font-size: .72rem; line-height: 1.3; font-weight: 900; }
        .hb-stat-value { display: flex; align-items: baseline; gap: .3rem; margin-top: .2rem; color: #111827; }
        .hb-stat-value strong { font-size: 1.58rem; line-height: .95; letter-spacing: -.02em; }
        .hb-stat-value span { color: #64748b; font-size: .68rem; font-weight: 800; }
        .hb-stat-note { display: flex; gap: .28rem; align-items: center; margin-top: .38rem; color: #64748b; font-size: .61rem; font-weight: 800; }
        .hb-stat-note b { color: #22c55e; }
        .hb-stat-pink { background: linear-gradient(145deg, #fff5fa 0%, #ffe8f2 58%, #ffdce9 100%); }
        .hb-stat-purple { background: linear-gradient(145deg, #fcf9ff 0%, #f2e9ff 58%, #e8dcff 100%); }
        .hb-stat-orange { background: linear-gradient(145deg, #fffaf4 0%, #ffefde 58%, #ffe3ca 100%); }
        .hb-stat-green { background: linear-gradient(145deg, #f4fffb 0%, #e6fbf4 58%, #d8f6ed 100%); }
        .hb-stat-pink .hb-stat-icon { background: #ffdceb; color: #ed1887; }
        .hb-stat-purple .hb-stat-icon { background: #eadcff; color: #8b5cf6; }
        .hb-stat-orange .hb-stat-icon { background: #ffe1bd; color: #fb7b22; }
        .hb-stat-green .hb-stat-icon { background: #d9f8ee; color: #16b989; }
        .hb-content-grid { flex: 1 1 auto; min-height: 0; overflow: hidden; display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(340px, .92fr); gap: .52rem; margin-top: .52rem; align-items: stretch; }
        .hb-content-grid > div,
        .hb-content-grid > aside { min-height: 0; display: flex; flex-direction: column; gap: .42rem; overflow: hidden; }
        .hb-content-grid > div:first-child { overflow: visible; }
        .hb-panel { flex: 1 1 auto; min-height: 0; display: flex; flex-direction: column; padding: .56rem; }
        .hb-panel-head { display: flex; align-items: center; justify-content: space-between; gap: .62rem; border-bottom: 1px solid #edf1f7; padding-bottom: .42rem; }
        .hb-panel-title { margin: 0; color: #ed1887; font-size: .78rem; font-weight: 900; }
        .hb-subtitle { margin: .62rem 0 .48rem; color: #172033; font-size: .74rem; font-weight: 900; }
        .hb-table-tools { display: flex; gap: .45rem; align-items: center; }
        .hb-mini-search {
            display: flex;
            align-items: center;
            gap: .36rem;
            height: 1.82rem;
            min-width: 200px;
            border: 1px solid #e5ebf4;
            border-radius: .5rem;
            padding: 0 .56rem;
            color: #a3afc2;
            transition: border-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease;
        }
        .hb-mini-search:hover,
        .hb-mini-search:focus-within {
            border-color: #ff1493;
            box-shadow: 0 16px 30px rgba(255, 20, 147, .18);
            color: #ec1686;
            transform: translateY(-3px);
        }
        .hb-mini-search:active {
            border-color: #ff1493;
            box-shadow: 0 8px 18px rgba(255, 20, 147, .16);
            transform: translateY(-1px);
        }
        .hb-mini-search input { width: 100%; min-width: 0; border: 0; outline: 0; color: #172033; font-size: .64rem; font-weight: 800; }
        .hb-select-btn { height: 1.82rem; border: 1px solid #e5ebf4; border-radius: .5rem; background: #fff; color: #475569; padding: 0 .7rem; font-size: .64rem; font-weight: 900; cursor: pointer; }
        .hb-table-box { flex: 1 1 auto; min-height: 0; overflow: auto; border: 1px solid #e7edf6; border-radius: .75rem; }
        .hb-table { width: 100%; border-collapse: collapse; font-size: .62rem; }
        .hb-table thead { background: #f8fafd; color: #7b8aa3; text-transform: uppercase; letter-spacing: .02em; font-size: .56rem; }
        .hb-table th, .hb-table td { padding: .36rem .46rem; border-bottom: 1px solid #edf1f7; text-align: left; }
        .hb-table td { color: #475569; font-weight: 800; }
        .hb-table a { color: #ed1887; text-decoration: none; font-weight: 900; }
        .hb-risk { display: inline-flex; border-radius: 999px; padding: .2rem .42rem; font-size: .56rem; font-weight: 900; white-space: nowrap; }
        .bg-rose-100 { background: #ffe4e6; }
        .text-rose-600 { color: #e11d48; }
        .bg-amber-100 { background: #ffedd5; }
        .text-amber-700 { color: #b45309; }
        .bg-emerald-100 { background: #d1fae5; }
        .text-emerald-700 { color: #047857; }
        .hb-empty { display: grid; min-height: 5.2rem; place-items: center; padding: .52rem; text-align: center; color: #718099; }
        .hb-empty strong { display: block; color: #334155; font-size: .68rem; }
        .hb-empty span { display: block; margin-top: .22rem; font-size: .62rem; font-weight: 800; }
        .hb-empty-art { display: grid; width: 2.55rem; height: 2.55rem; place-items: center; margin: 0 auto .35rem; border-radius: .7rem; background: #fff1f7; color: #ed1887; }
        .hb-empty-art .hb-icon { width: 1.35rem; height: 1.35rem; }
        .hb-skeleton {
            position: relative;
            overflow: hidden;
            background: #eef2f7 !important;
            color: transparent !important;
            border-color: #e5ebf4 !important;
        }
        .hb-skeleton::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,.65) 50%, transparent 100%);
            transform: translateX(-100%);
            animation: hbSkeletonSlide 1.15s ease-in-out infinite;
        }
        .hb-skeleton-text { display: block; min-height: .72rem; border-radius: 999px; background: #e5ebf4; }
        @keyframes hbSkeletonSlide {
            100% { transform: translateX(100%); }
        }
        .hb-schedule { flex: 0 0 auto; margin-top: .46rem; border: 1px solid #e7edf6; border-radius: .62rem; padding: .46rem; }
        .hb-schedule-head { display: flex; justify-content: space-between; gap: .72rem; margin-bottom: .32rem; }
        .hb-schedule-head h3 { margin: 0; color: #172033; font-size: .72rem; font-weight: 900; }
        .hb-link-btn { border: 1px solid transparent; border-radius: .48rem; background: transparent; color: #2563eb; padding: .2rem .4rem; font-size: .62rem; font-weight: 900; cursor: pointer; text-decoration: none; }
        .hb-schedule-row { display: flex; align-items: center; justify-content: space-between; gap: .72rem; min-height: 2.28rem; border-radius: .52rem; background: #fbfcff; padding: .4rem .52rem; color: #64748b; text-decoration: none; font-size: .62rem; font-weight: 800; }
        .hb-monthly { flex: 0 0 auto; margin-top: 0; padding: .56rem 0; }
        .hb-service-schedule { flex: 0 0 auto; margin-top: 0; padding: .56rem; }
        .hb-service-schedule-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            margin-bottom: .48rem;
        }
        .hb-service-schedule-title {
            margin: 0;
            font-size: .82rem;
            font-weight: 900;
            letter-spacing: .01em;
            color: #be185d;
        }
        .hb-section-title {
            color: #111827 !important;
            font-size: .98rem !important;
            line-height: 1.2 !important;
            font-weight: 900 !important;
            letter-spacing: -.01em !important;
        }
        .hb-service-schedule-count {
            color: #64748b;
            font-size: .66rem;
            font-weight: 800;
        }
        .hb-service-schedule-view-all {
            display: inline-flex;
            align-items: center;
            gap: .2rem;
            min-height: 1.58rem;
            padding: 0 .58rem;
            border: 1px solid #dbeafe;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: .62rem;
            font-weight: 900;
            text-decoration: none;
            white-space: nowrap;
        }
        .hb-service-schedule-view-all:hover,
        .hb-service-schedule-view-all:focus-visible {
            border-color: #bfdbfe !important;
            background: #dbeafe;
            color: #1e40af !important;
        }
        .hb-service-schedule-track {
            position: relative;
        }
        .hb-service-schedule-more {
            position: absolute;
            top: .14rem;
            right: 0;
            bottom: .3rem;
            width: 3.4rem;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: .24rem;
            border-radius: 0 .7rem .7rem 0;
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,245,252,.84) 46%, rgba(255,245,252,.98) 100%);
            color: #ed1887;
            font-size: .54rem;
            font-weight: 900;
            letter-spacing: .02em;
            line-height: 1.05;
            text-align: center;
            white-space: pre-line;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
        }
        .hb-service-schedule-track[data-has-more-right="true"] .hb-service-schedule-more {
            opacity: 1;
        }
        .hb-service-schedule-list {
            display: flex;
            flex-wrap: nowrap;
            gap: .56rem;
            overflow-x: auto;
            overscroll-behavior-x: contain;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x;
            padding: .22rem .04rem .32rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
            cursor: grab;
            scroll-snap-type: x mandatory;
        }
        .hb-service-schedule-list.is-dragging { cursor: grabbing; user-select: none; }
        .hb-service-schedule-list::-webkit-scrollbar { display: none; width: 0; height: 0; }
        .hb-service-schedule-item {
            display: grid;
            gap: .3rem;
            justify-items: center;
            text-align: center;
            text-decoration: none;
            color: #334155;
            flex: 0 0 4.2rem;
            border: 0 !important;
            box-shadow: none !important;
            transform: none !important;
            scroll-snap-align: start;
        }
        .hb-service-schedule-item:hover,
        .hb-service-schedule-item:focus-visible,
        .hb-service-schedule-item:active {
            color: #ec1686 !important;
            outline: none;
        }
        .hb-service-schedule-avatar {
            width: 3.1rem;
            height: 3.1rem;
            border-radius: 999px;
            overflow: hidden;
            border: 2px solid #ffd7ea;
            box-shadow: 0 8px 16px rgba(236, 22, 134, .16);
            background: #fff4f9;
        }
        .hb-service-schedule-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hb-service-schedule-name {
            display: block;
            max-width: 100%;
            color: #475569;
            font-size: .62rem;
            font-weight: 900;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .hb-monthly-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            margin-bottom: .58rem;
            padding: 0;
        }
        .hb-monthly-total {
            display: inline-flex;
            align-items: center;
            gap: .28rem;
            border: 1px solid rgba(255,255,255,.78);
            border-radius: 999px;
            background: rgba(255,255,255,.56);
            backdrop-filter: blur(12px) saturate(145%);
            -webkit-backdrop-filter: blur(12px) saturate(145%);
            color: #9d174d;
            padding: .24rem .62rem;
            font-size: .62rem;
            font-weight: 900;
            white-space: nowrap;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.74), 0 4px 10px rgba(236, 22, 134, .08);
        }
        .hb-monthly-grid {
            display: flex;
            align-items: center;
            gap: .48rem;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x mandatory;
            scroll-padding-inline: .62rem;
            padding: .36rem .62rem .28rem;
            scrollbar-width: none;
            cursor: grab;
        }
        .hb-monthly-grid.is-dragging { cursor: grabbing; user-select: none; }
        .hb-monthly-grid::-webkit-scrollbar { display: none; width: 0; height: 0; }
        .hb-monthly-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-wrap: nowrap;
            gap: .12rem;
            flex: 0 0 auto;
            scroll-snap-align: start;
            overflow: visible;
            border: 0;
            border-radius: 0;
            padding: .12rem 0;
            color: inherit;
            text-decoration: none;
            background: transparent;
            min-height: 0;
            box-shadow: none !important;
            border: none !important;
            background: transparent !important;
        }
        .hb-monthly-card:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 2.14rem;
            right: -.48rem;
            width: .38rem;
            height: 2px;
            background: linear-gradient(90deg, #eec7da, #e7d6f6);
            z-index: 1;
            transform: none;
        }
        .hb-monthly-card:last-child { margin-right: 0; }
        .hb-monthly-card::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0;
            pointer-events: none;
            background: transparent !important;
        }
        .hb-monthly-card:focus-visible {
            border-color: transparent !important;
            box-shadow: none !important;
            background: transparent !important;
            outline: none;
        }
        .hb-monthly-copy {
            position: relative;
            z-index: 2;
            width: 4.9rem;
            height: 4.9rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,.86);
            background: rgba(255,255,255,.58);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.88), 0 10px 20px rgba(236, 22, 134, .1);
            display: grid;
            place-items: center;
            text-align: center;
            padding-right: 0;
            overflow: hidden;
        }
        .hb-monthly-copy::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .16;
            pointer-events: none;
        }
        .hb-monthly-ghost {
            position: absolute;
            font-size: 2.15rem;
            line-height: 1;
            opacity: .18;
            z-index: 1;
            pointer-events: none;
            transform: translateY(-.16rem);
        }
        .hb-monthly-label { display: block; color: #334155; font-size: .78rem; font-weight: 900; line-height: 1.05; letter-spacing: .01em; text-align: center; z-index: 2; }
        .hb-monthly-value { display: block; margin-top: .04rem; color: #0f172a; font-size: 1.92rem; line-height: .9; font-weight: 900; letter-spacing: -.02em; text-align: center; z-index: 2; }
        .hb-monthly-card.is-rose .hb-monthly-ghost { color: #e11d73; }
        .hb-monthly-card.is-violet .hb-monthly-ghost { color: #7c3aed; }
        .hb-monthly-card.is-cyan .hb-monthly-ghost { color: #0284c7; }
        .hb-monthly-card.is-amber .hb-monthly-ghost { color: #d97706; }
        .hb-monthly-card.is-emerald .hb-monthly-ghost { color: #059669; }
        .hb-monthly-card.is-indigo .hb-monthly-ghost { color: #4f46e5; }
        .hb-monthly-card.is-slate .hb-monthly-ghost { color: #475569; }
        .hb-monthly-card.is-rose::before { background: radial-gradient(120% 90% at 100% -10%, #fbcfe8 0%, transparent 62%); }
        .hb-monthly-card.is-violet::before { background: radial-gradient(120% 90% at 100% -10%, #ddd6fe 0%, transparent 62%); }
        .hb-monthly-card.is-cyan::before { background: radial-gradient(120% 90% at 100% -10%, #bae6fd 0%, transparent 62%); }
        .hb-monthly-card.is-amber::before { background: radial-gradient(120% 90% at 100% -10%, #fde68a 0%, transparent 62%); }
        .hb-monthly-card.is-emerald::before { background: radial-gradient(120% 90% at 100% -10%, #a7f3d0 0%, transparent 62%); }
        .hb-monthly-card.is-indigo::before { background: radial-gradient(120% 90% at 100% -10%, #c7d2fe 0%, transparent 62%); }
        .hb-monthly-card.is-slate::before { background: radial-gradient(120% 90% at 100% -10%, #cbd5e1 0%, transparent 62%); }
        .hb-operational-card {
            position: relative;
            min-width: 0;
            border-radius: 1rem;
            border: 0;
            background: linear-gradient(165deg, #ffffff 0%, #fff7fb 100%);
            box-shadow: 0 10px 24px rgba(236, 22, 134, .10), 0 2px 6px rgba(15, 23, 42, .05);
            padding: .66rem .7rem;
            display: grid;
            gap: .48rem;
        }
        .hb-operational-card::after { display: none !important; }
        .hb-operational-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .45rem;
        }
        .hb-operational-title {
            display: inline-flex;
            align-items: center;
            gap: .38rem;
        }
        .hb-operational-icon {
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 999px;
            display: grid;
            place-items: center;
            font-size: .72rem;
            color: #be185d;
            background: #ffe8f4;
            border: 0;
        }
        .hb-operational-label {
            color: #9d174d;
            font-size: .78rem;
            font-weight: 900;
            line-height: 1;
            letter-spacing: .01em;
        }
        .hb-operational-switch {
            position: relative;
            width: 100%;
            height: 2.2rem;
            border: 1px solid rgba(255,255,255,.85);
            outline: none;
            -webkit-appearance: none;
            appearance: none;
            border-radius: 999px;
            background: linear-gradient(180deg, #eef2f7 0%, #e5eaf2 100%);
            cursor: pointer;
            transition: background .28s ease, box-shadow .28s ease;
            box-shadow:
                inset 0 2px 4px rgba(255,255,255,.86),
                inset 0 -2px 5px rgba(148,163,184,.08),
                0 8px 20px rgba(148,163,184,.18),
                0 2px 6px rgba(15,23,42,.04);
            overflow: hidden;
            padding: 0;
        }
        .hb-operational-switch::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 999px;
            background: linear-gradient(90deg, rgba(255,255,255,.22), transparent, rgba(255,255,255,.08));
            pointer-events: none;
        }
        .hb-operational-knob {
            position: absolute;
            top: .11rem;
            right: .12rem;
            width: calc(50% + .1rem);
            height: 1.98rem;
            border-radius: 999px;
            background: linear-gradient(145deg, #ff6bbb 0%, #ff2f92 100%);
            border: 1px solid rgba(255,255,255,.46);
            box-shadow:
                0 12px 24px rgba(255,45,141,.32),
                0 4px 10px rgba(15,23,42,.10),
                inset 0 2px 3px rgba(255,255,255,.34),
                inset 0 -2px 4px rgba(0,0,0,.08);
            transition:
                transform .65s cubic-bezier(.22,1,.36,1),
                background .35s ease,
                box-shadow .35s ease,
                scale .2s ease;
            color: #ffffff;
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .02em;
            display: grid;
            place-items: center;
            line-height: 1;
            text-transform: uppercase;
        }
        .hb-operational-switch.is-off {
            background: linear-gradient(180deg, #edf1f6 0%, #e3e8f0 100%);
        }
        .hb-operational-switch.is-off .hb-operational-knob {
            transform: translateX(calc(-100% + .24rem));
            background: linear-gradient(145deg, #a1aabd 0%, #7f899d 100%);
            border-color: rgba(255,255,255,.42);
            box-shadow:
                0 10px 20px rgba(100,116,139,.20),
                0 3px 8px rgba(15,23,42,.08),
                inset 0 2px 3px rgba(255,255,255,.72),
                inset 0 -2px 4px rgba(0,0,0,.08);
        }
        .hb-operational-switch:focus-visible {
            outline: 0;
            box-shadow:
                inset 0 1px 1px rgba(255,255,255,.9),
                0 0 0 3px rgba(255,45,141,.14),
                0 10px 22px rgba(148,163,184,.26),
                0 2px 6px rgba(15,23,42,.05);
        }
        .hb-operational-switch:active .hb-operational-knob {
            scale: .97;
        }
        .hb-nearest {
            margin-inline: 0;
            padding: .62rem 0;
            border: 0;
            background: #fff;
            box-shadow: none;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }
        .hb-nearest-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            margin-bottom: .5rem;
            padding: 0 .62rem;
        }
        .hb-nearest .hb-section-title { color: #111827 !important; }
        .hb-nearest .hb-service-schedule-view-all {
            border-color: rgba(255,255,255,.18);
            background: rgba(255,255,255,.14);
            color: #f8fafc;
        }
        .hb-nearest .hb-service-schedule-view-all:hover,
        .hb-nearest .hb-service-schedule-view-all:focus-visible {
            border-color: rgba(255,255,255,.3) !important;
            background: rgba(255,255,255,.22);
            color: #fff !important;
        }
        .hb-nearest-grid {
            display: flex;
            gap: .56rem;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x mandatory;
            padding: 1.08rem .62rem .46rem;
            scroll-padding-inline: .62rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
            scrollbar-color: transparent transparent;
            background: #fff;
            cursor: grab;
        }
        .hb-nearest-grid.is-dragging { cursor: grabbing; user-select: none; }
        .hb-nearest-grid::-webkit-scrollbar { display: none; width: 0; height: 0; }
        .hb-nearest-card {
            flex: 0 0 min(17.2rem, 84vw);
            scroll-snap-align: start;
            border: 1px solid rgba(255,255,255,.45);
            border-radius: 1.08rem;
            background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(255,255,255,.94));
            padding: 1.9rem .72rem .66rem;
            box-shadow: 0 16px 28px rgba(15, 23, 42, .18);
            position: relative;
            margin-top: 1.35rem;
        }
        .hb-nearest-person {
            display: grid;
            justify-items: center;
            text-align: center;
            margin-top: .14rem;
        }
        .hb-nearest-avatar {
            width: 4.1rem;
            height: 4.1rem;
            border-radius: .94rem;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 14px 24px rgba(15, 23, 42, .24);
            background: #fff;
            position: absolute;
            top: -1.08rem;
            left: .82rem;
            transform: none;
        }
        .hb-nearest-card h4 {
            margin: 0;
            color: #111827;
            font-size: .9rem;
            font-weight: 900;
            line-height: 1.2;
        }
        .hb-nearest-time {
            margin-top: .12rem;
            color: #64748b;
            font-size: .64rem;
            font-weight: 800;
            text-align: center;
        }
        .hb-nearest-meta {
            margin-top: .52rem;
            display: grid;
            gap: .18rem;
            border-top: 1px dashed #e2e8f0;
            padding-top: .42rem;
        }
        .hb-nearest-meta span {
            display: flex;
            justify-content: space-between;
            gap: .4rem;
            color: #334155;
            font-size: .6rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .hb-nearest-meta small { color: #94a3b8; }
        .hb-nearest-meta b {
            color: #0f172a;
            font-weight: 900;
        }
        .hb-monitor { flex: 0 0 auto; padding: .5rem; }
        .hb-monitor-head { display: flex; justify-content: space-between; gap: .55rem; align-items: center; border-bottom: 1px solid #edf1f7; padding-bottom: .36rem; }
        .hb-monitor select { height: 1.72rem; border: 1px solid #e5ebf4; border-radius: .48rem; background: #fff; color: #475569; padding: 0 .52rem; font-size: .58rem; font-weight: 900; outline: 0; }
        .hb-chart-title { display: flex; align-items: center; justify-content: space-between; gap: .55rem; margin: .36rem 0 .18rem; color: #172033; font-size: .66rem; font-weight: 900; }
        .hb-monitor-list { display: grid; grid-template-columns: 1fr; gap: .42rem; margin-top: .16rem; }
        .hb-monitor .hb-link-btn {
            border-color: #e2e8f0;
            border-radius: 999px;
            background: #fff;
            color: #334155;
            padding: .22rem .56rem;
            font-size: .62rem;
            font-weight: 900;
        }
        .hb-monitor .hb-link-btn:hover { border-color: #cbd5e1 !important; color: #0f172a !important; }
        .hb-monitor-row {
            display: grid;
            grid-template-columns: .14rem 2.8rem minmax(0, 1fr) auto;
            align-items: center;
            gap: .56rem;
            border: 1px solid #e4eaf3;
            border-radius: .92rem;
            background: linear-gradient(180deg, #ffffff, #f8faff);
            padding: .56rem .62rem;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(15, 23, 42, .07);
        }
        .hb-monitor-row::before {
            content: "";
            width: .14rem;
            height: 2.7rem;
            border-radius: 999px;
            background: #cbd5e1;
            justify-self: center;
        }
        .hb-monitor-avatar {
            width: 2.8rem;
            height: 2.8rem;
            border-radius: .78rem;
            object-fit: cover;
            border: 1px solid #d9e1ec;
            background: #fff;
        }
        .hb-monitor-row-main { min-width: 0; }
        .hb-monitor-row-name { display: block; color: #111827; font-size: .86rem; font-weight: 900; line-height: 1.2; }
        .hb-monitor-row-meta { display: block; margin-top: .12rem; color: #334155; font-size: .65rem; font-weight: 800; line-height: 1.2; }
        .hb-monitor-risk {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 1.24rem;
            padding: 0 .5rem;
            margin-left: .3rem;
            border-radius: 999px;
            font-size: .62rem;
            font-weight: 900;
            white-space: nowrap;
        }
        .hb-monitor-risk.is-high { background: #fee2e2; color: #b91c1c; }
        .hb-monitor-risk.is-medium { background: #fef3c7; color: #9a6a00; }
        .hb-monitor-risk.is-normal { background: #dcfce7; color: #15803d; }
        .hb-monitor-row-side { display: grid; justify-items: end; gap: .32rem; flex: 0 0 auto; }
        .hb-monitor-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 1.3rem;
            padding: 0 .52rem;
            border-radius: 999px;
            font-size: .62rem;
            font-weight: 900;
            white-space: nowrap;
        }
        .hb-monitor-status.is-late { background: #fdba74; color: #9a3412; }
        .hb-monitor-status.is-tomorrow { background: #fde68a; color: #92400e; }
        .hb-monitor-status.is-safe { background: #86efac; color: #166534; }
        .hb-monitor-actions { display: inline-flex; align-items: center; gap: .42rem; }
        .hb-monitor-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.4rem;
            height: 1.4rem;
            border-radius: .4rem;
            color: #475569;
            text-decoration: none;
            border: 1px solid #dbe3ef;
            background: #fff;
            font-size: .74rem;
        }
        .hb-monitor-action:hover { color: #0f172a !important; border-color: #cbd5e1 !important; }
        .hb-unit { border-radius: 999px; background: #eef4ff; color: #4f7fd8; padding: .24rem .5rem; font-size: .56rem; }
        .hb-legend { display: flex; justify-content: flex-end; gap: .62rem; color: #64748b; font-size: .58rem; font-weight: 800; }
        .hb-legend i { display: inline-block; width: 1rem; height: .34rem; border-radius: 999px; margin-right: .22rem; vertical-align: middle; }
        .hb-chart-wrap { height: 6.35rem; }
        .hb-chart-wrap svg { width: 100%; height: 100%; overflow: visible; }
        .hb-risk-card { flex: 1 1 auto; min-height: 0; overflow: hidden; margin-top: 0; padding: .5rem; }
        .hb-risk-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: .34rem; }
        .hb-risk-head h2 { margin: 0; color: #ed1887; font-size: .72rem; font-weight: 900; }
        .hb-risk-item { display: flex; align-items: center; justify-content: space-between; gap: .46rem; border-radius: .54rem; background: linear-gradient(135deg, #fff7ef, #fff1e6); padding: .38rem; }
        .hb-risk-person { display: flex; align-items: center; gap: .42rem; min-width: 0; }
        .hb-initial { display: grid; width: 1.92rem; height: 1.92rem; place-items: center; flex: 0 0 auto; border-radius: 999px; background: #ffdcae; color: #f07813; font-size: .72rem; font-weight: 900; }
        .hb-risk-name { margin: 0; color: #172033; font-size: .66rem; font-weight: 900; }
        .hb-risk-meta { margin: .08rem 0 0; color: #64748b; font-size: .54rem; font-weight: 800; }
        .hb-risk-date { color: #64748b; font-size: .54rem; font-weight: 900; text-align: right; white-space: nowrap; }
        .hb-reminder { flex: 0 0 auto; display: grid; grid-template-columns: 3.15rem 1fr auto; gap: .5rem; align-items: center; margin-top: 0; padding: .42rem .54rem; background: linear-gradient(135deg, #fff8fb, #ffeaf2); }
        .hb-reminder img { width: 2.82rem; height: 2.82rem; object-fit: contain; }
        .hb-reminder h2 { margin: 0; color: #ed1887; font-size: .68rem; font-weight: 900; }
        .hb-reminder p { margin: .12rem 0 0; color: #64748b; font-size: .58rem; font-weight: 800; line-height: 1.22; }
        .hb-primary-btn { display: inline-flex; min-height: 1.78rem; align-items: center; justify-content: center; padding: 0 .72rem; text-decoration: none; white-space: nowrap; }
        [hidden] { display: none !important; }

        @media (max-width: 1180px) {
            .hb-shell { grid-template-columns: 272px minmax(0, 1fr); }
            .hb-search-actions, .hb-content-grid { grid-template-columns: 1fr; }
            .hb-dashboard { height: auto; min-height: 100vh; overflow: visible; }
            .hb-shell { height: auto; min-height: 100vh; }
            .hb-main { height: auto; overflow: visible; }
            .hb-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .64rem; }
            .hb-monitor-list { grid-template-columns: 1fr; }
        }
        @media (max-width: 820px) {
            :root {
                --hb-mobile-topbar-height: 17.4rem;
            }
            .hb-dashboard {
                height: auto;
                min-height: 100vh;
                overflow: visible;
                background: #eef1f5;
            }
            .hb-shell { display: block; }
            .hb-sidebar {
                position: static;
                height: auto;
                padding: 0;
                border: 0;
                background: transparent;
                display: none;
            }
            .hb-brand,
            .hb-help {
                display: none;
            }
            .hb-main {
                height: 100vh;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                padding: var(--hb-mobile-topbar-height) 0 4.2rem;
                background: #eef1f5;
                border-radius: 0;
                border: 0;
            }
            .hb-search-actions,
            .hb-stats,
            .hb-content-grid {
                margin-inline: 0 !important;
            }
            .hb-main,
            .hb-content-grid,
            .hb-content-grid > div,
            .hb-content-grid > aside,
            .hb-card {
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                box-sizing: border-box !important;
            }
            .hb-content-grid {
                grid-template-columns: 1fr !important;
                overflow-x: hidden !important;
            }
            .hb-main::-webkit-scrollbar {
                width: 0;
                height: 0;
            }
            .hb-card {
                border-radius: 1.22rem;
                border: 1px solid rgba(245, 206, 227, .86);
                background: #ffffff;
                box-shadow: 0 14px 28px rgba(206, 58, 139, .12);
            }
            .hb-monthly,
            .hb-nearest,
            .hb-nearest-grid,
            .hb-content-grid,
            .hb-content-grid > div,
            .hb-content-grid > aside {
                background: #eef1f5 !important;
                background-image: none !important;
            }
            .hb-learn-home {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 70;
                display: block;
                margin: 0;
            }
            .hb-learn-hero {
                border-radius: 0 0 1.45rem 1.45rem;
                background:
                    radial-gradient(120% 120% at 0% 0%, rgba(255,255,255,.38) 0%, rgba(255,255,255,0) 44%),
                    radial-gradient(120% 120% at 100% 0%, rgba(255,255,255,.28) 0%, rgba(255,255,255,0) 46%),
                    linear-gradient(155deg, #ffd1e4 0%, #ff9dc8 44%, #f27eb5 100%);
                box-shadow: 0 14px 28px rgba(209, 88, 152, .2);
                padding: .8rem .78rem .9rem;
                color: #fff;
                position: relative;
                overflow: hidden;
            }
            .hb-learn-hero::after {
                content: "";
                position: absolute;
                right: -1.2rem;
                bottom: -1.6rem;
                width: 7rem;
                height: 7rem;
                border-radius: 999px;
                background: rgba(255,255,255,.12);
                filter: blur(1px);
                pointer-events: none;
            }
            .hb-learn-head { display: flex; justify-content: flex-start; align-items: center; gap: .7rem; }
            .hb-learn-user { display: flex; align-items: center; gap: .72rem; }
            .hb-learn-user img {
                width: 3rem;
                height: 3rem;
                border-radius: 999px;
                border: 2px solid rgba(255,255,255,.72);
                object-fit: cover;
                box-shadow: 0 12px 24px rgba(190, 24, 93, .22), 0 0 0 6px rgba(255,255,255,.2), inset 0 1px 0 rgba(255,255,255,.5);
                background: linear-gradient(180deg, rgba(255,255,255,.44), rgba(255,255,255,.18));
            }
            .hb-learn-user strong {
                display: block;
                font-size: 1.06rem;
                line-height: 1.04;
                letter-spacing: -.01em;
                font-weight: 700;
                text-shadow: 0 1px 0 rgba(255,255,255,.22);
            }
            .hb-learn-user span {
                display: block;
                font-size: .69rem;
                font-weight: 500;
                opacity: .96;
                letter-spacing: .01em;
                color: rgba(255,255,255,.94);
            }
            .hb-learn-hero .siria-topbar-icon-button { z-index: 2; }
            .hb-learn-stats {
                margin-top: .56rem;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .48rem;
            }
            .hb-learn-stat {
                position: relative;
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: .2rem;
                align-items: center;
                min-height: 4rem;
                border-radius: 1.18rem;
                padding: .56rem .66rem;
                text-decoration: none;
                color: #0f172a;
                border: 1px solid rgba(243, 224, 235, .95);
                background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(250,244,248,.9));
                box-shadow: 0 8px 16px rgba(30, 41, 59, .08), inset 0 1px 0 rgba(255,255,255,.82);
                backdrop-filter: blur(16px) saturate(125%);
                -webkit-backdrop-filter: blur(16px) saturate(125%);
                overflow: hidden;
            }
            .hb-learn-stat::before {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(160deg, rgba(255,255,255,.32), rgba(255,255,255,.12));
                pointer-events: none;
            }
            .hb-learn-stat .hb-learn-stat-icon {
                position: absolute;
                right: .66rem;
                top: 50%;
                transform: translateY(-50%);
                width: 2.36rem;
                height: 2.36rem;
                opacity: .48;
                pointer-events: none;
                z-index: 0;
            }
            .hb-learn-stat > * {
                position: relative;
                z-index: 1;
            }
            .hb-learn-stat-icon i {
                font-size: 1.58rem;
                line-height: 1;
            }
            .hb-learn-stat h3 {
                margin: 0;
                font-size: .63rem;
                line-height: 1.15;
                font-weight: 500;
                letter-spacing: 0;
                color: #374151;
                text-transform: none;
            }
            .hb-learn-stat-value {
                margin-top: .06rem;
                display: flex;
                align-items: baseline;
                gap: .16rem;
            }
            .hb-learn-stat-value strong {
                font-size: 1.86rem;
                line-height: .9;
                font-weight: 600;
                letter-spacing: -.02em;
                color: #0b1324;
            }
            .hb-learn-stat-value span {
                font-size: .8rem;
                font-weight: 500;
                color: #1f2937;
            }
            .hb-learn-stat.hb-stat-pink { background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(253,248,251,.9)); }
            .hb-learn-stat.hb-stat-purple { background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(251,247,253,.9)); }
            .hb-learn-stat.hb-stat-orange { background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(253,249,246,.9)); }
            .hb-learn-stat.hb-stat-green { background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(246,252,250,.9)); }
            .hb-learn-stat.hb-stat-pink .hb-learn-stat-icon { color: #d085ae; }
            .hb-learn-stat.hb-stat-purple .hb-learn-stat-icon { color: #a58acb; }
            .hb-learn-stat.hb-stat-orange .hb-learn-stat-icon { color: #cf9a82; }
            .hb-learn-stat.hb-stat-green .hb-learn-stat-icon { color: #82b7a6; }
            .hb-learn-stat:hover,
            .hb-learn-stat:focus,
            .hb-learn-stat:focus-visible,
            .hb-learn-stat:active {
                transform: none !important;
                text-decoration: none !important;
                color: #0f172a !important;
                border-color: rgba(255, 255, 255, .44) !important;
                box-shadow: 0 10px 22px rgba(15, 23, 42, .1), inset 0 1px 0 rgba(255,255,255,.65) !important;
                filter: none !important;
            }
            .hb-learn-filter {
                width: 2.2rem;
                height: 2.2rem;
                border: 1px solid rgba(255,255,255,.28);
                border-radius: .7rem;
                background: rgba(255,255,255,.22);
                color: #fff;
                box-shadow: inset 0 1px 0 rgba(255,255,255,.22);
            }
            .hb-topbar {
                display: flex;
                gap: .78rem;
                margin-bottom: .9rem;
                padding: .88rem;
                border-radius: 1.1rem;
                background: #fff;
                border: 1px solid #e8edf5;
                box-shadow: 0 10px 24px rgba(15, 23, 42, .06);
            }
            .hb-topbar,
            .hb-search-actions {
                display: none;
            }
            .hb-title h1 { font-size: 2.05rem; line-height: 1.04; letter-spacing: -.01em; }
            .hb-title p { margin-top: .3rem; font-size: 1.02rem; line-height: 1.45; font-weight: 700; }
            .hb-pill { min-height: 2.4rem; border-radius: .78rem; padding: 0 .86rem; font-size: .92rem; }
            .hb-bell { width: 2.4rem; height: 2.4rem; }
            .hb-avatar { width: 6.1rem; min-height: 2.4rem; }
            .hb-avatar img { width: 2rem; height: 2rem; }
            .hb-search-card, .hb-reminder { display: block; }
            .hb-quick { display: none; }
            .hb-top-actions, .hb-search-card button { margin-top: .6rem; }
            .hb-quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hb-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .46rem; margin-top: .52rem; }
            .hb-stats { display: none; }
            .hb-search-card { padding: .82rem; border-radius: 1rem; }
            .hb-search-card label { min-height: 2.85rem; border-radius: .84rem; padding: 0 .86rem; }
            .hb-search-card input { font-size: 1.06rem; }
            .hb-search-card button { height: 2.7rem; border-radius: .82rem; padding: 0 1.08rem; font-size: .98rem; }
            .hb-stat {
                position: relative;
                grid-template-columns: 2.95rem 1fr;
                gap: .5rem;
                min-height: 4.7rem;
                border-radius: .82rem;
                padding: .64rem .58rem;
                border: 1px solid rgba(255,255,255,.75);
                box-shadow: 0 10px 18px rgba(15, 23, 42, .08);
            }
            .hb-stat::before {
                content: "";
                position: absolute;
                inset: 0 auto 0 0;
                width: .14rem;
                border-radius: .82rem 0 0 .82rem;
                background: rgba(255,255,255,.72);
            }
            .hb-stat:first-child {
                border: 1.5px solid #ff4aa5 !important;
                box-shadow: 0 14px 26px rgba(236, 22, 134, .16);
            }
            .hb-stat-icon {
                position: relative;
                width: 2.56rem;
                height: 2.56rem;
                border-radius: 0;
                background: transparent !important;
                box-shadow: none;
            }
            .hb-stat-icon::before {
                content: "";
                position: absolute;
                inset: .22rem;
                border-radius: 999px;
                background: currentColor;
                opacity: .12;
            }
            .hb-stat-icon .hb-icon {
                position: relative;
                z-index: 1;
                width: 1.26rem;
                height: 1.26rem;
            }
            .hb-stat-icon .hb-icon svg {
                stroke-width: 2.05;
            }
            .hb-stat-pink .hb-stat-icon { color: #ed1887; }
            .hb-stat-purple .hb-stat-icon { color: #8b5cf6; }
            .hb-stat-orange .hb-stat-icon { color: #fb7b22; }
            .hb-stat-green .hb-stat-icon { color: #16b989; }
            .hb-stat h3 { font-size: .68rem; line-height: 1.24; }
            .hb-stat-value { gap: .2rem; margin-top: .12rem; }
            .hb-stat-value strong { font-size: 1.58rem; }
            .hb-stat-value span { font-size: .6rem; font-weight: 900; letter-spacing: .01em; }
            .hb-stat-note { margin-top: .22rem; font-size: .52rem; letter-spacing: .01em; opacity: .95; }
            .hb-panel-title {
                font-size: 1.28rem;
                color: #ec1686;
                letter-spacing: -.01em;
            }
            .hb-content-grid {
                gap: .5rem;
                margin-top: 0;
                max-height: none;
                overflow: visible;
                padding-top: .5rem;
                padding-bottom: .6rem;
            }
            .hb-content-grid > div,
            .hb-content-grid > aside {
                min-height: auto;
                display: block;
                gap: 0;
                overflow: visible;
            }
            .hb-panel {
                flex: 0 0 auto;
                min-height: auto;
                padding: .6rem;
                border-radius: 1.22rem;
                border: 1px solid #f1dbe8;
                background: #ffffff;
                box-shadow: 0 14px 28px rgba(201, 66, 142, .1);
            }
            .hb-subtitle,
            .hb-section-title { font-size: .84rem; }
            .hb-mini-search {
                min-height: 1.86rem;
                border-radius: .62rem;
                padding: 0 .56rem;
                border-color: #e7edf6;
                background: #f8fafc;
            }
            .hb-mini-search input { font-size: .68rem; }
            .hb-select-btn {
                min-height: 1.86rem;
                border-radius: .62rem;
                border-color: #e7edf6;
                background: #f8fafc;
                font-size: .68rem;
            }
            .hb-table-box {
                border-radius: 1rem;
                border: 1px solid #f2dde9;
                background: linear-gradient(180deg, #fff, #fff8fc);
            }

            .hb-table-tools { width: 100%; flex-direction: column; align-items: stretch; }
            .hb-mini-search { min-width: 0; }
            .hb-table-box { overflow-x: auto; }
            .hb-reminder img { margin-bottom: .6rem; }
            .hb-mobile-bottom-nav {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 80;
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: .02rem;
                border: 0;
                border-radius: 0;
                background: rgba(255,255,255,.9);
                backdrop-filter: blur(12px);
                box-shadow: none;
                padding: .24rem .28rem .38rem;
            }
            .hb-mobile-bottom-link {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: .1rem;
                min-height: 2.24rem;
                border: 0;
                border-radius: .58rem;
                text-decoration: none;
                color: #9ca8b7;
                font-size: .56rem;
                font-weight: 500;
                line-height: 1;
                position: relative;
                border: 0 !important;
                box-shadow: none !important;
                outline: none !important;
            }
            .hb-mobile-bottom-link:hover,
            .hb-mobile-bottom-link:focus,
            .hb-mobile-bottom-link:active,
            .hb-mobile-bottom-btn:hover,
            .hb-mobile-bottom-btn:focus,
            .hb-mobile-bottom-btn:active {
                background: transparent;
                color: inherit;
                outline: none;
                box-shadow: none;
                border: 0 !important;
            }
            .hb-mobile-bottom-link,
            .hb-mobile-bottom-btn {
                -webkit-tap-highlight-color: transparent;
                outline: none !important;
                border: 0 !important;
                box-shadow: none !important;
            }
            .hb-mobile-bottom-link.is-active,
            .hb-mobile-bottom-btn.is-open {
                color: #ec1686 !important;
                background: rgba(236, 22, 134, .08);
            }
            .hb-mobile-bottom-nav.is-menu-open .hb-mobile-bottom-link.is-active {
                color: #b6bcc7;
            }
            .hb-mobile-bottom-nav.is-menu-open .hb-mobile-bottom-link.is-active .hb-mobile-bottom-icon {
                opacity: .62;
            }
            
            .hb-mobile-bottom-icon {
                font-size: 1rem;
                line-height: 1;
                opacity: .62;
            }
            .hb-mobile-bottom-link.is-active .hb-mobile-bottom-icon,
            .hb-mobile-bottom-btn.is-open .hb-mobile-bottom-icon { opacity: 1; }
            .hb-mobile-bottom-icon::before { font-family: "Font Awesome 6 Free"; font-weight: 900; }
            .hb-mobile-bottom-icon.is-home::before { content: "\f015"; }
            .hb-mobile-bottom-icon.is-patients::before { content: "\f0c0"; }
            .hb-mobile-bottom-icon.is-anc::before { content: "\f0f1"; }
            .hb-mobile-bottom-icon.is-schedule::before { content: "\f073"; font-weight: 400; }
            .hb-mobile-bottom-icon.is-menu::before { content: "\f0c9"; }
            .hb-mobile-bottom-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: .16rem;
                min-height: 2.62rem;
                border: 0;
                border-radius: .72rem;
                background: transparent;
                color: #b6bcc7;
                font-size: .63rem;
                font-weight: 500;
                line-height: 1;
                cursor: pointer;
                position: relative;
            }
            .hb-mobile-bottom-btn.is-open {
                color: #ec1686;
            }
            .hb-mobile-menu-modal[hidden] { display: none; }
            .hb-mobile-notification-modal[hidden] { display: none; }
            .hb-mobile-notification-modal {
                position: fixed;
                inset: 0;
                z-index: 96;
            }
            .hb-mobile-notification-backdrop {
                position: absolute;
                inset: 0;
                background: rgba(15, 23, 42, .4);
            }
            .hb-mobile-notification-sheet {
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                width: min(22rem, 88vw);
                border-left: 1px solid #eceff6;
                background: #fff;
                box-shadow: -18px 0 42px rgba(15, 23, 42, .2);
                padding: .8rem .62rem;
                overflow-y: auto;
            }
            .hb-mobile-notification-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .52rem;
                border-bottom: 1px solid #eef2f7;
                padding: .08rem .1rem .56rem;
            }
            .hb-mobile-notification-head strong {
                color: #152034;
                font-size: .86rem;
                font-weight: 900;
            }
            .hb-mobile-notification-close {
                width: 1.86rem;
                height: 1.86rem;
                border: 1px solid #e7edf6;
                border-radius: .62rem;
                background: #fff;
                color: #64748b;
                font-size: 1rem;
                line-height: 1;
                font-weight: 900;
            }
            .hb-mobile-notification-list {
                display: grid;
                gap: .42rem;
                padding-top: .58rem;
            }
            .hb-mobile-menu-modal {
                position: fixed;
                inset: 0;
                z-index: 95;
            }
            .hb-mobile-menu-backdrop {
                position: absolute;
                inset: 0 0 4.2rem 0;
                background: rgba(15, 23, 42, .42);
            }
            .hb-mobile-menu-sheet {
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
            .hb-mobile-menu-sheet::before {
                content: "";
                display: block;
                width: 2.4rem;
                height: .28rem;
                margin: 0 auto .62rem;
                border-radius: 999px;
                background: #d8e0ec;
            }
            .hb-mobile-menu-sheet h3 {
                margin: 0 .14rem .68rem;
                color: #172033;
                font-size: 1.08rem;
                font-weight: 900;
                letter-spacing: -.01em;
            }
            .hb-mobile-menu-list {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: .52rem .3rem;
            }
            .hb-mobile-menu-item {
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
            .hb-mobile-menu-item-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.82rem;
                height: 2.82rem;
                border-radius: .9rem;
                color: #fff;
                flex: 0 0 2.82rem;
                box-shadow: 0 10px 20px rgba(236, 22, 134, .26);
            }
            .hb-mobile-menu-item-icon.is-green { background: linear-gradient(135deg, #16a34a, #22c55e); }
            .hb-mobile-menu-item-icon.is-blue { background: linear-gradient(135deg, #2563eb, #3b82f6); }
            .hb-mobile-menu-item-icon.is-orange { background: linear-gradient(135deg, #ea580c, #f59e0b); }
            .hb-mobile-menu-item-icon.is-purple { background: linear-gradient(135deg, #7c3aed, #a855f7); }
            .hb-mobile-menu-item-icon.is-indigo { background: linear-gradient(135deg, #4f46e5, #6366f1); }
            .hb-mobile-menu-item-icon.is-pink { background: linear-gradient(135deg, #db2777, #f472b6); }
            .hb-mobile-menu-item-icon.is-teal { background: linear-gradient(135deg, #0f766e, #14b8a6); }
            .hb-mobile-menu-item-icon.is-amber { background: linear-gradient(135deg, #d97706, #f59e0b); }
            .hb-mobile-menu-item-icon.is-cyan { background: linear-gradient(135deg, #0891b2, #06b6d4); }
            .hb-mobile-menu-item-icon.is-violet { background: linear-gradient(135deg, #6d28d9, #8b5cf6); }
            .hb-mobile-menu-item-icon.is-slate { background: linear-gradient(135deg, #475569, #64748b); }
            .hb-mobile-menu-item-icon .hb-icon {
                width: 1.34rem;
                height: 1.34rem;
            }
            .hb-mobile-menu-item-label {
                line-height: 1.12;
                letter-spacing: 0;
            }
            .hb-mobile-menu-item.is-active {
                color: #ec1686;
            }
            .hb-mobile-menu-list form {
                margin: 0;
            }
            .hb-mobile-menu-item-button {
                width: 100%;
                border: 0;
                appearance: none;
                cursor: pointer;
            }

            .hb-dashboard a,
            .hb-dashboard button,
            .hb-pill,
            .hb-bell,
            .hb-avatar,
            .hb-mobile-bottom-btn,
            .hb-search-card label,
            .hb-mini-search,
            .hb-monthly-card,
            .hb-profile-action,
            .hb-learn-stat,
            .hb-schedule-row,
            .hb-link-btn,
            .hb-filter-chip,
            .hb-mobile-bottom-link {
                transition: none !important;
                transform: none !important;
            }
            .hb-dashboard a:hover,
            .hb-dashboard button:hover,
            .hb-pill:hover,
            .hb-bell:hover,
            .hb-avatar:hover,
            .hb-mobile-bottom-btn:hover,
            .hb-search-card label:hover,
            .hb-mini-search:hover,
            .hb-monthly-card:hover,
            .hb-profile-action:hover,
            .hb-learn-stat:hover,
            .hb-schedule-row:hover,
            .hb-link-btn:hover,
            .hb-filter-chip:hover,
            .hb-mobile-bottom-link:hover {
                transform: none !important;
            }
            .hb-dashboard a:hover,
            .hb-dashboard a:focus,
            .hb-dashboard a:focus-visible,
            .hb-dashboard a:active,
            .hb-dashboard button:hover,
            .hb-dashboard button:focus,
            .hb-dashboard button:focus-visible,
            .hb-dashboard button:active {
                border-color: transparent !important;
                box-shadow: none !important;
                filter: none !important;
                outline: none !important;
            }
            .hb-learn-stat:hover,
            .hb-learn-stat:focus,
            .hb-learn-stat:focus-visible,
            .hb-learn-stat:active,
            .hb-schedule-row:hover,
            .hb-schedule-row:focus,
            .hb-schedule-row:focus-visible,
            .hb-schedule-row:active {
                color: inherit !important;
                border-color: inherit !important;
                box-shadow: inherit !important;
                background: inherit !important;
            }

            /* Final mobile visual lock: closer to provided reference */
            :root { --hb-mobile-topbar-height: 14.6rem !important; }
            .hb-learn-home { margin: 0 -.62rem .52rem !important; }
            .hb-learn-hero {
                border-radius: 0 0 2.9rem 2.9rem !important;
                padding: .66rem 1.04rem .28rem !important;
                background:
                    radial-gradient(120% 120% at 0% 0%, rgba(255,255,255,.34) 0%, rgba(255,255,255,0) 48%),
                    radial-gradient(120% 120% at 100% 0%, rgba(255,255,255,.22) 0%, rgba(255,255,255,0) 50%),
                    linear-gradient(158deg, #ff7db9 0%, #ff2f85 48%, #ff145f 100%) !important;
                box-shadow: 0 10px 18px rgba(255, 20, 95, .22) !important;
                overflow: visible !important;
            }
            .hb-learn-head {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: .62rem !important;
            }
            .hb-learn-user {
                gap: .68rem !important;
                max-width: 74% !important;
            }
            .hb-learn-user > div {
                margin-left: .38rem !important;
                padding: 0 !important;
                border-radius: 0 !important;
                background: transparent !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }
            .hb-learn-user strong {
                font-size: .86rem !important;
                line-height: 1.06 !important;
                font-weight: 700 !important;
                letter-spacing: -.01em !important;
                color: #ffffff !important;
                text-shadow: 0 2px 10px rgba(101, 18, 65, .34) !important;
            }
            .hb-learn-user span {
                margin-top: .12rem !important;
                font-size: .9rem !important;
                line-height: 1.08 !important;
                font-weight: 600 !important;
                opacity: 1 !important;
                color: rgba(255,255,255,.96) !important;
                text-shadow: 0 1px 7px rgba(101, 18, 65, .28) !important;
            }
            .hb-learn-user-name {
                font-size: 1.18rem !important;
                font-weight: 700 !important;
                font-style: normal !important;
                line-height: 1.06 !important;
                color: #fff !important;
            }
            .hb-learn-user-status {
                display: block !important;
                margin-top: .02rem !important;
                font-size: .72rem !important;
                font-weight: 600 !important;
                font-style: normal !important;
                line-height: 1.1 !important;
                color: rgba(255,255,255,.94) !important;
            }
            .hb-learn-profile-actions {
                display: flex;
                align-items: center;
                gap: .34rem;
            }
            .hb-learn-avatar {
                width: 2.92rem;
                height: 2.92rem;
                border-radius: 999px;
                border: 0;
                padding: 0;
                background: transparent;
                box-shadow: 0 10px 20px rgba(120, 27, 85, .28), 0 0 0 2px rgba(255,255,255,.24);
                object-fit: cover;
            }
            .hb-learn-notification {
                position: relative;
                z-index: 2;
            }
            .hb-learn-stats {
                margin-top: .34rem !important;
                gap: 0 !important;
                transform: translateY(.42rem) !important;
                position: relative !important;
                z-index: 4 !important;
                justify-items: center !important;
            }
            .hb-learn-stat {
                margin: -.08rem !important;
            }
            .hb-learn-stat {
                width: calc(100% - 1.08rem) !important;
                min-height: 4.6rem !important;
                border-radius: 1.08rem !important;
                padding: .7rem .62rem !important;
                border: 0 !important;
                background:
                    linear-gradient(140deg, rgba(255,255,255,.3), rgba(255,255,255,.12)) !important;
                box-shadow:
                    0 16px 30px rgba(17, 24, 39, .16),
                    inset 0 1px 0 rgba(255,255,255,.22) !important;
                backdrop-filter: blur(24px) saturate(145%) !important;
                -webkit-backdrop-filter: blur(24px) saturate(145%) !important;
            }
            .hb-learn-stat:nth-child(3),
            .hb-learn-stat:nth-child(4) {
                transform: translateY(.72rem) !important;
            }
            .hb-learn-stat::before { opacity: .7 !important; }
            .hb-learn-stat .hb-learn-stat-icon {
                width: 6rem !important;
                height: 6rem !important;
                right: -1.46rem !important;
                top: auto !important;
                bottom: -1.62rem !important;
                transform: none !important;
                opacity: .52 !important;
            }
            .hb-learn-stat-icon i {
                font-size: 4.24rem !important;
                color: rgba(255,255,255,.72) !important;
            }
            .hb-learn-stat h3 {
                font-size: .8rem !important;
                font-weight: 500 !important;
                color: #ffffff !important;
                text-transform: none !important;
            }
            .hb-learn-stat-value strong {
                font-size: 2.32rem !important;
                font-weight: 600 !important;
                line-height: .88 !important;
                color: #ffffff !important;
            }
            .hb-learn-stat-value span {
                font-size: .9rem !important;
                font-weight: 500 !important;
                color: rgba(255,255,255,.98) !important;
            }
            .hb-learn-stat.hb-stat-pink .hb-learn-stat-icon,
            .hb-learn-stat.hb-stat-purple .hb-learn-stat-icon,
            .hb-learn-stat.hb-stat-orange .hb-learn-stat-icon,
            .hb-learn-stat.hb-stat-green .hb-learn-stat-icon { color: rgba(255,255,255,.72) !important; }

            .hb-panel-title,
            .hb-section-title {
                font-size: 2.3rem !important;
                line-height: 1.2 !important;
                font-weight: 600 !important;
                letter-spacing: -.02em !important;
                color: #111827 !important;
            }
            .hb-monitor .hb-panel-title,
            .hb-monitor .hb-section-title {
                font-size: .98rem !important;
                line-height: 1.2 !important;
                font-weight: 800 !important;
                letter-spacing: -.01em !important;
                color: #111827 !important;
            }
            .hb-panel-head { align-items: flex-start !important; }
            .hb-subtitle,
            .hb-section-title { font-size: .98rem !important; font-weight: 800 !important; color: #111827 !important; }
            .hb-mini-search {
                min-height: 1.66rem !important;
                border-radius: .76rem !important;
                background: #fff !important;
            }
            .hb-mini-search input { font-size: .82rem !important; }
            .hb-filter-chips {
                display: flex;
                align-items: center;
                gap: .38rem;
                overflow-x: auto;
                margin: .62rem 0;
                padding-bottom: .1rem;
            }
            .hb-filter-chip {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                white-space: nowrap;
                min-height: 1.28rem;
                padding: 0 .52rem;
                border-radius: 999px;
                border: 1px solid #e5bfd3;
                color: #4b5563;
                background: #fff;
                font-size: .82rem;
                font-weight: 600;
            }
            .hb-filter-chip.is-active {
                border-color: #d75298;
                background: linear-gradient(180deg, #ea5ca2, #d73f8e);
                color: #fff;
            }
            .hb-table-box { display: none !important; }
            .hb-schedule {
                margin-top: .2rem !important;
                border-radius: .88rem !important;
                border: 1px solid #ebd0de !important;
                background: #fffafc !important;
            }
            .hb-schedule-head h3 { font-size: 1.16rem !important; font-weight: 600 !important; }
            .hb-link-btn { color: #c03279 !important; font-size: .82rem !important; font-weight: 600 !important; }
            .hb-schedule-row {
                min-height: 1.8rem !important;
                border-radius: .74rem !important;
                border: 1px solid #f3d9e6 !important;
                background: #fff !important;
                font-size: .84rem !important;
            }
            .hb-schedule-row span:last-child {
                border-radius: 999px;
                padding: .14rem .42rem;
                background: #ffe8a8;
                color: #8f6c11;
                font-size: .72rem;
                font-weight: 600;
            }
            .hb-monthly { margin-top: .6rem !important; padding: .56rem 0 !important; }
            .hb-service-schedule { margin-top: .6rem !important; }
            .hb-service-schedule,
            .hb-monthly,
            .hb-nearest,
            .hb-monitor {
                margin-left: .6rem !important;
                margin-right: .6rem !important;
                width: calc(100% - 1.2rem) !important;
                max-width: calc(100vw - 1.2rem) !important;
            }
            .hb-service-schedule {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .hb-service-schedule-title,
            .hb-section-title { font-size: .98rem !important; font-weight: 800 !important; color: #111827 !important; }
            .hb-service-schedule-head {
                padding: 0 .6rem !important;
            }
            .hb-service-schedule-view-all { font-size: .72rem; }
            .hb-service-schedule-more {
                width: 3.2rem;
                right: 0 !important;
                top: -.16rem !important;
                font-size: .62rem;
            }
            .hb-service-schedule-list {
                gap: .5rem;
                padding: .22rem .6rem .22rem !important;
                scroll-padding-inline: .6rem !important;
            }
            .hb-service-schedule-item { flex: 0 0 4rem; }
            .hb-service-schedule-avatar { width: 2.9rem; height: 2.9rem; }
            .hb-service-schedule-name { font-size: .7rem; }
            .hb-monthly-head { padding: 0 .6rem 0 .6rem !important; }
            .hb-monthly-grid { gap: .4rem !important; padding: .34rem 0 .24rem !important; scroll-padding-inline: 0 !important; }
            .hb-monthly-card {
                min-height: 0 !important;
                border-radius: 0 !important;
                padding: .12rem 0 !important;
                flex-basis: auto !important;
            }
            .hb-monthly-copy { width: 4.42rem !important; height: 4.42rem !important; }
            .hb-monthly-label { font-size: .72rem !important; font-weight: 700 !important; }
            .hb-monthly-value { font-size: 1.78rem !important; font-weight: 800 !important; }
            .hb-monthly-ghost { font-size: 1.86rem !important; opacity: .16 !important; }
            .hb-operational-card {
                min-width: 0 !important;
                border-radius: .9rem !important;
                border: 0 !important;
                padding: .58rem .58rem !important;
                background: #ffffff !important;
                box-shadow: 0 8px 18px rgba(236,22,134,.10), 0 2px 6px rgba(15,23,42,.05) !important;
            }
            .hb-operational-label { font-size: .74rem !important; }
            .hb-operational-icon {
                width: 1.36rem !important;
                height: 1.36rem !important;
                font-size: .66rem !important;
            }
            .hb-operational-switch {
                height: 1.95rem !important;
            }
            .hb-operational-knob {
                height: 1.74rem !important;
                font-size: .63rem !important;
                top: .1rem !important;
            }
            .hb-operational-switch.is-off .hb-operational-knob {
                transform: translateX(calc(-100% + .22rem)) !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] {
                display: grid !important;
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                align-items: stretch !important;
                gap: .34rem !important;
                overflow: visible !important;
                padding: .34rem .6rem .24rem !important;
                scroll-snap-type: none !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] .hb-operational-card {
                width: 100% !important;
                min-width: 0 !important;
                padding: .46rem .38rem !important;
                scroll-snap-align: none !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] .hb-operational-title {
                gap: .2rem !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] .hb-operational-label {
                font-size: .66rem !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] .hb-operational-icon {
                width: 1.06rem !important;
                height: 1.06rem !important;
                font-size: .55rem !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] .hb-operational-switch {
                height: 1.66rem !important;
            }
            .hb-monthly-grid[data-hb-operational-summary] .hb-operational-knob {
                height: 1.44rem !important;
                font-size: .56rem !important;
            }
            .hb-nearest { margin-top: .6rem !important; margin-inline: 0 !important; padding: .6rem 0 !important; background: #fff !important; }
            .hb-nearest-head { padding: 0 .6rem !important; }
            .hb-nearest-grid { gap: .52rem !important; padding: 1rem .6rem .42rem !important; scroll-padding-inline: .6rem !important; }
            .hb-nearest-card { border-radius: 1rem !important; padding: 1.8rem .66rem .62rem !important; flex-basis: min(15.6rem, 82vw) !important; margin-top: 1.26rem !important; }
            .hb-nearest-avatar { width: 3.6rem !important; height: 3.6rem !important; top: -1rem !important; left: .74rem !important; }
            .hb-nearest-card h4 { font-size: .86rem !important; }
            .hb-nearest-time { font-size: .7rem !important; }
            .hb-nearest-meta span { font-size: .66rem !important; }

            /* Flat mobile background palette: canvas + white cards only */
            .hb-service-schedule,
            .hb-monthly,
            .hb-nearest,
            .hb-monthly-grid,
            .hb-nearest-grid {
                background: #eef1f5 !important;
                background-image: none !important;
            }
            .hb-service-schedule-view-all,
            .hb-nearest .hb-service-schedule-view-all,
            .hb-monthly-total {
                background: #ffffff !important;
                background-image: none !important;
                border-color: #d9dee7 !important;
                box-shadow: none !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                color: #1f2937 !important;
            }
            .hb-service-schedule-more {
                background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,245,252,.94) 42%, rgba(255,245,252,1) 100%) !important;
                color: #475569 !important;
            }
            .hb-monthly-card:not(:last-child)::after {
                background: #d2d8e2 !important;
            }
            .hb-monthly-copy,
            .hb-nearest-card {
                background: #ffffff !important;
                background-image: none !important;
                box-shadow: none !important;
                border-color: #d9dee7 !important;
            }
            .hb-monitor-head { padding-bottom: .28rem !important; }
            .hb-monitor select { height: 1.52rem !important; font-size: .68rem !important; }
            .hb-chart-title { font-size: .66rem !important; margin: .28rem 0 .14rem !important; }
            .hb-unit { font-size: .56rem !important; padding: .16rem .4rem !important; }
            .hb-legend { font-size: .58rem !important; gap: .5rem !important; }
            .hb-chart-wrap { height: 5.6rem !important; }
            .hb-monitor { margin-top: .6rem !important; }
            .hb-risk-card, .hb-reminder { display: none !important; }
            .hb-panel {
                border-radius: 1.22rem !important;
                border: 1px solid #e7dbe4 !important;
                background: transparent !important;
                box-shadow: none !important;
            }
            .hb-content-grid {
                margin-top: .18rem !important;
            }
            .hb-learn-home a,
            .hb-learn-home a:hover,
            .hb-learn-home a:focus,
            .hb-learn-home a:focus-visible,
            .hb-learn-home a:active {
                border-color: transparent !important;
                box-shadow:
                    0 16px 30px rgba(17, 24, 39, .16),
                    inset 0 1px 0 rgba(255,255,255,.22) !important;
                background: linear-gradient(140deg, rgba(255,255,255,.3), rgba(255,255,255,.12)) !important;
                color: #0f172a !important;
                filter: none !important;
                outline: none !important;
            }
            .hb-learn-stat,
            .hb-learn-stat:hover,
            .hb-learn-stat:focus,
            .hb-learn-stat:focus-visible,
            .hb-learn-stat:active {
                transform: none !important;
            }
            .hb-learn-stat:nth-child(3),
            .hb-learn-stat:nth-child(4),
            .hb-learn-stat:nth-child(3):hover,
            .hb-learn-stat:nth-child(4):hover,
            .hb-learn-stat:nth-child(3):focus,
            .hb-learn-stat:nth-child(4):focus,
            .hb-learn-stat:nth-child(3):focus-visible,
            .hb-learn-stat:nth-child(4):focus-visible,
            .hb-learn-stat:nth-child(3):active,
            .hb-learn-stat:nth-child(4):active {
                transform: translateY(1rem) !important;
            }
            .hb-learn-home .hb-learn-stat::before {
                opacity: .7 !important;
            }
            .hb-content-grid a,
            .hb-content-grid a:hover,
            .hb-content-grid a:focus,
            .hb-content-grid a:focus-visible,
            .hb-content-grid a:active,
            .hb-content-grid button,
            .hb-content-grid button:hover,
            .hb-content-grid button:focus,
            .hb-content-grid button:focus-visible,
            .hb-content-grid button:active {
                transform: none !important;
                border-color: inherit !important;
                box-shadow: none !important;
                background: inherit !important;
                color: inherit !important;
                filter: none !important;
                outline: none !important;
            }
        }
        @media (min-width: 821px) {
            .hb-mobile-bottom-nav {
                display: none;
            }
        }
    </style>

    <div class="hb-dashboard">
        <div class="hb-shell">
            <aside class="hb-sidebar">
                <div class="hb-brand">
                    <div class="hb-brand-mark"><img src="{{ asset('assets/img/logo.png') }}" alt="Logo Halo Bidan"></div>
                    <div>
                        <p class="hb-brand-name">Halo Bidan</p>
                        <span class="hb-online">Online</span>
                    </div>
                </div>

                <nav class="hb-nav" aria-label="Menu bidan">
                    @foreach ($sidebarItems as $item)
                        <a href="{{ $item['href'] }}" class="hb-nav-link {{ ($item['active'] ?? false) ? 'is-active' : '' }}">
                            <span class="hb-icon">{!! $icons[$item['icon']] !!}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="hb-help">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Halo Bidan">
                    <div>
                        <strong>Butuh bantuan?</strong>
                        <span>Hubungi support kami</span>
                        <a href="{{ route('staff.settings.profile') }}">Hubungi Sekarang</a>
                    </div>
                </div>
            </aside>

            <main class="hb-main">
                <section class="hb-learn-home">
                    <div class="hb-learn-hero hb-shared-mobile-topbar">
                        <div class="hb-learn-head">
                            <div class="hb-learn-user">
                                <div>
                                    <strong class="hb-shared-topbar-kicker">Halo Bidan</strong>
                                    <span><b class="hb-learn-user-name hb-shared-topbar-title">{{ $user->name }}</b><br><i class="hb-learn-user-status hb-shared-topbar-desc">Siap melayani hari ini?</i></span>
                                </div>
                            </div>
                            <div class="hb-learn-profile-actions">
                                <details class="siria-topbar-notification hb-learn-notification" data-siria-menu>
                                    <summary class="siria-topbar-icon-button {{ $notificationTotal > 0 ? 'has-unread' : '' }}" aria-label="Notifikasi" data-hb-mobile-notif-open data-hb-notif-bell data-notif-bell>
                                        <span class="hb-icon">{!! $icons['bell'] !!}</span>
                                        <span class="siria-topbar-notification-count" data-hb-notif-total>{{ $notificationTotal }}</span>
                                    </summary>
                                </details>
                                <img src="{{ $bidanAvatarUrl }}" alt="Profil bidan" class="hb-learn-avatar">
                            </div>
                        </div>
                        <div class="hb-learn-stats" data-hb-stat-cards-mobile>
                            @foreach ($statCards as $stat)
                                <a href="{{ $stat['href'] }}" class="hb-learn-stat hb-stat-{{ $stat['tone'] }}" aria-label="Buka {{ $stat['label'] }}">
                                    <div class="hb-learn-stat-icon">
                                        @if (!empty($stat['fa']))
                                            <i class="{{ $stat['fa'] }}" aria-hidden="true"></i>
                                        @else
                                            <span class="hb-icon">{!! $icons[$stat['icon']] !!}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <h3>{{ $stat['label'] }}</h3>
                                        <div class="hb-learn-stat-value"><strong>{{ $stat['value'] }}</strong><span>{{ $stat['unit'] }}</span></div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>
                <header class="hb-topbar">
                    <div class="hb-title">
                        <h1>Selamat Datang, {{ $user->name }}!</h1>
                        <p>Pantau layanan harian, akses data pasien, dan lihat hasil ANC terbaru.</p>
                    </div>
                    <div class="hb-top-actions">
                        <div class="hb-pill"><span class="hb-icon">{!! $icons['calendar'] !!}</span>{{ now()->translatedFormat('l, d F Y') }}</div>
                        <details class="hb-notification" data-dashboard-notification>
                            <summary class="hb-bell {{ $notificationTotal > 0 ? 'has-unread' : '' }}" aria-label="Buka notifikasi" data-hb-notif-bell>
                                <span class="hb-icon">{!! $icons['bell'] !!}</span>
                                <b data-hb-notif-total>{{ $notificationTotal }}</b>
                            </summary>
                            <button type="button" class="hb-notification-overlay" aria-label="Tutup notifikasi" data-hb-notif-close-panel></button>
                            <div class="hb-notification-panel">
                                <div class="hb-notification-head">
                                    <strong>Notifikasi</strong>
                                    <div style="display:flex; align-items:center; gap:.4rem;">
                                        <span>{{ $notificationTotal }} notifikasi</span>
                                        <button type="button" class="hb-notification-close" aria-label="Tutup notifikasi" data-hb-notif-close-panel>&times;</button>
                                    </div>
                                </div>
                                <div class="hb-notification-list" data-hb-notif-list>
                                    @forelse ($activeNotifications as $alert)
                                        <a
                                            href="{{ $alert['href'] }}"
                                            class="siria-topbar-notification-item"
                                            @if (!empty($alert['id']))
                                                data-dashboard-mark-notif-read
                                                data-notif-id="{{ $alert['id'] }}"
                                                data-notif-read-url="{{ route('staff.notifications.read', $alert['id']) }}"
                                            @endif
                                        >
                                            <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                            </span>
                                            <span class="siria-topbar-notification-item-copy">
                                                <strong>{{ $alert['label'] }}</strong>
                                                <small>{{ $alert['desc'] ?? 'Perlu ditinjau hari ini.' }}</small>
                                            </span>
                                        </a>
                                    @empty
                                        <div class="siria-topbar-notification-item is-empty">
                                            <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                            </span>
                                            <span class="siria-topbar-notification-item-copy">
                                                <strong>Belum ada notifikasi baru.</strong>
                                            </span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </details>
                        <details class="hb-profile-menu" data-dashboard-profile>
                            <summary class="hb-avatar" aria-label="Buka menu profil">
                                <img src="{{ $bidanAvatarUrl }}" alt="Profil bidan">
                                <i aria-hidden="true"></i>
                                <span class="hb-profile-arrow" aria-hidden="true"></span>
                            </summary>
                            <div class="hb-profile-panel">
                                <a href="{{ route('staff.settings.profile') }}" class="hb-profile-action">
                                    <span>Pengaturan</span>
                                    <span aria-hidden="true">&gt;</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="hb-profile-action hb-profile-logout">
                                        <span>Log out</span>
                                        <span aria-hidden="true">&gt;</span>
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                </header>

                <section class="hb-search-actions">
                    <form action="{{ route('staff.patients.index') }}" method="GET" class="hb-card hb-search-card">
                        <label>
                            <span class="hb-icon">{!! $icons['search'] !!}</span>
                            <input type="search" name="q" placeholder="Cari nama pasien atau NIK" required>
                        </label>
                        <button type="submit">Cari</button>
                    </form>

                    <div class="hb-card hb-quick">
                        <p class="hb-section-label">Aksi Cepat</p>
                        <div class="hb-quick-grid">
                            <a href="{{ route('staff.patients.create') }}"><span class="hb-icon">{!! $icons['plus'] !!}</span>Tambah Pasien</a>
                            <a href="{{ route('staff.anc.index') }}"><span class="hb-icon">{!! $icons['stethoscope'] !!}</span>Pelayanan</a>
                            <a href="{{ route('reports.index') }}"><span class="hb-icon">{!! $icons['report'] !!}</span>Laporan</a>
                            <a href="{{ route('staff.schedules.index') }}"><span class="hb-icon">{!! $icons['calendar'] !!}</span>Jadwal</a>
                        </div>
                    </div>
                </section>

                <section class="hb-stats" data-hb-stat-cards-desktop>
                    @foreach ($statCards as $stat)
                        <a href="{{ $stat['href'] }}" class="hb-card hb-stat hb-stat-{{ $stat['tone'] }}" aria-label="Buka {{ $stat['label'] }}">
                            <div class="hb-stat-icon"><span class="hb-icon">{!! $icons[$stat['icon']] !!}</span></div>
                            <div>
                                <h3>{{ $stat['label'] }}</h3>
                                <div class="hb-stat-value"><strong>{{ $stat['value'] }}</strong><span>{{ $stat['unit'] }}</span></div>
                                <div class="hb-stat-note"><b>+</b>{{ $stat['note'] }}</div>
                            </div>
                        </a>
                    @endforeach
                </section>

                <div class="hb-content-grid">
                    <div>
                        <section class="hb-card hb-classic-card hb-service-schedule">
                            <div class="hb-service-schedule-head">
                                <h2 class="hb-section-title">Daftar Pasien</h2>
                                <a href="{{ route('staff.patients.index') }}" class="hb-service-schedule-view-all">Lihat semua</a>
                            </div>
                            <div class="hb-service-schedule-track" data-service-schedule-track data-has-more-right="true">
                                <div class="hb-service-schedule-list" data-service-schedule-list data-hb-patient-list aria-label="Daftar jadwal pelayanan">
                                    @forelse ($serviceScheduleAvatars as $person)
                                        <div class="hb-service-schedule-item" role="listitem" aria-label="{{ $person['name'] }}">
                                            <span class="hb-service-schedule-avatar">
                                                <img src="{{ $person['avatar'] }}" alt="{{ $person['name'] }}">
                                            </span>
                                            <span class="hb-service-schedule-name">{{ $person['name'] }}</span>
                                        </div>
                                    @empty
                                        <div class="hb-empty" style="min-height:4.2rem;"><strong>Belum ada pasien terdaftar.</strong></div>
                                    @endforelse
                                </div>
                                <span class="hb-service-schedule-more" data-service-schedule-more>0+
lainnya</span>
                            </div>
                        </section>

                        <section class="hb-card hb-classic-card hb-monthly">
                            <div class="hb-monthly-head">
                                <h2 class="hb-section-title" style="margin: 0;">Operasional Hari Ini</h2>
                                <a href="{{ route('staff.visits.index', ['show' => 'all']) }}" class="hb-monthly-total">Lihat semua</a>
                            </div>
                            <div class="hb-monthly-grid" data-hb-operational-summary>
                                <article class="hb-monthly-card hb-operational-card" data-operational-card>
                                    <div class="hb-operational-head">
                                        <span class="hb-operational-title">
                                            <i class="fa-solid fa-sun hb-operational-icon" aria-hidden="true"></i>
                                            <span class="hb-operational-label">Pagi</span>
                                        </span>
                                    </div>
                                    <button type="button" class="hb-operational-switch" data-operational-toggle aria-pressed="true">
                                        <span class="hb-operational-knob">BUKA</span>
                                    </button>
                                </article>
                                <article class="hb-monthly-card hb-operational-card" data-operational-card>
                                    <div class="hb-operational-head">
                                        <span class="hb-operational-title">
                                            <i class="fa-solid fa-cloud-sun hb-operational-icon" aria-hidden="true"></i>
                                            <span class="hb-operational-label">Siang</span>
                                        </span>
                                    </div>
                                    <button type="button" class="hb-operational-switch is-off" data-operational-toggle aria-pressed="false">
                                        <span class="hb-operational-knob">TUTUP</span>
                                    </button>
                                </article>
                                <article class="hb-monthly-card hb-operational-card" data-operational-card>
                                    <div class="hb-operational-head">
                                        <span class="hb-operational-title">
                                            <i class="fa-solid fa-cloud-moon hb-operational-icon" aria-hidden="true"></i>
                                            <span class="hb-operational-label">Sore</span>
                                        </span>
                                    </div>
                                    <button type="button" class="hb-operational-switch is-off" data-operational-toggle aria-pressed="false">
                                        <span class="hb-operational-knob">TUTUP</span>
                                    </button>
                                </article>
                                <article class="hb-monthly-card hb-operational-card" data-operational-card>
                                    <div class="hb-operational-head">
                                        <span class="hb-operational-title">
                                            <i class="fa-solid fa-moon hb-operational-icon" aria-hidden="true"></i>
                                            <span class="hb-operational-label">Malam</span>
                                        </span>
                                    </div>
                                    <button type="button" class="hb-operational-switch is-off" data-operational-toggle aria-pressed="false">
                                        <span class="hb-operational-knob">TUTUP</span>
                                    </button>
                                </article>
                            </div>
                        </section>

                        <section class="hb-card hb-classic-card hb-nearest">
                            <div class="hb-nearest-head">
                                <h2 class="hb-section-title" style="margin: 0;">Jadwal Kunjungan Terdekat</h2>
                                <a href="{{ route('staff.schedules.index') }}" class="hb-service-schedule-view-all">Lihat semua</a>
                            </div>
                            <div class="hb-nearest-grid" data-hb-nearest-schedules>
                                @forelse ($nearestScheduleCards as $item)
                                    <article class="hb-nearest-card" aria-label="Jadwal {{ $item['name'] }}">
                                        <div class="hb-nearest-person">
                                            <img src="{{ $item['avatar'] }}" alt="{{ $item['name'] }}" class="hb-nearest-avatar">
                                            <h4>{{ $item['name'] }}</h4>
                                        </div>
                                        <p class="hb-nearest-time">Waktu daftar: {{ $item['registered_at'] }}</p>
                                        <div class="hb-nearest-meta">
                                            <span><small>GPA</small><b>{{ $item['gpoa'] }}</b></span>
                                            <span><small>Usia Kehamilan</small><b>{{ $item['gestational_age'] }}</b></span>
                                            <span><small>HPL</small><b>{{ $item['hpl'] }}</b></span>
                                            <span><small>Risiko</small><b>{{ $item['status'] }}</b></span>
                                        </div>
                                    </article>
                                @empty
                                    <div class="hb-empty" style="min-height:4.8rem;"><strong>Belum ada jadwal terdekat.</strong></div>
                                @endforelse
                            </div>
                        </section>

                    </div>

                    <aside>
                        <section class="hb-card hb-classic-card hb-monitor">
                            <div class="hb-monitor-head">
                                <h2 class="hb-section-title">Monitoring Pasien</h2>
                                <a href="{{ route('staff.schedules.index') }}" class="hb-link-btn">Lihat semua</a>
                            </div>
                            <div class="hb-monitor-list">
                                @forelse ($monitorScheduleCards as $item)
                                    <article class="hb-monitor-row">
                                        <img src="{{ $item['avatar'] }}" alt="{{ $item['name'] }}" class="hb-monitor-avatar">
                                        <span class="hb-monitor-row-main">
                                            <strong class="hb-monitor-row-name">{{ $item['name'] }}</strong>
                                            <small class="hb-monitor-row-meta">
                                                {{ $item['date_label'] }}{{ $item['time_label'] !== '-' ? ' / '.$item['time_label'] : '' }}
                                                @php
                                                    $riskClass = str_contains(strtolower((string) $item['risk']), 'tinggi') ? 'is-high' : (str_contains(strtolower((string) $item['risk']), 'sedang') ? 'is-medium' : 'is-normal');
                                                    $statusClass = str_contains(strtolower((string) $item['status']), 'terlambat') ? 'is-late' : (str_contains(strtolower((string) $item['status']), 'besok') ? 'is-tomorrow' : 'is-safe');
                                                @endphp
                                                <span class="hb-monitor-risk {{ $riskClass }}">{{ $item['risk'] }}</span>
                                            </small>
                                        </span>
                                        <span class="hb-monitor-row-side">
                                            <span class="hb-monitor-status {{ $statusClass }}">{{ $item['status'] }}</span>
                                            <span class="hb-monitor-actions">
                                                @if ($item['wa_href'])
                                                    <a href="{{ $item['wa_href'] }}" target="_blank" rel="noopener" class="hb-monitor-action" title="Hubungi"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
                                                @endif
                                                <a href="{{ $item['href'] }}" class="hb-monitor-action" title="Detail"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></a>
                                            </span>
                                        </span>
                                    </article>
                                @empty
                                    <div class="hb-empty" style="min-height:5rem;"><strong>Belum ada jadwal kontrol terdekat.</strong></div>
                                @endforelse
                            </div>
                        </section>

                        <section class="hb-card hb-risk-card">
                            <div class="hb-risk-head">
                                <h2>Pasien Risiko Tinggi</h2>
                                <a class="hb-link-btn" href="{{ route('staff.visits.index', ['kategori_risiko' => 'tinggi']) }}">Lihat semua</a>
                            </div>
                            <div data-hb-high-risk-list>
                            @forelse ($highRiskPatients as $patient)
                                <a href="{{ $patient['detail_href'] }}" class="hb-risk-item" style="{{ ! $loop->first ? 'margin-top:.3rem;' : '' }} text-decoration:none;">
                                    <div class="hb-risk-person">
                                        <div class="hb-initial">{{ strtoupper(substr($patient['name'], 0, 1)) }}</div>
                                        <div>
                                            <p class="hb-risk-name">{{ $patient['name'] }}</p>
                                            <p class="hb-risk-meta">{{ $patient['meta'] }}</p>
                                            <span class="hb-risk {{ $patient['risk_class'] }}">{{ $patient['risk_label'] }}</span>
                                        </div>
                                    </div>
                                    <div class="hb-risk-date">Terakhir ANC<br>{{ $patient['meta'] }}</div>
                                </a>
                            @empty
                                <div class="hb-empty" style="min-height:3.8rem;"><strong>Tidak ada pasien risiko tinggi.</strong></div>
                            @endforelse
                            </div>
                        </section>

                        <section class="hb-card hb-reminder">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Halo Bidan">
                            <div>
                                <h2>Ingat jadwal kunjungan ANC berikutnya</h2>
                                <p>Pastikan setiap ibu hamil mendapatkan pemeriksaan rutin sesuai jadwal.</p>
                            </div>
                            <a href="{{ route('staff.schedules.index') }}" class="hb-primary-btn">Lihat Jadwal</a>
                        </section>
                    </aside>
                </div>

            </main>
        </div>
    </div>
    </section>
    <div data-soft-nav-sync="bottom-nav">
        <x-bidan.mobile-bottom-nav />
    </div>

    <div class="hb-mobile-menu-modal" data-hb-mobile-menu-modal hidden>
        <div class="hb-mobile-menu-backdrop" data-hb-mobile-menu-close></div>
        <div class="hb-mobile-menu-sheet" role="dialog" aria-modal="true" aria-label="Menu utama bidan">
            <h3>Semua Menu</h3>
            <div class="hb-mobile-menu-list">
                @foreach ($sidebarItems as $item)
                    @continue(in_array(($item['label'] ?? ''), ['Halaman Awal', 'Pelayanan', 'Daftar Pasien'], true))
                    <a href="{{ $item['href'] }}" class="hb-mobile-menu-item {{ ($item['active'] ?? false) ? 'is-active' : '' }}">
                        <span class="hb-mobile-menu-item-icon is-{{ $menuToneByIcon[$item['icon']] ?? 'slate' }}"><span class="hb-icon">{!! $icons[$item['icon']] !!}</span></span>
                        <span class="hb-mobile-menu-item-label">{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="hb-mobile-menu-item hb-mobile-menu-item-button">
                        <span class="hb-mobile-menu-item-icon is-slate"><span class="hb-icon">{!! $icons['logout'] !!}</span></span>
                        <span class="hb-mobile-menu-item-label">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="hb-mobile-notification-modal" data-hb-mobile-notif-modal hidden>
        <div class="hb-mobile-notification-backdrop" data-hb-mobile-notif-close></div>
        <div class="hb-mobile-notification-sheet" role="dialog" aria-modal="true" aria-label="Notifikasi">
            <div class="hb-mobile-notification-head">
                <strong>Notifikasi</strong>
                <button type="button" class="hb-mobile-notification-close" aria-label="Tutup notifikasi" data-hb-mobile-notif-close>&times;</button>
            </div>
            <div class="hb-mobile-notification-list" data-hb-mobile-notif-list>
                @forelse ($activeNotifications as $alert)
                    <a
                        href="{{ $alert['href'] }}"
                        class="siria-topbar-notification-item"
                        @if (!empty($alert['id']))
                            data-dashboard-mark-notif-read
                            data-notif-id="{{ $alert['id'] }}"
                            data-notif-read-url="{{ route('staff.notifications.read', $alert['id']) }}"
                        @endif
                    >
                        <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        </span>
                        <span class="siria-topbar-notification-item-copy">
                            <strong>{{ $alert['label'] }}</strong>
                            <small>{{ $alert['desc'] ?? 'Perlu ditinjau hari ini.' }}</small>
                        </span>
                    </a>
                @empty
                    <div class="siria-topbar-notification-item is-empty">
                        <span class="siria-topbar-notification-item-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        </span>
                        <span class="siria-topbar-notification-item-copy">
                            <strong>Belum ada notifikasi baru.</strong>
                        </span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var pelayananUrl = @json(route('staff.anc.index'));
            var csrfToken = @json(csrf_token());
            var realtimeEndpoint = @json(route('bidan.dashboard.realtime'));
            var mobileMenuModal = document.querySelector('[data-hb-mobile-menu-modal]');
            var openButtons = document.querySelectorAll('[data-hb-mobile-menu-open]');
            var closeButtons = document.querySelectorAll('[data-hb-mobile-menu-close]');
            var mobileBottomNav = document.querySelector('.hb-mobile-bottom-nav');
            var mobileNotifModal = document.querySelector('[data-hb-mobile-notif-modal]');
            var mobileNotifOpenButtons = document.querySelectorAll('[data-hb-mobile-notif-open]');
            var mobileNotifCloseButtons = document.querySelectorAll('[data-hb-mobile-notif-close]');
            var notifListDesktop = document.querySelector('[data-hb-notif-list]');
            var notifListMobile = document.querySelector('[data-hb-mobile-notif-list]');
            var patientListNode = document.querySelector('[data-hb-patient-list]');
            var patientCountNode = document.querySelector('[data-hb-patient-count]');
            var monthlySummaryNode = document.querySelector('[data-hb-monthly-summary]');
            var operationalSummaryNode = document.querySelector('[data-hb-operational-summary]');
            var nearestSchedulesNode = document.querySelector('[data-hb-nearest-schedules]');
            var highRiskNode = document.querySelector('[data-hb-high-risk-list]');

            document.addEventListener('click', function (event) {
                var pelayananButton = event.target.closest('.unified-mobile-bottom-link[data-soft-nav-target][data-soft-nav-preset="bidan-pelayanan"]');
                if (!pelayananButton) return;
                event.preventDefault();

                var target = pelayananButton.getAttribute('data-soft-nav-target') || pelayananUrl;
                if (typeof window.hbSoftNavigate === 'function') {
                    window.hbSoftNavigate(target, 'bidan-pelayanan');
                    return;
                }
                window.location.href = target;
            }, true);

            operationalSummaryNode && operationalSummaryNode.addEventListener('click', function (event) {
                var toggleButton = event.target.closest('[data-operational-toggle]');
                if (!toggleButton) return;
                event.preventDefault();
                event.stopPropagation();

                var isOpen = toggleButton.getAttribute('aria-pressed') === 'true';
                var nextOpen = !isOpen;
                var knob = toggleButton.querySelector('.hb-operational-knob');
                if (knob) knob.textContent = nextOpen ? 'BUKA' : 'TUTUP';
                toggleButton.classList.toggle('is-off', !nextOpen);
                toggleButton.setAttribute('aria-pressed', nextOpen ? 'true' : 'false');
            });

            operationalSummaryNode && operationalSummaryNode.querySelectorAll('[data-operational-toggle]').forEach(function (toggleButton) {
                toggleButton.addEventListener('pointerdown', function (event) {
                    event.stopPropagation();
                });
            });

            var escapeHtml = function (value) {
                return String(value == null ? '' : value)
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            };

            var refreshNotificationCount = function (count) {
                var safeCount = Number(count || 0);
                document.querySelectorAll('[data-hb-notif-total]').forEach(function (el) {
                    el.textContent = String(safeCount);
                });
                document.querySelectorAll('[data-hb-notif-bell]').forEach(function (bell) {
                    bell.classList.toggle('has-unread', safeCount > 0);
                });
            };

            var renderNotificationItem = function (alert) {
                var href = escapeHtml(alert && alert.href ? alert.href : '#');
                var label = escapeHtml(alert && alert.label ? alert.label : 'Notifikasi');
                var desc = escapeHtml(alert && alert.desc ? alert.desc : 'Perlu ditinjau hari ini.');
                var notifId = alert && alert.id ? String(alert.id) : '';
                var readUrl = alert && alert.id ? @json(url('/notifikasi')) + '/' + notifId + '/read' : '';
                return '<a href="' + href + '" class="siria-topbar-notification-item"'
                    + (notifId ? ' data-dashboard-mark-notif-read data-notif-id="' + escapeHtml(notifId) + '" data-notif-read-url="' + escapeHtml(readUrl) + '"' : '')
                    + '><span class="siria-topbar-notification-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></span>'
                    + '<span class="siria-topbar-notification-item-copy"><strong>' + label + '</strong><small>' + desc + '</small></span></a>';
            };

            var renderNotifications = function (notifications) {
                var rows = Array.isArray(notifications) ? notifications : [];
                var html = rows.length
                    ? rows.map(renderNotificationItem).join('')
                    : '<div class="siria-topbar-notification-item is-empty"><span class="siria-topbar-notification-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></span><span class="siria-topbar-notification-item-copy"><strong>Belum ada notifikasi baru.</strong></span></div>';
                if (notifListDesktop) notifListDesktop.innerHTML = html;
                if (notifListMobile) notifListMobile.innerHTML = html;
            };

            var updateStats = function (cards) {
                if (!Array.isArray(cards)) return;
                var map = new Map(cards.map(function (card) { return [String(card.label || '').trim().toLowerCase(), card]; }));
                document.querySelectorAll('.hb-stat').forEach(function (node) {
                    var label = (node.querySelector('h3')?.textContent || '').trim().toLowerCase();
                    var card = map.get(label);
                    if (!card) return;
                    var strong = node.querySelector('.hb-stat-value strong');
                    var unit = node.querySelector('.hb-stat-value span');
                    if (strong) strong.textContent = String(card.value ?? 0);
                    if (unit) unit.textContent = String(card.unit ?? '');
                });
                document.querySelectorAll('.hb-learn-stat').forEach(function (node) {
                    var label = (node.querySelector('h3')?.textContent || '').trim().toLowerCase();
                    var card = map.get(label);
                    if (!card) return;
                    var strong = node.querySelector('.hb-learn-stat-value strong');
                    var unit = node.querySelector('.hb-learn-stat-value span');
                    if (strong) strong.textContent = String(card.value ?? 0);
                    if (unit) unit.textContent = String(card.unit ?? '');
                });
            };

            var renderPatients = function (items) {
                if (!patientListNode) return;
                var rows = Array.isArray(items) ? items : [];
                patientListNode.innerHTML = rows.map(function (person) {
                    var name = escapeHtml(person && person.name ? person.name : 'Pasien');
                    var avatar = escapeHtml(person && person.avatar ? person.avatar : @json(asset('assets/img/logo.png')));
                    return '<div class="hb-service-schedule-item" role="listitem" aria-label="' + name + '">'
                        + '<span class="hb-service-schedule-avatar"><img src="' + avatar + '" alt="' + name + '"></span>'
                        + '<span class="hb-service-schedule-name">' + name + '</span></div>';
                }).join('');
                if (patientCountNode) patientCountNode.textContent = '';
            };

            var renderMonthlySummary = function (items) {
                if (!monthlySummaryNode || !Array.isArray(items)) return;
                monthlySummaryNode.innerHTML = items.map(function (card) {
                    return '<a href="' + escapeHtml(card.href || '#') + '" class="hb-monthly-card is-' + escapeHtml(card.tone || 'slate') + '" aria-label="Buka data ' + escapeHtml(card.label || '-') + '">'
                        + '<div class="hb-monthly-copy"><i class="' + escapeHtml(card.icon || 'fa-solid fa-layer-group') + ' hb-monthly-ghost" aria-hidden="true"></i>'
                        + '<span class="hb-monthly-label">' + escapeHtml(card.label || '-') + '</span>'
                        + '<strong class="hb-monthly-value">' + escapeHtml(card.value ?? 0) + '</strong></div></a>';
                }).join('');
            };

            var renderNearestSchedules = function (items) {
                if (!nearestSchedulesNode || !Array.isArray(items)) return;
                nearestSchedulesNode.innerHTML = items.length ? items.map(function (item) {
                    return '<article class="hb-nearest-card" aria-label="Jadwal ' + escapeHtml(item.name || 'Pasien') + '">'
                        + '<div class="hb-nearest-person"><img src="' + escapeHtml(item.avatar || @json(asset('assets/img/logo.png'))) + '" alt="' + escapeHtml(item.name || 'Pasien') + '" class="hb-nearest-avatar"><h4>' + escapeHtml(item.name || 'Pasien') + '</h4></div>'
                        + '<p class="hb-nearest-time">Waktu daftar: ' + escapeHtml(item.registered_at || '-') + '</p>'
                        + '<div class="hb-nearest-meta"><span><small>GPA</small><b>' + escapeHtml(item.gpoa || '-') + '</b></span>'
                        + '<span><small>Usia Kehamilan</small><b>' + escapeHtml(item.gestational_age || '-') + '</b></span>'
                        + '<span><small>HPL</small><b>' + escapeHtml(item.hpl || '-') + '</b></span>'
                        + '<span><small>Risiko</small><b>' + escapeHtml(item.status || '-') + '</b></span></div></article>';
                }).join('') : '<div class="hb-empty" style="min-height:4.8rem;"><strong>Belum ada jadwal terdekat.</strong></div>';
            };

            var renderHighRisk = function (items) {
                if (!highRiskNode || !Array.isArray(items)) return;
                highRiskNode.innerHTML = items.length ? items.map(function (patient) {
                    return '<a href="' + escapeHtml(patient.detail_href || '#') + '" class="hb-risk-item" style="margin-top:.3rem; text-decoration:none;">'
                        + '<div class="hb-risk-person"><div class="hb-initial">' + escapeHtml(String(patient.name || 'P').slice(0, 1).toUpperCase()) + '</div><div>'
                        + '<p class="hb-risk-name">' + escapeHtml(patient.name || '-') + '</p>'
                        + '<p class="hb-risk-meta">' + escapeHtml(patient.meta || '-') + '</p>'
                        + '<span class="hb-risk ' + escapeHtml(patient.risk_class || '') + '">' + escapeHtml(patient.risk_label || '-') + '</span></div></div>'
                        + '<div class="hb-risk-date">Terakhir ANC<br>' + escapeHtml(patient.meta || '-') + '</div></a>';
                }).join('') : '<div class="hb-empty" style="min-height:3.8rem;"><strong>Tidak ada pasien risiko tinggi.</strong></div>';
            };

            var applyRealtimePayload = function (payload) {
                if (!payload || payload.ok !== true) return;
                refreshNotificationCount(payload.notification_total || 0);
                renderNotifications(payload.active_notifications || []);
                updateStats(payload.stat_cards || []);
                renderPatients(payload.service_schedule_avatars || []);
                renderMonthlySummary(payload.monthly_summary_cards || []);
                renderNearestSchedules(payload.nearest_schedule_cards || []);
                renderHighRisk(payload.high_risk_patients || []);
            };

            var startRealtimePolling = function () {
                var inFlight = false;
                var fetchNow = function () {
                    if (inFlight) return;
                    inFlight = true;
                    fetch(realtimeEndpoint, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        cache: 'no-store'
                    })
                        .then(function (res) { return res.ok ? res.json() : null; })
                        .then(function (data) { if (data) applyRealtimePayload(data); })
                        .catch(function (err) { console.error('Realtime dashboard gagal:', err); })
                        .finally(function () { inFlight = false; });
                };
                fetchNow();
                window.setInterval(fetchNow, 15000);
                document.addEventListener('visibilitychange', function () {
                    if (document.visibilityState === 'visible') {
                        fetchNow();
                    }
                });
                window.addEventListener('focus', fetchNow);
                window.addEventListener('online', fetchNow);
            };
            startRealtimePolling();
            var openMenu = function () {
                if (!mobileMenuModal) return;
                mobileMenuModal.hidden = false;
                if (mobileBottomNav) {
                    mobileBottomNav.classList.add('is-menu-open');
                }
                openButtons.forEach(function (button) {
                    button.classList.add('is-open');
                });
            };
            var closeMenu = function () {
                if (!mobileMenuModal) return;
                mobileMenuModal.hidden = true;
                if (mobileBottomNav) {
                    mobileBottomNav.classList.remove('is-menu-open');
                }
                openButtons.forEach(function (button) {
                    button.classList.remove('is-open');
                });
            };
            openButtons.forEach(function (button) {
                button.addEventListener('click', openMenu);
            });
            closeButtons.forEach(function (button) {
                button.addEventListener('click', closeMenu);
            });
            var openMobileNotif = function () {
                if (!mobileNotifModal) return;
                document.querySelectorAll('.hb-learn-notification[open]').forEach(function (menu) {
                    menu.removeAttribute('open');
                });
                mobileNotifModal.hidden = false;
            };
            var closeMobileNotif = function () {
                if (!mobileNotifModal) return;
                mobileNotifModal.hidden = true;
            };
            mobileNotifOpenButtons.forEach(function (button) {
                button.addEventListener('click', openMobileNotif);
            });
            mobileNotifCloseButtons.forEach(function (button) {
                button.addEventListener('click', closeMobileNotif);
            });

            document.querySelectorAll('[data-dashboard-notification], [data-dashboard-profile]').forEach(function (menu) {
                document.addEventListener('click', function (event) {
                    if (! menu.contains(event.target)) {
                        menu.removeAttribute('open');
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        menu.removeAttribute('open');
                        closeMenu();
                        closeMobileNotif();
                    }
                });
            });

            document.querySelectorAll('[data-dashboard-notification]').forEach(function (menu) {
                menu.querySelectorAll('[data-hb-notif-close-panel]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        menu.removeAttribute('open');
                    });
                });
            });

            document.addEventListener('click', async function (event) {
                var item = event.target.closest('[data-dashboard-mark-notif-read]');
                if (!item) {
                    return;
                }

                var url = item.getAttribute('data-notif-read-url');
                var notifId = item.getAttribute('data-notif-id');
                if (!url) {
                    return;
                }

                event.preventDefault();

                try {
                    await fetch(url, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (notifId) {
                        document.querySelectorAll('[data-dashboard-mark-notif-read][data-notif-id="' + notifId + '"]').forEach(function (row) {
                            row.remove();
                        });
                    } else {
                        item.remove();
                    }

                    document.querySelectorAll('[data-hb-notif-total]').forEach(function (el) {
                        var current = Number.parseInt(el.textContent || '0', 10);
                        el.textContent = String(Math.max(0, current - 1));
                    });

                    var hasUnread = Array.from(document.querySelectorAll('[data-hb-notif-total]')).some(function (el) {
                        return Number.parseInt(el.textContent || '0', 10) > 0;
                    });
                    document.querySelectorAll('[data-hb-notif-bell]').forEach(function (bell) {
                        bell.classList.toggle('has-unread', hasUnread);
                    });
                } catch (err) {
                    console.error('Gagal menandai notifikasi dibaca:', err);
                }

                window.location.href = item.getAttribute('href');
            });

            document.querySelectorAll('[data-dashboard-patient-panel]').forEach(function (panel) {
                var input = panel.querySelector('[data-dashboard-patient-search]');
                var toggle = panel.querySelector('[data-dashboard-patient-show-all]');
                var rows = Array.from(panel.querySelectorAll('[data-dashboard-patient-row]'));
                var empty = panel.querySelector('[data-dashboard-patient-empty]');
                var showAll = false;

                var updateRows = function () {
                    var keyword = (input ? input.value : '').trim().toLowerCase();
                    var visible = 0;

                    rows.forEach(function (row) {
                        var matches = showAll || (keyword !== '' && (row.dataset.search || '').includes(keyword));
                        row.hidden = ! matches;
                        if (matches) visible += 1;
                    });

                    if (empty) {
                        var isInitialState = keyword === '' && ! showAll;
                        empty.hidden = visible > 0 || isInitialState;
                        var strong = empty.querySelector('strong');
                        var span = empty.querySelector('span:last-child');
                        if (strong && span) {
                            strong.textContent = isInitialState
                                ? 'Belum ada data ibu hamil yang ditampilkan'
                                : 'Data ibu hamil tidak ditemukan';
                            span.textContent = isInitialState
                                ? 'Cari nama atau NIK ibu hamil untuk melihat data.'
                                : 'Coba gunakan kata kunci lain.';
                        }
                    }

                    if (toggle) {
                        toggle.textContent = showAll ? 'Tutup' : 'Semua';
                        toggle.setAttribute('aria-pressed', showAll ? 'true' : 'false');
                    }
                };

                input && input.addEventListener('input', function () {
                    showAll = false;
                    updateRows();
                });

                toggle && toggle.addEventListener('click', function () {
                    showAll = ! showAll;
                    if (input) input.value = '';
                    updateRows();
                });

                updateRows();
            });

            document.querySelectorAll('[data-dashboard-schedule-section]').forEach(function (section) {
                var toggle = section.querySelector('[data-dashboard-schedule-toggle]');
                var defaultList = section.querySelector('[data-dashboard-schedule-default]');
                var allList = section.querySelector('[data-dashboard-schedule-all]');
                var open = false;

                toggle && toggle.addEventListener('click', function () {
                    open = ! open;
                    if (defaultList) defaultList.hidden = open;
                    if (allList) allList.hidden = ! open;
                    toggle.textContent = open ? 'Tutup' : 'Lihat semua';
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            });

            var attachHorizontalDragScroll = function (list, clickableSelector, onMove) {
                if (!list) return;
                var isDown = false;
                var moved = false;
                var startX = 0;
                var startScrollLeft = 0;
                var activePointerId = null;

                list.addEventListener('dragstart', function (event) {
                    event.preventDefault();
                });

                list.addEventListener('pointerdown', function (event) {
                    if (event.pointerType === 'mouse' && event.button !== 0) return;
                    isDown = true;
                    moved = false;
                    activePointerId = event.pointerId;
                    startX = event.clientX;
                    startScrollLeft = list.scrollLeft;
                    list.classList.add('is-dragging');
                    if (list.setPointerCapture) {
                        list.setPointerCapture(event.pointerId);
                    }
                });

                var endDrag = function (event) {
                    if (!isDown) return;
                    if (activePointerId !== null && event && event.pointerId !== undefined && event.pointerId !== activePointerId) return;
                    isDown = false;
                    activePointerId = null;
                    list.classList.remove('is-dragging');
                };

                list.addEventListener('pointerup', endDrag);
                list.addEventListener('pointercancel', endDrag);
                list.addEventListener('mouseleave', function () {
                    if (!isDown) return;
                    isDown = false;
                    activePointerId = null;
                    list.classList.remove('is-dragging');
                });

                list.addEventListener('pointermove', function (event) {
                    if (!isDown) return;
                    if (activePointerId !== null && event.pointerId !== activePointerId) return;
                    event.preventDefault();
                    var walk = event.clientX - startX;
                    if (Math.abs(walk) > 4) moved = true;
                    list.scrollLeft = startScrollLeft - walk;
                    if (onMove) onMove();
                });

                list.querySelectorAll(clickableSelector).forEach(function (item) {
                    item.addEventListener('click', function (event) {
                        if (moved) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                    });
                });
            };

            document.querySelectorAll('[data-service-schedule-track]').forEach(function (track) {
                var list = track.querySelector('[data-service-schedule-list]');
                var moreLabel = track.querySelector('[data-service-schedule-more]');
                if (!list) return;
                var items = Array.from(list.querySelectorAll('.hb-service-schedule-item'));

                var updateRightIndicator = function () {
                    var remainingRight = list.scrollWidth - list.clientWidth - list.scrollLeft;
                    track.setAttribute('data-has-more-right', remainingRight > 8 ? 'true' : 'false');

                    if (!moreLabel || !items.length) return;
                    var itemWidth = items[0].getBoundingClientRect().width || 1;
                    var style = window.getComputedStyle(list);
                    var gap = parseFloat(style.columnGap || style.gap || '0') || 0;
                    var step = itemWidth + gap;
                    var itemsPerView = Math.max(1, Math.round((list.clientWidth + gap) / step));
                    var startIndex = Math.max(0, Math.min(items.length - 1, Math.round(list.scrollLeft / step)));
                    var endIndex = Math.min(items.length, startIndex + itemsPerView);
                    var remainingCount = Math.max(0, items.length - endIndex);
                    moreLabel.textContent = remainingCount + '+\nlainnya';
                };

                attachHorizontalDragScroll(list, '.hb-service-schedule-item', updateRightIndicator);
                list.addEventListener('scroll', updateRightIndicator, { passive: true });
                window.addEventListener('resize', updateRightIndicator);
                updateRightIndicator();
            });

            document.querySelectorAll('.hb-monthly-grid').forEach(function (list) {
                if (list.hasAttribute('data-hb-operational-summary')) return;
                attachHorizontalDragScroll(list, '.hb-monthly-card');
            });
            document.querySelectorAll('.hb-nearest-grid').forEach(function (list) {
                attachHorizontalDragScroll(list, '.hb-nearest-card, .hb-nearest-card a');
            });

            var clinicalPatients = @json($clinicalMonitoringPatients);
            var select = document.querySelector('[data-clinical-patient-select]');
            var svg = document.querySelector('[data-bp-chart]');
            var empty = document.querySelector('[data-bp-empty]');
            var ns = 'http://www.w3.org/2000/svg';

            var make = function (tag, attrs, text) {
                var el = document.createElementNS(ns, tag);
                Object.keys(attrs || {}).forEach(function (key) { el.setAttribute(key, attrs[key]); });
                if (text !== undefined) el.textContent = text;
                return el;
            };

            var drawChart = function () {
                if (! svg) return;

                var selected = select ? select.value : 'all';
                var sourceVisits = selected === 'all'
                    ? clinicalPatients.reduce(function (all, patient) {
                        return all.concat(patient.visits || []);
                    }, [])
                    : ((clinicalPatients.find(function (patient) { return String(patient.id) === selected; }) || {}).visits || []);

                var today = new Date();
                today.setHours(0, 0, 0, 0);
                var visits = [];
                var dayMap = {};
                for (var i = 6; i >= 0; i -= 1) {
                    var day = new Date(today);
                    day.setDate(today.getDate() - i);
                    var key = day.toISOString().slice(0, 10);
                    var label = day.toLocaleDateString('id-ID', { weekday: 'short' });
                    var bucket = { key: key, label: label, total: 0 };
                    visits.push(bucket);
                    dayMap[key] = bucket;
                }

                sourceVisits.forEach(function (visit) {
                    if (visit && visit.date && dayMap[visit.date]) {
                        dayMap[visit.date].total += 1;
                    }
                });

                svg.innerHTML = '';
                svg.setAttribute('viewBox', '0 0 560 220');

                var hasData = visits.some(function (visit) { return visit.total > 0; });
                if (! hasData) {
                    svg.hidden = true;
                    if (empty) empty.hidden = false;
                    return;
                }

                svg.hidden = false;
                if (empty) empty.hidden = true;

                var width = 560;
                var height = 220;
                var left = 42;
                var right = 18;
                var top = 18;
                var bottom = 38;
                var plotW = width - left - right;
                var plotH = height - top - bottom;
                var maxVisit = Math.max.apply(null, visits.map(function (visit) { return Number(visit.total || 0); }));
                var maxY = Math.max(4, maxVisit + 1);
                var steps = 4;
                var values = Array.from({ length: steps + 1 }, function (_, index) {
                    return Math.round((maxY / steps) * index);
                }).reverse();
                var x = function (index) {
                    return visits.length === 1 ? left + plotW / 2 : left + (plotW / (visits.length - 1)) * index;
                };
                var y = function (value) {
                    return top + ((maxY - value) / maxY) * plotH;
                };
                var pathFor = function (points) {
                    return points.map(function (point, index) {
                        return (index === 0 ? 'M ' : 'L ') + point[0] + ' ' + point[1];
                    }).join(' ');
                };
                var areaPathFor = function (points) {
                    if (!points.length) return '';
                    var d = 'M ' + points[0][0] + ' ' + (top + plotH) + ' ';
                    d += points.map(function (point, index) {
                        return (index === 0 ? 'L ' : 'L ') + point[0] + ' ' + point[1];
                    }).join(' ');
                    d += ' L ' + points[points.length - 1][0] + ' ' + (top + plotH) + ' Z';
                    return d;
                };

                values.forEach(function (value, index) {
                    var yy = y(value);
                    svg.appendChild(make('line', {
                        x1: left,
                        x2: width - right,
                        y1: yy,
                        y2: yy,
                        stroke: index === values.length - 1 ? '#dbe3ef' : '#edf2f8',
                        'stroke-width': index === values.length - 1 ? 1.3 : 1
                    }));
                    svg.appendChild(make('text', { x: 10, y: yy + 4, fill: '#64748b', 'font-size': 11, 'font-weight': 800 }, value));
                });

                var points = visits.map(function (visit, index) {
                    return [x(index), y(Number(visit.total || 0)), Number(visit.total || 0)];
                });
                var defs = make('defs');
                var gradient = make('linearGradient', { id: 'hbChartAreaGradient', x1: '0', y1: '0', x2: '0', y2: '1' });
                gradient.appendChild(make('stop', { offset: '0%', 'stop-color': '#ff3f86', 'stop-opacity': '0.28' }));
                gradient.appendChild(make('stop', { offset: '100%', 'stop-color': '#ff3f86', 'stop-opacity': '0.03' }));
                defs.appendChild(gradient);
                svg.appendChild(defs);

                svg.appendChild(make('path', { d: areaPathFor(points), fill: 'url(#hbChartAreaGradient)' }));
                svg.appendChild(make('path', { d: pathFor(points), fill: 'none', stroke: '#ff3f86', 'stroke-width': 3.2, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }));
                points.forEach(function (point) {
                    svg.appendChild(make('circle', { cx: point[0], cy: point[1], r: 5, fill: '#fff', stroke: '#ff3f86', 'stroke-width': 2.5 }));
                    svg.appendChild(make('circle', { cx: point[0], cy: point[1], r: 2.2, fill: '#ff3f86' }));
                    svg.appendChild(make('text', { x: point[0], y: point[1] - 12, fill: '#334155', 'font-size': 11, 'font-weight': 900, 'text-anchor': 'middle' }, point[2]));
                });

                visits.forEach(function (visit, index) {
                    svg.appendChild(make('text', { x: x(index), y: height - 9, fill: '#475569', 'font-size': 11, 'font-weight': 800, 'text-anchor': 'middle' }, visit.label || '-'));
                });
            };

            select && select.addEventListener('change', drawChart);
            drawChart();
        });
    </script>
</x-layouts.guest>
