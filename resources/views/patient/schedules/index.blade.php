<x-layouts.app title="Jadwal Kontrol" heading="Jadwal Kontrol" eyebrow="Penjadwalan Kunjungan" description="Lihat jadwal kontrol yang direncanakan bidan dan pantau status kunjungan Anda.">
    <style>
        .ps-page {
            min-height: calc(100vh - 120px);
            background: #f1f5f9;
        }
        .ps-main {
            padding: 2px 0 calc(112px + env(safe-area-inset-bottom, 0px));
        }
        .schedule-list {
            display: grid;
            gap: 12px;
        }
        .schedule-card {
            border-radius: 18px;
            background: #fff;
            padding: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .06);
            border: 1px solid #e2e8f0;
        }
        .schedule-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .schedule-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #020617;
            line-height: 1.2;
        }
        .schedule-badge {
            border-radius: 999px;
            background: #f1f5f9;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
        }
        .schedule-meta {
            margin-top: 8px;
            font-size: 13px;
            color: #475569;
            line-height: 1.35;
        }
        .schedule-note {
            margin-top: 9px;
            font-size: 13px;
            line-height: 1.45;
            color: #334155;
        }
        .schedule-empty {
            border-radius: 18px;
            background: #fff;
            padding: 14px;
            font-size: 14px;
            color: #475569;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .06);
            border: 1px solid #e2e8f0;
        }
        .schedule-load-more {
            margin-top: 14px;
            display: inline-flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #fff;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 16px;
            cursor: pointer;
        }
        .schedule-load-more[disabled] {
            opacity: .65;
            cursor: wait;
        }
        .schedule-skeleton {
            border-radius: 18px;
            background: #fff;
            padding: 14px;
            border: 1px solid #e2e8f0;
        }
        .schedule-skeleton-line {
            height: 12px;
            border-radius: 999px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 37%, #e2e8f0 63%);
            background-size: 300% 100%;
            animation: schedule-shimmer 1.2s infinite;
        }
        .schedule-skeleton-line + .schedule-skeleton-line {
            margin-top: 9px;
        }
        .schedule-skeleton-line.w-60 { width: 60%; }
        .schedule-skeleton-line.w-45 { width: 45%; }
        .schedule-skeleton-line.w-80 { width: 80%; }
        @keyframes schedule-shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
    </style>

    <section class="ps-page" aria-label="Halaman Jadwal Kontrol">
        <main class="ps-main" aria-live="polite">
            <div class="schedule-list" id="scheduleList">
                @for ($i = 0; $i < 3; $i++)
                    <div class="schedule-skeleton" data-schedule-skeleton>
                        <div class="schedule-skeleton-line w-45"></div>
                        <div class="schedule-skeleton-line w-60"></div>
                        <div class="schedule-skeleton-line w-80"></div>
                    </div>
                @endfor
            </div>
            <button type="button" class="schedule-load-more" id="scheduleLoadMore" style="display: none;">Muat lagi</button>
        </main>
    </section>

    <script>
        (function () {
            const listEl = document.getElementById('scheduleList');
            const loadMoreEl = document.getElementById('scheduleLoadMore');
            const endpoint = @json(route('patient.schedules.index'));
            let page = 1;
            let isLoading = false;
            let hasMore = true;

            const escapeHtml = (value) => String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            const cardHtml = (item) => `
                <article class="schedule-card">
                    <div class="schedule-top">
                        <h3 class="schedule-title">${escapeHtml(item.date || '-')}</h3>
                        <span class="schedule-badge">${escapeHtml(item.status || '-')}</span>
                    </div>
                    <p class="schedule-meta">Jam: ${escapeHtml(item.time || '-')} | Bidan: ${escapeHtml(item.midwife || '-')}</p>
                    <p class="schedule-note">${escapeHtml(item.note || 'Belum ada keterangan tambahan.')}</p>
                </article>
            `;

            const emptyHtml = '<div class="schedule-empty">Belum ada jadwal kontrol yang dibuat.</div>';
            const clearSkeletons = () => {
                listEl.querySelectorAll('[data-schedule-skeleton]').forEach((node) => node.remove());
            };

            const fetchSchedules = async (append = false) => {
                if (isLoading || !hasMore) return;
                isLoading = true;
                loadMoreEl.disabled = true;
                loadMoreEl.textContent = 'Memuat...';

                try {
                    const response = await fetch(`${endpoint}?page=${page}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }

                    const payload = await response.json().catch(() => ({}));
                    const schedules = Array.isArray(payload.schedules) ? payload.schedules : [];

                    if (!append) {
                        clearSkeletons();
                        listEl.innerHTML = '';
                    }

                    if (!append && schedules.length === 0) {
                        listEl.innerHTML = emptyHtml;
                    } else if (schedules.length > 0) {
                        listEl.insertAdjacentHTML('beforeend', schedules.map(cardHtml).join(''));
                    }

                    hasMore = !!payload?.meta?.next_page_url;
                    page += 1;
                    loadMoreEl.style.display = hasMore ? 'inline-flex' : 'none';
                } catch (error) {
                    if (!append) {
                        clearSkeletons();
                        if (!listEl.querySelector('.schedule-empty')) {
                            listEl.innerHTML = '<div class="schedule-empty">Jadwal belum bisa dimuat. Coba lagi sebentar.</div>';
                        }
                    }
                    console.error('Gagal memuat jadwal:', error);
                } finally {
                    isLoading = false;
                    loadMoreEl.disabled = false;
                    loadMoreEl.textContent = 'Muat lagi';
                }
            };

            loadMoreEl.addEventListener('click', () => fetchSchedules(true));
            fetchSchedules(false);
        })();
    </script>
</x-layouts.app>
