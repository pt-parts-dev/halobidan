<x-layouts.staff
    title="Materi Edukasi ASI"
    heading="Materi Edukasi ASI"
    description="Kelola materi edukasi ASI untuk ibu hamil trimester III"
    :show-topbar="false"
>
    @php
        $typeSets = [
            ['Artikel', 'Video'],
            ['Video'],
            ['Artikel', 'Poster'],
            ['Artikel', 'Quiz'],
            ['Poster', 'Artikel'],
            ['Artikel'],
            ['Quiz', 'Artikel'],
        ];

        $statSets = [
            ['received' => 25, 'read' => 18, 'quiz' => 85, 'progress' => 80, 'theme' => 'pink'],
            ['received' => 20, 'read' => 14, 'quiz' => 90, 'progress' => 70, 'theme' => 'purple'],
            ['received' => 22, 'read' => 16, 'quiz' => 78, 'progress' => 72, 'theme' => 'blue'],
            ['received' => 18, 'read' => 12, 'quiz' => 82, 'progress' => 67, 'theme' => 'teal'],
            ['received' => 16, 'read' => 11, 'quiz' => 76, 'progress' => 64, 'theme' => 'green'],
            ['received' => 12, 'read' => 7, 'quiz' => 74, 'progress' => 58, 'theme' => 'orange'],
            ['received' => 15, 'read' => 9, 'quiz' => 80, 'progress' => 60, 'theme' => 'pink'],
        ];

        $materials = collect($topics)->values()->map(function ($topic, $index) use ($typeSets, $statSets) {
            $stat = $statSets[$index % count($statSets)];

            return [
                'title' => $topic['title'],
                'emoji' => $topic['emoji'],
                'subtitle' => $topic['subtitle'],
                'points' => $topic['points'],
                'types' => $typeSets[$index % count($typeSets)],
                'status' => $index === 5 ? 'Draft' : 'Aktif',
                'received' => $stat['received'],
                'read' => $stat['read'],
                'quiz' => $stat['quiz'],
                'progress' => $stat['progress'],
                'theme' => $stat['theme'],
            ];
        })->all();
    @endphp

    <style>
        .edukasi-wrapper {
            display: grid;
            gap: .85rem;
            color: #172036;
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", sans-serif;
        }

        .edukasi-wrapper * {
            box-sizing: border-box;
        }

        .edukasi-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            border: 1px solid #edf1f7;
            border-radius: 22px;
            background: #fff;
            padding: 1rem 1.15rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, .04);
        }

        .edukasi-header h2 {
            margin: 0 0 .3rem;
            color: #172036;
            font-size: clamp(1.35rem, 2.4vw, 1.75rem);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: 0;
        }

        .edukasi-header p {
            max-width: 46rem;
            margin: 0;
            color: #6d7a96;
            font-size: .9rem;
            line-height: 1.45;
        }

        .header-action {
            flex: 0 0 auto;
        }

        .filter-box {
            display: flex;
            gap: .7rem;
        }

        .filter-box input,
        .filter-box select {
            min-height: 2.8rem;
            border: 1px solid #e6ebf2;
            border-radius: 14px;
            background: #fff;
            color: #172036;
            padding: 0 .85rem;
            font-size: .9rem;
            box-shadow: 0 3px 15px rgba(15, 23, 42, .03);
            outline: none;
        }

        .filter-box input {
            flex: 1 1 auto;
            min-width: 13rem;
        }

        .filter-box select {
            flex: 0 0 12rem;
        }

        .filter-box input:focus,
        .filter-box select:focus {
            border-color: #ff1493;
            box-shadow: 0 0 0 4px rgba(255, 20, 147, .12);
        }

        .materi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: .85rem;
        }

        .materi-card {
            display: flex;
            min-height: 100%;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #edf1f7;
            border-radius: 22px;
            background: #fff;
            padding: 1rem;
            box-shadow: 0 5px 25px rgba(15, 23, 42, .04);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .materi-card:hover,
        .materi-card:focus-within {
            transform: translateY(-5px);
            border-color: rgba(255, 20, 147, .18);
            box-shadow: 0 18px 42px rgba(15, 23, 42, .08);
        }

        .materi-card[hidden],
        .materi-empty[hidden] {
            display: none;
        }

        .materi-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: .75rem;
            margin-bottom: .85rem;
        }

        .materi-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 3.2rem;
            height: 3.2rem;
            flex: 0 0 3.2rem;
            border-radius: 16px;
            color: #fff;
            font-size: 1.45rem;
        }

        .materi-icon.pink,
        .progress-fill.pink {
            background: linear-gradient(135deg, #ff1493, #ff5fa2);
        }

        .materi-icon.purple,
        .progress-fill.purple {
            background: linear-gradient(135deg, #8b5cf6, #c084fc);
        }

        .materi-icon.blue,
        .progress-fill.blue {
            background: linear-gradient(135deg, #2563eb, #60a5fa);
        }

        .materi-icon.teal,
        .progress-fill.teal {
            background: linear-gradient(135deg, #0f766e, #14b8a6);
        }

        .materi-icon.green,
        .progress-fill.green {
            background: linear-gradient(135deg, #16a34a, #4ade80);
        }

        .materi-icon.orange,
        .progress-fill.orange {
            background: linear-gradient(135deg, #f97316, #fb923c);
        }

        .materi-status {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: .38rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 1.55rem;
            border-radius: 999px;
            padding: .3rem .6rem;
            font-size: .72rem;
            font-weight: 800;
            line-height: 1;
            white-space: nowrap;
        }

        .badge-green {
            background: #eaf9f0;
            color: #15a34a;
        }

        .badge-slate {
            background: #f1f5f9;
            color: #475569;
        }

        .badge-blue {
            background: #e8f1ff;
            color: #2563eb;
        }

        .badge-orange {
            background: #fff4e8;
            color: #f97316;
        }

        .badge-purple {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .badge-pink {
            background: #fdf2f8;
            color: #be185d;
        }

        .materi-content h3 {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            margin: 0 0 .45rem;
            color: #172036;
            font-size: clamp(1.1rem, 1.6vw, 1.3rem);
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: 0;
        }

        .materi-content p {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            margin: 0;
            color: #6d7a96;
            font-size: .86rem;
            line-height: 1.45;
        }

        .materi-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .5rem;
            margin-top: .85rem;
        }

        .materi-media {
            overflow: hidden;
            margin-top: 1.2rem;
            border-radius: 20px;
            background: #f8faff;
            border: 1px solid #edf1f7;
            aspect-ratio: 16 / 9;
        }

        .materi-media[hidden] {
            display: none;
        }

        .materi-media img,
        .materi-media video,
        .materi-media iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            object-fit: cover;
        }

        .info-item {
            border-radius: 12px;
            background: #f8faff;
            color: #4d5d7c;
            padding: .6rem .7rem;
            font-size: .78rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .progress-area {
            margin-top: .8rem;
        }

        .progress-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-bottom: .45rem;
            color: #172036;
            font-size: .82rem;
            font-weight: 800;
        }

        .progress-bar {
            overflow: hidden;
            width: 100%;
            height: .55rem;
            border-radius: 999px;
            background: #edf1f7;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
        }

        .materi-button {
            display: flex;
            gap: .5rem;
            margin-top: .9rem;
        }

        .btn-pink,
        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            min-height: 2.45rem;
            border-radius: 14px;
            padding: .58rem .75rem;
            font-size: .8rem;
            font-weight: 800;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease;
        }

        .btn-pink {
            border: 0;
            background: linear-gradient(135deg, #ff1493, #ff5fa2);
            color: #fff;
            box-shadow: 0 12px 24px rgba(255, 20, 147, .18);
        }

        .btn-pink:hover,
        .btn-pink:focus-visible {
            transform: scale(1.03);
            box-shadow: 0 16px 28px rgba(255, 20, 147, .22);
            outline: none;
        }

        .btn-outline {
            border: 1px solid #e6ebf2;
            background: #fff;
            color: #4d5d7c;
            box-shadow: none;
        }

        .btn-outline:hover,
        .btn-outline:focus-visible {
            transform: translateY(-2px);
            border-color: #ff8dc5;
            color: #be185d;
            outline: none;
        }

        .materi-empty {
            grid-column: 1 / -1;
            border: 1px solid #edf1f7;
            border-radius: 24px;
            background: #fff;
            padding: 1.4rem;
            color: #6d7a96;
            text-align: center;
            box-shadow: 0 5px 25px rgba(15, 23, 42, .04);
        }

        .edukasi-modal[hidden] {
            display: none;
        }

        .edukasi-modal {
            position: fixed;
            inset: 0;
            z-index: 90;
            display: grid;
            place-items: center;
            padding: 1rem;
        }

        .edukasi-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, .58);
            backdrop-filter: blur(4px);
        }

        .edukasi-modal-panel {
            position: relative;
            width: min(42rem, 100%);
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 26px;
            background: #fff;
            padding: 1.4rem;
            box-shadow: 0 30px 80px rgba(15, 23, 42, .32);
        }

        .edukasi-modal-close {
            position: absolute;
            top: .9rem;
            right: .9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.35rem;
            height: 2.35rem;
            border: 1px solid #e6ebf2;
            border-radius: 999px;
            background: #fff;
            color: #6d7a96;
            cursor: pointer;
        }

        .edukasi-modal-close:hover,
        .edukasi-modal-close:focus-visible {
            border-color: #ff1493;
            color: #be185d;
            outline: none;
        }

        .edukasi-modal-kicker {
            padding-right: 2.8rem;
            color: #be185d;
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .edukasi-modal-kicker[hidden] + .edukasi-modal-title {
            margin-top: 0;
        }

        .edukasi-modal-title {
            margin: .45rem 2.8rem .5rem 0;
            color: #172036;
            font-size: clamp(1.35rem, 2.5vw, 1.8rem);
            font-weight: 900;
            line-height: 1.2;
        }

        .edukasi-modal-text {
            margin: 0;
            color: #6d7a96;
            font-size: .95rem;
            line-height: 1.65;
        }

        .edukasi-modal-list {
            display: grid;
            gap: .6rem;
            margin: 1rem 0 0;
            padding: 0;
            list-style: none;
        }

        .edukasi-modal-list li {
            border-radius: 14px;
            background: #f8faff;
            color: #4d5d7c;
            padding: .8rem .9rem;
            font-size: .9rem;
            line-height: 1.45;
        }

        .edukasi-modal-form {
            display: grid;
            gap: .85rem;
            margin-top: 1rem;
        }

        .edukasi-modal-form[hidden] {
            display: none;
        }

        .modal-field {
            display: grid;
            gap: .38rem;
        }

        .modal-field span,
        .modal-group-label {
            color: #4d5d7c;
            font-size: .8rem;
            font-weight: 900;
        }

        .modal-input,
        .modal-select,
        .modal-textarea {
            width: 100%;
            border: 1px solid #e6ebf2;
            border-radius: 16px;
            background: #fff;
            color: #172036;
            padding: .82rem .95rem;
            font: inherit;
            font-size: .9rem;
            outline: none;
        }

        .modal-textarea {
            min-height: 6.8rem;
            resize: vertical;
            line-height: 1.55;
        }

        .modal-input:focus,
        .modal-select:focus,
        .modal-textarea:focus {
            border-color: #ff1493;
            box-shadow: 0 0 0 4px rgba(255, 20, 147, .12);
        }

        .modal-check-grid {
            display: flex;
            flex-wrap: wrap;
            gap: .58rem;
        }

        .modal-check {
            display: inline-flex;
            align-items: center;
            gap: .42rem;
            border: 1px solid #e6ebf2;
            border-radius: 999px;
            background: #f8faff;
            color: #4d5d7c;
            padding: .58rem .78rem;
            font-size: .86rem;
            font-weight: 800;
        }

        .modal-check input {
            accent-color: #ff1493;
        }

        .modal-media-source {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .7rem;
        }

        .modal-helper {
            color: #6d7a96;
            font-size: .78rem;
            line-height: 1.45;
        }

        .modal-media-preview {
            overflow: hidden;
            min-height: 12rem;
            border: 1px dashed #ff8dc5;
            border-radius: 20px;
            background: #fff7fb;
            aspect-ratio: 16 / 9;
        }

        .modal-media-source[hidden],
        .modal-media-preview[hidden],
        .modal-source-control[hidden] {
            display: none;
        }

        .modal-media-preview img,
        .modal-media-preview video,
        .modal-media-preview iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            object-fit: cover;
        }

        .edukasi-modal-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
            margin-top: 1.15rem;
        }

        .edukasi-modal-status {
            min-height: 1.25rem;
            margin-top: .75rem;
            color: #0f766e;
            font-size: .86rem;
            font-weight: 800;
        }

        @media (max-width: 860px) {
            .edukasi-header {
                align-items: stretch;
                flex-direction: column;
            }

            .header-action,
            .header-action .btn-pink {
                width: 100%;
            }

            .filter-box,
            .materi-button {
                flex-direction: column;
            }

            .materi-info {
                grid-template-columns: 1fr;
            }

            .filter-box select {
                flex-basis: auto;
            }
        }
    </style>

    <div class="edukasi-wrapper">
        <section class="edukasi-header">
            <div>
                <h2>📘 Materi Edukasi ASI</h2>
                <p>
                    Kelola materi edukasi, kirim ke ibu hamil trimester III,
                    dan pantau progress pembelajaran secara realtime.
                </p>
            </div>

            <div class="header-action">
                <button type="button" class="btn-pink" data-material-action="add">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Tambah Materi</span>
                </button>
            </div>
        </section>

        <section class="filter-box" aria-label="Filter materi edukasi ASI">
            <input type="search" placeholder="Cari materi edukasi..." aria-label="Cari materi edukasi" data-material-search>

            <select aria-label="Filter jenis materi" data-material-type-filter>
                <option value="">Semua Jenis</option>
                <option value="Artikel">Artikel</option>
                <option value="Video">Video</option>
                <option value="Poster">Poster</option>
                <option value="Quiz">Quiz</option>
            </select>

            <select aria-label="Filter status materi" data-material-status-filter>
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Draft">Draft</option>
            </select>
        </section>

        <section class="materi-grid" aria-label="Topik Materi" data-material-grid>
            @foreach ($materials as $material)
                <article
                    class="materi-card"
                    data-material-card
                    data-material-index="{{ $loop->index }}"
                    data-material-title="{{ Str::lower($material['title']) }}"
                    data-material-types="{{ Str::lower(implode('|', $material['types'])) }}"
                    data-material-status="{{ Str::lower($material['status']) }}"
                >
                    <div>
                        <div class="materi-top">
                            <div class="materi-icon {{ $material['theme'] }}" aria-hidden="true">
                                {{ $material['emoji'] }}
                            </div>

                            <div class="materi-status" data-material-types-badges>
                                <span class="badge {{ $material['status'] === 'Aktif' ? 'badge-green' : 'badge-slate' }}" data-material-status-badge>
                                    {{ $material['status'] }}
                                </span>
                                @foreach ($material['types'] as $type)
                                    @php
                                        $badgeClass = [
                                            'Artikel' => 'badge-blue',
                                            'Video' => 'badge-orange',
                                            'Poster' => 'badge-purple',
                                            'Quiz' => 'badge-pink',
                                        ][$type] ?? 'badge-slate';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}" data-material-type-badge>{{ $type }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="materi-content">
                            <h3 data-material-title-text>{{ $material['title'] }}</h3>
                            <p data-material-subtitle-text>{{ $material['subtitle'] }}</p>
                        </div>

                        <div class="materi-media" data-material-media hidden></div>

                        <div class="materi-info">
                            <div class="info-item" data-material-received>👩‍🍼 {{ $material['received'] }} ibu menerima</div>
                            <div class="info-item" data-material-read>👁 {{ $material['read'] }} sudah membaca</div>
                            <div class="info-item" data-material-quiz>🧠 Quiz {{ $material['quiz'] }}%</div>
                        </div>

                        <div class="progress-area">
                            <div class="progress-title">
                                <span>Progress Edukasi</span>
                                <span data-material-progress-text>{{ $material['progress'] }}%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill {{ $material['theme'] }}" style="width: {{ $material['progress'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="materi-button">
                        <button type="button" class="btn-outline" data-material-action="edit" data-material-index="{{ $loop->index }}">
                            Edit
                        </button>
                        <button type="button" class="btn-outline" data-material-action="stats" data-material-index="{{ $loop->index }}">
                            Statistik
                        </button>
                        <button type="button" class="btn-pink" data-material-action="send" data-material-index="{{ $loop->index }}">
                            Kirim Materi
                        </button>
                    </div>
                </article>
            @endforeach

            <div class="materi-empty" data-material-empty hidden>
                Materi edukasi tidak ditemukan.
            </div>
        </section>

        <div class="edukasi-modal" data-edukasi-modal hidden aria-hidden="true">
            <div class="edukasi-modal-backdrop" data-edukasi-modal-close></div>
            <section class="edukasi-modal-panel" role="dialog" aria-modal="true" aria-labelledby="edukasi-modal-title">
                <button type="button" class="edukasi-modal-close" data-edukasi-modal-close aria-label="Tutup">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
                <div class="edukasi-modal-kicker" data-edukasi-modal-kicker></div>
                <h3 id="edukasi-modal-title" class="edukasi-modal-title" data-edukasi-modal-title></h3>
                <p class="edukasi-modal-text" data-edukasi-modal-text></p>
                <ul class="edukasi-modal-list" data-edukasi-modal-list></ul>
                <div class="edukasi-modal-form" data-edukasi-modal-form hidden></div>
                <div class="edukasi-modal-actions" data-edukasi-modal-actions></div>
                <div class="edukasi-modal-status" data-edukasi-modal-status aria-live="polite"></div>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var materials = @json($materials, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
            var materialGrid = document.querySelector('[data-material-grid]');
            var cards = [];
            var searchInput = document.querySelector('[data-material-search]');
            var typeFilter = document.querySelector('[data-material-type-filter]');
            var statusFilter = document.querySelector('[data-material-status-filter]');
            var emptyState = document.querySelector('[data-material-empty]');
            var modal = document.querySelector('[data-edukasi-modal]');
            var modalKicker = document.querySelector('[data-edukasi-modal-kicker]');
            var modalTitle = document.querySelector('[data-edukasi-modal-title]');
            var modalText = document.querySelector('[data-edukasi-modal-text]');
            var modalList = document.querySelector('[data-edukasi-modal-list]');
            var modalForm = document.querySelector('[data-edukasi-modal-form]');
            var modalActions = document.querySelector('[data-edukasi-modal-actions]');
            var modalStatus = document.querySelector('[data-edukasi-modal-status]');
            var closeButton = document.querySelector('.edukasi-modal-close');
            var lastFocusedElement = null;
            var previousBodyOverflow = '';
            var initialVisibleCardLimit = 2;
            var materialTypes = ['Artikel', 'Video', 'Poster', 'Quiz'];
            var materialStatuses = ['Aktif', 'Draft'];
            var themeOptions = ['pink', 'purple', 'blue', 'teal', 'green', 'orange'];
            var recipientOptions = [
                'Fitriani - 34 minggu',
                'Nur Aisyah - 31 minggu',
                'Melinda - 36 minggu',
                'Siti Marlina - trimester II'
            ];

            var makeElement = function (tag, className, text) {
                var node = document.createElement(tag);

                if (className) {
                    node.className = className;
                }

                if (typeof text !== 'undefined') {
                    node.textContent = text;
                }

                return node;
            };

            var normalize = function (value) {
                return String(value || '').trim();
            };

            var lower = function (value) {
                return normalize(value).toLowerCase();
            };

            var getStatusBadgeClass = function (status) {
                return status === 'Aktif' ? 'badge-green' : 'badge-slate';
            };

            var getTypeBadgeClass = function (type) {
                var classes = {
                    Artikel: 'badge-blue',
                    Video: 'badge-orange',
                    Poster: 'badge-purple',
                    Quiz: 'badge-pink'
                };

                return classes[type] || 'badge-slate';
            };

            var getYoutubeEmbedUrl = function (url) {
                var match = String(url || '').match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/shorts\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{6,})/);
                return match ? 'https://www.youtube.com/embed/' + match[1] : '';
            };

            var renderMedia = function (target, media, title) {
                var node;
                var source;

                if (!target) {
                    return;
                }

                target.innerHTML = '';

                if (!media || !media.src) {
                    target.hidden = true;
                    return;
                }

                if (media.kind === 'image') {
                    node = document.createElement('img');
                    node.src = media.src;
                    node.alt = title || 'Materi edukasi';
                } else {
                    source = media.embedSrc || media.src;

                    if (media.provider === 'youtube') {
                        node = document.createElement('iframe');
                        node.src = source;
                        node.title = title || 'Video materi edukasi';
                        node.loading = 'lazy';
                        node.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
                        node.allowFullscreen = true;
                    } else {
                        node = document.createElement('video');
                        node.src = source;
                        node.controls = true;
                        node.preload = 'metadata';
                    }
                }

                target.appendChild(node);
                target.hidden = false;
            };

            var getMediaSummary = function (media) {
                var kind;
                var source;

                if (!media || !media.src) {
                    return 'Media belum ditambahkan.';
                }

                kind = media.kind === 'video' ? 'Video' : 'Gambar';
                source = media.source === 'file'
                    ? 'file ' + (media.name || 'lokal')
                    : 'internet' + (media.provider === 'youtube' ? ' (YouTube)' : '');

                return kind + ' dari ' + source + '.';
            };

            var showStatus = function (message, tone) {
                if (!modalStatus) {
                    return;
                }

                modalStatus.textContent = message || '';
                modalStatus.style.color = tone === 'error' ? '#be123c' : '#0f766e';
            };

            var refreshCards = function () {
                cards = Array.from(document.querySelectorAll('[data-material-card]'));
            };

            var resetModalExtras = function () {
                if (modalForm) {
                    modalForm.innerHTML = '';
                    modalForm.hidden = true;
                }

                if (modalActions) {
                    modalActions.innerHTML = '';
                }

                showStatus('');
            };

            var setModalContent = function (kicker, title, text, items) {
                if (modalKicker) {
                    modalKicker.textContent = kicker || '';
                    modalKicker.hidden = !kicker;
                }

                if (modalTitle) modalTitle.textContent = title || '';
                if (modalText) modalText.textContent = text || '';

                if (modalList) {
                    modalList.innerHTML = '';
                    modalList.hidden = !(items && items.length);

                    (items || []).forEach(function (item) {
                        var li = document.createElement('li');
                        li.textContent = item;
                        modalList.appendChild(li);
                    });
                }
            };

            var addModalAction = function (label, className, handler) {
                if (!modalActions) {
                    return null;
                }

                var button = document.createElement('button');
                button.type = 'button';
                button.className = className || 'btn-outline';
                button.textContent = label;
                button.addEventListener('click', handler);
                modalActions.appendChild(button);

                return button;
            };

            var renderTypeBadges = function (card, material) {
                var container = card.querySelector('[data-material-types-badges]');

                if (!container) {
                    return;
                }

                Array.from(container.querySelectorAll('[data-material-type-badge]')).forEach(function (badge) {
                    badge.remove();
                });

                (material.types || []).forEach(function (type) {
                    var badge = makeElement('span', 'badge ' + getTypeBadgeClass(type), type);
                    badge.setAttribute('data-material-type-badge', '');
                    container.appendChild(badge);
                });
            };

            var bindMaterialActionButton = function (button) {
                if (!button || button.dataset.materialBound === 'true') {
                    return;
                }

                button.dataset.materialBound = 'true';
                button.addEventListener('click', function () {
                    var action = button.dataset.materialAction;
                    var index = Number(button.dataset.materialIndex);
                    var material = Number.isInteger(index) ? materials[index] : null;

                    if (action !== 'add' && !material) {
                        return;
                    }

                    openModal(action, material, index);
                });
            };

            var bindMaterialActionButtons = function (scope) {
                Array.from((scope || document).querySelectorAll('[data-material-action]')).forEach(bindMaterialActionButton);
            };

            var syncMaterialCard = function (card, material, index) {
                if (!card || !material) {
                    return;
                }

                card.dataset.materialIndex = String(index);
                card.dataset.materialTitle = lower(material.title);
                card.dataset.materialTypes = (material.types || []).map(lower).join('|');
                card.dataset.materialStatus = lower(material.status);

                var icon = card.querySelector('.materi-icon');
                var title = card.querySelector('[data-material-title-text]');
                var subtitle = card.querySelector('[data-material-subtitle-text]');
                var statusBadge = card.querySelector('[data-material-status-badge]');
                var received = card.querySelector('[data-material-received]');
                var read = card.querySelector('[data-material-read]');
                var quiz = card.querySelector('[data-material-quiz]');
                var progressFill = card.querySelector('.progress-fill');
                var progressText = card.querySelector('[data-material-progress-text]');
                var mediaBox = card.querySelector('[data-material-media]');

                if (icon) {
                    icon.className = 'materi-icon ' + (material.theme || 'pink');
                    icon.textContent = material.emoji || '📘';
                }

                if (title) title.textContent = material.title;
                if (subtitle) subtitle.textContent = material.subtitle;

                if (statusBadge) {
                    statusBadge.className = 'badge ' + getStatusBadgeClass(material.status);
                    statusBadge.textContent = material.status;
                }

                if (received) received.textContent = '👩‍🍼 ' + material.received + ' ibu menerima';
                if (read) read.textContent = '👁 ' + material.read + ' sudah membaca';
                if (quiz) quiz.textContent = '🧠 Quiz ' + material.quiz + '%';

                if (progressFill) {
                    progressFill.className = 'progress-fill ' + (material.theme || 'pink');
                    progressFill.style.width = material.progress + '%';
                }

                if (progressText) {
                    progressText.textContent = material.progress + '%';
                }

                renderMedia(mediaBox, material.media, material.title);
                renderTypeBadges(card, material);

                Array.from(card.querySelectorAll('[data-material-action]')).forEach(function (button) {
                    if (button.dataset.materialAction !== 'add') {
                        button.dataset.materialIndex = String(index);
                    }
                });

                bindMaterialActionButtons(card);
            };

            var createActionButton = function (action, index, className, label) {
                var button = makeElement('button', className, label);
                button.type = 'button';
                button.dataset.materialAction = action;
                button.dataset.materialIndex = String(index);

                return button;
            };

            var createMaterialCard = function (material, index) {
                var card = makeElement('article', 'materi-card');
                card.setAttribute('data-material-card', '');

                var body = document.createElement('div');
                var top = makeElement('div', 'materi-top');
                var icon = makeElement('div', 'materi-icon ' + (material.theme || 'pink'), material.emoji || '📘');
                var status = makeElement('div', 'materi-status');
                var statusBadge = makeElement('span', 'badge ' + getStatusBadgeClass(material.status), material.status);
                var content = makeElement('div', 'materi-content');
                var title = makeElement('h3', null, material.title);
                var subtitle = makeElement('p', null, material.subtitle);
                var media = makeElement('div', 'materi-media');
                var info = makeElement('div', 'materi-info');
                var received = makeElement('div', 'info-item', '');
                var read = makeElement('div', 'info-item', '');
                var quiz = makeElement('div', 'info-item', '');
                var progressArea = makeElement('div', 'progress-area');
                var progressTitle = makeElement('div', 'progress-title');
                var progressLabel = makeElement('span', null, 'Progress Edukasi');
                var progressValue = makeElement('span', null, '');
                var progressBar = makeElement('div', 'progress-bar');
                var progressFill = makeElement('div', 'progress-fill ' + (material.theme || 'pink'));
                var buttons = makeElement('div', 'materi-button');

                icon.setAttribute('aria-hidden', 'true');
                status.setAttribute('data-material-types-badges', '');
                statusBadge.setAttribute('data-material-status-badge', '');
                title.setAttribute('data-material-title-text', '');
                subtitle.setAttribute('data-material-subtitle-text', '');
                media.setAttribute('data-material-media', '');
                media.hidden = true;
                received.setAttribute('data-material-received', '');
                read.setAttribute('data-material-read', '');
                quiz.setAttribute('data-material-quiz', '');
                progressValue.setAttribute('data-material-progress-text', '');

                status.appendChild(statusBadge);
                top.appendChild(icon);
                top.appendChild(status);
                content.appendChild(title);
                content.appendChild(subtitle);
                info.appendChild(received);
                info.appendChild(read);
                info.appendChild(quiz);
                progressTitle.appendChild(progressLabel);
                progressTitle.appendChild(progressValue);
                progressBar.appendChild(progressFill);
                progressArea.appendChild(progressTitle);
                progressArea.appendChild(progressBar);
                body.appendChild(top);
                body.appendChild(content);
                body.appendChild(media);
                body.appendChild(info);
                body.appendChild(progressArea);

                buttons.appendChild(createActionButton('edit', index, 'btn-outline', 'Edit'));
                buttons.appendChild(createActionButton('stats', index, 'btn-outline', 'Statistik'));
                buttons.appendChild(createActionButton('send', index, 'btn-pink', 'Kirim Materi'));

                card.appendChild(body);
                card.appendChild(buttons);
                syncMaterialCard(card, material, index);

                return card;
            };

            var buildInputField = function (label, input) {
                var field = makeElement('label', 'modal-field');
                field.appendChild(makeElement('span', null, label));
                field.appendChild(input);

                return field;
            };

            var renderMaterialForm = function (material) {
                if (!modalForm) {
                    return;
                }

                var media = material && material.media ? material.media : null;
                var titleInput = makeElement('input', 'modal-input');
                var subtitleInput = makeElement('input', 'modal-input');
                var statusSelect = makeElement('select', 'modal-select');
                var mediaKindSelect = makeElement('select', 'modal-select');
                var mediaSourceSelect = makeElement('select', 'modal-select');
                var mediaFileInput = makeElement('input', 'modal-input');
                var mediaUrlInput = makeElement('input', 'modal-input');
                var mediaSourceWrap = makeElement('div', 'modal-media-source');
                var mediaSourceField;
                var mediaFileField;
                var mediaUrlField;
                var mediaPreview = makeElement('div', 'modal-media-preview');
                var mediaHelper = makeElement('div', 'modal-helper', 'Gambar bisa memakai JPG, PNG, WebP, atau URL gambar. Video bisa memakai file MP4/WebM, URL video langsung, atau link YouTube.');
                var pointTextarea = makeElement('textarea', 'modal-textarea');
                var typeGroup = makeElement('div', 'modal-field');
                var typeGrid = makeElement('div', 'modal-check-grid');
                var activeTypes = material && material.types ? material.types : ['Artikel'];
                var previewFileUrl = '';

                modalForm.innerHTML = '';
                modalForm.hidden = false;

                titleInput.type = 'text';
                titleInput.value = material && material.title ? material.title : '';
                titleInput.placeholder = 'Judul materi';
                titleInput.setAttribute('data-material-form-title', '');

                subtitleInput.type = 'text';
                subtitleInput.value = material && material.subtitle ? material.subtitle : '';
                subtitleInput.placeholder = 'Ringkasan singkat materi';
                subtitleInput.setAttribute('data-material-form-subtitle', '');

                materialStatuses.forEach(function (status) {
                    var option = new Option(status, status);
                    option.selected = material && material.status === status;
                    statusSelect.appendChild(option);
                });

                statusSelect.setAttribute('data-material-form-status', '');

                [
                    ['', 'Tanpa Media'],
                    ['image', 'Gambar'],
                    ['video', 'Video']
                ].forEach(function (optionData) {
                    var option = new Option(optionData[1], optionData[0]);
                    option.selected = media ? media.kind === optionData[0] : optionData[0] === '';
                    mediaKindSelect.appendChild(option);
                });

                [
                    ['file', 'Ambil dari File'],
                    ['url', 'Ambil dari Internet']
                ].forEach(function (optionData) {
                    var option = new Option(optionData[1], optionData[0]);
                    option.selected = media ? media.source === optionData[0] : optionData[0] === 'file';
                    mediaSourceSelect.appendChild(option);
                });

                mediaKindSelect.setAttribute('data-material-form-media-kind', '');
                mediaSourceSelect.setAttribute('data-material-form-media-source', '');

                mediaFileInput.type = 'file';
                mediaFileInput.setAttribute('data-material-form-media-file', '');

                mediaUrlInput.type = 'url';
                mediaUrlInput.placeholder = 'https://contoh.com/materi.jpg atau link YouTube';
                mediaUrlInput.value = media && media.source === 'url' ? (media.originalUrl || media.src) : '';
                mediaUrlInput.setAttribute('data-material-form-media-url', '');
                mediaPreview.setAttribute('data-material-form-media-preview', '');
                mediaPreview.hidden = true;

                materialTypes.forEach(function (type) {
                    var label = makeElement('label', 'modal-check');
                    var input = document.createElement('input');
                    input.type = 'checkbox';
                    input.value = type;
                    input.checked = activeTypes.indexOf(type) !== -1;
                    input.setAttribute('data-material-form-type', '');
                    label.appendChild(input);
                    label.appendChild(document.createTextNode(type));
                    typeGrid.appendChild(label);
                });

                pointTextarea.value = material && material.points ? material.points.join('\n') : '';
                pointTextarea.placeholder = 'Tulis poin edukasi, satu poin per baris';
                pointTextarea.setAttribute('data-material-form-points', '');

                typeGroup.appendChild(makeElement('div', 'modal-group-label', 'Jenis Materi'));
                typeGroup.appendChild(typeGrid);
                modalForm.appendChild(buildInputField('Judul Materi', titleInput));
                modalForm.appendChild(buildInputField('Ringkasan', subtitleInput));
                modalForm.appendChild(buildInputField('Status', statusSelect));
                modalForm.appendChild(typeGroup);
                modalForm.appendChild(buildInputField('Media Materi', mediaKindSelect));
                mediaSourceField = buildInputField('Sumber Media', mediaSourceSelect);
                mediaFileField = buildInputField('Pilih File', mediaFileInput);
                mediaUrlField = buildInputField('URL Internet', mediaUrlInput);
                mediaSourceWrap.appendChild(mediaSourceField);
                mediaSourceWrap.appendChild(mediaFileField);
                modalForm.appendChild(mediaSourceWrap);
                modalForm.appendChild(mediaUrlField);
                modalForm.appendChild(mediaHelper);
                modalForm.appendChild(mediaPreview);
                modalForm.appendChild(buildInputField('Poin Edukasi', pointTextarea));

                var updateMediaPreview = function () {
                    var kind = mediaKindSelect.value;
                    var source = mediaSourceSelect.value;
                    var file = mediaFileInput.files && mediaFileInput.files[0] ? mediaFileInput.files[0] : null;
                    var url = normalize(mediaUrlInput.value);
                    var previewMedia = null;
                    var embedUrl;

                    if (!kind) {
                        renderMedia(mediaPreview, null, titleInput.value);
                        return;
                    }

                    if (source === 'file' && file) {
                        if (!previewFileUrl) {
                            previewFileUrl = URL.createObjectURL(file);
                        }

                        previewMedia = {
                            kind: kind,
                            source: 'file',
                            src: previewFileUrl,
                            name: file.name
                        };
                    } else if (source === 'file' && media && media.kind === kind && media.source === 'file') {
                        previewMedia = media;
                    } else if (source === 'url' && url) {
                        embedUrl = kind === 'video' ? getYoutubeEmbedUrl(url) : '';
                        previewMedia = {
                            kind: kind,
                            source: 'url',
                            src: url,
                            originalUrl: url,
                            provider: embedUrl ? 'youtube' : 'direct',
                            embedSrc: embedUrl
                        };
                    } else if (source === 'url' && media && media.kind === kind && media.source === 'url') {
                        previewMedia = media;
                    }

                    renderMedia(mediaPreview, previewMedia, titleInput.value);
                };

                var updateMediaControls = function () {
                    var kind = mediaKindSelect.value;
                    var source = mediaSourceSelect.value;
                    mediaFileInput.accept = kind === 'video' ? 'video/*' : 'image/*';
                    mediaSourceWrap.hidden = !kind;
                    mediaFileField.hidden = !kind || source !== 'file';
                    mediaUrlField.hidden = !kind || source !== 'url';
                    mediaHelper.hidden = !kind;
                    updateMediaPreview();
                };

                mediaKindSelect.addEventListener('change', updateMediaControls);
                mediaSourceSelect.addEventListener('change', updateMediaControls);
                mediaFileInput.addEventListener('change', function () {
                    if (previewFileUrl) {
                        URL.revokeObjectURL(previewFileUrl);
                        previewFileUrl = '';
                    }

                    updateMediaPreview();
                });
                mediaUrlInput.addEventListener('input', updateMediaPreview);
                titleInput.addEventListener('input', updateMediaPreview);
                updateMediaControls();
            };

            var getFormValue = function (selector, fallback) {
                var field = modalForm ? modalForm.querySelector(selector) : null;
                return field ? field.value : (fallback || '');
            };

            var readMaterialForm = function (baseMaterial) {
                var title = normalize(getFormValue('[data-material-form-title]', ''));
                var subtitle = normalize(getFormValue('[data-material-form-subtitle]', ''));
                var status = normalize(getFormValue('[data-material-form-status]', 'Draft')) || 'Draft';
                var pointsRaw = normalize(getFormValue('[data-material-form-points]', ''));
                var mediaKind = normalize(getFormValue('[data-material-form-media-kind]', ''));
                var mediaSource = normalize(getFormValue('[data-material-form-media-source]', 'file')) || 'file';
                var mediaUrl = normalize(getFormValue('[data-material-form-media-url]', ''));
                var mediaFileInput = modalForm ? modalForm.querySelector('[data-material-form-media-file]') : null;
                var mediaFile = mediaFileInput && mediaFileInput.files ? mediaFileInput.files[0] : null;
                var media = null;
                var baseMedia = baseMaterial && baseMaterial.media ? baseMaterial.media : null;
                var embedUrl;
                var types = Array.from(modalForm ? modalForm.querySelectorAll('[data-material-form-type]:checked') : []).map(function (input) {
                    return input.value;
                });

                if (!title) {
                    showStatus('Judul materi wajib diisi.', 'error');
                    return null;
                }

                if (!subtitle) {
                    showStatus('Ringkasan materi wajib diisi.', 'error');
                    return null;
                }

                if (!types.length) {
                    showStatus('Pilih minimal satu jenis materi.', 'error');
                    return null;
                }

                var points = pointsRaw
                    ? pointsRaw.split('\n').map(normalize).filter(Boolean)
                    : ['Materi siap dilengkapi dengan poin edukasi utama.'];

                if (mediaKind) {
                    if (mediaSource === 'file') {
                        if (mediaFile) {
                            if (mediaKind === 'image' && mediaFile.type.indexOf('image/') !== 0) {
                                showStatus('File yang dipilih harus berupa gambar.', 'error');
                                return null;
                            }

                            if (mediaKind === 'video' && mediaFile.type.indexOf('video/') !== 0) {
                                showStatus('File yang dipilih harus berupa video.', 'error');
                                return null;
                            }

                            media = {
                                kind: mediaKind,
                                source: 'file',
                                src: URL.createObjectURL(mediaFile),
                                name: mediaFile.name
                            };
                        } else if (baseMedia && baseMedia.kind === mediaKind && baseMedia.source === 'file') {
                            media = baseMedia;
                        } else {
                            showStatus('Pilih file ' + (mediaKind === 'video' ? 'video' : 'gambar') + ' terlebih dahulu.', 'error');
                            return null;
                        }
                    } else {
                        if (!mediaUrl) {
                            showStatus('Isi URL media dari internet terlebih dahulu.', 'error');
                            return null;
                        }

                        embedUrl = mediaKind === 'video' ? getYoutubeEmbedUrl(mediaUrl) : '';
                        media = {
                            kind: mediaKind,
                            source: 'url',
                            src: mediaUrl,
                            originalUrl: mediaUrl,
                            provider: embedUrl ? 'youtube' : 'direct',
                            embedSrc: embedUrl
                        };
                    }

                    if (mediaKind === 'image' && types.indexOf('Poster') === -1) {
                        types.push('Poster');
                    }

                    if (mediaKind === 'video' && types.indexOf('Video') === -1) {
                        types.push('Video');
                    }
                }

                return {
                    title: title,
                    emoji: baseMaterial && baseMaterial.emoji ? baseMaterial.emoji : (mediaKind === 'video' ? '🎥' : (mediaKind === 'image' ? '🖼️' : '📘')),
                    subtitle: subtitle,
                    points: points,
                    types: types,
                    status: status,
                    media: media,
                    received: baseMaterial && Number.isFinite(baseMaterial.received) ? baseMaterial.received : 0,
                    read: baseMaterial && Number.isFinite(baseMaterial.read) ? baseMaterial.read : 0,
                    quiz: baseMaterial && Number.isFinite(baseMaterial.quiz) ? baseMaterial.quiz : 0,
                    progress: baseMaterial && Number.isFinite(baseMaterial.progress) ? baseMaterial.progress : 0,
                    theme: baseMaterial && baseMaterial.theme ? baseMaterial.theme : themeOptions[materials.length % themeOptions.length]
                };
            };

            var renderRecipientPicker = function () {
                if (!modalForm) {
                    return;
                }

                var field = makeElement('div', 'modal-field');
                var grid = makeElement('div', 'modal-check-grid');

                modalForm.innerHTML = '';
                modalForm.hidden = false;
                field.appendChild(makeElement('div', 'modal-group-label', 'Pilih Penerima'));

                recipientOptions.forEach(function (recipient) {
                    var label = makeElement('label', 'modal-check');
                    var input = document.createElement('input');
                    input.type = 'checkbox';
                    input.value = recipient;
                    input.setAttribute('data-material-recipient', '');
                    label.appendChild(input);
                    label.appendChild(document.createTextNode(recipient));
                    grid.appendChild(label);
                });

                field.appendChild(grid);
                modalForm.appendChild(field);
            };

            var applyFilters = function () {
                var keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var type = typeFilter ? typeFilter.value.toLowerCase() : '';
                var status = statusFilter ? statusFilter.value.toLowerCase() : '';
                var visibleCount = 0;

                cards.forEach(function (card) {
                    var matchesSearch = !keyword || (card.dataset.materialTitle || '').indexOf(keyword) !== -1;
                    var matchesType = !type || (card.dataset.materialTypes || '').split('|').indexOf(type) !== -1;
                    var matchesStatus = !status || card.dataset.materialStatus === status;
                    var matchesFilter = matchesType && matchesStatus;
                    var isVisible = keyword
                        ? matchesSearch && matchesFilter
                        : matchesFilter && visibleCount < initialVisibleCardLimit;

                    card.hidden = !isVisible;
                    visibleCount += isVisible ? 1 : 0;
                });

                if (emptyState) {
                    emptyState.hidden = visibleCount !== 0;
                }
            };

            var closeModal = function () {
                if (!modal || modal.hidden) {
                    return;
                }

                modal.hidden = true;
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = previousBodyOverflow;

                if (lastFocusedElement && document.contains(lastFocusedElement) && typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus();
                }
            };

            var openModal = function (action, material, index) {
                if (!modal) {
                    return;
                }

                var wasModalOpen = !modal.hidden;
                var materialIndex = Number.isInteger(index) ? index : materials.indexOf(material);
                var title = 'Tambah Materi Baru';
                var kicker = '';
                var text = 'Siapkan artikel, video, poster, quiz, atau materi edukasi baru untuk ibu hamil trimester III.';
                var items = [
                    'Pilih jenis materi yang akan dibuat.',
                    'Lengkapi ringkasan dan poin edukasi utama.',
                    'Simpan sebagai draft atau aktifkan saat sudah siap dikirim.'
                ];

                resetModalExtras();

                if (material && action === 'edit') {
                    kicker = 'Edit materi';
                    title = 'Edit ' + material.title;
                    text = 'Ubah informasi materi, jenis konten, status, dan poin edukasi yang tampil pada card.';
                    items = material.points;
                    renderMaterialForm(material);
                    addModalAction('Simpan Perubahan', 'btn-pink', function () {
                        var card = Number.isInteger(materialIndex) ? cards[materialIndex] : null;
                        var updated = readMaterialForm(material);

                        if (!updated || !card) {
                            return;
                        }

                        Object.assign(material, updated);
                        syncMaterialCard(card, material, materialIndex);
                        applyFilters();
                        setModalContent('Edit materi', 'Edit ' + material.title, 'Perubahan sudah diterapkan pada card materi di halaman ini.', material.points);
                        renderMaterialForm(material);
                        showStatus('Perubahan materi berhasil diterapkan.');
                    });
                }

                if (material && action === 'stats') {
                    kicker = 'Statistik materi';
                    title = 'Statistik ' + material.title;
                    text = 'Ringkasan performa pembelajaran untuk materi ini.';
                    items = [
                        material.received + ' ibu menerima materi.',
                        material.read + ' ibu sudah membaca materi.',
                        'Rata-rata quiz ' + material.quiz + '%.',
                        'Progress edukasi ' + material.progress + '%.',
                        getMediaSummary(material.media)
                    ];
                    addModalAction('Cetak Statistik', 'btn-outline', function () {
                        window.print();
                    });
                    addModalAction('Kirim Materi', 'btn-pink', function () {
                        openModal('send', material, materialIndex);
                    });
                }

                if (material && action === 'send') {
                    kicker = 'Kirim materi';
                    title = 'Kirim ' + material.title;
                    text = 'Materi siap dikirim ke ibu hamil trimester III yang membutuhkan edukasi ASI.';
                    items = [
                        'Status materi: ' + material.status + '.',
                        'Jenis materi: ' + material.types.join(', ') + '.',
                        getMediaSummary(material.media),
                        'Pastikan nomor kontak pasien aktif sebelum pengiriman.'
                    ];
                    renderRecipientPicker();
                    addModalAction('Pilih Semua', 'btn-outline', function () {
                        Array.from(modalForm.querySelectorAll('[data-material-recipient]')).forEach(function (input) {
                            input.checked = true;
                        });
                    });
                    addModalAction('Kirim Materi', 'btn-pink', function () {
                        var card = Number.isInteger(materialIndex) ? cards[materialIndex] : null;
                        var selected = Array.from(modalForm.querySelectorAll('[data-material-recipient]:checked'));

                        if (!selected.length) {
                            showStatus('Pilih minimal satu penerima terlebih dahulu.', 'error');
                            return;
                        }

                        material.received += selected.length;
                        material.status = 'Aktif';

                        if (card) {
                            syncMaterialCard(card, material, materialIndex);
                        }

                        applyFilters();
                        showStatus('Materi dikirim ke ' + selected.length + ' ibu. Status materi otomatis aktif.');
                    });
                }

                if (action === 'add') {
                    var draftMaterial = {
                        title: '',
                        emoji: '',
                        subtitle: '',
                        points: [],
                        types: ['Artikel'],
                        status: 'Draft',
                        received: 0,
                        read: 0,
                        quiz: 0,
                        progress: 0,
                        theme: themeOptions[materials.length % themeOptions.length]
                    };

                    renderMaterialForm(draftMaterial);
                    addModalAction('Tambahkan ke Daftar', 'btn-pink', function () {
                        var newMaterial = readMaterialForm(draftMaterial);

                        if (!newMaterial || !materialGrid) {
                            return;
                        }

                        materials.push(newMaterial);

                        var newIndex = materials.length - 1;
                        var newCard = createMaterialCard(newMaterial, newIndex);
                        materialGrid.insertBefore(newCard, emptyState);
                        refreshCards();
                        applyFilters();
                        showStatus('Materi baru berhasil ditambahkan ke daftar.');
                    });
                }

                lastFocusedElement = document.activeElement;

                if (!wasModalOpen) {
                    previousBodyOverflow = document.body.style.overflow;
                }

                setModalContent(kicker, title, text, items);

                modal.hidden = false;
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';

                if (closeButton) {
                    closeButton.focus();
                }
            };

            [searchInput, typeFilter, statusFilter].forEach(function (field) {
                if (field) {
                    field.addEventListener('input', applyFilters);
                    field.addEventListener('change', applyFilters);
                }
            });

            refreshCards();
            bindMaterialActionButtons(document);

            document.querySelectorAll('[data-edukasi-modal-close]').forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            applyFilters();
        });
    </script>
</x-layouts.staff>
