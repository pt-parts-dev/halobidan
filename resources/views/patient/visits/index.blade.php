<x-layouts.app title="Cari Bidan" heading="Cari Bidan" eyebrow="" description="Temukan bidan untuk pendampingan dan layanan ANC Anda.">
    <style>
        .swal2-popup.cb-swal-popup {
            border-radius: 22px;
            border: 1px solid #f3c8dd;
            background: linear-gradient(180deg, #ffffff 0%, #fff7fb 100%);
            box-shadow: 0 28px 56px rgba(190, 24, 93, 0.2);
            padding: 1.5rem 1.3rem 1.2rem;
        }
        .cb-swal-title {
            color: #0f172a !important;
            font-weight: 900 !important;
            letter-spacing: -0.02em;
        }
        .cb-swal-text {
            color: #475569 !important;
            font-size: 1.02rem !important;
            line-height: 1.45 !important;
            font-weight: 600 !important;
        }
        .swal2-icon.swal2-success.cb-swal-icon {
            border-color: #f4b7d4 !important;
            color: #e11d74 !important;
        }
        .swal2-icon.swal2-success.cb-swal-icon [class^='swal2-success-line'] {
            background-color: #e11d74 !important;
        }
        .swal2-icon.swal2-success.cb-swal-icon .swal2-success-ring {
            border-color: rgba(225, 29, 116, 0.26) !important;
        }
        .swal2-confirm.cb-swal-confirm {
            border: 1px solid #ec4899 !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%) !important;
            color: #fff !important;
            font-weight: 800 !important;
            padding: .72rem 1.3rem !important;
            box-shadow: 0 10px 22px rgba(225, 29, 116, 0.28) !important;
        }

        .cb-topbar {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 42px;
            margin-bottom: 10px;
        }
        .cb-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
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
        .cb-wrap { color: #334155; }
        .cb-search-panel { background: transparent; border: 0; border-radius: 0; padding: 0; }
        .cb-search-wrap { position: relative; }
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
        .cb-count { font-size: 13px; font-weight: 700; color: #64748b; }
        .cb-filters {
            position: relative;
        }
        .cb-filter-trigger {
            border: 0;
            border-radius: 0;
            background: transparent;
            padding: 0;
            box-shadow: none;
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
            cursor: pointer;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.28);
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
            transition: transform .2s ease;
        }
        .cb-filters.is-open .cb-filter-chevron {
            transform: rotate(-135deg) translateY(-1px);
        }
        .cb-filter-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: min(210px, calc(100vw - 36px));
            background: #fff;
            border: 1px solid #efbdd8;
            border-radius: 14px;
            padding: 9px;
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.12);
            display: none;
            z-index: 35;
        }
        .cb-filters.is-open .cb-filter-menu {
            display: grid;
            gap: 6px;
        }
        .cb-filter-option {
            border: 0;
            border-radius: 10px;
            background: transparent;
            padding: 10px 11px;
            display: flex;
            align-items: center;
            gap: 9px;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            cursor: pointer;
        }
        .cb-filter-option.is-active {
            background: #f9e7f2;
            color: #be185d;
        }
        .cb-filter-option-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ec4899;
            flex-shrink: 0;
        }
        .cb-filter-option[data-sort="nearest"] .cb-filter-option-dot {
            background: #f59e0b;
        }
        .cb-filter-option[data-sort="popular"] .cb-filter-option-dot {
            background: #22c55e;
        }
        .cb-grid {
            margin-top: 12px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(470px, 470px));
            justify-content: flex-start;
            gap: 12px;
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
        .cb-skeleton-line + .cb-skeleton-line { margin-top: 10px; }
        .cb-skeleton-line.w-40 { width: 40%; }
        .cb-skeleton-line.w-70 { width: 70%; }
        .cb-skeleton-line.w-100 { width: 100%; }
        @keyframes cb-shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
        .cb-card {
            background: linear-gradient(180deg, #fff8fc 0%, #fff4fa 100%);
            border: 1px solid #f3c7dd;
            border-radius: 16px;
            display: grid;
            grid-template-columns: 90px 1fr;
            gap: 0;
            align-items: stretch;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(219, 39, 119, 0.08);
        }
        .cb-photo {
            width: 90px;
            height: 100%;
            min-height: 146px;
            object-fit: cover;
            background: #fde7f3;
            display: block;
        }
        .cb-body { min-width: 0; display: flex; flex-direction: column; padding: 10px 12px 8px 12px; }
        .cb-head { display: flex; justify-content: space-between; gap: 8px; align-items: flex-start; }
        .cb-name {
            margin: 0;
            color: #e11d74;
            font-size: 20px;
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: -0.02em;
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cb-exp {
            background: #ffe3f0;
            color: #d61f74;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }
        .cb-address {
            margin: 6px 0 0;
            color: #566a86;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cb-services { margin-top: 8px; display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
        .cb-service {
            border: 1px solid #f3bfd9;
            background: #fff;
            color: #c21869;
            border-radius: 999px;
            padding: 2px 7px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.2;
        }
        .cb-actions { margin-top: 10px; display: flex; gap: 6px; align-items: center; justify-content: flex-end; }
        .cb-btn-primary {
            border: 0;
            background: linear-gradient(135deg, #ff2f92 0%, #e11d74 100%);
            color: #fff;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            line-height: 1.2;
            box-shadow: 0 6px 14px rgba(225, 29, 116, 0.25);
            cursor: pointer;
        }
        .cb-btn-primary[disabled] {
            opacity: .75;
            cursor: wait;
        }
        .cb-btn-primary.is-sending {
            position: relative;
            color: rgba(255,255,255,.92);
            padding-left: 28px;
        }
        .cb-btn-primary.is-sending::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 50%;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, .5);
            border-top-color: #fff;
            transform: translateY(-50%);
            animation: cb-spin .65s linear infinite;
        }
        @keyframes cb-spin {
            from { transform: translateY(-50%) rotate(0deg); }
            to { transform: translateY(-50%) rotate(360deg); }
        }
        .cb-btn-secondary {
            border: 1px solid #f19bc3;
            background: #fff;
            color: #db2777;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }
        .cb-foot {
            margin-top: 10px;
            border-top: 1px solid #efc3d8;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #64748b;
        }
        .cb-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(30, 41, 59, 0.26);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 70;
        }
        .cb-modal.is-open { display: flex; }
        .cb-modal-dialog {
            width: min(340px, 100%);
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
            position: relative;
        }
        .cb-modal-head {
            display: none;
        }
        .cb-modal-title { display: none; }
        .cb-modal-body {
            display: block;
            padding: 0;
            text-align: center;
        }
        .cb-modal-profile {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
            padding: 84px 30px 26px;
            position: relative;
        }
        .cb-modal-photo {
            width: 194px;
            height: 194px;
            object-fit: cover;
            border-radius: 16px;
            border: 0;
            background: #fde7f3;
            display: block;
            margin: -124px auto 24px;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.16);
        }
        .cb-modal-name {
            margin: 0;
            color: #4b5563;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }
        .cb-modal-address {
            margin: 8px 0 0;
            color: #94a3b8;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.45;
        }
        .cb-modal-meta {
            margin-top: 22px;
            justify-content: center;
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .cb-modal-stat {
            min-width: 74px;
        }
        .cb-modal-stat strong {
            display: block;
            color: #4b5563;
            font-size: 24px;
            font-weight: 700;
            line-height: 1;
        }
        .cb-modal-stat span {
            display: block;
            margin-top: 6px;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.01em;
        }
        .cb-modal-distance {
            display: none;
        }
        .cb-modal-foot {
            border-top: 0;
            padding: 22px 0 0;
            display: flex;
            justify-content: center;
            gap: 14px;
        }
        .cb-modal-info {
            margin-top: 16px;
            text-align: left;
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .cb-modal-line {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 9px 10px;
            font-size: 13px;
            color: #475569;
            line-height: 1.4;
        }
        .cb-modal-line.cb-span-2 { grid-column: 1 / -1; }
        .cb-modal-line strong {
            display: block;
            min-width: 0;
            color: #64748b;
            font-weight: 600;
            font-size: 11px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .cb-modal-line span {
            display: block;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }
        .cb-status-available {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            color: #166534;
            background: #dcfce7;
        }
        .cb-modal-service-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .cb-modal-service-chip {
            background: #eef2ff;
            color: #334155;
            border: 1px solid #dbeafe;
            border-radius: 999px;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
        }
        .cb-modal-btn-contact,
        .cb-modal-btn-register {
            border-radius: 8px;
            min-width: 108px;
            text-align: center;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
        .cb-modal-btn-contact {
            background: #94a3b8;
            color: #fff;
        }
        .cb-modal-btn-register {
            background: #f25b98;
            color: #fff;
        }
        .cb-register-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(30, 41, 59, 0.32);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 72;
        }
        .cb-register-modal.is-open { display: flex; }
        .cb-register-modal.is-submitting .cb-register-dialog {
            cursor: wait;
        }
        .cb-register-modal.is-submitting .cb-register-body {
            pointer-events: none;
        }
        .cb-register-modal.is-submitting #registerSubmitButton {
            pointer-events: auto;
        }
        .cb-register-dialog {
            width: min(920px, 100%);
            max-height: calc(100vh - 36px);
            overflow-y: auto;
            border-radius: 30px;
            background: #ffffff;
            border: 1px solid #f4d7e4;
            box-shadow: 0 24px 56px rgba(15, 23, 42, 0.18);
            padding: 18px 18px 14px;
            scrollbar-width: thin;
            scrollbar-color: #f7b8d6 transparent;
        }
        .cb-register-head {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            border-bottom: 0;
            padding-bottom: 0;
            margin-bottom: 4px;
        }
        .cb-register-head-copy {
            flex: 1;
            min-width: 0;
            padding-top: 0;
        }
        .cb-register-title {
            margin: 0;
            font-size: 31px;
            line-height: .98;
            letter-spacing: -0.03em;
            color: #e11d74;
            font-weight: 900;
        }
        .cb-register-close {
            border: 0;
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background: #fff0f7;
            color: #db2777;
            font-size: 28px;
            line-height: 1;
            cursor: pointer;
        }
        .cb-register-body {
            display: grid;
            gap: 12px;
        }
        .cb-register-field {
            display: grid;
            gap: 10px;
        }
        .cb-register-field-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #0f172a;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.01em;
        }
        .cb-register-field-title i {
            color: #ec4899;
            font-size: 18px;
            line-height: 1;
        }
        .cb-register-field p {
            margin: -2px 0 0;
            color: #64748b;
            font-size: 14px;
        }
        .cb-register-input,
        .cb-register-textarea {
            width: 100%;
            border: 1px solid #e7e5ea;
            border-radius: 18px;
            background: #fff;
            color: #334155;
            padding: 22px 22px;
            font-size: 16px;
            font: inherit;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .cb-register-input:focus,
        .cb-register-textarea:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.13);
        }
        .cb-register-textarea {
            min-height: 120px;
            resize: vertical;
        }
        .cb-register-meta {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .cb-register-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #f4d8e8;
            border-radius: 16px;
            background:
                radial-gradient(120% 90% at 95% 0%, rgba(236,72,153,.16) 0%, rgba(236,72,153,0) 46%),
                linear-gradient(135deg, #fff8fc 0%, #ffffff 60%, #fff3f9 100%);
            padding: 10px 12px;
            font-size: 12px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 22px rgba(225, 29, 116, 0.08);
            margin-top: -10px;
            z-index: 2;
        }
        .cb-register-card::after {
            content: '';
            position: absolute;
            right: -18px;
            bottom: -18px;
            width: 76px;
            height: 76px;
            border-radius: 999px;
            background: rgba(236,72,153,.08);
        }
        .cb-register-avatar {
            width: 58px;
            height: 58px;
            border-radius: 999px;
            object-fit: cover;
            border: 2px solid #f0c7dc;
            background: #fff;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
        }
        .cb-register-card-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            position: relative;
            z-index: 1;
        }
        .cb-register-card-copy-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.1;
        }
        .cb-register-card strong {
            display: inline;
            color: #0f172a;
            font-size: 15px;
            font-weight: 900;
            margin-top: 0;
            margin-left: 0;
            line-height: 1.05;
            letter-spacing: -0.01em;
        }
        .cb-register-symptoms {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .cb-register-symptom {
            border: 1px solid #ebdce4;
            background: #fff;
            border-radius: 999px;
            min-height: 48px;
            padding: 8px 10px;
            color: #db2777;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all .2s ease;
        }
        .cb-register-symptom i { font-size: 13px; }
        .cb-register-symptom.is-active {
            border-color: #ec4899;
            background: linear-gradient(135deg, #fff1f8 0%, #ffe7f3 100%);
            color: #be185d;
            box-shadow: 0 4px 10px rgba(236, 72, 153, 0.18);
            transform: translateY(-1px);
        }
        .cb-register-complaint-wrap.is-hidden {
            display: none;
        }
        .cb-register-date-options,
        .cb-register-time-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .cb-register-date-options {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .cb-register-time-options {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
        .cb-register-date-option,
        .cb-register-time-option {
            border: 1px solid #ebdce4;
            background: #fff;
            border-radius: 16px;
            padding: 14px 16px;
            color: #334155;
            font-size: 15px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
            min-height: 72px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all .2s ease;
        }
        .cb-register-radio {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            border: 2px solid #f472b6;
            position: relative;
            flex-shrink: 0;
        }
        .cb-register-radio::after {
            content: '';
            position: absolute;
            inset: 3px;
            border-radius: 999px;
            background: #ec4899;
            opacity: 0;
        }
        .cb-register-date-option.is-active .cb-register-radio::after,
        .cb-register-time-option.is-active .cb-register-radio::after { opacity: 1; }
        .cb-register-time-icon {
            color: #94a3b8;
            font-size: 16px;
        }
        .js-register-day-label {
            color: #e11d74;
            font-weight: 700;
        }
        .cb-register-date-option b,
        .cb-register-time-option b {
            display: block;
            color: #0f172a;
            font-size: 16px;
            line-height: 1.1;
        }
        .cb-register-date-option span,
        .cb-register-time-option span {
            display: block;
            margin-top: 2px;
            font-size: 13px;
            color: #64748b;
        }
        .cb-register-date-option.is-active,
        .cb-register-time-option.is-active {
            border-color: #ec4899;
            background: #fff1f7;
            color: #be185d;
            box-shadow: 0 4px 10px rgba(236, 72, 153, 0.12);
        }
        .cb-register-time-option.is-disabled {
            opacity: .56;
            cursor: not-allowed;
            pointer-events: none;
            background: #f8fafc;
        }
        .cb-register-time-option.is-disabled .cb-register-radio {
            border-color: #cbd5e1;
        }
        .cb-register-time-option.is-disabled .cb-register-radio::after {
            opacity: 0;
        }
        .cb-register-note {
            border: 1px solid #fbe3ef;
            background: #fff6fb;
            color: #be185d;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 14px;
            font-weight: 600;
        }
        .cb-register-counter {
            margin-top: -2px;
            color: #94a3b8;
            font-size: 13px;
            text-align: right;
        }
        .cb-register-actions {
            display: flex;
            justify-content: stretch;
            gap: 12px;
            margin-top: 8px;
        }
        .cb-register-btn {
            flex: 1;
            border-radius: 14px;
            border: 1px solid transparent;
            padding: 13px;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.2;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .cb-register-btn-cancel {
            background: #fff;
            border-color: #f1c4dc;
            color: #be185d;
        }
        .cb-register-btn-submit {
            border: 0;
            background: linear-gradient(135deg, #ff2f92 0%, #e11d74 100%);
            color: #fff;
            box-shadow: 0 8px 16px rgba(225, 29, 116, 0.26);
        }
        .cb-register-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }
        @media (max-width: 1024px) {
            .patient-topbar { display: none !important; }
            .cb-grid { grid-template-columns: 1fr; }
            .cb-name { font-size: 18px; }
            .cb-register-head { gap: 10px; }
            .cb-register-title { font-size: 50px; }
            .cb-register-field-title { font-size: 26px; }
            .cb-register-field p { font-size: 16px; }
            .cb-register-input,
            .cb-register-textarea,
            .cb-register-date-option,
            .cb-register-time-option,
            .cb-register-card { font-size: 15px; }
            .cb-register-card strong { font-size: 18px; }
            .cb-register-note { font-size: 14px; }
            .cb-register-btn { font-size: 19px; }
            .cb-register-symptoms { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 1024px), (hover: none), (pointer: coarse) {
            .cb-wrap a,
            .cb-wrap button,
            .cb-wrap .cb-card,
            .cb-wrap .cb-btn-primary,
            .cb-wrap .cb-btn-secondary,
            .cb-wrap .cb-filter-pill,
            .cb-wrap .cb-filter-option,
            .cb-wrap .cb-register-btn,
            .cb-wrap .cb-register-symptom,
            .cb-wrap .cb-register-date-option,
            .cb-wrap .cb-register-time-option {
                transition: none !important;
                transform: none !important;
                box-shadow: none !important;
            }
            .cb-wrap a:hover,
            .cb-wrap button:hover,
            .cb-wrap .cb-card:hover,
            .cb-wrap .cb-btn-primary:hover,
            .cb-wrap .cb-btn-secondary:hover,
            .cb-wrap .cb-filter-pill:hover,
            .cb-wrap .cb-filter-option:hover,
            .cb-wrap .cb-register-btn:hover,
            .cb-wrap .cb-register-symptom:hover,
            .cb-wrap .cb-register-date-option:hover,
            .cb-wrap .cb-register-time-option:hover {
                transform: none !important;
                box-shadow: none !important;
                filter: none !important;
            }
        }
        @media (max-width: 640px) {
            .cb-modal-dialog { width: min(320px, 100%); }
            .cb-modal-profile { padding: 78px 22px 22px; }
            .cb-modal-photo {
                width: 150px;
                height: 150px;
                margin: -112px auto 16px;
            }
            .cb-modal-name { font-size: 22px; }
            .cb-modal-stat { min-width: 64px; }
            .cb-modal-stat strong { font-size: 21px; }
            .cb-modal-info { grid-template-columns: 1fr; }
            .cb-modal-line.cb-span-2 { grid-column: auto; }
            .cb-register-dialog {
                border-radius: 22px;
                padding: 12px 12px 12px;
                border-color: #f2cade;
                box-shadow: 0 16px 36px rgba(15, 23, 42, 0.15);
            }
            .cb-register-head {
                gap: 8px;
                padding-bottom: 0;
                margin-bottom: 4px;
            }
            .cb-register-title { font-size: 18px; }
            .cb-register-close { width: 34px; height: 34px; font-size: 23px; }
            .cb-register-body { gap: 10px; }
            .cb-register-field { gap: 8px; }
            .cb-register-field-title { font-size: 15px; gap: 7px; }
            .cb-register-field-title i { font-size: 12px; }
            .cb-register-field p { font-size: 12px; margin-top: -1px; }
            .cb-register-input,
            .cb-register-textarea {
                font-size: 13px;
                border-radius: 12px;
                padding: 12px;
            }
            .cb-register-textarea { min-height: 96px; }
            .cb-register-meta {
                grid-template-columns: 1fr;
            }
            .cb-register-date-options {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
            .cb-register-time-options {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 8px;
            }
            .cb-register-card {
                font-size: 12px;
                border-radius: 12px;
                padding: 9px 10px;
                margin-top: -12px;
            }
            .cb-register-avatar {
                width: 50px;
                height: 50px;
            }
            .cb-register-card strong { font-size: 14px; }
            .cb-register-symptoms { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 7px; }
            .cb-register-symptom {
                font-size: 11px;
                min-height: 38px;
                padding: 7px 10px;
            }
            .cb-register-date-option,
            .cb-register-time-option {
                min-height: 62px;
                padding: 10px 9px;
                border-radius: 12px;
                font-size: 11px;
            }
            .cb-register-date-option b,
            .cb-register-time-option b {
                font-size: 13px;
            }
            .cb-register-date-option span,
            .cb-register-time-option span {
                font-size: 10px;
                line-height: 1.2;
            }
            .cb-register-radio {
                width: 16px;
                height: 16px;
                border-width: 2px;
            }
            .cb-register-radio::after {
                inset: 2px;
            }
            .cb-register-counter {
                font-size: 11px;
            }
            .cb-register-actions {
                position: sticky;
                bottom: 0;
                background: linear-gradient(180deg, rgba(255,255,255,0) 0%, #fff 18%);
                padding-top: 8px;
                margin-top: 2px;
            }
            .cb-register-btn {
                font-size: 15px;
                padding: 12px 10px;
                border-radius: 12px;
            }
        }
    </style>

    <div class="cb-wrap">
        <div class="cb-topbar">
            <a href="{{ route('patient.dashboard') }}" class="cb-back" aria-label="Kembali ke beranda">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali</span>
            </a>
            <h1 class="cb-title">Cari Bidan</h1>
        </div>

        <section class="cb-search-panel">
            <form method="GET" action="{{ route('patient.visits.index') }}" id="cbSearchForm">
                <label class="sr-only" for="q">Cari bidan</label>
                <div class="cb-search-wrap">
                    <span class="cb-search-icon">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </span>
                    <input id="q" name="q" type="search" value="{{ $search }}" class="cb-search-input" placeholder="Cari nama bidan, email, atau nomor HP...">
                </div>

                <div class="cb-toolbar">
                    <p class="cb-count" id="cbResultCount">{{ 'Menampilkan '.count($midwives).' bidan.' }}</p>
                    <div class="cb-filters" id="cbFilters">
                        <div class="cb-filter-trigger">
                            <button type="button" class="cb-filter-pill" id="cbFilterToggle" aria-haspopup="true" aria-expanded="false">
                                <span class="cb-filter-dot"></span>
                                <span id="cbFilterActiveLabel">{{ $sort === 'nearest' ? 'Terdekat' : ($sort === 'popular' ? 'Terpopuler' : 'Semua') }}</span>
                                <span class="cb-filter-chevron" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="cb-filter-menu" id="cbFilterMenu">
                            <button type="button" data-sort="default" class="cb-filter-option {{ $sort === 'default' ? 'is-active' : '' }}"><span class="cb-filter-option-dot"></span>Semua</button>
                            <button type="button" data-sort="nearest" class="cb-filter-option {{ $sort === 'nearest' ? 'is-active' : '' }}"><span class="cb-filter-option-dot"></span>Terdekat</button>
                            <button type="button" data-sort="popular" class="cb-filter-option {{ $sort === 'popular' ? 'is-active' : '' }}"><span class="cb-filter-option-dot"></span>Terpopuler</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section class="cb-grid" id="cbGrid">
            @forelse ($midwives as $midwife)
                <article class="cb-card">
                    <img src="{{ $midwife['avatar_url'] ?? asset('assets/img/logo.png') }}" alt="Foto {{ $midwife['name'] ?: 'Bidan' }}" class="cb-photo">

                    <div class="cb-body">
                        <div class="cb-head">
                            <h3 class="cb-name">{{ $midwife['name'] ?: '-' }}</h3>
                            <span class="cb-exp">{{ max(1, (int) ($midwife['reviews'] ?? 0)) }} Tahun Pengalaman</span>
                        </div>
                        <p class="cb-address">{{ $midwife['address'] }}</p>
                        <div class="cb-services" aria-label="Layanan">
                            <span class="cb-service">ANC</span>
                            <span class="cb-service">PNC</span>
                            <span class="cb-service">Persalinan</span>
                            <span class="cb-service">Senam</span>
                            <span class="cb-service">KB</span>
                            <span class="cb-service">Lainnya</span>
                        </div>
                        <div class="cb-actions">
                            <button
                                type="button"
                                class="cb-btn-primary js-register-midwife"
                                data-midwife-id="{{ $midwife['id'] }}"
                                data-service-code="ANC"
                                data-name="{{ $midwife['name'] ?: '-' }}"
                                data-photo="{{ $midwife['avatar_url'] ?? asset('assets/img/logo.png') }}"
                                data-phone="{{ preg_replace('/\D+/', '', (string) ($midwife['no_hp'] ?? '')) }}"
                            >
                                Daftar
                            </button>
                            <button
                                type="button"
                                class="cb-btn-secondary js-open-midwife-modal"
                                data-name="{{ $midwife['name'] ?: '-' }}"
                                data-address="{{ $midwife['address'] ?? '-' }}"
                                data-distance="{{ $midwife['distance'] ?? 'Jarak belum tersedia' }}"
                                data-experience="{{ max(1, (int) ($midwife['reviews'] ?? 0)) }} Tahun Pengalaman"
                                data-phone="{{ preg_replace('/\D+/', '', (string) ($midwife['no_hp'] ?? '')) }}"
                                data-photo="{{ $midwife['avatar_url'] ?? asset('assets/img/logo.png') }}"
                                data-schedule="Senin - Sabtu, 08.00 - 16.00"
                                data-status="Tersedia"
                                data-services="ANC, PNC, Persalinan, Senam, KB"
                                data-midwife-id="{{ $midwife['id'] }}"
                            >
                                Lihat Detail
                            </button>
                        </div>
                        <div class="cb-foot">
                            <span>☆☆☆☆☆ Belum ada ulasan</span>
                            <span>{{ $midwife['distance'] ?? 'Jarak belum tersedia' }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column: 1/-1; border: 1px dashed #efb7d4; border-radius: 14px; background: #fff; padding: 32px; text-align: center; color: #db2777; font-size: 14px;">
                    Bidan tidak ditemukan.
                </div>
            @endforelse
        </section>

    </div>

    <div class="cb-modal" id="midwifeDetailModal" aria-hidden="true">
        <div class="cb-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="midwifeDetailTitle">
            <div class="cb-modal-body">
                <div class="cb-modal-profile">
                    <img src="" alt="Foto bidan" id="midwifeDetailPhoto" class="cb-modal-photo">
                    <h4 id="midwifeDetailName" class="cb-modal-name">-</h4>
                    <p id="midwifeDetailAddress" class="cb-modal-address">-</p>
                    <div class="cb-modal-meta">
                        <div class="cb-modal-stat">
                            <strong id="midwifeDetailExperience">-</strong>
                            <span>Pengalaman</span>
                        </div>
                        <div class="cb-modal-stat">
                            <strong>ANC</strong>
                            <span>Layanan</span>
                        </div>
                        <div class="cb-modal-stat">
                            <strong id="midwifeDetailDistance">-</strong>
                            <span>Jarak</span>
                        </div>
                    </div>
                    <div class="cb-modal-info">
                        <div class="cb-modal-line">
                            <strong>Jadwal Pelayanan</strong>
                            <span id="midwifeDetailSchedule">Senin - Sabtu, 08.00 - 16.00</span>
                        </div>
                        <div class="cb-modal-line">
                            <strong>Status</strong>
                            <span id="midwifeDetailStatus" class="cb-status-available">Tersedia</span>
                        </div>
                        <div class="cb-modal-line cb-span-2">
                            <strong>Layanan</strong>
                            <div id="midwifeDetailServices" class="cb-modal-service-list">
                                <span class="cb-modal-service-chip">ANC</span>
                                <span class="cb-modal-service-chip">PNC</span>
                                <span class="cb-modal-service-chip">Persalinan</span>
                                <span class="cb-modal-service-chip">Senam</span>
                                <span class="cb-modal-service-chip">KB</span>
                            </div>
                        </div>
                    </div>
                    <div class="cb-modal-foot">
                        <a href="#" target="_blank" rel="noopener" class="cb-modal-btn-contact" id="midwifeDetailContact">Hubungi</a>
                        <a href="#" target="_blank" rel="noopener" class="cb-modal-btn-register" id="midwifeDetailRegister">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cb-register-modal" id="midwifeRegisterModal" aria-hidden="true">
        <div class="cb-register-dialog" role="dialog" aria-modal="true" aria-labelledby="midwifeRegisterHeading">
            <form id="midwifeRegisterForm" class="cb-register-body">
                <div class="cb-register-head">
                    <div class="cb-register-head-copy">
                        <p class="judul-modal" id="midwifeRegisterHeading">Form Pendaftaran Pelayanan</p>
                        <p class="deksripsi-modal">Lengkapi data pelayanan untuk pemeriksaan kehamilan Anda.</p>
                    </div>
                </div>
                <div class="cb-register-meta">
                    <div class="cb-register-card">
                        <img
                            src="{{ asset('assets/img/logo.png') }}"
                            alt="Avatar bidan"
                            id="registerMidwifeAvatar"
                            class="cb-register-avatar"
                        >
                        <span class="cb-register-card-copy">
                            <span class="cb-register-card-copy-label">Bidan</span>
                            <strong id="registerMidwifeName">Bidan</strong>
                        </span>
                    </div>
                </div>
                <div class="cb-register-field">
                    <div class="cb-register-field-title"><i class="fa-regular fa-message"></i>Keluhan Utama</div>
                    <p>Ceritakan keluhan atau kondisi yang sedang dirasakan.</p>
                    <select id="registerVisitType" class="cb-register-input cb-register-hidden" required>
                        <option value="">Pilih jenis kunjungan</option>
                        <option value="ANC">ANC</option>
                        <option value="PNC">PNC</option>
                        <option value="Persalinan">Persalinan</option>
                        <option value="KB">KB</option>
                        <option value="Konsultasi">Konsultasi</option>
                    </select>
                    <div class="cb-register-symptoms">
                        <button type="button" class="cb-register-symptom js-register-symptom" data-complaint="Mual / Muntah"><i class="fa-regular fa-face-frown-open"></i>Mual / Muntah</button>
                        <button type="button" class="cb-register-symptom js-register-symptom" data-complaint="Pusing"><i class="fa-solid fa-head-side-virus"></i>Pusing</button>
                        <button type="button" class="cb-register-symptom js-register-symptom" data-complaint="Nyeri Pinggang"><i class="fa-solid fa-person-rays"></i>Nyeri Pinggang</button>
                        <button type="button" class="cb-register-symptom js-register-symptom" data-complaint="Kaki Bengkak"><i class="fa-solid fa-shoe-prints"></i>Kaki Bengkak</button>
                        <button type="button" class="cb-register-symptom js-register-symptom" data-complaint="Pendarahan"><i class="fa-solid fa-droplet"></i>Pendarahan</button>
                        <button type="button" class="cb-register-symptom js-register-symptom" data-complaint="Lainnya"><i class="fa-solid fa-ellipsis"></i>Lainnya</button>
                    </div>
                    <div class="cb-register-complaint-wrap is-hidden" id="registerComplaintWrap">
                        <textarea id="registerComplaint" class="cb-register-textarea" placeholder="Tuliskan keluhan atau kondisi yang sedang dirasakan..." maxlength="200"></textarea>
                        <p class="cb-register-counter"><span id="registerComplaintCounter">0</span>/200</p>
                    </div>
                </div>
                <div class="cb-register-field">
                    <div class="cb-register-field-title"><i class="fa-regular fa-calendar-days"></i>Pilih Tanggal Kunjungan</div>
                    <div class="cb-register-date-options">
                        <button type="button" class="cb-register-date-option js-register-date-option" data-offset="0">
                            <span class="cb-register-radio"></span>
                            <div>
                                <b>Hari Ini</b>
                                <span class="js-register-date-label">-</span>
                                <span class="js-register-day-label">-</span>
                            </div>
                        </button>
                        <button type="button" class="cb-register-date-option js-register-date-option" data-offset="1">
                            <span class="cb-register-radio"></span>
                            <div>
                                <b>Besok</b>
                                <span class="js-register-date-label">-</span>
                                <span class="js-register-day-label">-</span>
                            </div>
                        </button>
                    </div>
                    <input id="registerVisitDate" type="date" class="cb-register-input cb-register-hidden" required>
                </div>
                <div class="cb-register-field">
                    <div class="cb-register-field-title"><i class="fa-regular fa-clock"></i>Pilih Waktu Kunjungan</div>
                    <p>Waktu dapat berubah menyesuaikan antrean.</p>
                    <div class="cb-register-time-options">
                        <button type="button" class="cb-register-time-option js-register-time-option is-active" data-time-slot="Pagi"><span class="cb-register-radio"></span><div><b>Pagi</b><span data-time-status>Tersedia</span></div></button>
                        <button type="button" class="cb-register-time-option js-register-time-option" data-time-slot="Siang"><span class="cb-register-radio"></span><div><b>Siang</b><span data-time-status>Tersedia</span></div></button>
                        <button type="button" class="cb-register-time-option js-register-time-option" data-time-slot="Sore"><span class="cb-register-radio"></span><div><b>Sore</b><span data-time-status>Tersedia</span></div></button>
                        <button type="button" class="cb-register-time-option js-register-time-option" data-time-slot="Malam"><span class="cb-register-radio"></span><div><b>Malam</b><span data-time-status>Tersedia</span></div></button>
                    </div>
                </div>
                <div class="cb-register-field">
                    <div class="cb-register-field-title"><i class="fa-regular fa-pen-to-square"></i>Catatan Tambahan (Opsional)</div>
                    <input id="registerAdditionalNote" type="text" class="cb-register-input" placeholder="Tambahkan catatan jika diperlukan...">
                </div>
                <div class="cb-register-actions">
                    <button type="button" class="cb-register-btn cb-register-btn-cancel" data-close-register-modal>Batal</button>
                    <button type="submit" class="cb-register-btn cb-register-btn-submit" id="registerSubmitButton">Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('midwifeDetailModal');
            const nameEl = document.getElementById('midwifeDetailName');
            const addressEl = document.getElementById('midwifeDetailAddress');
            const distanceEl = document.getElementById('midwifeDetailDistance');
            const experienceEl = document.getElementById('midwifeDetailExperience');
            const photoEl = document.getElementById('midwifeDetailPhoto');
            const scheduleEl = document.getElementById('midwifeDetailSchedule');
            const statusEl = document.getElementById('midwifeDetailStatus');
            const servicesEl = document.getElementById('midwifeDetailServices');
            const contactEl = document.getElementById('midwifeDetailContact');
            const registerEl = document.getElementById('midwifeDetailRegister');
            const registerModal = document.getElementById('midwifeRegisterModal');
            const registerForm = document.getElementById('midwifeRegisterForm');
            const registerVisitTypeInput = document.getElementById('registerVisitType');
            const registerComplaintInput = document.getElementById('registerComplaint');
            const registerComplaintWrap = document.getElementById('registerComplaintWrap');
            const registerSymptomButtons = document.querySelectorAll('.js-register-symptom');
            const registerVisitDateInput = document.getElementById('registerVisitDate');
            const registerAdditionalNoteInput = document.getElementById('registerAdditionalNote');
            const registerMidwifeAvatarEl = document.getElementById('registerMidwifeAvatar');
            const registerMidwifeNameEl = document.getElementById('registerMidwifeName');
            const registerComplaintCounterEl = document.getElementById('registerComplaintCounter');
            const registerDateOptionButtons = document.querySelectorAll('.js-register-date-option');
            const registerTimeOptionButtons = document.querySelectorAll('.js-register-time-option');
            const registerSubmitButton = document.getElementById('registerSubmitButton');
            const registerModalCloseButtons = document.querySelectorAll('[data-close-register-modal]');
            const gridEl = document.getElementById('cbGrid');
            const searchInput = document.getElementById('q');
            const searchForm = document.getElementById('cbSearchForm');
            const countEl = document.getElementById('cbResultCount');
            const sortButtons = document.querySelectorAll('[data-sort]');
            const filtersEl = document.getElementById('cbFilters');
            const filterToggleButton = document.getElementById('cbFilterToggle');
            const filterActiveLabel = document.getElementById('cbFilterActiveLabel');
            const registerEndpoint = @json(route('patient.visits.register'));
            const listEndpoint = @json(route('patient.visits.index'));
            const versionEndpoint = @json(route('patient.visits.version'));
            const homeUrl = @json(route('patient.dashboard'));
            const initialSort = @json($sort);
            const midwifeCacheKey = 'hb:patient:midwives:v1';
            let selectedMidwifeId = null;
            let selectedSymptoms = [];
            let pendingRegister = { midwifeId: null, serviceCode: 'ANC', triggerButton: null };
            let activeSort = initialSort;
            let isRegisterSubmitting = false;
            const sortLabels = {
                default: 'Semua',
                nearest: 'Terdekat',
                popular: 'Terpopuler',
            };
            const setSendingState = (button, isSending) => {
                if (!button) return;
                if (!button.dataset.initialText) {
                    button.dataset.initialText = button.textContent.trim();
                }
                button.disabled = isSending;
                button.classList.toggle('is-sending', isSending);
                button.textContent = isSending ? 'Mengirim...' : button.dataset.initialText;
            };
            const setSubmitStatus = (button, text, mode = 'idle') => {
                if (!button) return;
                if (!button.dataset.initialText) {
                    button.dataset.initialText = button.textContent.trim();
                }
                if (mode === 'sending') {
                    button.textContent = text || 'Mengirim...';
                    button.disabled = true;
                    button.classList.add('is-sending');
                    return;
                }
                if (mode === 'success') {
                    button.textContent = text || 'Berhasil';
                    button.disabled = true;
                    button.classList.remove('is-sending');
                    return;
                }
                if (mode === 'error') {
                    button.textContent = text || 'Gagal, coba lagi';
                    button.disabled = false;
                    button.classList.remove('is-sending');
                    return;
                }
                button.textContent = button.dataset.initialText;
                button.disabled = false;
                button.classList.remove('is-sending');
            };
            const setRegisterInteractionLock = (locked) => {
                isRegisterSubmitting = locked;
                registerModal?.classList.toggle('is-submitting', locked);
                if (!registerForm) return;

                const controls = registerForm.querySelectorAll('input, textarea, select, button');
                controls.forEach((control) => {
                    const isSubmit = control.id === 'registerSubmitButton';
                    if (isSubmit) return;
                    control.disabled = locked;
                });
            };

            const formatDateLabel = (dateValue) => {
                const date = new Date(`${dateValue}T00:00:00`);
                return date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                });
            };
            const toLocalInputDate = (date) => {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };
            const formatDayLabel = (dateValue) => {
                const date = new Date(`${dateValue}T00:00:00`);
                const day = date.toLocaleDateString('id-ID', { weekday: 'long' });
                return day.charAt(0).toUpperCase() + day.slice(1);
            };

            const syncComplaintCounter = () => {
                if (!registerComplaintCounterEl || !registerComplaintInput) return;
                registerComplaintCounterEl.textContent = String(registerComplaintInput.value.length);
            };
            const toggleComplaintInput = (show) => {
                if (!registerComplaintWrap || !registerComplaintInput) return;
                registerComplaintWrap.classList.toggle('is-hidden', !show);
                registerComplaintInput.required = show;
                if (!show) {
                    registerComplaintInput.value = '';
                    syncComplaintCounter();
                }
            };
            const activateSymptom = (button) => {
                if (!registerComplaintInput) return;
                const complaint = button.dataset.complaint || '';
                const isActive = button.classList.toggle('is-active');

                if (isActive) {
                    if (!selectedSymptoms.includes(complaint)) {
                        selectedSymptoms.push(complaint);
                    }
                } else {
                    selectedSymptoms = selectedSymptoms.filter((item) => item !== complaint);
                }

                const showOtherInput = selectedSymptoms.includes('Lainnya');
                toggleComplaintInput(showOtherInput);
                if (showOtherInput) {
                    registerComplaintInput.focus();
                }

                const predefinedSymptoms = selectedSymptoms.filter((item) => item !== 'Lainnya');
                const detailText = showOtherInput ? registerComplaintInput.value.trim() : '';
                const parts = [...predefinedSymptoms];
                if (showOtherInput && detailText) {
                    parts.push(`Lainnya: ${detailText}`);
                }
                registerComplaintInput.value = detailText;
                registerComplaintInput.dataset.summary = parts.join(', ');
                syncComplaintCounter();
            };

            const activateDateOption = (button) => {
                registerDateOptionButtons.forEach((item) => item.classList.remove('is-active'));
                button.classList.add('is-active');
                const offset = Number(button.dataset.offset || 0);
                const date = new Date();
                date.setHours(0, 0, 0, 0);
                date.setDate(date.getDate() + offset);
                const formatted = toLocalInputDate(date);
                if (registerVisitDateInput) {
                    registerVisitDateInput.value = formatted;
                }
                const labelEl = button.querySelector('.js-register-date-label');
                if (labelEl) {
                    labelEl.textContent = formatDateLabel(formatted);
                }
                const dayLabelEl = button.querySelector('.js-register-day-label');
                if (dayLabelEl) {
                    dayLabelEl.textContent = formatDayLabel(formatted);
                }
            };

            const getSelectedVisitTime = () => {
                const active = document.querySelector('.js-register-time-option.is-active b');
                return active ? active.textContent.trim() : '';
            };
            const refreshTimeAvailability = () => {
                const selectedDate = registerVisitDateInput?.value || '';
                if (!selectedDate) return;

                const now = new Date();
                const today = toLocalInputDate(now);
                const isToday = selectedDate === today;
                const currentHour = now.getHours();
                const cutoffBySlot = {
                    Pagi: 11,
                    Siang: 15,
                    Sore: 18,
                    Malam: 24,
                };

                let firstAvailable = null;
                registerTimeOptionButtons.forEach((button) => {
                    const slot = String(button.dataset.timeSlot || '').trim();
                    const statusEl = button.querySelector('[data-time-status]');
                    const cutoff = cutoffBySlot[slot] ?? 24;
                    const unavailable = isToday && currentHour >= cutoff;
                    button.classList.toggle('is-disabled', unavailable);
                    button.disabled = unavailable;

                    if (statusEl) {
                        statusEl.textContent = unavailable ? 'Tidak tersedia' : 'Tersedia';
                    }

                    if (!unavailable && !firstAvailable) {
                        firstAvailable = button;
                    }
                });

                if (!isToday) {
                    const pagiButton = Array.from(registerTimeOptionButtons).find((button) => String(button.dataset.timeSlot || '').trim() === 'Pagi');
                    if (pagiButton && !pagiButton.classList.contains('is-disabled') && !pagiButton.disabled) {
                        registerTimeOptionButtons.forEach((item) => item.classList.remove('is-active'));
                        pagiButton.classList.add('is-active');
                        return;
                    }
                }

                const activeButton = document.querySelector('.js-register-time-option.is-active');
                if (activeButton && activeButton.classList.contains('is-disabled')) {
                    activeButton.classList.remove('is-active');
                }
                if (!document.querySelector('.js-register-time-option.is-active') && firstAvailable) {
                    firstAvailable.classList.add('is-active');
                }
            };

            const registerToService = async ({
                midwifeId,
                serviceCode = 'ANC',
                triggerButton = null,
                midwifeName = 'Bidan',
                visitType = '',
                complaint = '',
                visitDate = '',
                visitTime = '',
                additionalNote = '',
                selectedSymptomsPayload = [],
            }) => {
                if (!midwifeId) return;

                setRegisterInteractionLock(true);
                setSendingState(triggerButton, true);
                setSubmitStatus(registerSubmitButton, 'Mengirim pendaftaran...', 'sending');

                try {
                    const visitDay = visitDate
                        ? new Date(`${visitDate}T00:00:00`).toLocaleDateString('id-ID', { weekday: 'long' })
                        : '';
                    const response = await fetch(registerEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            midwife_id: String(midwifeId),
                            service_code: serviceCode,
                            visit_type: visitType,
                            complaint: complaint,
                            visit_date: visitDate,
                            visit_day: visitDay,
                            visit_time: visitTime,
                            client_timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || null,
                            additional_note: additionalNote,
                            symptoms: selectedSymptomsPayload,
                        }),
                    });

                    const payload = await response.json().catch(() => ({}));

                    if (!response.ok || payload.ok !== true) {
                        throw new Error('Pendaftaran gagal.');
                    }

                    if (typeof window.hbInvalidateClientCache === 'function') {
                        window.hbInvalidateClientCache({
                            localKeys: [midwifeCacheKey],
                            localPrefixes: ['hb-soft-nav-cache:v2:'],
                            swTargets: ['data', 'pages'],
                        });
                    }

                    setSubmitStatus(registerSubmitButton, 'Pendaftaran berhasil', 'success');
                    setRegisterInteractionLock(false);
                    closeRegisterModal();
                    setSendingState(triggerButton, false);
                    setSubmitStatus(registerSubmitButton, '', 'idle');

                    const cleanMidwifeName = String(midwifeName || 'Bidan').trim() || 'Bidan';
                    const message = `Pendaftaran berhasil. Permintaan Anda akan dikonfirmasi oleh bidan ${cleanMidwifeName}.`;
                    if (typeof window.siriaSwal === 'function') {
                        window.siriaSwal({
                            icon: 'success',
                            title: 'Pendaftaran Berhasil',
                            text: message,
                            confirmButtonText: 'Kembali ke Home',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = homeUrl;
                            }
                        });
                    } else {
                        window.siriaGlobalAlert?.('success', message, 'Pendaftaran Berhasil');
                    }
                } catch (error) {
                    console.error('Gagal menyimpan pendaftaran layanan:', error);
                    setSendingState(triggerButton, false);
                    setRegisterInteractionLock(false);
                    setSubmitStatus(registerSubmitButton, 'Gagal, coba kirim lagi', 'error');
                    window.siriaGlobalAlert?.('error', 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'Gagal');
                }
            };

            const openRegisterModal = ({ midwifeId, serviceCode = 'ANC', triggerButton = null }) => {
                pendingRegister = { midwifeId, serviceCode, triggerButton };
                if (registerMidwifeNameEl) {
                    const sourceName = triggerButton?.dataset?.name || nameEl?.textContent || 'Bidan';
                    registerMidwifeNameEl.textContent = String(sourceName).replace(/^bidan\s+/i, '').trim() || sourceName;
                }
                if (registerMidwifeAvatarEl) {
                    registerMidwifeAvatarEl.src = triggerButton?.dataset?.photo || photoEl?.src || @json(asset('assets/img/logo.png'));
                }
                if (registerVisitTypeInput) {
                    registerVisitTypeInput.value = serviceCode || 'ANC';
                }
                setRegisterInteractionLock(false);
                setSubmitStatus(registerSubmitButton, '', 'idle');
                if (registerComplaintInput) {
                    registerComplaintInput.value = '';
                    registerComplaintInput.dataset.summary = '';
                }
                if (registerAdditionalNoteInput) {
                    registerAdditionalNoteInput.value = '';
                }
                selectedSymptoms = [];
                registerSymptomButtons.forEach((item) => item.classList.remove('is-active'));
                toggleComplaintInput(false);
                if (registerVisitDateInput) {
                    const today = toLocalInputDate(new Date());
                    registerVisitDateInput.value = today;
                    registerVisitDateInput.min = today;
                }
                registerDateOptionButtons.forEach((button) => {
                    const offset = Number(button.dataset.offset || 0);
                    const date = new Date();
                    date.setHours(0, 0, 0, 0);
                    date.setDate(date.getDate() + offset);
                    const formatted = toLocalInputDate(date);
                    const labelEl = button.querySelector('.js-register-date-label');
                    if (labelEl) {
                        labelEl.textContent = formatDateLabel(formatted);
                    }
                    const dayLabelEl = button.querySelector('.js-register-day-label');
                    if (dayLabelEl) {
                        dayLabelEl.textContent = formatDayLabel(formatted);
                    }
                });
                if (registerDateOptionButtons[0]) {
                    activateDateOption(registerDateOptionButtons[0]);
                }
                refreshTimeAvailability();
                syncComplaintCounter();
                registerModal?.classList.add('is-open');
                registerModal?.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            };

            const closeRegisterModal = () => {
                if (isRegisterSubmitting) return;
                registerModal?.classList.remove('is-open');
                registerModal?.setAttribute('aria-hidden', 'true');
                if (!modal.classList.contains('is-open')) {
                    document.body.style.overflow = '';
                }
            };

            const escapeHtml = (value) => String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            const cardPhoto = (midwife, index) => {
                return midwife.avatar_url || @json(asset('assets/img/logo.png'));
            };

            const buildCardHtml = (midwife, index) => {
                const safeName = escapeHtml(midwife.name || '-');
                const safeAddress = escapeHtml(midwife.address || '-');
                const safeDistance = escapeHtml(midwife.distance || 'Jarak belum tersedia');
                const safeExperience = escapeHtml(`${Math.max(1, Number(midwife.reviews || 0))} Tahun Pengalaman`);
                const safePhone = escapeHtml(String(midwife.no_hp || '').replace(/\D+/g, ''));
                const safeMidwifeId = escapeHtml(midwife.id || '');
                const photo = escapeHtml(cardPhoto(midwife, index));

                return `
                    <article class="cb-card">
                        <img src="${photo}" alt="Foto ${safeName}" class="cb-photo">
                        <div class="cb-body">
                            <div class="cb-head">
                                <h3 class="cb-name">${safeName}</h3>
                                <span class="cb-exp">${safeExperience}</span>
                            </div>
                            <p class="cb-address">${safeAddress}</p>
                            <div class="cb-services" aria-label="Layanan">
                                <span class="cb-service">ANC</span><span class="cb-service">PNC</span><span class="cb-service">Persalinan</span><span class="cb-service">Senam</span><span class="cb-service">KB</span><span class="cb-service">Lainnya</span>
                            </div>
                            <div class="cb-actions">
                                <button type="button" class="cb-btn-primary js-register-midwife" data-midwife-id="${safeMidwifeId}" data-service-code="ANC" data-name="${safeName}" data-photo="${photo}">Daftar</button>
                                <button type="button" class="cb-btn-secondary js-open-midwife-modal"
                                    data-name="${safeName}"
                                    data-address="${safeAddress}"
                                    data-distance="${safeDistance}"
                                    data-experience="${safeExperience}"
                                    data-phone="${safePhone}"
                                    data-photo="${photo}"
                                    data-schedule="Senin - Sabtu, 08.00 - 16.00"
                                    data-status="Tersedia"
                                    data-services="ANC, PNC, Persalinan, Senam, KB"
                                    data-midwife-id="${safeMidwifeId}">Lihat Detail</button>
                            </div>
                            <div class="cb-foot"><span>☆☆☆☆☆ Belum ada ulasan</span><span>${safeDistance}</span></div>
                        </div>
                    </article>
                `;
            };

            const renderMidwives = (midwives) => {
                if (!Array.isArray(midwives) || midwives.length === 0) {
                    gridEl.innerHTML = '<div style="grid-column: 1/-1; border: 1px dashed #efb7d4; border-radius: 14px; background: #fff; padding: 32px; text-align: center; color: #db2777; font-size: 14px;">Bidan tidak ditemukan.</div>';
                    countEl.textContent = 'Menampilkan 0 bidan.';
                    return;
                }

                gridEl.innerHTML = midwives.map((midwife, index) => buildCardHtml(midwife, index)).join('');
                countEl.textContent = `Menampilkan ${midwives.length} bidan.`;
            };

            let searchTimer;
            let hasLoadedOnce = false;
            const readMidwifeCache = () => {
                try {
                    const raw = window.localStorage.getItem(midwifeCacheKey);
                    if (!raw) return null;
                    const parsed = JSON.parse(raw);
                    if (!parsed || !Array.isArray(parsed.midwives) || typeof parsed.version !== 'string') return null;
                    return parsed;
                } catch (_) {
                    return null;
                }
            };
            const writeMidwifeCache = (version, midwives, meta = {}) => {
                try {
                    window.localStorage.setItem(midwifeCacheKey, JSON.stringify({
                        version: String(version || ''),
                        midwives: Array.isArray(midwives) ? midwives : [],
                        total: Number(meta.total || 0),
                        latest_updated_at: meta.latest_updated_at || null,
                        cached_at: new Date().toISOString(),
                    }));
                } catch (_) {}
            };
            const mergeMidwivesById = (baseList, incomingList) => {
                const map = new Map();
                (Array.isArray(baseList) ? baseList : []).forEach((item) => {
                    if (!item || !item.id) return;
                    map.set(String(item.id), item);
                });
                (Array.isArray(incomingList) ? incomingList : []).forEach((item) => {
                    if (!item || !item.id) return;
                    map.set(String(item.id), item);
                });
                return Array.from(map.values()).sort((a, b) => String(a?.name || '').localeCompare(String(b?.name || ''), 'id'));
            };
            const runLiveSearch = async (mode = 'refresh') => {
                if (countEl) {
                    countEl.textContent = mode === 'initial' && !hasLoadedOnce
                        ? 'Memuat data bidan...'
                        : 'Memperbarui data bidan...';
                }
                const params = new URLSearchParams({
                    q: searchInput.value || '',
                    sort: activeSort,
                });

                try {
                    const response = await fetch(`${listEndpoint}?${params.toString()}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });
                    const payload = await response.json().catch(() => ({}));
                    renderMidwives(payload.midwives || []);
                    if ((searchInput.value || '') === '' && activeSort === 'default' && payload?.version) {
                        writeMidwifeCache(payload.version, payload.midwives || [], {
                            total: Number(payload?.total || (payload.midwives || []).length),
                            latest_updated_at: payload?.latest_updated_at || null,
                        });
                    }
                    hasLoadedOnce = true;
                } catch (error) {
                    console.error('Gagal live search bidan:', error);
                    if (countEl) {
                        countEl.textContent = 'Gagal memuat data bidan.';
                    }
                }
            };

            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(runLiveSearch, 280);
            });

            searchForm.addEventListener('submit', (event) => {
                event.preventDefault();
                runLiveSearch();
            });

            const loadInitialMidwives = async () => {
                const canUseDefaultCache = (searchInput.value || '') === '' && activeSort === 'default';
                if (!canUseDefaultCache) {
                    runLiveSearch('initial');
                    return;
                }

                const cached = readMidwifeCache();
                try {
                    const response = await fetch(versionEndpoint, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });
                    const versionPayload = await response.json().catch(() => ({}));
                    const currentVersion = String(versionPayload?.version || '');

                    if (cached && currentVersion !== '' && cached.version === currentVersion) {
                        renderMidwives(cached.midwives || []);
                        hasLoadedOnce = true;
                        return;
                    }

                    if (cached && currentVersion !== '' && cached.version !== currentVersion && cached.latest_updated_at) {
                        const deltaParams = new URLSearchParams({
                            q: '',
                            sort: 'default',
                            mode: 'delta',
                            since: String(cached.latest_updated_at),
                        });

                        const deltaResponse = await fetch(`${listEndpoint}?${deltaParams.toString()}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        });
                        const deltaPayload = await deltaResponse.json().catch(() => ({}));
                        const deltaMidwives = Array.isArray(deltaPayload?.midwives) ? deltaPayload.midwives : [];
                        const totalFromServer = Number(versionPayload?.total || 0);
                        const cachedCount = Array.isArray(cached.midwives) ? cached.midwives.length : 0;

                        // Jika ada pengurangan total data (delete/nonaktif), fallback ke full reload agar sinkron.
                        if (totalFromServer >= cachedCount) {
                            const merged = mergeMidwivesById(cached.midwives || [], deltaMidwives);
                            renderMidwives(merged);
                            writeMidwifeCache(currentVersion, merged, {
                                total: totalFromServer,
                                latest_updated_at: versionPayload?.latest_updated_at || null,
                            });
                            hasLoadedOnce = true;
                            return;
                        }
                    }
                } catch (error) {
                    if (cached) {
                        renderMidwives(cached.midwives || []);
                        hasLoadedOnce = true;
                        return;
                    }
                }

                runLiveSearch('initial');
            };

            loadInitialMidwives();

            sortButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    activeSort = button.dataset.sort || 'default';
                    sortButtons.forEach((chip) => chip.classList.remove('is-active'));
                    button.classList.add('is-active');
                    if (filterActiveLabel) {
                        filterActiveLabel.textContent = sortLabels[activeSort] || sortLabels.default;
                    }
                    filtersEl?.classList.remove('is-open');
                    filterToggleButton?.setAttribute('aria-expanded', 'false');
                    runLiveSearch();
                });
            });
            filterToggleButton?.addEventListener('click', () => {
                const isOpen = filtersEl?.classList.toggle('is-open');
                filterToggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            document.addEventListener('click', (event) => {
                if (!filtersEl) return;
                if (!filtersEl.contains(event.target)) {
                    filtersEl.classList.remove('is-open');
                    filterToggleButton?.setAttribute('aria-expanded', 'false');
                }
            });

            const openModal = (button) => {
                const rawDistance = button.dataset.distance || 'Jarak belum tersedia';
                const shortDistance = rawDistance.match(/[\d,.]+\s?(km|m)/i)?.[0] || rawDistance;
                selectedMidwifeId = button.dataset.midwifeId || null;
                nameEl.textContent = button.dataset.name || '-';
                addressEl.textContent = button.dataset.address || '-';
                distanceEl.textContent = shortDistance;
                experienceEl.textContent = (button.dataset.experience || '-').replace(' Tahun Pengalaman', ' thn');
                photoEl.src = button.dataset.photo || '';
                photoEl.alt = `Foto ${button.dataset.name || 'Bidan'}`;
                scheduleEl.textContent = button.dataset.schedule || 'Senin - Sabtu, 08.00 - 16.00';
                const servicesText = button.dataset.services || 'ANC, PNC, Persalinan, Senam, KB';
                const services = servicesText.split(',').map((item) => item.trim()).filter(Boolean);
                servicesEl.innerHTML = services.map((service) => `<span class="cb-modal-service-chip">${service}</span>`).join('');
                statusEl.textContent = button.dataset.status || 'Tersedia';
                statusEl.className = (button.dataset.status || 'Tersedia').toLowerCase() === 'tersedia'
                    ? 'cb-status-available'
                    : '';
                contactEl.href = `https://wa.me/${button.dataset.phone || ''}`;
                registerEl.href = `https://wa.me/${button.dataset.phone || ''}`;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            };

            const closeModal = () => {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                if (!registerModal?.classList.contains('is-open')) {
                    document.body.style.overflow = '';
                }
            };

            gridEl.addEventListener('click', (event) => {
                const registerButton = event.target.closest('.js-register-midwife');
                if (registerButton) {
                    openRegisterModal({
                        midwifeId: registerButton.dataset.midwifeId,
                        serviceCode: registerButton.dataset.serviceCode || 'ANC',
                        triggerButton: registerButton,
                    });
                    return;
                }

                const detailButton = event.target.closest('.js-open-midwife-modal');
                if (detailButton) {
                    openModal(detailButton);
                }
            });

            registerEl.addEventListener('click', (event) => {
                event.preventDefault();
                openRegisterModal({
                    midwifeId: selectedMidwifeId,
                    serviceCode: 'ANC',
                    triggerButton: { dataset: { name: nameEl.textContent || 'Bidan', photo: photoEl?.src || '' } },
                });
            });

            registerModalCloseButtons.forEach((button) => {
                button.addEventListener('click', closeRegisterModal);
            });
            registerComplaintInput?.addEventListener('input', syncComplaintCounter);
            registerComplaintInput?.addEventListener('input', () => {
                const showOtherInput = selectedSymptoms.includes('Lainnya');
                const predefinedSymptoms = selectedSymptoms.filter((item) => item !== 'Lainnya');
                const detailText = showOtherInput ? registerComplaintInput.value.trim() : '';
                const parts = [...predefinedSymptoms];
                if (showOtherInput && detailText) {
                    parts.push(`Lainnya: ${detailText}`);
                }
                registerComplaintInput.dataset.summary = parts.join(', ');
            });
            registerSymptomButtons.forEach((button) => {
                button.addEventListener('click', () => activateSymptom(button));
            });
            registerDateOptionButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    activateDateOption(button);
                    refreshTimeAvailability();
                });
            });
            registerTimeOptionButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    if (button.classList.contains('is-disabled') || button.disabled) {
                        return;
                    }
                    registerTimeOptionButtons.forEach((item) => {
                        item.classList.remove('is-active');
                    });
                    button.classList.add('is-active');
                });
            });

            registerForm?.addEventListener('submit', (event) => {
                event.preventDefault();
                if (isRegisterSubmitting) return;
                if (!pendingRegister.midwifeId) return;
                if (selectedSymptoms.includes('Lainnya') && !(registerComplaintInput?.value || '').trim()) {
                    alert('Isi detail keluhan pada kolom Lainnya terlebih dahulu.');
                    registerComplaintInput?.focus();
                    return;
                }
                const complaintSummary = registerComplaintInput?.dataset?.summary || '';
                if (!complaintSummary.trim()) {
                    alert('Pilih minimal satu keluhan terlebih dahulu.');
                    return;
                }

                registerToService({
                    midwifeId: pendingRegister.midwifeId,
                    serviceCode: pendingRegister.serviceCode || 'ANC',
                    triggerButton: pendingRegister.triggerButton || registerSubmitButton,
                    midwifeName: registerMidwifeNameEl?.textContent || pendingRegister.triggerButton?.dataset?.name || 'Bidan',
                    visitType: registerVisitTypeInput?.value || '',
                    complaint: complaintSummary,
                    visitDate: registerVisitDateInput?.value || '',
                    visitTime: getSelectedVisitTime(),
                    additionalNote: registerAdditionalNoteInput?.value?.trim() || '',
                    selectedSymptomsPayload: selectedSymptoms,
                });
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });
            registerModal?.addEventListener('click', (event) => {
                if (isRegisterSubmitting) return;
                if (event.target === registerModal) {
                    closeRegisterModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeModal();
                }
                if (!isRegisterSubmitting && event.key === 'Escape' && registerModal?.classList.contains('is-open')) {
                    closeRegisterModal();
                }
            });
        })();
    </script>
</x-layouts.app>
