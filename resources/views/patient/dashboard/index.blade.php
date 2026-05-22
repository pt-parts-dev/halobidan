<x-layouts.app
    title="Beranda Pasien"
    :heading="$patient?->nama_lengkap ?: 'Bunda'"
    eyebrow="Halo, Bunda"
    description="Bagaimana kabar hari ini?"
    :show-header="true"
>
    @php
        $dailyReminders = [
            ['title' => 'Minum Tablet Tambah Darah', 'time' => '10.00'],
            ['title' => 'Minum Vitamin', 'time' => '20.00'],
            ['title' => 'Minum Air Putih', 'time' => '2 Liter/Hari'],
        ];
    @endphp

    <style>
        .patient-portal-body,
        .patient-portal-body * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .patient-portal-body::-webkit-scrollbar,
        .patient-portal-body *::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .patient-topbar {
            display: flex !important;
            min-height: 8.15rem !important;
            border-bottom-left-radius: 1.8rem !important;
            border-bottom-right-radius: 1.8rem !important;
            padding-top: .74rem !important;
            padding-bottom: .7rem !important;
            align-items: flex-start !important;
            position: relative;
            z-index: 25;
        }

        .patient-topbar-title-wrap,
        .patient-topbar-actions {
            margin-top: 0 !important;
        }

        .patient-dashboard-classic {
            margin-top: 7.3rem;
            padding: 0 .35rem 5.45rem;
            display: grid;
            gap: .34rem;
            position: relative;
            z-index: 1;
            color: #111827;
            background: #f7f7f9;
        }

        .classic-card {
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 1.2rem;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.9) 100%);
            backdrop-filter: blur(6px);
            box-shadow:
                0 1px 1px rgba(17, 24, 39, 0.03),
                0 12px 30px rgba(17, 24, 39, 0.07),
                inset 0 1px 0 rgba(255, 255, 255, 0.75);
            transition: box-shadow .25s ease, transform .25s ease, border-color .25s ease;
        }

        .classic-card:hover {
            border-color: rgba(255, 146, 196, 0.45);
            box-shadow:
                0 4px 10px rgba(17, 24, 39, 0.06),
                0 20px 38px rgba(17, 24, 39, 0.11),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transform: none;
        }

        .pregnancy-card {
            border: 1px solid rgba(255, 188, 221, 0.55);
            background:
                radial-gradient(120% 120% at 0% 0%, rgba(255, 232, 244, 0.85) 0%, rgba(255, 255, 255, 0.95) 45%, #ffffff 100%);
            padding: .72rem .76rem .64rem;
            position: relative;
            z-index: 90;
            margin-top: -1.05rem;
            box-shadow:
                0 6px 16px rgba(255, 46, 130, 0.12),
                0 22px 40px rgba(17, 24, 39, 0.12);
        }

        .pregnancy-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 7rem;
            gap: .58rem;
            align-items: center;
        }

        .pregnancy-status {
            display: inline-flex;
            align-items: center;
            gap: .34rem;
            font-size: .72rem;
            color: #111827;
            font-weight: 700;
        }

        .pregnancy-status i {
            color: #ff2e82;
            font-size: .74rem;
        }

        .pregnancy-age {
            margin-top: .24rem;
            line-height: 1;
            display: flex;
            align-items: flex-end;
            gap: .15rem;
        }

        .pregnancy-age b {
            color: #ff2e82;
            font-size: 2.06rem;
            font-weight: 900;
        }

        .pregnancy-age span {
            font-size: .68rem;
            font-weight: 700;
            margin-bottom: .36rem;
        }

        .pregnancy-pill {
            margin-top: .48rem;
            display: inline-flex;
            border-radius: 999px;
            padding: .24rem .54rem;
            background: #ffe5f1;
            color: #ff2e82;
            font-size: .7rem;
            font-weight: 900;
        }

        .pregnancy-hpl {
            margin-top: .54rem;
            font-size: .75rem;
            font-weight: 600;
            color: #2f2f2f;
            display: flex;
            align-items: center;
            gap: .34rem;
        }

        .pregnancy-progress {
            margin-top: .5rem;
        }

        .pregnancy-progress-bar {
            width: 100%;
            height: .42rem;
            border-radius: 999px;
            background: #f9e7ef;
            overflow: hidden;
        }

        .pregnancy-progress-bar span {
            display: block;
            height: 100%;
            width: var(--w, 0%);
            border-radius: inherit;
            background: linear-gradient(90deg, #ff2e82, #ff69a6);
        }

        .pregnancy-remaining {
            margin-top: .3rem;
            font-size: .72rem;
            color: #4b5563;
            font-weight: 700;
        }

        .pregnancy-cta,
        .completion-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .34rem;
            padding: .34rem .74rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 46, 130, 0.14);
            background: linear-gradient(135deg, #ff2e82 0%, #ff5f9f 100%);
            color: #fff;
            font-size: .68rem;
            font-weight: 800;
            line-height: 1;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(255, 46, 130, 0.2);
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .pregnancy-cta:hover,
        .completion-cta:hover {
            color: #fff;
            filter: brightness(1.03);
            transform: none;
            box-shadow: 0 10px 20px rgba(255, 46, 130, 0.26);
        }

        .pregnancy-cta i {
            font-size: .6rem;
        }

        .pregnancy-baby-action {
            margin-top: .48rem;
            display: flex;
            justify-content: flex-end;
        }

        .pregnancy-baby img {
            width: 100%;
            display: block;
            filter: saturate(1.05);
        }

        .completion-card {
            padding: .56rem .66rem;
            background: #fff9fc;
            margin-top: 1rem;
        }

        .completion-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .completion-head h3 {
            margin: 0;
            font-size: .86rem;
            font-weight: 800;
        }

        .completion-head span {
            color: #ff2e82;
            font-size: .83rem;
            font-weight: 900;
        }

        .completion-bar {
            display: none;
        }

        .completion-bar span {
            display: block;
            width: var(--w, 0%);
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #ff2e82, #ff69a6);
        }

        .completion-note {
            margin: .28rem 0 0;
            color: #6b7280;
            font-size: .73rem;
            font-weight: 600;
        }

        .completion-row {
            margin-top: .28rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
        }

        .completion-cta { white-space: nowrap; }

        .growth-card {
            display: grid;
            grid-template-columns: 2.8rem minmax(0, 1fr) auto 1.5rem;
            gap: .52rem;
            align-items: center;
            padding: .58rem .66rem;
            background: #fff8fc;
        }

        .growth-metrics {
            display: flex;
            align-items: flex-start;
            gap: .58rem;
        }

        .growth-corn {
            font-size: 2.2rem;
            text-align: center;
        }

        .growth-title {
            margin: 0;
            font-size: .72rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .growth-label {
            margin-top: .24rem;
            font-size: .58rem;
            color: #111827;
            font-weight: 600;
        }

        .growth-label b {
            color: #ff2e82;
            font-size: .53rem;
            display: block;
            margin-top: .13rem;
        }

        .growth-stat b {
            display: block;
            font-size: .58rem;
            color: #6b7280;
            font-weight: 700;
            letter-spacing: .01em;
        }

        .growth-stat span {
            display: block;
            font-size: .7rem;
            font-weight: 800;
            min-width: 1rem;
            text-align: left;
        }

        .growth-arrow {
            width: 1.98rem;
            height: 1.98rem;
            min-width: 1.98rem;
            flex-shrink: 0;
            border-radius: 999px;
            border: 1px solid #ffd5e7;
            color: #ff2e82;
            display: grid;
            place-items: center;
            align-self: center;
            justify-self: end;
            margin-right: -.46rem;
            font-size: .98rem;
            line-height: 1;
            font-weight: 900;
            background: #fff;
        }

        .growth-arrow i {
            font-size: .9rem;
            line-height: 1;
        }

        .section-title {
            margin: .18rem .15rem 0;
            font-size: .64rem;
            font-weight: 900;
        }

        .track-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .5rem .3rem;
        }

        .track-item {
            text-decoration: none;
            color: inherit;
            text-align: center;
        }

        .track-icon {
            width: 3.16rem;
            height: 3.16rem;
            margin: 0 auto .35rem;
            border-radius: 999px;
            border: 1px solid #f8cadf;
            background: #ffeef6;
            color: #ff2e82;
            display: grid;
            place-items: center;
        }

        .track-icon i {
            font-size: 1.16rem;
        }

        .track-item span {
            display: block;
            font-size: .56rem;
            line-height: 1.16;
            font-weight: 800;
        }

        .double-card-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .34rem;
        }

        .mini-card {
            padding: .56rem .54rem;
            background: #fff;
            min-height: 8.6rem;
        }

        .mini-card-head {
            margin: 0;
            display: flex;
            align-items: center;
            gap: .34rem;
            font-size: .58rem;
            font-weight: 900;
        }

        .mini-card-head i {
            color: #ff2e82;
            font-size: .74rem;
        }

        .mini-card-date {
            margin-top: .4rem;
            color: #ff2e82;
            font-size: .48rem;
            font-weight: 900;
        }

        .mini-card-sub {
            margin-top: .22rem;
            color: #111827;
            font-size: .46rem;
            font-weight: 600;
        }

        .mini-card-foot {
            margin-top: .42rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ff2e82;
            font-size: .48rem;
            font-weight: 900;
        }

        .reminder-list {
            margin: 0;
            padding: .38rem 0 0;
            list-style: none;
            display: grid;
            gap: .3rem;
        }

        .reminder-item {
            display: grid;
            grid-template-columns: .72rem minmax(0, 1fr) .82rem;
            gap: .28rem;
            align-items: center;
        }

        .reminder-item i {
            color: #ff2e82;
            font-size: .64rem;
        }

        .reminder-item b {
            display: block;
            font-size: .48rem;
            line-height: 1.15;
            font-weight: 700;
        }

        .reminder-item span {
            display: block;
            margin-top: .08rem;
            color: #6b7280;
            font-size: .43rem;
            line-height: 1.15;
            font-weight: 600;
        }

        .reminder-check {
            width: .74rem;
            height: .74rem;
            border-radius: 999px;
            background: #ff2e82;
            color: #fff;
            display: grid;
            place-items: center;
            font-size: .44rem;
        }

        .tips-card {
            padding: .5rem .56rem;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 6.4rem;
            gap: .45rem;
            overflow: hidden;
            background: linear-gradient(135deg, #fff8fc 0%, #fff 70%);
        }

        .tips-head {
            margin: 0;
            display: flex;
            align-items: center;
            gap: .28rem;
            color: #ff2e82;
            font-size: .62rem;
            font-weight: 900;
        }

        .tips-text {
            margin: .22rem 0 0;
            color: #111827;
            font-size: .45rem;
            line-height: 1.35;
            font-weight: 600;
        }

        .tips-button {
            margin-top: .36rem;
            display: inline-flex;
            border-radius: 999px;
            padding: .28rem .75rem;
            text-decoration: none;
            color: #fff;
            background: linear-gradient(90deg, #ff2e82, #ff4f9a);
            font-size: .42rem;
            font-weight: 800;
        }

        .tips-image {
            margin: -.58rem -.64rem -.58rem 0;
            height: calc(100% + 1.16rem);
        }

        .tips-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .warning-card {
            background: #fff5fa;
            border-color: #f8cada;
            padding: .5rem .56rem;
            display: grid;
            grid-template-columns: .88rem minmax(0, 1fr) auto;
            gap: .4rem;
            align-items: center;
        }

        .warning-icon {
            width: .88rem;
            height: .88rem;
            border-radius: 999px;
            background: #ff2e82;
            color: #fff;
            display: grid;
            place-items: center;
            font-size: .56rem;
        }

        .warning-title {
            margin: 0;
            color: #ff2e82;
            font-size: .6rem;
            font-weight: 900;
        }

        .warning-text {
            margin: .14rem 0 0;
            color: #111827;
            font-size: .43rem;
            line-height: 1.25;
            font-weight: 600;
        }

        .warning-action {
            white-space: nowrap;
            text-decoration: none;
            border-radius: 999px;
            padding: .34rem .58rem;
            color: #fff;
            background: linear-gradient(90deg, #ff2e82, #ff4f9a);
            font-size: .43rem;
            font-weight: 800;
        }

        @media (max-width: 1024px) {
            .patient-topbar {
                display: flex !important;
            }
        }

        @media (max-width: 680px) {
            html,
            body {
                width: 100%;
                overflow-x: hidden !important;
                scrollbar-gutter: auto !important;
            }

            .patient-portal-body,
            .patient-main {
                height: 100dvh;
                overflow: hidden !important;
            }

            .patient-portal-shell,
            .patient-main {
                width: 100%;
                max-width: 100%;
            }

            .patient-main {
                padding-bottom: 0 !important;
            }

            .patient-main > section[data-soft-nav-topbar] {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                z-index: 40 !important;
            }

            .patient-main > section[data-soft-nav-topbar] > .patient-topbar.hb-shared-mobile-topbar {
                width: 100% !important;
                margin: 0 !important;
            }

            .patient-dashboard-classic {
                width: 100%;
                margin-left: 0;
                margin-right: 0;
                margin-top: 7.4rem;
                padding: 9.6rem 1rem 4.9rem;
                position: relative;
                z-index: 1;
                height: calc(100dvh - 7.4rem);
                overflow-y: auto;
                overflow-x: hidden;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
            }

            .patient-topbar {
                min-height: 8rem !important;
                padding-top: .72rem !important;
                padding-bottom: .66rem !important;
                align-items: flex-start !important;
                position: fixed !important;
                top: 0 !important;
                z-index: 45 !important;
            }

            .patient-topbar-title-wrap,
            .patient-topbar-actions {
                margin-top: 0 !important;
            }

            .growth-card {
                grid-template-columns: 2.5rem minmax(0, 1fr) auto auto 1.3rem;
                gap: .44rem;
            }

            .pregnancy-card {
                position: fixed;
                top: 4.25rem;
                left: 1rem;
                right: 1rem;
                z-index: 85;
                margin-top: 0;
            }
        }

        @media (hover: none), (pointer: coarse) {
            .classic-card,
            .pregnancy-cta,
            .completion-cta,
            .track-item,
            .mini-card,
            .warning-action,
            .tips-button {
                transition: none !important;
            }

            .classic-card:hover,
            .pregnancy-cta:hover,
            .completion-cta:hover,
            .track-item:hover,
            .mini-card:hover,
            .warning-action:hover,
            .tips-button:hover {
                transform: none !important;
                filter: none !important;
                box-shadow: inherit !important;
                border-color: inherit !important;
                color: inherit;
            }

            .pregnancy-card:hover,
            .completion-card:hover,
            .growth-card:hover {
                transform: none !important;
                border-color: initial !important;
                box-shadow:
                    0 1px 1px rgba(17, 24, 39, 0.03),
                    0 12px 30px rgba(17, 24, 39, 0.07),
                    inset 0 1px 0 rgba(255, 255, 255, 0.75) !important;
            }

            .pregnancy-card:hover {
                border-color: rgba(255, 188, 221, 0.55) !important;
                box-shadow:
                    0 6px 16px rgba(255, 46, 130, 0.12),
                    0 22px 40px rgba(17, 24, 39, 0.12) !important;
            }
        }
    </style>

        <article class="classic-card pregnancy-card">
            <div class="pregnancy-row">
                <div>
                    <div class="pregnancy-status">
                        Kehamilan Aktif
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    </div>
                    <div class="pregnancy-age">
                        <b id="pregnancy-weeks">-</b>
                        <span>Minggu</span>
                        <b id="pregnancy-days">-</b>
                        <span>Hari</span>
                    </div>
                    <div class="pregnancy-pill" id="pregnancy-trimester">-</div>
                    <div class="pregnancy-hpl"><i class="fa-regular fa-calendar" aria-hidden="true"></i> HPL : <span id="pregnancy-hpl">-</span></div>
                    <div class="pregnancy-progress">
                        <div class="pregnancy-progress-bar"><span id="pregnancy-progress-bar" style="--w: 0%;"></span></div>
                        <div class="pregnancy-remaining" id="pregnancy-remaining">
                            Belum ada data kehamilan, hubungi bidan untuk pemeriksaan!
                        </div>
                    </div>
                </div>
                <div class="pregnancy-baby">
                    <img src="{{ asset('assets/img/janin.png') }}" alt="Ilustrasi janin" loading="lazy">
                    <div class="pregnancy-baby-action" id="pregnancy-action">
                        <a href="{{ route('patient.visits.index') }}" class="pregnancy-cta">
                            Cari Bidan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </article>
    <section class="patient-dashboard-classic">
        <article class="classic-card completion-card">
            <div class="completion-head">
                <h3>Kelengkapan Data</h3>
                <span id="completion-percent">0%</span>
            </div>
            <div class="completion-bar"><span id="completion-bar" style="--w: 0%;"></span></div>
            <div class="completion-row">
                <p class="completion-note" id="completion-note">0/0 data utama sudah terisi</p>
                <span id="completion-action">
                    <a href="{{ route('patient.profile.show') }}" class="completion-cta">
                        Lengkapi Data<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </span>
            </div>
        </article>

        <article class="classic-card growth-card">
            <div class="growth-corn">🌽</div>
            <div>
                <h3 class="growth-title">Perkembangan Janin</h3>
                <div class="growth-label">Sebesar <b id="growth-size">Belum ada data ANC</b></div>
            </div>
            <div class="growth-metrics">
                <div class="growth-stat">
                    <b>TFU</b>
                    <span id="growth-tfu">-</span>
                </div>
                <div class="growth-stat">
                    <b>TBJ</b>
                    <span id="growth-tbj">-</span>
                </div>
            </div>
            <div class="growth-arrow"><i class="fa-solid fa-angle-right" aria-hidden="true"></i></div>
        </article>

        <h2 class="section-title">Pantau Kehamilan Hari Ini</h2>
        <section class="track-grid" aria-label="Pantau kehamilan hari ini">
            <a class="track-item" href="{{ route('patient.profile.show') }}">
                <div class="track-icon"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></div>
                <span>Catat Berat<br>Badan</span>
            </a>
            <a class="track-item" href="{{ route('patient.visits.index') }}">
                <div class="track-icon"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></div>
                <span>Catat Tekanan<br>Darah</span>
            </a>
            <a class="track-item" href="{{ route('patient.pregnancies.index') }}">
                <div class="track-icon"><i class="fa-solid fa-baby" aria-hidden="true"></i></div>
                <span>Gerakan<br>Janin</span>
            </a>
            <a class="track-item" href="{{ route('patient.examinations.index') }}">
                <div class="track-icon"><i class="fa-regular fa-clipboard" aria-hidden="true"></i></div>
                <span>Catat Keluhan<br>Hari Ini</span>
            </a>
            <a class="track-item" href="{{ route('patient.education.index') }}">
                <div class="track-icon"><i class="fa-solid fa-pills" aria-hidden="true"></i></div>
                <span>Konsumsi Vitamin<br>& Obat</span>
            </a>
            <a class="track-item" href="{{ route('patient.profile.show') }}">
                <div class="track-icon"><i class="fa-solid fa-droplet" aria-hidden="true"></i></div>
                <span>Asupan Air<br>Harian</span>
            </a>
        </section>

        <section class="double-card-grid">
            <article class="classic-card mini-card">
                <h4 class="mini-card-head"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Jadwal Kontrol Berikutnya</h4>
                <div class="mini-card-date" id="schedule-date">Belum dijadwalkan</div>
                <div class="mini-card-sub" id="schedule-time">08.00 WITA</div>
                <div class="mini-card-sub">ANC Rutin</div>
                <div class="mini-card-sub" id="schedule-midwife">Bidan Siti Aisyah</div>
                <div class="mini-card-foot">Lihat Semua Jadwal <i class="fa-solid fa-angle-right" aria-hidden="true"></i></div>
            </article>

            <article class="classic-card mini-card">
                <h4 class="mini-card-head"><i class="fa-regular fa-bell" aria-hidden="true"></i> Pengingat Hari Ini</h4>
                <ul class="reminder-list">
                    @foreach ($dailyReminders as $reminder)
                        <li class="reminder-item">
                            <i class="fa-regular fa-clipboard" aria-hidden="true"></i>
                            <div>
                                <b>{{ $reminder['title'] }}</b>
                                <span>{{ $reminder['time'] }}</span>
                            </div>
                            <span class="reminder-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                        </li>
                    @endforeach
                </ul>
                <div class="mini-card-foot">Lihat Semua Pengingat <i class="fa-solid fa-angle-right" aria-hidden="true"></i></div>
            </article>
        </section>

        <article class="classic-card tips-card">
            <div>
                <h4 class="tips-head"><i class="fa-regular fa-lightbulb" aria-hidden="true"></i> Tips Kehamilan Hari Ini</h4>
                <p class="tips-text" id="tips-text">Perbanyak konsumsi protein dan sayuran hijau untuk mendukung perkembangan janin secara optimal.</p>
                <a href="{{ route('patient.education.index') }}" class="tips-button">Baca Selengkapnya</a>
            </div>
            <div class="tips-image">
                <img src="{{ asset('assets/img/pregnancy-tips.jpg') }}" alt="Tips kehamilan" loading="lazy" onerror="this.src='{{ asset('assets/img/janin.png') }}'">
            </div>
        </article>

        <article class="classic-card warning-card">
            <div class="warning-icon"><i class="fa-solid fa-exclamation" aria-hidden="true"></i></div>
            <div>
                <h4 class="warning-title">Waspada Tanda Bahaya</h4>
                <p class="warning-text">Kenali tanda bahaya kehamilan sejak dini untuk keselamatan ibu dan janin.</p>
            </div>
            <a class="warning-action" href="tel:+620000000000">Hubungi Bidan / Darurat</a>
        </article>
    </section>
    <script>
        (() => {
            const refreshIntervalMs = 15000;
            let pollTimer = null;
            let activeRequest = null;

            const setText = (id, value) => {
                const el = document.getElementById(id);
                if (el) el.textContent = value ?? '';
            };

            const setProgress = (id, value) => {
                const el = document.getElementById(id);
                if (el) el.style.setProperty('--w', `${value ?? 0}%`);
            };

            const applyDashboardData = (data) => {
                if (!data) return;

                setText('pregnancy-weeks', data.pregnancy?.weeks ?? '-');
                setText('pregnancy-days', data.pregnancy?.days ?? '-');
                setText('pregnancy-trimester', data.pregnancy?.trimester ?? '-');
                setText('pregnancy-hpl', data.pregnancy?.hpl_text ?? '-');
                setText('pregnancy-remaining', data.pregnancy?.remaining_text ?? '');
                setProgress('pregnancy-progress-bar', data.pregnancy?.progress ?? 0);

                setText('completion-percent', `${data.completion?.percent ?? 0}%`);
                setText('completion-note', `${data.completion?.filled ?? 0}/${data.completion?.total ?? 0} data utama sudah terisi`);
                setProgress('completion-bar', data.completion?.percent ?? 0);

                if ((data.completion?.percent ?? 0) >= 100) {
                    const completionAction = document.getElementById('completion-action');
                    if (completionAction) completionAction.innerHTML = '';
                }

                setText('growth-size', data.growth?.size ?? 'Belum ada data ANC');
                setText('growth-tfu', data.growth?.tfu ?? '-');
                setText('growth-tbj', data.growth?.tbj ?? '-');

                setText('schedule-date', data.schedule?.date ?? 'Belum dijadwalkan');
                setText('schedule-time', data.schedule?.time ?? '08.00 WITA');
                setText('schedule-midwife', data.schedule?.midwife_name ?? 'Bidan Siti Aisyah');
                setText('tips-text', data.tips?.text ?? '');

                if (data.has_active_pregnancy) {
                    const pregnancyAction = document.getElementById('pregnancy-action');
                    if (pregnancyAction) pregnancyAction.innerHTML = '';
                }
            };

            const fetchDashboardData = () => {
                if (document.hidden) return;
                if (activeRequest) {
                    activeRequest.abort();
                }
                activeRequest = new AbortController();

                fetch('{{ route('patient.dashboard.data') }}', {
                    headers: { Accept: 'application/json' },
                    signal: activeRequest.signal,
                })
                .then((response) => (response.ok ? response.json() : null))
                .then((data) => {
                    applyDashboardData(data);
                })
                .catch((error) => {
                    if (error?.name === 'AbortError') return;
                })
                .finally(() => {
                    activeRequest = null;
                });
            };

            const startPolling = () => {
                if (pollTimer) return;
                pollTimer = window.setInterval(fetchDashboardData, refreshIntervalMs);
            };

            const stopPolling = () => {
                if (!pollTimer) return;
                window.clearInterval(pollTimer);
                pollTimer = null;
            };

            fetchDashboardData();
            startPolling();

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopPolling();
                    if (activeRequest) {
                        activeRequest.abort();
                        activeRequest = null;
                    }
                    return;
                }
                fetchDashboardData();
                startPolling();
            });

            window.addEventListener('focus', fetchDashboardData);
            window.addEventListener('beforeunload', () => {
                stopPolling();
                if (activeRequest) {
                    activeRequest.abort();
                    activeRequest = null;
                }
            });
        })();
    </script>
</x-layouts.app>
