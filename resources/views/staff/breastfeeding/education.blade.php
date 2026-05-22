<x-layouts.staff
    title="Monitoring Edukasi ASI"
    heading="Monitoring Edukasi ASI"
    description="Aktivitas Edukasi ASI ibu hamil trimester III"
    :show-topbar="false"
>
    <style>
        .asi-monitoring-dashboard {
            --asi-bg: #f4f7fb;
            --asi-ink: #0f172a;
            --asi-title: #1e293b;
            --asi-muted: #64748b;
            --asi-soft: #f8fafc;
            --asi-line: #e2e8f0;
            --asi-pink: #ff4f8b;
            --asi-hot-pink: #ff1493;
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", sans-serif;
            color: var(--asi-ink);
        }

        .asi-monitoring-dashboard * {
            box-sizing: border-box;
        }

        .asi-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .asi-page-title {
            margin: 0;
            color: var(--asi-title);
            font-size: clamp(1.55rem, 2.2vw, 1.9rem);
            font-weight: 800;
            letter-spacing: 0;
            line-height: 1.18;
        }

        .asi-page-subtitle {
            margin-top: .38rem;
            color: var(--asi-muted);
            font-size: .96rem;
            line-height: 1.55;
        }

        .asi-export-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            min-height: 2.85rem;
            border: 2px solid transparent;
            border-radius: 999px;
            background: var(--asi-pink);
            color: #fff;
            padding: .68rem 1.35rem;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
        }

        .asi-export-button:hover,
        .asi-export-button:focus-visible {
            background: #ec2f74;
            border-color: var(--asi-hot-pink);
            color: #fff;
            transform: translateY(-4px);
            box-shadow: 0 18px 34px rgba(255, 20, 147, .26);
            outline: none;
        }

        .asi-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.5rem;
        }

        .asi-dashboard-card,
        .asi-section-card {
            border: 2px solid transparent;
            border-radius: 1.75rem;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .asi-dashboard-card {
            width: 100%;
            height: 100%;
            padding: 1.5rem;
            color: inherit;
        }

        button.asi-dashboard-card,
        button.asi-mini-box,
        button.asi-warning-item {
            appearance: none;
            font: inherit;
            text-align: left;
            cursor: pointer;
        }

        .asi-dashboard-card[data-asi-detail],
        .asi-mini-box[data-asi-detail],
        .asi-warning-item[data-asi-detail],
        .asi-table tbody tr[data-asi-detail] {
            cursor: pointer;
        }

        .asi-dashboard-card:hover,
        .asi-dashboard-card:focus-visible,
        .asi-dashboard-card.is-filter-active {
            border-color: var(--asi-hot-pink);
            transform: translateY(-4px);
            box-shadow: 0 18px 38px rgba(255, 20, 147, .16);
            outline: none;
        }

        .asi-section-card:hover {
            border-color: rgba(255, 20, 147, .72);
            transform: translateY(-3px);
            box-shadow: 0 18px 38px rgba(255, 20, 147, .12);
        }

        .asi-card-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .asi-card-label {
            color: var(--asi-muted);
            font-size: .88rem;
            line-height: 1.35;
        }

        .asi-card-value {
            margin-top: .25rem;
            color: var(--asi-ink);
            font-size: clamp(1.75rem, 3vw, 2.15rem);
            font-weight: 800;
            line-height: 1.05;
        }

        .asi-icon-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.05rem;
            height: 4.05rem;
            flex: 0 0 4.05rem;
            border-radius: 1.35rem;
            color: #fff;
            font-size: 1.5rem;
        }

        .asi-icon-pink {
            background: linear-gradient(135deg, #ff7eb3, #ff4f8b);
        }

        .asi-icon-blue {
            background: linear-gradient(135deg, #60a5fa, #2563eb);
        }

        .asi-icon-green {
            background: linear-gradient(135deg, #4ade80, #16a34a);
        }

        .asi-icon-orange {
            background: linear-gradient(135deg, #fb923c, #f97316);
        }

        .asi-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(320px, 1fr);
            gap: 1.5rem;
            margin-top: 1.5rem;
            align-items: start;
        }

        .asi-main-stack {
            display: grid;
            gap: 1.5rem;
            min-width: 0;
        }

        .asi-side-stack {
            display: grid;
            gap: 1.5rem;
            align-content: start;
        }

        .asi-section-card {
            padding: 1.75rem;
        }

        .asi-section-card + .asi-section-card,
        .asi-chart-section {
            margin-top: 1.5rem;
        }

        .asi-main-stack .asi-chart-section {
            margin-top: 0;
        }

        .asi-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .asi-section-title {
            margin: 0;
            color: var(--asi-title);
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .asi-search-input,
        .asi-period-select {
            width: 100%;
            border: 1px solid var(--asi-line);
            border-radius: 999px;
            background: #fff;
            color: var(--asi-ink);
            padding: .72rem 1rem;
            font-size: .9rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .asi-search-input {
            max-width: 15.65rem;
        }

        .asi-period-select {
            max-width: 11.25rem;
        }

        .asi-search-input:focus,
        .asi-period-select:focus {
            border-color: var(--asi-pink);
            box-shadow: 0 0 0 4px rgba(255, 79, 139, .12);
        }

        .asi-search-input:hover,
        .asi-period-select:hover {
            border-color: var(--asi-hot-pink);
            transform: translateY(-3px);
            box-shadow: 0 14px 26px rgba(255, 20, 147, .13);
        }

        .asi-table-wrap {
            overflow-x: auto;
            padding-bottom: .15rem;
        }

        .asi-table {
            width: 100%;
            min-width: 720px;
            border-collapse: separate;
            border-spacing: 0 .88rem;
        }

        .asi-table thead th {
            padding: 0 1.1rem .1rem;
            color: #94a3b8;
            font-size: .88rem;
            font-weight: 600;
            text-align: left;
            white-space: nowrap;
        }

        .asi-table tbody td {
            background: var(--asi-soft);
            padding: 1.1rem;
            color: #334155;
            font-size: .92rem;
            vertical-align: middle;
        }

        .asi-table tbody td:first-child {
            border-radius: 1.1rem 0 0 1.1rem;
        }

        .asi-table tbody td:last-child {
            border-radius: 0 1.1rem 1.1rem 0;
        }

        .asi-table tbody tr[data-asi-detail] td {
            transition: background-color .2s ease, box-shadow .2s ease;
        }

        .asi-table tbody tr[data-asi-detail]:hover td,
        .asi-table tbody tr[data-asi-detail]:focus-visible td {
            background: #fff1f7;
            box-shadow: inset 0 0 0 1px rgba(255, 20, 147, .16);
        }

        .asi-table tbody tr[data-asi-detail]:focus-visible {
            outline: none;
        }

        .asi-mother-name {
            color: var(--asi-ink);
            font-weight: 800;
        }

        .asi-muted-small {
            display: inline-block;
            margin-top: .18rem;
            color: var(--asi-muted);
            font-size: .8rem;
        }

        .asi-progress {
            overflow: hidden;
            width: 100%;
            height: .62rem;
            border-radius: 999px;
            background: var(--asi-line);
        }

        .asi-progress-bar {
            height: 100%;
            border-radius: inherit;
        }

        .asi-progress-success {
            background: #22c55e;
        }

        .asi-progress-warning {
            background: #f59e0b;
        }

        .asi-progress-danger {
            background: #ef4444;
        }

        .asi-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.05rem;
            border-radius: 999px;
            padding: .45rem 1.1rem;
            font-size: .82rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .asi-badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .asi-badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .asi-badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .asi-empty-row[hidden] {
            display: none;
        }

        .asi-empty-row td {
            color: var(--asi-muted);
            text-align: center;
        }

        .asi-mini-box {
            width: 100%;
            border: 2px solid transparent;
            border-radius: 1.25rem;
            background: var(--asi-soft);
            padding: 1.1rem;
            color: inherit;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .asi-mini-box:hover,
        .asi-mini-box:focus-visible {
            border-color: var(--asi-hot-pink);
            transform: translateY(-3px);
            box-shadow: 0 14px 26px rgba(255, 20, 147, .12);
            outline: none;
        }

        .asi-mini-stack {
            display: grid;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .asi-mini-stack .asi-mini-box + .asi-mini-box {
            margin-top: 0;
        }

        .asi-mini-box + .asi-mini-box {
            margin-top: 1rem;
        }

        .asi-mini-box h6 {
            margin: 0 0 .6rem;
            color: var(--asi-muted);
            font-size: .88rem;
            font-weight: 600;
        }

        .asi-mini-box strong {
            color: var(--asi-ink);
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1;
        }

        .asi-warning-list {
            display: grid;
            gap: .75rem;
            margin-top: 1.5rem;
        }

        .asi-warning-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: .88rem;
            border: 2px solid transparent;
            border-radius: 1rem;
            background: #fff7ed;
            padding: .88rem;
            color: inherit;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .asi-warning-item:hover,
        .asi-warning-item:focus-visible {
            border-color: var(--asi-hot-pink);
            transform: translateY(-3px);
            box-shadow: 0 14px 26px rgba(255, 20, 147, .12);
            outline: none;
        }

        .asi-warning-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.8rem;
            height: 2.8rem;
            flex: 0 0 2.8rem;
            border-radius: .88rem;
            background: #fb923c;
            color: #fff;
        }

        .asi-warning-title {
            color: var(--asi-ink);
            font-size: .92rem;
            font-weight: 800;
            line-height: 1.35;
        }

        .asi-warning-text {
            margin-top: .15rem;
            color: var(--asi-muted);
            font-size: .8rem;
            line-height: 1.45;
        }

        .asi-chart-container {
            position: relative;
            height: 350px;
        }

        .asi-chart-fallback {
            display: none;
            height: 100%;
            place-items: center;
            border-radius: 1.25rem;
            background: var(--asi-soft);
            color: var(--asi-muted);
            font-size: .9rem;
            text-align: center;
            padding: 1rem;
        }

        .asi-chart-container.is-unavailable canvas {
            display: none;
        }

        .asi-chart-container.is-unavailable .asi-chart-fallback {
            display: grid;
        }

        .asi-modal[hidden] {
            display: none;
        }

        .asi-modal {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: grid;
            place-items: center;
            padding: 1rem;
        }

        .asi-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, .58);
            backdrop-filter: blur(4px);
        }

        .asi-modal-panel {
            position: relative;
            width: min(42rem, 100%);
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 1.35rem;
            background: #fff;
            padding: 1.35rem;
            box-shadow: 0 30px 80px rgba(15, 23, 42, .32);
        }

        .asi-modal-close {
            position: absolute;
            top: .9rem;
            right: .9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border: 1px solid var(--asi-line);
            border-radius: 999px;
            background: #fff;
            color: var(--asi-muted);
            cursor: pointer;
        }

        .asi-modal-close:hover,
        .asi-modal-close:focus-visible {
            border-color: var(--asi-hot-pink);
            color: var(--asi-hot-pink);
            outline: none;
        }

        .asi-modal-kicker {
            padding-right: 2.8rem;
            color: var(--asi-hot-pink);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .asi-modal-title {
            margin: .35rem 2.8rem .55rem 0;
            color: var(--asi-ink);
            font-size: clamp(1.25rem, 2.2vw, 1.65rem);
            font-weight: 900;
            line-height: 1.2;
        }

        .asi-modal-summary {
            margin: 0;
            color: var(--asi-muted);
            font-size: .95rem;
            line-height: 1.6;
        }

        .asi-modal-list {
            display: grid;
            gap: .6rem;
            margin: 1rem 0 0;
            padding: 0;
            list-style: none;
        }

        .asi-modal-list li {
            border-radius: .9rem;
            background: var(--asi-soft);
            padding: .78rem .9rem;
            color: #334155;
            font-size: .9rem;
            line-height: 1.45;
        }

        .asi-modal-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
            margin-top: 1rem;
        }

        .asi-modal-action {
            border: 0;
            border-radius: 999px;
            background: var(--asi-pink);
            color: #fff;
            padding: .68rem 1rem;
            font-size: .85rem;
            font-weight: 800;
            cursor: pointer;
        }

        .asi-modal-action:hover,
        .asi-modal-action:focus-visible {
            background: #ec2f74;
            outline: none;
        }

        .siria-nav-link {
            border: 2px solid transparent;
        }

        .siria-nav-link:hover,
        .siria-nav-link:focus-visible {
            border-color: var(--asi-hot-pink);
            transform: translateY(-4px);
            box-shadow: 0 16px 30px rgba(255, 20, 147, .28);
            outline: none;
        }

        .siria-nav-link.is-active {
            border-color: var(--asi-hot-pink);
        }

        @media print {
            .siria-sidebar,
            .siria-compact-mobile-topbar,
            .asi-export-button,
            .asi-search-input,
            .asi-period-select,
            .asi-modal {
                display: none !important;
            }

            .siria-content {
                margin-left: 0 !important;
            }

            .asi-dashboard-card,
            .asi-section-card {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
        }

        @media (max-width: 1180px) {
            .asi-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .asi-content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .asi-page-header {
                align-items: stretch;
            }

            .asi-export-button {
                width: 100%;
            }

            .asi-stat-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .asi-section-card,
            .asi-dashboard-card {
                border-radius: 1.2rem;
                padding: 1rem;
            }

            .asi-section-head {
                align-items: stretch;
            }

            .asi-search-input,
            .asi-period-select {
                max-width: none;
            }

            .asi-chart-container {
                height: 280px;
            }
        }

        @media (min-width: 769px) {
            .asi-monitoring-dashboard {
                display: grid;
                gap: .56rem;
            }

            .asi-page-header {
                gap: .56rem;
                margin-bottom: 0;
            }

            .asi-page-title {
                font-size: clamp(1.18rem, 1.55vw, 1.4rem);
                line-height: 1.16;
            }

            .asi-page-subtitle {
                margin-top: .16rem;
                font-size: .72rem;
                line-height: 1.28;
            }

            .asi-export-button {
                min-height: 2.2rem;
                padding: .48rem .95rem;
                font-size: .76rem;
            }

            .asi-stat-grid {
                gap: .6rem;
            }

            .asi-dashboard-card,
            .asi-section-card {
                border-radius: 1rem;
            }

            .asi-dashboard-card {
                padding: .72rem;
            }

            .asi-card-content {
                gap: .6rem;
            }

            .asi-card-label {
                font-size: .72rem;
                line-height: 1.22;
            }

            .asi-card-value {
                margin-top: .18rem;
                font-size: clamp(1.35rem, 2.1vw, 1.7rem);
            }

            .asi-icon-box {
                width: 2.7rem;
                height: 2.7rem;
                flex-basis: 2.7rem;
                border-radius: .86rem;
                font-size: 1.02rem;
            }

            .asi-content-grid {
                gap: .6rem;
                margin-top: 0;
                grid-template-columns: minmax(0, 1.22fr) minmax(270px, .78fr);
            }

            .asi-side-stack {
                gap: .6rem;
            }

            .asi-section-card {
                padding: .72rem;
            }

            .asi-section-card + .asi-section-card,
            .asi-chart-section {
                margin-top: .6rem;
            }

            .asi-section-head {
                gap: .58rem;
                margin-bottom: .58rem;
            }

            .asi-section-title {
                font-size: .98rem;
                line-height: 1.2;
            }

            .asi-search-input,
            .asi-period-select {
                min-height: 2.05rem;
                padding: .44rem .78rem;
                font-size: .76rem;
            }

            .asi-table {
                min-width: 680px;
                border-spacing: 0 .5rem;
            }

            .asi-table thead th {
                padding: 0 .78rem;
                font-size: .72rem;
            }

            .asi-table tbody td {
                padding: .72rem .78rem;
                font-size: .8rem;
            }

            .asi-table tbody td:first-child {
                border-radius: .82rem 0 0 .82rem;
            }

            .asi-table tbody td:last-child {
                border-radius: 0 .82rem .82rem 0;
            }

            .asi-muted-small {
                font-size: .67rem;
            }

            .asi-progress {
                height: .4rem;
            }

            .asi-badge {
                min-height: 1.5rem;
                padding: .28rem .68rem;
                font-size: .64rem;
            }

            .asi-mini-box {
                border-radius: .84rem;
                padding: .68rem;
            }

            .asi-mini-box + .asi-mini-box {
                margin-top: .45rem;
            }

            .asi-mini-stack {
                gap: .45rem;
                margin-top: .45rem;
            }

            .asi-mini-stack .asi-mini-box + .asi-mini-box {
                margin-top: 0;
            }

            .asi-mini-box h6 {
                margin-bottom: .36rem;
                font-size: .7rem;
            }

            .asi-mini-box strong {
                font-size: 1.18rem;
            }

            .asi-warning-list {
                gap: .42rem;
                margin-top: .45rem;
            }

            .asi-warning-item {
                gap: .5rem;
                border-radius: .82rem;
                padding: .5rem;
            }

            .asi-warning-icon {
                width: 2rem;
                height: 2rem;
                flex-basis: 2rem;
                border-radius: .62rem;
                font-size: .82rem;
            }

            .asi-warning-title {
                font-size: .7rem;
                line-height: 1.22;
            }

            .asi-warning-text {
                margin-top: .08rem;
                font-size: .62rem;
                line-height: 1.25;
            }

            .asi-chart-container {
                height: clamp(230px, 32vh, 300px);
            }
        }

        @media screen and (min-width: 1181px) {
            .siria-layout {
                height: 100vh;
                height: 100dvh;
                overflow: hidden;
            }

            .siria-content {
                --asi-page-pad: clamp(.62rem, 1vw, .9rem);
                height: 100vh;
                height: 100dvh;
                padding: var(--asi-page-pad) !important;
                overflow: hidden;
            }

            .siria-page-shell {
                gap: 0 !important;
                max-width: none;
                height: calc(100vh - var(--asi-page-pad) - var(--asi-page-pad));
                height: calc(100dvh - var(--asi-page-pad) - var(--asi-page-pad));
                min-height: 0;
            }

            .asi-monitoring-dashboard {
                height: 100%;
                min-height: 0;
                display: grid;
                grid-template-columns: 1fr;
                grid-template-rows: auto auto minmax(0, 1fr);
                grid-template-areas:
                    "header"
                    "stats"
                    "content";
                gap: .55rem !important;
                overflow: hidden;
            }

            .asi-page-header {
                grid-area: header;
                min-height: 0;
            }

            .asi-stat-grid {
                grid-area: stats;
            }

            .asi-content-grid {
                grid-area: content;
                display: grid;
                grid-template-columns: minmax(0, 1.55fr) minmax(315px, .95fr);
                gap: .55rem;
                min-height: 0;
                margin-top: 0;
                overflow: hidden;
                align-items: stretch;
            }

            .asi-main-stack,
            .asi-side-stack,
            .asi-chart-section {
                min-height: 0;
                overflow: hidden;
            }

            .asi-main-stack {
                height: 100%;
                grid-template-rows: minmax(0, .82fr) minmax(0, 1fr);
                gap: .55rem;
            }

            .asi-main-stack > .asi-section-card,
            .asi-chart-section {
                display: flex;
                flex-direction: column;
                min-height: 0;
                overflow: hidden;
            }

            .asi-side-stack {
                align-content: stretch;
                height: 100%;
                gap: .55rem;
                grid-template-rows: minmax(0, .92fr) minmax(0, .72fr);
            }

            .asi-side-stack > .asi-section-card {
                min-height: 0;
                overflow: hidden;
            }

            .asi-side-stack > .asi-section-card + .asi-section-card {
                margin-top: 0;
            }

            .asi-chart-section {
                grid-area: auto;
                margin-top: 0 !important;
            }

            .asi-table-wrap,
            .asi-chart-container {
                flex: 1 1 auto;
                min-height: 0;
            }

            .asi-table-wrap {
                overflow: hidden;
            }

            .asi-table {
                min-width: 0;
                table-layout: fixed;
                border-spacing: 0 .36rem;
            }

            .asi-table thead th,
            .asi-table tbody td {
                padding: .58rem .52rem;
                white-space: normal;
            }

            .asi-table thead th {
                font-size: .66rem;
            }

            .asi-table tbody td {
                font-size: .72rem;
                line-height: 1.22;
            }

            .asi-table thead th:nth-child(1),
            .asi-table tbody td:nth-child(1) {
                width: 25%;
            }

            .asi-table thead th:nth-child(2),
            .asi-table tbody td:nth-child(2) {
                width: 24%;
            }

            .asi-table thead th:nth-child(3),
            .asi-table tbody td:nth-child(3) {
                width: 11%;
            }

            .asi-table thead th:nth-child(4),
            .asi-table tbody td:nth-child(4) {
                width: 23%;
            }

            .asi-table thead th:nth-child(5),
            .asi-table tbody td:nth-child(5) {
                width: 17%;
            }

            .asi-mother-name {
                font-size: .76rem;
            }

            .asi-muted-small {
                margin-top: .1rem;
                font-size: .6rem;
            }

            .asi-badge {
                min-height: 1.26rem;
                padding: .2rem .45rem;
                font-size: .55rem;
                line-height: 1.08;
            }

            .asi-mini-stack {
                gap: .36rem;
                margin-top: .36rem;
            }

            .asi-mini-box {
                padding: .52rem;
            }

            .asi-mini-box h6 {
                margin-bottom: .24rem;
                font-size: .62rem;
                line-height: 1.12;
            }

            .asi-mini-box strong {
                font-size: 1rem;
            }

            .asi-warning-list {
                gap: .32rem;
                margin-top: .36rem;
            }

            .asi-warning-item {
                min-height: 0;
                gap: .38rem;
                padding: .38rem;
            }

            .asi-warning-icon {
                width: 1.7rem;
                height: 1.7rem;
                flex-basis: 1.7rem;
                font-size: .7rem;
            }

            .asi-warning-title {
                font-size: .64rem;
                line-height: 1.16;
            }

            .asi-warning-text {
                margin-top: .05rem;
                font-size: .55rem;
                line-height: 1.14;
            }

            .asi-chart-container {
                height: auto !important;
            }

            .asi-chart-fallback {
                min-height: 0;
            }
        }

        @media screen and (min-width: 1181px) and (max-height: 760px) {
            .asi-page-subtitle {
                display: none;
            }

            .asi-monitoring-dashboard {
                gap: .42rem !important;
            }

            .asi-dashboard-card,
            .asi-section-card {
                padding: .58rem;
            }

            .asi-icon-box {
                width: 2.25rem;
                height: 2.25rem;
                flex-basis: 2.25rem;
                font-size: .88rem;
            }

            .asi-card-value {
                font-size: 1.22rem;
            }

            .asi-section-head {
                margin-bottom: .4rem;
            }
        }
    </style>

    <div class="asi-monitoring-dashboard">
        <div class="asi-page-header">
            <div>
                <h1 class="asi-page-title">📚 Monitoring Edukasi ASI</h1>
                <div class="asi-page-subtitle">Aktivitas Edukasi ASI ibu hamil trimester III</div>
            </div>

            <button type="button" class="asi-export-button" data-asi-export>
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                <span>Export Laporan</span>
            </button>
        </div>

        <section class="asi-stat-grid" aria-label="Statistik edukasi ASI">
            <button type="button" class="asi-dashboard-card" data-asi-detail="active-mothers" data-asi-filter-source="active" aria-label="Buka detail ibu aktif belajar">
                <div class="asi-card-content">
                    <div>
                        <div class="asi-card-label">Ibu Aktif Belajar</div>
                        <div class="asi-card-value">35</div>
                    </div>
                    <div class="asi-icon-box asi-icon-pink" aria-hidden="true">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                </div>
            </button>

            <button type="button" class="asi-dashboard-card" data-asi-detail="opened-materials" data-asi-filter-source="all" aria-label="Buka detail materi dibuka">
                <div class="asi-card-content">
                    <div>
                        <div class="asi-card-label">Materi Dibuka</div>
                        <div class="asi-card-value">120</div>
                    </div>
                    <div class="asi-icon-box asi-icon-blue" aria-hidden="true">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                </div>
            </button>

            <button type="button" class="asi-dashboard-card" data-asi-detail="quiz-average" aria-label="Buka detail rata-rata quiz">
                <div class="asi-card-content">
                    <div>
                        <div class="asi-card-label">Rata-rata Quiz</div>
                        <div class="asi-card-value">82%</div>
                    </div>
                    <div class="asi-icon-box asi-icon-green" aria-hidden="true">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                </div>
            </button>

            <button type="button" class="asi-dashboard-card" data-asi-detail="inactive-mothers" data-asi-filter-source="inactive" aria-label="Buka detail ibu tidak aktif">
                <div class="asi-card-content">
                    <div>
                        <div class="asi-card-label">Ibu Tidak Aktif</div>
                        <div class="asi-card-value">5</div>
                    </div>
                    <div class="asi-icon-box asi-icon-orange" aria-hidden="true">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>
            </button>
        </section>

        <div class="asi-content-grid">
            <div class="asi-main-stack">
                <section class="asi-section-card" aria-labelledby="asi-activity-title">
                    <div class="asi-section-head">
                        <h2 id="asi-activity-title" class="asi-section-title">👩‍🍼 Aktivitas Belajar Ibu</h2>

                        <input
                            type="search"
                            class="asi-search-input"
                            placeholder="Cari nama ibu..."
                            aria-label="Cari nama ibu"
                            data-asi-search
                        >
                    </div>

                    <div class="asi-table-wrap">
                        <table class="asi-table">
                            <thead>
                                <tr>
                                    <th>Nama Ibu</th>
                                    <th>Materi</th>
                                    <th>Quiz</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody data-asi-table-body>
                                <tr data-asi-row data-name="fitriani" data-asi-status="active" data-asi-detail="mother-fitriani" role="button" tabindex="0">
                                    <td>
                                        <span class="asi-mother-name">Fitriani</span><br>
                                        <span class="asi-muted-small">34 Minggu</span>
                                    </td>
                                    <td>8 dari 10 materi</td>
                                    <td><strong>90</strong></td>
                                    <td>
                                        <div class="asi-progress" role="progressbar" aria-label="Progress Fitriani" aria-valuemin="0" aria-valuemax="100" aria-valuenow="90">
                                            <div class="asi-progress-bar asi-progress-success" style="width: 90%"></div>
                                        </div>
                                    </td>
                                    <td><span class="asi-badge asi-badge-success">Aktif</span></td>
                                </tr>

                                <tr data-asi-row data-name="nur aisyah" data-asi-status="warning" data-asi-detail="mother-nur-aisyah" role="button" tabindex="0">
                                    <td>
                                        <span class="asi-mother-name">Nur Aisyah</span><br>
                                        <span class="asi-muted-small">31 Minggu</span>
                                    </td>
                                    <td>3 dari 10 materi</td>
                                    <td><strong>45</strong></td>
                                    <td>
                                        <div class="asi-progress" role="progressbar" aria-label="Progress Nur Aisyah" aria-valuemin="0" aria-valuemax="100" aria-valuenow="45">
                                            <div class="asi-progress-bar asi-progress-warning" style="width: 45%"></div>
                                        </div>
                                    </td>
                                    <td><span class="asi-badge asi-badge-warning">Kurang Aktif</span></td>
                                </tr>

                                <tr data-asi-row data-name="melinda" data-asi-status="inactive" data-asi-detail="mother-melinda" data-asi-hidden-row="true" hidden role="button" tabindex="0">
                                    <td>
                                        <span class="asi-mother-name">Melinda</span><br>
                                        <span class="asi-muted-small">36 Minggu</span>
                                    </td>
                                    <td>1 dari 10 materi</td>
                                    <td><strong>20</strong></td>
                                    <td>
                                        <div class="asi-progress" role="progressbar" aria-label="Progress Melinda" aria-valuemin="0" aria-valuemax="100" aria-valuenow="20">
                                            <div class="asi-progress-bar asi-progress-danger" style="width: 20%"></div>
                                        </div>
                                    </td>
                                    <td><span class="asi-badge asi-badge-danger">Tidak Aktif</span></td>
                                </tr>

                                <tr class="asi-empty-row" data-asi-empty hidden>
                                    <td colspan="5">Nama ibu tidak ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="asi-section-card asi-chart-section" aria-labelledby="asi-chart-title">
                    <div class="asi-section-head">
                        <h2 id="asi-chart-title" class="asi-section-title">📈 Grafik Progres Edukasi ASI</h2>

                        <select class="asi-period-select" aria-label="Periode grafik edukasi" data-asi-period>
                            <option value="weekly">Mingguan</option>
                            <option value="monthly">Bulanan</option>
                        </select>
                    </div>

                    <div class="asi-chart-container" data-asi-chart-container>
                        <canvas id="chartEdukasi"></canvas>
                        <div class="asi-chart-fallback">Grafik belum dapat dimuat. Periksa koneksi Chart.js lalu muat ulang halaman.</div>
                    </div>
                </section>
            </div>

            <aside class="asi-side-stack" aria-label="Ringkasan quiz dan perhatian">
                <section class="asi-section-card" aria-labelledby="asi-quiz-title">
                    <h2 id="asi-quiz-title" class="asi-section-title">🧠 Hasil Quiz Edukasi</h2>

                    <div class="asi-mini-stack">
                        <button type="button" class="asi-mini-box" data-asi-detail="quiz-imd">
                            <h6>Materi IMD</h6>
                            <strong>90%</strong>
                        </button>

                        <button type="button" class="asi-mini-box" data-asi-detail="quiz-technique">
                            <h6>Teknik Menyusui</h6>
                            <strong>85%</strong>
                        </button>

                        <button type="button" class="asi-mini-box" data-asi-detail="quiz-pumped-asi">
                            <h6>ASI Perah</h6>
                            <strong>60%</strong>
                        </button>
                    </div>
                </section>

                <section class="asi-section-card" aria-labelledby="asi-attention-title">
                    <h2 id="asi-attention-title" class="asi-section-title">⚠️ Perlu Perhatian</h2>

                    <div class="asi-warning-list">
                        <button type="button" class="asi-warning-item" data-asi-detail="warning-unopened">
                            <div class="asi-warning-icon" aria-hidden="true">
                                <i class="fa-solid fa-book"></i>
                            </div>

                            <div>
                                <div class="asi-warning-title">5 ibu belum membuka edukasi minggu ini</div>
                                <div class="asi-warning-text">Segera lakukan follow up edukasi</div>
                            </div>
                        </button>

                        <button type="button" class="asi-warning-item" data-asi-detail="warning-low-quiz">
                            <div class="asi-warning-icon" aria-hidden="true">
                                <i class="fa-solid fa-brain"></i>
                            </div>

                            <div>
                                <div class="asi-warning-title">3 ibu memiliki skor quiz rendah</div>
                                <div class="asi-warning-text">Perlu edukasi tambahan</div>
                            </div>
                        </button>
                    </div>
                </section>
            </aside>
        </div>

        <div class="asi-modal" data-asi-modal hidden aria-hidden="true">
            <div class="asi-modal-backdrop" data-asi-modal-close></div>
            <section class="asi-modal-panel" role="dialog" aria-modal="true" aria-labelledby="asi-modal-title" data-asi-modal-panel>
                <button type="button" class="asi-modal-close" data-asi-modal-close aria-label="Tutup detail">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
                <div class="asi-modal-kicker" data-asi-modal-kicker></div>
                <h2 id="asi-modal-title" class="asi-modal-title" data-asi-modal-title></h2>
                <p class="asi-modal-summary" data-asi-modal-summary></p>
                <ul class="asi-modal-list" data-asi-modal-list></ul>
                <div class="asi-modal-actions" data-asi-modal-actions></div>
            </section>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.querySelector('.asi-monitoring-dashboard');

            if (!root) {
                return;
            }

            var searchInput = root.querySelector('[data-asi-search]');
            var rows = Array.from(root.querySelectorAll('[data-asi-row]'));
            var emptyRow = root.querySelector('[data-asi-empty]');
            var exportButton = root.querySelector('[data-asi-export]');
            var periodSelect = root.querySelector('[data-asi-period]');
            var chartContainer = root.querySelector('[data-asi-chart-container]');
            var chartCanvas = document.getElementById('chartEdukasi');
            var modal = root.querySelector('[data-asi-modal]');
            var modalPanel = root.querySelector('[data-asi-modal-panel]');
            var modalTitle = root.querySelector('[data-asi-modal-title]');
            var modalKicker = root.querySelector('[data-asi-modal-kicker]');
            var modalSummary = root.querySelector('[data-asi-modal-summary]');
            var modalList = root.querySelector('[data-asi-modal-list]');
            var modalActions = root.querySelector('[data-asi-modal-actions]');
            var modalCloseButton = root.querySelector('.asi-modal-close');
            var detailOpeners = Array.from(root.querySelectorAll('[data-asi-detail]'));
            var filterSources = Array.from(root.querySelectorAll('[data-asi-filter-source]'));
            var activeFilter = 'default';
            var lastFocusedElement = null;
            var previousBodyOverflow = '';
            var chartInstance = null;

            var detailContent = {
                'active-mothers': {
                    kicker: 'Statistik edukasi',
                    title: '35 Ibu Aktif Belajar',
                    summary: 'Ibu dalam kelompok ini masih membuka materi, mengikuti quiz, atau menyelesaikan panduan edukasi ASI pada periode berjalan.',
                    items: [
                        'Fitriani menjadi contoh progres baik dengan 8 dari 10 materi selesai dan skor quiz 90.',
                        'Pertahankan pengingat ringan agar ibu tetap menyelesaikan dua materi terakhir.',
                        'Gunakan daftar ini untuk menentukan ibu yang siap mendapat materi lanjutan.'
                    ],
                    actions: [{ label: 'Tampilkan ibu aktif', filter: 'active' }]
                },
                'opened-materials': {
                    kicker: 'Aktivitas materi',
                    title: '120 Materi Dibuka',
                    summary: 'Angka ini merangkum seluruh pembukaan materi edukasi ASI oleh ibu hamil trimester III.',
                    items: [
                        'Materi yang paling sering dibuka: IMD dan teknik menyusui.',
                        'Materi ASI perah masih perlu didorong karena nilai quiznya paling rendah.',
                        'Gunakan data pembukaan materi untuk memilih topik konseling berikutnya.'
                    ],
                    actions: [{ label: 'Tampilkan semua ibu', filter: 'all' }]
                },
                'quiz-average': {
                    kicker: 'Evaluasi pemahaman',
                    title: 'Rata-rata Quiz 82%',
                    summary: 'Rerata quiz menunjukkan pemahaman umum cukup baik, dengan satu topik yang masih perlu penguatan.',
                    items: [
                        'Materi IMD: 90%, pemahaman sudah kuat.',
                        'Teknik menyusui: 85%, tetap perlu simulasi praktik.',
                        'ASI perah: 60%, perlu edukasi tambahan tentang jadwal perah dan penyimpanan.'
                    ],
                    actions: [{ label: 'Lihat grafik progres', chart: true }]
                },
                'inactive-mothers': {
                    kicker: 'Prioritas tindak lanjut',
                    title: '5 Ibu Tidak Aktif',
                    summary: 'Kelompok ini belum membuka edukasi minggu ini atau memiliki progres materi yang sangat rendah.',
                    items: [
                        'Melinda baru membuka 1 dari 10 materi dan skor quiz terakhir 20.',
                        'Hubungi ibu yang tidak aktif melalui reminder atau jadwalkan konseling singkat.',
                        'Mulai dari topik paling dasar: IMD, tanda cukup ASI, dan dukungan keluarga.'
                    ],
                    actions: [{ label: 'Tampilkan ibu tidak aktif', filter: 'inactive' }]
                },
                'mother-fitriani': {
                    kicker: 'Detail ibu',
                    title: 'Fitriani',
                    summary: 'Usia kehamilan 34 minggu, progres edukasi 90%, status aktif belajar.',
                    items: [
                        'Materi selesai: 8 dari 10 materi.',
                        'Skor quiz terakhir: 90.',
                        'Saran tindak lanjut: lanjutkan materi ASI perah dan dukungan keluarga.'
                    ],
                    actions: [{ label: 'Lihat grafik progres', chart: true }]
                },
                'mother-nur-aisyah': {
                    kicker: 'Detail ibu',
                    title: 'Nur Aisyah',
                    summary: 'Usia kehamilan 31 minggu, progres edukasi 45%, status kurang aktif.',
                    items: [
                        'Materi selesai: 3 dari 10 materi.',
                        'Skor quiz terakhir: 45.',
                        'Saran tindak lanjut: jadwalkan penguatan materi IMD dan teknik menyusui.'
                    ],
                    actions: [{ label: 'Tampilkan kurang aktif', filter: 'warning' }]
                },
                'mother-melinda': {
                    kicker: 'Detail ibu',
                    title: 'Melinda',
                    summary: 'Usia kehamilan 36 minggu, progres edukasi 20%, status tidak aktif.',
                    items: [
                        'Materi selesai: 1 dari 10 materi.',
                        'Skor quiz terakhir: 20.',
                        'Saran tindak lanjut: follow up segera dan mulai ulang edukasi dasar ASI.'
                    ],
                    actions: [{ label: 'Tampilkan ibu tidak aktif', filter: 'inactive' }]
                },
                'quiz-imd': {
                    kicker: 'Hasil quiz',
                    title: 'Materi IMD 90%',
                    summary: 'Pemahaman ibu tentang inisiasi menyusu dini sudah kuat.',
                    items: [
                        'Pertahankan edukasi tentang kontak kulit ke kulit pada jam pertama.',
                        'Tambahkan skenario singkat bila ibu atau bayi perlu pemantauan setelah persalinan.',
                        'Gunakan hasil ini sebagai dasar penguatan rencana persalinan.'
                    ],
                    actions: [{ label: 'Lihat grafik progres', chart: true }]
                },
                'quiz-technique': {
                    kicker: 'Hasil quiz',
                    title: 'Teknik Menyusui 85%',
                    summary: 'Pemahaman teknik menyusui cukup baik, namun tetap perlu latihan posisi dan perlekatan.',
                    items: [
                        'Ulangi tanda perlekatan efektif pada sesi konseling.',
                        'Gunakan demonstrasi posisi menyusui agar ibu lebih percaya diri.',
                        'Pantau keluhan puting nyeri sebagai sinyal perlekatan belum optimal.'
                    ],
                    actions: [{ label: 'Lihat grafik progres', chart: true }]
                },
                'quiz-pumped-asi': {
                    kicker: 'Hasil quiz',
                    title: 'ASI Perah 60%',
                    summary: 'Topik ASI perah menjadi area terendah dan perlu edukasi tambahan.',
                    items: [
                        'Tekankan jadwal perah, cara penyimpanan, dan cara menghangatkan ASI.',
                        'Berikan contoh rencana perah untuk ibu yang akan kembali bekerja.',
                        'Pastikan keluarga memahami cara memberi ASI perah yang aman.'
                    ],
                    actions: [{ label: 'Tampilkan ibu kurang aktif', filter: 'warning' }]
                },
                'warning-unopened': {
                    kicker: 'Perlu perhatian',
                    title: '5 Ibu Belum Membuka Edukasi',
                    summary: 'Ibu yang belum membuka edukasi minggu ini perlu reminder agar progres tidak berhenti.',
                    items: [
                        'Kirim pengingat dan tawarkan bantuan membuka materi.',
                        'Prioritaskan ibu trimester akhir karena waktu persiapan semakin dekat.',
                        'Catat respons ibu sebagai bahan follow up berikutnya.'
                    ],
                    actions: [{ label: 'Tampilkan ibu tidak aktif', filter: 'inactive' }]
                },
                'warning-low-quiz': {
                    kicker: 'Perlu perhatian',
                    title: '3 Ibu Memiliki Skor Quiz Rendah',
                    summary: 'Skor rendah menandakan materi perlu dijelaskan ulang dengan contoh praktis.',
                    items: [
                        'Mulai dari topik ASI perah dan teknik menyusui.',
                        'Gunakan pertanyaan singkat setelah edukasi untuk cek pemahaman.',
                        'Buat catatan tindak lanjut pada kunjungan berikutnya.'
                    ],
                    actions: [{ label: 'Tampilkan kurang aktif', filter: 'warning' }]
                }
            };

            var updateFilterSourceState = function () {
                filterSources.forEach(function (source) {
                    source.classList.toggle(
                        'is-filter-active',
                        activeFilter !== 'default' && source.dataset.asiFilterSource === activeFilter
                    );
                });
            };

            var applyTableFilters = function () {
                if (!rows.length) {
                    return;
                }

                var keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var rowStatus = row.dataset.asiStatus || '';
                    var matchesSearch = !keyword || (row.dataset.name || '').indexOf(keyword) !== -1;
                    var matchesFilter = activeFilter === 'default' || activeFilter === 'all' || rowStatus === activeFilter;
                    var isDefaultHidden = row.dataset.asiHiddenRow === 'true' && activeFilter === 'default' && keyword === '';
                    var isVisible = matchesSearch && matchesFilter && !isDefaultHidden;

                    row.hidden = !isVisible;
                    visibleCount += isVisible ? 1 : 0;
                });

                if (emptyRow) {
                    emptyRow.hidden = visibleCount !== 0;
                }
            };

            var setActiveFilter = function (filter) {
                activeFilter = filter || 'default';
                updateFilterSourceState();
                applyTableFilters();
            };

            if (searchInput && rows.length) {
                searchInput.addEventListener('input', applyTableFilters);
            }

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    window.print();
                });
            }

            var closeModal = function () {
                if (!modal || modal.hidden) {
                    return;
                }

                modal.hidden = true;
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = previousBodyOverflow;

                if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus();
                }
            };

            var addModalAction = function (action) {
                if (!modalActions || !action || !action.label) {
                    return;
                }

                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'asi-modal-action';
                button.textContent = action.label;
                button.addEventListener('click', function () {
                    if (action.filter) {
                        setActiveFilter(action.filter);
                        closeModal();

                        var firstVisibleRow = rows.find(function (row) {
                            return !row.hidden;
                        });

                        if (firstVisibleRow && typeof firstVisibleRow.focus === 'function') {
                            firstVisibleRow.focus();
                        }
                    }

                    if (action.chart && chartContainer) {
                        closeModal();
                        chartContainer.closest('.asi-section-card')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
                modalActions.appendChild(button);
            };

            var openDetail = function (key) {
                var detail = detailContent[key];

                if (!modal || !detail) {
                    return;
                }

                lastFocusedElement = document.activeElement;
                previousBodyOverflow = document.body.style.overflow;

                if (modalKicker) {
                    modalKicker.textContent = detail.kicker || 'Detail';
                }

                if (modalTitle) {
                    modalTitle.textContent = detail.title || '';
                }

                if (modalSummary) {
                    modalSummary.textContent = detail.summary || '';
                }

                if (modalList) {
                    modalList.innerHTML = '';
                    (detail.items || []).forEach(function (item) {
                        var listItem = document.createElement('li');
                        listItem.textContent = item;
                        modalList.appendChild(listItem);
                    });
                }

                if (modalActions) {
                    modalActions.innerHTML = '';
                    (detail.actions || []).forEach(addModalAction);
                }

                modal.hidden = false;
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';

                if (modalCloseButton) {
                    modalCloseButton.focus();
                } else if (modalPanel) {
                    modalPanel.focus();
                }
            };

            detailOpeners.forEach(function (opener) {
                opener.addEventListener('click', function () {
                    openDetail(opener.dataset.asiDetail);
                });

                if (opener.tagName !== 'BUTTON') {
                    opener.addEventListener('keydown', function (event) {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            openDetail(opener.dataset.asiDetail);
                        }
                    });
                }
            });

            if (modal) {
                root.querySelectorAll('[data-asi-modal-close]').forEach(function (closer) {
                    closer.addEventListener('click', closeModal);
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        closeModal();
                    }
                });
            }

            applyTableFilters();

            var chartSets = {
                weekly: {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5'],
                    data: [45, 60, 72, 85, 92]
                },
                monthly: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
                    data: [52, 64, 71, 84, 91]
                }
            };

            var buildChartConfig = function (selectedSet) {
                return {
                    type: 'line',
                    data: {
                        labels: selectedSet.labels,
                        datasets: [{
                            label: 'Progress Edukasi',
                            data: selectedSet.data,
                            borderColor: '#ff4f8b',
                            backgroundColor: 'rgba(255, 79, 139, 0.12)',
                            borderWidth: 4,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5,
                            pointBackgroundColor: '#ff4f8b'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function (value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                };
            };

            var renderChart = function (period) {
                var selectedSet = chartSets[period] || chartSets.weekly;

                if (!chartCanvas || !window.Chart) {
                    if (chartContainer) {
                        chartContainer.classList.add('is-unavailable');
                    }

                    return;
                }

                if (chartInstance) {
                    chartInstance.destroy();
                }

                chartInstance = new Chart(chartCanvas, buildChartConfig(selectedSet));
            };

            renderChart(periodSelect ? periodSelect.value : 'weekly');

            if (periodSelect) {
                periodSelect.addEventListener('change', function () {
                    renderChart(periodSelect.value);
                });
            }
        });
    </script>
</x-layouts.staff>
