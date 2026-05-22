@props([
    'title' => 'Portal Pasien Care',
    'heading' => 'Dashboard',
    'eyebrow' => 'Portal Pasien',
    'description' => null,
    'showHeader' => true,
    'showTopbar' => true,
])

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
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ file_exists(public_path('assets/css/style.css')) ? filemtime(public_path('assets/css/style.css')) : time() }}">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <x-shared.client-timezone-script />
    <x-shared.modern-datepicker-styles />
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            min-height: 100%;
            overflow-x: hidden;
            scrollbar-gutter: stable;
        }
        img, svg, canvas, video { max-width: 100%; }
        .patient-portal-body {
            min-height: 100vh;
            min-height: 100dvh;
            background: #fff7fb;
            color: #0f172a;
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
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
        .hb-global-alert-wrap {
            position: fixed;
            top: 1rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100100;
            width: min(680px, calc(100vw - 1.5rem));
            display: grid;
            gap: .65rem;
            pointer-events: none;
        }
        .hb-global-alert {
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            border-radius: 1rem;
            border: 1px solid transparent;
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: .9rem 1rem;
            box-shadow: 0 12px 34px rgba(15,23,42,.12), 0 2px 10px rgba(244,114,182,.08);
            animation: hbAlertIn .28s cubic-bezier(.22,.61,.36,1);
        }
        .hb-global-alert.success {
            border-color: rgba(76,175,116,.28);
            background: linear-gradient(130deg, rgba(246,255,248,.96) 0%, rgba(255,255,255,.88) 100%);
        }
        .hb-global-alert.error {
            border-color: rgba(239,116,104,.34);
            background: linear-gradient(130deg, rgba(255,245,245,.96) 0%, rgba(255,255,255,.88) 100%);
        }
        .hb-global-alert-icon { margin-top: .1rem; font-size: 1rem; }
        .hb-global-alert.success .hb-global-alert-icon { color: #33a852; }
        .hb-global-alert.error .hb-global-alert-icon { color: #d84a4a; }
        .hb-global-alert-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            line-height: 1.2;
            color: #1f2937;
        }
        .hb-global-alert-message {
            margin: .25rem 0 0;
            font-size: .92rem;
            color: #6b7280;
            line-height: 1.45;
        }
        .hb-global-alert-close {
            margin-left: auto;
            border: 0;
            width: 1.9rem;
            height: 1.9rem;
            border-radius: 999px;
            background: rgba(255,255,255,.75);
            color: #6b7280;
            font-size: .88rem;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            transition: .2s ease;
        }
        .hb-global-alert-close:hover {
            background: #fff;
            color: #374151;
            box-shadow: 0 4px 10px rgba(15,23,42,.1);
        }
        @keyframes hbAlertIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .patient-portal-shell {
            display: grid;
            min-height: 100vh;
            min-height: 100dvh;
            grid-template-columns: 292px minmax(0, 1fr);
            background:
                radial-gradient(circle at 88% 0%, rgba(255, 20, 147, .16), transparent 33rem),
                linear-gradient(135deg, #fff, #fff7fb 48%, #f8fbff);
        }
        .patient-sidebar {
            position: relative;
            display: flex;
            height: auto;
            min-height: 100vh;
            min-height: 100dvh;
            flex-direction: column;
            gap: 1.1rem;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            background:
                radial-gradient(circle at 18% 12%, rgba(255, 20, 147, .24), transparent 13rem),
                linear-gradient(180deg, #0f1736, #101831 48%, #0a1026);
            padding: 1.55rem 1.45rem;
            color: #fff;
            box-shadow: 18px 0 42px rgba(15, 23, 42, .13);
        }
        .patient-sidebar::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }
        .patient-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .patient-brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.85rem;
            height: 2.85rem;
            border-radius: 1rem;
            overflow: hidden;
        }
        .patient-brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .patient-brand-name {
            margin: 0;
            font-size: 1.32rem;
            font-weight: 950;
            line-height: 1.04;
            letter-spacing: 0;
        }
        .patient-brand-name span { color: #fff; }
        .patient-brand-subtitle {
            margin-top: .18rem;
            color: rgba(255, 255, 255, .78);
            font-size: .86rem;
            font-weight: 700;
        }
        .patient-sidebar-promo {
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 1rem;
            background: rgba(255, 255, 255, .08);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .06);
        }
        .patient-status-pill {
            display: inline-flex;
            margin-top: .5rem;
            border-radius: 999px;
            background: #f22a7f;
            color: #fff;
            padding: .24rem .58rem;
            font-size: .68rem;
            font-weight: 900;
        }
        .patient-nav {
            display: grid;
            gap: .35rem;
            margin-top: .1rem;
        }
        .patient-nav-link {
            display: flex;
            align-items: center;
            gap: .82rem;
            min-height: 3rem;
            border: 1px solid transparent;
            border-radius: .72rem;
            color: rgba(255, 255, 255, .78);
            padding: .76rem 1rem;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 850;
            box-shadow: none;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .18s ease, box-shadow .18s ease;
        }
        .patient-nav-link:hover,
        .patient-nav-link.is-active,
        .patient-nav-link.is-pressing {
            border-color: #ff1493;
            background: linear-gradient(135deg, #ff2f85, #ff145f);
            color: #fff;
            box-shadow: 0 16px 34px rgba(255, 20, 100, .34), 0 0 0 3px rgba(255, 20, 147, .16);
            transform: translateY(-2px);
        }
        .patient-nav-link:active {
            border-color: #ff1493;
            transform: translateY(0);
            box-shadow: 0 9px 22px rgba(255, 20, 100, .24), 0 0 0 3px rgba(255, 20, 147, .2);
        }
        .patient-nav-icon {
            display: inline-flex;
            width: 1.28rem;
            height: 1.28rem;
            flex: 0 0 1.28rem;
        }
        .patient-nav-icon svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .patient-sidebar-promo {
            margin-top: .35rem;
            position: sticky;
            bottom: .25rem;
            z-index: 3;
            padding: 1rem;
        }
        .patient-sidebar-promo-body {
            display: grid;
            grid-template-columns: 1fr;
            gap: .78rem;
            align-items: center;
        }
        .patient-sidebar-promo img {
            width: 4.2rem;
            height: 4.2rem;
            object-fit: contain;
        }
        .patient-sidebar-promo strong {
            display: block;
            color: #fff;
            font-size: .83rem;
            line-height: 1.45;
        }
        .patient-sidebar-promo span {
            display: block;
            margin-top: .55rem;
            color: rgba(255, 255, 255, .72);
            font-size: .74rem;
            line-height: 1.58;
        }
        .patient-sidebar-promo a {
            display: inline-flex;
            justify-content: center;
            margin-top: .85rem;
            width: 100%;
            border: 1px solid transparent;
            border-radius: .72rem;
            background: linear-gradient(135deg, #ff2f85, #ff145f);
            color: #fff;
            padding: .8rem .9rem;
            font-size: .82rem;
            font-weight: 900;
            text-decoration: none;
            box-shadow: 0 12px 24px rgba(255, 20, 100, .18);
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .patient-sidebar-promo a:hover,
        .patient-sidebar-promo a.is-pressing {
            border-color: #ff1493;
            box-shadow: 0 16px 32px rgba(255, 20, 100, .3), 0 0 0 3px rgba(255, 20, 147, .18);
            transform: translateY(-2px);
        }
        .patient-main {
            min-width: 0;
            padding: clamp(.75rem, 2.1vw, 1.5rem) clamp(.95rem, 2.3vw, 1.8rem) clamp(1.1rem, 2.8vw, 2rem);
        }
        .patient-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .8rem;
            margin-bottom: .5rem;
            border: 0;
            border-radius: 0;
            background: transparent;
            padding: .1rem 0 .2rem;
            box-shadow: none;
        }
        .patient-topbar.is-compact {
            justify-content: flex-end;
            align-items: center;
            padding: 0;
            margin-bottom: .45rem;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }
        .patient-topbar:hover { transform: none; }
        .patient-topbar-title-wrap {
            min-width: 0;
            flex: 1;
        }
        .patient-topbar-eyebrow {
            margin: 0;
            color: #ff2f85;
            font-size: .72rem;
            font-weight: 950;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .patient-topbar-title {
            margin: 0;
            color: #0f172a;
            font-size: clamp(1.35rem, 2vw, 1.85rem);
            font-weight: 950;
            line-height: 1.13;
        }
        .patient-topbar-description {
            margin: .2rem 0 0;
            max-width: 56rem;
            color: #64748b;
            font-size: .9rem;
            line-height: 1.6;
        }
        .patient-topbar-profile {
            position: relative;
            flex: 0 0 auto;
        }
        .patient-topbar-menu-trigger {
            display: none;
            text-decoration: none;
            line-height: 0;
        }
        .patient-topbar-photo {
            width: 2.45rem;
            height: 2.45rem;
            border-radius: 999px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, .65);
            box-shadow: 0 8px 18px rgba(190, 24, 93, .24), 0 0 0 4px rgba(255,255,255,.14);
        }
        .patient-topbar-actions {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
        }
        .patient-topbar-notif-btn {
            position: relative;
            width: 2.3rem;
            height: 2.3rem;
            border: 1px solid #ffd0e3;
            border-radius: 999px;
            background: #fff;
            color: #ff2f85;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
        }
        .patient-topbar-notif-btn.has-alert {
            animation: patientNotifPulse 4.2s ease-in-out infinite;
        }
        .patient-topbar-notif-btn.has-alert .patient-topbar-notif-icon {
            animation: patientNotifRing 4.2s ease-in-out infinite;
            transform-origin: 55% 10%;
        }
        @keyframes patientNotifPulse {
            0%, 76%, 100% { box-shadow: 0 10px 24px rgba(15, 23, 42, .08); }
            82% { box-shadow: 0 0 0 6px rgba(255, 47, 133, .16), 0 10px 24px rgba(15, 23, 42, .1); }
            88% { box-shadow: 0 0 0 10px rgba(255, 47, 133, .08), 0 10px 24px rgba(15, 23, 42, .1); }
        }
        @keyframes patientNotifRing {
            0%, 78%, 100% { transform: rotate(0deg); }
            80% { transform: rotate(14deg); }
            82% { transform: rotate(-12deg); }
            84% { transform: rotate(10deg); }
            86% { transform: rotate(-8deg); }
            88% { transform: rotate(6deg); }
            90% { transform: rotate(0deg); }
        }
        .patient-topbar-notif-icon {
            width: 1.15rem;
            height: 1.15rem;
        }
        .patient-topbar-notif-icon svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .patient-topbar-notif-count {
            position: absolute;
            top: -.2rem;
            right: -.18rem;
            min-width: 1rem;
            height: 1rem;
            border-radius: 999px;
            background: #ff2f85;
            color: #fff;
            border: 2px solid #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .58rem;
            font-weight: 900;
            line-height: 1;
            padding: 0 .2rem;
        }
        .patient-topbar-summary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            border: 1px solid #ffd0e3;
            border-radius: 999px;
            background: #fff;
            padding: .32rem .45rem .32rem .36rem;
            cursor: pointer;
            list-style: none;
            box-shadow: 0 12px 24px rgba(15, 23, 42, .06);
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .patient-topbar-summary::-webkit-details-marker { display: none; }
        .patient-topbar-summary:hover,
        .patient-topbar-profile[open] .patient-topbar-summary {
            border-color: #ff2f85;
            box-shadow: 0 14px 28px rgba(255, 20, 100, .16), 0 0 0 3px rgba(255, 20, 147, .12);
            transform: translateY(-1px);
        }
        .patient-topbar-avatar {
            width: 2.25rem;
            height: 2.25rem;
            overflow: hidden;
            border-radius: 999px;
            border: 2px solid rgba(255, 20, 147, .35);
            background: #ffe1ef;
        }
        .patient-topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .patient-topbar-caret {
            width: .5rem;
            height: .5rem;
            border-right: 2px solid #64748b;
            border-bottom: 2px solid #64748b;
            transform: rotate(45deg);
            margin-right: .2rem;
        }
        .patient-topbar-menu {
            position: absolute;
            right: 0;
            top: calc(100% + .55rem);
            z-index: 40;
            width: 12.8rem;
            border: 1px solid #ffd0e3;
            border-radius: .95rem;
            background: #fff;
            padding: .4rem;
            box-shadow: 0 20px 42px rgba(15, 23, 42, .14);
        }
        .patient-topbar-meta {
            padding: .5rem .55rem .6rem;
            border-bottom: 1px solid #ffe0ec;
            margin-bottom: .3rem;
        }
        .patient-topbar-meta strong {
            display: block;
            color: #0f172a;
            font-size: .86rem;
            font-weight: 900;
            line-height: 1.3;
        }
        .patient-topbar-meta small {
            display: block;
            margin-top: .2rem;
            color: #64748b;
            font-size: .74rem;
            font-weight: 700;
            word-break: break-word;
        }
        .patient-topbar-action {
            display: flex;
            align-items: center;
            gap: .58rem;
            width: 100%;
            border: 1px solid transparent;
            border-radius: .7rem;
            background: transparent;
            color: #334155;
            padding: .58rem .64rem;
            font-size: .82rem;
            font-weight: 850;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            transition: border-color .18s ease, background-color .18s ease, color .18s ease;
        }
        .patient-topbar-action:hover,
        .patient-topbar-action.is-pressing {
            border-color: #ffd0e3;
            background: #fff1f7;
            color: #e41568;
        }
        .patient-topbar-action-icon {
            display: inline-flex;
            width: 1.05rem;
            height: 1.05rem;
        }
        .patient-topbar-action-icon svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .patient-mobile-nav {
            display: none;
            gap: .5rem;
            margin-bottom: 1rem;
            overflow-x: auto;
            padding-bottom: .25rem;
            scrollbar-width: thin;
        }
        .patient-mobile-nav a,
        .patient-mobile-nav button {
            flex: 0 0 auto;
            border: 1px solid #ffd0e3;
            border-radius: .9rem;
            background: #fff;
            color: #475569;
            padding: .65rem .8rem;
            text-decoration: none;
            font-size: .76rem;
            font-weight: 900;
            white-space: nowrap;
            box-shadow: 0 8px 18px rgba(15, 23, 42, .04);
            transition: border-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease, background-color .18s ease;
            cursor: pointer;
        }
        .patient-mobile-nav a.is-active,
        .patient-mobile-nav button.is-active {
            border-color: #ff2f85;
            background: #fff0f7;
            color: #e41568;
            box-shadow: 0 12px 24px rgba(255, 20, 100, .16), 0 0 0 3px rgba(255, 20, 147, .12);
            transform: translateY(-1px);
        }
        .patient-alert {
            margin-bottom: 1rem;
            border-radius: .95rem;
            padding: .9rem 1rem;
            font-size: .86rem;
            font-weight: 800;
        }
        .patient-alert-success {
            border: 1px solid #bbf7d0;
            background: #ecfdf5;
            color: #15803d;
        }
        .patient-alert-danger {
            border: 1px solid #fecdd3;
            background: #fff1f2;
            color: #be123c;
        }
        .patient-action-btn,
        .patient-action-card-link {
            border: 1px solid #ffd0e3;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease;
        }
        .patient-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            min-height: 2.65rem;
            border-radius: .9rem;
            background: #fff;
            color: #e41568;
            padding: .62rem .95rem;
            font-size: .86rem;
            font-weight: 950;
            line-height: 1.2;
            white-space: nowrap;
            box-shadow: 0 10px 24px rgba(255, 20, 100, .08);
        }
        .patient-action-btn.is-solid {
            border-color: #ff2f85;
            background: linear-gradient(135deg, #ff2f85, #ff145f);
            color: #fff;
            box-shadow: 0 14px 30px rgba(255, 20, 100, .2);
        }
        .patient-action-card-link {
            box-shadow: 0 10px 24px rgba(15, 23, 42, .04);
        }
        .patient-action-btn:hover,
        .patient-action-btn.is-pressing,
        .patient-action-card-link:hover,
        .patient-action-card-link.is-pressing {
            border-color: #ff1493;
            background: #fff0f7;
            color: #e41568;
            box-shadow: 0 16px 32px rgba(255, 20, 100, .2), 0 0 0 3px rgba(255, 20, 147, .14);
            transform: translateY(-2px);
        }
        .patient-action-btn.is-solid:hover,
        .patient-action-btn.is-solid.is-pressing {
            background: #ff1493;
            color: #fff;
        }
        .patient-action-btn:active,
        .patient-action-card-link:active {
            transform: translateY(0);
            box-shadow: 0 9px 20px rgba(255, 20, 100, .2), 0 0 0 3px rgba(255, 20, 147, .18);
        }
        .patient-action-btn:focus-visible,
        .patient-action-card-link:focus-visible {
            outline: none;
            border-color: #ff1493;
            box-shadow: 0 0 0 4px rgba(255, 20, 147, .2);
        }
        @media (max-width: 1023px) {
            html,
            body {
                width: 100%;
                overflow-x: hidden;
                scrollbar-gutter: auto;
            }
            .patient-portal-shell {
                display: block;
                width: 100%;
                max-width: 100%;
            }
            .patient-sidebar {
                display: none;
            }
            .patient-main {
                width: 100%;
                max-width: 100%;
                min-height: 100dvh;
                margin: 0;
                border-radius: 0;
                border: 0;
                box-shadow: none;
                padding: 0 .85rem 6.2rem;
                background: linear-gradient(180deg, #f8e9f3 0%, #f6f8fd 34%, #f7f9fd 100%);
            }
            .patient-topbar {
                margin: 0 -.85rem .95rem;
                padding: 1rem .9rem .95rem;
                border-radius: 0 0 1.3rem 1.3rem;
                background:
                    radial-gradient(120% 120% at 0% 0%, rgba(255,255,255,.24) 0%, rgba(255,255,255,0) 46%),
                    radial-gradient(120% 120% at 100% 0%, rgba(255,255,255,.15) 0%, rgba(255,255,255,0) 42%),
                    linear-gradient(145deg, #ff5fb0, #f01987 56%, #dc0f77);
                box-shadow: 0 16px 36px rgba(220, 15, 119, .3);
            }
            .patient-topbar.is-compact {
                margin-bottom: .35rem;
                padding: 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }
            .patient-topbar-title {
                font-size: 1rem;
                line-height: 1.08;
                letter-spacing: 0;
                color: #fff;
                font-weight: 900;
            }
            .patient-topbar-description {
                margin-top: .16rem;
                font-size: .66rem;
                line-height: 1.35;
                color: rgba(255, 255, 255, .92);
                font-weight: 800;
            }
            .patient-topbar-eyebrow {
                color: rgba(255, 255, 255, .86);
                letter-spacing: .13em;
            }
            .patient-topbar-summary {
                border: 1px solid rgba(255, 255, 255, .3);
                background: rgba(255, 255, 255, .22);
                box-shadow: inset 0 1px 0 rgba(255,255,255,.24);
                padding: .28rem .4rem .28rem .32rem;
            }
            .patient-topbar-menu-trigger {
                display: inline-flex;
                border: 0;
                background: transparent;
                box-shadow: none;
                padding: 0;
                color: inherit;
            }
            .patient-topbar-notif-btn {
                border-color: rgba(255, 255, 255, .32);
                background: rgba(255, 255, 255, .22);
                color: #fff;
                box-shadow: inset 0 1px 0 rgba(255,255,255,.24);
            }
            .patient-topbar-notif-count {
                background: #be185d;
                border-color: rgba(255,255,255,.82);
            }
            .patient-topbar-summary:hover,
            .patient-topbar-profile[open] .patient-topbar-summary {
                border-color: rgba(255, 255, 255, .44);
                box-shadow: inset 0 1px 0 rgba(255,255,255,.28);
                transform: none;
            }
            .patient-topbar-notif-btn:hover {
                border-color: rgba(255, 255, 255, .46);
                transform: none;
            }
            .patient-topbar-profile {
                display: none;
            }
            .patient-topbar-avatar {
                width: 2.45rem;
                height: 2.45rem;
                border: 2px solid rgba(255, 255, 255, .6);
                background: rgba(255,255,255,.24);
                box-shadow: 0 8px 18px rgba(190, 24, 93, .24), 0 0 0 4px rgba(255,255,255,.14);
            }
            .patient-topbar-caret {
                border-right-color: #fff;
                border-bottom-color: #fff;
            }
            .patient-mobile-nav {
                display: flex;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 120;
                width: 100%;
                transform: none;
                border: 0;
                border-radius: 0;
                background: #fff;
                backdrop-filter: none;
                padding: .52rem .48rem .66rem;
                box-shadow: none;
                justify-content: space-between;
                overflow: visible;
                margin: 0;
                pointer-events: auto;
            }
            .patient-mobile-nav a,
            .patient-mobile-nav button {
                position: relative;
                z-index: 2;
                display: flex;
                min-width: 0;
                flex: 1;
                align-items: center;
                flex-direction: column;
                justify-content: center;
                gap: .16rem;
                border: 0;
                border-radius: 0;
                padding: .48rem .2rem;
                min-height: 3.18rem;
                box-shadow: none;
                background: transparent;
                color: #b6bcc7;
                font-size: .72rem;
                font-weight: 500;
                line-height: 1;
                cursor: pointer;
                pointer-events: auto;
                touch-action: manipulation;
                -webkit-tap-highlight-color: transparent;
            }
            .patient-mobile-nav a:hover,
            .patient-mobile-nav button:hover {
                color: #ec1686;
            }
            .patient-mobile-nav a:hover .patient-nav-icon,
            .patient-mobile-nav button:hover .patient-nav-icon {
                opacity: 1;
            }
            .patient-mobile-nav .patient-nav-icon {
                width: 1.42rem;
                height: 1.42rem;
                flex: 0 0 1.42rem;
                opacity: .62;
            }
            .patient-mobile-nav .patient-mobile-label {
                font-size: .72rem;
                font-weight: 500;
                line-height: 1;
            }
            .patient-mobile-nav a.is-active,
            .patient-mobile-nav button.is-active {
                background: transparent;
                box-shadow: none;
                color: #ec1686;
            }
            .patient-mobile-nav a.is-active,
            .patient-mobile-nav a.is-active:hover,
            .patient-mobile-nav a.is-active:focus,
            .patient-mobile-nav a.is-active:active,
            .patient-mobile-nav button.is-active,
            .patient-mobile-nav button.is-active:hover,
            .patient-mobile-nav button.is-active:focus,
            .patient-mobile-nav button.is-active:active {
                border: 0 !important;
                background: transparent !important;
                box-shadow: none !important;
                color: #ec1686 !important;
            }
            .patient-mobile-nav a.is-active .patient-nav-icon,
            .patient-mobile-nav button.is-active .patient-nav-icon {
                opacity: 1;
                color: #ec1686;
            }
            .patient-mobile-menu-btn {
                display: flex;
                min-width: 0;
                flex: 1;
                align-items: center;
                flex-direction: column;
                justify-content: center;
                gap: .16rem;
                border: 0;
                border-radius: 0;
                padding: .48rem .2rem;
                background: transparent;
                color: #b6bcc7;
                font-size: .72rem;
                font-weight: 500;
                line-height: 1;
                cursor: pointer;
                min-height: 3.18rem;
            }
            .patient-mobile-menu-btn .patient-nav-icon {
                width: 1.42rem;
                height: 1.42rem;
                flex: 0 0 1.42rem;
                opacity: .62;
            }
            .patient-mobile-menu-btn.is-open,
            .patient-mobile-menu-btn.is-active {
                color: #ec1686;
            }
            .patient-mobile-menu-btn:hover {
                color: #ec1686;
            }
            .patient-mobile-menu-btn.is-open .patient-nav-icon,
            .patient-mobile-menu-btn.is-active .patient-nav-icon,
            .patient-mobile-menu-btn:hover .patient-nav-icon {
                opacity: 1;
                color: #ec1686;
            }
            .patient-mobile-menu-modal[hidden] { display: none; }
            .patient-mobile-notif-modal[hidden] { display: none; }
            .patient-mobile-notif-modal {
                position: fixed;
                inset: 0;
                z-index: 96;
            }
            .patient-mobile-notif-backdrop {
                position: absolute;
                inset: 0 0 4.2rem 0;
                background: rgba(15, 23, 42, .42);
            }
            .patient-mobile-notif-sheet {
                position: absolute;
                top: 0;
                right: 0;
                bottom: 4.2rem;
                width: min(22rem, 88vw);
                border-left: 1px solid #edf1f7;
                background: #fff;
                box-shadow: -18px 0 44px rgba(15, 23, 42, .2);
                padding: .84rem .64rem;
                overflow-y: auto;
            }
            .patient-mobile-notif-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .56rem;
                border-bottom: 1px solid #eef2f7;
                padding: .08rem .12rem .58rem;
            }
            .patient-mobile-notif-head strong {
                color: #172033;
                font-size: .9rem;
                font-weight: 900;
            }
            .patient-mobile-notif-close {
                width: 2rem;
                height: 2rem;
                border: 1px solid #e7edf6;
                border-radius: .62rem;
                background: #fff;
                color: #64748b;
                font-size: .98rem;
                font-weight: 800;
                line-height: 1;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                cursor: pointer;
            }
            .patient-mobile-notif-close:hover {
                background: #f8fafc;
                border-color: #dbe4f0;
            }
            .patient-mobile-notif-list {
                display: grid;
                gap: .55rem;
                padding-top: .5rem;
            }
            .patient-mobile-notif-empty {
                display: grid;
                place-items: center;
                gap: .45rem;
                padding: 1.1rem .4rem .55rem;
                text-align: center;
                color: #64748b;
            }
            .patient-mobile-notif-empty-icon {
                width: 2.1rem;
                height: 2.1rem;
                border-radius: 999px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #fff1f7;
                color: #ec1686;
            }
            .patient-mobile-notif-empty-icon svg {
                width: 1rem;
                height: 1rem;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.9;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .patient-mobile-notif-empty-text {
                font-size: .72rem;
                line-height: 1.38;
                font-weight: 800;
            }
            .patient-mobile-notif-list .siria-topbar-notification-item {
                display: grid;
                grid-template-columns: 2rem minmax(0, 1fr);
                gap: .65rem;
                align-items: flex-start;
                border: 1px solid #eef2f7;
                border-radius: .95rem;
                background: #f8fafc;
                color: #0f172a;
                text-decoration: none;
                padding: .78rem;
                width: 100%;
                border-width: 1px;
                border-style: solid;
                text-align: left;
                cursor: pointer;
            }
            .patient-mobile-notif-list .siria-topbar-notification-item-icon {
                width: 2rem;
                height: 2rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                background: #fff1f7;
                color: #ec1686;
            }
            .patient-mobile-notif-list .siria-topbar-notification-item-icon svg {
                width: 1rem;
                height: 1rem;
                max-width: 1rem;
                max-height: 1rem;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.9;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .patient-mobile-notif-list .siria-topbar-notification-item strong {
                display: block;
                font-size: .82rem;
                font-weight: 900;
            }
            .patient-mobile-notif-list .siria-topbar-notification-item small {
                display: block;
                margin-top: .18rem;
                color: #64748b;
                font-size: .74rem;
                line-height: 1.35;
                font-weight: 600;
            }
            .patient-mobile-menu-modal {
                position: fixed;
                inset: 0;
                z-index: 95;
            }
            .patient-mobile-menu-backdrop {
                position: absolute;
                inset: 0 0 4.2rem 0;
                background: rgba(15, 23, 42, .42);
            }
            .patient-mobile-menu-sheet {
                position: absolute;
                left: .7rem;
                right: .7rem;
                bottom: 4.2rem;
                max-height: min(62vh, 540px);
                overflow-y: auto;
                scrollbar-width: none;
                -ms-overflow-style: none;
                border: 1px solid #edf1f7;
                border-radius: 1.18rem;
                background:
                    radial-gradient(120% 80% at 100% -10%, rgba(236, 22, 134, .09) 0%, rgba(236, 22, 134, 0) 55%),
                    #fff;
                box-shadow: 0 24px 56px rgba(15, 23, 42, .22);
                padding: .88rem .76rem .88rem;
            }
            .patient-mobile-menu-sheet::-webkit-scrollbar {
                display: none;
                width: 0;
                height: 0;
            }
            .patient-mobile-menu-sheet::before {
                content: "";
                display: block;
                width: 2.4rem;
                height: .28rem;
                margin: 0 auto .62rem;
                border-radius: 999px;
                background: #d8e0ec;
            }
            .patient-mobile-menu-sheet h3 {
                margin: 0 .14rem .68rem;
                color: #172033;
                font-size: 1.08rem;
                font-weight: 900;
            }
            .patient-mobile-menu-list {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: .52rem .3rem;
            }
            .patient-mobile-menu-item {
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
            .patient-mobile-menu-item-icon {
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
                background: linear-gradient(135deg, #db2777, #f472b6);
                box-shadow: 0 10px 20px rgba(236, 22, 134, .26);
            }
            .patient-mobile-menu-item-icon.is-green { background: linear-gradient(135deg, #16a34a, #22c55e); }
            .patient-mobile-menu-item-icon.is-blue { background: linear-gradient(135deg, #2563eb, #3b82f6); }
            .patient-mobile-menu-item-icon.is-purple { background: linear-gradient(135deg, #7c3aed, #a855f7); }
            .patient-mobile-menu-item-icon.is-indigo { background: linear-gradient(135deg, #4f46e5, #6366f1); }
            .patient-mobile-menu-item-icon.is-pink { background: linear-gradient(135deg, #db2777, #f472b6); }
            .patient-mobile-menu-item-icon.is-amber { background: linear-gradient(135deg, #d97706, #f59e0b); }
            .patient-mobile-menu-item-icon.is-violet { background: linear-gradient(135deg, #6d28d9, #8b5cf6); }
            .patient-mobile-menu-item-icon.is-slate { background: linear-gradient(135deg, #475569, #64748b); }
            .patient-mobile-menu-item-icon svg {
                width: 1.02rem;
                height: 1.02rem;
                fill: none;
                stroke: currentColor;
                stroke-width: 2;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .patient-mobile-menu-item-label {
                line-height: 1.12;
                letter-spacing: 0;
            }
            .patient-mobile-menu-item.is-active {
                color: #ec1686;
            }
            .patient-mobile-menu-list form {
                margin: 0;
            }
            .patient-mobile-menu-item-button {
                width: 100%;
                display: flex;
                border: 0;
                appearance: none;
                cursor: pointer;
            }
            /* Mobile: no hover/lift animation */
            .patient-nav-link,
            .patient-sidebar-promo a,
            .patient-topbar,
            .patient-topbar-summary,
            .patient-topbar-action,
            .patient-mobile-nav a,
            .patient-mobile-menu-btn,
            .patient-action-btn,
            .patient-action-card-link,
            .patient-dashboard-btn,
            .patient-outline-btn,
            .patient-solid-btn,
            .patient-card-link,
            .patient-dashboard-icon-btn,
            .patient-dashboard-date {
                transition: none !important;
                transform: none !important;
            }
            .patient-nav-link:hover,
            .patient-nav-link.is-active,
            .patient-nav-link.is-pressing,
            .patient-sidebar-promo a:hover,
            .patient-sidebar-promo a.is-pressing,
            .patient-topbar:hover,
            .patient-topbar-summary:hover,
            .patient-topbar-summary.is-pressing,
            .patient-topbar-action:hover,
            .patient-topbar-action.is-pressing,
            .patient-mobile-menu-btn:hover,
            .patient-mobile-menu-btn.is-pressing,
            .patient-action-btn:hover,
            .patient-action-btn.is-pressing,
            .patient-action-card-link:hover,
            .patient-action-card-link.is-pressing,
            .patient-dashboard-btn:hover,
            .patient-dashboard-btn.is-pressing,
            .patient-outline-btn:hover,
            .patient-outline-btn.is-pressing,
            .patient-solid-btn:hover,
            .patient-solid-btn.is-pressing,
            .patient-card-link:hover,
            .patient-card-link.is-pressing,
            .patient-dashboard-icon-btn:hover,
            .patient-dashboard-icon-btn.is-pressing,
            .patient-dashboard-date:hover,
            .patient-dashboard-date.is-pressing {
                transform: none !important;
            }
            main table {
                display: block;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                white-space: nowrap;
            }
        }
        @media (min-width: 1024px) {
            .patient-mobile-menu-modal {
                display: none !important;
            }
        }
    </style>
</head>
<body class="patient-portal-body" data-soft-nav-enabled="1" data-soft-nav-content-selector="[data-soft-nav-content]" data-soft-nav-topbar-selector="[data-soft-nav-topbar]" data-soft-nav-main-selector="[data-soft-nav-main]" data-soft-nav-sync-selector="[data-soft-nav-sync]" data-soft-nav-shell-url="{{ route('patient.shell') }}">
    <div id="hb-global-alert-wrap" class="hb-global-alert-wrap"></div>
    @php
        $portalPatient = auth('patient')->user();
        $portalUser = $portalPatient;
        $patientNavItems = [
            ['label' => 'Beranda', 'mobile_label' => 'Home', 'route' => 'patient.dashboard', 'pattern' => ['patient.dashboard', 'patient.shell'], 'icon' => 'home', 'tone' => 'green'],
            ['label' => 'Cari Bidan', 'mobile_label' => 'Bidan', 'route' => 'patient.visits.index', 'pattern' => 'patient.visits.*', 'icon' => 'search', 'tone' => 'blue'],
            ['label' => 'Jadwal Kontrol', 'mobile_label' => 'Jadwal', 'route' => 'patient.schedules.index', 'pattern' => 'patient.schedules.*', 'icon' => 'calendar', 'tone' => 'indigo'],
            ['label' => 'Edukasi Kehamilan', 'mobile_label' => 'Edukasi', 'route' => 'patient.education.index', 'pattern' => 'patient.education.*', 'icon' => 'book', 'tone' => 'pink'],
            ['label' => 'Pemeriksaan', 'mobile_label' => 'Periksa', 'route' => 'patient.examinations.index', 'pattern' => 'patient.examinations.*', 'icon' => 'clipboard', 'tone' => 'teal', 'force_modal' => true],
            ['label' => 'Buku KIA', 'mobile_label' => 'KIA', 'route' => 'patient.pregnancies.index', 'pattern' => 'patient.pregnancies.*', 'icon' => 'kia', 'tone' => 'amber'],
            ['label' => 'Dokumen Saya', 'mobile_label' => 'Dokumen', 'route' => 'patient.documents.index', 'pattern' => 'patient.documents.*', 'icon' => 'document', 'tone' => 'violet'],
            ['label' => 'Profil Saya', 'mobile_label' => 'Profil', 'route' => 'patient.profile.show', 'pattern' => 'patient.profile.*', 'icon' => 'user', 'tone' => 'purple'],
        ];
        $patientBaseQuickRoutes = ['patient.dashboard', 'patient.visits.index', 'patient.schedules.index'];
        $patientDefaultRightQuickRoute = 'patient.education.index';
        $patientDynamicQuickItem = collect($patientNavItems)
            ->first(function ($item) use ($patientBaseQuickRoutes) {
                if (in_array($item['route'], $patientBaseQuickRoutes, true)) {
                    return false;
                }

                return is_array($item['pattern'])
                    ? request()->routeIs(...$item['pattern'])
                    : request()->routeIs($item['pattern']);
            });
        $patientRightQuickRoute = $patientDynamicQuickItem['route'] ?? $patientDefaultRightQuickRoute;
        $patientFixedQuickRoutes = [...$patientBaseQuickRoutes, $patientRightQuickRoute];
        $patientFixedQuickItems = collect($patientNavItems)
            ->filter(fn ($item) => in_array($item['route'], $patientFixedQuickRoutes, true))
            ->values();
        $patientMobileMenuItems = collect($patientNavItems)
            ->filter(fn ($item) => ! in_array($item['route'], $patientFixedQuickRoutes, true))
            ->values()
            ->all();
        $patientMobileQuickItems = $patientFixedQuickItems->values()->all();
        $patientMobileMenuPatterns = collect($patientMobileMenuItems)->pluck('pattern')->all();
        $isPatientScheduleRoute = request()->routeIs('patient.schedules.*');
        $isMenuShortcutActive = collect($patientMobileMenuPatterns)->contains(function ($pattern) {
            return is_array($pattern)
                ? request()->routeIs(...$pattern)
                : request()->routeIs($pattern);
        });
        $iconMap = [
            'heart' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 20.2c-.3 0-.6-.1-.8-.3C5.6 15 2.5 12.1 2.5 8.3A4.5 4.5 0 0 1 7.1 3.8c1.7 0 3.1.8 3.9 2 .8-1.2 2.2-2 3.9-2a4.5 4.5 0 0 1 4.6 4.5c0 3.8-3.1 6.7-8.7 11.6-.2.2-.5.3-.8.3Z" stroke="currentColor" stroke-width="1.8"/><path d="M6.8 12h2.3l1.1-2.4 2.1 5 1.5-3h3.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'home' => '<svg viewBox="0 0 24 24"><path d="m3.5 11 8.5-7 8.5 7"/><path d="M5.5 10.5V20h13v-9.5"/><path d="M9.5 20v-5h5v5"/></svg>',
            'clipboard' => '<svg viewBox="0 0 24 24"><path d="M9 4h6l1 2h3v15H5V6h3l1-2Z"/><path d="M9 11h6"/><path d="M9 15h4"/></svg>',
            'search' => '<svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>',
            'calendar' => '<svg viewBox="0 0 24 24"><path d="M8 3v4"/><path d="M16 3v4"/><path d="M4 9h16"/><path d="M5 5h14v16H5z"/></svg>',
            'book' => '<svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M8 7h8"/><path d="M8 11h7"/></svg>',
            'kia' => '<svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M8 7h6"/><path d="M8 11h5"/><path d="M14.5 14.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/><path d="M14.5 16v2"/></svg>',
            'document' => '<svg viewBox="0 0 24 24"><path d="M14 3H6v18h12V7z"/><path d="M14 3v4h4"/><path d="M9 13h6"/><path d="M9 17h4"/></svg>',
            'user' => '<svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
            'menu' => '<svg viewBox="0 0 24 24"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/></svg>',
            'settings' => '<svg viewBox="0 0 24 24"><path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7Z"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.7 1.7 0 0 0 15 19.4a1.7 1.7 0 0 0-1 .17 1.7 1.7 0 0 0-.85 1.5V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-.86-1.5 1.7 1.7 0 0 0-1-.17 1.7 1.7 0 0 0-1.86.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-.17-1 1.7 1.7 0 0 0-1.5-.85H2.9a2 2 0 1 1 0-4h.09a1.7 1.7 0 0 0 1.5-.86 1.7 1.7 0 0 0 .17-1 1.7 1.7 0 0 0-.34-1.86l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-.17 1.7 1.7 0 0 0 .85-1.5V2.9a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 .86 1.5 1.7 1.7 0 0 0 1 .17 1.7 1.7 0 0 0 1.86-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 .17 1 1.7 1.7 0 0 0 1.5.85h.09a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.5.86 1.7 1.7 0 0 0-.17 1Z"/></svg>',
            'bell' => '<svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>',
            'logout' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M21 5v14"/></svg>',
        ];
        $notifBellIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>';
        $pendingSchedules = $portalPatient
            ? \App\Models\Schedule::query()
                ->with('bidan:id,name')
                ->where('patient_id', $portalPatient->id)
                ->where('status', 'menunggu')
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('jam_kunjungan')
                ->limit(5)
                ->get()
            : collect();

        $patientTopbarNotifications = $pendingSchedules->map(function ($schedule) {
            $midwifeName = trim((string) ($schedule->bidan?->name ?? '')) ?: 'Bidan';
            $scheduleDateLabel = $schedule->tanggal_kunjungan?->translatedFormat('l, d F Y') ?? '-';
            $scheduleTimeLabel = filled($schedule->jam_kunjungan)
                ? substr((string) $schedule->jam_kunjungan, 0, 5).' WITA'
                : '-';

            return [
                'id' => (string) $schedule->id,
                'label' => 'Jadwal telah di tentukan bidan.',
                'desc' => sprintf(
                    'Jadwal kunjungan dari Bidan %s: %s | %s. Mohon datang ke klinik %s tepat sesuai waktu yang sudah di jadwalkan!',
                    $midwifeName,
                    $scheduleDateLabel,
                    $scheduleTimeLabel,
                    $midwifeName
                ),
                'soft_target' => route('patient.schedules.index'),
                'soft_preset' => 'jadwal',
                'read_key' => 'schedule:'.(string) $schedule->id,
            ];
        })->values()->all();
        $patientTopbarNotificationTotal = count($patientTopbarNotifications);
        $avatar = asset('assets/img/logo.png');
        if ($portalPatient) {
            if (filled($portalPatient->foto_profil ?? null)) {
                $avatar = route('patient.profile.photo.show', ['v' => $portalPatient->updated_at?->timestamp ?: time()]);
            }
            if ($avatar === asset('assets/img/logo.png')) {
                foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
                    $storageAvatarPath = storage_path('app/public/pasien/profile-'.$portalPatient->id.'.'.$extension);
                    if (file_exists($storageAvatarPath)) {
                        $avatar = asset('storage/pasien/profile-'.$portalPatient->id.'.'.$extension);
                        break;
                    }
                    $candidateAvatarPath = public_path('assets/img/pasien/profile-'.$portalPatient->id.'.'.$extension);
                    if (file_exists($candidateAvatarPath)) {
                        $avatar = asset('assets/img/pasien/'.basename($candidateAvatarPath));
                        break;
                    }
                }
            }
        }
        $promoImage = asset('assets/img/logo.png');
    @endphp

    <div class="patient-portal-shell">
        <aside class="patient-sidebar" aria-label="Menu portal pasien">
            <div class="patient-brand">
                <span class="patient-brand-mark"><img src="{{ asset('assets/img/logo.png') }}" alt="Logo Portal Pasien"></span>
                <div>
                    <p class="patient-brand-name">Halo <span>Bidan</span></p>
                    <div class="patient-brand-subtitle">Portal Pasien</div>
                </div>
            </div>

            <nav class="patient-nav">
                @php($patientActiveAssigned = false)
                @foreach ($patientNavItems as $item)
                    @php($matchesRoute = is_array($item['pattern']) ? request()->routeIs(...$item['pattern']) : request()->routeIs($item['pattern']))
                    @php($isActive = $matchesRoute && ! $patientActiveAssigned)
                    @php($patientActiveAssigned = $patientActiveAssigned || $isActive)
                    <a
                        href="{{ route($item['route']) }}"
                        class="patient-nav-link {{ $isActive ? 'is-active' : '' }}"
                        @if ($isActive) aria-current="page" @endif
                    >
                        <span class="patient-nav-icon">{!! $iconMap[$item['icon']] !!}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="patient-sidebar-promo">
                <div class="patient-sidebar-promo-body">
                    <div>
                        <strong>Perjalanan sehat untuk Bunda dan Si Kecil</strong>
                        <span>Pantau kehamilan Anda secara rutin dan nyaman.</span>
                    </div>
                </div>
                <a href="{{ route('patient.education.index') }}">Pelajari Lebih Lanjut</a>
            </div>

        </aside>

        <main class="patient-main">
            <section data-soft-nav-topbar>
            @if ($showTopbar)
            @if ($isPatientScheduleRoute)
            <header class="cb-topbar cb-topbar-fixed">
                <button type="button" class="cb-back" data-soft-nav-target="{{ route('patient.dashboard') }}">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    <span>Kembali</span>
                </button>
                <h1 class="cb-title">Jadwal</h1>
            </header>
            @else
            <header class="patient-topbar hb-shared-mobile-topbar {{ $showHeader ? '' : 'is-compact' }}">
                @if ($showHeader)
                    <div class="patient-topbar-title-wrap">
                        @if ($eyebrow)
                            <p class="patient-topbar-eyebrow hb-shared-topbar-kicker">{{ $eyebrow }}</p>
                        @endif
                        <h1 class="patient-topbar-title hb-shared-topbar-title">{{ $heading }}</h1>
                        @if ($description)
                            <p class="patient-topbar-description hb-shared-topbar-desc">{{ $description }}</p>
                        @endif
                    </div>
                @else
                    <span aria-hidden="true"></span>
                @endif
                <div class="patient-topbar-actions">
                    <button type="button" class="patient-topbar-notif-btn {{ $patientTopbarNotificationTotal > 0 ? 'has-alert' : '' }}" aria-label="Buka notifikasi" data-patient-notif-open>
                        <span class="patient-topbar-notif-icon">{!! $iconMap['bell'] !!}</span>
                        <span class="patient-topbar-notif-count" data-patient-topbar-notif-total @if ($patientTopbarNotificationTotal === 0) hidden @endif>{{ $patientTopbarNotificationTotal }}</span>
                    </button>
                    <a href="{{ route('patient.profile.show') }}" class="patient-topbar-menu-trigger" aria-label="Buka profil">
                        <img src="{{ $avatar }}" alt="Avatar pasien" class="patient-topbar-photo">
                    </a>
                    <details class="patient-topbar-profile">
                        <summary class="patient-topbar-summary" aria-label="Buka menu akun pasien">
                            <span class="patient-topbar-avatar">
                                <img src="{{ $avatar }}" alt="Avatar pasien">
                            </span>
                            <span class="patient-topbar-caret" aria-hidden="true"></span>
                        </summary>
                        <div class="patient-topbar-menu">
                            <div class="patient-topbar-meta">
                                <strong>{{ $portalPatient?->nama_lengkap }}</strong>
                                <small>{{ $portalPatient?->google_email ?? '-' }}</small>
                                <span class="patient-status-pill">{{ $portalPatient?->status === 'nonaktif' ? 'Tidak Aktif' : 'Pasien Aktif' }}</span>
                            </div>
                            <a href="{{ route('patient.profile.show') }}" class="patient-topbar-action">
                                <span class="patient-topbar-action-icon">{!! $iconMap['settings'] !!}</span>
                                <span>Pengaturan</span>
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="patient-topbar-action">
                                    <span class="patient-topbar-action-icon">{!! $iconMap['logout'] !!}</span>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            </header>
            @endif
            @endif
            </section>
            <section data-soft-nav-main>
                {{ $slot }}
            </section>
            <div data-soft-nav-sync="bottom-nav">
                <x-patient.mobile-bottom-nav :items="$patientMobileQuickItems" :icon-map="$iconMap" :is-menu-active="$isMenuShortcutActive" />
            </div>
        </main>
    </div>

    <template id="patient-soft-topbar-cari-bidan">
        <header class="cb-topbar">
            <button type="button" class="cb-back" data-soft-nav-target="{{ route('patient.dashboard') }}">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </button>
            <h1 class="cb-title">Cari Bidan</h1>
        </header>
    </template>

    <template id="patient-soft-main-skeleton-cari-bidan">
        <section class="cb-wrap" aria-label="Memuat daftar bidan">
            <section class="cb-search-panel">
                <div class="cb-search-wrap">
                    <span class="cb-search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
                    <input type="search" class="cb-search-input" placeholder="Cari nama bidan, email, atau nomor HP..." readonly>
                </div>
                <div class="cb-toolbar">
                    <p class="cb-count">Memuat data bidan...</p>
                    <button type="button" class="cb-filter-pill" aria-label="Filter bidan">
                        <span class="cb-filter-dot"></span>
                        <span>Semua</span>
                        <span class="cb-filter-chevron"></span>
                    </button>
                </div>
            </section>
            <section class="cb-grid cb-grid-soft">
                <article class="cb-skeleton">
                    <div class="cb-skeleton-line w-40"></div>
                    <div class="cb-skeleton-line w-70"></div>
                    <div class="cb-skeleton-line w-100"></div>
                    <div class="cb-skeleton-line w-70"></div>
                </article>
                <article class="cb-skeleton">
                    <div class="cb-skeleton-line w-40"></div>
                    <div class="cb-skeleton-line w-70"></div>
                    <div class="cb-skeleton-line w-100"></div>
                    <div class="cb-skeleton-line w-70"></div>
                </article>
            </section>
        </section>
    </template>

    <template id="patient-soft-topbar-jadwal">
        <header class="cb-topbar cb-topbar-fixed">
            <button type="button" class="cb-back" data-soft-nav-target="{{ route('patient.dashboard') }}">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </button>
            <h1 class="cb-title">Jadwal</h1>
        </header>
    </template>

    <template id="patient-soft-main-skeleton-jadwal">
        <section class="cb-wrap" aria-label="Memuat jadwal kontrol">
            <div class="ps-soft-skeleton-list">
                <article class="cb-skeleton">
                    <div class="cb-skeleton-line w-40"></div>
                    <div class="cb-skeleton-line w-70"></div>
                    <div class="cb-skeleton-line w-100"></div>
                </article>
                <article class="cb-skeleton">
                    <div class="cb-skeleton-line w-40"></div>
                    <div class="cb-skeleton-line w-70"></div>
                    <div class="cb-skeleton-line w-100"></div>
                </article>
                <article class="cb-skeleton">
                    <div class="cb-skeleton-line w-40"></div>
                    <div class="cb-skeleton-line w-70"></div>
                    <div class="cb-skeleton-line w-100"></div>
                </article>
            </div>
        </section>
    </template>

    <div class="patient-mobile-menu-modal" data-patient-menu-modal hidden>
        <div class="patient-mobile-menu-backdrop" data-patient-menu-close></div>
        <div class="patient-mobile-menu-sheet" role="dialog" aria-modal="true" aria-label="Menu pasien">
            <h3>Semua Menu</h3>
            <div class="patient-mobile-menu-list">
                @php($patientMobileActiveAssigned = false)
                @foreach ($patientMobileMenuItems as $item)
                    @php($matchesMobileRoute = is_array($item['pattern']) ? request()->routeIs(...$item['pattern']) : request()->routeIs($item['pattern']))
                    @php($isMobileActive = $matchesMobileRoute && ! $patientMobileActiveAssigned)
                    @php($patientMobileActiveAssigned = $patientMobileActiveAssigned || $isMobileActive)
                    <a href="{{ route($item['route']) }}" class="patient-mobile-menu-item {{ $isMobileActive ? 'is-active' : '' }}">
                        <span class="patient-mobile-menu-item-icon is-{{ $item['tone'] ?? 'pink' }}">{!! $iconMap[$item['icon']] !!}</span>
                        <span class="patient-mobile-menu-item-label">{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <a href="{{ route('patient.profile.show') }}" class="patient-mobile-menu-item">
                    <span class="patient-mobile-menu-item-icon is-slate">{!! $iconMap['settings'] !!}</span>
                    <span class="patient-mobile-menu-item-label">Pengaturan</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="patient-mobile-menu-item patient-mobile-menu-item-button">
                        <span class="patient-mobile-menu-item-icon is-slate">{!! $iconMap['logout'] !!}</span>
                        <span class="patient-mobile-menu-item-label">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="patient-mobile-notif-modal" data-patient-notif-modal hidden>
        <div class="patient-mobile-notif-backdrop" data-patient-notif-close></div>
        <div class="patient-mobile-notif-sheet" role="dialog" aria-modal="true" aria-label="Notifikasi pasien">
            <div class="patient-mobile-notif-head">
                <strong>Notifikasi</strong>
                <button type="button" class="patient-mobile-notif-close" aria-label="Tutup notifikasi" data-patient-notif-close>&times;</button>
            </div>
            <div class="patient-mobile-notif-list">
                @forelse ($patientTopbarNotifications as $notification)
                    <button
                        type="button"
                        class="siria-topbar-notification-item"
                        data-mark-patient-notif-read
                        data-notif-id="{{ $notification['id'] }}"
                        data-read-key="{{ $notification['read_key'] }}"
                        data-soft-nav-target="{{ $notification['soft_target'] }}"
                        @if ($notification['soft_preset'] !== '') data-soft-nav-preset="{{ $notification['soft_preset'] }}" @endif
                    >
                        <span class="siria-topbar-notification-item-icon">{!! $notifBellIcon !!}</span>
                        <span class="siria-topbar-notification-item-copy">
                            <strong>{{ $notification['label'] }}</strong>
                            <small>{{ $notification['desc'] }}</small>
                        </span>
                    </button>
                @empty
                    <div class="patient-mobile-notif-empty">
                        <span class="patient-mobile-notif-empty-icon" aria-hidden="true">{!! $notifBellIcon !!}</span>
                        <span class="patient-mobile-notif-empty-text">Belum ada notifikasi baru.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="hb-nav-loader" data-hb-nav-loader aria-hidden="true">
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

    <script>
        (function () {
            const wrap = document.getElementById('hb-global-alert-wrap');
            if (!wrap) return;

            function makeAlert(type, message, title) {
                const safeType = type === 'success' ? 'success' : 'error';
                const alert = document.createElement('div');
                alert.className = `hb-global-alert ${safeType}`;
                alert.innerHTML = `
                    <i class="fa-solid ${safeType === 'success' ? 'fa-circle-check' : 'fa-circle-xmark'} hb-global-alert-icon" aria-hidden="true"></i>
                    <div>
                        <p class="hb-global-alert-title">${title || (safeType === 'success' ? 'Success!' : 'Failed!')}</p>
                        <p class="hb-global-alert-message">${message || ''}</p>
                    </div>
                    <button type="button" class="hb-global-alert-close" aria-label="Tutup"><i class="fa-regular fa-circle-xmark"></i></button>
                `;
                alert.querySelector('.hb-global-alert-close')?.addEventListener('click', () => alert.remove());
                wrap.appendChild(alert);
                window.setTimeout(() => alert.remove(), 6000);
            }

            window.hbAlert = window.hbAlert || function (options) {
                if (!options) return;
                makeAlert(options.type, options.message, options.title);
            };

            const registrationStatus = @json(request()->query('registration'));
            if (registrationStatus === 'success') {
                makeAlert('success', 'Pendaftaran berhasil dikirim. Bidan akan meninjau permintaan Anda.', 'Success!');
            } else if (registrationStatus === 'failed') {
                makeAlert('error', 'Pendaftaran gagal dikirim. Coba lagi ya.', 'Failed!');
            }
            @if (session('status'))
                makeAlert('success', @json(session('status')), 'Success!');
            @endif
            @if ($errors->any())
                makeAlert('error', @json($errors->first()), 'Failed!');
            @endif

            if (registrationStatus === 'success' || registrationStatus === 'failed') {
                const url = new URL(window.location.href);
                url.searchParams.delete('registration');
                window.history.replaceState(null, document.title, url.pathname + (url.search ? '?' + url.searchParams.toString() : '') + url.hash);
            }
        })();

        document.querySelectorAll(
            '.patient-nav-link, .patient-mobile-menu-btn, .patient-sidebar-promo a, .patient-topbar-action, .patient-topbar-summary, .patient-topbar-menu-trigger, .patient-dashboard-btn, .patient-outline-btn, .patient-solid-btn, .patient-card-link, .patient-dashboard-icon-btn, .patient-dashboard-date, .patient-action-btn, .patient-action-card-link'
        ).forEach(function (item) {
            item.addEventListener('click', function () {
                item.classList.add('is-pressing');

                window.setTimeout(function () {
                    item.classList.remove('is-pressing');
                }, 260);
            });
        });

        var openPatientMenu = function () {
            var patientMenuModal = document.querySelector('[data-patient-menu-modal]');
            var patientMenuOpenButtons = document.querySelectorAll('[data-patient-menu-open]');
            if (!patientMenuModal) return;
            patientMenuModal.hidden = false;
            patientMenuOpenButtons.forEach(function (button) {
                button.classList.add('is-open');
            });
        };
        var closePatientMenu = function () {
            var patientMenuModal = document.querySelector('[data-patient-menu-modal]');
            var patientMenuOpenButtons = document.querySelectorAll('[data-patient-menu-open]');
            if (!patientMenuModal) return;
            patientMenuModal.hidden = true;
            patientMenuOpenButtons.forEach(function (button) {
                button.classList.remove('is-open');
            });
        };
        var openPatientNotif = function () {
            var patientNotifModal = document.querySelector('[data-patient-notif-modal]');
            if (!patientNotifModal) return;
            var readMap = {};
            try {
                readMap = JSON.parse(window.localStorage.getItem('patient_read_notifications') || '{}') || {};
            } catch (e) {
                readMap = {};
            }
            var notifList = patientNotifModal.querySelector('.patient-mobile-notif-list');
            var buttons = notifList ? notifList.querySelectorAll('[data-mark-patient-notif-read]') : [];
            buttons.forEach(function (button) {
                var readKey = button.getAttribute('data-read-key');
                if (readKey && readMap[readKey]) {
                    button.remove();
                }
            });
            var remaining = notifList ? notifList.querySelectorAll('[data-mark-patient-notif-read]').length : 0;
            var notifTotalEls = document.querySelectorAll('[data-patient-topbar-notif-total]');
            notifTotalEls.forEach(function (el) {
                el.textContent = String(remaining);
                el.hidden = remaining <= 0;
            });
            document.querySelectorAll('[data-patient-notif-open]').forEach(function (bell) {
                bell.classList.toggle('has-alert', remaining > 0);
            });
            if (notifList && remaining === 0 && !notifList.querySelector('.patient-mobile-notif-empty')) {
                notifList.innerHTML = '<div class="patient-mobile-notif-empty"><span class="patient-mobile-notif-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></span><span class="patient-mobile-notif-empty-text">Belum ada notifikasi baru.</span></div>';
            }
            patientNotifModal.hidden = false;
        };
        var closePatientNotif = function () {
            var patientNotifModal = document.querySelector('[data-patient-notif-modal]');
            if (!patientNotifModal) return;
            patientNotifModal.hidden = true;
        };
        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-patient-menu-open]')) {
                openPatientMenu();
            }
            if (event.target.closest('[data-patient-menu-close]')) {
                closePatientMenu();
            }
            if (event.target.closest('[data-patient-notif-open]')) {
                openPatientNotif();
            }
            if (event.target.closest('[data-patient-notif-close]')) {
                closePatientNotif();
            }
            var notifButton = event.target.closest('[data-mark-patient-notif-read]');
            if (notifButton) {
                var readKey = notifButton.getAttribute('data-read-key');
                var target = notifButton.getAttribute('data-soft-nav-target');
                var preset = notifButton.getAttribute('data-soft-nav-preset') || '';
                var notifTotalEls = document.querySelectorAll('[data-patient-topbar-notif-total]');
                var notifList = document.querySelector('.patient-mobile-notif-list');
                var notifItemCount = notifList ? notifList.querySelectorAll('[data-mark-patient-notif-read]').length : 0;
                event.preventDefault();

                var navigate = function () {
                    closePatientNotif();
                    if (target && typeof window.hbSoftNavigate === 'function') {
                        window.hbSoftNavigate(target, preset);
                    }
                };

                if (readKey) {
                    var readMap = {};
                    try {
                        readMap = JSON.parse(window.localStorage.getItem('patient_read_notifications') || '{}') || {};
                    } catch (e) {
                        readMap = {};
                    }
                    readMap[readKey] = true;
                    window.localStorage.setItem('patient_read_notifications', JSON.stringify(readMap));
                }
                notifButton.remove();
                notifTotalEls.forEach(function (notifTotalEl) {
                    var current = Number.parseInt(notifTotalEl.textContent || '0', 10);
                    var nextValue = Math.max(0, current - 1);
                    notifTotalEl.textContent = String(nextValue);
                    notifTotalEl.hidden = nextValue <= 0;
                });
                var hasUnread = Array.from(notifTotalEls).some(function (el) {
                    return Number.parseInt(el.textContent || '0', 10) > 0;
                });
                document.querySelectorAll('[data-patient-notif-open]').forEach(function (bell) {
                    bell.classList.toggle('has-alert', hasUnread);
                });
                if (notifList && notifItemCount <= 1) {
                    notifList.innerHTML = '<div class="patient-mobile-notif-empty"><span class="patient-mobile-notif-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></span><span class="patient-mobile-notif-empty-text">Belum ada notifikasi baru.</span></div>';
                }
                navigate();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closePatientMenu();
                closePatientNotif();
            }
        });

        // Fallback handler: ensure bottom nav buttons always trigger soft navigation.
        document.addEventListener('click', function (event) {
            var navButton = event.target.closest('.patient-mobile-nav [data-soft-nav-target]');
            if (!navButton) return;
            var target = navButton.getAttribute('data-soft-nav-target');
            if (!target) return;
            var preset = navButton.getAttribute('data-soft-nav-preset') || '';
            if (typeof window.hbSoftNavigate === 'function') {
                event.preventDefault();
                window.hbSoftNavigate(target, preset);
            }
        }, true);
    </script>
    <style>
        .cb-topbar {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 42px;
            margin-bottom: 10px;
        }
        .cb-topbar-fixed {
            position: sticky;
            top: calc(env(safe-area-inset-top, 0px) + 4px);
            z-index: 60;
            background: transparent;
            padding: 0;
            margin-bottom: 10px;
        }
        .cb-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 0;
            background: transparent;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            padding: 0;
        }
        .cb-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            color: #0f172a;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .cb-wrap {
            color: #334155;
        }
        .ps-soft-skeleton-list {
            display: grid;
            gap: 12px;
        }
        .cb-search-panel {
            background: transparent;
            border: 0;
            border-radius: 0;
            padding: 0;
        }
        .cb-search-wrap {
            position: relative;
        }
        .cb-search-input {
            width: 100%;
            height: 40px;
            border: 1px solid #d8dee7;
            border-radius: 12px;
            background: #fff;
            padding: 0 14px 0 38px;
            font-size: 15px;
            color: #64748b;
            outline: none;
        }
        .cb-search-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #9ca3af;
            pointer-events: none;
        }
        .cb-toolbar {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .cb-count {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            margin: 0;
        }
        .cb-filter-pill {
            border: 1px solid #ecb8d2;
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
            box-shadow: inset 0 1px 0 rgba(255,255,255,.28);
            border: 0;
        }
        .cb-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f472b6;
            display: inline-block;
            flex-shrink: 0;
        }
        .cb-filter-chevron {
            width: 8px;
            height: 8px;
            border-right: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(45deg) translateY(-1px);
        }
        .cb-grid {
            margin-top: 12px;
            display: grid;
            gap: 12px;
        }
        .cb-grid-soft {
            grid-template-columns: 1fr;
        }
        .cb-skeleton {
            background: #fff;
            border: 1px solid #f3c7dd;
            border-radius: 16px;
            padding: 14px;
        }
        .cb-skeleton-line {
            height: 12px;
            border-radius: 999px;
            background: linear-gradient(90deg, #fce7f3 25%, #fdf2f8 37%, #fce7f3 63%);
            background-size: 300% 100%;
            animation: cb-shimmer 1.2s infinite;
        }
        .cb-skeleton-line + .cb-skeleton-line {
            margin-top: 10px;
        }
        .cb-skeleton-line.w-40 { width: 40%; }
        .cb-skeleton-line.w-70 { width: 70%; }
        .cb-skeleton-line.w-100 { width: 100%; }
        @keyframes cb-shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
    </style>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js?v=5').catch(function () {});
            });
        }
    </script>
    <x-shared.instant-navigation-scripts />
    <script src="{{ asset('assets/js/sweetalert2@10.js') }}?v={{ file_exists(public_path('assets/js/sweetalert2@10.js')) ? filemtime(public_path('assets/js/sweetalert2@10.js')) : time() }}"></script>
    <script>
        window.Swal = window.Swal || window.Sweetalert2 || null;
    </script>
    <style>
        .swal2-container { z-index: 20050 !important; }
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
        .swal2-icon.swal2-success [class^='swal2-success-line'] { background-color: #e11d74 !important; }
        .swal2-icon.swal2-success .swal2-success-ring { border-color: rgba(225, 29, 116, 0.26) !important; }
        .swal2-icon.swal2-error {
            border-color: #fecdd3 !important;
            color: #be123c !important;
        }
        .swal2-icon.swal2-error [class^='swal2-x-mark-line'] { background-color: #be123c !important; }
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
        .cb-swal-title { color: #0f172a !important; font-weight: 900 !important; letter-spacing: -0.02em; }
        .cb-swal-text { color: #475569 !important; font-size: 1.02rem !important; line-height: 1.45 !important; font-weight: 600 !important; }
        .swal2-icon.swal2-success.cb-swal-icon { border-color: #f4b7d4 !important; color: #e11d74 !important; }
        .swal2-icon.swal2-success.cb-swal-icon [class^='swal2-success-line'] { background-color: #e11d74 !important; }
        .swal2-icon.swal2-success.cb-swal-icon .swal2-success-ring { border-color: rgba(225, 29, 116, 0.26) !important; }
        .swal2-icon.swal2-error.cb-swal-icon { border-color: #fecdd3 !important; color: #be123c !important; }
        .swal2-icon.swal2-error.cb-swal-icon [class^='swal2-x-mark-line'] { background-color: #be123c !important; }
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
    <x-shared.modern-datepicker-scripts />
</body>
</html>
