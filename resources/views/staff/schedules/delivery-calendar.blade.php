<x-layouts.staff
    title="Kalender Persalinan"
    heading="Kalender Persalinan"
    description="Pantau perkiraan persalinan pasien berdasarkan HPL kehamilan aktif."
    :show-topbar="false"
>
    <style>
        .siria-delivery-page {
            display: flex;
            flex-direction: column;
            gap: .5rem;
        }

        .siria-delivery-intro,
        .siria-delivery-filter-card,
        .siria-delivery-calendar-card,
        .siria-delivery-list-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .siria-delivery-intro {
            padding: .55rem .8rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(239,246,255,.98));
        }

        .siria-delivery-title {
            color: #0f172a;
            font-size: clamp(1.06rem, 1.2vw, 1.26rem);
            font-weight: 800;
        }

        .siria-delivery-subtitle {
            margin-top: .12rem;
            max-width: 58rem;
            color: #64748b;
            font-size: .74rem;
            line-height: 1.25;
        }

        .siria-delivery-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: .45rem;
        }

        .siria-delivery-summary-card {
            display: block;
            border-radius: .9rem;
            padding: .45rem .65rem;
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            text-decoration: none;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .siria-delivery-summary-card:hover {
            border-color: #93c5fd;
            box-shadow: 0 14px 30px rgba(255, 20, 147, 0.12);
            transform: translateY(-1px);
        }

        .siria-delivery-summary-card.is-active {
            border-color: #ff1493;
            box-shadow: 0 16px 34px rgba(255, 20, 147, 0.16);
        }

        .siria-delivery-summary-label {
            color: #64748b;
            font-size: .62rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .siria-delivery-summary-value {
            margin-top: .1rem;
            color: #0f172a;
            font-size: 1.12rem;
            font-weight: 800;
        }

        .siria-delivery-filter-card {
            padding: .55rem .7rem;
        }

        .siria-delivery-filter-form {
            display: grid;
            gap: .45rem;
            align-items: end;
        }

        .siria-delivery-field {
            display: flex;
            flex-direction: column;
            gap: .18rem;
        }

        .siria-delivery-label {
            color: #475569;
            font-size: .68rem;
            font-weight: 800;
        }

        .siria-delivery-input,
        .siria-delivery-select {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #0f172a;
            padding: .48rem .68rem;
            font-size: .78rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .siria-delivery-input:focus,
        .siria-delivery-select:focus {
            border-color: #ff1493;
            box-shadow: 0 0 0 4px rgba(255, 20, 147, 0.12);
        }

        .siria-delivery-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
        }

        .siria-delivery-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .8rem;
            padding: .48rem .72rem;
            font-size: .76rem;
            font-weight: 800;
            border: 1px solid transparent;
            text-decoration: none;
            transition: background .2s ease, border-color .2s ease, color .2s ease, box-shadow .2s ease;
        }

        .siria-delivery-btn-primary {
            background: #ff1493;
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-delivery-btn-secondary {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
        }

        .siria-delivery-btn.is-muted {
            background: #fff;
            border-color: #dbe1ea;
            color: #475569;
            box-shadow: none;
        }

        .siria-delivery-btn.is-active {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-delivery-actions .siria-delivery-btn:active {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, 0.18);
        }

        .siria-delivery-content-grid {
            display: grid;
            gap: .5rem;
        }

        .siria-delivery-card-head {
            padding: .62rem .8rem .44rem;
        }

        .siria-delivery-card-title {
            color: #0f172a;
            font-size: .88rem;
            font-weight: 800;
        }

        .siria-delivery-card-caption {
            margin-top: .1rem;
            color: #64748b;
            font-size: .68rem;
            line-height: 1.25;
        }

        .siria-delivery-calendar-weekdays,
        .siria-delivery-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
        }

        .siria-delivery-calendar-weekdays {
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .siria-delivery-calendar-weekdays span {
            padding: .3rem .22rem;
            color: #64748b;
            font-size: .58rem;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .siria-delivery-day,
        .siria-delivery-day-empty {
            min-height: 3.35rem;
            border-right: 1px solid #eef2f7;
            border-bottom: 1px solid #eef2f7;
            padding: .32rem;
        }

        .siria-delivery-day:nth-child(7n),
        .siria-delivery-day-empty:nth-child(7n) {
            border-right: 0;
        }

        .siria-delivery-day-empty {
            background: #f8fafc;
        }

        .siria-delivery-day.is-today {
            background: #eff6ff;
        }

        .siria-delivery-day-number {
            color: #0f172a;
            font-size: .7rem;
            font-weight: 800;
        }

        .siria-delivery-day-items {
            display: flex;
            flex-direction: column;
            gap: .16rem;
            margin-top: .16rem;
        }

        .siria-delivery-calendar-pill {
            overflow: hidden;
            border-radius: .42rem;
            background: #fdf2f8;
            color: #9d174d;
            padding: .15rem .27rem;
            font-size: .57rem;
            font-weight: 800;
            line-height: 1.15;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .siria-delivery-list {
            display: flex;
            flex-direction: column;
            gap: .42rem;
            padding: 0 .8rem .8rem;
        }

        .siria-delivery-item {
            display: grid;
            gap: .5rem;
            align-items: center;
            border-radius: .9rem;
            border: 1px solid #e2e8f0;
            background: #fff;
            padding: .55rem;
        }

        .siria-delivery-date-box {
            display: flex;
            min-height: 2.8rem;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: .75rem;
            background: #0f172a;
            color: #fff;
        }

        .siria-delivery-date-day {
            font-size: 1.05rem;
            font-weight: 800;
            line-height: 1;
        }

        .siria-delivery-date-month {
            margin-top: .08rem;
            font-size: .58rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .siria-delivery-name {
            color: #0f172a;
            font-size: .82rem;
            font-weight: 800;
        }

        .siria-delivery-muted {
            margin-top: .1rem;
            color: #64748b;
            font-size: .66rem;
            font-weight: 700;
        }

        .siria-delivery-badges {
            display: flex;
            flex-wrap: wrap;
            gap: .28rem;
        }

        .siria-delivery-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .24rem .46rem;
            font-size: .6rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .siria-delivery-status-overdue {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-delivery-status-today {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .siria-delivery-status-soon {
            background: #fef3c7;
            color: #92400e;
        }

        .siria-delivery-status-upcoming {
            background: #dcfce7;
            color: #15803d;
        }

        .siria-delivery-risk-low {
            background: #ecfdf5;
            color: #047857;
        }

        .siria-delivery-risk-medium {
            background: #ffedd5;
            color: #c2410c;
        }

        .siria-delivery-risk-high {
            background: #ffe4e6;
            color: #be123c;
        }

        .siria-delivery-detail-link {
            background: #fff;
            border-color: #dbe1ea;
            color: #334155;
        }

        .siria-delivery-empty {
            padding: .8rem .75rem;
            color: #64748b;
            text-align: center;
        }

        @media (min-width: 920px) {
            .siria-delivery-filter-form {
                grid-template-columns: minmax(0, 1.2fr) minmax(0, .8fr) minmax(0, .8fr) auto;
            }

            .siria-delivery-content-grid {
                grid-template-columns: minmax(0, 1.45fr) minmax(300px, .55fr);
                align-items: start;
            }

            .siria-delivery-list-card {
                display: flex;
                max-height: calc(100vh - 15rem);
                flex-direction: column;
                overflow: hidden;
            }

            .siria-delivery-list {
                min-height: 0;
                flex: 1 1 auto;
                overflow-y: auto;
            }

            .siria-delivery-item {
                grid-template-columns: 3.4rem minmax(0, 1fr);
            }
        }

        @media (min-width: 920px) and (max-height: 780px) {
            .siria-delivery-subtitle,
            .siria-delivery-card-caption {
                display: none;
            }

            .siria-delivery-intro {
                padding-block: .42rem;
            }

            .siria-delivery-summary-card {
                padding-block: .35rem;
            }

            .siria-delivery-filter-card {
                padding-block: .45rem;
            }

            .siria-delivery-day,
            .siria-delivery-day-empty {
                min-height: 2.95rem;
            }

            .siria-delivery-list-card {
                max-height: calc(100vh - 12.8rem);
            }
        }

        @media (max-width: 767px) {
            .siria-delivery-intro,
            .siria-delivery-filter-card,
            .siria-delivery-card-head,
            .siria-delivery-list {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .siria-delivery-actions,
            .siria-delivery-btn {
                width: 100%;
            }

            .siria-delivery-calendar-card {
                overflow: hidden;
            }

            .siria-delivery-calendar-weekdays,
            .siria-delivery-calendar-grid {
                min-width: 0;
                width: 100%;
            }

            .siria-delivery-calendar-weekdays span {
                padding: .28rem .08rem;
                font-size: .5rem;
                letter-spacing: .04em;
            }

            .siria-delivery-day,
            .siria-delivery-day-empty {
                min-height: 3.05rem;
                padding: .24rem .16rem;
            }

            .siria-delivery-day-number {
                font-size: .64rem;
            }

            .siria-delivery-calendar-pill {
                padding: .12rem .18rem;
                font-size: .5rem;
            }
        }
    </style>

    <div class="siria-delivery-page">
        <section class="siria-delivery-intro">
            <h2 class="siria-delivery-title">Kalender Persalinan</h2>
            <p class="siria-delivery-subtitle">Lihat perkiraan persalinan berdasarkan HPL, urutkan per bulan, dan pantau Jadwal ANC pasien yang sudah dekat dengan tanggal persalinan.</p>
        </section>

        @php
            $summaryQuery = ['bulan' => $filters['bulan']];

            if ($filters['q'] !== '') {
                $summaryQuery['q'] = $filters['q'];
            }

            if ($filters['risiko'] !== '') {
                $summaryQuery['risiko'] = $filters['risiko'];
            }

            $summaryCards = [
                ['key' => 'total', 'label' => 'Total HPL Aktif', 'value' => $summary['total']],
                ['key' => 'bulan_ini', 'label' => 'Bulan Ini', 'value' => $summary['this_month']],
                ['key' => 'next_30_days', 'label' => '30 Hari Lagi', 'value' => $summary['next_30_days']],
                ['key' => 'overdue', 'label' => 'Lewat HPL', 'value' => $summary['overdue']],
            ];
        @endphp

        <section class="siria-delivery-summary-grid">
            @foreach ($summaryCards as $card)
                <a
                    href="{{ route('staff.delivery-calendar.index', array_merge($summaryQuery, ['ringkasan' => $card['key']])) }}"
                    class="siria-delivery-summary-card {{ $filters['ringkasan'] === $card['key'] ? 'is-active' : '' }}"
                    aria-current="{{ $filters['ringkasan'] === $card['key'] ? 'true' : 'false' }}"
                >
                    <div class="siria-delivery-summary-label">{{ $card['label'] }}</div>
                    <div class="siria-delivery-summary-value">{{ $card['value'] }}</div>
                </a>
            @endforeach
        </section>

        <section class="siria-delivery-filter-card">
            <form method="GET" class="siria-delivery-filter-form" data-delivery-filter-form>
                <input type="hidden" name="ringkasan" value="{{ $filters['ringkasan'] }}">

                <label class="siria-delivery-field">
                    <span class="siria-delivery-label">Cari Pasien</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nama, NIK, atau nomor HP" class="siria-delivery-input">
                </label>

                <label class="siria-delivery-field">
                    <span class="siria-delivery-label">Bulan Kalender</span>
                    <input type="month" name="bulan" value="{{ $filters['bulan'] }}" class="siria-delivery-input">
                </label>

                <label class="siria-delivery-field">
                    <span class="siria-delivery-label">Risiko</span>
                    <select name="risiko" class="siria-delivery-select">
                        <option value="">Semua risiko</option>
                        <option value="rendah" @selected($filters['risiko'] === 'rendah')>Risiko Normal</option>
                        <option value="sedang" @selected($filters['risiko'] === 'sedang')>Risiko Sedang</option>
                        <option value="tinggi" @selected($filters['risiko'] === 'tinggi')>Risiko Tinggi</option>
                    </select>
                </label>

                <div class="siria-delivery-actions">
                    <button type="submit" class="siria-delivery-btn siria-delivery-btn-secondary {{ ! $filters['reset'] ? 'is-active' : '' }}" data-delivery-action-button data-delivery-submit>Semua</button>
                    <a href="{{ route('staff.delivery-calendar.index', ['reset' => 1]) }}" class="siria-delivery-btn siria-delivery-btn-secondary {{ $filters['reset'] ? 'is-active' : '' }}" data-delivery-action-button data-delivery-reset>Reset</a>
                </div>
            </form>
        </section>

        <div class="siria-delivery-content-grid">
            <section class="siria-delivery-calendar-card">
                <div class="siria-delivery-card-head">
                    <h3 class="siria-delivery-card-title">{{ $monthLabel }}</h3>
                    <p class="siria-delivery-card-caption">Kalender mengikuti bulan yang dipilih. Daftar HPL mengikuti kartu ringkasan aktif.</p>
                </div>

                <div class="siria-delivery-calendar-weekdays" aria-hidden="true">
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                    <span>Min</span>
                </div>

                <div class="siria-delivery-calendar-grid">
                    @for ($i = 0; $i < $leadingBlankDays; $i++)
                        <div class="siria-delivery-day-empty"></div>
                    @endfor

                    @foreach ($calendarDays as $day)
                        <article class="siria-delivery-day {{ $day['is_today'] ? 'is-today' : '' }}">
                            <div class="siria-delivery-day-number">{{ $day['date']->day }}</div>
                            <div class="siria-delivery-day-items">
                                @foreach ($day['deliveries'] as $delivery)
                                    <a href="{{ $delivery['href'] }}" class="siria-delivery-calendar-pill">{{ $delivery['patient']->nama_lengkap }}</a>
                                @endforeach
                            </div>
                        </article>
                    @endforeach

                    @for ($i = 0; $i < $trailingBlankDays; $i++)
                        <div class="siria-delivery-day-empty"></div>
                    @endfor
                </div>
            </section>

            <section class="siria-delivery-list-card">
                <div class="siria-delivery-card-head">
                    <h3 class="siria-delivery-card-title">{{ $activeSummary['title'] }}</h3>
                    <p class="siria-delivery-card-caption">{{ $activeSummary['caption'] }}</p>
                </div>

                @if ($deliveries->count())
                    <div class="siria-delivery-list">
                        @foreach ($deliveries as $delivery)
                            <article class="siria-delivery-item">
                                <div class="siria-delivery-date-box">
                                    <div class="siria-delivery-date-day">{{ $delivery['hpl']->day }}</div>
                                    <div class="siria-delivery-date-month">{{ $delivery['hpl']->translatedFormat('M') }}</div>
                                </div>
                                <div>
                                    <div class="siria-delivery-name">{{ $delivery['patient']->nama_lengkap }}</div>
                                    <div class="siria-delivery-muted">HPL {{ $delivery['hpl_label'] }} - HPHT {{ $delivery['hpht_label'] }}</div>
                                    <div class="siria-delivery-muted">{{ $delivery['weeks_label'] }} - {{ $delivery['patient']->no_hp ?: 'Nomor HP belum diisi' }}</div>
                                    <div class="siria-delivery-badges" style="margin-top:.42rem;">
                                        <span class="siria-delivery-badge {{ $delivery['status_class'] }}">{{ $delivery['status_label'] }}</span>
                                        <span class="siria-delivery-badge {{ $delivery['risk_class'] }}">{{ $delivery['risk_label'] }}</span>
                                        <a href="{{ $delivery['href'] }}" class="siria-delivery-btn siria-delivery-detail-link" style="padding:.28rem .5rem; font-size:.62rem;">Detail Pasien</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="siria-delivery-empty">Belum ada HPL yang cocok dengan filter saat ini.</div>
                @endif
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('[data-delivery-filter-form]');
            var submitButton = document.querySelector('[data-delivery-submit]');
            var resetButton = document.querySelector('[data-delivery-reset]');
            var actionButtons = Array.from(document.querySelectorAll('[data-delivery-action-button]'));

            if (!form) {
                return;
            }

            var setActiveButton = function (activeButton) {
                actionButtons.forEach(function (button) {
                    button.classList.toggle('is-active', button === activeButton);
                });
            };

            if (submitButton) {
                submitButton.addEventListener('click', function (event) {
                    event.preventDefault();
                    setActiveButton(submitButton);

                    window.setTimeout(function () {
                        form.submit();
                    }, 140);
                });
            }

            if (resetButton) {
                resetButton.addEventListener('click', function (event) {
                    event.preventDefault();
                    setActiveButton(resetButton);

                    window.setTimeout(function () {
                        window.location.href = resetButton.href;
                    }, 140);
                });
            }
        });
    </script>
</x-layouts.staff>
