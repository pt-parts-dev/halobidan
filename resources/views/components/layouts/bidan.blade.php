<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Area Bidan KIA Care' }}</title>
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
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <x-shared.client-timezone-script />
    <style>
        html,
        body {
            overflow-x: hidden;
        }

        img,
        svg,
        canvas,
        video {
            max-width: 100%;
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

        @media (max-width: 1023px) {
            main {
                min-width: 0;
                max-width: 100%;
            }

            main table {
                display: block;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden bg-slate-100 text-slate-900">
    <header class="border-b border-slate-200 bg-slate-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-rose-300">{{ $eyebrow ?? 'Panel Bidan' }}</p>
                <h1 class="mt-1 text-2xl font-semibold">{{ $heading ?? 'KIA Care' }}</h1>
                @isset($description)
                    <p class="mt-2 max-w-3xl text-sm text-slate-300">{{ $description }}</p>
                @endisset
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ url('admin') }}" class="rounded-2xl bg-white/10 px-4 py-3 text-sm font-semibold text-white">Filament Admin</a>
                <a href="{{ route('reports.index') }}" class="rounded-2xl bg-rose-500 px-4 py-3 text-sm font-semibold text-white">Laporan</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-white">Keluar</button>
                </form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:py-8">
        {{ $slot }}
    </main>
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
        if (window.location.search) {
            window.history.replaceState(null, document.title, window.location.pathname + window.location.hash);
        }
    </script>
    <x-shared.instant-navigation-scripts />
</body>
</html>
