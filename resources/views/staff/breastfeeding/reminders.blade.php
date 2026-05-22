<x-layouts.staff
    title="Reminder & Follow Up"
    heading="Reminder & Follow Up"
    description="Pantau ANC, edukasi ASI, konsumsi tablet tambah darah, kesiapan menyusui, dan tindak lanjut pasien dalam satu halaman."
    :show-topbar="false"
>
    <style>
        .reminder-page {
            --pink: #ff1493;
            --pink2: #ff4fa3;
            --soft-pink: #fff0f7;
            --dark: #1f2a44;
            --text: #5f6b85;
            --line: #edf1f7;
            --bg: #f7f8fc;
            --red: #ff5c7c;
            --orange: #ff9f43;
            --green: #2ecc71;
            --blue: #4b7bec;
            --purple: #9b59b6;
            display: grid;
            gap: 12px;
            border-radius: 20px;
            background: var(--bg);
            padding: 14px;
            color: var(--dark);
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", sans-serif;
        }

        .reminder-page * {
            box-sizing: border-box;
        }

        .reminder-header {
            border: 1px solid #ffe0ef;
            border-radius: 18px;
            background: linear-gradient(135deg, #fff, #fff6fb);
            padding: 14px 16px;
            box-shadow: 0 10px 30px rgba(255, 20, 147, .08);
        }

        .reminder-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .reminder-title {
            margin-bottom: 4px;
            color: var(--dark);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: 0;
        }

        .reminder-desc {
            max-width: 760px;
            color: var(--text);
            font-size: 13px;
            line-height: 1.35;
        }

        .export-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 0;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--pink), var(--pink2));
            color: #fff;
            padding: 10px 16px;
            box-shadow: 0 10px 25px rgba(255, 20, 147, .25);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform .3s ease;
        }

        .export-btn:hover,
        .export-btn:focus-visible {
            transform: translateY(-3px);
            outline: none;
        }

        .export-btn.is-clicked {
            box-shadow: 0 0 0 3px rgba(255, 20, 147, .26), 0 10px 24px rgba(255, 20, 147, .22);
            filter: saturate(1.1);
            transform: translateY(0) scale(.98);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
        }

        .stat-card {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            column-gap: 10px;
            overflow: hidden;
            position: relative;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            padding: 10px 12px;
            color: inherit;
            text-decoration: none;
            cursor: pointer;
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .stat-card:hover,
        .stat-card:focus-within {
            border-color: var(--pink);
            box-shadow: 0 0 0 2px rgba(255, 20, 147, .18), 0 12px 28px rgba(255, 20, 147, .12);
            transform: translateY(-4px);
        }

        .stat-card:active,
        .stat-card.is-clicked {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(255, 20, 147, .26), 0 12px 28px rgba(255, 20, 147, .14);
            transform: translateY(0) scale(.98);
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            grid-row: span 2;
            width: 40px;
            height: 40px;
            margin-bottom: 0;
            border-radius: 12px;
            color: #fff;
            font-size: 17px;
        }

        .bg-red { background: linear-gradient(135deg, #ff758c, #ff5c7c); }
        .bg-orange { background: linear-gradient(135deg, #ffb347, #ff9f43); }
        .bg-blue { background: linear-gradient(135deg, #6ea8ff, #4b7bec); }
        .bg-green { background: linear-gradient(135deg, #42d392, #2ecc71); }
        .bg-purple { background: linear-gradient(135deg, #c084fc, #9b59b6); }

        .stat-label {
            margin-bottom: 2px;
            color: #7b879f;
            font-size: 12px;
            line-height: 1.2;
        }

        .stat-value {
            color: var(--dark);
            font-size: 24px;
            font-weight: 800;
            line-height: 1;
        }

        .reminder-main-grid {
            display: grid;
            gap: 12px;
        }

        .reminder-section {
            display: grid;
            align-content: start;
            gap: 10px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--dark);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0;
        }

        .reminder-card {
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
            padding: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .03);
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .reminder-card:hover,
        .reminder-card:focus-within {
            border-color: var(--pink);
            box-shadow: 0 0 0 2px rgba(255, 20, 147, .18), 0 14px 32px rgba(255, 20, 147, .14);
            transform: translateY(-3px);
        }

        .reminder-top {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .patient-box h3 {
            margin: 0 0 3px;
            color: var(--dark);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0;
        }

        .patient-info {
            color: #6c7890;
            font-size: 12.5px;
            line-height: 1.35;
        }

        .badges {
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 6px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }

        .badge-red {
            background: #ffe8ed;
            color: #d7264d;
        }

        .badge-orange {
            background: #fff1df;
            color: #d98200;
        }

        .badge-green {
            background: #e9fff2;
            color: #1e9e5a;
        }

        .badge-blue {
            background: #e9f1ff;
            color: #3366cc;
        }

        .badge-purple {
            background: #f5eafe;
            color: #8e44ad;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-top: 10px;
        }

        .detail-box {
            border: 1px solid #eef1f8;
            border-radius: 14px;
            background: #fafbff;
            padding: 10px;
        }

        .detail-title {
            margin-bottom: 4px;
            color: #8a94a8;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .detail-value {
            color: var(--dark);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.25;
        }

        .action-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(31, 42, 68, .08);
            transition: transform .3s ease, opacity .3s ease, box-shadow .3s ease, filter .3s ease;
        }

        .btn-detail { background: linear-gradient(135deg, #5b8cff, #4b7bec); }
        .btn-wa { background: linear-gradient(135deg, #42d392, #2ecc71); }
        .btn-edukasi { background: linear-gradient(135deg, #ff7eb3, #ff1493); }
        .btn-jadwal { background: linear-gradient(135deg, #ffb347, #ff9f43); }

        .btn-action:hover,
        .btn-action:focus-visible {
            box-shadow: 0 0 0 2px rgba(255, 20, 147, .2), 0 12px 24px rgba(255, 20, 147, .18);
            filter: saturate(1.08);
            transform: translateY(-2px);
            outline: none;
        }

        .btn-action:active,
        .export-btn:active {
            transform: translateY(0) scale(.98);
        }

        .btn-action.is-clicked {
            box-shadow: 0 0 0 3px rgba(255, 20, 147, .26), 0 12px 24px rgba(255, 20, 147, .18);
            filter: saturate(1.12);
            transform: translateY(0) scale(.98);
        }

        .btn-action.is-disabled {
            opacity: .52;
            cursor: not-allowed;
            transform: none;
        }

        .alert-box {
            margin-top: 10px;
            border: 1px solid #ffd8e6;
            border-radius: 14px;
            background: #fff5f7;
            color: #d7264d;
            padding: 10px;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.35;
        }

        .reminder-empty {
            border: 1px dashed #ffd1e5;
            border-radius: 16px;
            background: #fff;
            color: var(--text);
            padding: 16px;
            text-align: center;
            font-weight: 700;
        }

        .reminder-more {
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            padding: 10px 12px;
            transition: border-color .3s ease, box-shadow .3s ease;
        }

        .reminder-more:hover,
        .reminder-more:focus-within {
            border-color: var(--pink);
            box-shadow: 0 0 0 2px rgba(255, 20, 147, .16), 0 12px 28px rgba(255, 20, 147, .1);
        }

        .reminder-more > summary {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--dark);
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            list-style: none;
        }

        .reminder-more > summary::-webkit-details-marker {
            display: none;
        }

        .reminder-more-list {
            display: grid;
            gap: 10px;
            margin-top: 10px;
        }

        @media (min-width: 1100px) {
            .reminder-main-grid {
                grid-template-columns: minmax(0, 1.28fr) minmax(340px, .72fr);
            }

            .reminder-main-grid .reminder-section:first-child .reminder-card {
                min-height: 0;
            }

            .reminder-main-grid .reminder-section:nth-child(2) .detail-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .reminder-page {
                padding: 12px;
                border-radius: 20px;
            }

            .reminder-header,
            .reminder-card {
                padding: 14px;
                border-radius: 18px;
            }

            .reminder-title {
                font-size: 22px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .badges {
                justify-content: flex-start;
            }
        }
    </style>

    @php
        $urgentReminder = $schedules->firstWhere('status_key', 'overdue') ?? $schedules->first();
        $otherReminders = $urgentReminder
            ? $schedules->reject(fn ($schedule) => $schedule['id'] === $urgentReminder['id'])->take(3)
            : collect();
        $statusBadges = [
            'overdue' => 'badge-red',
            'today' => 'badge-green',
            'tomorrow' => 'badge-orange',
            'upcoming' => 'badge-blue',
        ];
        $riskBadges = [
            'risk-high' => 'badge-red',
            'risk-medium' => 'badge-orange',
            'risk-low' => 'badge-green',
        ];
        $statCards = [
            ['label' => 'ANC Terlambat', 'value' => $summary['overdue'] ?? 0, 'icon' => 'fa-calendar-xmark', 'tone' => 'bg-red', 'href' => route('staff.schedules.index')],
            ['label' => 'Edukasi Belum Dibuka', 'value' => $summary['education_unopened'] ?? 0, 'icon' => 'fa-book-open', 'tone' => 'bg-orange', 'href' => route('staff.breastfeeding.materials')],
            ['label' => 'Kesiapan ASI Rendah', 'value' => $summary['readiness_low'] ?? 0, 'icon' => 'fa-brain', 'tone' => 'bg-purple', 'href' => route('staff.breastfeeding.readiness')],
            ['label' => 'TTD Belum Checklist', 'value' => $summary['ttd_pending'] ?? 0, 'icon' => 'fa-pills', 'tone' => 'bg-green', 'href' => route('staff.visits.index', ['show' => 'all'])],
        ];
    @endphp

    <div class="reminder-page">
        <section class="reminder-header">
            <div class="reminder-header-top">
                <div>
                    <div class="reminder-title">
                        <i class="fa-solid fa-bell" aria-hidden="true"></i>
                        Reminder & Follow Up
                    </div>
                    <div class="reminder-desc">
                        Pantau ANC, edukasi ASI, konsumsi tablet tambah darah, kesiapan menyusui, dan tindak lanjut pasien dalam satu halaman.
                    </div>
                </div>

                <button type="button" class="export-btn" data-reminder-export>
                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                    Export Laporan
                </button>
            </div>
        </section>

        <section class="stats-grid" aria-label="Statistik reminder">
            @foreach ($statCards as $stat)
                <a class="stat-card" href="{{ $stat['href'] }}" aria-label="Buka {{ $stat['label'] }}">
                    <div class="stat-icon {{ $stat['tone'] }}">
                        <i class="fa-solid {{ $stat['icon'] }}" aria-hidden="true"></i>
                    </div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                    <div class="stat-value">{{ $stat['value'] }}</div>
                </a>
            @endforeach
        </section>

        <div class="reminder-main-grid">
            <section class="reminder-section">
                <div class="section-title">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    Reminder Mendesak
                </div>

                @if ($urgentReminder)
                    <article class="reminder-card">
                        <div class="reminder-top">
                            <div class="patient-box">
                                <h3>{{ $urgentReminder['patient_name'] }}</h3>
                                <div class="patient-info">{{ $urgentReminder['patient_meta'] }}</div>
                            </div>

                            <div class="badges">
                                <span class="badge {{ $statusBadges[$urgentReminder['status_key']] ?? 'badge-blue' }}">
                                    {{ $urgentReminder['status_label'] }}
                                </span>
                                <span class="badge badge-orange">{{ $urgentReminder['hemoglobin_label'] }}</span>
                                <span class="badge {{ $riskBadges[$urgentReminder['risk_class']] ?? 'badge-blue' }}">
                                    {{ $urgentReminder['breastfeeding_readiness'] === 'Rendah' ? 'ASI Rendah' : $urgentReminder['risk_label'] }}
                                </span>
                            </div>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-box">
                                <div class="detail-title">Jadwal ANC</div>
                                <div class="detail-value">{{ $urgentReminder['date_label'] }} - {{ $urgentReminder['time_label'] }}</div>
                            </div>
                            <div class="detail-box">
                                <div class="detail-title">Progress Edukasi</div>
                                <div class="detail-value">{{ $urgentReminder['education_progress'] }}%</div>
                            </div>
                            <div class="detail-box">
                                <div class="detail-title">Quiz Edukasi</div>
                                <div class="detail-value">{{ $urgentReminder['quiz_status'] }}</div>
                            </div>
                            <div class="detail-box">
                                <div class="detail-title">Kesiapan ASI</div>
                                <div class="detail-value">{{ $urgentReminder['breastfeeding_readiness'] }}</div>
                            </div>
                            <div class="detail-box">
                                <div class="detail-title">Tablet Tambah Darah</div>
                                <div class="detail-value">{{ $urgentReminder['ttd_status'] }}</div>
                            </div>
                            <div class="detail-box">
                                <div class="detail-title">Reminder Terakhir</div>
                                <div class="detail-value">{{ $urgentReminder['last_reminder_label'] }}</div>
                            </div>
                        </div>

                        <div class="alert-box">
                            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                            {{ $urgentReminder['alert_text'] }}
                        </div>

                        <div class="action-group">
                            <a class="btn-action btn-detail" href="{{ $urgentReminder['patient_href'] }}">
                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                                Detail Pasien
                            </a>
                            <a class="btn-action btn-edukasi" href="{{ route('staff.breastfeeding.materials') }}">
                                <i class="fa-solid fa-book" aria-hidden="true"></i>
                                Kirim Edukasi
                            </a>
                            @if ($urgentReminder['whatsapp_url'])
                                <a class="btn-action btn-wa" href="{{ $urgentReminder['whatsapp_url'] }}" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                    WhatsApp
                                </a>
                            @else
                                <a class="btn-action btn-wa" href="https://wa.me/?text={{ rawurlencode('Halo '.$urgentReminder['patient_name'].', kami mengingatkan jadwal follow up. Mohon konfirmasi kehadiran atau kabari bila perlu dijadwalkan ulang.') }}" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                    WhatsApp
                                </a>
                            @endif
                            <a class="btn-action btn-jadwal" href="{{ $urgentReminder['schedule_href'] }}">
                                <i class="fa-solid fa-calendar" aria-hidden="true"></i>
                                Jadwalkan Ulang
                            </a>
                        </div>
                    </article>
                @else
                    <div class="reminder-empty">
                        Belum ada jadwal menunggu untuk ditindaklanjuti.
                    </div>
                @endif
            </section>

            <section class="reminder-section">
                <div class="section-title">
                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                    Reminder Edukasi ASI
                </div>

                <article class="reminder-card">
                    <div class="reminder-top">
                        <div class="patient-box">
                            <h3>Fitriani</h3>
                            <div class="patient-info">34 Minggu - Edukasi ASI Eksklusif</div>
                        </div>

                        <div class="badges">
                            <span class="badge badge-orange">Quiz Belum Dikerjakan</span>
                            <span class="badge badge-blue">Progress 60%</span>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-box">
                            <div class="detail-title">Materi Dibuka</div>
                            <div class="detail-value">6 dari 10</div>
                        </div>
                        <div class="detail-box">
                            <div class="detail-title">Skor Quiz</div>
                            <div class="detail-value">70</div>
                        </div>
                        <div class="detail-box">
                            <div class="detail-title">Terakhir Aktif</div>
                            <div class="detail-value">Kemarin</div>
                        </div>
                    </div>

                    <div class="action-group">
                        <a class="btn-action btn-edukasi" href="{{ route('staff.breastfeeding.materials') }}">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                            Kirim Materi
                        </a>
                        <a class="btn-action btn-wa" href="https://wa.me/?text={{ rawurlencode('Halo Ibu, kami mengingatkan untuk melanjutkan materi edukasi ASI dan menyelesaikan quiz.') }}" target="_blank" rel="noopener">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            Ingatkan WA
                        </a>
                    </div>
                </article>
            </section>
        </div>

        @if ($otherReminders->isNotEmpty())
            <details class="reminder-more">
                <summary>
                    <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                    Follow Up Lainnya
                </summary>

                <div class="reminder-more-list">
                    @foreach ($otherReminders as $reminder)
                        <article class="reminder-card">
                            <div class="reminder-top">
                                <div class="patient-box">
                                    <h3>{{ $reminder['patient_name'] }}</h3>
                                    <div class="patient-info">{{ $reminder['patient_meta'] }}</div>
                                </div>

                                <div class="badges">
                                    <span class="badge {{ $statusBadges[$reminder['status_key']] ?? 'badge-blue' }}">{{ $reminder['status_label'] }}</span>
                                    <span class="badge {{ $riskBadges[$reminder['risk_class']] ?? 'badge-green' }}">{{ $reminder['risk_label'] }}</span>
                                </div>
                            </div>

                            <div class="detail-grid">
                                <div class="detail-box">
                                    <div class="detail-title">Jadwal ANC</div>
                                    <div class="detail-value">{{ $reminder['date_label'] }} - {{ $reminder['time_label'] }}</div>
                                </div>
                                <div class="detail-box">
                                    <div class="detail-title">Reminder</div>
                                    <div class="detail-value">{{ $reminder['reminder_sent_label'] }}</div>
                                </div>
                                <div class="detail-box">
                                    <div class="detail-title">Catatan</div>
                                    <div class="detail-value">{{ $reminder['note'] }}</div>
                                </div>
                            </div>

                            <div class="action-group">
                                <a class="btn-action btn-detail" href="{{ $reminder['patient_href'] }}">
                                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                                    Detail Pasien
                                </a>
                                @if ($reminder['whatsapp_url'])
                                    <a class="btn-action btn-wa" href="{{ $reminder['whatsapp_url'] }}" target="_blank" rel="noopener">
                                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                        WhatsApp
                                    </a>
                                @endif
                                <a class="btn-action btn-jadwal" href="{{ $reminder['schedule_href'] }}">
                                    <i class="fa-solid fa-calendar" aria-hidden="true"></i>
                                    Jadwalkan Ulang
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </details>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var exportButton = document.querySelector('[data-reminder-export]');
            var actionButtons = Array.from(document.querySelectorAll('.btn-action, .export-btn, .stat-card'));
            var activateButton = function (button) {
                button.classList.add('is-clicked');
                button.setAttribute('aria-pressed', 'true');

                window.setTimeout(function () {
                    button.classList.remove('is-clicked');
                    button.removeAttribute('aria-pressed');
                }, 900);
            };

            actionButtons.forEach(function (button) {
                button.addEventListener('pointerdown', function () {
                    activateButton(button);
                });

                button.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') {
                        activateButton(button);
                    }
                });
            });

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    window.print();
                });
            }
        });
    </script>
</x-layouts.staff>
