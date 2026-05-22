@props([
    'title' => 'Halo Bidan',
    'siriaStyles' => false,
])
@php
    $enableBidanSoftNav = request()->routeIs('bidan.dashboard', 'bidan.shell', 'staff.anc.index');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}?v={{ file_exists(public_path('manifest.webmanifest')) ? filemtime(public_path('manifest.webmanifest')) : time() }}">
    <meta name="theme-color" content="#ec1686">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}?v={{ file_exists(public_path('assets/vendor/fontawesome/css/all.min.css')) ? filemtime(public_path('assets/vendor/fontawesome/css/all.min.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ file_exists(public_path('assets/css/style.css')) ? filemtime(public_path('assets/css/style.css')) : time() }}">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <x-shared.client-timezone-script />
    @if ($siriaStyles)
        <link rel="stylesheet" href="{{ asset('css/siria.css') }}?v={{ file_exists(public_path('css/siria.css')) ? filemtime(public_path('css/siria.css')) : time() }}">
        @if (file_exists(public_path('css/siria.css')))
            <style>{!! file_get_contents(public_path('css/siria.css')) !!}</style>
        @endif
    @endif
</head>
<body
    class="min-h-screen overflow-x-hidden bg-[linear-gradient(135deg,#fff8fb_0%,#fff4f7_38%,#fffafd_100%)] text-slate-900"
    @if ($enableBidanSoftNav)
        data-soft-nav-enabled="1"
        data-soft-nav-content-selector="[data-soft-nav-content]"
        data-soft-nav-sync-selector="[data-soft-nav-sync]"
        data-soft-nav-shell-url="{{ route('bidan.shell') }}"
    @endif
>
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
        .hb-global-alert-wrap {
            position: fixed;
            top: 1rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100100;
            width: min(680px, calc(100vw - 1.5rem));
            display: grid;
            gap: 0.65rem;
            pointer-events: none;
        }

        .hb-global-alert {
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            border-radius: 1rem;
            border: 1px solid transparent;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 0.9rem 1rem;
            box-shadow:
                0 12px 34px rgba(15, 23, 42, 0.12),
                0 2px 10px rgba(244, 114, 182, 0.08);
            animation: hbAlertIn .28s cubic-bezier(.22, .61, .36, 1);
        }

        .hb-global-alert.success {
            border-color: rgba(76, 175, 116, 0.28);
            background:
                linear-gradient(130deg, rgba(246, 255, 248, 0.96) 0%, rgba(255, 255, 255, 0.88) 100%);
        }

        .hb-global-alert.error {
            border-color: rgba(239, 116, 104, 0.34);
            background:
                linear-gradient(130deg, rgba(255, 245, 245, 0.96) 0%, rgba(255, 255, 255, 0.88) 100%);
        }

        .hb-global-alert-icon {
            margin-top: 0.1rem;
            font-size: 1rem;
        }

        .hb-global-alert.success .hb-global-alert-icon {
            color: #33a852;
        }

        .hb-global-alert.error .hb-global-alert-icon {
            color: #d84a4a;
        }

        .hb-global-alert-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            line-height: 1.2;
            color: #1f2937;
        }

        .hb-global-alert-message {
            margin: 0.25rem 0 0;
            font-size: 0.92rem;
            color: #6b7280;
            line-height: 1.45;
        }

        .hb-global-alert-action {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.6rem;
            padding: 0.42rem 0.74rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(219, 39, 119, 0.2);
            color: #be185d;
            background: rgba(255, 255, 255, 0.82);
            transition: .2s ease;
        }

        .hb-global-alert-action:hover {
            color: #9d174d;
            background: #fff;
            box-shadow: 0 6px 14px rgba(190, 24, 93, 0.12);
        }

        .hb-global-alert-close {
            margin-left: auto;
            border: 0;
            width: 1.9rem;
            height: 1.9rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.75);
            color: #6b7280;
            font-size: 0.88rem;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            transition: .2s ease;
        }

        .hb-global-alert-close:hover {
            background: #fff;
            color: #374151;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
        }

        @keyframes hbAlertIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <div id="hb-global-alert-wrap" class="hb-global-alert-wrap"></div>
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
    {{ $slot }}
    <script>
        (function () {
            const wrap = document.getElementById('hb-global-alert-wrap');
            if (!wrap) return;

            function makeAlert(type, message, title, actionLabel, actionUrl, actionTarget) {
                const safeType = type === 'success' ? 'success' : 'error';
                const safeTarget = actionTarget === '_blank' ? '_blank' : '_self';
                const actionHtml = actionLabel && actionUrl
                    ? `<a class="hb-global-alert-action" href="${actionUrl}" target="${safeTarget}" rel="noopener noreferrer"><i class="fa-regular fa-envelope"></i>${actionLabel}</a>`
                    : '';
                const alert = document.createElement('div');
                alert.className = `hb-global-alert ${safeType}`;
                alert.innerHTML = `
                    <i class="fa-solid ${safeType === 'success' ? 'fa-circle-check' : 'fa-circle-xmark'} hb-global-alert-icon" aria-hidden="true"></i>
                    <div>
                        <p class="hb-global-alert-title">${title || (safeType === 'success' ? 'Success!' : 'Failed!')}</p>
                        <p class="hb-global-alert-message">${message || ''}</p>
                        ${actionHtml}
                    </div>
                    <button type="button" class="hb-global-alert-close" aria-label="Tutup"><i class="fa-regular fa-circle-xmark"></i></button>
                `;

                const closeBtn = alert.querySelector('.hb-global-alert-close');
                closeBtn?.addEventListener('click', () => alert.remove());
                wrap.appendChild(alert);
                window.dispatchEvent(new CustomEvent('hb:alert-shown'));

                window.setTimeout(() => {
                    alert.remove();
                }, 6000);
            }

            window.hbAlert = function (options) {
                if (!options) return;
                makeAlert(options.type, options.message, options.title, options.actionLabel, options.actionUrl, options.actionTarget);
            };

            @if (session('status'))
                makeAlert(
                    'success',
                    @json(session('status')),
                    'Success!',
                    @json(session('registration_success') ? 'Cek Email' : null),
                    @json(session('registration_success') ? session('email_check_url') : null)
                );
            @endif
            @if ($errors->any())
                makeAlert('error', @json($errors->first()), 'Failed!');
            @endif
        })();
    </script>
    <x-shared.instant-navigation-scripts />
</body>
</html>
