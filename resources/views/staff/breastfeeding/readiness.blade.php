<x-layouts.staff
    title="Monitoring Kesiapan Menyusui"
    heading="Monitoring Kesiapan Menyusui"
    description="Skor Monitoring kesiapan ibu hamil trimester III menuju ASI eksklusif"
    :show-topbar="false"
>
    <style>
        .asi-readiness-dashboard {
            --readiness-ink: #0f172a;
            --readiness-title: #1e293b;
            --readiness-muted: #64748b;
            --readiness-soft: #f8fafc;
            --readiness-line: #e2e8f0;
            --readiness-pink: #ff4f8b;
            --readiness-hot-pink: #ff1493;
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", sans-serif;
            color: var(--readiness-ink);
        }

        .asi-readiness-dashboard * {
            box-sizing: border-box;
        }

        .readiness-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .readiness-page-title {
            margin: 0;
            color: var(--readiness-title);
            font-size: clamp(1.55rem, 2.2vw, 1.9rem);
            font-weight: 800;
            letter-spacing: 0;
            line-height: 1.18;
        }

        .readiness-page-subtitle {
            margin-top: .32rem;
            color: var(--readiness-muted);
            font-size: .96rem;
            line-height: 1.55;
        }

        .readiness-export-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            min-height: 2.9rem;
            border: 0;
            border-radius: 999px;
            background: var(--readiness-pink);
            color: #fff;
            padding: .72rem 1.4rem;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(255, 79, 139, .16);
            transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
        }

        .readiness-export-button:hover,
        .readiness-export-button:focus-visible {
            background: #ec2f74;
            color: #fff;
            transform: translateY(-4px);
            box-shadow: 0 18px 34px rgba(255, 79, 139, .28);
            outline: none;
        }

        .readiness-openable {
            border: 1px solid transparent;
            cursor: pointer;
            outline: none;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease, background-color .22s ease;
        }

        .readiness-openable:hover,
        .readiness-openable:focus-visible {
            border-color: var(--readiness-hot-pink);
            transform: translateY(-5px);
            box-shadow: 0 22px 44px rgba(15, 23, 42, .12);
        }

        .readiness-openable:focus-visible {
            box-shadow: 0 0 0 4px rgba(255, 20, 147, .14), 0 22px 44px rgba(15, 23, 42, .12);
        }

        .readiness-openable:hover .readiness-icon-box,
        .readiness-openable:focus-visible .readiness-icon-box,
        .readiness-openable:hover .readiness-warning-icon,
        .readiness-openable:focus-visible .readiness-warning-icon {
            transform: scale(1.05);
        }

        .readiness-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.5rem;
        }

        .readiness-dashboard-card,
        .readiness-section-box {
            border: 0;
            border-radius: 1.75rem;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
        }

        .readiness-dashboard-card {
            height: 100%;
            padding: 1.5rem;
        }

        .readiness-dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 38px rgba(15, 23, 42, .08);
        }

        .readiness-card-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .readiness-card-content > div:first-child {
            min-width: 0;
        }

        .readiness-card-label {
            color: var(--readiness-muted);
            font-size: .88rem;
            line-height: 1.35;
            overflow-wrap: break-word;
        }

        .readiness-card-value {
            margin-top: .25rem;
            color: var(--readiness-ink);
            font-size: clamp(1.75rem, 3vw, 2.15rem);
            font-weight: 800;
            line-height: 1.05;
        }

        .readiness-icon-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.05rem;
            height: 4.05rem;
            flex: 0 0 4.05rem;
            border-radius: 1.35rem;
            color: #fff;
            font-size: 1.5rem;
            transition: transform .22s ease;
        }

        .readiness-icon-pink {
            background: linear-gradient(135deg, #ff7eb3, #ff4f8b);
        }

        .readiness-icon-green {
            background: linear-gradient(135deg, #4ade80, #16a34a);
        }

        .readiness-icon-blue {
            background: linear-gradient(135deg, #60a5fa, #2563eb);
        }

        .readiness-icon-orange {
            background: linear-gradient(135deg, #fb923c, #f97316);
        }

        .readiness-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(320px, 1fr);
            gap: 1.5rem;
            margin-top: 1.5rem;
            align-items: start;
        }

        .readiness-main-stack {
            display: grid;
            gap: 1.5rem;
            min-width: 0;
        }

        .readiness-side-stack {
            display: grid;
            gap: 1.5rem;
            align-content: start;
        }

        .readiness-mother-section {
            min-width: 0;
        }

        .readiness-section-box {
            padding: 1.75rem;
        }

        .readiness-chart-section {
            margin-top: 1.5rem;
        }

        .readiness-main-stack .readiness-chart-section {
            margin-top: 0;
        }

        .readiness-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .readiness-section-title {
            margin: 0;
            color: var(--readiness-title);
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .readiness-search-input,
        .readiness-period-select {
            width: 100%;
            border: 1px solid var(--readiness-line);
            border-radius: 999px;
            background: #fff;
            color: var(--readiness-ink);
            padding: .72rem 1rem;
            font-size: .9rem;
            outline: none;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .readiness-search-input {
            max-width: 15.65rem;
        }

        .readiness-period-select {
            max-width: 11.25rem;
        }

        .readiness-search-input:focus,
        .readiness-period-select:focus {
            border-color: var(--readiness-pink);
            box-shadow: 0 0 0 4px rgba(255, 79, 139, .12);
        }

        .readiness-search-input:hover,
        .readiness-period-select:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, .09);
        }

        .readiness-mother-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        .readiness-mother-card {
            border-radius: 1.5rem;
            background: var(--readiness-soft);
            padding: 1.4rem;
        }

        .readiness-mother-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.25rem;
        }

        .readiness-mother-head > div:first-child {
            min-width: 0;
        }

        .readiness-mother-name {
            margin: 0 0 .25rem;
            color: var(--readiness-ink);
            font-size: 1.08rem;
            font-weight: 800;
            line-height: 1.25;
        }

        .readiness-mother-meta {
            color: var(--readiness-muted);
            font-size: .82rem;
            line-height: 1.45;
        }

        .readiness-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.05rem;
            border-radius: 999px;
            padding: .45rem 1.1rem;
            font-size: .82rem;
            font-weight: 800;
            max-width: min(100%, 12.5rem);
            text-align: center;
            line-height: 1.15;
            white-space: normal;
        }

        .readiness-status-ready,
        .readiness-good {
            background: #dcfce7;
            color: #166534;
        }

        .readiness-status-warning,
        .readiness-medium {
            background: #fef3c7;
            color: #92400e;
        }

        .readiness-status-neutral {
            background: #e0f2fe;
            color: #075985;
        }

        .readiness-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .readiness-score-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .95rem;
        }

        .readiness-score-box {
            border-radius: 1.25rem;
            background: #fff;
            padding: 1.1rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(15, 23, 42, .03);
        }

        .readiness-score-box.readiness-openable:hover,
        .readiness-score-box.readiness-openable:focus-visible {
            box-shadow: 0 18px 34px rgba(255, 79, 139, .16);
        }

        .readiness-score-title {
            color: var(--readiness-muted);
            font-size: .82rem;
            line-height: 1.35;
        }

        .readiness-score-value {
            margin-top: .3rem;
            color: var(--readiness-pink);
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 800;
            line-height: 1;
        }

        .readiness-progress-caption {
            display: inline-block;
            margin-top: 1.25rem;
            color: var(--readiness-muted);
            font-size: .82rem;
        }

        .readiness-progress {
            overflow: hidden;
            width: 100%;
            height: .75rem;
            margin-top: .55rem;
            border-radius: 999px;
            background: var(--readiness-line);
        }

        .readiness-progress-bar {
            height: 100%;
            border-radius: inherit;
        }

        .readiness-progress-success {
            background: #22c55e;
        }

        .readiness-progress-warning {
            background: #f59e0b;
        }

        .readiness-progress-neutral {
            background: #38bdf8;
        }

        .readiness-mother-card.is-hidden {
            display: none;
        }

        .readiness-indicator-list {
            display: grid;
            gap: .72rem;
            margin-top: .85rem;
        }

        .readiness-indicator-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            border-radius: 1rem;
            padding: .55rem .65rem;
        }

        .readiness-indicator-item.readiness-openable:hover,
        .readiness-indicator-item.readiness-openable:focus-visible {
            background: #f8fafc;
        }

        .readiness-indicator-label {
            color: #334155;
            font-size: .92rem;
            font-weight: 700;
            line-height: 1.35;
            min-width: 0;
            overflow-wrap: break-word;
        }

        .readiness-indicator-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 1.8rem;
            border-radius: 999px;
            padding: .38rem 1rem;
            font-size: .75rem;
            font-weight: 800;
            max-width: 11rem;
            text-align: center;
            line-height: 1.15;
            white-space: normal;
        }

        .readiness-warning-list {
            display: grid;
            gap: .72rem;
            margin-top: .85rem;
        }

        .readiness-warning-box {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            border-radius: 1.25rem;
            background: #fff7ed;
            padding: .85rem;
        }

        .readiness-warning-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.8rem;
            height: 2.8rem;
            flex: 0 0 2.8rem;
            border-radius: .88rem;
            background: #fb923c;
            color: #fff;
            transition: transform .22s ease;
        }

        .readiness-warning-box > div:last-child {
            min-width: 0;
        }

        .readiness-warning-title {
            color: var(--readiness-ink);
            font-size: .92rem;
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: break-word;
        }

        .readiness-warning-text {
            margin-top: .2rem;
            color: var(--readiness-muted);
            font-size: .8rem;
            line-height: 1.45;
            overflow-wrap: break-word;
        }

        .readiness-empty-state[hidden] {
            display: none;
        }

        .readiness-empty-state {
            border-radius: 1.25rem;
            background: var(--readiness-soft);
            color: var(--readiness-muted);
            padding: 1.25rem;
            text-align: center;
            font-size: .9rem;
        }

        .readiness-chart-container {
            position: relative;
            height: 300px;
        }

        .readiness-dashboard-card.readiness-openable,
        .readiness-mother-card.readiness-openable,
        .readiness-score-box.readiness-openable,
        .readiness-indicator-item.readiness-openable,
        .readiness-warning-box.readiness-openable,
        .readiness-chart-container.readiness-openable {
            border: 2px solid transparent;
        }

        .readiness-dashboard-card.readiness-openable:hover,
        .readiness-dashboard-card.readiness-openable:focus-visible,
        .readiness-mother-card.readiness-openable:hover,
        .readiness-mother-card.readiness-openable:focus-visible,
        .readiness-score-box.readiness-openable:hover,
        .readiness-score-box.readiness-openable:focus-visible,
        .readiness-indicator-item.readiness-openable:hover,
        .readiness-indicator-item.readiness-openable:focus-visible,
        .readiness-warning-box.readiness-openable:hover,
        .readiness-warning-box.readiness-openable:focus-visible,
        .readiness-chart-container.readiness-openable:hover,
        .readiness-chart-container.readiness-openable:focus-visible {
            border-color: var(--readiness-hot-pink);
        }

        .readiness-chart-fallback {
            display: none;
            height: 100%;
            place-items: center;
            border-radius: 1.25rem;
            background: var(--readiness-soft);
            color: var(--readiness-muted);
            font-size: .9rem;
            text-align: center;
            padding: 1rem;
        }

        .readiness-chart-container.is-unavailable canvas {
            display: none;
        }

        .readiness-chart-container.is-unavailable .readiness-chart-fallback {
            display: grid;
        }

        .readiness-detail-modal {
            position: fixed;
            inset: 0;
            z-index: 70;
            display: grid;
            place-items: center;
            padding: clamp(.9rem, 2vw, 1.5rem);
            background: rgba(15, 23, 42, .5);
            backdrop-filter: blur(5px);
        }

        .readiness-detail-modal[hidden] {
            display: none;
        }

        .readiness-detail-dialog {
            width: min(520px, 100%);
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, .92);
            background: #fff;
            padding: 1.25rem;
            box-shadow: 0 28px 70px rgba(15, 23, 42, .28);
            outline: none;
        }

        .readiness-detail-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            border-bottom: 1px solid #eef2f7;
            padding-bottom: .95rem;
        }

        .readiness-detail-title {
            margin: 0;
            color: var(--readiness-title);
            font-size: 1.15rem;
            font-weight: 800;
            line-height: 1.3;
        }

        .readiness-detail-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            flex: 0 0 2.25rem;
            border: 0;
            border-radius: 999px;
            background: var(--readiness-pink);
            color: #fff;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            line-height: 1;
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
        }

        .readiness-detail-close:hover,
        .readiness-detail-close:focus-visible {
            background: #ec2f74;
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(255, 79, 139, .25);
            outline: none;
        }

        .readiness-detail-body {
            margin-top: 1rem;
            color: #475569;
            font-size: .94rem;
            line-height: 1.65;
            white-space: pre-line;
        }

        .readiness-detail-action {
            margin-top: 1rem;
            border-radius: 1rem;
            background: #fdf2f8;
            color: #be185d;
            padding: .85rem .95rem;
            font-size: .88rem;
            font-weight: 700;
            line-height: 1.55;
            white-space: pre-line;
        }

        .readiness-detail-action:empty {
            display: none;
        }

        .readiness-modal-open {
            overflow: hidden;
        }

        .siria-content {
            padding: clamp(.65rem, 1.2vw, 1rem);
        }

        .siria-page-shell {
            gap: .55rem;
            max-width: 1600px;
        }

        .asi-readiness-dashboard {
            display: grid;
            gap: .65rem;
        }

        .readiness-page-header {
            margin-bottom: 0;
        }

        .readiness-page-title {
            font-size: clamp(1.18rem, 1.55vw, 1.45rem);
        }

        .readiness-page-subtitle {
            margin-top: .18rem;
            font-size: .78rem;
            line-height: 1.35;
        }

        .readiness-export-button {
            min-height: 2.25rem;
            padding: .48rem 1rem;
            font-size: .8rem;
        }

        .readiness-stat-grid {
            gap: .65rem;
        }

        .readiness-dashboard-card {
            border-radius: 1.1rem;
            padding: .75rem;
        }

        .readiness-card-content {
            gap: .65rem;
        }

        .readiness-card-label {
            font-size: .74rem;
        }

        .readiness-card-value {
            font-size: clamp(1.25rem, 2vw, 1.55rem);
        }

        .readiness-icon-box {
            width: 2.75rem;
            height: 2.75rem;
            flex-basis: 2.75rem;
            border-radius: .9rem;
            font-size: 1.05rem;
        }

        .readiness-content-grid {
            gap: .65rem;
            margin-top: 0;
            grid-template-columns: minmax(0, 1.22fr) minmax(270px, .78fr);
            align-items: start;
        }

        .readiness-side-stack {
            gap: .65rem;
        }

        .readiness-section-box {
            border-radius: 1.1rem;
            padding: .72rem;
        }

        .readiness-chart-section {
            margin-top: 0;
        }

        .readiness-section-head {
            gap: .65rem;
            margin-bottom: .65rem;
        }

        .readiness-section-title {
            font-size: .98rem;
        }

        .readiness-search-input,
        .readiness-period-select {
            min-height: 2.1rem;
            padding: .46rem .8rem;
            font-size: .78rem;
        }

        .readiness-mother-list {
            grid-template-columns: 1fr;
            gap: .65rem;
        }

        .readiness-mother-card {
            border-radius: 1rem;
            padding: .68rem;
        }

        .readiness-mother-head {
            gap: .55rem;
            margin-bottom: .65rem;
        }

        .readiness-mother-name {
            margin-bottom: .1rem;
            font-size: .88rem;
        }

        .readiness-mother-meta {
            font-size: .68rem;
        }

        .readiness-status {
            min-height: 1.55rem;
            padding: .3rem .7rem;
            font-size: .66rem;
        }

        .readiness-score-grid {
            gap: .38rem;
        }

        .readiness-score-box {
            border-radius: .8rem;
            padding: .45rem .34rem;
        }

        .readiness-score-title {
            font-size: .64rem;
        }

        .readiness-score-value {
            margin-top: .2rem;
            font-size: clamp(1rem, 1.6vw, 1.25rem);
        }

        .readiness-progress-caption {
            margin-top: .6rem;
            font-size: .67rem;
        }

        .readiness-progress {
            height: .42rem;
            margin-top: .3rem;
        }

        .readiness-indicator-list {
            gap: .38rem;
            margin-top: .42rem;
        }

        .readiness-indicator-item {
            gap: .48rem;
            padding: .36rem .48rem;
            border-radius: .78rem;
        }

        .readiness-indicator-label {
            font-size: .74rem;
        }

        .readiness-indicator-badge {
            min-height: 1.45rem;
            max-width: 8.8rem;
            padding: .23rem .58rem;
            font-size: .62rem;
        }

        .readiness-warning-list {
            gap: .42rem;
            margin-top: .42rem;
        }

        .readiness-warning-box {
            gap: .55rem;
            border-radius: .9rem;
            padding: .55rem;
        }

        .readiness-warning-icon {
            width: 2.15rem;
            height: 2.15rem;
            flex-basis: 2.15rem;
            border-radius: .65rem;
            font-size: .86rem;
        }

        .readiness-warning-title {
            font-size: .72rem;
        }

        .readiness-warning-text {
            margin-top: .12rem;
            font-size: .64rem;
        }

        .readiness-chart-container {
            height: clamp(140px, 18vh, 190px);
        }

        .readiness-detail-dialog {
            padding: 1rem;
        }

        @media (min-width: 1181px) {
            .asi-readiness-dashboard {
                min-height: auto;
                grid-template-rows: none;
                overflow: visible;
            }

            .readiness-content-grid,
            .readiness-section-box,
            .readiness-side-stack,
            .readiness-mother-list {
                min-height: 0;
            }

            .readiness-openable:hover,
            .readiness-openable:focus-visible {
                transform: translateY(-3px);
            }
        }

        @media print {
            .siria-sidebar,
            .siria-compact-mobile-topbar,
            .readiness-export-button,
            .readiness-search-input,
            .readiness-period-select,
            .readiness-detail-modal {
                display: none !important;
            }

            .siria-content {
                margin-left: 0 !important;
            }

            .readiness-dashboard-card,
            .readiness-section-box {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
        }

        @media (max-width: 1180px) {
            .siria-compact-mobile-topbar {
                margin-bottom: .55rem;
                padding: .68rem;
                border-radius: 1rem;
            }

            .siria-compact-mobile-title h1 {
                font-size: 1.05rem;
            }

            .siria-compact-mobile-title p {
                font-size: .72rem;
                line-height: 1.28;
            }

            .readiness-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .readiness-content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .readiness-page-header {
                align-items: stretch;
                gap: .5rem;
            }

            .readiness-export-button {
                width: 100%;
            }

            .readiness-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .5rem;
            }

            .readiness-score-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .42rem;
            }

            .readiness-section-box,
            .readiness-dashboard-card,
            .readiness-mother-card {
                border-radius: .95rem;
                padding: .68rem;
            }

            .readiness-card-content {
                gap: .45rem;
            }

            .readiness-icon-box {
                width: 2.35rem;
                height: 2.35rem;
                flex-basis: 2.35rem;
                border-radius: .78rem;
                font-size: .92rem;
            }

            .readiness-card-label {
                font-size: .66rem;
            }

            .readiness-card-value {
                font-size: 1.25rem;
            }

            .readiness-section-head {
                align-items: stretch;
                margin-bottom: .55rem;
            }

            .readiness-section-title {
                font-size: .9rem;
            }

            .readiness-search-input,
            .readiness-period-select {
                max-width: none;
            }

            .readiness-mother-list {
                grid-template-columns: 1fr;
                gap: .55rem;
            }

            .readiness-mother-head {
                margin-bottom: .55rem;
            }

            .readiness-warning-box {
                padding: .52rem;
            }

            .readiness-chart-container {
                height: 210px;
            }
        }

        @media (max-width: 430px) {
            .siria-content {
                padding: .5rem;
            }

            .siria-compact-mobile-topbar {
                gap: .52rem;
                padding: .55rem;
            }

            .siria-mobile-menu {
                padding: .58rem .7rem;
                border-radius: .78rem;
                font-size: .78rem;
            }

            .readiness-page-title {
                font-size: 1.02rem;
            }

            .readiness-page-subtitle {
                font-size: .68rem;
            }

            .readiness-export-button {
                min-height: 2rem;
                padding: .42rem .8rem;
                font-size: .72rem;
            }

            .readiness-dashboard-card {
                padding: .55rem;
            }

            .readiness-card-content {
                align-items: flex-start;
            }

            .readiness-icon-box {
                width: 2rem;
                height: 2rem;
                flex-basis: 2rem;
                border-radius: .68rem;
                font-size: .82rem;
            }

            .readiness-card-label {
                font-size: .6rem;
            }

            .readiness-card-value {
                font-size: 1.08rem;
            }

            .readiness-chart-container {
                height: 170px;
            }
        }

        @media (max-width: 1180px) {
            .readiness-side-stack {
                gap: .5rem;
            }

            .readiness-side-stack > .readiness-section-box {
                overflow: visible;
                border-radius: 1rem;
                padding: .62rem;
            }

            .readiness-indicator-list,
            .readiness-warning-list {
                gap: .32rem;
                margin-top: .38rem;
            }

            .readiness-indicator-item {
                min-height: 2rem;
                gap: .4rem;
                border-radius: .72rem;
                padding: .28rem .42rem;
            }

            .readiness-indicator-label {
                font-size: .68rem;
                line-height: 1.22;
            }

            .readiness-indicator-badge {
                min-width: 3.25rem;
                min-height: 1.28rem;
                max-width: 7.2rem;
                padding: .18rem .46rem;
                font-size: .58rem;
                line-height: 1.08;
            }

            .readiness-warning-box {
                min-height: 0;
                gap: .46rem;
                border-radius: .82rem;
                padding: .45rem;
            }

            .readiness-warning-icon {
                width: 1.9rem;
                height: 1.9rem;
                flex-basis: 1.9rem;
                border-radius: .6rem;
                font-size: .78rem;
            }

            .readiness-warning-title {
                font-size: .68rem;
                line-height: 1.22;
            }

            .readiness-warning-text {
                margin-top: .08rem;
                font-size: .6rem;
                line-height: 1.25;
            }

            .readiness-chart-section {
                margin-top: .65rem;
            }
        }

        @media (min-width: 700px) and (max-width: 1180px) {
            .readiness-side-stack {
                grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
                align-items: start;
            }
        }

        @media (max-width: 699px) {
            .readiness-side-stack {
                grid-template-columns: 1fr;
            }
        }

        @media screen {
            .siria-content {
                padding: .42rem !important;
            }

            .siria-page-shell,
            .asi-readiness-dashboard {
                gap: .34rem !important;
            }

            .asi-readiness-dashboard {
                transform: translateY(clamp(6px, 1vh, 12px));
            }

            .siria-compact-mobile-topbar {
                margin-bottom: .28rem !important;
                padding: .42rem .55rem !important;
                border-radius: .78rem !important;
            }

            .siria-compact-mobile-title h1 {
                font-size: .9rem !important;
                line-height: 1.1 !important;
            }

            .siria-compact-mobile-title p {
                margin-top: .04rem !important;
                font-size: .58rem !important;
                line-height: 1.15 !important;
            }

            .readiness-page-header {
                gap: .32rem !important;
                margin-bottom: 0 !important;
            }

            .readiness-page-title {
                font-size: clamp(.9rem, 1.15vw, 1.08rem) !important;
                line-height: 1.12 !important;
            }

            .readiness-page-subtitle {
                display: none !important;
            }

            .readiness-export-button {
                min-height: 1.75rem !important;
                padding: .32rem .62rem !important;
                font-size: .62rem !important;
            }

            .readiness-stat-grid {
                gap: .34rem !important;
            }

            .readiness-dashboard-card,
            .readiness-section-box,
            .readiness-mother-card {
                border-radius: .82rem !important;
                padding: .48rem !important;
            }

            .readiness-card-content {
                gap: .36rem !important;
            }

            .readiness-card-label {
                font-size: .58rem !important;
                line-height: 1.16 !important;
            }

            .readiness-card-value {
                margin-top: .1rem !important;
                font-size: 1rem !important;
            }

            .readiness-icon-box {
                width: 1.9rem !important;
                height: 1.9rem !important;
                flex-basis: 1.9rem !important;
                border-radius: .62rem !important;
                font-size: .76rem !important;
            }

            .readiness-content-grid,
            .readiness-main-stack,
            .readiness-side-stack {
                gap: .34rem !important;
            }

            .readiness-section-head {
                gap: .32rem !important;
                margin-bottom: .32rem !important;
            }

            .readiness-section-title {
                font-size: .78rem !important;
                line-height: 1.12 !important;
            }

            .readiness-search-input,
            .readiness-period-select {
                min-height: 1.7rem !important;
                padding: .28rem .56rem !important;
                font-size: .62rem !important;
            }

            .readiness-mother-head {
                gap: .32rem !important;
                margin-bottom: .32rem !important;
            }

            .readiness-mother-name {
                margin-bottom: .04rem !important;
                font-size: .72rem !important;
                line-height: 1.12 !important;
            }

            .readiness-mother-meta {
                font-size: .54rem !important;
                line-height: 1.12 !important;
            }

            .readiness-status {
                min-height: 1.18rem !important;
                max-width: 7.2rem !important;
                padding: .16rem .42rem !important;
                font-size: .52rem !important;
                line-height: 1.08 !important;
            }

            .readiness-score-grid {
                gap: .24rem !important;
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            }

            .readiness-score-box {
                border-radius: .56rem !important;
                padding: .26rem .2rem !important;
            }

            .readiness-score-title {
                font-size: .47rem !important;
                line-height: 1.08 !important;
            }

            .readiness-score-value {
                margin-top: .1rem !important;
                font-size: .82rem !important;
            }

            .readiness-progress-caption {
                display: none !important;
            }

            .readiness-progress {
                height: .26rem !important;
                margin-top: .28rem !important;
            }

            .readiness-indicator-list,
            .readiness-warning-list {
                gap: .22rem !important;
                margin-top: .24rem !important;
            }

            .readiness-indicator-item {
                min-height: 1.46rem !important;
                gap: .28rem !important;
                border-radius: .56rem !important;
                padding: .18rem .3rem !important;
            }

            .readiness-indicator-label {
                font-size: .55rem !important;
                line-height: 1.12 !important;
            }

            .readiness-indicator-badge {
                min-width: 2.65rem !important;
                min-height: 1.04rem !important;
                max-width: 5.8rem !important;
                padding: .12rem .32rem !important;
                font-size: .48rem !important;
                line-height: 1.05 !important;
            }

            .readiness-warning-box {
                gap: .32rem !important;
                border-radius: .62rem !important;
                padding: .3rem !important;
            }

            .readiness-warning-icon {
                width: 1.46rem !important;
                height: 1.46rem !important;
                flex-basis: 1.46rem !important;
                border-radius: .45rem !important;
                font-size: .6rem !important;
            }

            .readiness-warning-title {
                font-size: .56rem !important;
                line-height: 1.12 !important;
            }

            .readiness-warning-text {
                margin-top: .04rem !important;
                font-size: .49rem !important;
                line-height: 1.12 !important;
            }

            .readiness-chart-section {
                margin-top: .2rem !important;
            }

            .readiness-chart-container {
                height: clamp(170px, 28vh, 230px) !important;
            }
        }

        @media (max-width: 699px) {
            .readiness-stat-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            }

            .readiness-dashboard-card {
                min-height: 2.9rem !important;
            }

            .readiness-icon-box {
                display: none !important;
            }

            .readiness-export-button span {
                display: none !important;
            }
        }

        @media (min-width: 1181px) and (max-height: 860px) {
            .asi-readiness-dashboard {
                grid-template-rows: auto auto auto auto !important;
            }

            .readiness-chart-container {
                height: clamp(175px, 27vh, 220px) !important;
            }
        }

        @media (min-width: 1181px) {
            .siria-content {
                padding: clamp(.8rem, 1.25vw, 1.2rem) !important;
            }

            .siria-page-shell,
            .asi-readiness-dashboard {
                gap: .56rem !important;
            }

            .asi-readiness-dashboard {
                transform: none !important;
            }

            .readiness-page-header {
                gap: .56rem !important;
            }

            .readiness-page-title {
                font-size: clamp(1.18rem, 1.55vw, 1.4rem) !important;
                line-height: 1.16 !important;
            }

            .readiness-page-subtitle {
                display: block !important;
                margin-top: .16rem !important;
                font-size: .72rem !important;
                line-height: 1.28 !important;
            }

            .readiness-export-button {
                min-height: 2.2rem !important;
                padding: .48rem .95rem !important;
                font-size: .76rem !important;
            }

            .readiness-stat-grid {
                gap: .6rem !important;
            }

            .readiness-dashboard-card,
            .readiness-section-box,
            .readiness-mother-card {
                border-radius: 1rem !important;
                padding: .72rem !important;
            }

            .readiness-card-content,
            .readiness-content-grid,
            .readiness-main-stack,
            .readiness-side-stack {
                gap: .6rem !important;
            }

            .readiness-card-label {
                font-size: .72rem !important;
                line-height: 1.22 !important;
            }

            .readiness-card-value {
                margin-top: .18rem !important;
                font-size: clamp(1.35rem, 2.1vw, 1.7rem) !important;
            }

            .readiness-icon-box {
                width: 2.7rem !important;
                height: 2.7rem !important;
                flex-basis: 2.7rem !important;
                border-radius: .86rem !important;
                font-size: 1.02rem !important;
            }

            .readiness-section-head {
                gap: .58rem !important;
                margin-bottom: .58rem !important;
            }

            .readiness-section-title {
                font-size: .98rem !important;
                line-height: 1.2 !important;
            }

            .readiness-search-input,
            .readiness-period-select {
                min-height: 2.05rem !important;
                padding: .44rem .78rem !important;
                font-size: .76rem !important;
            }

            .readiness-mother-head {
                gap: .52rem !important;
                margin-bottom: .58rem !important;
            }

            .readiness-mother-name {
                margin-bottom: .1rem !important;
                font-size: .86rem !important;
                line-height: 1.18 !important;
            }

            .readiness-mother-meta {
                font-size: .67rem !important;
                line-height: 1.22 !important;
            }

            .readiness-status {
                min-height: 1.5rem !important;
                max-width: 9rem !important;
                padding: .28rem .68rem !important;
                font-size: .64rem !important;
                line-height: 1.12 !important;
            }

            .readiness-score-grid {
                gap: .38rem !important;
            }

            .readiness-score-box {
                border-radius: .74rem !important;
                padding: .42rem .32rem !important;
            }

            .readiness-score-title {
                font-size: .6rem !important;
                line-height: 1.12 !important;
            }

            .readiness-score-value {
                margin-top: .16rem !important;
                font-size: 1.08rem !important;
            }

            .readiness-progress {
                height: .4rem !important;
                margin-top: .42rem !important;
            }

            .readiness-indicator-list,
            .readiness-warning-list {
                gap: .38rem !important;
                margin-top: .42rem !important;
            }

            .readiness-indicator-item {
                min-height: 1.95rem !important;
                gap: .46rem !important;
                border-radius: .74rem !important;
                padding: .34rem .48rem !important;
            }

            .readiness-indicator-label {
                font-size: .72rem !important;
                line-height: 1.2 !important;
            }

            .readiness-indicator-badge {
                min-width: 3.3rem !important;
                min-height: 1.38rem !important;
                max-width: 7.8rem !important;
                padding: .22rem .52rem !important;
                font-size: .6rem !important;
                line-height: 1.08 !important;
            }

            .readiness-warning-box {
                gap: .5rem !important;
                border-radius: .84rem !important;
                padding: .5rem !important;
            }

            .readiness-warning-icon {
                width: 2rem !important;
                height: 2rem !important;
                flex-basis: 2rem !important;
                border-radius: .62rem !important;
                font-size: .8rem !important;
            }

            .readiness-warning-title {
                font-size: .7rem !important;
                line-height: 1.22 !important;
            }

            .readiness-warning-text {
                margin-top: .1rem !important;
                font-size: .62rem !important;
                line-height: 1.25 !important;
            }

            .readiness-chart-section {
                margin-top: .32rem !important;
            }

            .readiness-chart-container {
                height: clamp(230px, 32vh, 300px) !important;
            }
        }

    </style>

    <div class="asi-readiness-dashboard">
        <div class="readiness-page-header">
            <div>
                <h1 class="readiness-page-title">🍼 Monitoring Kesiapan Menyusui</h1>
                <div class="readiness-page-subtitle">Skor Monitoring kesiapan ibu hamil trimester III menuju ASI eksklusif</div>
            </div>

            <button type="button" class="readiness-export-button" data-readiness-export>
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                <span>Export Data</span>
            </button>
        </div>

        <section class="readiness-stat-grid" aria-label="Statistik kesiapan menyusui">
            <article
                class="readiness-dashboard-card readiness-openable"
                role="button"
                tabindex="0"
                aria-label="Buka detail ibu siap menyusui"
                data-readiness-open
                data-readiness-title="Ibu Siap Menyusui"
                data-readiness-detail="28 ibu sudah masuk kategori siap menyusui berdasarkan pengetahuan ASI, kesiapan mental, dukungan keluarga, dan skor total."
                data-readiness-action="Pertahankan edukasi penguatan, simulasi posisi menyusui, dan rencana IMD saat persalinan."
            >
                <div class="readiness-card-content">
                    <div>
                        <div class="readiness-card-label">Ibu Siap Menyusui</div>
                        <div class="readiness-card-value">28</div>
                    </div>
                    <div class="readiness-icon-box readiness-icon-green" aria-hidden="true">
                        <i class="fa-solid fa-heart-circle-check"></i>
                    </div>
                </div>
            </article>

            <article
                class="readiness-dashboard-card readiness-openable"
                role="button"
                tabindex="0"
                aria-label="Buka detail perlu pendampingan"
                data-readiness-open
                data-readiness-title="Perlu Pendampingan"
                data-readiness-detail="7 ibu masih membutuhkan pendampingan karena skor pengetahuan, mental, atau dukungan keluarga belum optimal."
                data-readiness-action="Prioritaskan konseling singkat, libatkan pendamping, dan jadwalkan follow up sebelum persalinan."
            >
                <div class="readiness-card-content">
                    <div>
                        <div class="readiness-card-label">Perlu Pendampingan</div>
                        <div class="readiness-card-value">7</div>
                    </div>
                    <div class="readiness-icon-box readiness-icon-orange" aria-hidden="true">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                </div>
            </article>

            <article
                class="readiness-dashboard-card readiness-openable"
                role="button"
                tabindex="0"
                aria-label="Buka detail dukungan suami"
                data-readiness-open
                data-readiness-title="Dukungan Suami"
                data-readiness-detail="80% ibu tercatat memiliki dukungan suami atau keluarga yang cukup untuk memulai ASI eksklusif."
                data-readiness-action="Lanjutkan edukasi keluarga tentang IMD, rawat gabung, dan dukungan pekerjaan rumah setelah ibu melahirkan."
            >
                <div class="readiness-card-content">
                    <div>
                        <div class="readiness-card-label">Dukungan Suami</div>
                        <div class="readiness-card-value">80%</div>
                    </div>
                    <div class="readiness-icon-box readiness-icon-blue" aria-hidden="true">
                        <i class="fa-solid fa-people-roof"></i>
                    </div>
                </div>
            </article>

            <article
                class="readiness-dashboard-card readiness-openable"
                role="button"
                tabindex="0"
                aria-label="Buka detail rata-rata kesiapan"
                data-readiness-open
                data-readiness-title="Rata-rata Kesiapan"
                data-readiness-detail="Rata-rata kesiapan menyusui berada di 84%, menunjukkan mayoritas ibu sudah memahami dasar ASI eksklusif."
                data-readiness-action="Gunakan grafik tren untuk melihat apakah edukasi mingguan atau bulanan perlu ditingkatkan."
            >
                <div class="readiness-card-content">
                    <div>
                        <div class="readiness-card-label">Rata-rata Kesiapan</div>
                        <div class="readiness-card-value">84%</div>
                    </div>
                    <div class="readiness-icon-box readiness-icon-pink" aria-hidden="true">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
            </article>
        </section>

        <div class="readiness-content-grid">
            <div class="readiness-main-stack">
                <section class="readiness-section-box readiness-mother-section" aria-labelledby="readiness-mother-title">
                <div class="readiness-section-head">
                    <h2 id="readiness-mother-title" class="readiness-section-title">👩‍🍼 Data Kesiapan Ibu</h2>

                    <input
                        type="search"
                        class="readiness-search-input"
                        placeholder="Cari nama ibu..."
                        aria-label="Cari nama ibu"
                        data-readiness-search
                    >
                </div>

                @php
                    $readinessProfiles = [
                        'fitriani' => [
                            'status_label' => 'Siap ASI Eksklusif',
                            'status_class' => 'readiness-status-ready',
                            'progress_class' => 'readiness-progress-success',
                            'scores' => [
                                'pengetahuan' => 90,
                                'mental' => 88,
                                'dukungan' => 92,
                                'total' => 90,
                            ],
                            'detail' => 'Skor total kesiapan 90%, dengan pengetahuan 90, mental 88, dan dukungan 92.',
                            'action' => 'Ibu sudah siap ASI eksklusif. Lanjutkan penguatan teknik menyusui, tanda cukup ASI, dan rencana IMD.',
                            'score_details' => [
                                'pengetahuan' => 'Skor pengetahuan 90. Ibu sudah memahami ASI eksklusif, IMD, dan tanda bayi cukup ASI.',
                                'mental' => 'Skor mental 88. Ibu menunjukkan keyakinan yang baik untuk mulai menyusui setelah persalinan.',
                                'dukungan' => 'Skor dukungan 92. Pendamping dan keluarga sudah mendukung rencana ASI eksklusif.',
                                'total' => 'Total kesiapan 90%. Semua indikator utama berada pada kategori baik.',
                            ],
                            'score_actions' => [
                                'pengetahuan' => 'Berikan materi penguatan tentang posisi dan perlekatan agar kesiapan tetap konsisten.',
                                'mental' => 'Dukung dengan afirmasi, latihan respons saat ASI belum lancar, dan rencana bantuan hari pertama.',
                                'dukungan' => 'Libatkan keluarga dalam edukasi rawat gabung, dukungan istirahat, dan penghindaran susu tambahan tanpa indikasi.',
                                'total' => 'Pertahankan edukasi dan siapkan follow up setelah persalinan untuk memantau perlekatan awal.',
                            ],
                        ],
                        'nur aisyah' => [
                            'status_label' => 'Perlu Pendampingan',
                            'status_class' => 'readiness-status-warning',
                            'progress_class' => 'readiness-progress-warning',
                            'scores' => [
                                'pengetahuan' => 60,
                                'mental' => 58,
                                'dukungan' => 55,
                                'total' => 58,
                            ],
                            'detail' => 'Skor total kesiapan 58%, dengan pengetahuan 60, mental 58, dan dukungan 55.',
                            'action' => 'Ibu perlu pendampingan. Fokuskan konseling pada kepercayaan diri, dukungan keluarga, dan rencana bantuan setelah persalinan.',
                            'score_details' => [
                                'pengetahuan' => 'Skor pengetahuan 60. Pemahaman dasar sudah ada, tetapi materi IMD dan tanda cukup ASI perlu diulang.',
                                'mental' => 'Skor mental 58. Ibu masih membutuhkan penguatan keyakinan dan dukungan saat menghadapi tantangan awal menyusui.',
                                'dukungan' => 'Skor dukungan 55. Dukungan keluarga masih perlu diperkuat agar ibu tidak menghadapi proses menyusui sendirian.',
                                'total' => 'Total kesiapan 58%. Ibu berada dalam kategori perlu pendampingan.',
                            ],
                            'score_actions' => [
                                'pengetahuan' => 'Berikan edukasi singkat dengan contoh praktis dan cek ulang pemahaman setelah sesi.',
                                'mental' => 'Jadwalkan konsultasi lanjutan dan bahas strategi saat ASI terasa belum lancar.',
                                'dukungan' => 'Ajak suami atau keluarga hadir dalam edukasi dan sepakati peran bantuan setelah melahirkan.',
                                'total' => 'Susun rencana edukasi bertahap dan pantau ulang skor pada kunjungan berikutnya.',
                            ],
                        ],
                    ];

                    $fallbackPatients = collect([
                        [
                            'nama_lengkap' => 'Fitriani',
                            'readiness_meta' => 'G1P0A0 • 34 Minggu',
                        ],
                        [
                            'nama_lengkap' => 'Nur Aisyah',
                            'readiness_meta' => 'G2P1A0 • 31 Minggu',
                        ],
                    ]);

                    $readinessScoreConfig = [
                        'pengetahuan' => 'Pengetahuan',
                        'mental' => 'Mental',
                        'dukungan' => 'Dukungan',
                        'total' => 'Total',
                    ];

                    $patientCollection = ($patients ?? collect())->values();
                    $patientSource = $patientCollection->isNotEmpty() ? $patientCollection : $fallbackPatients;

                    $readinessMotherCards = $patientSource->map(function ($patient) use ($readinessProfiles, $readinessScoreConfig) {
                        $name = trim((string) data_get($patient, 'nama_lengkap', 'Pasien'));
                        $profile = $readinessProfiles[mb_strtolower($name, 'UTF-8')] ?? null;
                        $pregnancy = data_get($patient, 'activePregnancy');
                        $meta = data_get($patient, 'readiness_meta');

                        if (! $meta) {
                            $gravida = data_get($pregnancy, 'gravida');
                            $para = data_get($pregnancy, 'para');
                            $abortus = data_get($pregnancy, 'abortus');
                            $hasGpa = $gravida !== null || $para !== null || $abortus !== null;
                            $gpa = $hasGpa ? 'G'.($gravida ?? 0).'P'.($para ?? 0).'A'.($abortus ?? 0) : 'GPA belum diisi';
                            $weeks = data_get($pregnancy, 'usia_kehamilan');
                            $weekLabel = $weeks ? $weeks.' Minggu' : 'Usia kehamilan belum diisi';
                            $meta = $gpa.' • '.$weekLabel;
                        }

                        $scores = $profile['scores'] ?? [
                            'pengetahuan' => null,
                            'mental' => null,
                            'dukungan' => null,
                            'total' => null,
                        ];
                        $total = $scores['total'] ?? null;
                        $progressValue = is_numeric($total) ? (int) max(0, min(100, $total)) : 0;
                        $statusLabel = $profile['status_label'] ?? 'Belum Dinilai';
                        $statusClass = $profile['status_class'] ?? 'readiness-status-neutral';
                        $progressClass = $profile['progress_class'] ?? 'readiness-progress-neutral';
                        $nik = trim((string) data_get($patient, 'nik', ''));
                        $phone = trim((string) data_get($patient, 'no_hp', ''));
                        $detail = $profile
                            ? $meta.'. '.$profile['detail']
                            : $meta.'. Skor kesiapan menyusui belum dinilai.';
                        $action = $profile['action'] ?? 'Lakukan asesmen kesiapan menyusui, lalu lengkapi rencana edukasi dan pendampingan ibu.';

                        $scoreBoxes = collect($readinessScoreConfig)->map(function ($label, $scoreKey) use ($name, $profile, $scores) {
                            $score = $scores[$scoreKey] ?? null;
                            $scoreDisplay = is_numeric($score) ? ($scoreKey === 'total' ? $score.'%' : (string) $score) : '-';
                            $detail = $profile['score_details'][$scoreKey] ?? ($score === null
                                ? $label.' '.$name.' belum dinilai.'
                                : 'Skor '.mb_strtolower($label, 'UTF-8').' '.$name.' '.$scoreDisplay.'.');
                            $action = $profile['score_actions'][$scoreKey] ?? 'Lengkapi asesmen agar tindak lanjut ibu lebih tepat.';

                            return [
                                'label' => $label,
                                'value' => $scoreDisplay,
                                'title' => ($scoreKey === 'total' ? 'Total Kesiapan ' : $label.' ').$name,
                                'detail' => $detail,
                                'action' => $action,
                            ];
                        })->values();

                        return [
                            'name' => $name,
                            'meta' => $meta,
                            'status_label' => $statusLabel,
                            'status_class' => $statusClass,
                            'progress_class' => $progressClass,
                            'progress_value' => $progressValue,
                            'detail' => $detail,
                            'action' => $action,
                            'score_boxes' => $scoreBoxes,
                            'search_text' => trim($name.' '.$nik.' '.$phone.' '.$meta.' '.$statusLabel),
                        ];
                    });
                @endphp

                <div class="readiness-mother-list" aria-live="polite">
                    @foreach ($readinessMotherCards as $card)
                        <article
                            class="readiness-mother-card readiness-openable{{ $loop->first ? '' : ' is-hidden' }}"
                            data-readiness-mother
                            data-name="{{ mb_strtolower($card['name'], 'UTF-8') }}"
                            data-search-text="{{ $card['search_text'] }}"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail kesiapan {{ $card['name'] }}"
                            data-readiness-open
                            data-readiness-title="{{ $card['name'] }}"
                            data-readiness-detail="{{ $card['detail'] }}"
                            data-readiness-action="{{ $card['action'] }}"
                            @if (! $loop->first) hidden @endif
                        >
                            <div class="readiness-mother-head">
                                <div>
                                    <h3 class="readiness-mother-name">{{ $card['name'] }}</h3>
                                    <div class="readiness-mother-meta">{{ $card['meta'] }}</div>
                                </div>

                                <span class="readiness-status {{ $card['status_class'] }}">{{ $card['status_label'] }}</span>
                            </div>

                            <div class="readiness-score-grid">
                                @foreach ($card['score_boxes'] as $scoreBox)
                                    <div
                                        class="readiness-score-box readiness-openable"
                                        role="button"
                                        tabindex="0"
                                        aria-label="Buka detail {{ mb_strtolower($scoreBox['title'], 'UTF-8') }}"
                                        data-readiness-open
                                        data-readiness-title="{{ $scoreBox['title'] }}"
                                        data-readiness-detail="{{ $scoreBox['detail'] }}"
                                        data-readiness-action="{{ $scoreBox['action'] }}"
                                    >
                                        <div class="readiness-score-title">{{ $scoreBox['label'] }}</div>
                                        <div class="readiness-score-value">{{ $scoreBox['value'] }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <span class="readiness-progress-caption">Progress Kesiapan Menyusui</span>
                            <div class="readiness-progress" role="progressbar" aria-label="Progress kesiapan {{ $card['name'] }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $card['progress_value'] }}">
                                <div class="readiness-progress-bar {{ $card['progress_class'] }}" style="width: {{ $card['progress_value'] }}%"></div>
                            </div>
                        </article>
                    @endforeach

                    <div class="readiness-empty-state" data-readiness-empty hidden>Nama ibu tidak ditemukan.</div>
                </div>
                </section>

                <section class="readiness-section-box readiness-chart-section" aria-labelledby="readiness-chart-title">
                    <div class="readiness-section-head">
                        <h2 id="readiness-chart-title" class="readiness-section-title">📈 Grafik Kesiapan Menyusui</h2>

                        <select class="readiness-period-select" aria-label="Periode grafik kesiapan menyusui" data-readiness-period>
                            <option value="weekly">Mingguan</option>
                            <option value="monthly">Bulanan</option>
                        </select>
                    </div>

                    <div
                        class="readiness-chart-container readiness-openable"
                        data-readiness-chart-container
                        role="button"
                        tabindex="0"
                        aria-label="Buka detail grafik kesiapan menyusui"
                        data-readiness-open
                        data-readiness-title="Grafik Kesiapan Menyusui"
                        data-readiness-detail="Grafik menampilkan tren kesiapan menyusui dari minggu ke minggu atau bulan ke bulan. Tren naik menunjukkan edukasi dan pendampingan berjalan baik."
                        data-readiness-action="Gunakan pilihan periode untuk membandingkan progres mingguan dan bulanan."
                    >
                        <canvas id="chartKesiapan"></canvas>
                        <div class="readiness-chart-fallback">Grafik belum dapat dimuat. Periksa koneksi Chart.js lalu muat ulang halaman.</div>
                    </div>
                </section>
            </div>

            <aside class="readiness-side-stack" aria-label="Indikator dan pendampingan">
                <section class="readiness-section-box" aria-labelledby="readiness-indicator-title">
                    <h2 id="readiness-indicator-title" class="readiness-section-title">📋 Indikator Kesiapan</h2>

                    <div class="readiness-indicator-list">
                        <div
                            class="readiness-indicator-item readiness-openable"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail indikator pengetahuan ASI"
                            data-readiness-open
                            data-readiness-title="Pengetahuan ASI"
                            data-readiness-detail="Indikator pengetahuan ASI berada pada kategori baik. Mayoritas ibu memahami manfaat ASI eksklusif dan prinsip IMD."
                            data-readiness-action="Pertahankan edukasi rutin dan gunakan pertanyaan singkat untuk memastikan pemahaman."
                        >
                            <div class="readiness-indicator-label">Pengetahuan ASI</div>
                            <div class="readiness-indicator-badge readiness-good">Baik</div>
                        </div>

                        <div
                            class="readiness-indicator-item readiness-openable"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail indikator kesiapan mental"
                            data-readiness-open
                            data-readiness-title="Kesiapan Mental"
                            data-readiness-detail="Indikator kesiapan mental berada pada kategori baik, tetapi beberapa ibu masih membutuhkan penguatan keyakinan."
                            data-readiness-action="Gunakan konseling suportif dan bahas langkah praktis saat ibu merasa cemas."
                        >
                            <div class="readiness-indicator-label">Kesiapan Mental</div>
                            <div class="readiness-indicator-badge readiness-good">Baik</div>
                        </div>

                        <div
                            class="readiness-indicator-item readiness-openable"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail indikator dukungan suami"
                            data-readiness-open
                            data-readiness-title="Dukungan Suami"
                            data-readiness-detail="Dukungan suami berada pada kategori cukup. Masih ada keluarga yang perlu dilibatkan lebih aktif."
                            data-readiness-action="Ajak pendamping mengikuti edukasi keluarga tentang ASI eksklusif, IMD, dan pembagian peran di rumah."
                        >
                            <div class="readiness-indicator-label">Dukungan Suami</div>
                            <div class="readiness-indicator-badge readiness-medium">Cukup</div>
                        </div>

                        <div
                            class="readiness-indicator-item readiness-openable"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail indikator kepercayaan diri"
                            data-readiness-open
                            data-readiness-title="Kepercayaan Diri"
                            data-readiness-detail="Kepercayaan diri ibu berada pada kategori tinggi. Ini mendukung keberhasilan menyusui pada hari-hari awal."
                            data-readiness-action="Perkuat dengan latihan posisi menyusui dan rencana kontak bantuan bila muncul kendala."
                        >
                            <div class="readiness-indicator-label">Kepercayaan Diri</div>
                            <div class="readiness-indicator-badge readiness-good">Tinggi</div>
                        </div>
                    </div>
                </section>

                <section class="readiness-section-box" aria-labelledby="readiness-warning-title">
                    <h2 id="readiness-warning-title" class="readiness-section-title">⚠️ Perlu Pendampingan</h2>

                    <div class="readiness-warning-list">
                        <div
                            class="readiness-warning-box readiness-openable"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail kesiapan mental rendah"
                            data-readiness-open
                            data-readiness-title="Kesiapan Mental Rendah"
                            data-readiness-detail="3 ibu memiliki kesiapan mental rendah. Kondisi ini bisa memengaruhi kepercayaan diri saat mulai menyusui."
                            data-readiness-action="Disarankan konsultasi lanjutan, konseling suportif, dan pendampingan keluarga."
                        >
                            <div class="readiness-warning-icon" aria-hidden="true">
                                <i class="fa-solid fa-heart-crack"></i>
                            </div>

                            <div>
                                <div class="readiness-warning-title">3 ibu memiliki kesiapan mental rendah</div>
                                <div class="readiness-warning-text">Disarankan konsultasi lanjutan</div>
                            </div>
                        </div>

                        <div
                            class="readiness-warning-box readiness-openable"
                            role="button"
                            tabindex="0"
                            aria-label="Buka detail dukungan keluarga"
                            data-readiness-open
                            data-readiness-title="Dukungan Keluarga"
                            data-readiness-detail="Dukungan keluarga masih kurang pada sebagian ibu. Dukungan rumah sangat membantu keberhasilan ASI eksklusif."
                            data-readiness-action="Perlu edukasi keluarga tentang peran suami, pembagian pekerjaan rumah, dan dukungan emosional ibu."
                        >
                            <div class="readiness-warning-icon" aria-hidden="true">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <div>
                                <div class="readiness-warning-title">Dukungan keluarga masih kurang</div>
                                <div class="readiness-warning-text">Perlu edukasi keluarga</div>
                            </div>
                        </div>
                    </div>
                </section>
            </aside>
        </div>

        <div class="readiness-detail-modal" data-readiness-modal hidden>
            <div
                class="readiness-detail-dialog"
                role="dialog"
                aria-modal="true"
                aria-labelledby="readiness-detail-title"
                tabindex="-1"
                data-readiness-modal-dialog
            >
                <div class="readiness-detail-head">
                    <h2 id="readiness-detail-title" class="readiness-detail-title" data-readiness-modal-title></h2>
                    <button type="button" class="readiness-detail-close" aria-label="Tutup detail" data-readiness-modal-close>&times;</button>
                </div>

                <div class="readiness-detail-body" data-readiness-modal-body></div>
                <div class="readiness-detail-action" data-readiness-modal-action></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.querySelector('.asi-readiness-dashboard');

            if (!root) {
                return;
            }

            var searchInput = root.querySelector('[data-readiness-search]');
            var motherCards = Array.from(root.querySelectorAll('[data-readiness-mother]'));
            var emptyState = root.querySelector('[data-readiness-empty]');
            var exportButton = root.querySelector('[data-readiness-export]');
            var periodSelect = root.querySelector('[data-readiness-period]');
            var chartContainer = root.querySelector('[data-readiness-chart-container]');
            var chartCanvas = document.getElementById('chartKesiapan');
            var chartInstance = null;
            var openTriggers = Array.from(root.querySelectorAll('[data-readiness-open]'));
            var modal = root.querySelector('[data-readiness-modal]');
            var modalDialog = root.querySelector('[data-readiness-modal-dialog]');
            var modalTitle = root.querySelector('[data-readiness-modal-title]');
            var modalBody = root.querySelector('[data-readiness-modal-body]');
            var modalAction = root.querySelector('[data-readiness-modal-action]');
            var modalClose = root.querySelector('[data-readiness-modal-close]');
            var lastFocusedElement = null;
            var normalizeSearchText = function (value) {
                var text = (value || '').toString().toLowerCase();

                return typeof text.normalize === 'function'
                    ? text.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                    : text;
            };

            var openDetailModal = function (trigger) {
                if (!modal || !modalDialog || !modalTitle || !modalBody || !modalAction) {
                    return;
                }

                lastFocusedElement = document.activeElement;
                modalTitle.textContent = trigger.dataset.readinessTitle || 'Detail Monitoring';
                modalBody.textContent = trigger.dataset.readinessDetail || 'Detail belum tersedia.';
                modalAction.textContent = trigger.dataset.readinessAction || '';
                modal.hidden = false;
                document.body.classList.add('readiness-modal-open');

                window.setTimeout(function () {
                    modalDialog.focus({ preventScroll: true });
                }, 0);
            };

            var closeDetailModal = function () {
                if (!modal) {
                    return;
                }

                modal.hidden = true;
                document.body.classList.remove('readiness-modal-open');

                if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus({ preventScroll: true });
                }
            };

            openTriggers.forEach(function (trigger) {
                trigger.addEventListener('click', function (event) {
                    if (event.target.closest && event.target.closest('button, input, select, a')) {
                        return;
                    }

                    event.preventDefault();
                    event.stopPropagation();
                    openDetailModal(trigger);
                });

                trigger.addEventListener('keydown', function (event) {
                    if (event.key !== 'Enter' && event.key !== ' ') {
                        return;
                    }

                    event.preventDefault();
                    event.stopPropagation();
                    openDetailModal(trigger);
                });
            });

            if (modalClose) {
                modalClose.addEventListener('click', closeDetailModal);
            }

            if (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeDetailModal();
                    }
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal && !modal.hidden) {
                    closeDetailModal();
                }
            });

            if (searchInput && motherCards.length) {
                var filterMotherCards = function () {
                    var keyword = normalizeSearchText(searchInput.value.trim());
                    var hasKeyword = keyword !== '';
                    var visibleCount = 0;
                    var hasVisibleCard = false;

                    motherCards.forEach(function (card, index) {
                        var searchText = normalizeSearchText(card.dataset.searchText || card.dataset.name || card.textContent);
                        var isVisible = false;

                        if (hasKeyword) {
                            isVisible = !hasVisibleCard && searchText.indexOf(keyword) !== -1;
                        } else {
                            isVisible = index === 0;
                        }

                        card.hidden = !isVisible;
                        card.classList.toggle('is-hidden', !isVisible);
                        hasVisibleCard = hasVisibleCard || isVisible;
                        visibleCount += isVisible ? 1 : 0;
                    });

                    if (emptyState) {
                        emptyState.hidden = visibleCount !== 0;
                    }
                };

                searchInput.addEventListener('input', filterMotherCards);
                searchInput.addEventListener('search', filterMotherCards);
                filterMotherCards();
            }

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    window.print();
                });
            }

            var chartSets = {
                weekly: {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5'],
                    data: [45, 60, 72, 84, 92]
                },
                monthly: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
                    data: [50, 61, 70, 82, 90]
                }
            };

            var buildChartConfig = function (selectedSet) {
                return {
                    type: 'line',
                    data: {
                        labels: selectedSet.labels,
                        datasets: [{
                            label: 'Kesiapan Menyusui',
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
