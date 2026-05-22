<x-layouts.staff
    title="Pelayanan"
    heading="Pelayanan"
    description="Pilih jenis pelayanan yang ingin digunakan."
    :show-topbar="false"
    :service-topbar-count="$serviceRegistrations->count()"
>
    <x-shared.modern-datepicker-styles />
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
        .swal2-icon.swal2-error.cb-swal-icon {
            border-color: #fecdd3 !important;
            color: #be123c !important;
        }
        .swal2-icon.swal2-error.cb-swal-icon [class^='swal2-x-mark-line'] {
            background-color: #be123c !important;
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

        /* Fallback for global mobile header classes when app.css is stale */
        .siria-fixed-top {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 220;
            background: #f1f5f9;
            box-shadow: 0 8px 20px rgba(15,23,42,.08);
        }
        .siria-top-mask { display: none; }
        .siria-fixed-top-inner {
            max-width: 760px;
            margin: 0 auto;
            padding: 0 16px 6px;
        }
        .siria-anc-page {
            padding-top: 154px;
            padding-bottom: calc(128px + env(safe-area-inset-bottom, 0px));
        }
        .gp-mobile-topbar {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 42px;
            margin-bottom: 0;
            padding: calc(34px + env(safe-area-inset-top, 0px)) 0 30px;
        }
        .gp-mobile-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
        }
        .gp-mobile-back i {
            font-size: 14px;
            line-height: 1;
        }
        .gp-mobile-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            color: #0f172a;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        /* Fallback for shared cb-* classes when Vite asset is stale/not built */
        .cb-search-panel { background: transparent; border: 0; border-radius: 0; padding: 0; }
        .siria-service-list-card > .cb-search-panel{ padding: 8px 0; }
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
        .cb-search-input:focus {
            border-color: #ec9fc4;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.14);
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
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 10px;
            padding: 6px 0 8px;
        }
        .cb-count {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            line-height: 1.25;
            align-self: center;
        }
        .cb-filters {
            position: relative;
            display: flex;
            gap: 8px;
            padding: 3px;
            border-radius: 999px;
            background: rgba(236, 72, 153, 0.08);
            border: 1px solid rgba(236, 72, 153, 0.18);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
            justify-self: end;
            align-self: center;
        }
        .cb-filter-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .cb-filter-trigger i {
            font-size: 11px;
            opacity: .85;
        }
        .cb-filter-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 30;
            min-width: 210px;
            padding: 8px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #f3c2db;
            box-shadow: 0 16px 28px rgba(15, 23, 42, .14);
            display: none;
        }
        .cb-filters.is-open .cb-filter-menu { display: block; }
        .cb-filter-option {
            width: 100%;
            border: 0;
            background: transparent;
            color: #475569;
            border-radius: 10px;
            padding: 9px 10px;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .cb-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            flex-shrink: 0;
            background: #94a3b8;
        }
        .cb-filter-dot.is-all { background: #ec4899; }
        .cb-filter-dot.is-pending { background: #f59e0b; }
        .cb-filter-dot.is-accepted { background: #22c55e; }
        .cb-filter-dot.is-rejected { background: #ef4444; }
        .cb-filter-dot.is-examined { background: #3b82f6; }
        .cb-filter-dot.is-completed { background: #6366f1; }
        .cb-filter-option:hover { background: #fdf2f8; color: #be185d; }
        .cb-filter-option.is-active { background: #fce7f3; color: #be185d; }
        .cb-chip {
            border: 1px solid transparent;
            background: rgba(255, 255, 255, 0.72);
            color: #be185d;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
        }
        .cb-chip.is-active {
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%);
            border-color: #e11d74;
            color: #fff;
            box-shadow: 0 7px 14px rgba(225, 29, 116, 0.32);
        }
        .cb-grid {
            margin-top: 12px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .cb-card {
            background: #fff;
            border: 2px solid #f8cfe2;
            border-radius: 26px;
            display: grid;
            grid-template-columns: 292px minmax(0, 1fr);
            gap: 24px;
            padding: 18px;
            box-shadow: 0 10px 26px rgba(236, 72, 153, 0.1);
            align-items: start;
        }
        .cb-photo-wrap {
            position: relative;
            align-self: start;
        }
        .cb-photo {
            width: 100%;
            min-height: 498px;
            border-radius: 34px;
            object-fit: cover;
            background: #fde7f3;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.7);
        }
        .cb-photo-badge {
            position: absolute;
            left: 50%;
            bottom: -44px;
            transform: translateX(-50%);
            width: 116px;
            height: 116px;
            border-radius: 999px;
            background: #fff;
            box-shadow: 0 18px 36px rgba(148, 163, 184, 0.25);
            display: grid;
            place-items: center;
            border: 1px solid #f1d5e3;
        }
        .cb-photo-badge i {
            color: #ec4899;
            font-size: 46px;
        }
        .cb-body { min-width: 0; display: grid; gap: 18px; padding-right: 4px; }
        .cb-top {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 354px;
            gap: 18px;
            align-items: start;
        }
        .cb-side {
            display: grid;
            gap: 14px;
            align-content: start;
            justify-items: stretch;
        }
        .cb-head { display: grid; gap: 12px; }
        .cb-name-row {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .cb-name {
            margin: 0;
            color: #0f172a;
            font-size: 58px;
            line-height: 1;
            font-weight: 900;
            letter-spacing: -0.02em;
        }
        .cb-verified {
            color: #ec4899;
            font-size: 40px;
            line-height: 1;
        }
        .cb-meta-pill {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            gap: 10px;
            border-radius: 20px;
            border: 1px solid #f1dde7;
            background: #faf5f8;
            color: #475569;
            padding: 13px 18px;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.1;
        }
        .cb-meta-pill i,
        .cb-address i,
        .cb-service i { color: #ec4899; }
        .cb-address {
            margin: 0;
            color: #334155;
            font-size: 41px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 11px;
            line-height: 1.2;
        }
        .cb-services { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .cb-service {
            border: 1px solid #eedce5;
            background: #fcf8fa;
            color: #0f172a;
            border-radius: 20px;
            padding: 10px 16px;
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
        }
        .cb-preg-card {
            border: 1px solid #f1deea;
            border-radius: 18px;
            background: #fff5fb;
            padding: 16px;
            display: grid;
            gap: 10px;
        }
        .cb-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            justify-self: end;
            border-radius: 18px;
            background: #fff8ef;
            border: 1px solid #f4dfc3;
            color: #c2410c;
            padding: 12px 18px;
            font-size: 34px;
            font-weight: 900;
        }
        .cb-status-pill i { color: #ea580c; }
        .cb-preg-head {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #475569;
            font-size: 36px;
            font-weight: 800;
        }
        .cb-preg-head i {
            color: #ec4899;
            font-size: 52px;
        }
        .cb-preg-title {
            margin: 0;
            color: #334155;
            font-size: 36px;
            font-weight: 800;
        }
        .cb-preg-age {
            margin: 0;
            color: #0f172a;
            font-size: 54px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .cb-preg-trimester {
            width: fit-content;
            border-radius: 999px;
            background: #ffe4f1;
            color: #be185d;
            padding: 10px 18px;
            font-size: 32px;
            font-weight: 900;
        }
        .cb-insight-row {
            border-top: 2px dashed #f1dee8;
            border-bottom: 1px solid #f2e5ec;
            padding: 18px 0;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .cb-insight {
            display: grid;
            grid-template-columns: 68px minmax(0, 1fr);
            gap: 12px;
            align-content: start;
            align-items: center;
            padding-right: 8px;
            border-right: 1px solid #ece5eb;
        }
        .cb-insight:last-child { border-right: 0; }
        .cb-insight-icon {
            width: 68px;
            height: 68px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            font-size: 31px;
            font-weight: 900;
        }
        .cb-insight-icon.pink { background: #f3ebff; color: #7c3aed; }
        .cb-insight-icon.orange { background: #fff3e8; color: #ea580c; }
        .cb-insight-icon.blue { background: #ecf6ff; color: #0284c7; }
        .cb-insight-text {
            display: grid;
            gap: 4px;
        }
        .cb-insight small {
            color: #64748b;
            font-size: 33px;
            font-weight: 800;
            line-height: 1.15;
        }
        .cb-insight strong {
            color: #0f172a;
            font-size: 36px;
            font-weight: 900;
            line-height: 1.25;
        }
        .cb-insight strong.is-warn { color: #ea580c; }
        .cb-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            color: #db2777;
            font-size: 34px;
            font-weight: 900;
        }
        .cb-index-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 18px;
            border: 1px solid #f1dde7;
            background: #fff4fa;
            padding: 13px 22px;
            color: #db2777;
        }
        .cb-actions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; align-items: center; flex: 1 1 auto; }
        .cb-btn-primary {
            border: 0;
            background: linear-gradient(180deg, #ff3aa1 0%, #e11d74 100%);
            color: #fff;
            border-radius: 18px;
            min-height: 66px;
            padding: 10px 16px;
            font-size: 40px;
            font-weight: 900;
            text-decoration: none;
            box-shadow: 0 12px 22px rgba(225, 29, 116, 0.28);
        }
        .cb-btn-secondary {
            border: 1px solid #eadfe6;
            background: #fff;
            color: #334155;
            border-radius: 18px;
            min-height: 66px;
            padding: 10px 16px;
            font-size: 37px;
            font-weight: 800;
            text-decoration: none;
        }
        .cb-btn-primary,
        .cb-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            line-height: 1.1;
        }
        .cb-btn-primary i,
        .cb-btn-secondary i {
            font-size: 34px;
        }
        .siria-inline-exam{
            margin-top:10px;
            border:1px solid #f4cbe0;
            border-radius:14px;
            background:#fff7fb;
            padding:10px 12px;
        }
        .siria-inline-exam-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            color:#be185d;
            font-weight:800;
            margin-bottom:8px;
        }
        .siria-inline-exam-close{
            border:0;
            background:transparent;
            color:#be185d;
            font-size:18px;
            font-weight:900;
            line-height:1;
        }
        .siria-inline-exam-body{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:8px 12px;
        }
        .siria-inline-exam-body small{ display:block; color:#64748b; font-size:11px; }
        .siria-inline-exam-body b{ display:block; color:#0f172a; font-size:12px; }
        .qpm-modal{
            position:fixed;
            inset:0;
            z-index:999999;
            background:rgba(15,23,42,.56);
            backdrop-filter:blur(4px);
            -webkit-backdrop-filter:blur(4px);
            display:none;
            align-items:center;
            justify-content:center;
            padding:14px;
        }
        .qpm-modal.is-open{ display:flex; }
        .qpm-panel{
            width:min(560px,95vw);
            background:#fff;
            border:1px solid #f3c8dd;
            border-radius:18px;
            padding:14px;
            box-shadow:0 18px 42px rgba(15,23,42,.28);
        }
        .qpm-head{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:8px;
        }
        .qpm-title{ margin:0; color:#1f2937; font-size:28px; font-weight:900; line-height:1.1; }
        .qpm-subtitle{ margin:.2rem 0 0; color:#64748b; font-weight:700; }
        .qpm-close{
            border:1px solid #f3c8dd;
            background:#fff;
            color:#db2777;
            width:40px;
            height:40px;
            border-radius:999px;
            font-size:24px;
            line-height:1;
            cursor:pointer;
        }
        .qpm-card{
            margin-top:12px;
            border:1px solid #f3c8dd;
            border-radius:14px;
            padding:10px;
            display:grid;
            grid-template-columns:64px 1fr;
            gap:10px;
            align-items:center;
        }
        .qpm-avatar{ width:64px; height:64px; border-radius:999px; object-fit:cover; background:#fde7f3; }
        .qpm-name{ margin:0; font-size:22px; color:#1f2937; font-weight:900; line-height:1.1; }
        .qpm-meta{ margin:.2rem 0 0; color:#475569; font-weight:700; }
        .qpm-line{ margin:.35rem 0 0; font-weight:700; color:#64748b; }
        .qpm-line b{ color:#1f2937; }
        .qpm-footer{
            margin-top:12px;
            border:1px solid #eef2f7;
            border-radius:12px;
            padding:12px;
            font-weight:800;
            color:#334155;
        }
        .cb-detail-modal {
            position: fixed;
            inset: 0 0 calc(4.25rem + env(safe-area-inset-bottom, 0px)) 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px 20px 10px;
            background: rgba(30, 41, 59, 0.26);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 25000;
        }
        .cb-detail-modal.is-open { display: flex; }
        .cb-detail-dialog {
            width: min(760px, 96vw);
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
            position: relative;
        }
        .cb-detail-body {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.18);
            padding: 16px 16px 14px;
            position: relative; 
            text-align: center;
            display: block;
            max-height: calc(100vh - 6.6rem - env(safe-area-inset-bottom, 0px));
            overflow: visible;
        }
        .cb-detail-close {
            position: absolute;
            display: none;
        }
        .cb-detail-head {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding-right: 0;
            text-align: center;
        }
        .cb-detail-photo-wrap {
            width: 186px;
            height: 186px;
            border-radius: 14px;
            background: transparent;
            margin: -72px auto 18px;
            display: block;
            overflow: hidden;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.16);
        }
        .cb-detail-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
            display: block;
        }
        .cb-detail-head-text { min-width: 0; }
        .cb-detail-name {
            margin: 0;
            color: #4b5563;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }
        .cb-detail-address {
            margin: 4px 0 0;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.45;
        }
        .cb-detail-meta {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 10px;
            align-items: center;
            border-bottom: 0;
            padding-bottom: 0;
        }
        .cb-detail-stat {
            min-width: 0;
            text-align: center;
            background: transparent;
            border-radius: 0;
            padding: 0;
        }
        .cb-detail-stat strong {
            display: block;
            color: #4b5563;
            font-size: 16px;
            font-weight: 700;
            line-height: 1;
        }
        .cb-detail-stat span {
            display: block;
            margin-top: 2px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: .01em;
            text-transform: none;
        }
        .cb-detail-info {
            margin-top: 10px;
            text-align: left;
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .cb-detail-scroll {
            margin-top: 0;
            overflow-y: auto;
            padding-right: 4px;
            text-align: left;
            border-top: 0;
            padding-top: 0;
            max-height: 52vh;
        }
        .cb-detail-scroll::-webkit-scrollbar { width: 6px; }
        .cb-detail-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
        .cb-detail-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .cb-detail-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        .cb-detail-item {
            background: #f8fafc;
            border-radius: 10px;
            padding: 7px 9px;
            border: 1px solid #e2e8f0;
        }
        .cb-detail-item strong {
            display: block;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 3px;
            letter-spacing: .03em;
        }
        .cb-detail-item span {
            display: block;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.3;
        }
        .cb-detail-status-pill {
            display: inline-block;
            background: #d6f2df;
            color: #166534;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
        }
        .cb-detail-service-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .cb-detail-service-chip {
            background: #e2e8f0;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
        }
        .cb-detail-foot {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 8px;
            position: sticky;
            bottom: 0;
            background: #fff;
            padding-top: 8px;
        }
        .cb-detail-btn {
            border: 0;
            border-radius: 8px;
            min-width: 0;
            flex: 1;
            text-align: center;
            padding: 9px 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .cb-detail-btn-contact {
            background: linear-gradient(135deg, #25d366 0%, #16a34a 100%);
            color: #fff;
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.28);
        }
        .cb-detail-btn-primary { background: #e7549a; color: #fff; }
        .cb-detail-btn-contact i {
            font-size: 16px;
            margin-right: 6px;
            vertical-align: -1px;
            color: #fff;
        }
        .pasien-card{
            width:100%;
            background:#fff;
            border:none;
            border-radius:18px;
            padding:10px;
            box-shadow:0 14px 30px rgba(15,23,42,.08), 0 2px 10px rgba(15,23,42,.05);
            font-family:"Poppins","Nunito",Arial,sans-serif;
        }
        .pasien-top{ display:grid; grid-template-columns:104px 1fr; gap:10px; }
        .pasien-left{ position:relative; }
        .pasien-photo{ width:104px; height:136px; border-radius:14px; overflow:hidden; background:#ffd7e8; }
        .pasien-photo img{ width:100%; height:100%; object-fit:cover; }
        .pasien-avatar{
            position:absolute; width:48px; height:48px; border-radius:50%; background:#fff; left:40px; bottom:-16px;
            display:flex; align-items:center; justify-content:center; font-size:22px; color:#ff2b78; box-shadow:0 4px 10px rgba(255,43,120,.18);
        }
        .pasien-right{ min-width:0; position:relative; }
        .pasien-header{ display:flex; align-items:flex-start; gap:7px; padding-right:146px; }
        .pasien-name{ font-size:32px; font-weight:900; color:#071530; line-height:1; }
        .pasien-verify{
            width:20px; height:20px; border-radius:50%; background:#ff2b78; color:#fff; display:inline-flex; align-items:center; justify-content:center;
            font-size:11px; position:relative; top:-3px;
        }
        .pasien-status{
            min-height:34px;
            padding:8px 12px;
            border-radius:10px;
            background:#fdf2f8;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            color:#9d174d;
            font-size:12px;
            font-weight:800;
            letter-spacing:.01em;
            white-space:normal;
            text-align:right;
            line-height:1.2;
        }
        .pasien-status-pregnancy{
            gap:9px;
            text-align:left;
            background:linear-gradient(135deg,#fdf2f8,#fce7f3);
            box-shadow:0 8px 18px rgba(157,23,77,.14);
            align-items:flex-start;
            justify-content:flex-start;
        }
        .pasien-status-pregnancy i{
            font-size:13px;
            color:#be185d;
            line-height:1;
            width:20px;
            height:20px;
            border-radius:999px;
            background:#fbcfe8;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            margin-top:2px;
        }
        .pasien-status-pregnancy .siria-reg-status{
            display:flex;
            flex-direction:column;
            align-items:flex-start;
            gap:2px;
            line-height:1.1!important;
        }
        .pasien-pregnancy-label{
            font-size:10px;
            font-weight:800;
            color:#9d174d;
            letter-spacing:.01em;
        }
        .pasien-pregnancy-age{
            font-size:12px;
            font-weight:900;
            color:#be185d;
            line-height:1.05;
        }
        .pasien-pregnancy-trimester{
            font-size:11px;
            font-weight:800;
            color:#db2777;
            line-height:1.05;
        }
        .pasien-status-stack{
            display:flex;
            flex-direction:column;
            align-items:flex-end;
            gap:6px;
            position:absolute;
            top:0;
            right:0;
        }
        .pasien-status-risk{
            background:#fff7ed;
            color:#c2410c;
        }
        .pasien-status-risk.is-pending{
            background:#fff7ed;
            color:#c2410c;
        }
        .pasien-status-risk.is-accepted{
            background:#dcfce7;
            color:#166534;
        }
        .pasien-status-risk.is-rejected{
            background:#fee2e2;
            color:#b91c1c;
        }
        .pasien-status-risk.is-completed{
            background:#e0e7ff;
            color:#3730a3;
        }
        .pasien-status .siria-reg-status{
            background:transparent!important;
            color:inherit!important;
            border:0!important;
            padding:0!important;
            font-size:12px!important;
            font-weight:900!important;
            line-height:1!important;
        }
        .pasien-job{
            margin-top:4px; width:max-content; height:27px; padding:0 9px; background:#fff0f7; border-radius:10px; display:flex; align-items:center; gap:5px;
            color:#5b6470; font-size:11px; font-weight:800;
        }
        .pasien-location{ margin-top:1px; display:flex; align-items:center; gap:7px; color:#4b5563; font-size:12px; font-weight:800; }
        .pasien-info{ margin-top:3px; display:flex; gap:7px; flex-wrap:wrap; }
        .pasien-pill{
            height:29px; padding:0 9px; border-radius:9px; background:#fff7fb; border:none; display:flex; align-items:center; gap:5px;
            font-size:11px; font-weight:900; color:#111827;
        }
        .pasien-pill-pregnancy{ background:#fff0f7; }
        .pasien-pill i,
        .pasien-location i,
        .pasien-job i{
            width:14px;
            text-align:center;
            line-height:1;
            color:#ff2b78;
            font-size:12px;
        }
        .pasien-summary{
            margin-top:5px;
            display:grid;
            grid-template-columns:65% 35%;
            gap:0;
            background:#fff;
            border-radius:10px;
            overflow:hidden;
            box-shadow:inset 0 0 0 1px #f1f5f9;
            width:100%;
        }
        .pasien-item-merged{
            display:flex;
            flex-direction:column;
            gap:0;
            padding:0;
        }
        .pasien-subitem{
            display:grid;
            grid-template-columns:auto minmax(0,1fr);
            align-items:flex-start;
            gap:9px;
            padding:7px 10px;
            min-width:0;
            width:100%;
        }
        .pasien-subitem > div:last-child{
            min-width:0;
            display:flex;
            flex-direction:column;
            align-items:flex-start;
        }
        .pasien-subitem + .pasien-subitem{
            border-top:0;
        }
        .pasien-summary-full,
        .pasien-buttons-full{
            grid-column:1 / -1;
        }
        .pasien-item{
            display:flex;
            align-items:flex-start;
            gap:9px;
            padding:7px 10px;
            background:#fff;
            border-right:1px solid #e5e7eb;
            min-width:0;
        }
        .pasien-item:not(.pasien-item-merged) > div:last-child{
            display:flex;
            flex-direction:column;
            justify-content:flex-start;
            min-width:0;
        }
        .pasien-item:last-child{ border-right:0; }
        .pasien-icon{
            width:34px;
            height:34px;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:16px;
            flex-shrink:0;
            align-self:flex-start;
            margin-top:1px;
        }
        .pasien-purple{ background:#f1e6ff; color:#7c3aed; }
        .pasien-orange{ background:#fff1e5; color:#ff7a00; }
        .pasien-blue{ background:#e8f6ff; color:#0ea5e9; }
        .pasien-item small{
            display:block;
            font-size:10px;
            color:#6b7280;
            font-weight:700;
            line-height:1.1;
        }
        .pasien-item b{
            display:block;
            margin-top:2px;
            font-size:12px;
            color:#111827;
            line-height:1.15;
        }
        .pasien-item-note{
            margin-top:-4px;
            padding-top:4px;
        }
        .pasien-buttons{ margin-top:6px; display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:7px; }
        .pasien-btn{
            height:36px;
            width:100%;
            border-radius:12px;
            border:none;
            background:#ffffff;
            font-size:12px;
            font-weight:900;
            letter-spacing:.01em;
            color:#374151;
            cursor:pointer;
            transition:all .2s ease;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            line-height:1;
        }
        .pasien-btn i{
            font-size:14px;
            width:16px;
            text-align:center;
            line-height:1;
        }
        .pasien-btn-primary{
            border:none;
            color:#fff;
            background:linear-gradient(135deg,#ff2b86,#f1006c);
            box-shadow:0 8px 18px rgba(241,0,108,.22);
        }
        .pasien-btn-outline{
            color:#374151;
            background:#ffffff;
            box-shadow:inset 0 0 0 1px #d1d5db;
        }
        .pasien-btn[data-reg-action="rejected"],
        .pasien-btn[data-reg-action="open-reject-modal"],
        .pasien-btn[data-reg-action="open-cancel-modal"]{
            color:#b45309;
            background:#fffbeb;
            box-shadow:inset 0 0 0 1px #fcd34d;
        }
        .pasien-btn[data-open-patient-detail]{
            color:#1d4ed8;
            background:#eff6ff;
            box-shadow:inset 0 0 0 1px #93c5fd;
        }
        .pasien-btn:disabled{
            opacity:.85;
            cursor:not-allowed;
            box-shadow:none;
        }
        .pasien-btn-primary:disabled{
            color:#ffffff;
            background:linear-gradient(135deg,#ff7bb6,#f34c92);
        }
        .pasien-btn[data-reg-action="rejected"]:disabled,
        .pasien-btn[data-reg-action="open-reject-modal"]:disabled,
        .pasien-btn[data-reg-action="open-cancel-modal"]:disabled{
            color:#b45309;
            background:#fef3c7;
        }
        .pasien-btn[data-open-patient-detail]:disabled,
        .pasien-btn.pasien-btn-outline[style*="pointer-events:none"]{
            color:#1d4ed8;
            background:#dbeafe;
        }
        .pasien-pink{ color:#ff2b78; }
        @media (max-width: 1024px) {
            .cb-card:hover,
            .cb-btn-primary:hover,
            .cb-btn-secondary:hover,
            .cb-chip:hover {
                transform: none;
                box-shadow: none;
                filter: none;
            }
            .cb-card,
            .cb-btn-primary,
            .cb-btn-secondary,
            .cb-chip {
                -webkit-tap-highlight-color: transparent;
            }
            .cb-card {
                grid-template-columns: 82px minmax(0, 1fr);
                padding: 10px;
                gap: 10px;
                border-radius: 16px;
                border-width: 1.5px;
            }
            .cb-photo-wrap {
                width: 82px;
            }
            .cb-photo {
                width: 82px;
                min-height: 118px;
                border-radius: 12px;
            }
            .cb-photo-badge {
                width: 30px;
                height: 30px;
                bottom: -7px;
            }
            .cb-photo-badge i { font-size: 12px; }
            .cb-body {
                gap: 8px;
                padding-right: 0;
            }
            .cb-top {
                grid-template-columns: 1fr;
                gap: 7px;
            }
            .cb-side {
                grid-template-columns: 1fr;
                gap: 7px;
            }
            .cb-status-pill {
                justify-self: start;
            }
            .cb-head { gap: 7px; }
            .cb-name { font-size: 15px; }
            .cb-verified { font-size: 18px; }
            .cb-meta-pill,
            .cb-address,
            .cb-service,
            .cb-status-pill,
            .cb-preg-title,
            .cb-preg-trimester,
            .cb-insight small,
            .cb-insight strong,
            .cb-foot,
            .cb-btn-primary,
            .cb-btn-secondary {
                font-size: 12px;
            }
            .cb-name-row { gap: 6px; }
            .cb-verified { font-size: 14px; }
            .cb-meta-pill {
                padding: 4px 8px;
                gap: 5px;
                border-radius: 10px;
            }
            .cb-meta-pill i,
            .cb-address i,
            .cb-service i { font-size: 11px; }
            .cb-address { gap: 5px; }
            .cb-services { gap: 6px; }
            .cb-service {
                padding: 4px 7px;
                border-radius: 10px;
            }
            .cb-status-pill {
                padding: 5px 8px;
                border-radius: 10px;
                gap: 5px;
            }
            .cb-preg-card {
                padding: 8px;
                border-radius: 12px;
                gap: 5px;
            }
            .cb-preg-head { gap: 5px; font-size: 12px; }
            .cb-preg-head i { font-size: 14px; }
            .cb-preg-age { font-size: 24px; }
            .cb-preg-trimester { padding: 4px 8px; }
            .cb-insight-row {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 6px;
                padding: 9px 0;
            }
            .cb-insight {
                grid-template-columns: 18px minmax(0, 1fr);
                border-right: 1px solid #ece5eb;
                padding-right: 4px;
            }
            .cb-insight:last-child { border-right: 0; }
            .cb-insight-icon {
                width: 18px;
                height: 18px;
                border-radius: 6px;
                font-size: 8px;
            }
            .cb-insight-text { gap: 2px; }
            .cb-insight small { font-size: 10px; }
            .cb-insight strong { font-size: 10px; }
            .cb-foot {
                gap: 8px;
                align-items: stretch;
                flex-wrap: wrap;
            }
            .cb-index-pill {
                padding: 5px 8px;
                border-radius: 10px;
                white-space: nowrap;
            }
            .cb-actions {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 6px;
                min-width: 0;
                width: 100%;
            }
            .cb-btn-primary,
            .cb-btn-secondary {
                min-height: 34px;
                border-radius: 10px;
                padding: 6px 8px;
                font-size: 11px;
            }
            .cb-btn-primary i,
            .cb-btn-secondary i { font-size: 11px; }
            .cb-detail-dialog { width: min(680px, 96vw); }
            .cb-detail-body { padding: 12px; max-height: calc(100vh - 6.6rem - env(safe-area-inset-bottom, 0px)); }
            .cb-detail-photo-wrap { width: 152px; height: 152px; margin: -56px auto 14px; }
            .cb-detail-photo { width: 100%; height: 100%; }
            .cb-detail-name { font-size: 18px; }
            .cb-detail-stat { min-width: 64px; }
            .cb-detail-stat strong { font-size: 14px; }
            .cb-detail-meta { display: flex; gap: 12px; }
            .cb-detail-info { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .cb-detail-dialog { width: min(360px, 96vw); }
            .cb-detail-info { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .siria-mobile-page-header {
            display: none;
        }
        .siria-anc-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            width: min(760px, 100%);
            margin: 0 auto;
            padding-left: 16px;
            padding-right: 16px;
        }
        .siria-anc-card {
            border-radius: 1.75rem;
            background: #fff;
            border: 1px solid rgba(226,232,240,.9);
            box-shadow: 0 10px 30px rgba(15,23,42,.06);
        }
        .siria-anc-toolbar { padding: 1.35rem; }
        .siria-anc-title { color: #0f172a; font-size: 1.05rem; font-weight: 900; }
        .siria-anc-subtitle { margin-top: .3rem; color: #64748b; font-size: .9rem; line-height: 1.65; }
        .siria-anc-service-panel.is-hidden {
            display: none;
        }
        .siria-anc-modal[hidden] {
            display: none;
        }
        .siria-anc-modal-open {
            overflow: hidden;
        }
        .siria-anc-modal .siria-anc-toolbar {
            padding: 0;
        }
        .siria-anc-modal .siria-anc-results {
            min-height: 0;
            overflow: hidden;
            padding-top: .68rem;
            border-top: 1px solid #eef2f7;
        }
        .siria-anc-modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
        }
        .siria-anc-modal-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.35rem;
            height: 2.35rem;
            flex: 0 0 2.35rem;
            border-radius: 999px;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #475569;
            font-size: 1.35rem;
            font-weight: 900;
            line-height: 1;
            cursor: pointer;
            transition: border-color .18s ease, color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .siria-anc-modal-close:hover {
            border-color: #ff1493;
            color: #ff1493;
            box-shadow: 0 12px 24px rgba(255,20,147,.12);
            transform: translateY(-1px);
        }
        .siria-anc-modal .siria-anc-title {
            font-size: 1rem;
        }
        .siria-anc-modal .siria-anc-subtitle {
            margin-top: .16rem;
            font-size: .82rem;
            line-height: 1.45;
        }
        .siria-anc-modal input::placeholder,
        .siria-anc-modal textarea::placeholder {
            font-weight: 500 !important;
        }
        .siria-anc-modal .siria-screening-pagination {
            margin-top: .5rem;
            gap: .55rem;
        }
        .siria-anc-modal .siria-screening-pagination-btn {
            min-height: 2.65rem;
            border-radius: .78rem;
            padding: .56rem .82rem;
            font-size: .83rem;
        }
        .siria-anc-visit-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: .28rem;
            padding: .2rem .55rem;
            border-radius: 999px;
            border: 1px solid #f7b6d7;
            background: #fff7fb;
            color: #be185d;
            font-size: .7rem;
            font-weight: 900;
            line-height: 1.2;
        }
        .siria-anc-modal .siria-screening-stepper[data-anc-stepper] {
            display: grid;
            grid-template-columns: 1.9rem minmax(0, 1fr) 1.9rem;
            align-items: center;
            width: 100%;
        }
        .siria-anc-modal .siria-screening-stepper[data-anc-stepper] [data-stepper-value] {
            width: 100%;
            max-width: none;
            min-width: 0;
            padding: 0;
            border: 0;
            background: transparent;
            text-align: center;
            font-size: .8rem;
            font-weight: 700;
            color: #334155;
            outline: none;
            -moz-appearance: textfield;
            appearance: textfield;
        }
        .siria-anc-modal .siria-screening-stepper[data-anc-stepper] [data-stepper-value]::-webkit-outer-spin-button,
        .siria-anc-modal .siria-screening-stepper[data-anc-stepper] [data-stepper-value]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .siria-anc-modal .anc-tt-row .siria-screening-stepper[data-anc-stepper] {
            grid-template-columns: 1.9rem minmax(0, 1fr) 1.9rem;
            width: 100%;
        }
        .siria-anc-modal .anc-tt-row [data-anc-immunization-tt-display] {
            width: 100%;
            min-width: 0;
            border: 0;
            background: transparent;
            text-align: center;
            font-size: .68rem;
            font-weight: 700;
            color: #334155;
            padding: 0 .18rem;
            line-height: 1.2;
            outline: none;
        }
        .siria-anc-modal .anc-rx-section {
            gap: .3rem;
        }
        .siria-anc-modal .anc-rx-head {
            display: grid;
            grid-template-columns: 1.3fr .8fr 1fr auto;
            gap: .38rem;
            align-items: center;
            margin-bottom: .12rem;
            color: #64748b;
            font-size: .78rem;
            font-weight: 800;
        }
        .siria-anc-modal .anc-rx-head .is-center {
            text-align: center;
        }
        .siria-anc-modal .anc-rx-list {
            display: grid;
            gap: .16rem;
        }
        .siria-anc-modal .anc-rx-row {
            display: grid;
            grid-template-columns: 1.3fr .8fr 1fr auto;
            gap: .38rem;
            align-items: center;
            padding-bottom: .22rem;
            border-bottom: 1px dashed #f3bfd8;
        }
        .siria-anc-modal .anc-rx-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
        .siria-anc-modal .anc-rx-row .siria-screening-input-wrap {
            min-height: 1.98rem;
            border-radius: .58rem;
        }
        .siria-anc-modal .anc-rx-row .siria-screening-input-wrap input,
        .siria-anc-modal .anc-rx-row .siria-screening-input-wrap select {
            padding: .42rem .62rem;
            font-size: .88rem;
            font-weight: 500 !important;
        }
        .siria-anc-modal .anc-rx-row [data-anc-rx-name],
        .siria-anc-modal .anc-rx-row [data-anc-rx-qty],
        .siria-anc-modal .anc-rx-row [data-anc-dose-label] {
            font-weight: 500 !important;
        }
        .siria-anc-modal .anc-rx-dose-wrap {
            position: relative;
            overflow: hidden;
            background: transparent;
            min-height: 2.24rem;
        }
        .siria-anc-modal .anc-dose-trigger {
            width: 100%;
            min-height: 1.98rem;
            border: 0;
            border-radius: .58rem;
            background: #fff4fa;
            color: #0f172a;
            padding: .4rem .58rem;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            font-size: .88rem;
            font-weight: 500;
            cursor: pointer;
        }
        .siria-anc-modal .anc-dose-trigger:disabled {
            opacity: .56;
            cursor: not-allowed;
        }
        .siria-anc-modal .anc-dose-trigger-label {
            display: inline-flex;
            align-items: center;
            gap: .42rem;
            min-width: 0;
        }
        .siria-anc-modal .anc-dose-trigger-label span:last-child {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .siria-anc-modal .anc-dose-dot {
            width: .44rem;
            height: .44rem;
            border-radius: 999px;
            background: #ec4899;
            flex-shrink: 0;
        }
        .siria-anc-modal .anc-dose-trigger i {
            font-size: .72rem;
            color: #475569;
        }
        .siria-anc-modal .anc-dose-overlay {
            position: fixed;
            inset: 0;
            z-index: 1400;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(15, 23, 42, .26);
        }
        .siria-anc-modal .anc-dose-overlay.is-open {
            display: flex;
        }
        .siria-anc-modal .anc-dose-popup {
            width: min(92vw, 360px);
            border-radius: .9rem;
            border: 1px solid #f3c2db;
            background: #fff;
            box-shadow: 0 18px 34px rgba(15, 23, 42, .2);
            padding: .58rem;
        }
        .siria-anc-modal .anc-dose-popup-title {
            margin: 0 0 .42rem;
            color: #334155;
            font-size: .9rem;
            font-weight: 500;
            line-height: 1.35;
            padding: .18rem .24rem;
            border-bottom: 1px solid #f6d3e4;
        }
        .siria-anc-modal .anc-dose-popup-list {
            display: grid;
            gap: .1rem;
        }
        .siria-anc-modal .anc-dose-option {
            width: 100%;
            border: 0;
            background: transparent;
            border-radius: .55rem;
            padding: .34rem .46rem;
            text-align: left;
            display: inline-flex;
            align-items: center;
            gap: .44rem;
            color: #334155;
            font-size: .93rem;
            font-weight: 500;
            cursor: pointer;
        }
        .siria-anc-modal .anc-dose-option:hover {
            background: #fdf2f8;
            color: #be185d;
        }
        .siria-anc-modal .anc-dose-option.is-active {
            background: #fce7f3;
            color: #be185d;
        }
        .siria-anc-modal .anc-rx-remove {
            width: 1.86rem;
            min-width: 1.86rem;
            height: 1.86rem;
            min-height: 1.86rem;
            padding: 0;
            border: 1px solid #f3bfd8;
            border-radius: .55rem;
            background: #fff7fb;
            color: #64748b;
            font-weight: 900;
            line-height: 1;
        }
        .siria-anc-modal .anc-rx-actions {
            margin-top: .2rem;
        }
        .siria-anc-modal .anc-rx-note {
            margin-top: .22rem;
        }
        .siria-anc-modal [data-anc-tab-panel="soap"] > .siria-screening-card {
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            padding: .7rem;
        }
        .siria-anc-modal [data-anc-tab-panel="soap"] {
            border: 0;
            background: transparent;
            box-shadow: none;
        }
        .siria-anc-modal [data-anc-tab-panel="catatan"] > .siria-screening-card {
            padding: .7rem;
        }
        .siria-anc-modal [data-anc-tab-panel="soap"] .cb-register-textarea,
        .siria-anc-modal [data-anc-tab-panel="soap"] .siria-screening-textarea {
            font-size: .8rem;
            line-height: 1.35;
            border: 1px solid #fbcfe8;
            border-radius: .82rem;
            background: #fff;
            box-shadow: none;
            padding: .78rem .82rem;
        }
        @media (max-width: 640px) {
            .siria-anc-modal .cb-register-symptoms {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .42rem;
            }
            .siria-anc-modal .anc-rx-head {
                display: none;
            }
            .siria-anc-modal .anc-rx-row {
                grid-template-columns: 74px minmax(0, 1fr) auto;
                gap: .24rem;
                align-items: start;
                padding-bottom: .18rem;
            }
            .siria-anc-modal .anc-rx-row > :nth-child(1) {
                grid-column: 1 / 3;
                grid-row: 1;
            }
            .siria-anc-modal .anc-rx-row > :nth-child(2) {
                grid-column: 1 / 2;
                grid-row: 2;
                min-width: 0;
            }
            .siria-anc-modal .anc-rx-row > :nth-child(3) {
                grid-column: 2 / 3;
                grid-row: 2;
            }
            .siria-anc-modal .anc-rx-row > :nth-child(4) {
                grid-column: 3 / 4;
                grid-row: 1;
                justify-self: end;
            }
            .siria-anc-modal .anc-rx-row > :nth-child(2) .siria-screening-input-wrap {
                width: 74px;
            }
            .siria-anc-modal .anc-rx-row > :nth-child(2) input[data-anc-rx-qty] {
                text-align: center;
            }
            .siria-anc-modal .anc-dose-trigger {
                min-height: 2.12rem;
                align-items: flex-start;
                padding-top: .34rem;
                padding-bottom: .34rem;
            }
            .siria-anc-modal .anc-dose-trigger-label {
                align-items: flex-start;
            }
            .siria-anc-modal .anc-dose-trigger-label span:last-child {
                white-space: normal;
                line-height: 1.15;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }
        }
        @media (max-width: 1024px) {
            .siria-screening-modal {
                left: 0;
                padding-left: clamp(.85rem, 2vw, 1.5rem);
            }
        }
        .siria-service-grid {
            display: grid;
            gap: .85rem;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        }
        .siria-service-list-card {
            border-radius: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
            padding: 0;
        }
        .siria-service-list-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .8rem;
            margin-bottom: .75rem;
        }
        .siria-service-list-title { font-size: 1rem; font-weight: 900; color: #0f172a; }
        .siria-reg-toolbar {
            margin-top: .65rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .8rem;
            flex-wrap: wrap;
        }
        .siria-reg-count {
            font-size: .84rem;
            font-weight: 800;
            color: #64748b;
        }
        .siria-reg-filters {
            display: inline-flex;
            gap: .48rem;
            padding: .22rem;
            border-radius: 999px;
            background: rgba(236, 72, 153, 0.08);
            border: 1px solid rgba(236, 72, 153, 0.2);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
        }
        .siria-reg-chip {
            border: 1px solid transparent;
            background: rgba(255, 255, 255, 0.72);
            color: #be185d;
            border-radius: 999px;
            padding: .42rem .82rem;
            font-size: .74rem;
            font-weight: 900;
            line-height: 1;
            cursor: pointer;
            transition: all .2s ease;
        }
        .siria-reg-chip.is-active {
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%);
            border-color: #e11d74;
            color: #fff;
            box-shadow: 0 7px 14px rgba(225, 29, 116, 0.28);
        }
        .siria-reg-search-panel {
            margin-top: .2rem;
        }
        .siria-reg-search-wrap {
            position: relative;
        }
        .siria-reg-search-icon {
            position: absolute;
            top: 50%;
            left: .74rem;
            transform: translateY(-50%);
            color: #9ca3af;
            pointer-events: none;
        }
        .siria-reg-search-input {
            width: 100%;
            height: 2.58rem;
            border: 1px solid #d8dee7;
            border-radius: .78rem;
            background: #fff;
            padding: 0 .88rem 0 2.08rem;
            font-size: .94rem;
            color: #64748b;
            outline: none;
        }
        .siria-reg-search-input:focus {
            border-color: #ec9fc4;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.14);
        }
        .siria-service-tabs { display: flex; flex-wrap: wrap; gap: .45rem; }
        .siria-service-tab {
            border: 1px solid #dbe1ea;
            color: #334155;
            background: #f8fafc;
            border-radius: 999px;
            padding: .32rem .72rem;
            font-size: .74rem;
            font-weight: 800;
            text-decoration: none;
        }
        .siria-service-tab.is-active {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
        }
        .siria-service-list-empty {
            border: 1px dashed #cbd5e1;
            border-radius: .9rem;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .42rem;
            color: #64748b;
            font-size: .88rem;
            text-align: center;
        }
        .siria-service-list-card.is-empty-state{
            min-height: calc(100vh - 260px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .siria-service-list-card.is-empty-state .siria-service-list-empty{
            width: min(560px, 100%);
        }
        .siria-service-list-empty i{
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff1f7;
            color: #ec4899;
            font-size: .9rem;
        }
        .siria-reg-card-list {
            display: grid;
            gap: .9rem;
        }
        .siria-reg-card {
            background: linear-gradient(180deg, #fff8fc 0%, #fff4fa 100%);
            border: 1px solid #f3c7dd;
            border-radius: 16px;
            display: grid;
            grid-template-columns: 90px minmax(0, 1fr);
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(219, 39, 119, 0.08);
        }
        .siria-reg-card-avatar {
            width: 90px;
            height: 100%;
            min-height: 154px;
            object-fit: cover;
            background: #fde7f3;
            display: block;
        }
        .siria-reg-card-body {
            min-width: 0;
            display: flex;
            flex-direction: column;
            padding: .7rem .85rem .62rem;
        }
        .siria-reg-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: .6rem;
        }
        .siria-reg-card-name {
            margin: 0;
            color: #e11d74;
            font-size: 1.22rem;
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -.02em;
        }
        .siria-reg-card-rm {
            margin-top: .3rem;
            color: #64748b;
            font-size: .8rem;
            font-weight: 800;
        }
        .siria-reg-card-address {
            margin-top: .34rem;
            color: #566a86;
            font-size: .85rem;
            line-height: 1.45;
        }
        .siria-reg-card-meta {
            margin-top: .56rem;
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
            align-items: center;
        }
        .siria-reg-card-pill {
            border: 1px solid #f3bfd9;
            background: #fff;
            color: #c21869;
            border-radius: 999px;
            padding: .16rem .5rem;
            font-size: .67rem;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap;
        }
        .siria-reg-card-pill.is-date {
            border-color: #e8d7e2;
            color: #64748b;
        }
        .siria-reg-card-foot {
            margin-top: .62rem;
            border-top: 1px solid #efc3d8;
            padding-top: .6rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .7rem;
            flex-wrap: wrap;
        }
        .siria-reg-status { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; font-weight: 900; }
        .siria-reg-status:not(.cb-status-pill) { padding: .26rem .62rem; font-size: .72rem; }
        .siria-reg-status.is-pending { background: #ffedd5; color: #c2410c; }
        .siria-reg-status.is-accepted { background: #dcfce7; color: #166534; }
        .siria-reg-status.is-rejected { background: #fee2e2; color: #b91c1c; }
        .siria-reg-status.is-completed { background: #e0e7ff; color: #3730a3; }
        .siria-reg-actions { display: flex; gap: .35rem; flex-wrap: wrap; align-items: center; justify-content: flex-end; }
        .siria-reg-btn {
            border: 1px solid #f19bc3;
            border-radius: 999px;
            background: #fff;
            color: #db2777;
            padding: .35rem .78rem;
            font-size: .73rem;
            font-weight: 900;
            cursor: pointer;
        }
        .siria-reg-btn.is-accept {
            border-color: #e11d74;
            color: #fff;
            background: linear-gradient(135deg, #ff2f92 0%, #e11d74 100%);
            box-shadow: 0 6px 14px rgba(225, 29, 116, 0.25);
        }
        .siria-reg-btn.is-reject { border-color: #f3bfd9; color: #be185d; background: #fff; }
        .siria-reg-btn[disabled] { opacity: .55; cursor: wait; }
        .siria-accepted-modal {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, .36);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            padding: 1rem;
        }
        .siria-accepted-modal[hidden] { display: none !important; }
        .siria-accepted-modal.is-open { display: flex; }
        .siria-schedule-dialog {
            position: relative;
            width: min(520px, 100%);
            border-radius: 1rem;
            border: 1px solid #f6c7df;
            background: linear-gradient(180deg,#ffffff 0%, #fff9fd 100%);
            box-shadow: 0 22px 60px rgba(17, 24, 39, .24), 0 1px 0 rgba(255,255,255,.8) inset;
            padding: .82rem;
        }
        .siria-schedule-close {
            position: absolute;
            top: .7rem;
            right: .7rem;
            width: 32px;
            height: 32px;
            border: 1px solid #f7bfdc;
            border-radius: 999px;
            background: linear-gradient(180deg, #fff 0%, #fff6fb 100%);
            color: #be185d;
            font-size: 1rem;
            font-weight: 900;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .18s ease;
        }
        .siria-schedule-close:hover {
            border-color: #ec4899;
            color: #9d174d;
            box-shadow: 0 8px 18px rgba(236,72,153,.2);
            transform: translateY(-1px);
        }
        .siria-schedule-title {
            margin: 0;
            font-size: 14px;
            line-height: 1.1;
            letter-spacing: -0.01em;
            color: #0f172a;
            font-weight: 800;
        }
        .siria-schedule-subtitle {
            margin: 4px 0 0;
            color: #475569;
            font-size: 12px;
            line-height: 1.35;
            font-weight: 500;
        }
        .siria-accept-page-topbar {
            display: none;
        }
        .siria-schedule-patient {
            margin-top: .62rem;
            border: 1px solid #f5c6de;
            border-radius: .92rem;
            background: linear-gradient(180deg, #fff 0%, #fff7fc 100%);
            padding: .58rem .66rem;
            display: grid;
            gap: .45rem;
        }
        .siria-schedule-patient.is-visit-modern {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: .72rem;
            align-items: stretch;
            border: 1px solid #f4d8e8;
            border-radius: 16px;
            background:
                radial-gradient(120% 90% at 95% 0%, rgba(236,72,153,.16) 0%, rgba(236,72,153,0) 46%),
                linear-gradient(135deg, #fff8fc 0%, #ffffff 60%, #fff3f9 100%);
            box-shadow: 0 10px 22px rgba(225, 29, 116, 0.08);
            position: relative;
            overflow: hidden;
            padding: 10px 12px;
        }
        .siria-schedule-patient.is-visit-modern::after {
            content: "";
            position: absolute;
            top: .72rem;
            bottom: .72rem;
            left: 50%;
            width: 1px;
            background: linear-gradient(180deg, rgba(244, 114, 182, 0) 0%, rgba(244, 114, 182, .42) 20%, rgba(244, 114, 182, .42) 80%, rgba(244, 114, 182, 0) 100%);
            transform: translateX(-.5px);
        }
        .siria-schedule-pane {
            border: 0;
            border-radius: 0;
            background: transparent;
            padding: .16rem .2rem;
            min-width: 0;
            position: relative;
            z-index: 1;
        }
        .siria-schedule-pane-title {
            margin: 0 0 .3rem;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            letter-spacing: .02em;
            text-transform: uppercase;
        }
        .siria-schedule-pick-grid {
            display: grid;
            gap: .28rem;
        }
        .siria-schedule-pick-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: .4rem;
            border-bottom: 1px dashed #f4d6e6;
            padding-bottom: .2rem;
        }
        .siria-schedule-pick-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
        .siria-schedule-pick-label {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            flex: 0 0 auto;
        }
        .siria-schedule-pick-value {
            font-size: 12px;
            font-weight: 900;
            color: #111827;
            text-align: right;
            line-height: 1.15;
        }
        .siria-schedule-picked {
            margin-top: .1rem;
            border: 1px dashed #f2b8d6;
            border-radius: .68rem;
            padding: .38rem .5rem;
            background: #fff4fb;
            color: #9d174d;
            font-size: .74rem;
            font-weight: 800;
            line-height: 1.3;
        }
        .siria-schedule-picked b { color: #be185d; }
        .siria-schedule-picked {
            margin-top: .32rem;
            border: 1px dashed #f2b8d6;
            border-radius: .68rem;
            padding: .4rem .52rem;
            background: #fff4fb;
            color: #9d174d;
            font-size: .74rem;
            font-weight: 800;
            line-height: 1.3;
        }
        .siria-schedule-picked b { color: #be185d; }
        .siria-schedule-date-field {
            margin-top: .52rem;
        }
        .siria-schedule-date-field label {
            display: block;
            font-size: .76rem;
            font-weight: 800;
            color: #475569;
            margin-bottom: .28rem;
        }
        .siria-schedule-date-field input {
            width: 100%;
            height: 38px;
            border-radius: .68rem;
            border: 1px solid #fbcfe8;
            background: #fff8fb;
            color: #1f2937;
            font-weight: 700;
            padding: 0 .68rem;
            outline: none;
        }
        .siria-schedule-date-field input:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, .16);
        }
        .siria-schedule-note-field{
            margin-top:.55rem;
            display:grid;
            gap:.24rem;
        }
        .siria-schedule-note-field label{
            font-size:.76rem;
            font-weight:800;
            color:#475569;
            display:inline-flex;
            align-items:center;
            gap:.36rem;
        }
        .siria-schedule-note-field label i{
            color:#ec4899;
            font-size:.78rem;
        }
        .siria-schedule-note-field textarea{
            width:100%;
            min-height:56px;
            resize:vertical;
            border:1px solid #f2c5dc;
            border-radius:.72rem;
            background:#fff9fd;
            padding:.5rem .62rem;
            color:#111827;
            font:inherit;
            font-size:.8rem;
            font-weight:600;
            line-height:1.35;
            outline:none;
        }
        .siria-schedule-note-field textarea::placeholder{
            color:#94a3b8;
            font-weight:400;
            opacity:.78;
        }
        .siria-schedule-note-field textarea:focus{
            border-color:#ec4899;
            box-shadow:0 0 0 3px rgba(236,72,153,.14);
            background:#fff;
        }
        .siria-schedule-patient-head {
            display: flex;
            align-items: center;
            gap: .58rem;
            min-width: 0;
        }
        .siria-schedule-patient-avatar {
            width: 58px;
            height: 58px;
            border-radius: 999px;
            border: 2px solid #f0c7dc;
            background: #fff;
            object-fit: cover;
            flex: 0 0 58px;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
        }
        .siria-schedule-patient-name {
            margin: 0;
            font-size: 15px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.05;
            letter-spacing: -0.01em;
        }
        .siria-schedule-patient-inline-meta {
            margin: 2px 0 0;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            line-height: 1.1;
        }
        .siria-schedule-patient-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .42rem;
        }
        .siria-schedule-patient-item {
            border: 1px solid #f0d9e6;
            border-radius: .72rem;
            background: #fff;
            padding: .45rem .5rem;
            min-width: 0;
        }
        .siria-schedule-patient-item small {
            display: block;
            font-size: .68rem;
            line-height: 1.1;
            color: #64748b;
            font-weight: 800;
        }
        .siria-schedule-patient-item b {
            display: block;
            margin-top: .18rem;
            font-size: .82rem;
            line-height: 1.25;
            color: #111827;
            font-weight: 900;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .siria-schedule-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .7rem; margin-top: .95rem; }
        .siria-schedule-field label { display: block; font-size: .78rem; font-weight: 800; color: #475569; margin-bottom: .35rem; }
        .siria-schedule-field input {
            width: 100%;
            height: 42px;
            border-radius: .75rem;
            border: 1px solid #fbcfe8;
            background: #fff8fb;
            color: #1f2937;
            font-weight: 700;
            padding: 0 .72rem;
            outline: none;
        }
        .siria-schedule-field input:focus { border-color: #ec4899; box-shadow: 0 0 0 3px rgba(236, 72, 153, .16); }
        .siria-schedule-actions { margin-top: .72rem; display: flex; justify-content: flex-end; gap: .55rem; }
        .siria-schedule-btn { height: 40px; border-radius: .75rem; border: 0; font-size: .84rem; font-weight: 900; padding: 0 .9rem; cursor: pointer; }
        .siria-schedule-btn.is-soft { background: linear-gradient(180deg,#ffffff 0%, #f5f7fb 100%); color: #475569; box-shadow: inset 0 0 0 1px #d9e1ec; }
        .siria-schedule-btn.is-primary { color: #fff; background: linear-gradient(135deg,#ff2f92 0%, #e11d74 58%, #c60f67 100%); box-shadow: 0 10px 20px rgba(225, 29, 116, .32); }
        .siria-reject-field{
            margin-top:.8rem;
            display:grid;
            gap:.35rem;
        }
        .siria-reject-field label{
            font-size:.8rem;
            font-weight:800;
            color:#475569;
        }
        .siria-reject-field textarea{
            width:100%;
            min-height:110px;
            resize:vertical;
            border:1px solid #f2c5dc;
            border-radius:.78rem;
            background:#fff9fd;
            padding:.65rem .72rem;
            color:#111827;
            font:inherit;
            font-size:.84rem;
            font-weight:600;
            line-height:1.45;
            outline:none;
        }
        .siria-reject-field textarea:focus{
            border-color:#ec4899;
            box-shadow:0 0 0 3px rgba(236,72,153,.14);
            background:#fff;
        }
        .siria-picker-title{
            margin-top:.9rem;
            display:flex;
            align-items:center;
            gap:.42rem;
            font-weight:900;
            color:#0f172a;
            font-size:.9rem;
        }
        .siria-picker-title i{ color:#ec4899; font-size:.82rem; }
        .siria-day-grid{
            margin-top:.55rem;
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:.55rem;
        }
        .siria-picker-card{
            border:1px solid #efc6dc;
            background:linear-gradient(180deg,#fff 0%, #fffafd 100%);
            border-radius:.82rem;
            padding:.7rem .76rem;
            text-align:left;
            cursor:pointer;
            transition:all .2s ease;
        }
        .siria-picker-card.is-active{
            border-color:#ec4899;
            box-shadow:0 10px 18px rgba(236,72,153,.14), 0 0 0 2px rgba(236,72,153,.1);
            background:#fff7fc;
        }
        .siria-picker-card:hover{
            border-color:#ec9ec7;
            transform:translateY(-1px);
        }
        .siria-picker-card-title{ display:block; font-size:.98rem; font-weight:900; color:#0f172a; line-height:1.1; }
        .siria-picker-card-sub{ display:block; margin-top:.15rem; font-size:.76rem; font-weight:700; color:#64748b; line-height:1.2; }
        .siria-time-panel{
            margin-top:.55rem;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .siria-time-wheel-wrap{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:.45rem;
        }
        .siria-time-wheel{
            width:72px;
            padding:.35rem;
            border-radius:.9rem;
            background:linear-gradient(180deg,#ffffff 0%, #f8fbff 100%);
            box-shadow:0 10px 24px rgba(15,23,42,.09), 0 2px 8px rgba(15,23,42,.05);
            text-align:center;
            touch-action: pan-y;
            user-select: none;
        }
        .siria-time-step{
            width:100%;
            height:28px;
            border-radius:.55rem;
            border:1px solid #d9e2f0;
            background:#f8fbff;
            color:#334155;
            font-size:.84rem;
            font-weight:900;
            cursor:pointer;
            transition:all .18s ease;
        }
        .siria-time-step:hover{
            border-color:#ec4899;
            color:#be185d;
            box-shadow:0 8px 14px rgba(236,72,153,.18);
        }
        .siria-time-value{
            margin:.25rem 0;
            height:52px;
            border-radius:.65rem;
            border:1px solid #dbe3f0;
            background:linear-gradient(180deg,#ffffff 0%, #f3f8ff 100%);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:2rem;
            font-weight:900;
            color:#0f172a;
            letter-spacing:.02em;
            line-height:1;
            box-shadow:0 12px 22px rgba(15,23,42,.12), inset 0 1px 0 rgba(255,255,255,.95);
        }
        .siria-time-colon{
            font-size:2rem;
            font-weight:900;
            color:#475569;
            margin-top:12px;
        }
        .siria-accepted-dialog {
            width: min(1100px, 100%);
            max-height: calc(100dvh - 2rem);
            overflow: auto;
            border-radius: 1.15rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            box-shadow: 0 20px 44px rgba(15, 23, 42, .22);
            padding: 1rem;
        }
        .siria-accepted-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .8rem;
            margin-bottom: .75rem;
        }
        .siria-accepted-title {
            font-size: 1rem;
            font-weight: 900;
            color: #0f172a;
        }
        .siria-accepted-subtitle {
            margin-top: .2rem;
            color: #64748b;
            font-size: .82rem;
            font-weight: 700;
        }
        .siria-accepted-close {
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #334155;
            border-radius: .65rem;
            padding: .38rem .62rem;
            font-size: .74rem;
            font-weight: 800;
            cursor: pointer;
        }
        .siria-path-modal .siria-accepted-dialog {
            width: min(620px, 100%);
            max-height: calc(100dvh - 120px);
            margin: 0;
            border: 1px solid #f4b9d7;
            border-radius: 1.15rem;
            background: linear-gradient(180deg, #fff 0%, #fff7fc 100%);
            box-shadow: 0 28px 60px rgba(225, 29, 116, .22);
            position: relative;
            z-index: 1;
            pointer-events: auto;
            isolation: isolate;
            padding: 1rem;
            overflow: auto;
        }
        .siria-path-modal {
            z-index: 9999;
            pointer-events: auto;
            position: fixed;
            inset: 0 0 calc(74px + env(safe-area-inset-bottom, 0px)) 0;
            padding: 1rem;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, .56);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        body.siria-force-path-open [data-screening-path-modal] {
            display: flex !important;
            visibility: visible !important;
            opacity: 1 !important;
            pointer-events: auto !important;
        }
        body.siria-force-path-open [data-screening-path-modal][hidden] {
            display: flex !important;
        }
        .siria-path-backdrop {
            position: absolute;
            inset: 0;
            z-index: 0;
            border: 0;
            margin: 0;
            padding: 0;
            background: transparent;
            cursor: default;
        }
        .siria-path-modal .siria-screening-content,
        .siria-path-modal .siria-path-options {
            position: relative;
            z-index: 2;
            pointer-events: auto;
        }
        .cb-detail-modal[aria-hidden="true"] { display: none !important; }
        .siria-path-modal .siria-accepted-head {
            margin-bottom: .95rem;
            padding-bottom: .8rem;
            border-bottom: 1px solid #f8d6e8;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: start;
            gap: .55rem;
        }
        .siria-path-modal .siria-accepted-head > div {
            min-width: 0;
            padding-right: 0;
        }
        .siria-path-modal .siria-accepted-close {
            border-color: #f4b9d7;
            color: #be185d;
            background: #fff;
        }
        .siria-path-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            border: 1px solid #f4b9d7;
            background: #fff;
            color: #be185d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
        }
        .siria-path-modal-close:hover {
            background: #fff1f7;
        }
        .siria-screening-modal .siria-accepted-head {
            margin-bottom: .95rem;
            padding-bottom: .8rem;
            border-bottom: 1px solid #f8d6e8;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: start;
            gap: .55rem;
        }
        .siria-screening-modal .siria-accepted-head > div {
            min-width: 0;
            padding-right: 0;
        }
        .siria-path-modal .siria-screening-card {
            border: 0;
            background: transparent;
            box-shadow: none;
            padding: 0;
        }
        .siria-path-pregnancy-card {
            border: 1px solid #f2c5dc;
            border-radius: .92rem;
            background: linear-gradient(180deg, #ffffff 0%, #fff9fd 100%);
            padding: .58rem .66rem;
            margin-bottom: .72rem;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
        }
        .siria-path-patient-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #f4d5e5;
            border-radius: .92rem;
            background: linear-gradient(180deg, #fff 0%, #fff7fc 100%);
            padding: .62rem;
            margin-bottom: .58rem;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: .72rem;
            align-items: start;
        }
        .siria-path-patient-card::after {
            content: "";
            position: absolute;
            right: -18px;
            top: 8px;
            width: 86px;
            height: 86px;
            border-radius: 999px;
            background: radial-gradient(circle at 30% 30%, rgba(236,72,153,.16), rgba(236,72,153,.06));
            pointer-events: none;
        }
        .siria-path-patient-kicker {
            margin: 0;
            font-size: .72rem;
            font-weight: 800;
            color: #64748b;
            line-height: 1.1;
        }
        .siria-path-patient-left,
        .siria-path-patient-right {
            min-width: 0;
            position: relative;
            z-index: 1;
        }
        .siria-path-patient-right {
            border-left: 1px dashed #f3bfd9;
            padding-left: .62rem;
        }
        .siria-path-patient-pregnancy {
            margin-top: 0;
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            gap: .55rem;
            flex-wrap: wrap;
        }
        .siria-path-patient-pregnancy-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            min-height: 28px;
            padding: 0 .62rem;
            border: 1px solid #f3bfd9;
            border-radius: 999px;
            background: #fff4fb;
            color: #9d174d;
            font-size: .74rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .siria-path-patient-pregnancy-chip i {
            color: #ec4899;
            font-size: .72rem;
        }
        .siria-path-patient-hpl {
            font-size: .74rem;
            font-weight: 700;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: .32rem;
        }
        .siria-path-patient-hpl i {
            color: #64748b;
            font-size: .72rem;
        }
        .siria-path-patient-cta {
            border: 0;
            border-radius: 999px;
            height: 30px;
            padding: 0 .74rem;
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%);
            color: #fff;
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .01em;
            cursor: pointer;
            box-shadow: 0 8px 16px rgba(225, 29, 116, .26);
            display: none;
            align-items: center;
            gap: .26rem;
            margin-top: .12rem;
            width: max-content;
        }
        .siria-path-patient-cta.is-visible { display: inline-flex; }
        .siria-path-patient-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
            margin-top: .12rem;
            justify-content: flex-end;
        }
        .siria-path-pregnancy-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
        }
        .siria-path-pregnancy-title {
            margin: 0;
            font-size: .94rem;
            font-weight: 900;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            gap: .36rem;
        }
        .siria-path-pregnancy-title i {
            color: #ec4899;
            font-size: .78rem;
        }
        .siria-path-pregnancy-stats {
            margin-top: .28rem;
            display: flex;
            align-items: baseline;
            gap: .42rem;
            color: #0f172a;
        }
        .siria-path-pregnancy-week {
            font-size: 2rem;
            font-weight: 900;
            color: #ec4899;
            line-height: 1;
            letter-spacing: -.02em;
        }
        .siria-path-pregnancy-meta {
            font-size: 1rem;
            font-weight: 800;
            color: #1f2937;
        }
        .siria-path-pregnancy-hpl {
            margin-top: .4rem;
            font-size: .86rem;
            font-weight: 700;
            color: #334155;
            display: inline-flex;
            align-items: center;
            gap: .36rem;
        }
        .siria-path-pregnancy-hpl i {
            color: #6b7280;
            font-size: .82rem;
        }
        .siria-path-screening-cta {
            border: 0;
            border-radius: 999px;
            height: 34px;
            padding: 0 .84rem;
            background: linear-gradient(135deg, #f43f95 0%, #e11d74 100%);
            color: #fff;
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: .01em;
            cursor: pointer;
            box-shadow: 0 8px 16px rgba(225, 29, 116, .28);
            display: none;
            align-items: center;
            gap: .3rem;
        }
        .siria-path-screening-cta.is-visible { display: inline-flex; }
        .siria-path-screening-note {
            margin-top: .5rem;
            border: 1px dashed #f3bfd9;
            border-radius: 10px;
            padding: .45rem .56rem;
            font-size: .78rem;
            font-weight: 700;
            color: #9d174d;
            background: #fff1f7;
            display: none;
        }
        .siria-path-screening-note.is-visible { display: block; }
        .siria-path-options {
            display: grid;
            gap: .75rem;
        }
        .siria-path-option {
            border: 0;
            background: #fff;
            border-radius: 1rem;
            width: 100%;
            padding: .95rem 1rem;
            text-align: left;
            cursor: pointer;
            pointer-events: auto;
            touch-action: manipulation;
            -webkit-user-select: none;
            user-select: none;
            transition: all .2s ease;
        }
        .siria-path-option:hover,
        .siria-path-option:focus-visible {
            box-shadow: 0 12px 28px rgba(244,63,149,.16);
            transform: translateY(-1px);
            outline: none;
        }
        .siria-path-option.is-primary {
            background: linear-gradient(135deg, #ffe8f4 0%, #ffeef8 100%);
        }
        .siria-path-option-head {
            display: flex;
            align-items: center;
            gap: .72rem;
            margin-bottom: .25rem;
        }
        .siria-path-option-icon {
            width: 2rem;
            height: 2rem;
            border-radius: .72rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .92rem;
            color: #fff;
            background: linear-gradient(135deg, #f43f95, #e11d74);
            box-shadow: 0 8px 18px rgba(225,29,116,.3);
        }
        .siria-path-option.is-secondary .siria-path-option-icon {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            box-shadow: 0 8px 18px rgba(14,165,233,.26);
        }
        .siria-path-option-title {
            color: #111827;
            font-size: 1.05rem;
            font-weight: 900;
            letter-spacing: -.01em;
        }
        .siria-path-option-desc {
            margin: 0;
            color: #64748b;
            font-size: .84rem;
            line-height: 1.45;
            font-weight: 700;
        }
        .siria-path-services-card {
            margin-top: .7rem;
            border: 1px solid #f2d4e4;
            border-radius: 1rem;
            background: #fff;
            padding: .85rem;
        }
        .siria-path-services-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            margin-bottom: .68rem;
        }
        .siria-path-services-title {
            margin: 0;
            color: #0f172a;
            font-size: .95rem;
            font-weight: 900;
        }
        .siria-path-services-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .6rem;
        }
        .siria-path-service-item {
            position: relative;
            overflow: hidden;
            border: 1px solid #f5d6e7;
            background: linear-gradient(180deg, #ffffff 0%, #fff6fb 100%);
            border-radius: .92rem;
            padding: .58rem .34rem .5rem;
            display: grid;
            justify-items: center;
            gap: .42rem;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 10px 18px rgba(225, 29, 116, .08);
        }
        .siria-path-service-top { display: contents; }
        .siria-path-service-code {
            display: none;
        }
        .siria-path-service-chip { display: none; }
        .siria-path-service-label {
            color: #475569;
            font-size: .73rem;
            font-weight: 800;
            line-height: 1.28;
        }
        .siria-path-service-icon {
            width: 2.85rem;
            height: 2.85rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #e11d74;
            font-size: 1.42rem;
            line-height: 1;
            border: 1px solid #f7b8d8;
            background: linear-gradient(145deg, #ffffff 0%, #ffe8f5 100%);
            box-shadow: 0 12px 20px rgba(225, 29, 116, .24), inset 0 1px 0 rgba(255,255,255,.9);
        }
        .siria-path-service-item.is-coming-soon {
            border-color: #d7dbe2;
            background: linear-gradient(180deg, #fbfcfd 0%, #f3f5f7 100%);
            box-shadow: 0 8px 14px rgba(71, 85, 105, .1);
            cursor: not-allowed;
        }
        .siria-path-service-item.is-coming-soon .siria-path-service-icon {
            color: #6b7280;
            border-color: #d1d5db;
            background: linear-gradient(145deg, #ffffff 0%, #eef2f7 100%);
            box-shadow: 0 10px 16px rgba(100, 116, 139, .18), inset 0 1px 0 rgba(255,255,255,.95);
        }
        .siria-path-service-item.is-coming-soon .siria-path-service-label {
            color: #6b7280;
        }
        .siria-path-service-ribbon {
            position: absolute;
            top: .55rem;
            left: -1.35rem;
            transform: rotate(-28deg);
            background: #9ca3af;
            color: #ec4899;
            font-size: .52rem;
            font-weight: 900;
            letter-spacing: .06em;
            padding: .14rem 1.45rem;
            text-transform: uppercase;
            box-shadow: 0 3px 8px rgba(71, 85, 105, .26);
            pointer-events: none;
        }
        .siria-path-last-result {
            margin-bottom: .75rem;
            border: 1px solid #f8cfe2;
            border-radius: .92rem;
            background: #fff;
            padding: .75rem .86rem;
        }
        .siria-path-last-result[hidden] {
            display: none;
        }
        .siria-path-last-result-title {
            margin: 0;
            color: #475569;
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .siria-path-last-result-row {
            margin-top: .42rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            flex-wrap: wrap;
        }
        .siria-path-last-result-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 900;
            line-height: 1;
            padding: .33rem .58rem;
            text-transform: uppercase;
            letter-spacing: .02em;
            background: #f1f5f9;
            color: #475569;
        }
        .siria-path-last-result-pill.is-high {
            background: #fee2e2;
            color: #b91c1c;
        }
        .siria-path-last-result-pill.is-medium {
            background: #fef3c7;
            color: #92400e;
        }
        .siria-path-last-result-pill.is-low {
            background: #dcfce7;
            color: #166534;
        }
        .siria-path-last-result-date {
            color: #64748b;
            font-size: .74rem;
            font-weight: 700;
        }
        .siria-path-last-result-note {
            margin: .42rem 0 0;
            color: #334155;
            font-size: .78rem;
            font-weight: 700;
            line-height: 1.45;
        }
        .siria-path-pregnancy-list-wrap {
            margin-bottom: .75rem;
            padding: .82rem;
            border-radius: 16px;
            border: 1px solid #f1cfe1;
            background: linear-gradient(180deg, #fff 0%, #fffafd 100%);
        }
        .siria-path-pregnancy-list-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            margin-bottom: .5rem;
        }
        .siria-path-pregnancy-list-title {
            margin: 0;
            font-size: .95rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -.01em;
        }
        .siria-path-pregnancy-list-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: .16rem .5rem;
            font-size: .7rem;
            font-weight: 800;
            color: #be185d;
            border: 1px solid #f9a8d4;
            background: #fff;
        }
        .siria-path-pregnancy-list { display: grid; gap: .5rem; }
        .siria-path-pregnancy-item {
            border: 1px solid #efd3e2;
            border-radius: 14px;
            background: #fff;
            padding: .78rem;
            box-shadow: none;
        }
        .siria-path-pregnancy-body {
            display: grid;
            gap: .48rem;
        }
        .siria-path-pregnancy-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .42rem;
        }
        .siria-path-pregnancy-topline-left {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            flex-wrap: wrap;
        }
        .siria-path-pregnancy-gpa {
            margin: 0;
            font-size: .8rem;
            font-weight: 900;
            color: #0f172a;
        }
        .siria-path-pregnancy-hero {
            display: flex;
            align-items: baseline;
            gap: .22rem;
            color: #0f172a;
            font-weight: 900;
        }
        .siria-path-pregnancy-hero .num {
            color: #ec4899;
            font-size: 2rem;
            line-height: 1;
            letter-spacing: -.02em;
        }
        .siria-path-pregnancy-hero .unit {
            font-size: .95rem;
            margin-right: .28rem;
        }
        .siria-path-trimester-pill {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: .18rem .55rem;
            font-size: .7rem;
            font-weight: 800;
            color: #db2777;
            background: #ffe4f1;
            border: 1px solid #fbcfe8;
            width: fit-content;
        }
        .siria-path-pregnancy-status {
            margin: 0;
            font-size: .68rem;
            font-weight: 800;
            color: #be185d;
            background: #ffe4f1;
            border-radius: 999px;
            padding: .13rem .42rem;
            border: 1px solid #fbcfe8;
        }
        .siria-path-pregnancy-meta-line {
            margin: .12rem 0 0;
            font-size: .72rem;
            font-weight: 700;
            color: #475569;
        }
        .siria-path-pregnancy-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .55rem;
            padding: .1rem 0 .08rem;
        }
        .siria-path-pregnancy-kv {
            border: 0;
            border-radius: 0;
            background: transparent;
            padding: .15rem 0;
            display: flex;
            align-items: center;
            gap: .38rem;
        }
        .siria-path-pregnancy-kv i {
            color: #ec4899;
            width: 14px;
            text-align: center;
            font-size: .78rem;
        }
        .siria-path-pregnancy-kv small {
            display: block;
            color: #64748b;
            font-size: .64rem;
            font-weight: 800;
            margin-bottom: .04rem;
            text-transform: uppercase;
            letter-spacing: .02em;
        }
        .siria-path-pregnancy-kv b {
            color: #0f172a;
            font-size: .82rem;
            font-weight: 900;
        }
        .siria-path-progress {
            margin-top: .15rem;
            border-top: 1px dashed #f3d7e4;
            padding-top: .55rem;
        }
        .siria-path-progress-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .4rem;
            margin-bottom: .28rem;
            font-size: .72rem;
            color: #475569;
            font-weight: 800;
        }
        .siria-path-progress-track {
            width: 100%;
            height: 8px;
            border-radius: 999px;
            background: #f4e1ec;
            overflow: hidden;
        }
        .siria-path-progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #f472b6, #ec4899);
        }
        .siria-path-history-btn {
            border: 1px solid #efc5dc;
            background: #fff;
            color: #be185d;
            border-radius: 999px;
            padding: .42rem .78rem;
            font-size: .72rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            cursor: pointer;
            margin-left: auto;
            transition: all .18s ease;
        }
        .siria-path-pregnancy-actions {
            margin-top: -.5rem;
            display: flex;
            justify-content: flex-end;
        }
        .siria-path-history-btn:hover {
            background: #fff5fa;
            border-color: #eaa6cb;
        }
        .siria-path-pregnancy-empty {
            margin: 0;
            font-size: .76rem;
            font-weight: 700;
            color: #64748b;
            border: 1px dashed #f4bfdc;
            border-radius: 10px;
            background: #fff;
            padding: .5rem;
            text-align: center;
        }
        .siria-service-card {
            position: relative;
            display: flex;
            min-height: 9.6rem;
            flex-direction: column;
            justify-content: flex-start;
            gap: .75rem;
            width: 100%;
            border-radius: 1.35rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            padding: 1.4rem 1.35rem 1.25rem;
            color: #0f172a;
            font: inherit;
            text-align: left;
            text-decoration: none;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15,23,42,.05);
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }
        .siria-service-card:hover {
            transform: translateY(-4px);
            border-color: #ff1493;
            box-shadow: 0 18px 36px rgba(255,20,147,.12);
        }
        .siria-service-card.is-ready {
            cursor: pointer;
            background: linear-gradient(135deg, #fff, #fff7fb);
        }
        .siria-service-card.is-coming {
            cursor: default;
        }
        .siria-service-card-head {
            position: static;
            z-index: 1;
            display: block;
            min-height: 6.4rem;
            padding-right: 5.7rem;
        }
        .siria-service-icon {
            position: absolute;
            right: .65rem;
            bottom: .45rem;
            z-index: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.8rem;
            height: 4.8rem;
            color: rgba(255,20,147,.5);
        }
        .siria-service-icon i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.8rem;
            height: 4.8rem;
            opacity: .78;
            color: currentColor;
            font-size: 4.1rem;
            line-height: 1;
        }
        .siria-service-card.is-ready .siria-service-icon {
            color: rgba(255,20,147,.9);
        }
        .siria-service-card.is-ready .siria-service-icon i {
            opacity: .95;
        }
        .siria-service-code {
            display: block;
            font-size: 1.75rem;
            font-weight: 950;
            letter-spacing: 0;
            line-height: 1;
        }
        .siria-service-name {
            display: block;
            margin-top: 1.05rem;
            color: #64748b;
            font-size: .98rem;
            font-weight: 800;
            line-height: 1.35;
        }
        .siria-service-chip {
            position: absolute;
            top: .75rem;
            right: 1.15rem;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #fdf2f8;
            color: #be185d;
            padding: .38rem .7rem;
            font-size: .72rem;
            font-weight: 900;
            white-space: nowrap;
        }
        .siria-service-card.is-ready .siria-service-chip {
            background: #ff1493;
            color: #fff;
        }
        .siria-service-card.is-screening {
            background: linear-gradient(135deg, #fff, #fff0f8);
        }
        .siria-service-card.is-screening:hover {
            border-color: #ff1493;
            box-shadow: 0 18px 36px rgba(255,20,147,.14);
        }
        .siria-service-card.is-screening .siria-service-icon {
            color: rgba(255,20,147,.9);
        }
        .siria-service-card.is-screening .siria-service-chip {
            background: #ff1493;
            color: #fff;
        }
        .siria-service-card.is-pregnancy {
            background: linear-gradient(135deg, #fff, #eef7ff);
        }
        .siria-service-card.is-pregnancy:hover {
            border-color: #0ea5e9;
            box-shadow: 0 18px 36px rgba(14,165,233,.14);
        }
        .siria-service-card.is-pregnancy .siria-service-icon {
            color: rgba(14,165,233,.9);
        }
        .siria-service-card.is-pregnancy .siria-service-chip {
            background: #0ea5e9;
            color: #fff;
        }
        .siria-pregnancy-modal {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: var(--siria-sidebar-width, 292px);
            z-index: 37;
            display: grid;
            place-items: center;
            padding: clamp(.75rem, 1.6vw, 1.15rem);
            background: rgba(15,23,42,.52);
            backdrop-filter: blur(5px);
        }
        .siria-pregnancy-modal[hidden] { display: none; }
        .siria-pregnancy-modal-open { overflow: hidden; }
        .siria-pregnancy-dialog {
            width: min(1240px, 100%);
            max-height: calc(100dvh - 1rem);
            overflow: hidden;
            border-radius: 1.25rem;
            background: #f7fbff;
            border: 2px solid #0ea5e9;
            box-shadow: 0 0 0 7px rgba(14,165,233,.12), 0 24px 70px rgba(15,23,42,.22);
            outline: none;
        }
        .siria-pregnancy-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: .92rem 1.05rem;
            background: linear-gradient(135deg, #0369a1, #0ea5e9);
            color: #fff;
        }
        .siria-pregnancy-kicker {
            color: #dff6ff;
            font-size: .68rem;
            font-weight: 950;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .siria-pregnancy-title {
            margin-top: .18rem;
            font-size: 1.12rem;
            font-weight: 950;
            line-height: 1.15;
        }
        .siria-pregnancy-subtitle {
            max-width: 760px;
            margin-top: .18rem;
            color: #e0f2fe;
            font-size: .8rem;
            font-weight: 750;
            line-height: 1.35;
        }
        .siria-pregnancy-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.15rem;
            height: 2.15rem;
            flex: 0 0 2.15rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,.45);
            background: rgba(255,255,255,.14);
            color: #fff;
            font-size: 1.25rem;
            font-weight: 900;
            line-height: 1;
            cursor: pointer;
            transition: background-color .18s ease, transform .18s ease, box-shadow .18s ease;
        }
        .siria-pregnancy-close:hover {
            background: rgba(255,255,255,.24);
            box-shadow: 0 14px 30px rgba(3,105,161,.22);
            transform: translateY(-1px);
        }
        .siria-pregnancy-shell {
            display: grid;
            grid-template-columns: minmax(210px, 240px) minmax(0, 1fr);
            gap: .72rem;
            max-height: calc(100dvh - 6.85rem);
            overflow: hidden;
            padding: .72rem;
        }
        .siria-pregnancy-rail,
        .siria-pregnancy-main {
            min-height: 0;
            overflow: auto;
            scrollbar-width: thin;
        }
        .siria-pregnancy-rail {
            display: grid;
            align-content: start;
            gap: .62rem;
        }
        .siria-pregnancy-main {
            display: grid;
            gap: .65rem;
            padding-right: .1rem;
        }
        .siria-pregnancy-card {
            border: 1px solid #bfdbfe;
            border-radius: .95rem;
            background: #fff;
            box-shadow: 0 12px 28px rgba(15,23,42,.045);
        }
        .siria-pregnancy-card.is-padded { padding: .82rem; }
        .siria-pregnancy-card.is-highlighted,
        .siria-pregnancy-alert.is-highlighted {
            box-shadow: 0 0 0 4px rgba(14,165,233,.18), 0 18px 36px rgba(14,165,233,.14);
        }
        .siria-pregnancy-card-title {
            color: #0f172a;
            font-size: .9rem;
            font-weight: 950;
            line-height: 1.25;
        }
        .siria-pregnancy-card-text {
            margin-top: .22rem;
            color: #64748b;
            font-size: .72rem;
            font-weight: 750;
            line-height: 1.42;
        }
        .siria-pregnancy-menu-list,
        .siria-pregnancy-tree,
        .siria-pregnancy-flow {
            display: grid;
            gap: .42rem;
            margin-top: .62rem;
        }
        .siria-pregnancy-menu-item,
        .siria-pregnancy-tree-item,
        .siria-pregnancy-flow-step {
            display: flex;
            align-items: flex-start;
            gap: .5rem;
            width: 100%;
            border: 1px solid #dbeafe;
            border-radius: .76rem;
            background: #f8fbff;
            padding: .52rem .58rem;
            color: #0f172a;
            font: inherit;
            font-size: .72rem;
            font-weight: 850;
            line-height: 1.25;
            text-align: left;
            text-decoration: none;
        }
        .siria-pregnancy-menu-item,
        .siria-pregnancy-tree-item {
            cursor: pointer;
            transition: border-color .18s ease, background-color .18s ease, color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .siria-pregnancy-menu-item:hover,
        .siria-pregnancy-menu-item:focus-visible,
        .siria-pregnancy-tree-item:hover,
        .siria-pregnancy-tree-item:focus-visible,
        .siria-pregnancy-module:hover,
        .siria-pregnancy-module:focus-visible {
            border-color: #0ea5e9;
            background: #e0f2fe;
            color: #075985;
            box-shadow: 0 12px 24px rgba(14,165,233,.12);
            outline: none;
            transform: translateY(-1px);
        }
        .siria-pregnancy-menu-item.is-active,
        .siria-pregnancy-tree-item.is-active {
            border-color: #0ea5e9;
            background: #e0f2fe;
            color: #075985;
        }
        .siria-pregnancy-step-no {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.35rem;
            height: 1.35rem;
            flex: 0 0 1.35rem;
            border-radius: 999px;
            background: #0ea5e9;
            color: #fff;
            font-size: .68rem;
            font-weight: 950;
        }
        .siria-pregnancy-mode-grid,
        .siria-pregnancy-summary-grid,
        .siria-pregnancy-form-grid,
        .siria-pregnancy-status-grid,
        .siria-pregnancy-module-grid,
        .siria-pregnancy-action-grid {
            display: grid;
            gap: .62rem;
        }
        .siria-pregnancy-mode-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .siria-pregnancy-summary-grid { grid-template-columns: 1.1fr .9fr; }
        .siria-pregnancy-form-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .siria-pregnancy-status-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .siria-pregnancy-module-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        .siria-pregnancy-action-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        .siria-pregnancy-mode-btn {
            border: 1px solid #bfdbfe;
            border-radius: .9rem;
            background: #fff;
            padding: .72rem;
            color: #0f172a;
            text-align: left;
            cursor: pointer;
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease, background-color .18s ease;
        }
        .siria-pregnancy-mode-btn:hover,
        .siria-pregnancy-mode-btn:focus-visible {
            border-color: #0ea5e9;
            box-shadow: 0 14px 28px rgba(14,165,233,.12);
            outline: none;
            transform: translateY(-2px);
        }
        .siria-pregnancy-mode-btn.is-active {
            border-color: #0ea5e9;
            background: #e0f2fe;
        }
        .siria-pregnancy-mode-label {
            display: block;
            font-size: .86rem;
            font-weight: 950;
        }
        .siria-pregnancy-mode-text {
            display: block;
            margin-top: .2rem;
            color: #64748b;
            font-size: .7rem;
            font-weight: 780;
            line-height: 1.35;
        }
        .siria-pregnancy-mode-panel { display: none; }
        .siria-pregnancy-mode-panel.is-active {
            display: grid;
            gap: .62rem;
        }
        .siria-pregnancy-section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: .72rem;
            margin-bottom: .58rem;
            padding-bottom: .48rem;
            border-bottom: 1px solid #dbeafe;
        }
        .siria-pregnancy-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0369a1;
            padding: .28rem .58rem;
            font-size: .65rem;
            font-weight: 950;
            white-space: nowrap;
        }
        .siria-pregnancy-field,
        .siria-pregnancy-chip,
        .siria-pregnancy-status,
        .siria-pregnancy-module {
            min-width: 0;
            border: 1px solid #dbeafe;
            border-radius: .82rem;
            background: #f8fbff;
            padding: .62rem;
            color: inherit;
            font: inherit;
            text-align: left;
        }
        .siria-pregnancy-module {
            width: 100%;
            text-decoration: none;
        }
        button.siria-pregnancy-module {
            cursor: pointer;
            transition: border-color .18s ease, background-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        button.siria-pregnancy-module:hover,
        button.siria-pregnancy-module:focus-visible {
            border-color: #0ea5e9;
            background: #e0f2fe;
            box-shadow: 0 14px 28px rgba(14,165,233,.12);
            outline: none;
            transform: translateY(-2px);
        }
        .siria-pregnancy-module {
            width: 100%;
            color: #0f172a;
            font: inherit;
            text-align: left;
            cursor: pointer;
            transition: border-color .18s ease, background-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease;
        }
        .siria-pregnancy-card.is-focused,
        .siria-pregnancy-card.is-highlighted,
        .siria-pregnancy-alert.is-focused,
        .siria-pregnancy-alert.is-highlighted {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14,165,233,.12), 0 16px 34px rgba(14,165,233,.14);
        }
        .siria-pregnancy-label {
            color: #475569;
            font-size: .66rem;
            font-weight: 950;
            text-transform: uppercase;
        }
        .siria-pregnancy-value {
            margin-top: .22rem;
            color: #0f172a;
            font-size: .88rem;
            font-weight: 950;
            line-height: 1.25;
        }
        .siria-pregnancy-mini {
            margin-top: .18rem;
            color: #64748b;
            font-size: .68rem;
            font-weight: 780;
            line-height: 1.35;
        }
        .siria-pregnancy-chip-list {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
        }
        .siria-pregnancy-chip-list.is-spaced {
            margin-top: .45rem;
        }
        .siria-pregnancy-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .42rem .56rem;
            color: #334155;
            font-size: .68rem;
            font-weight: 850;
            white-space: nowrap;
        }
        .siria-pregnancy-status.is-low { border-color: #bbf7d0; background: #f0fdf4; }
        .siria-pregnancy-status.is-medium { border-color: #fde68a; background: #fffbeb; }
        .siria-pregnancy-status.is-high { border-color: #fecaca; background: #fff1f2; }
        .siria-pregnancy-status.is-low .siria-pregnancy-value { color: #15803d; }
        .siria-pregnancy-status.is-medium .siria-pregnancy-value { color: #b45309; }
        .siria-pregnancy-status.is-high .siria-pregnancy-value { color: #b91c1c; }
        .siria-pregnancy-rule-list {
            display: grid;
            gap: .38rem;
            margin-top: .52rem;
        }
        .siria-pregnancy-rule {
            display: flex;
            align-items: flex-start;
            gap: .45rem;
            color: #334155;
            font-size: .7rem;
            font-weight: 800;
            line-height: 1.35;
        }
        .siria-pregnancy-rule i {
            margin-top: .08rem;
            color: #0ea5e9;
        }
        .siria-pregnancy-alert {
            border: 1px solid #fecaca;
            border-radius: .95rem;
            background: #fff1f2;
            padding: .82rem;
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        .siria-pregnancy-alert .siria-pregnancy-card-title { color: #b91c1c; }
        .siria-pregnancy-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .42rem;
            min-height: 2.55rem;
            border: 1px solid #0ea5e9;
            border-radius: .84rem;
            background: #0ea5e9;
            color: #fff;
            padding: .66rem .72rem;
            font: inherit;
            font-size: .74rem;
            font-weight: 950;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            line-height: 1.2;
            transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .siria-pregnancy-btn:hover,
        .siria-pregnancy-btn:focus-visible {
            background: #0369a1;
            border-color: #0369a1;
            box-shadow: 0 14px 28px rgba(14,165,233,.18);
            outline: none;
            transform: translateY(-2px);
        }
        .siria-pregnancy-btn.is-soft {
            background: #fff;
            color: #0369a1;
        }
        .siria-pregnancy-btn.is-danger {
            border-color: #ef4444;
            background: #ef4444;
        }
        .siria-pregnancy-compare {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .52rem;
        }
        .siria-pregnancy-compare.is-spaced {
            margin-top: .62rem;
        }
        .siria-screening-modal {
            position: fixed;
            top: 0;
            right: 0;
            bottom: calc(74px + env(safe-area-inset-bottom, 0px));
            left: var(--siria-sidebar-width, 292px);
            z-index: 260;
            display: grid;
            place-items: center;
            justify-items: center;
            padding: clamp(.85rem, 2vw, 1.5rem);
            background: rgba(15,23,42,.54);
            backdrop-filter: blur(5px);
            opacity: 0;
            transition: opacity .24s ease;
        }
        .siria-screening-modal.is-open { opacity: 1; }
        .siria-screening-modal[hidden] { display: none; }
        .siria-screening-modal-open { overflow: hidden; }
        .siria-screening-modal-dialog {
            width: min(1180px, 100%);
            margin-inline: auto;
            max-height: calc(100dvh - 4rem);
            overflow: auto;
            border-radius: 1rem;
            background: #fff;
            border: 0;
            box-shadow: 0 14px 30px rgba(15,23,42,.16);
            padding: 1rem;
            outline: 0;
            transform: translateX(36px);
            opacity: .82;
            transition: transform .26s ease, opacity .26s ease;
        }
        .siria-screening-modal.is-open .siria-screening-modal-dialog {
            transform: translateX(0);
            opacity: 1;
        }
        .siria-screening-topbar-back {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            min-height: 2.35rem;
            padding: 0 .72rem;
            border: 1px solid #f3bfd8;
            border-radius: 999px;
            background: #fff7fb;
            color: #9d174d;
            font-size: .8rem;
            font-weight: 800;
            cursor: pointer;
        }
        .siria-screening-kicker {
            color: #7c2d12;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .siria-screening-title {
            margin-top: .22rem;
            font-size: 1rem;
            font-weight: 900;
            color: #9d174d;
            letter-spacing: 0;
        }
        .siria-screening-subtitle {
            max-width: 760px;
            margin-top: .1rem;
            color: #64748b;
            font-size: .68rem;
            font-weight: 600;
            line-height: 1.3;
        }
        .siria-screening-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.35rem;
            height: 2.35rem;
            flex: 0 0 2.35rem;
            border-radius: 999px;
            border: 1px solid #e7c5d8;
            background: #fff;
            color: #9d174d;
            font-size: 1.35rem;
            font-weight: 900;
            line-height: 1;
            cursor: pointer;
            transition: background-color .18s ease, transform .18s ease, box-shadow .18s ease;
        }
        .siria-screening-close:hover {
            background: #fff3f8;
            box-shadow: 0 6px 14px rgba(15,23,42,.18);
            transform: translateY(-1px);
        }
        .siria-screening-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: .46rem;
            max-height: calc(100dvh - 6.7rem);
            overflow: hidden;
            padding: 0;
        }
        .siria-screening-menu {
            display: none;
            align-content: start;
            gap: .5rem;
        }
        .siria-screening-menu-btn {
            display: none;
            align-items: flex-start;
            gap: .7rem;
            width: 100%;
            border: 0;
            border-radius: .8rem;
            background: #fff3f9;
            color: #0f172a;
            padding: .55rem;
            font: inherit;
            text-align: left;
            cursor: pointer;
            box-shadow: none;
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease, background-color .18s ease;
        }
        .siria-screening-menu-btn.is-active {
            display: flex;
        }
        .siria-screening-menu-btn:hover,
        .siria-screening-menu-btn:focus-visible {
            box-shadow: none;
            outline: 0;
            transform: none;
        }
        .siria-screening-menu-btn.is-active {
            background: #ffe6f4;
            box-shadow: 0 6px 14px rgba(15,23,42,.12);
        }
        .siria-screening-menu-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.1rem;
            height: 2.1rem;
            flex: 0 0 2.1rem;
            border-radius: .7rem;
            background: #fce7f3;
            color: #be185d;
        }
        .siria-screening-menu-btn.is-active .siria-screening-menu-icon {
            background: #ec4899;
            color: #fff;
        }
        .siria-screening-menu-title {
            display: block;
            font-size: .84rem;
            font-weight: 950;
            line-height: 1.25;
        }
        .siria-screening-menu-text {
            display: block;
            margin-top: .18rem;
            color: #64748b;
            font-size: .7rem;
            font-weight: 800;
            line-height: 1.35;
        }
        .siria-screening-panel {
            display: none;
            min-width: 0;
        }
        .siria-screening-panel.is-active {
            display: block;
            max-height: calc(100dvh - 7.8rem);
            overflow: auto;
            padding-top: 0;
            padding-right: .1rem;
            scrollbar-width: thin;
        }
        .siria-screening-card,
        .siria-screening-section,
        .siria-screening-results {
            border: 0;
            border-radius: .8rem;
            background: #fff;
            box-shadow: 0 4px 12px rgba(15,23,42,.08);
        }
        .siria-screening-card { padding: .62rem; }
        .siria-screening-pagination {
            grid-column: 1 / -1;
            display: flex;
            justify-content: space-between;
            gap: .45rem;
        }
        .siria-screening-pagination-btn {
            border: 0;
            border-radius: .7rem;
            background: linear-gradient(135deg, #ff2f92 0%, #e11d74 100%);
            color: #fff;
            font-size: .78rem;
            font-weight: 900;
            padding: .56rem .9rem;
            line-height: 1.2;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(225,29,116,.2);
            transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease;
        }
        .siria-screening-pagination-btn:hover,
        .siria-screening-pagination-btn:focus-visible {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(225,29,116,.2);
            outline: 0;
        }
        .siria-screening-pagination-btn.is-secondary {
            background: #fff;
            color: #be185d;
            border: 1px solid #f7b6d7;
            box-shadow: none;
        }
        .siria-screening-pagination-btn[disabled] {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .siria-screening-form {
            display: grid;
            gap: .42rem;
        }
        .siria-screening-section {
            padding: .62rem;
        }
        .siria-screening-section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: .5rem;
            padding-bottom: .42rem;
            border-bottom: 0;
        }
        .siria-screening-section-title {
            color: #0f172a;
            font-size: .92rem;
            font-weight: 800;
            line-height: 1.25;
        }
        .siria-screening-section-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #fce7f3;
            color: #be185d;
            padding: .34rem .62rem;
            font-size: .68rem;
            font-weight: 950;
            white-space: nowrap;
        }
        .siria-screening-block {
            display: grid;
            gap: .6rem;
        }
        .siria-screening-block + .siria-screening-block {
            margin-top: .62rem;
        }
        .siria-screening-section {
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        .siria-screening-section.is-focused,
        .siria-screening-section.is-highlighted,
        .siria-screening-card.is-focused,
        .siria-screening-card.is-highlighted,
        .siria-screening-results.is-focused,
        .siria-screening-results.is-highlighted {
            border-color: transparent;
            box-shadow: 0 0 0 2px rgba(255,20,147,.16), 0 8px 18px rgba(15,23,42,.12);
        }
        .siria-screening-block-title {
            color: #be185d;
            font-size: .76rem;
            font-weight: 950;
            text-transform: uppercase;
        }
        .siria-screening-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .42rem;
        }
        .siria-screening-point-list {
            display: grid;
            gap: .42rem;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .siria-screening-point-list.is-kehamilan-core {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .siria-screening-point-item.is-full {
            grid-column: 1 / -1;
        }
        .siria-screening-mini-progress {
            margin-top: 0;
            grid-column: 1 / -1;
            width: 100%;
        }
        .siria-screening-mini-track {
            position: relative;
            height: .34rem;
            border-radius: 999px;
            background: #f4e8ee;
            overflow: hidden;
        }
        .siria-screening-mini-track-fill {
            width: 0%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #f43f93, #f9a8d4);
            transition: width .22s ease;
        }
        .siria-screening-context-card {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: .62rem;
            border: 1px solid #f2c6dc;
            border-radius: .86rem;
            background: linear-gradient(180deg, #fff 0%, #fff8fc 100%);
            padding: .58rem;
            margin-bottom: .62rem;
            margin-top: .2rem;
            position: relative;
            z-index: 4;
        }
        .siria-screening-context-left,
        .siria-screening-context-right {
            min-width: 0;
        }
        .siria-screening-context-right {
            border-left: 1px dashed #f2c2db;
            padding-left: .58rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .siria-screening-context-section-title {
            margin: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .34rem;
            font-size: .83rem;
            line-height: 1.2;
            color: #0f172a;
            font-weight: 900;
            letter-spacing: -0.01em;
            text-align: center;
        }
        .siria-screening-context-section-title i {
            width: 2.15rem;
            height: 2.15rem;
            min-width: 2.15rem;
            min-height: 2.15rem;
            border-radius: 999px;
            aspect-ratio: 1 / 1;
            padding: 0;
            line-height: 1;
            flex: 0 0 2.15rem;
            box-sizing: border-box;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .9rem;
            background: linear-gradient(135deg, #f43f95 0%, #db2777 100%);
            box-shadow: 0 8px 16px rgba(219, 39, 119, .26);
        }
        .siria-screening-context-head {
            display: flex;
            align-items: center;
            gap: .52rem;
        }
        .siria-screening-context-avatar {
            width: 54px;
            height: 54px;
            border-radius: 999px;
            object-fit: cover;
            border: 2px solid #f5d1e4;
            background: #fff;
        }
        .siria-screening-context-kicker {
            margin: 0;
            font-size: .69rem;
            line-height: 1.1;
            color: #64748b;
            font-weight: 800;
        }
        .siria-screening-context-name {
            margin: .06rem 0 0;
            font-size: .92rem;
            line-height: 1.12;
            color: #0f172a;
            font-weight: 900;
            letter-spacing: -.01em;
        }
        .siria-screening-context-meta {
            margin: .08rem 0 0;
            font-size: .79rem;
            line-height: 1.2;
            color: #64748b;
            font-weight: 700;
        }
        .siria-screening-last-pill {
            display: inline-flex;
            align-items: center;
            min-height: 1.55rem;
            border-radius: 999px;
            padding: .18rem .52rem;
            font-size: .68rem;
            font-weight: 800;
            color: #0f766e;
            background: #dff7ef;
            border: 1px solid #b8ead6;
            max-width: 100%;
        }
        .siria-screening-last-pill.is-medium {
            color: #92400e;
            background: #fef3c7;
            border-color: #fde68a;
        }
        .siria-screening-last-pill.is-high {
            color: #9f1239;
            background: #ffe4e6;
            border-color: #fecdd3;
        }
        .siria-screening-last-date {
            margin-top: .2rem;
            font-size: .7rem;
            line-height: 1.2;
            color: #64748b;
            font-weight: 700;
        }
        .siria-screening-last-note {
            margin: .22rem 0 0;
            font-size: .74rem;
            line-height: 1.35;
            color: #334155;
            font-weight: 700;
        }
        .siria-screening-point-item {
            display: grid;
            grid-template-columns: 1.2rem minmax(0, 1fr);
            gap: .42rem;
            align-items: start;
            padding: .18rem 0 .34rem;
            border-radius: 0;
            background: transparent;
            border: 0;
            border-bottom: 1px dashed #f3d4e5;
        }
        .siria-screening-point-item:last-child {
            border-bottom: 0;
            padding-bottom: .1rem;
        }
        .siria-screening-point-no {
            width: .62rem;
            height: .62rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #f472b6 0%, #ec4899 55%, #db2777 100%);
            color: #fff;
            font-size: 0;
            font-weight: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            margin-top: .34rem;
            box-shadow: 0 4px 10px rgba(236,72,153,.28), inset 0 1px 0 rgba(255,255,255,.3);
            border: 1px solid rgba(255,255,255,.55);
            position: relative;
            overflow: hidden;
        }
        .siria-screening-point-no::after {
            content: none;
            position: absolute;
            top: .12rem;
            left: .18rem;
            width: .5rem;
            height: .26rem;
            border-radius: 999px;
            background: rgba(255,255,255,.35);
        }
        .siria-screening-point-item .siria-screening-field {
            gap: .18rem;
        }
        .siria-screening-row {
            display: grid;
            grid-template-columns: 1fr;
            align-items: start;
            gap: .3rem;
        }
        .siria-screening-row-label {
            margin: 0;
            color: #334155;
            font-size: .76rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .siria-screening-row-value {
            color: #0f172a;
            font-size: .9rem;
            font-weight: 700;
        }
        .siria-screening-gpa-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .6rem;
        }
        .siria-screening-gpa-item {
            display: grid;
            gap: .35rem;
        }
        .siria-screening-gpa-label {
            margin: 0;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            color: #334155;
            font-size: .76rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .siria-screening-gpa-label::before {
            content: '';
            width: .38rem;
            height: .38rem;
            border-radius: 999px;
            background: #ec4899;
            box-shadow: 0 0 0 2px rgba(236,72,153,.14);
            flex-shrink: 0;
        }
        .siria-screening-input-pill {
            width: 100%;
            min-height: 1.75rem;
            border: 1px solid #f2bdd9;
            border-radius: .5rem;
            background: #fff;
            padding: .34rem .54rem;
            font-size: .82rem;
            font-weight: 600;
            color: #1f2937;
            outline: 0;
            display: block;
        }
        .siria-screening-input-pill:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 2px rgba(236,72,153,.14);
        }
        .siria-screening-input-pill::placeholder {
            color: #94a3b8;
            font-weight: 500;
        }
        .siria-screening-input-pill-auto {
            font-weight: 400;
            color: #64748b;
        }
        .siria-screening-input-pill-auto::placeholder {
            font-weight: 400;
            color: #94a3b8;
        }
        .siria-screening-chip-value {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 1.75rem;
            padding: .3rem .62rem;
            border-radius: .5rem;
            background: #dff7ef;
            color: #0f766e;
            font-size: .78rem;
            font-weight: 700;
            line-height: 1;
        }
        .siria-screening-inline-field {
            display: grid;
            grid-template-columns: 170px 1fr;
            align-items: center;
            gap: .4rem;
        }
        .siria-screening-inline-field label {
            margin: 0;
            font-size: .72rem;
            font-weight: 700;
            color: #475569;
            line-height: 1.2;
            display: inline-flex;
            align-items: center;
            gap: .34rem;
            flex-wrap: wrap;
        }
        .siria-screening-inline-field > input,
        .siria-screening-inline-field > select {
            min-height: 1.85rem;
            border-radius: 999px;
            border: 1px solid #f2bdd9;
            background: #fff;
            box-shadow: none;
            color: #0f172a;
            font-weight: 700;
            padding-top: .24rem;
            padding-bottom: .24rem;
        }
        .siria-screening-inline-field > input::placeholder {
            color: #94a3b8;
            font-weight: 600;
        }
        .siria-screening-inline-field > input:focus,
        .siria-screening-inline-field > select:focus {
            border-color: #ec4899;
            background: #fff;
            box-shadow: 0 0 0 2px rgba(236,72,153,.14);
            transform: none;
        }
        .siria-screening-inline-field > select {
            padding-right: 2rem;
            background-image: linear-gradient(45deg, transparent 50%, #64748b 50%), linear-gradient(135deg, #64748b 50%, transparent 50%), linear-gradient(180deg, #ffffff 0%, #fff7fc 100%);
            background-position: calc(100% - 14px) calc(50% - 2px), calc(100% - 9px) calc(50% - 2px), 0 0;
            background-size: 5px 5px, 5px 5px, 100% 100%;
            background-repeat: no-repeat;
        }
        .siria-screening-inline-field > input[readonly] {
            color: #7c3d5f;
            background: #fff8fc;
            border-style: dashed;
        }
        .siria-screening-point-item:nth-child(1) .siria-screening-inline-field > input,
        .siria-screening-point-item:nth-child(2) .siria-screening-inline-field > input {
            border-style: dashed;
            background: #fff8fc;
            color: #7c3d5f;
        }
        .siria-screening-toggle-row {
            display: flex;
            flex-wrap: wrap;
            gap: .36rem;
        }
        .siria-screening-toggle-pill {
            border: 1px solid #f2bdd9;
            border-radius: 999px;
            background: #fff5fb;
            color: #64748b;
            font-size: .66rem;
            font-weight: 700;
            padding: .22rem .58rem;
            line-height: 1.15;
            min-height: 1.35rem;
            display: inline-flex;
            align-items: center;
        }
        .siria-screening-toggle-pill.is-active {
            background: #f43f93;
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 14px rgba(236,72,153,.2);
        }
        .siria-screening-stepper {
            display: inline-flex;
            align-items: center;
            border: 1px solid #f2bdd9;
            border-radius: .62rem;
            overflow: hidden;
            height: 2rem;
            background: #fff;
            width: fit-content;
        }
        .siria-screening-stepper button,
        .siria-screening-stepper-btn {
            width: 1.9rem;
            height: 100%;
            border: 0;
            background: #fff7fc;
            color: #64748b;
            font-size: 1rem;
            line-height: 1;
            cursor: pointer;
            position: relative;
            z-index: 2;
        }
        .siria-screening-stepper-btn {
            width: auto;
            min-width: 1.9rem;
            height: 1.9rem;
            border-radius: .62rem;
            border: 1px solid #f2bdd9;
            padding: 0 .6rem;
            font-size: .74rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .siria-screening-stepper-btn.is-active {
            background: #f43f93;
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 14px rgba(236,72,153,.22);
        }
        .siria-screening-result-patient {
            margin-top: .7rem;
            border: 1px solid #f6d4e6;
            border-radius: .8rem;
            background: #fff9fd;
            padding: .62rem .72rem;
        }
        .siria-screening-result-patient-title {
            margin: 0;
            color: #6b7280;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .03em;
            text-transform: uppercase;
        }
        .siria-screening-result-patient-grid {
            margin-top: .38rem;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .3rem .55rem;
        }
        .siria-screening-result-patient-grid span {
            color: #334155;
            font-size: .74rem;
            font-weight: 700;
            line-height: 1.35;
        }
        .siria-screening-toggle-row.is-result-actions {
            justify-content: flex-end;
            gap: .28rem;
            width: 100%;
            position: relative;
            z-index: 12;
            pointer-events: auto;
        }
        .siria-screening-toggle-row.is-result-actions .siria-screening-stepper-btn {
            flex: 1 1 0;
            width: auto;
            min-width: 0;
            height: 2.15rem;
            padding: 0 .75rem;
            font-size: .8rem;
            font-weight: 800;
        }
        .siria-screening-stepper span {
            min-width: 2rem;
            text-align: center;
            font-size: .8rem;
            font-weight: 700;
            color: #334155;
        }
        .siria-screening-stepper [data-bmi-stepper-value] {
            min-width: 2.1rem;
            width: 2.4rem;
            max-width: 2.4rem;
            padding: 0;
            text-align: center;
            border: 0;
            background: transparent;
            font-size: .8rem;
            font-weight: 700;
            color: #334155;
            outline: none;
            line-height: 1;
            -moz-appearance: textfield;
            appearance: textfield;
        }
        .siria-screening-stepper [data-bmi-stepper-value]::-webkit-outer-spin-button,
        .siria-screening-stepper [data-bmi-stepper-value]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .siria-screening-stepper[data-jarak-stepper] [data-stepper-value] {
            min-width: 2.1rem;
            width: 2.4rem;
            max-width: 2.4rem;
            padding: 0;
            text-align: center;
            border: 0;
            background: transparent;
            font-size: .8rem;
            font-weight: 700;
            color: #334155;
            outline: none;
            line-height: 1;
            -moz-appearance: textfield;
            appearance: textfield;
        }
        .siria-screening-stepper[data-jarak-stepper] [data-stepper-value]::-webkit-outer-spin-button,
        .siria-screening-stepper[data-jarak-stepper] [data-stepper-value]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .siria-screening-stepper[data-gpa-stepper] [data-stepper-value] {
            min-width: 2.1rem;
            width: 2.4rem;
            max-width: 2.4rem;
            padding: 0;
            text-align: center;
            border: 0;
            background: transparent;
            font-size: .8rem;
            font-weight: 700;
            color: #334155;
            outline: none;
            line-height: 1;
            -moz-appearance: textfield;
            appearance: textfield;
        }
        .siria-screening-stepper[data-gpa-stepper] [data-stepper-value]::-webkit-outer-spin-button,
        .siria-screening-stepper[data-gpa-stepper] [data-stepper-value]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .siria-screening-gpa-grid-imt {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .siria-screening-gpa-grid-imt .siria-screening-stepper {
            width: 100%;
        }
        .siria-screening-gpa-grid-imt .siria-screening-stepper[data-bmi-stepper] {
            display: grid;
            grid-template-columns: 1.9rem minmax(0, 1fr) 1.9rem;
            align-items: center;
        }
        .siria-screening-gpa-grid-imt .siria-screening-stepper[data-bmi-stepper] [data-bmi-stepper-value] {
            width: 100%;
            max-width: none;
            min-width: 0;
        }
        .siria-screening-gpa-grid-imt [data-screening-bmi] {
            min-width: 0 !important;
            width: 100%;
            text-align: center;
            display: block;
        }
        .siria-screening-gpa-item-imt-result {
            grid-column: auto;
        }
        .siria-screening-gpa-item-imt-status {
            grid-column: auto;
        }
        .siria-screening-gpa-item-imt-status .siria-screening-stepper {
            width: 100%;
            justify-content: center;
            min-height: 2rem;
            padding: 0 .6rem;
        }
        .siria-screening-gpa-item-imt-status [data-screening-bmi-status] {
            font-size: .8rem;
            font-weight: 700;
            color: #64748b;
            white-space: nowrap;
        }
        .siria-screening-status-ok {
            color: #16a34a;
            font-weight: 800;
        }
        .siria-screening-grid.is-three {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .siria-screening-field {
            display: grid;
            gap: .24rem;
            min-width: 0;
        }
        .siria-screening-field.is-spaced {
            margin-top: .75rem;
        }
        .siria-screening-field label,
        .siria-screening-label {
            color: #475569;
            font-size: .66rem;
            font-weight: 700;
            letter-spacing: .01em;
            line-height: 1.15;
        }
        .siria-screening-field > input,
        .siria-screening-field > select {
            width: 100%;
            min-height: 2.2rem;
            border: 1px solid #f3c4dd;
            border-radius: .68rem;
            background: #fff;
            color: #0f172a;
            padding: .46rem .68rem;
            font: inherit;
            font-size: .84rem;
            font-weight: 650;
            outline: 0;
            transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        .siria-screening-field > input::placeholder {
            color: #94a3b8;
            font-weight: 550;
        }
        .siria-screening-field > select {
            padding-right: 2rem;
            background-image: linear-gradient(45deg, transparent 50%, #64748b 50%), linear-gradient(135deg, #64748b 50%, transparent 50%);
            background-position: calc(100% - 14px) calc(50% - 3px), calc(100% - 9px) calc(50% - 3px);
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
        }
        .siria-screening-field > input:focus,
        .siria-screening-field > select:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 2px rgba(236,72,153,.14);
            background-color: #fff9fd;
        }
        .siria-screening-field > input[readonly] {
            background: #fff4fa;
            color: #9d174d;
        }
        .flatpickr-input.siria-screening-input-pill[readonly] {
            background: #fff;
            color: #0f172a;
            cursor: pointer;
        }
        .siria-screening-modal .flatpickr-calendar {
            border: 1px solid #f4bfd9;
            border-radius: 18px;
            box-shadow: 0 14px 30px rgba(190, 24, 93, .16);
            padding: 8px 8px 10px;
            background: #fff;
            width: 304px;
        }
        .flatpickr-calendar,
        .flatpickr-calendar.open {
            z-index: 120000 !important;
        }
        .siria-screening-modal .flatpickr-day.selected,
        .siria-screening-modal .flatpickr-day.startRange,
        .siria-screening-modal .flatpickr-day.endRange {
            background: #ff2f92;
            border-color: #ff2f92;
            color: #fff;
            border-radius: 999px;
        }
        .siria-screening-modal .flatpickr-weekdays {
            margin-top: 2px;
        }
        .siria-screening-modal span.flatpickr-weekday {
            color: #8b8b8b;
            font-size: 14px;
            font-weight: 700;
        }
        .siria-screening-modal .flatpickr-day {
            border-radius: 999px;
            font-size: 14px;
            line-height: 36px;
            height: 36px;
            max-width: 36px;
            color: #3f3f46;
        }
        .siria-screening-modal .flatpickr-day:hover {
            background: #ffe4f1;
            border-color: #ffe4f1;
        }
        .siria-screening-modal .flatpickr-day.prevMonthDay,
        .siria-screening-modal .flatpickr-day.nextMonthDay {
            color: #c8c8c8;
        }
        .siria-screening-modal .flatpickr-months .flatpickr-month {
            height: 44px;
            overflow: visible;
        }
        .siria-screening-modal .flatpickr-months {
            overflow: visible;
            margin-bottom: 4px;
        }
        .siria-screening-modal .flatpickr-current-month {
            overflow: visible;
            position: relative;
            z-index: 5;
            padding-top: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .siria-screening-modal .flatpickr-current-month .flatpickr-monthDropdown-months,
        .siria-screening-modal .flatpickr-current-month input.cur-year,
        .siria-screening-modal .flatpickr-current-month .flatpickr-year-trigger {
            border: 1px solid #d9d9df;
            border-radius: 11px;
            background: #fff;
            height: 36px;
            font-weight: 700;
            font-size: .95rem;
            color: #27272a;
        }
        .siria-screening-modal .flatpickr-current-month .flatpickr-monthDropdown-months {
            padding: 0 28px 0 12px;
        }
        .siria-screening-modal .flatpickr-current-month input.cur-year,
        .siria-screening-modal .flatpickr-current-month .flatpickr-year-trigger {
            padding: 0 10px;
            width: 86px;
        }
        .siria-screening-modal .flatpickr-current-month .numInputWrapper {
            width: 92px;
            position: relative;
        }
        @media (max-width: 900px) {
            [data-accept-schedule-modal]{
                inset: 0;
                padding: 1rem;
                background: rgba(15, 23, 42, .36);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
            }
            [data-accept-schedule-modal] .siria-schedule-dialog{
                width: min(520px, 100%);
                max-width: 100%;
                height: auto;
                max-height: min(88vh, 760px);
                border: 1px solid #f6c7df;
                border-radius: 1rem;
                box-shadow: 0 22px 60px rgba(17, 24, 39, .24), 0 1px 0 rgba(255,255,255,.8) inset;
                background: linear-gradient(180deg,#ffffff 0%, #fff9fd 100%);
                padding: .82rem;
                overflow: auto;
            }
            [data-accept-schedule-modal] .siria-accept-page-topbar{
                display: none;
            }
            [data-accept-schedule-modal] .siria-schedule-title:not(.siria-mobile-flow-title),
            [data-accept-schedule-modal] .siria-schedule-subtitle{
                display: block;
            }
            [data-accept-schedule-modal] .siria-schedule-patient,
            [data-accept-schedule-modal] .siria-picker-title,
            [data-accept-schedule-modal] .siria-day-grid,
            [data-accept-schedule-modal] .siria-time-panel,
            [data-accept-schedule-modal] .siria-schedule-note-field,
            [data-accept-schedule-modal] .siria-schedule-actions,
            [data-accept-schedule-modal] [data-accept-schedule-day],
            [data-accept-schedule-modal] [data-accept-schedule-time]{
                margin-left: 0;
                margin-right: 0;
            }
            .siria-mobile-flow-back {
                display: inline-flex;
                align-items: center;
                gap: .35rem;
                border: 0;
                background: transparent;
                color: #475569;
                font-size: 1.02rem;
                font-weight: 800;
                padding: .15rem 0;
                cursor: pointer;
                z-index: 4;
                order: -1;
            }
            .siria-mobile-flow-title {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                margin: 0;
                width: calc(100% - 170px);
                text-align: center;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                font-size: 1.12rem;
                font-weight: 900;
                color: #0f172a;
            }
            .siria-path-modal {
                inset: 0 0 calc(74px + env(safe-area-inset-bottom, 0px)) 0;
                padding: 0;
                background: #f8fafc;
                backdrop-filter: none;
            }
            .siria-path-modal .siria-accepted-dialog {
                width: min(620px, 100%);
                max-width: min(620px, 100%);
                max-height: calc(100dvh - 120px);
                margin: 0 auto;
                border-radius: 1rem;
                border: 1px solid #f4b9d7;
                box-shadow: 0 28px 60px rgba(225, 29, 116, .22);
                background: linear-gradient(180deg, #fff 0%, #fff7fc 100%);
                display: flex;
                flex-direction: column;
            }
            .siria-path-modal {
                inset: 0 0 calc(74px + env(safe-area-inset-bottom, 0px)) 0;
                padding: .9rem;
                background: rgba(15, 23, 42, .56);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                align-items: center;
                justify-content: center;
            }
            .siria-path-modal .siria-accepted-head {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                align-items: start;
                background: transparent;
                border-bottom: 1px solid #f8d6e8;
                padding: .2rem 0 .75rem;
            }
            .siria-path-modal .siria-accepted-head > div {
                padding-right: 0;
            }
            .siria-path-modal .siria-accepted-head > div {
                width: auto;
            }
            .siria-path-modal .siria-screening-content {
                flex: 1;
                overflow: auto;
                padding: .35rem .1rem .1rem;
                background: transparent;
            }
            .siria-path-modal .siria-screening-card {
                background: transparent;
                border: 0;
                border-radius: .9rem;
                box-shadow: none;
                padding: 0;
            }
            .siria-screening-modal {
                inset: 0 0 calc(74px + env(safe-area-inset-bottom, 0px)) 0;
                padding: .9rem;
                background: rgba(15, 23, 42, .56);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
            }
            .siria-screening-modal-dialog {
                width: min(980px, 100%);
                max-width: min(980px, 100%);
                max-height: calc(100dvh - 120px);
                margin: 0 auto;
                border-radius: 1rem;
                border: 1px solid #f4d7e4;
                box-shadow: 0 22px 52px rgba(15, 23, 42, .22);
                background: #fff;
            }
            .siria-screening-header {
                position: relative;
                position: sticky;
                top: 0;
                z-index: 3;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                background: #fff;
                border-bottom: 1px solid #f1e2eb;
                padding: .85rem .9rem;
            }
            .siria-screening-header-main {
                width: 100%;
            }
            .siria-screening-shell { padding: 0; }
            .siria-screening-modal .siria-screening-context-card,
            .siria-screening-modal .siria-screening-content {
                background: #fff;
                border: 1px solid #f1e2eb;
                border-radius: 14px;
                box-shadow: 0 8px 24px rgba(15, 23, 42, .06);
            }
            .siria-screening-header .siria-schedule-subtitle {
                display: none;
            }
            .siria-screening-close {
                display: none;
            }
            .siria-screening-topbar-back {
                border: 0;
                border-radius: 0;
                background: transparent;
                min-height: auto;
                padding: .15rem 0;
            }
        }
        .siria-screening-modal .flatpickr-current-month .flatpickr-year-trigger {
            appearance: none;
            -webkit-appearance: none;
            border: 1px solid #f3bfd8;
            border-radius: .55rem;
            background: #fff;
            cursor: pointer;
            background-image: linear-gradient(45deg, transparent 50%, #64748b 50%), linear-gradient(135deg, #64748b 50%, transparent 50%);
            background-position: calc(100% - 14px) 12px, calc(100% - 9px) 12px;
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
        }
        .siria-screening-modal .flatpickr-year-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 96px;
            max-height: 260px;
            overflow-y: auto;
            border: 1px solid #f3bfd8;
            border-radius: .58rem;
            background: #fff;
            box-shadow: 0 10px 22px rgba(15, 23, 42, .14);
            z-index: 999;
            display: none;
            padding: .12rem;
        }
        .siria-screening-modal .flatpickr-year-menu.is-open {
            display: block;
        }
        .siria-screening-modal .flatpickr-year-option {
            height: 27px;
            padding: 0 .45rem;
            display: flex;
            align-items: center;
            border-radius: .42rem;
            font-size: .9rem;
            font-weight: 500;
            line-height: 1;
            letter-spacing: .01em;
            color: #334155;
            cursor: pointer;
        }
        .siria-screening-modal .flatpickr-year-option:hover {
            background: #fdf2f8;
            color: #be185d;
        }
        .siria-screening-modal .flatpickr-year-option.is-active {
            background: #ff2f85;
            color: #fff;
            font-weight: 600;
        }
        .siria-screening-input-wrap {
            display: flex;
            align-items: center;
            min-height: 2.55rem;
            border: 0;
            border-radius: .65rem;
            background: #fff4fa;
            overflow: hidden;
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        .siria-screening-input-wrap:focus-within {
            box-shadow: 0 0 0 2px rgba(255,20,147,.18);
        }
        .siria-screening-input-wrap input,
        .siria-screening-input-wrap select,
        .siria-screening-textarea {
            width: 100%;
            min-width: 0;
            border: 0;
            background: transparent;
            color: #0f172a;
            padding: .78rem .82rem;
            font: inherit;
            font-size: .88rem;
            font-weight: 800;
            outline: none;
        }
        .siria-screening-input-wrap input[readonly] {
            background: #fff7fb;
            color: #be185d;
        }
        .siria-anc-modal .anc-rx-row .siria-screening-input-wrap input[data-anc-rx-name],
        .siria-anc-modal .anc-rx-row .siria-screening-input-wrap input[data-anc-rx-qty],
        .siria-anc-modal .anc-rx-row .anc-dose-trigger,
        .siria-anc-modal .anc-rx-row .anc-dose-trigger [data-anc-dose-label] {
            font-weight: 400 !important;
        }
        .siria-screening-unit {
            flex: 0 0 auto;
            padding: 0 .78rem;
            color: #64748b;
            font-size: .72rem;
            font-weight: 950;
            white-space: nowrap;
        }
        .siria-screening-textarea {
            min-height: 5.5rem;
            resize: vertical;
            border: 1px solid #fbcfe8;
            border-radius: .82rem;
            background: #fff;
            line-height: 1.5;
        }
        .siria-anc-modal .cb-register-textarea {
            width: 100%;
            border: 1px solid #e7e5ea;
            border-radius: 18px;
            background: #fff;
            color: #334155;
            padding: 22px 22px;
            font-size: 16px;
            font: inherit;
            font-weight: 400;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
            min-height: 120px;
        }
        .siria-anc-modal .cb-register-textarea:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.13);
        }
        .siria-anc-modal .cb-register-symptoms {
            display: grid;
            gap: .5rem;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-bottom: .62rem;
        }
        .siria-anc-modal .cb-register-symptom[data-anc-complaint-pill] {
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
            text-align: center;
            gap: 7px;
            transition: all .2s ease;
        }
        .siria-anc-modal .cb-register-symptom[data-anc-complaint-pill] input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .siria-anc-modal .cb-register-symptom[data-anc-complaint-pill].is-active {
            border-color: #ec4899;
            background: linear-gradient(135deg, #fff1f8 0%, #ffe7f3 100%);
            color: #be185d;
            box-shadow: 0 4px 10px rgba(236, 72, 153, 0.18);
            transform: translateY(-1px);
        }
        .siria-anc-modal [data-anc-tab-panel="keluhan"] .cb-register-symptoms,
        .siria-anc-modal [data-anc-tab-panel="keluhan"] [data-anc-complaint-pill] {
            display: none !important;
        }
        .siria-screening-check-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .5rem;
        }
        .siria-screening-check {
            display: flex;
            align-items: flex-start;
            gap: .55rem;
            min-height: 2.5rem;
            border: 0;
            border-radius: .68rem;
            background: #fff4fa;
            padding: .56rem .62rem;
            color: #0f172a;
            font-size: .8rem;
            font-weight: 700;
            line-height: 1.35;
            cursor: pointer;
            transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }
        .siria-screening-check:hover {
            background: #ffe9f5;
        }
        .siria-screening-check:has(input:checked) {
            background: #ffdced;
            box-shadow: 0 2px 8px rgba(236,72,153,.16);
        }
        .siria-screening-check input {
            width: 1.02rem;
            height: 1.02rem;
            flex: 0 0 1rem;
            margin-top: .08rem;
            appearance: none;
            -webkit-appearance: none;
            border: 1.5px solid #94a3b8;
            border-radius: .24rem;
            background: #fff;
            display: inline-grid;
            place-items: center;
            position: relative;
            transition: border-color .16s ease, background-color .16s ease, transform .16s ease, box-shadow .16s ease;
        }
        .siria-screening-check input::after {
            content: "";
            width: .54rem;
            height: .3rem;
            border-left: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(-45deg) scale(0);
            transform-origin: center;
            transition: transform .16s ease;
        }
        .siria-screening-check input:checked {
            background: #ec4899;
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236,72,153,.18);
            transform: scale(1.04);
        }
        .siria-screening-check input:checked::after {
            transform: rotate(-45deg) scale(1);
            animation: siriaCheckPop .2s ease-out;
        }
        @keyframes siriaCheckPop {
            0% { transform: rotate(-45deg) scale(.2); }
            70% { transform: rotate(-45deg) scale(1.12); }
            100% { transform: rotate(-45deg) scale(1); }
        }
        .siria-screening-table-wrap {
            border: 0;
            border-radius: .85rem;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 10px rgba(15,23,42,.08);
        }
        .siria-screening-immunization-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .5rem;
        }
        .siria-screening-immunization-option {
            min-height: 2.5rem;
        }
        .siria-screening-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .82rem;
        }
        .siria-screening-table th,
        .siria-screening-table td {
            padding: .62rem .7rem;
            border-bottom: 1px solid #fce7f3;
            text-align: left;
            color: #334155;
            font-weight: 700;
        }
        .siria-screening-table tbody tr {
            cursor: pointer;
            transition: background-color .16s ease, box-shadow .16s ease;
        }
        .siria-screening-table tbody tr:hover {
            background: #fff7fc;
        }
        .siria-screening-table tbody tr.is-selected {
            background: #ffe9f6;
            box-shadow: inset 0 0 0 1px #f472b6;
        }
        .siria-screening-table th {
            background: #fff7fb;
            color: #9d174d;
            font-weight: 900;
        }
        .siria-screening-table tr:last-child td {
            border-bottom: 0;
        }
        .siria-screening-actions {
            position: sticky;
            bottom: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: .85rem;
            border: 1px solid #fbcfe8;
            border-radius: 1rem;
            background: rgba(255,255,255,.94);
            box-shadow: 0 -10px 24px rgba(15,23,42,.06);
            backdrop-filter: blur(8px);
        }
        .siria-screening-action-note {
            color: #64748b;
            font-size: .76rem;
            font-weight: 800;
            line-height: 1.45;
        }
        .siria-screening-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .48rem;
            min-height: 2.85rem;
            border: 1px solid #ff1493;
            border-radius: .9rem;
            background: #ff1493;
            color: #fff;
            padding: .8rem 1rem;
            font: inherit;
            font-size: .86rem;
            font-weight: 950;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .siria-screening-btn:hover,
        .siria-screening-btn:focus-visible {
            background: #e6007e;
            border-color: #e6007e;
            box-shadow: 0 16px 30px rgba(255,20,147,.24);
            outline: none;
            transform: translateY(-2px);
        }
        .siria-screening-results {
            display: grid;
            gap: .75rem;
            padding: 1rem;
        }
        .siria-screening-alert {
            border-radius: 1rem;
            border: 1px solid #fbcfe8;
            background: #fff0f8;
            padding: 1rem;
            color: #0f172a;
        }
        .siria-screening-alert-label {
            color: #64748b;
            font-size: .72rem;
            font-weight: 950;
            text-transform: uppercase;
        }
        .siria-screening-alert-value {
            display: block;
            margin-top: .25rem;
            font-size: 1.45rem;
            font-weight: 950;
            line-height: 1.1;
        }
        .siria-screening-alert-text {
            margin-top: .45rem;
            color: #334155;
            font-size: .86rem;
            font-weight: 800;
            line-height: 1.55;
        }
        .siria-screening-alert.is-low {
            border-color: #fbcfe8;
            background: #fff7fb;
        }
        .siria-screening-alert.is-medium {
            border-color: #f9a8d4;
            background: #fff0f8;
        }
        .siria-screening-alert.is-high {
            border-color: #f472b6;
            background: #ffe4f3;
        }
        .siria-screening-alert.is-low .siria-screening-alert-value { color: #be185d; }
        .siria-screening-alert.is-medium .siria-screening-alert-value { color: #db2777; }
        .siria-screening-alert.is-high .siria-screening-alert-value { color: #e6007e; }
        .siria-screening-result-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: .65rem;
        }
        .siria-screening-result-card {
            border: 1px solid #fbcfe8;
            border-radius: .9rem;
            background: #fff;
            padding: .8rem;
            min-width: 0;
        }
        .siria-screening-result-label {
            color: #64748b;
            font-size: .68rem;
            font-weight: 950;
            text-transform: uppercase;
        }
        .siria-screening-result-value {
            margin-top: .28rem;
            color: #0f172a;
            font-size: .92rem;
            font-weight: 950;
            line-height: 1.35;
        }
        .siria-risk-summary {
            display: grid;
            gap: .52rem;
            justify-items: center;
            text-align: center;
        }
        .siria-risk-summary-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            background: linear-gradient(135deg, #fb7185, #ec4899);
            border: 1px solid rgba(236, 72, 153, .32);
            box-shadow: 0 10px 20px rgba(236, 72, 153, .24);
        }
        .siria-risk-summary-pill {
            width: fit-content;
            border-radius: 999px;
            padding: .26rem .78rem;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .04em;
            text-transform: uppercase;
            background: #fce7f3;
            color: #be185d;
        }
        .siria-risk-summary-title {
            margin: 0;
            color: #0f172a;
            font-size: 1.1rem;
            font-weight: 900;
            line-height: 1.25;
            letter-spacing: -.01em;
        }
        .siria-risk-summary-meta {
            margin: 0;
            color: #475569;
            font-size: .82rem;
            font-weight: 700;
        }
        .siria-risk-summary-note {
            margin: .1rem 0 0;
            color: #334155;
            font-size: .84rem;
            font-weight: 650;
            line-height: 1.5;
            max-width: 34ch;
        }
        .siria-risk-chip-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: .28rem;
            margin-top: .22rem;
        }
        .siria-risk-chip {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            border: 1px solid #f4c7de;
            background: #fff3fa;
            color: #9d174d;
            font-size: .68rem;
            font-weight: 700;
            line-height: 1.2;
            padding: .2rem .45rem;
        }
        .siria-risk-row {
            margin-top: .35rem;
            font-size: .75rem;
            color: #334155;
        }
        .siria-risk-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: .7rem;
            align-items: stretch;
        }
        .siria-risk-pane {
            border: 1px solid #fbcfe8;
            border-radius: 1rem;
            background:
                radial-gradient(120% 100% at 100% 0%, rgba(244, 114, 182, .10), transparent 45%),
                linear-gradient(180deg, #fff 0%, #fff8fc 100%);
            padding: 1rem .95rem;
            min-width: 0;
        }
        .siria-risk-kpi {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .5rem;
        }
        .siria-risk-kpi-item {
            border: 1px solid #fbcfe8;
            border-radius: .75rem;
            background: #fff;
            padding: .5rem .6rem;
        }
        .siria-risk-kpi-label {
            display: block;
            color: #64748b;
            font-size: .67rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .01em;
        }
        .siria-risk-kpi-value {
            display: block;
            margin-top: .16rem;
            color: #111827;
            font-size: .95rem;
            font-weight: 900;
            line-height: 1.2;
        }
        @media (max-width: 640px) {
            .siria-risk-layout {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .siria-screening-alert-card.risk-low .siria-risk-summary-pill {
            background: #e8fff5;
            color: #047857;
        }
        .siria-screening-alert-card.risk-low .siria-risk-summary-icon {
            background: linear-gradient(135deg, #4ade80, #16a34a);
            border-color: rgba(22, 163, 74, .34);
            box-shadow: 0 10px 20px rgba(22, 163, 74, .26);
        }
        .siria-screening-alert-card.risk-medium .siria-risk-summary-pill {
            background: #fff4e5;
            color: #b45309;
        }
        .siria-screening-alert-card.risk-medium .siria-risk-summary-icon {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            border-color: rgba(245, 158, 11, .34);
            box-shadow: 0 10px 20px rgba(245, 158, 11, .26);
        }
        .siria-screening-alert-card.risk-high .siria-risk-summary-pill {
            background: #ffe8f1;
            color: #be123c;
        }
        .siria-screening-alert-card.risk-high .siria-risk-summary-icon {
            background: linear-gradient(135deg, #fb7185, #e11d48);
            border-color: rgba(225, 29, 72, .36);
            box-shadow: 0 10px 20px rgba(225, 29, 72, .28);
        }
        .siria-screening-result-detail {
            margin-top: .25rem;
            color: #64748b;
            font-size: .74rem;
            font-weight: 800;
            line-height: 1.45;
        }
        .siria-screening-status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: .55rem;
            border-radius: 999px;
            padding: .32rem .62rem;
            background: #fce7f3;
            color: #be185d;
            font-size: .68rem;
            font-weight: 950;
            white-space: nowrap;
        }
        .siria-screening-result-card.is-low .siria-screening-status-badge {
            background: #fff0f8;
            color: #be185d;
        }
        .siria-screening-result-card.is-medium .siria-screening-status-badge {
            background: #fce7f3;
            color: #db2777;
        }
        .siria-screening-result-card.is-high .siria-screening-status-badge {
            background: #fbcfe8;
            color: #e6007e;
        }
        .siria-screening-score-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: .75rem;
            align-items: center;
            border-top: 1px solid #fce7f3;
            padding-top: .85rem;
        }
        .siria-screening-score-value {
            color: #be185d;
            font-size: 1.65rem;
            font-weight: 950;
            line-height: 1;
        }
        .siria-screening-referral {
            border: 1px solid #f472b6;
            border-radius: 1rem;
            background: #fff0f8;
            padding: 1rem;
        }
        .siria-screening-referral[hidden] { display: none; }
        .siria-screening-referral-title {
            color: #be185d;
            font-size: .98rem;
            font-weight: 950;
        }
        .siria-screening-referral ul {
            margin: .65rem 0 0;
            padding-left: 1.1rem;
            color: #831843;
            font-size: .84rem;
            font-weight: 850;
            line-height: 1.55;
        }
        .siria-screening-referral-text {
            margin-top: .65rem;
            color: #831843;
            font-size: .84rem;
            font-weight: 850;
            line-height: 1.55;
        }
        .siria-screening-placeholder-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .75rem;
        }
        @media (max-width: 1024px) {
            .siria-screening-modal {
                left: 0;
                padding-left: clamp(.85rem, 2vw, 1.5rem);
            }
            .siria-pregnancy-modal {
                left: 0;
                padding-left: clamp(.75rem, 1.6vw, 1.15rem);
            }
        }
        .siria-anc-search {
            display: grid;
            gap: .58rem;
            margin-top: .72rem;
        }
        .siria-anc-input {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #0f172a;
            padding: .72rem .9rem;
            font-size: .86rem;
            outline: none;
        }
        .siria-anc-input:focus {
            border-color: #ff1493;
            box-shadow: 0 0 0 4px rgba(255,20,147,.14);
        }
        .siria-anc-actions { display: flex; flex-wrap: wrap; gap: .65rem; }
        .siria-anc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .86rem;
            border: 1px solid transparent;
            padding: .72rem .9rem;
            color: #475569;
            font-size: .8rem;
            font-weight: 900;
            text-decoration: none;
            transition: background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .2s ease, transform .18s ease;
        }
        .siria-anc-btn-primary {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 14px 28px rgba(255,20,147,.18);
        }
        .siria-anc-btn-primary:hover {
            background: #e6007e;
            border-color: #e6007e;
            color: #fff;
        }
        .siria-anc-btn-soft { background: #fff; border-color: #dbe1ea; }
        .siria-anc-actions .siria-anc-btn-soft:hover {
            border-color: #ff1493;
            color: #ff1493;
        }
        .siria-anc-actions .siria-anc-search-btn:hover,
        .siria-anc-actions .siria-anc-search-btn:focus-visible {
            border-color: #ff1493;
            color: #ff1493;
            box-shadow: 0 16px 32px rgba(255,20,147,.18);
            outline: none;
            transform: translateY(-3px);
        }
        .siria-anc-actions .siria-anc-btn:active {
            background: #ff1493;
            border-color: #ff1493;
            color: #fff;
            box-shadow: 0 14px 28px rgba(255,20,147,.18);
            transform: translateY(-1px);
        }
        .siria-anc-actions .siria-anc-btn:active:hover {
            background: #e6007e;
            border-color: #e6007e;
            color: #fff;
        }
        .siria-anc-table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.35rem 1.5rem 1rem;
        }
        .siria-anc-table-scroll {
            max-height: calc(100dvh - 14.7rem);
            overflow: auto;
            scrollbar-width: thin;
        }
        .siria-anc-table {
            min-width: 0;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: #475569;
            font-size: .82rem;
        }
        .siria-anc-table th {
            background: #f8fafc;
            color: #64748b;
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .01em;
            padding: .62rem .75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .siria-anc-table td {
            padding: .66rem .75rem;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
        }
        .siria-anc-table tr:hover { background: #f8fbff; }
        .siria-anc-name { color: #0f172a; font-weight: 900; }
        .siria-anc-muted { color: #64748b; }
        .siria-anc-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .28rem .58rem;
            font-size: .68rem;
            font-weight: 900;
            white-space: nowrap;
        }
        .siria-risk-low { background: #dcfce7; color: #15803d; }
        .siria-risk-medium { background: #ffedd5; color: #c2410c; }
        .siria-risk-high { background: #ffe4e6; color: #be123c; }
        .siria-risk-unknown { background: #ede9fe; color: #6d28d9; }
        .siria-anc-results {
            transition: opacity .18s ease;
        }
        .siria-anc-results.is-loading {
            pointer-events: none;
        }
        .siria-anc-skeleton-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            overflow: hidden;
        }
        .siria-anc-skeleton-head {
            padding: 1.2rem 1.35rem .9rem;
            border-bottom: 1px solid #eef2f7;
            display: grid;
            gap: .55rem;
        }
        .siria-anc-skeleton-body {
            padding: 1rem 1.35rem 1.3rem;
            display: grid;
            gap: .72rem;
        }
        .siria-anc-skeleton-line {
            height: .78rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f8fafc 37%, #e2e8f0 63%);
            background-size: 400% 100%;
            animation: siriaAncSkeletonShift 1.25s ease-in-out infinite;
        }
        .siria-anc-skeleton-line.title { width: 32%; height: 1rem; }
        .siria-anc-skeleton-line.caption { width: 50%; }
        @keyframes siriaAncSkeletonShift {
            0% { background-position: 100% 50%; }
            100% { background-position: 0 50%; }
        }
        .siria-anc-footer {
            border-top: 1px solid #eef2f7;
            padding: .5rem .65rem 0;
        }
        .hot-anc-shell {
            min-height: 0;
            overflow: auto;
            padding: .25rem;
            border-radius: 1.2rem;
            background: linear-gradient(180deg, #ffe4f2 0%, #fff5fb 45%, #ffffff 100%);
        }
        .hot-anc-wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: .6rem;
        }
        .hot-anc-head {
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: #fff;
            border-radius: 1.2rem;
            padding: 1rem;
            box-shadow: 0 16px 30px rgba(219, 39, 119, .24);
            margin-bottom: .8rem;
        }
        .hot-anc-head-top {
            display: flex;
            justify-content: space-between;
            gap: .8rem;
        }
        .hot-anc-title { margin: 0; font-size: 1.2rem; font-weight: 900; }
        .hot-anc-subtitle { margin: .2rem 0 0; opacity: .95; font-size: .82rem; font-weight: 700; }
        .hot-anc-meta {
            background: rgba(255,255,255,.2);
            border-radius: .8rem;
            padding: .55rem .7rem;
            font-size: .72rem;
            font-weight: 700;
            line-height: 1.45;
        }
        .hot-anc-card {
            background: #fff;
            border: 1px solid #fbcfe8;
            border-radius: 1rem;
            box-shadow: 0 10px 24px rgba(190, 24, 93, .08);
            padding: .8rem;
            margin-bottom: .65rem;
        }
        .hot-anc-section-title {
            margin: 0 0 .55rem;
            display: inline-flex;
            align-items: center;
            border-radius: .8rem;
            background: #db2777;
            color: #fff;
            font-size: .84rem;
            font-weight: 900;
            padding: .42rem .66rem;
        }
        .hot-anc-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .55rem; }
        .hot-anc-input-wrap { margin-bottom: .45rem; }
        .hot-anc-label { display: block; margin-bottom: .22rem; color: #be185d; font-size: .72rem; font-weight: 800; }
        .hot-anc-input, .hot-anc-select, .hot-anc-textarea {
            width: 100%;
            border-radius: .75rem;
            border: 1px solid #f9a8d4;
            background: #fdf2f8;
            color: #4a044e;
            padding: .52rem .65rem;
            font-size: .78rem;
            outline: none;
        }
        .hot-anc-chip-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .45rem; }
        .hot-anc-chip {
            display: flex;
            align-items: center;
            gap: .45rem;
            border-radius: .75rem;
            border: 1px solid #fbcfe8;
            background: #fdf2f8;
            padding: .48rem .55rem;
            color: #831843;
            font-size: .74rem;
            font-weight: 700;
        }
        .hot-anc-chip input { accent-color: #db2777; width: .95rem; height: .95rem; }
        .hot-anc-actions {
            position: sticky;
            bottom: 0;
            background: linear-gradient(180deg, rgba(255,245,251,.3), #fff5fb);
            padding: .65rem 0 .2rem;
        }
        .hot-anc-save {
            width: 100%;
            border: 0;
            border-radius: .95rem;
            padding: .72rem;
            font-size: .84rem;
            font-weight: 900;
            color: #fff;
            background: linear-gradient(135deg, #ec4899, #db2777);
            box-shadow: 0 14px 26px rgba(219, 39, 119, .28);
        }
        @media (max-width: 760px) {
            .hot-anc-head-top { flex-direction: column; }
            .hot-anc-grid-2, .hot-anc-chip-grid { grid-template-columns: 1fr; }
        }
        .siria-anc-empty {
            display: flex;
            min-height: 260px;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: #64748b;
            text-align: center;
            font-weight: 800;
        }
        .siria-anc-empty-title { color: #0f172a; font-size: 1rem; font-weight: 900; }
        .siria-anc-empty-text { margin-top: .35rem; color: #64748b; font-size: .88rem; line-height: 1.6; }
        @media (min-width: 768px) {
            .siria-anc-search { grid-template-columns: minmax(0, 1fr) auto; align-items: center; }
        }
        @media (max-width: 900px) {
            .siria-pregnancy-shell {
                grid-template-columns: 1fr;
            }
            .siria-pregnancy-rail {
                max-height: 15rem;
            }
            .siria-pregnancy-summary-grid,
            .siria-pregnancy-mode-grid,
            .siria-pregnancy-form-grid,
            .siria-pregnancy-status-grid,
            .siria-pregnancy-module-grid,
            .siria-pregnancy-action-grid,
            .siria-pregnancy-compare {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-screening-shell {
                grid-template-columns: 1fr;
            }
            .siria-screening-menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-screening-grid,
            .siria-screening-grid.is-three,
            .siria-screening-result-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-screening-check-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .siria-topbar--global {
                display: none;
            }
            .siria-mobile-page-header {
                display: flex;
                margin-top: -13px;
                margin-bottom: -8px;
            }
            .siria-anc-page { gap: 1rem; }
            .siria-anc-card { border-radius: 1.1rem; }
            .siria-anc-toolbar { padding: 1rem; }
            .siria-anc-title { font-size: 1rem; }
            .siria-anc-subtitle { font-size: .84rem; line-height: 1.55; }
            .siria-reg-toolbar {
                align-items: flex-start;
            }
            .siria-reg-filters {
                width: 100%;
                justify-content: space-between;
            }
            .siria-reg-chip {
                flex: 1 1 0;
                text-align: center;
            }
            .siria-reg-card {
                grid-template-columns: 78px minmax(0, 1fr);
            }
            .siria-reg-card-avatar {
                width: 78px;
                min-height: 168px;
            }
            .siria-reg-card-name {
                font-size: 1.08rem;
            }
            .siria-reg-card-foot {
                align-items: stretch;
            }
            .siria-reg-actions {
                width: 100%;
                justify-content: flex-start;
            }
            .siria-service-grid {
                gap: .65rem;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-service-card {
                min-height: 8.4rem;
                border-radius: 1rem;
                padding: 1rem .9rem .9rem;
                gap: .65rem;
            }
            .siria-service-card-head {
                min-height: 5.8rem;
                padding-right: 4.4rem;
            }
            .siria-service-icon {
                right: .45rem;
                bottom: .35rem;
                width: 3.55rem;
                height: 3.55rem;
            }
            .siria-service-icon i {
                width: 3.55rem;
                height: 3.55rem;
                font-size: 3rem;
            }
            .siria-service-code { font-size: 1.35rem; }
            .siria-service-name { margin-top: .8rem; font-size: .78rem; line-height: 1.35; }
            .siria-service-chip {
                top: .55rem;
                right: .85rem;
                max-width: 100%;
                padding: .32rem .54rem;
                font-size: .66rem;
                line-height: 1.15;
                text-align: center;
                white-space: normal;
            }
            .siria-screening-modal {
                align-items: center;
                padding: 1rem .75rem;
            }
            .siria-pregnancy-modal {
                align-items: stretch;
                padding: .75rem;
            }
            .siria-pregnancy-dialog {
                max-height: calc(100vh - 1.5rem);
                overflow: auto;
                border-radius: 1rem;
            }
            .siria-pregnancy-header {
                padding: .85rem;
            }
            .siria-pregnancy-title {
                font-size: 1rem;
            }
            .siria-pregnancy-subtitle {
                font-size: .76rem;
            }
            .siria-pregnancy-close {
                width: 2.05rem;
                height: 2.05rem;
                flex-basis: 2.05rem;
            }
            .siria-pregnancy-shell {
                max-height: none;
                overflow: visible;
                padding: .65rem;
            }
            .siria-pregnancy-rail,
            .siria-pregnancy-main {
                overflow: visible;
            }
            .siria-pregnancy-summary-grid,
            .siria-pregnancy-mode-grid,
            .siria-pregnancy-form-grid,
            .siria-pregnancy-status-grid,
            .siria-pregnancy-module-grid,
            .siria-pregnancy-action-grid,
            .siria-pregnancy-compare {
                grid-template-columns: 1fr;
            }
            .siria-screening-modal-dialog {
                max-height: calc(100vh - 5rem);
                overflow: auto;
                border-radius: 1rem;
            }
            .siria-screening-header {
                padding: 1rem;
            }
            .siria-screening-title {
                font-size: 1.05rem;
            }
            .siria-screening-subtitle {
                font-size: .82rem;
            }
            .siria-screening-close {
                width: 2.15rem;
                height: 2.15rem;
                flex-basis: 2.15rem;
            }
            .siria-screening-shell {
                padding: 0;
                gap: .62rem;
            }
            .siria-screening-menu,
            .siria-screening-grid,
            .siria-screening-grid.is-three,
            .siria-screening-result-grid,
            .siria-screening-placeholder-grid {
                grid-template-columns: 1fr;
            }
            .siria-screening-check-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-screening-point-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-screening-point-list.is-kehamilan-core {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .siria-screening-menu-btn {
                min-height: 3.65rem;
                padding: .7rem;
            }
            .siria-screening-menu-text {
                display: none;
            }
            .siria-screening-section,
            .siria-screening-results,
            .siria-screening-card {
                padding: .68rem;
            }
            .siria-screening-section-head {
                display: grid;
                gap: .45rem;
            }
            .siria-screening-actions {
                display: grid;
            }
            .siria-screening-pagination {
                position: sticky;
                bottom: 0;
            }
            .siria-screening-pagination-btn {
                flex: 1;
            }
            .siria-screening-btn {
                width: 100%;
                white-space: normal;
            }
            .siria-screening-score-row {
                grid-template-columns: 1fr;
            }
            .siria-anc-actions {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: .5rem;
            }
            .siria-anc-btn {
                width: 100%;
                min-height: 2.75rem;
                padding: .78rem .65rem;
                border-radius: .85rem;
                font-size: .8rem;
                line-height: 1.2;
                text-align: center;
                white-space: normal;
            }
            .siria-anc-table-scroll { overflow: visible; }
            .siria-anc-table {
                display: block;
                min-width: 0;
                width: 100%;
            }
            .siria-anc-table thead { display: none; }
            .siria-anc-table tbody {
                display: grid;
                gap: .75rem;
                padding: .75rem;
            }
            .siria-anc-table tr {
                display: grid;
                gap: .55rem;
                padding: .9rem;
                border: 1px solid #eef2f7;
                border-radius: 1rem;
                background: #fff;
                box-shadow: 0 10px 24px rgba(15,23,42,.05);
            }
            .siria-anc-table tr:hover { background: #fff; }
            .siria-anc-table td {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 1rem;
                padding: 0;
                border-bottom: 0;
                color: #0f172a;
                font-size: .84rem;
                text-align: right;
                overflow-wrap: anywhere;
            }
            .siria-anc-table td::before {
                content: attr(data-label);
                flex: 0 0 7.2rem;
                color: #64748b;
                font-size: .72rem;
                font-weight: 900;
                letter-spacing: .02em;
                text-align: left;
                text-transform: uppercase;
            }
            .siria-anc-table td[data-label="Nama Ibu"] {
                display: block;
                text-align: left;
            }
            .siria-anc-table td[data-label="Nama Ibu"]::before {
                display: block;
                margin-bottom: .35rem;
            }
            .siria-anc-table td[data-label="Aksi"] {
                display: block;
                text-align: left;
            }
            .siria-anc-table td[data-label="Aksi"]::before { display: none; }
            .siria-anc-table td[data-label="Aksi"] .siria-anc-btn { margin-top: .25rem; }
            .siria-anc-badge {
                text-align: center;
                white-space: normal;
            }
            .siria-anc-footer { padding: .85rem; }
            .siria-anc-empty {
                min-height: 180px;
                padding: 1.25rem;
            }
        }
        @media (max-width: 360px) {
            .siria-service-grid { grid-template-columns: 1fr; }
            .siria-anc-actions { grid-template-columns: 1fr; }
        }
        @media(max-width:768px){
            .pasien-card{
                padding:9px;
                border-radius:16px;
            }
            .pasien-top{
                grid-template-columns:74px minmax(0,1fr);
                gap:6px;
            }
            .pasien-photo{
                width:74px;
                height:98px;
                border-radius:10px;
            }
            .pasien-avatar{
                width:34px;
                height:34px;
                left:26px;
                bottom:-8px;
                font-size:15px;
            }
            .pasien-header{
                gap:8px;
            }
            .pasien-name{
                font-size:17px;
                line-height:1.05;
            }
            .pasien-verify{
                width:14px;
                height:14px;
                font-size:8px;
                top:-1px;
            }
            .pasien-status{
                height:30px;
                padding:0 9px;
                border-radius:9px;
                font-size:10px;
            }
            .pasien-status .siria-reg-status{
                font-size:10px!important;
            }
            .pasien-status-pregnancy{
                height:auto;
                min-height:34px;
                padding:6px 8px;
                gap:6px;
            }
            .pasien-status-pregnancy i{
                width:16px;
                height:16px;
                font-size:10px;
                margin-top:1px;
            }
            .pasien-pregnancy-label{
                font-size:8px;
            }
            .pasien-pregnancy-age{
                font-size:10px;
            }
            .pasien-pregnancy-trimester{
                font-size:9px;
            }
            .pasien-job{
                margin-top:6px;
                height:26px;
                padding:0 8px;
                border-radius:10px;
                gap:4px;
                font-size:10px;
            }
            .pasien-location{
                margin-top:3px;
                gap:5px;
                font-size:10px;
            }
            .pasien-info{
                margin-top:3px;
                gap:6px;
            }
            .pasien-pill{
                height:24px;
                padding:0 8px;
                border-radius:9px;
                gap:4px;
                font-size:9px;
            }
            .pasien-summary{
                margin-top:5px;
                grid-template-columns:65% 35%;
                gap:0;
                border-radius:10px;
            }
            .pasien-item{
                gap:6px;
                padding:7px 8px;
                align-items:flex-start;
            }
            .pasien-subitem{
                gap:6px;
                padding:7px 8px;
                grid-template-columns:auto minmax(0,1fr);
            }
            .pasien-icon{
                width:26px;
                height:26px;
                border-radius:8px;
                font-size:13px;
                align-self:flex-start;
                margin-top:1px;
            }
            .pasien-item small{
                font-size:8px;
            }
            .pasien-item b{
                margin-top:2px;
                font-size:10px;
                line-height:1.2;
            }
            .pasien-item-note{
                margin-top:-2px;
                padding-top:4px;
            }
            .pasien-buttons{
                margin-top:5px;
                grid-template-columns:repeat(4,minmax(0,1fr));
                gap:6px;
            }
            .pasien-btn{
                height:29px;
                border-radius:10px;
                font-size:10px;
            }
            .siria-schedule-grid{
                grid-template-columns: 1fr;
            }
            .siria-time-panel{
                justify-content:center;
            }
        }
    </style>

    <div class="siria-anc-page">
        <section class="siria-service-list-card {{ $serviceRegistrations->count() ? '' : 'is-empty-state' }}" aria-label="Daftar pasien dari pendaftaran layanan">
            @if ($serviceRegistrations->count())
                <div class="cb-grid" style="grid-template-columns: 1fr;">
                    @foreach ($serviceRegistrations as $registration)
                        @php
                            $statusClass = match ($registration->status) {
                                'accepted', 'diterima' => 'is-accepted',
                                'rejected', 'ditolak', 'cancelled', 'dibatalkan' => 'is-rejected',
                                'completed', 'selesai', 'done', 'examined', 'diperiksa', 'in_progress', 'on_progress' => 'is-completed',
                                default => 'is-pending',
                            };
                        @endphp
                        <article
                            class="pasien-card"
                            data-reg-item
                            data-reg-status="{{ $registration->status }}"
                            data-reg-search="{{ strtolower(trim(($registration->patient?->nama_lengkap ?? '') . ' ' . ($registration->patient?->no_rekam_medis ?? '') . ' ' . ($registration->patient?->alamat ?? '') . ' ' . ($registration->patient?->no_hp ?? ''))) }}"
                            >
                            @php
                                $patient = $registration->patient;
                                $patientAvatarUrl = filled($patient?->foto_profil_data ?? null)
                                    ? (string) $patient->foto_profil_data
                                    : asset('assets/img/logo.png');
                            @endphp
                            <div class="pasien-top">
                                <div class="pasien-left">
                                    <div class="pasien-photo">
                                        <img src="{{ $patientAvatarUrl }}" alt="Foto pasien" loading="lazy">
                                    </div>
                                </div>
                                <div class="pasien-right">
                                @php
                                    $rawJob = trim((string) ($patient?->pekerjaan ?: ''));
                                    $patientAddress = trim((string) ($patient?->alamat ?? ''));
                                    $patientPhone = trim((string) ($patient?->no_hp ?? ''));
                                    $patientJob = $rawJob !== '' ? $rawJob : '';
                                    $rawAge = trim((string) ($patient?->umur ?? $patient?->usia ?? ''));
                                    preg_match('/\d+/', $rawAge, $patientAgeMatch);
                                    $patientAgeLabel = isset($patientAgeMatch[0]) ? ((int) $patientAgeMatch[0]) . ' Tahun' : '';
                                    $patientJob = trim($patientAgeLabel . ($patientJob !== '' ? ' - ' . $patientJob : ''));
                                    $pregnancyStatus = trim((string) ($patient?->status_kehamilan ?? ''));
                                    $pregnancyAge = '-';
                                    $pregnancyAgeLabel = '-';
                                    $trimesterLabel = '';
                                    $initialComplaint = trim((string) ($registration->keluhan ?? $registration->complaint ?? ''));
                                    $visitType = trim((string) ($registration->jenis_kunjungan ?? $registration->visit_type ?? ''));
                                    if ($visitType === '') {
                                        $visitType = trim((string) ($patient?->latestVisit?->jenis_kunjungan ?? ''));
                                    }
                                    $visitDateLabel = $registration->visit_date
                                        ? $registration->visit_date->translatedFormat('d M Y') : '';
                                    $visitTimeLabel = trim((string) ($registration->visit_time ?? ''));
                                    $patientAdditionalNote = trim((string) ($registration->additional_note ?? ''));
                                    $midwifeNote = trim((string) ($registration->midwife_note ?? ''));
                                    $riskLevel = trim((string) ($registration->tingkat_risiko ?? $registration->risk_level ?? ''));
                                    if ($riskLevel === '') {
                                        $riskLevel = trim((string) ($patient?->latestVisit?->kategori_risiko ?? ''));
                                    }
                                    $latestScreening = $patient?->activePregnancy?->skriningAwal ?: $patient?->latestSkriningKehamilan;
                                    if ($riskLevel === '' && $latestScreening?->kategori_risiko) {
                                        $riskLevel = (string) $latestScreening->kategori_risiko;
                                    }
                                    if ($riskLevel !== '') {
                                        $riskLevel = match (strtolower($riskLevel)) {
                                            'tinggi' => 'Risiko Tinggi',
                                            'sedang' => 'Risiko Sedang',
                                            'rendah' => 'Risiko Rendah',
                                            default => $riskLevel,
                                        };
                                    }
                                    if ($riskLevel === '' && $latestScreening) {
                                        $riskLevel = 'Skrining Tersimpan';
                                    }
                                    $screeningDateLabel = '-';
                                    if ($latestScreening?->screened_at) {
                                        $screeningDateLabel = $latestScreening->screened_at->translatedFormat('d M Y H:i');
                                    } elseif ($latestScreening?->updated_at) {
                                        $screeningDateLabel = $latestScreening->updated_at->translatedFormat('d M Y H:i');
                                    } elseif ($latestScreening?->created_at) {
                                        $screeningDateLabel = $latestScreening->created_at->translatedFormat('d M Y H:i');
                                    }
                                    $screeningNote = trim((string) ($latestScreening?->kesimpulan_risiko ?? ''));
                                    if ($screeningNote === '' && $latestScreening) {
                                        $screeningNote = 'Data skrining pasien sudah tersimpan.';
                                    }
                                    $registrationStatus = strtolower(trim((string) ($registration->status ?? 'pending')));
                                    $statusRiskLabel = match ($registrationStatus) {
                                        'pending', 'menunggu', 'menunggu_verifikasi', 'waiting_verification' => 'Menunggu Verifikasi',
                                        'accepted', 'diterima' => 'Dijadwalkan',
                                        'rejected', 'ditolak' => 'Ditolak',
                                        'cancelled', 'dibatalkan' => 'Dibatalkan',
                                        'examined', 'diperiksa', 'in_progress', 'on_progress', 'completed', 'selesai', 'done' => 'Selesai',
                                        default => ucfirst(str_replace('_', ' ', $registrationStatus)),
                                    };
                                    $statusLabel = trim((string) ($patient?->activePregnancy?->status_kehamilan ?? $patient?->status_kehamilan ?? '-'));
                                    $isFirstExamination = ! $registration->patient?->latestVisit;
                                    $initialComplaintDisplay = $initialComplaint !== ''
                                        ? preg_replace('/\s*,\s*/', "\n", $initialComplaint)
                                        : '';
                                    $patientBirthInfo = $patient?->tempat_lahir
                                        ? $patient->tempat_lahir . ($patient?->tanggal_lahir ? ', ' . $patient->tanggal_lahir->translatedFormat('d M Y') : '')
                                        : ($patient?->tanggal_lahir ? $patient->tanggal_lahir->translatedFormat('d M Y') : '-');
                                    $spouseBirthInfo = $patient?->tempat_lahir_suami
                                        ? $patient->tempat_lahir_suami . ($patient?->tanggal_lahir_suami ? ', ' . $patient->tanggal_lahir_suami->translatedFormat('d M Y') : '')
                                        : ($patient?->tanggal_lahir_suami ? $patient->tanggal_lahir_suami->translatedFormat('d M Y') : '-');
                                    $patientEmail = $patient?->google_email ?: '-';
                                    $patientUsername = $patient?->google_email
                                        ? '@' . strtolower(str_replace(' ', '', strtok($patient->google_email, '@')))
                                        : '@pasien';
                                    $normalizedRegistrationStatus = strtolower(trim((string) ($registration->status ?? 'pending')));
                                    $isPendingRegistration = in_array($normalizedRegistrationStatus, [
                                        'pending',
                                        'menunggu',
                                        'menunggu_verifikasi',
                                        'waiting_verification',
                                    ], true);
                                    $isScheduledRegistration = in_array($normalizedRegistrationStatus, [
                                        'accepted',
                                        'diterima',
                                    ], true);
                                    $pregnanciesPayload = collect($patient?->pregnancies ?? [])
                                        ->filter(fn ($pregnancy) => blank($pregnancy?->kehamilan_id))
                                        ->sortBy('created_at')
                                        ->values()
                                        ->map(function ($pregnancy) use ($riskLevel) {
                                            $hpht = $pregnancy?->hpht;
                                            $hpl = $pregnancy?->hpl;
                                            $progress = null;
                                            $weeks = null;
                                            $days = null;
                                            $trimester = '-';
                                            if ($hpht) {
                                                $elapsedDays = \Illuminate\Support\Carbon::parse($hpht)->diffInDays(now(), false);
                                                if ($elapsedDays >= 0) {
                                                    $weeks = (int) floor($elapsedDays / 7);
                                                    $days = (int) ($elapsedDays % 7);
                                                    $trimester = $weeks >= 28 ? 'Trimester 3' : ($weeks >= 14 ? 'Trimester 2' : 'Trimester 1');
                                                }
                                                $progress = max(0, min(100, (int) round(($elapsedDays / 280) * 100)));
                                            } elseif ($hpl) {
                                                $remaining = now()->diffInDays(\Illuminate\Support\Carbon::parse($hpl), false);
                                                $elapsed = 280 - $remaining;
                                                $progress = max(0, min(100, (int) round(($elapsed / 280) * 100)));
                                            }
                                            return [
                                                'id' => (string) ($pregnancy?->id ?? ''),
                                                'label' => trim('G' . ((int) ($pregnancy?->gravida ?? 0)) . ' P' . ((int) ($pregnancy?->para ?? 0)) . ' A' . ((int) ($pregnancy?->abortus ?? 0))),
                                                'hpl' => $pregnancy?->hpl ? $pregnancy->hpl->translatedFormat('d M Y') : '-',
                                                'status' => ucfirst((string) ($pregnancy?->status_kehamilan ?? 'aktif')),
                                                'risk' => $riskLevel !== '' ? $riskLevel : 'Belum dinilai',
                                                'progress' => $progress ?? 0,
                                                'weeks' => $weeks,
                                                'days' => $days,
                                                'trimester' => $trimester,
                                            ];
                                        })
                                        ->all();
                                @endphp
                                <div class="pasien-header">
                                    <div>
                                        <div class="pasien-name">{{ $registration->patient?->nama_lengkap ?: '' }}</div>
                                        <div class="pasien-job">{{ $patientJob }}</div>
                                    </div>
                                    <div class="pasien-status-stack">
                                        <div class="pasien-status pasien-status-risk {{ $statusClass }}" data-reg-status-main-wrap><span data-reg-status-main>{{ $statusRiskLabel }}</span></div>
                                        <div class="pasien-status pasien-status-pregnancy">
                                            <i class="fa-solid fa-calendar-week" aria-hidden="true"></i>
                                            <span class="siria-reg-status {{ $statusClass }}" data-reg-status>
                                                <span class="pasien-pregnancy-age">{{ $statusLabel !== '' ? $statusLabel : '-' }}</span>
                                                @if($trimesterLabel !== '')
                                                    <span class="pasien-pregnancy-trimester">{{ $trimesterLabel }}</span>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="pasien-location"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>{{ $patientAddress }}</div>

                                <div class="pasien-info">
                                    <div class="pasien-pill"><i class="fa-solid fa-phone" aria-hidden="true"></i>{{ $patientPhone }}</div>
                                    <div class="pasien-pill" data-reg-visit-display><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>{{ trim($visitDateLabel . ($visitDateLabel !== '' && $visitTimeLabel !== '' ? ' | ' : '') . $visitTimeLabel) }}</div>
                                </div>

                                </div>

                                <div class="pasien-summary pasien-summary-full">
                                    <div class="pasien-item">
                                        <div class="pasien-icon pasien-purple"><i class="fa-solid fa-stethoscope" aria-hidden="true"></i></div>
                                        <div><small>Keluhan</small><b style="white-space:pre-line;">{{ $initialComplaintDisplay }}</b></div>
                                    </div>
                                    <div class="pasien-item pasien-item-merged">
                                        <div class="pasien-subitem">
                                            <div class="pasien-icon pasien-orange"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></div>
                                            <div><small>Risiko</small><b style="color:#ff7a00" data-reg-risk-label>{{ $riskLevel !== '' ? $riskLevel : '' }}</b></div>
                                        </div>
                                        <div class="pasien-subitem">
                                            <div class="pasien-icon pasien-blue"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></div>
                                            <div><small>Kunjungan</small><b>{{ $visitType !== '' ? $visitType : '' }}</b></div>
                                        </div>
                                    </div>
                                    @if ($patientAdditionalNote !== '')
                                        <div class="pasien-item pasien-item-note">
                                            <div class="pasien-icon pasien-purple"><i class="fa-solid fa-note-sticky" aria-hidden="true"></i></div>
                                            <div><small>Catatan Pasien</small><b>{{ $patientAdditionalNote }}</b></div>
                                        </div>
                                    @endif
                                    @if ($midwifeNote !== '')
                                        <div class="pasien-item pasien-item-note">
                                            <div class="pasien-icon pasien-blue"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i></div>
                                            <div><small>Keterangan Bidan</small><b data-reg-midwife-note>{{ $midwifeNote }}</b></div>
                                        </div>
                                    @endif
                                </div>

                                <div
                                    class="pasien-buttons pasien-buttons-full cb-actions"
                                    data-reg-actions
                                    data-registration-id="{{ $registration->id }}"
                                    data-current-status="{{ $registrationStatus }}"
                                    data-patient-name="{{ $registration->patient?->nama_lengkap ?: '-' }}"
                                    data-patient-age="{{ $patientAgeLabel ?: '-' }}"
                                    data-patient-job="{{ $rawJob !== '' ? $rawJob : 'IRT (Ibu Rumah Tangga)' }}"
                                    data-patient-id="{{ $patient?->id }}"
                                    data-patient-history-url="{{ $patient ? route('staff.patients.show', $patient) : route('staff.patients.index') }}"
                                    data-patient-ref="{{ $patient?->id ? \Illuminate\Support\Facades\Crypt::encryptString((string) $patient->id) : '' }}"
                                    data-pregnancy-id="{{ $patient?->activePregnancy?->id }}"
                                    data-is-first-examination="{{ $isFirstExamination ? '1' : '0' }}"
                                    data-patient-avatar="{{ $patientAvatarUrl }}"
                                    data-screening-risk-label="{{ $riskLevel !== '' ? $riskLevel : '-' }}"
                                    data-screening-date="{{ $screeningDateLabel }}"
                                    data-screening-note="{{ $screeningNote !== '' ? $screeningNote : '-' }}"
                                    data-pregnancy-age-label="{{ $pregnancyAgeLabel }}"
                                    data-pregnancy-hpl="{{ $patient?->activePregnancy?->hpl ? $patient->activePregnancy->hpl->translatedFormat('d M Y') : '-' }}"
                                    data-pregnancies='@json($pregnanciesPayload)'
                                    data-visit-date="{{ $registration->visit_date ? $registration->visit_date->format('Y-m-d') : '' }}"
                                    data-visit-day="{{ $registration->visit_day ?: '' }}"
                                    data-visit-time="{{ $registration->visit_time ?: '' }}"
                                    data-service-code="{{ strtoupper((string) ($registration->service_code ?? '')) }}"
                                    data-visit-type="{{ $visitType }}"
                                    data-initial-complaint="{{ $initialComplaint }}"
                                >
                                    <button
                                        type="button"
                                        class="pasien-btn pasien-btn-primary"
                                        data-reg-action="accept-with-schedule"
                                    ><i class="fa-solid fa-check" aria-hidden="true"></i><span>Terima</span></button>
                                    <button
                                        type="button"
                                        class="pasien-btn pasien-btn-primary"
                                        data-reg-action="mark-completed"
                                    ><i class="fa-solid fa-stethoscope" aria-hidden="true"></i><span>Proses</span></button>
                                    <button type="button" class="pasien-btn pasien-btn-outline" data-reg-action="{{ $isScheduledRegistration ? 'open-cancel-modal' : 'open-reject-modal' }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i><span>{{ $isScheduledRegistration ? 'Batalkan' : 'Tolak' }}</span></button>
                                    @if ($registration->patient)
                                        <button
                                            type="button"
                                            class="pasien-btn pasien-btn-outline"
                                            data-open-patient-detail
                                            data-detail-name="{{ $registration->patient?->nama_lengkap ?: '-' }}"
                                            data-detail-address="{{ $patientAddress }}"
                                            data-detail-phone="{{ $patientPhone }}"
                                            data-detail-job="{{ $patientJob }}"
                                            data-detail-pregnancy-status="{{ $pregnancyStatus }}"
                                            data-detail-pregnancy-age="{{ $pregnancyAge }}"
                                            data-detail-pregnancy-hpl="{{ $patient?->activePregnancy?->hpl ? $patient->activePregnancy->hpl->translatedFormat('d M Y') : '-' }}"
                                            data-detail-complaint="{{ $initialComplaint }}"
                                            data-detail-risk="{{ $riskLevel }}"
                                            data-detail-visit="{{ $visitType }}"
                                            data-detail-rm="{{ $patient?->no_rekam_medis ?: '-' }}"
                                            data-detail-email="{{ $patientEmail }}"
                                            data-detail-username="{{ $patientUsername }}"
                                            data-detail-nik="{{ $patient?->nik ?: '-' }}"
                                            data-detail-kk="{{ $patient?->nomor_kk ?: '-' }}"
                                            data-detail-blood="{{ $patient?->golongan_darah ?: '-' }}"
                                            data-detail-birth="{{ $patientBirthInfo ?: '-' }}"
                                            data-detail-education="{{ $patient?->pendidikan ?: '-' }}"
                                            data-detail-marital="{{ $patient?->status_pernikahan ?: '-' }}"
                                            data-detail-age="{{ $patientAgeLabel ?: '-' }}"
                                            data-detail-job-only="{{ $rawJob !== '' ? $rawJob : 'IRT (Ibu Rumah Tangga)' }}"
                                            data-detail-spouse-name="{{ $patient?->nama_suami ?: '-' }}"
                                            data-detail-spouse-phone="{{ $patient?->no_hp_suami ?: '-' }}"
                                            data-detail-spouse-birth="{{ $spouseBirthInfo ?: '-' }}"
                                            data-detail-spouse-education="{{ $patient?->pendidikan_suami ?: '-' }}"
                                            data-detail-spouse-job="{{ $patient?->pekerjaan_suami ?: '-' }}"
                                            data-detail-registration-date="{{ $registration->registered_at?->translatedFormat('d M Y H:i') ?? '-' }}"
                                            data-detail-status="{{ ucfirst($registration->status) }}"
                                            data-detail-screening-risk-label="{{ $riskLevel !== '' ? $riskLevel : '-' }}"
                                            data-detail-screening-date="{{ $screeningDateLabel }}"
                                            data-detail-screening-note="{{ $screeningNote !== '' ? $screeningNote : '-' }}"
                                            data-detail-avatar="{{ $patientAvatarUrl }}"
                                        ><i class="fa-solid fa-file-lines" aria-hidden="true"></i><span>Data Pasien</span></button>
                                    @else
                                        <span class="pasien-btn pasien-btn-outline" style="opacity:.5; pointer-events:none;"><i class="fa-solid fa-file-lines" aria-hidden="true"></i><span>Data Pasien</span></span>
                                    @endif
                                </div>
                                <div class="siria-inline-exam" data-inline-exam hidden>
                                    <div class="siria-inline-exam-head">
                                        <strong>Data Pemeriksaan Pasien</strong>
                                        <button type="button" class="siria-inline-exam-close" data-inline-exam-close>&times;</button>
                                    </div>
                                    <div class="siria-inline-exam-body">
                                        <div><small>Nama</small><b>{{ $registration->patient?->nama_lengkap ?: '-' }}</b></div>
                                        <div><small>Usia / Pekerjaan</small><b>{{ $patientAgeLabel ?: '-' }}{{ $rawJob !== '' ? ' - '.$rawJob : '' }}</b></div>
                                        <div><small>HPL</small><b>{{ $patient?->activePregnancy?->hpl ? $patient->activePregnancy->hpl->translatedFormat('d M Y') : '-' }}</b></div>
                                        <div><small>Risiko</small><b>{{ $riskLevel !== '' ? $riskLevel : '-' }}</b></div>
                                        <div><small>Keluhan</small><b style="white-space:pre-line;">{{ $initialComplaintDisplay !== '' ? $initialComplaintDisplay : '-' }}</b></div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="siria-anc-footer">
                    {{ $serviceRegistrations->links() }}
                </div>
            @else
                <div class="siria-service-list-empty">
                    <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                    <span>Belum ada pasien yang mendaftar layanan anda.</span>
                </div>
            @endif
        </section>
        <div class="qpm-modal" data-qpm-modal>
            <div class="qpm-panel" role="dialog" aria-modal="true" aria-label="Pilih Jenis Pemeriksaan">
                <div class="qpm-head">
                    <div>
                        <h3 class="qpm-title">Pilih Jenis Pemeriksaan</h3>
                        <p class="qpm-subtitle">Tentukan pilihan sebelum melanjutkan proses pasien.</p>
                    </div>
                    <button type="button" class="qpm-close" data-qpm-close>&times;</button>
                </div>
                <div class="qpm-card">
                    <img src="{{ asset('assets/img/logo.png') }}" class="qpm-avatar" data-qpm-avatar alt="Avatar pasien">
                    <div>
                        <div style="font-size:12px;color:#64748b;font-weight:700">Pasien</div>
                        <p class="qpm-name" data-qpm-name>-</p>
                        <p class="qpm-meta" data-qpm-meta>-</p>
                        <div class="qpm-line">HPL: <b data-qpm-hpl>-</b></div>
                    </div>
                </div>
                <div class="qpm-footer">
                    Pemeriksaan Lanjutan
                    <div style="margin-top:4px;font-weight:700;color:#64748b">Lanjut pemeriksaan berkala ke menu ANC/INC/PNC dan layanan lainnya.</div>
                </div>
            </div>
        </div>

        @include("staff.visits.partials.form-data-pasien")
        <div id="pelayanan-anc-modal" class="siria-screening-modal siria-anc-modal" data-anc-modal hidden>
            <div class="siria-screening-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="pelayanan-anc-title" tabindex="-1" data-anc-modal-dialog>
                <div class="siria-accepted-head">
                    <div>
                        <h3 class="judul-modal" id="pelayanan-anc-title">Pemeriksaan ANC Ibu Hamil</h3>
                        <p class="deksripsimodal">Lengkapi data pemeriksaan ANC secara berurutan.</p>
                    </div>
                    <button
                        type="button"
                        class="siria-path-modal-close"
                        data-anc-modal-close
                        aria-label="Tutup modal"
                    >&times;</button>
                </div>
                <div class="siria-screening-shell" aria-live="polite">
                    <div class="siria-screening-context-card">
                        <div class="siria-screening-context-left">
                            <div class="siria-screening-context-head">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="Avatar pasien" class="siria-screening-context-avatar" data-anc-context-avatar>
                                <div>
                                    <p class="siria-screening-context-kicker">Pasien</p>
                                    <p class="siria-screening-context-name" data-anc-context-name>Ny. S</p>
                                    <p class="siria-screening-context-meta"><span data-anc-context-uk>28 Minggu</span> • <span data-anc-context-risk>Rendah</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="siria-screening-context-right">
                            <span class="siria-anc-visit-chip">Kunjungan <span data-anc-context-visit style="margin-left:.22rem;">Ke-1</span></span>
                        </div>
                    </div>
                    <nav class="siria-screening-menu" aria-label="Tahapan pemeriksaan ANC">
                        <button type="button" class="siria-screening-menu-btn is-active" data-anc-tab-target="keluhan" aria-selected="true">
                            <span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-comment-medical"></i></span>
                            <span><span class="siria-screening-menu-title">1. Keluhan</span><span class="siria-screening-menu-text">Keluhan hari ini</span></span>
                        </button>
                        <button type="button" class="siria-screening-menu-btn" data-anc-tab-target="tanda-bahaya" aria-selected="false">
                            <span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-triangle-exclamation"></i></span>
                            <span><span class="siria-screening-menu-title">2. Tanda Bahaya</span><span class="siria-screening-menu-text">Skrining risiko cepat</span></span>
                        </button>
                        <button type="button" class="siria-screening-menu-btn" data-anc-tab-target="pemeriksaan" aria-selected="false">
                            <span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-stethoscope"></i></span>
                            <span><span class="siria-screening-menu-title">3. Pemeriksaan 10T</span><span class="siria-screening-menu-text">Input parameter ANC</span></span>
                        </button>
                        <button type="button" class="siria-screening-menu-btn" data-anc-tab-target="catatan" aria-selected="false">
                            <span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-notes-medical"></i></span>
                            <span><span class="siria-screening-menu-title">4. Catatan</span><span class="siria-screening-menu-text">Temu wicara</span></span>
                        </button>
                        <button type="button" class="siria-screening-menu-btn" data-anc-tab-target="resep-tindakan" aria-selected="false">
                            <span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-pills"></i></span>
                            <span><span class="siria-screening-menu-title">5. Resep & Tindakan</span><span class="siria-screening-menu-text">Terapi dan tindakan</span></span>
                        </button>
                        <button type="button" class="siria-screening-menu-btn" data-anc-tab-target="soap" aria-selected="false">
                            <span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-file-medical"></i></span>
                            <span><span class="siria-screening-menu-title">6. Ringkasan SOAP</span><span class="siria-screening-menu-text">Otomatis sebelum simpan</span></span>
                        </button>
                    </nav>

                    <div class="siria-screening-content">
                    <section class="siria-screening-panel is-active" data-anc-tab-panel="keluhan">
                        <div class="siria-screening-card">
                            <div class="siria-screening-point-list is-kehamilan-core">
                                <div class="siria-screening-point-item is-full">
                                    <span class="siria-screening-point-no">1</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Apa keluhan ibu hari ini?</p>
                                        <textarea class="cb-register-textarea" rows="3" placeholder="Tuliskan keluhan atau kondisi yang sedang dirasakan..." data-anc-complaint-input></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="siria-screening-panel" data-anc-tab-panel="tanda-bahaya">
                        <div class="siria-screening-card">
                            <p class="siria-screening-row-label" style="margin:0 0 .62rem;">Skrining Tanda Bahaya</p>
                            <div class="siria-screening-check-grid">
                                <label class="siria-screening-check"><input type="checkbox"><span>Perdarahan</span></label>
                                <label class="siria-screening-check"><input type="checkbox"><span>Air ketuban keluar</span></label>
                                <label class="siria-screening-check"><input type="checkbox"><span>Sakit kepala hebat</span></label>
                                <label class="siria-screening-check"><input type="checkbox"><span>Penglihatan kabur</span></label>
                                <label class="siria-screening-check"><input type="checkbox"><span>Sesak napas</span></label>
                                <label class="siria-screening-check"><input type="checkbox"><span>Janin tidak bergerak</span></label>
                            </div>
                        </div>
                    </section>
                    <section class="siria-screening-panel" data-anc-tab-panel="pemeriksaan">
                        <div class="siria-screening-card">
                            <div class="siria-screening-point-list is-kehamilan-core">
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">1</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Berat badan (kg)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="58" data-stepper-value data-anc-weight-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">2</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Tinggi badan (cm)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="152" data-stepper-value data-anc-height-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">3</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Sistol</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="120" data-stepper-value data-anc-systolic-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">4</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Diastol</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="80" data-stepper-value data-anc-diastolic-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">5</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">LiLA (cm)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="24" data-stepper-value data-anc-lila-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">6</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">TFU (cm)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="28" data-stepper-value data-anc-tfu-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">7</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">DJJ (x/menit)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="140" data-stepper-value data-anc-djj-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item">
                                    <span class="siria-screening-point-no">8</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Konsumsi Tablet Fe</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="30" data-stepper-value data-anc-tablet-fe-input>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-point-item is-full anc-tt-row">
                                    <span class="siria-screening-point-no">9</span>
                                    <div class="siria-screening-row">
                                        <p class="siria-screening-row-label">Status Imunisasi TT (0-5)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-stepper-max="5" data-anc-stepper>
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="hidden" value="0" data-stepper-value data-anc-immunization-tt>
                                            <input type="text" value="TT0 - Belum imunisasi TT/Td" data-anc-immunization-tt-display readonly>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="siria-screening-panel" data-anc-tab-panel="catatan">
                        <div class="siria-screening-card">
                            <div class="siria-screening-row" style="margin-bottom:.62rem;">
                                <p class="siria-screening-row-label">Tatalaksana Kasus</p>
                                <textarea class="siria-screening-textarea" rows="6" placeholder="Tulis tatalaksana kasus" data-anc-case-note-input></textarea>
                            </div>
                            <div class="siria-screening-row">
                                <p class="siria-screening-row-label">Temu Wicara</p>
                                <textarea class="siria-screening-textarea" rows="6" placeholder="Tulis temu wicara" data-anc-temu-wicara-input></textarea>
                            </div>
                        </div>
                    </section>
                    <section class="siria-screening-panel" data-anc-tab-panel="resep-tindakan">
                        <div class="siria-screening-card">
                            <div class="siria-screening-row anc-rx-section">
                                <p class="siria-screening-row-label">Resep Obat</p>
                                <div class="anc-rx-head">
                                    <div>Nama Obat</div>
                                    <div>Jumlah</div>
                                    <div>Dosis</div>
                                    <div class="is-center">Aksi</div>
                                </div>
                                <div data-anc-prescription-list class="anc-rx-list">
                                    <div data-anc-prescription-row class="anc-rx-row">
                                        <div class="siria-screening-input-wrap"><input type="text" placeholder="cnth: Fe" data-anc-rx-name></div>
                                        <div class="siria-screening-input-wrap"><input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="3" placeholder="cnth: 30" data-anc-rx-qty></div>
                                        <div class="anc-rx-dose-wrap" data-anc-dose-picker>
                                            <input type="hidden" value="" data-anc-rx-dose>
                                            <button type="button" class="anc-dose-trigger" data-anc-dose-trigger aria-haspopup="listbox" aria-expanded="false">
                                                <span class="anc-dose-trigger-label"><i class="anc-dose-dot" aria-hidden="true"></i><span data-anc-dose-label>Pilih dosis</span></span>
                                                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        <button type="button" class="siria-screening-stepper-btn anc-rx-remove" data-anc-rx-remove aria-label="Hapus baris">×</button>
                                    </div>
                                </div>
                                <div class="anc-rx-actions">
                                    <button type="button" class="siria-screening-stepper-btn is-active" data-anc-rx-add>+ Tambah Obat</button>
                                </div>
                                <div class="siria-screening-row anc-rx-note">
                                    <p class="siria-screening-row-label">Catatan Obat</p>
                                    <textarea class="siria-screening-textarea cb-register-textarea" rows="3" placeholder="cnth: diminum sesudah makan" data-anc-prescription-note></textarea>
                                </div>
                            </div>
                            <div class="anc-dose-overlay" data-anc-dose-overlay hidden>
                                <div class="anc-dose-popup" role="dialog" aria-modal="true" aria-label="Pilih dosis obat">
                                    <p class="anc-dose-popup-title" data-anc-dose-popup-title>Pilih dosis untuk obat</p>
                                    <div class="anc-dose-popup-list" data-anc-dose-popup-list role="listbox"></div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="siria-screening-panel" data-anc-tab-panel="soap">
                        <div class="siria-screening-card">
                            <div class="siria-screening-row" style="margin-bottom:.62rem;">
                                <p class="siria-screening-row-label">S - Subjective</p>
                                <textarea class="siria-screening-textarea cb-register-textarea" rows="3" data-anc-soap-subjective></textarea>
                            </div>
                            <div class="siria-screening-row" style="margin-bottom:.62rem;">
                                <p class="siria-screening-row-label">O - Objective</p>
                                <textarea class="siria-screening-textarea cb-register-textarea" rows="4" data-anc-soap-objective></textarea>
                            </div>
                            <div class="siria-screening-row" style="margin-bottom:.62rem;">
                                <p class="siria-screening-row-label">A - Assessment</p>
                                <textarea class="siria-screening-textarea cb-register-textarea" rows="3" data-anc-soap-assessment></textarea>
                            </div>
                            <div class="siria-screening-row">
                                <p class="siria-screening-row-label">P - Plan</p>
                                <textarea class="siria-screening-textarea cb-register-textarea" rows="4" data-anc-soap-plan></textarea>
                            </div>
                        </div>
                    </section>

                    </div>
                    <div class="siria-screening-pagination">
                        <button type="button" class="siria-screening-pagination-btn is-secondary" data-anc-tab-prev>Sebelumnya</button>
                        <button type="button" class="siria-screening-pagination-btn" data-anc-tab-next>Berikutnya</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="siria-accepted-modal" data-accept-schedule-modal hidden>
            <div class="siria-schedule-dialog" role="dialog" aria-modal="true" aria-label="Atur jadwal kunjungan pasien">
                <div class="siria-accept-page-topbar">
                    <button
                        type="button"
                        class="siria-mobile-flow-back"
                        data-accept-schedule-back
                        aria-label="Kembali"
                    ><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Kembali</span></button>
                    <h3 class="siria-schedule-title siria-mobile-flow-title">Atur Jadwal Kunjungan</h3>
                </div>
                <h3 class="judul-modal">Atur Jadwal Kunjungan</h3>
                <p class="deksripsimodal">Tentukan hari dan jam kunjungan sebelum menerima permintaan pasien.</p>
                <div class="siria-schedule-patient is-visit-modern">
                    <div class="siria-schedule-pane">
                        <p class="siria-schedule-pane-title">Data Pasien</p>
                        <div class="siria-schedule-patient-head">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Avatar pasien" class="siria-schedule-patient-avatar" data-accept-patient-avatar>
                            <div>
                                <p class="siria-schedule-patient-name" data-accept-patient-name>-</p>
                                <p class="siria-schedule-patient-inline-meta" data-accept-patient-inline-meta>-</p>
                            </div>
                        </div>
                    </div>
                    <div class="siria-schedule-pane">
                        <p class="siria-schedule-pane-title">Jadwal Pilihan Pasien</p>
                        <div class="siria-schedule-pick-grid">
                            <div class="siria-schedule-pick-row">
                                <span class="siria-schedule-pick-label">Hari</span>
                                <span class="siria-schedule-pick-value" data-accept-picked-day>-</span>
                            </div>
                            <div class="siria-schedule-pick-row">
                                <span class="siria-schedule-pick-label">Tanggal</span>
                                <span class="siria-schedule-pick-value" data-accept-picked-date>-</span>
                            </div>
                            <div class="siria-schedule-pick-row">
                                <span class="siria-schedule-pick-label">Waktu</span>
                                <span class="siria-schedule-pick-value" data-accept-picked-time>-</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="siria-picker-title"><i class="fa-solid fa-calendar-days"></i> Pilih Tanggal Kunjungan</div>
                <div class="siria-day-grid">
                    <button type="button" class="siria-picker-card" data-accept-day-option data-day-value="Hari Ini">
                        <span class="siria-picker-card-title">Hari Ini</span>
                        <span class="siria-picker-card-sub" data-day-caption-today>-</span>
                    </button>
                    <button type="button" class="siria-picker-card" data-accept-day-option data-day-value="Besok">
                        <span class="siria-picker-card-title">Besok</span>
                        <span class="siria-picker-card-sub" data-day-caption-tomorrow>-</span>
                    </button>
                </div>
                <div class="siria-picker-title"><i class="fa-regular fa-clock"></i> Pilih Jam Kunjungan</div>
                <div class="siria-time-panel">
                    <div class="siria-time-wheel-wrap">
                        <div class="siria-time-wheel">
                            <button type="button" class="siria-time-step" data-time-hour-step="up">▲</button>
                            <div class="siria-time-value" data-time-hour-value>21</div>
                            <button type="button" class="siria-time-step" data-time-hour-step="down">▼</button>
                        </div>
                        <div class="siria-time-colon">:</div>
                        <div class="siria-time-wheel">
                            <button type="button" class="siria-time-step" data-time-minute-step="up">▲</button>
                            <div class="siria-time-value" data-time-minute-value>30</div>
                            <button type="button" class="siria-time-step" data-time-minute-step="down">▼</button>
                        </div>
                    </div>
                </div>
                <input type="hidden" data-accept-schedule-day value="">
                <input type="hidden" data-accept-schedule-date value="">
                <input type="hidden" data-accept-schedule-time value="">
                <div class="siria-schedule-note-field">
                    <label for="accept-schedule-change-note"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>Catatan perubahan jadwal (opsional)</label>
                    <textarea id="accept-schedule-change-note" data-accept-schedule-change-note placeholder="Tambahkan catatan jika jadwal diubah."></textarea>
                </div>
                <div class="siria-schedule-actions">
                    <button type="button" class="siria-schedule-btn is-soft" data-accept-schedule-cancel>Batal</button>
                    <button type="button" class="siria-schedule-btn is-primary" data-accept-schedule-submit>Atur Jadwal</button>
                </div>
            </div>
        </div>
        <div class="siria-accepted-modal" data-reject-modal hidden>
            <div class="siria-schedule-dialog" role="dialog" aria-modal="true" aria-label="Tolak atau batalkan permintaan pasien">
                <button type="button" class="siria-schedule-close" data-reject-close aria-label="Tutup modal tolak">&times;</button>
                <h3 class="siria-schedule-title" data-reject-title>Tolak Permintaan</h3>
                <p class="siria-schedule-subtitle" data-reject-subtitle>Tuliskan penjelasan singkat untuk pasien.</p>
                <div class="siria-schedule-patient">
                    <div class="siria-schedule-patient-head">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Avatar pasien" class="siria-schedule-patient-avatar" data-reject-patient-avatar>
                        <p class="siria-schedule-patient-name" data-reject-patient-name>-</p>
                    </div>
                </div>
                <div class="siria-reject-field">
                    <label for="reject-note-input">Penjelasan</label>
                    <textarea id="reject-note-input" data-reject-note-input placeholder="Contoh: Jadwal penuh hari ini, silakan daftar ulang untuk besok pagi."></textarea>
                </div>
                <div class="siria-schedule-actions">
                    <button type="button" class="siria-schedule-btn is-soft" data-reject-cancel>Batal</button>
                    <button type="button" class="siria-schedule-btn is-primary" data-reject-submit>Kirim</button>
                </div>
            </div>
        </div>

        <div
            class="siria-accepted-modal siria-path-modal"
            data-screening-path-modal
            hidden
        >
            <button
                type="button"
                class="siria-path-backdrop"
                aria-label="Tutup pilihan pemeriksaan"
            ></button>
            <div class="siria-accepted-dialog" role="dialog" aria-modal="true" aria-label="Pilih jalur pemeriksaan">
                <div class="siria-accepted-head">
                    <div>
                        <h3 class="judul-modal">Lanjutkan Proses Pelayanan</h3>
                        <p class="deksripsimodal">Pilih tindakan yang ingin dilakukan untuk pasien ini.</p>
                    </div>
                    <button
                        type="button"
                        class="siria-path-modal-close"
                        data-screening-path-close
                        aria-label="Tutup modal"
                    >&times;</button>
                </div>
                <section class="siria-screening-content">
                    <div class="siria-screening-card">
                        <div class="siria-path-patient-card">
                            <div class="siria-path-patient-left">
                                <div class="siria-schedule-patient-head">
                                    <img src="{{ asset('assets/img/logo.png') }}" alt="Avatar pasien" class="siria-schedule-patient-avatar" data-screening-context-patient-avatar>
                                    <div>
                                        <p class="siria-path-patient-kicker">Pasien</p>
                                        <p class="siria-schedule-patient-name" data-screening-context-patient-name>-</p>
                                        <p class="siria-schedule-patient-inline-meta" data-screening-context-patient-meta>-</p>
                                    </div>
                                </div>
                            </div>
                            <div class="siria-path-patient-right">
                                <div class="siria-path-patient-cta-row" style="margin-top:.55rem;">
                                    <button
                                        id="siria-screening-now-cta-main"
                                        type="button"
                                        class="siria-path-patient-cta is-visible"
                                        data-screening-now-cta
                                    >
                                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Kehamilan
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="siria-path-last-result" data-screening-last-result hidden>
                            <p class="siria-path-last-result-title">Hasil skrining terakhir</p>
                            <div class="siria-path-last-result-row">
                                <span class="siria-path-last-result-pill" data-screening-last-result-pill>Risiko rendah</span>
                                <span class="siria-path-last-result-date" data-screening-last-result-date>-</span>
                            </div>
                            <p class="siria-path-last-result-note" data-screening-last-result-note>-</p>
                        </div>
                        <div class="siria-path-pregnancy-list" data-path-pregnancy-list>
                            <p class="siria-path-pregnancy-empty">Belum ada riwayat kehamilan.</p>
                        </div>
                        <section class="siria-path-services-card" aria-label="Menu layanan lanjutan">
                            <div class="siria-path-services-head">
                                <h4 class="siria-path-services-title">Menu Layanan</h4>
                            </div>
                            <div class="siria-path-services-grid">
                                <button type="button" class="siria-path-service-item" data-open-anc-modal>
                                    <span class="siria-path-service-top">
                                        <i class="fa-solid fa-person-pregnant siria-path-service-icon" aria-hidden="true"></i>
                                    </span>
                                    <span class="siria-path-service-label">Antenatal Care</span>
                                </button>
                                <div class="siria-path-service-item is-coming-soon" aria-disabled="true">
                                    <span class="siria-path-service-ribbon">Coming Soon</span>
                                    <span class="siria-path-service-top">
                                        <i class="fa-solid fa-hand-holding-medical siria-path-service-icon" aria-hidden="true"></i>
                                    </span>
                                    <span class="siria-path-service-label">Intranatal Care</span>
                                </div>
                                <div class="siria-path-service-item is-coming-soon" aria-disabled="true">
                                    <span class="siria-path-service-ribbon">Coming Soon</span>
                                    <span class="siria-path-service-top">
                                        <i class="fa-solid fa-person-breastfeeding siria-path-service-icon" aria-hidden="true"></i>
                                    </span>
                                    <span class="siria-path-service-label">Postnatal Care</span>
                                </div>
                                <div class="siria-path-service-item is-coming-soon" aria-disabled="true">
                                    <span class="siria-path-service-ribbon">Coming Soon</span>
                                    <span class="siria-path-service-top">
                                        <i class="fa-solid fa-baby siria-path-service-icon" aria-hidden="true"></i>
                                    </span>
                                    <span class="siria-path-service-label">Newborn Care</span>
                                </div>
                                <div class="siria-path-service-item is-coming-soon" aria-disabled="true">
                                    <span class="siria-path-service-ribbon">Coming Soon</span>
                                    <span class="siria-path-service-top">
                                        <i class="fa-solid fa-shield-heart siria-path-service-icon" aria-hidden="true"></i>
                                    </span>
                                    <span class="siria-path-service-label">Family Planning</span>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>
            </div>
        </div>

        <div id="pelayanan-hamil-modal" class="siria-pregnancy-modal" data-pregnancy-modal hidden>
            <div class="siria-pregnancy-dialog" role="dialog" aria-modal="true" aria-labelledby="pelayanan-hamil-title" tabindex="-1" data-pregnancy-dialog>
                <header class="siria-pregnancy-header">
                    <div>
                        <div class="siria-pregnancy-kicker">Menu Hamil / Pelayanan ANC</div>
                        <div id="pelayanan-hamil-title" class="siria-pregnancy-title">Pelayanan Hamil dan Skrining Risiko Kehamilan</div>
                        <div class="siria-pregnancy-subtitle">Akses pendaftaran, data pasien, ANC, skrining, rujukan, jadwal kontrol, dan laporan dari satu panel.</div>
                    </div>
                    <button type="button" class="siria-pregnancy-close" aria-label="Tutup modal Hamil" data-pregnancy-modal-close>&times;</button>
                </header>

                <div class="siria-pregnancy-shell">
                    <aside class="siria-pregnancy-rail" aria-label="Struktur menu ANC">
                        <section class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-card-title">Menu Utama Aplikasi</div>
                            <div class="siria-pregnancy-menu-list">
                                <a href="{{ route('bidan.dashboard') }}" class="siria-pregnancy-menu-item">Dashboard</a>
                                <a href="{{ route('staff.patients.create') }}" class="siria-pregnancy-menu-item">Pendaftaran Pasien</a>
                                <a href="{{ route('staff.patients.index', ['status' => 'aktif', 'kehamilan' => 'aktif']) }}" class="siria-pregnancy-menu-item">Data Pasien</a>
                                <button type="button" class="siria-pregnancy-menu-item is-active" data-pregnancy-action="anc">Pelayanan ANC</button>
                                <button type="button" class="siria-pregnancy-menu-item is-active" data-pregnancy-action="screening" data-screening-target="risiko">Skrining Risiko Kehamilan</button>
                                <a href="{{ route('staff.results.index') }}" class="siria-pregnancy-menu-item">Rekam Medis</a>
                                <a href="{{ route('staff.schedules.index') }}" class="siria-pregnancy-menu-item">Jadwal Kunjungan</a>
                                <button type="button" class="siria-pregnancy-menu-item" data-pregnancy-action="screening" data-screening-target="rujukan">Rujukan</button>
                                <a href="{{ route('reports.index') }}" class="siria-pregnancy-menu-item">Laporan</a>
                            </div>
                        </section>

                        <section class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-card-title">Struktur Pelayanan ANC</div>
                            <div class="siria-pregnancy-tree">
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-scroll-target="#hamil-identifikasi">Pemeriksaan Awal</button>
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-scroll-target="#hamil-data-anc">Data Subjektif</button>
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-scroll-target="#hamil-data-anc">Data Objektif</button>
                                <button type="button" class="siria-pregnancy-tree-item is-active" data-pregnancy-action="screening" data-screening-target="risiko">Skrining Risiko Kehamilan</button>
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-action="anc">Pemeriksaan Obstetri</button>
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-action="screening" data-screening-target="edukasi">Edukasi</button>
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-action="anc">Terapi</button>
                                <button type="button" class="siria-pregnancy-tree-item" data-pregnancy-action="screening" data-screening-target="rujukan">Rujukan</button>
                                <a href="{{ route('staff.schedules.index') }}" class="siria-pregnancy-tree-item">Jadwal Kontrol</a>
                            </div>
                        </section>

                        <section class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-card-title">Menu Skrining Risiko</div>
                            <div class="siria-pregnancy-tree">
                                <button type="button" class="siria-pregnancy-tree-item is-active" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-anemia-kek">Anemia & KEK</button>
                                <button type="button" class="siria-pregnancy-tree-item is-active" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-preeclampsia">Preeklamsia</button>
                                <button type="button" class="siria-pregnancy-tree-item is-active" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-diabetes">Diabetes Gestasional</button>
                                <button type="button" class="siria-pregnancy-tree-item is-active" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-pregnancy-risk">Risiko Tinggi Kehamilan</button>
                                <button type="button" class="siria-pregnancy-tree-item is-active" data-pregnancy-action="screening" data-screening-target="rujukan">Rekomendasi Rujukan</button>
                            </div>
                        </section>
                    </aside>

                    <main class="siria-pregnancy-main">
                        <section id="hamil-identifikasi" class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-section-head">
                                <div>
                                    <div class="siria-pregnancy-card-title">Identifikasi Pasien</div>
                                    <div class="siria-pregnancy-card-text">Pilih jalur layanan sesuai status pasien saat datang ke ANC.</div>
                                </div>
                                <span class="siria-pregnancy-tag">Pasien datang</span>
                            </div>
                            <div class="siria-pregnancy-mode-grid">
                                <button type="button" class="siria-pregnancy-mode-btn is-active" data-pregnancy-mode-target="new" aria-selected="true">
                                    <span class="siria-pregnancy-mode-label">Pasien Baru</span>
                                    <span class="siria-pregnancy-mode-text">Pendaftaran, identitas lengkap, rekam medis baru, lalu ANC dan skrining wajib.</span>
                                </button>
                                <button type="button" class="siria-pregnancy-mode-btn" data-pregnancy-mode-target="returning" aria-selected="false">
                                    <span class="siria-pregnancy-mode-label">Pasien Lama</span>
                                    <span class="siria-pregnancy-mode-text">Cari pasien, lihat riwayat, cek perlu skrining ulang, lanjut ANC rutin.</span>
                                </button>
                            </div>
                        </section>

                        <section class="siria-pregnancy-mode-panel is-active" data-pregnancy-mode-panel="new">
                            <section id="hamil-pasien-baru" class="siria-pregnancy-card is-padded">
                                <div class="siria-pregnancy-section-head">
                                    <div>
                                        <div class="siria-pregnancy-card-title">Alur Pasien Baru</div>
                                        <div class="siria-pregnancy-card-text">Dari pendaftaran sampai jadwal kunjungan berikutnya.</div>
                                    </div>
                                    <span class="siria-pregnancy-tag">Skrining wajib</span>
                                </div>
                                <div class="siria-pregnancy-flow">
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">1</span><span>Pasien datang ke layanan ANC dan petugas membuat pendaftaran pasien baru.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">2</span><span>Input identitas, obstetri dasar, HPHT, HPL, dan usia kehamilan.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">3</span><span>Sistem membuat nomor rekam medis otomatis dan membuka pelayanan ANC.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">4</span><span>Bidan mengisi data subjektif dan objektif, lalu sistem membuka skrining risiko kehamilan.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">5</span><span>Hasil risiko, rekomendasi, rujukan bila perlu, dan jadwal kontrol tersimpan di rekam medis.</span></div>
                                </div>
                            </section>
                        </section>

                        <section class="siria-pregnancy-mode-panel" data-pregnancy-mode-panel="returning">
                            <section id="hamil-pasien-lama" class="siria-pregnancy-card is-padded">
                                <div class="siria-pregnancy-section-head">
                                    <div>
                                        <div class="siria-pregnancy-card-title">Alur Pasien Lama</div>
                                        <div class="siria-pregnancy-card-text">Kontrol ulang dengan riwayat dan evaluasi kebutuhan skrining ulang.</div>
                                    </div>
                                    <span class="siria-pregnancy-tag">Cek perubahan risiko</span>
                                </div>
                                <div class="siria-pregnancy-flow">
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">1</span><span>Cari pasien berdasarkan No. RM, NIK, nama, atau nomor HP.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">2</span><span>Tampilkan riwayat ANC, skrining terakhir, Hb, LiLA, BB/IMT, TD, GDS, dan rujukan.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">3</span><span>Bidan mengisi ulang data subjektif dan objektif kunjungan saat ini.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">4</span><span>Sistem skrining ulang bila trimester berubah, keluhan baru, TD/Hb/LiLA/BB/GDS memburuk, atau ada tanda bahaya.</span></div>
                                    <div class="siria-pregnancy-flow-step"><span class="siria-pregnancy-step-no">5</span><span>Sistem membandingkan risiko: membaik, tetap, atau memburuk, lalu memberi rekomendasi tindak lanjut.</span></div>
                                </div>
                            </section>
                        </section>

                        <section class="siria-pregnancy-summary-grid">
                            <section id="hamil-identitas-kehamilan" class="siria-pregnancy-card is-padded">
                                <div class="siria-pregnancy-section-head">
                                    <div>
                                        <div class="siria-pregnancy-card-title">Data Identitas dan Kehamilan</div>
                                        <div class="siria-pregnancy-card-text">Ringkasan input pendaftaran dan data kehamilan pasien.</div>
                                    </div>
                                    <span class="siria-pregnancy-tag">Nomor RM otomatis</span>
                                </div>
                                <div class="siria-pregnancy-form-grid">
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">NIK</div><div class="siria-pregnancy-value">3174********0001</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Nama ibu</div><div class="siria-pregnancy-value">Pasien ANC</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Umur</div><div class="siria-pregnancy-value">28 tahun</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Nomor HP</div><div class="siria-pregnancy-value">08xxxxxxxxxx</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Alamat</div><div class="siria-pregnancy-value">Wilayah kerja</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Nama suami</div><div class="siria-pregnancy-value">Terisi</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">GPA</div><div class="siria-pregnancy-value">G2 P1 A0</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">HPHT / HPL</div><div class="siria-pregnancy-value">Terhitung</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Usia kehamilan</div><div class="siria-pregnancy-value">24 minggu</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">No. RM</div><div class="siria-pregnancy-value">RM-20260514-00001</div></div>
                                </div>
                            </section>

                            <section id="hamil-riwayat-pasien" class="siria-pregnancy-card is-padded">
                                <div class="siria-pregnancy-section-head">
                                    <div>
                                        <div class="siria-pregnancy-card-title">Riwayat Pasien Lama</div>
                                        <div class="siria-pregnancy-card-text">Ringkasan data pembanding sebelum skrining ulang.</div>
                                    </div>
                                    <span class="siria-pregnancy-tag">Histori ANC</span>
                                </div>
                                <div class="siria-pregnancy-compare">
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Skrining terakhir</div><div class="siria-pregnancy-value">Risiko sedang</div><div class="siria-pregnancy-mini">Trimester 2</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Hb / LiLA</div><div class="siria-pregnancy-value">10.8 / 23.2</div><div class="siria-pregnancy-mini">Perlu pantau</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">BB / IMT</div><div class="siria-pregnancy-value">54 kg / 20.7</div><div class="siria-pregnancy-mini">Kenaikan dipantau</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">TD / GDS</div><div class="siria-pregnancy-value">132/84 / 126</div><div class="siria-pregnancy-mini">Naik ringan</div></div>
                                    <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Riwayat rujukan</div><div class="siria-pregnancy-value">Tidak ada</div><div class="siria-pregnancy-mini">Belum pernah dirujuk</div></div>
                                </div>
                            </section>
                        </section>

                        <section id="hamil-data-anc" class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-section-head">
                                <div>
                                    <div class="siria-pregnancy-card-title">Data Subjektif dan Objektif ANC</div>
                                    <div class="siria-pregnancy-card-text">Checklist ringkas agar bidan cepat mengisi pemeriksaan.</div>
                                </div>
                                <span class="siria-pregnancy-tag">Pemeriksaan ulang</span>
                            </div>
                            <div class="siria-pregnancy-summary-grid">
                                <div>
                                    <div class="siria-pregnancy-label">Data subjektif</div>
                                    <div class="siria-pregnancy-chip-list is-spaced">
                                        <span class="siria-pregnancy-chip">Keluhan utama</span>
                                        <span class="siria-pregnancy-chip">Pusing</span>
                                        <span class="siria-pregnancy-chip">Lemas</span>
                                        <span class="siria-pregnancy-chip">Sakit kepala</span>
                                        <span class="siria-pregnancy-chip">Penglihatan kabur</span>
                                        <span class="siria-pregnancy-chip">Nyeri ulu hati</span>
                                        <span class="siria-pregnancy-chip">Perdarahan</span>
                                        <span class="siria-pregnancy-chip">Mual muntah</span>
                                        <span class="siria-pregnancy-chip">Gerakan janin</span>
                                        <span class="siria-pregnancy-chip">Riwayat penyakit</span>
                                        <span class="siria-pregnancy-chip">Riwayat obstetri</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="siria-pregnancy-label">Data objektif</div>
                                    <div class="siria-pregnancy-chip-list is-spaced">
                                        <span class="siria-pregnancy-chip">Tekanan darah</span>
                                        <span class="siria-pregnancy-chip">Nadi</span>
                                        <span class="siria-pregnancy-chip">Suhu</span>
                                        <span class="siria-pregnancy-chip">Respirasi</span>
                                        <span class="siria-pregnancy-chip">BB/TB</span>
                                        <span class="siria-pregnancy-chip">LiLA</span>
                                        <span class="siria-pregnancy-chip">IMT otomatis</span>
                                        <span class="siria-pregnancy-chip">TFU</span>
                                        <span class="siria-pregnancy-chip">DJJ</span>
                                        <span class="siria-pregnancy-chip">Edema</span>
                                        <span class="siria-pregnancy-chip">Hb</span>
                                        <span class="siria-pregnancy-chip">Protein urine</span>
                                        <span class="siria-pregnancy-chip">GDS</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section id="hamil-skrining-risiko" class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-section-head">
                                <div>
                                    <div class="siria-pregnancy-card-title">Skrining Risiko Kehamilan</div>
                                    <div class="siria-pregnancy-card-text">Sistem membuka skrining otomatis untuk pasien baru atau pasien lama yang memenuhi kriteria skrining ulang.</div>
                                </div>
                                <span class="siria-pregnancy-tag">Sudah / belum diskrining</span>
                            </div>
                            <div class="siria-pregnancy-module-grid">
                                <button type="button" class="siria-pregnancy-module" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-anemia-kek"><div class="siria-pregnancy-label">Anemia & KEK</div><div class="siria-pregnancy-value">Hb, LiLA, BB/TB, IMT</div><div class="siria-pregnancy-mini">Hb rendah, LiLA &lt;23,5, IMT &lt;18,5.</div></button>
                                <button type="button" class="siria-pregnancy-module" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-preeclampsia"><div class="siria-pregnancy-label">Preeklamsia</div><div class="siria-pregnancy-value">TD & protein urine</div><div class="siria-pregnancy-mini">TD >=140/90 atau protein urine positif.</div></button>
                                <button type="button" class="siria-pregnancy-module" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-diabetes"><div class="siria-pregnancy-label">Diabetes Gestasional</div><div class="siria-pregnancy-value">GDS & faktor risiko</div><div class="siria-pregnancy-mini">Gula darah sewaktu meningkat.</div></button>
                                <button type="button" class="siria-pregnancy-module" data-pregnancy-action="screening" data-screening-target="risiko" data-screening-focus="#screening-pregnancy-risk"><div class="siria-pregnancy-label">Risiko Tinggi</div><div class="siria-pregnancy-value">Riwayat obstetri</div><div class="siria-pregnancy-mini">SC, perdarahan, hipertensi, ganda, TB pendek.</div></button>
                                <button type="button" class="siria-pregnancy-module" data-pregnancy-action="screening" data-screening-target="rujukan"><div class="siria-pregnancy-label">Rujukan</div><div class="siria-pregnancy-value">Tanda bahaya</div><div class="siria-pregnancy-mini">Perdarahan, kejang, sesak berat, Hb &lt;7.</div></button>
                            </div>
                            <div class="siria-pregnancy-rule-list">
                                <div class="siria-pregnancy-rule"><i class="fas fa-check-circle"></i><span>Jika trimester berubah, keluhan baru, TD meningkat, Hb turun, LiLA rendah, BB tidak naik, GDS meningkat, atau muncul tanda bahaya, sistem menyarankan skrining ulang.</span></div>
                                <div class="siria-pregnancy-rule"><i class="fas fa-check-circle"></i><span>Jika tidak ada kriteria skrining ulang, sistem melanjutkan ke pelayanan ANC rutin dan tetap menampilkan hasil skrining terakhir.</span></div>
                            </div>
                        </section>

                        <section id="hamil-hasil-risiko" class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-section-head">
                                <div>
                                    <div class="siria-pregnancy-card-title">Hasil Risiko dan Rekomendasi</div>
                                    <div class="siria-pregnancy-card-text">Status warna mengikuti kategori risiko klinis.</div>
                                </div>
                                <span class="siria-pregnancy-tag">Output sistem</span>
                            </div>
                            <div class="siria-pregnancy-status-grid">
                                <article class="siria-pregnancy-status is-low"><div class="siria-pregnancy-label">Risiko rendah</div><div class="siria-pregnancy-value">ANC rutin</div><div class="siria-pregnancy-mini">Edukasi, TTD, nutrisi, jadwal kontrol reguler.</div></article>
                                <article class="siria-pregnancy-status is-medium"><div class="siria-pregnancy-label">Risiko sedang</div><div class="siria-pregnancy-value">Pemantauan ketat</div><div class="siria-pregnancy-mini">Pemeriksaan lanjutan, kontrol lebih cepat, evaluasi ulang.</div></article>
                                <article class="siria-pregnancy-status is-high"><div class="siria-pregnancy-label">Risiko tinggi</div><div class="siria-pregnancy-value">Rujukan</div><div class="siria-pregnancy-mini">Buat rujukan bila ada indikasi klinis atau tanda bahaya.</div></article>
                            </div>
                            <div class="siria-pregnancy-compare is-spaced">
                                <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Perubahan risiko</div><div class="siria-pregnancy-value">Membaik</div><div class="siria-pregnancy-mini">Skor turun dari kunjungan sebelumnya.</div></div>
                                <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Perubahan risiko</div><div class="siria-pregnancy-value">Tetap</div><div class="siria-pregnancy-mini">Tidak ada perubahan kategori.</div></div>
                                <div class="siria-pregnancy-field"><div class="siria-pregnancy-label">Perubahan risiko</div><div class="siria-pregnancy-value">Memburuk</div><div class="siria-pregnancy-mini">Sistem sarankan evaluasi dan skrining ulang.</div></div>
                            </div>
                        </section>

                        <section id="hamil-alert-rujukan" class="siria-pregnancy-alert">
                            <div class="siria-pregnancy-card-title">Alert Rujukan Segera</div>
                            <div class="siria-pregnancy-card-text">Muncul bila ada perdarahan, kejang, sesak berat, Hb &lt;7 g/dL, TD >=140/90 dengan tanda preeklamsia, protein urine positif bermakna, atau GDS tinggi.</div>
                        </section>

                        <section id="hamil-aksi" class="siria-pregnancy-card is-padded">
                            <div class="siria-pregnancy-section-head">
                                <div>
                                    <div class="siria-pregnancy-card-title">Aksi Pelayanan</div>
                                    <div class="siria-pregnancy-card-text">Tombol utama yang dibutuhkan bidan di Puskesmas, PMB, dan klinik ANC.</div>
                                </div>
                                <span class="siria-pregnancy-tag">CTA</span>
                            </div>
                            <div class="siria-pregnancy-action-grid">
                                <button type="button" class="siria-pregnancy-btn" data-pregnancy-action="anc"><i class="fas fa-play"></i>Mulai ANC</button>
                                <a href="{{ route('staff.visits.index', ['show' => 'all']) }}" class="siria-pregnancy-btn is-soft"><i class="fas fa-clock-rotate-left"></i>Lihat Riwayat</a>
                                <button type="button" class="siria-pregnancy-btn" data-pregnancy-action="screening" data-screening-target="risiko"><i class="fas fa-shield-heart"></i>Lakukan Skrining</button>
                                <button type="button" class="siria-pregnancy-btn" data-pregnancy-action="anc"><i class="fas fa-floppy-disk"></i>Simpan Pemeriksaan</button>
                                <button type="button" class="siria-pregnancy-btn is-danger" data-pregnancy-action="screening" data-screening-target="rujukan"><i class="fas fa-ambulance"></i>Buat Rujukan</button>
                                <a href="{{ route('staff.schedules.index') }}" class="siria-pregnancy-btn is-soft"><i class="fas fa-calendar-plus"></i>Jadwalkan Kontrol</a>
                            </div>
                        </section>
                    </main>
                </div>
            </div>
        </div>

        <div id="pelayanan-skrining-modal" class="siria-screening-modal" data-screening-modal hidden>
            <div class="siria-screening-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="pelayanan-skrining-title" tabindex="-1" data-screening-dialog>
                <div class="siria-accepted-head">
                    <div>
                        <h3 class="judul-modal" id="pelayanan-skrining-title">Skrining Kehamilan</h3>
                        <p class="deksripsimodal">Lengkapi data skrining awal kehamilan secara berurutan.</p>
                    </div>
                    <button
                        type="button"
                        class="siria-path-modal-close"
                        data-screening-modal-close
                        aria-label="Tutup modal"
                    >&times;</button>
                </div>

                <div class="siria-screening-shell">
                    <nav class="siria-screening-menu" aria-label="Tahapan skrining awal kehamilan">
                        <button type="button" class="siria-screening-menu-btn is-active" data-screening-tab-target="kehamilan" aria-selected="true"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-baby"></i></span><span><span class="siria-screening-menu-title">1. Data Kehamilan Sekarang</span><span class="siria-screening-menu-text">Kondisi kehamilan saat ini</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="imt" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-weight-scale"></i></span><span><span class="siria-screening-menu-title">2. IMT Ibu Hamil</span><span class="siria-screening-menu-text">BB/TB dan status IMT realtime</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="obstetri" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-notes-medical"></i></span><span><span class="siria-screening-menu-title">3. Riwayat Obstetri</span><span class="siria-screening-menu-text">Riwayat kehamilan sebelumnya</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="penyakit-ibu" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-heart-pulse"></i></span><span><span class="siria-screening-menu-title">4. Riwayat Penyakit Ibu</span><span class="siria-screening-menu-text">Kondisi medis ibu</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="penyakit-keluarga" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-people-roof"></i></span><span><span class="siria-screening-menu-title">5. Riwayat Penyakit Keluarga</span><span class="siria-screening-menu-text">Faktor keluarga</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="operasi" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-staff-snake"></i></span><span><span class="siria-screening-menu-title">6. Riwayat Operasi</span><span class="siria-screening-menu-text">Tindakan operasi sebelumnya</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="alergi" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-allergies"></i></span><span><span class="siria-screening-menu-title">7. Riwayat Alergi</span><span class="siria-screening-menu-text">Alergi ibu</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="sosial" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-user-group"></i></span><span><span class="siria-screening-menu-title">9. Riwayat Sosial & Kebiasaan</span><span class="siria-screening-menu-text">Kebiasaan & dukungan</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="risiko" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-shield-heart"></i></span><span><span class="siria-screening-menu-title">10. Skrining Risiko Kehamilan Awal</span><span class="siria-screening-menu-text">Faktor risiko</span></span></button>
                        <button type="button" class="siria-screening-menu-btn" data-screening-tab-target="hasil" aria-selected="false"><span class="siria-screening-menu-icon" aria-hidden="true"><i class="fas fa-chart-simple"></i></span><span><span class="siria-screening-menu-title">11. Hasil Skrining</span><span class="siria-screening-menu-text">Output otomatis</span></span></button>
                    </nav>

                    <div class="siria-screening-context-card">
                        <div class="siria-screening-context-left">
                            <div class="siria-screening-context-head">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="Avatar pasien" class="siria-screening-context-avatar" data-screening-modal-context-avatar>
                                <div>
                                    <p class="siria-screening-context-kicker">Pasien</p>
                                    <p class="siria-screening-context-name" data-screening-modal-context-name>-</p>
                                    <p class="siria-screening-context-meta" data-screening-modal-context-meta>-</p>
                                </div>
                            </div>
                        </div>
                        <div class="siria-screening-context-right">
                            <p class="siria-screening-context-section-title">
                                <i class="fa-solid fa-person-pregnant" aria-hidden="true"></i>
                                <span data-screening-context-section-title>Data Kehamilan Sekarang</span>
                            </p>
                        </div>
                    </div>

                    <div class="siria-screening-content" data-screening-form>
                        <input type="hidden" data-screening-patient-id value="">
                        <input type="hidden" data-screening-patient-ref value="">
                        <input type="hidden" data-screening-pregnancy-id value="">
                        <section class="siria-screening-panel is-active" data-screening-panel="kehamilan">
                            <div class="siria-screening-card">
                                <div class="siria-screening-point-list is-kehamilan-core">
                                    <div class="siria-screening-point-item">
                                        <span class="siria-screening-point-no">1</span>
                                        <div class="siria-screening-row">
                                            <p class="siria-screening-row-label">HPHT</p>
                                            <input type="text" class="js-screening-hpht-datepicker js-modern-datepicker siria-screening-input-pill siria-screening-input-pill-auto" data-screening-hpht placeholder="Pilih HPHT">
                                            <small data-hpht-inline-error style="display:none;color:#be123c;font-weight:700;font-size:.72rem;margin-top:.25rem;">HPHT wajib diisi.</small>
                                        </div>
                                    </div>
                                    <div class="siria-screening-point-item">
                                        <span class="siria-screening-point-no">2</span>
                                        <div class="siria-screening-row">
                                            <p class="siria-screening-row-label">HPL:</p>
                                            <input type="text" class="siria-screening-input-pill siria-screening-input-pill-auto" data-screening-hpl value="" placeholder="Terisi otomatis" readonly>
                                        </div>
                                    </div>
                                    <div class="siria-screening-point-item is-full">
                                        <span class="siria-screening-point-no">3</span>
                                        <div class="siria-screening-row">
                                            <p class="siria-screening-row-label">Usia kehamilan</p>
                                            <input type="text" class="siria-screening-input-pill siria-screening-input-pill-auto" data-screening-usia value="" placeholder="Terisi otomatis" readonly>
                                        </div>
                                    </div>
                                    <div class="siria-screening-point-item">
                                        <span class="siria-screening-point-no">4</span>
                                        <div class="siria-screening-row">
                                            <p class="siria-screening-row-label">Jarak kehamilan terakhir</p>
                                            <div style="display:flex; align-items:center; gap:.45rem;">
                                                <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-jarak-stepper>
                                                    <button type="button" data-stepper-action="decrease">−</button>
                                                    <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="0" data-stepper-value>
                                                    <button type="button" data-stepper-action="increase">+</button>
                                                </div>
                                                <span class="siria-screening-row-label" style="font-size:.75rem; color:#64748b;">tahun</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="siria-screening-point-item">
                                        <span class="siria-screening-point-no">5</span>
                                        <div class="siria-screening-row">
                                            <p class="siria-screening-row-label">Kehamilan direncanakan?</p>
                                            <div class="siria-screening-toggle-row">
                                                <button
                                                    type="button"
                                                    class="siria-screening-stepper-btn is-active"
                                                    data-planned-pregnancy-option="ya"
                                                    aria-pressed="true"
                                                >Ya</button>
                                                <button
                                                    type="button"
                                                    class="siria-screening-stepper-btn"
                                                    data-planned-pregnancy-option="tidak"
                                                    aria-pressed="false"
                                                >Tidak</button>
                                                <input type="hidden" name="kehamilan_direncanakan" value="ya" data-planned-pregnancy-value>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="siria-screening-gpa-grid" style="margin-top:.75rem;">
                                    <div class="siria-screening-gpa-item">
                                        <p class="siria-screening-gpa-label">G (Gravida)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-gpa-stepper="g">
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="1" data-stepper-value>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                    <div class="siria-screening-gpa-item">
                                        <p class="siria-screening-gpa-label">P (Para)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-gpa-stepper="p">
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="0" data-stepper-value>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                    <div class="siria-screening-gpa-item">
                                        <p class="siria-screening-gpa-label">A (Abortus)</p>
                                        <div class="siria-screening-stepper" data-screening-stepper data-stepper-min="0" data-gpa-stepper="a">
                                            <button type="button" data-stepper-action="decrease">−</button>
                                            <input type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="0" data-stepper-value>
                                            <button type="button" data-stepper-action="increase">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="imt">
                            <div class="siria-screening-card">
                                <div class="siria-screening-gpa-grid siria-screening-gpa-grid-imt">
                                    <div class="siria-screening-gpa-item">
                                        <p class="siria-screening-gpa-label">Berat badan (kg)</p>
                                        <div class="siria-screening-stepper" data-bmi-stepper="weight" data-bmi-step="0.1" data-bmi-min="0">
                                            <button type="button" data-bmi-action="decrease">−</button>
                                            <input type="text" inputmode="decimal" pattern="[0-9]*[.]?[0-9]*" autocomplete="off" value="0.0" data-bmi-stepper-value>
                                            <button type="button" data-bmi-action="increase">+</button>
                                        </div>
                                        <input type="hidden" data-screening-number="weight" value="0">
                                        <small data-imt-weight-inline-error style="display:none;color:#be123c;font-weight:700;font-size:.72rem;margin-top:.25rem;">Berat badan wajib diisi.</small>
                                    </div>
                                    <div class="siria-screening-gpa-item">
                                        <p class="siria-screening-gpa-label">Tinggi badan (cm)</p>
                                        <div class="siria-screening-stepper" data-bmi-stepper="height" data-bmi-step="0.1" data-bmi-min="0">
                                            <button type="button" data-bmi-action="decrease">−</button>
                                            <input type="text" inputmode="decimal" pattern="[0-9]*[.]?[0-9]*" autocomplete="off" value="0.0" data-bmi-stepper-value>
                                            <button type="button" data-bmi-action="increase">+</button>
                                        </div>
                                        <input type="hidden" data-screening-number="height" value="0">
                                        <small data-imt-height-inline-error style="display:none;color:#be123c;font-weight:700;font-size:.72rem;margin-top:.25rem;">Tinggi badan wajib diisi.</small>
                                    </div>
                                    <div class="siria-screening-gpa-item siria-screening-gpa-item-imt-result">
                                        <p class="siria-screening-gpa-label">IMT (otomatis)</p>
                                        <div class="siria-screening-stepper">
                                            <span data-screening-bmi style="min-width:4.5rem;">0.0</span>
                                        </div>
                                    </div>
                                    <div class="siria-screening-gpa-item siria-screening-gpa-item-imt-status">
                                        <p class="siria-screening-gpa-label">Kategori IMT</p>
                                        <div class="siria-screening-stepper">
                                            <span data-screening-bmi-status>Belum dinilai</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="obstetri">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah melahirkan normal</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah SC</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah vakum/forsep</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah keguguran</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah lahir prematur</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah bayi BBLR</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah bayi meninggal</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Pernah IUFD</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Riwayat preeklamsia</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Riwayat perdarahan</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Riwayat kehamilan ektopik</span></label>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="penyakit-ibu">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox"><span>Hipertensi</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Diabetes mellitus</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Penyakit jantung</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Asma</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Ginjal</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Epilepsi</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>TB</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>HIV/AIDS</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Hepatitis</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Kelainan darah</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Gangguan tiroid</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Penyakit autoimun</span></label>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="penyakit-keluarga">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox"><span>Hipertensi</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Diabetes</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Kembar</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Kelainan bawaan/genetik</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Penyakit jantung</span></label>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="operasi">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox"><span>Operasi rahim</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Operasi SC</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Operasi abdomen/panggul</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Riwayat transfusi darah</span></label>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="alergi">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox"><span>Alergi obat</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Alergi makanan</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Alergi lateks</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Alergi lingkungan</span></label>
                                </div>
                            </div>
                        </section>


                        <section class="siria-screening-panel" data-screening-panel="sosial">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox"><span>Merokok</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Paparan asap rokok</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Alkohol</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>NAPZA</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Kekerasan dalam rumah tangga</span></label>
                                    <label class="siria-screening-check"><input type="checkbox"><span>Dukungan keluarga</span></label>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="risiko">
                            <div class="siria-screening-card">
                                <div class="siria-screening-check-grid">
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="1" data-risk-key="usia"><span>Umur &lt;20 atau &gt;35 tahun</span></label>
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="1" data-risk-key="tb"><span>TB &lt;145 cm</span></label>
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="1" data-risk-key="lila"><span>LiLA &lt;23,5 cm</span></label>
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="2" data-risk-key="sc"><span>Riwayat SC</span></label>
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="2" data-risk-key="kronis"><span>Penyakit kronis</span></label>
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="2" data-risk-key="obstetri_buruk"><span>Riwayat obstetri buruk</span></label>
                                    <label class="siria-screening-check"><input type="checkbox" data-risk-factor data-risk-weight="1" data-risk-key="jarak"><span>Jarak kehamilan terlalu dekat</span></label>
                                </div>
                            </div>
                        </section>

                        <section class="siria-screening-panel" data-screening-panel="hasil">
                            <div class="siria-screening-card">
                                <div class="siria-screening-alert-card is-medium" data-risk-summary-card style="margin-top:.1rem;">
                                    <div class="siria-screening-alert-text" data-risk-output-text></div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="siria-screening-pagination">
                        <button type="button" class="siria-screening-pagination-btn is-secondary" data-screening-prev>Sebelumnya</button>
                        <button
                            type="button"
                            class="siria-screening-pagination-btn"
                            data-screening-next
                        >Berikutnya</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-shared.modern-datepicker-scripts />
    <script src="{{ asset('assets/js/sweetalert2@10.js') }}"></script>
    <script>
        (function () {
            var mountPelayananHandlers = function () {
                if (window.__pelayananCleanV1Unmount && typeof window.__pelayananCleanV1Unmount === 'function') {
                    window.__pelayananCleanV1Unmount();
                }
                var body = document.body;
                var pageRoot = document.querySelector('.siria-anc-page');
                var modalStateKey = '__bidanPelayananModalStateV1';
                var csrfToken = @json(csrf_token());
                var registrationUpdateEndpointTemplate = @json(route('staff.anc.registrations.update', ['registration' => '__REG__']));
                var screeningStoreEndpoint = @json(route('staff.screening.store'));
                var screeningLatestEndpoint = @json(route('staff.screening.latest'));
                var visitCreateEndpointTemplate = @json(route('staff.visits.create', ['patient' => '__PATIENT__']));
                var q = function (selector) { return document.querySelector(selector); };
                var qLast = function (selector) {
                    var nodes = document.querySelectorAll(selector);
                    return nodes.length ? nodes[nodes.length - 1] : null;
                };
                var activeRegActionsWrap = null;
                var isSavingScreening = false;
                var currentScreeningContext = null;
                var showPinkAlert = function (type, title, text, confirmText) {
                    var sweet = window.Swal || window.Sweetalert2 || null;
                    if (sweet && typeof sweet.fire === 'function') {
                        return sweet.fire({
                            icon: type === 'success' ? 'success' : (type === 'warning' ? 'warning' : 'error'),
                            title: title || (type === 'success' ? 'Berhasil' : 'Gagal'),
                            text: text || '-',
                            confirmButtonText: String(confirmText || 'OK'),
                            buttonsStyling: false,
                            customClass: {
                                popup: 'cb-swal-popup',
                                title: 'cb-swal-title',
                                htmlContainer: 'cb-swal-text',
                                icon: 'cb-swal-icon',
                                confirmButton: 'cb-swal-confirm',
                            },
                            didOpen: function () {
                                var container = document.querySelector('.swal2-container');
                                if (container) container.style.zIndex = '2147483647';
                            },
                        });
                        return Promise.resolve({ isConfirmed: true });
                    }
                    if (typeof window.siriaNotify === 'function') {
                        window.siriaNotify(type, title, text);
                        return Promise.resolve({ isConfirmed: true });
                    }
                    window.alert((title ? title + '\n' : '') + (text || '-'));
                    return Promise.resolve({ isConfirmed: true });
                };
                var lockedOpen = {
                    acceptScheduleModal: false,
                    rejectModal: false,
                    screeningPathModal: false,
                };
                var screeningHphtPicker = null;
                var hoistModalToBody = function (modal) {
                    if (!modal) return;
                    if (modal.dataset.hoistedToBody === '1') return;
                    modal.dataset.hoistedToBody = '1';
                    document.body.appendChild(modal);
                };
                var getModals = function () {
                return {
                    acceptedModal: q('[data-accepted-modal]'),
                    acceptScheduleModal: q('[data-accept-schedule-modal]'),
                    rejectModal: q('[data-reject-modal]'),
                    screeningPathModal: q('[data-screening-path-modal]'),
                    patientDetailModal: qLast('#patientDetailModal'),
                };
            };
            var initialModals = getModals();
            hoistModalToBody(initialModals.acceptedModal);
            hoistModalToBody(initialModals.acceptScheduleModal);
            hoistModalToBody(initialModals.rejectModal);
            hoistModalToBody(initialModals.screeningPathModal);
            hoistModalToBody(initialModals.patientDetailModal);

            var hide = function (modal) {
                if (!modal) return;
                modal.classList.remove('is-open');
                modal.hidden = true;
            };
            var show = function (modal) {
                if (!modal) return;
                modal.hidden = false;
                modal.classList.add('is-open');
            };
            var closeAll = function (exceptModal, resetLocks) {
                var modals = getModals();
                if (resetLocks !== false) {
                    lockedOpen.acceptScheduleModal = false;
                    lockedOpen.rejectModal = false;
                    lockedOpen.screeningPathModal = false;
                }
                [modals.acceptedModal, modals.acceptScheduleModal, modals.rejectModal, modals.screeningPathModal, modals.patientDetailModal]
                    .forEach(function (modal) {
                        if (!modal || modal === exceptModal) return;
                        hide(modal);
                    });
                if (exceptModal !== modals.screeningPathModal || !lockedOpen.screeningPathModal) {
                    body.classList.remove('siria-force-path-open');
                }
            };
            var openSingle = function (modal) {
                if (!modal) return;
                if (!modal.hidden && modal.classList.contains('is-open')) return;
                closeAll(modal, false);
                show(modal);
            };
            var saveModalState = function (payload) {
                return payload;
            };
            var clearModalState = function () {
                try {
                    window.sessionStorage.removeItem(modalStateKey);
                } catch (_error) {}
            };
            var readModalState = function () {
                return null;
            };
            var buildContext = function (btn) {
                var wrap = btn.closest('[data-reg-actions]');
                if (!wrap) return null;
                var row = wrap.closest('[data-reg-item]') || wrap.closest('tr');
                var detailButton = wrap.querySelector('[data-open-patient-detail]');
                var patientName = wrap.dataset.patientName || detailButton?.dataset.detailName || row?.querySelector('.pasien-name')?.textContent || '-';
                var patientAge = wrap.dataset.patientAge || detailButton?.dataset.detailAge || '';
                var patientJob = wrap.dataset.patientJob || detailButton?.dataset.detailJobOnly || '';
                var hpl = wrap.dataset.pregnancyHpl || detailButton?.dataset.detailPregnancyHpl || '-';
                var avatar = wrap.dataset.patientAvatar || row?.querySelector('.pasien-photo img')?.getAttribute('src') || '';
                var visitDay = wrap.dataset.visitDay || '-';
                var visitDate = wrap.dataset.visitDate || '';
                var visitTime = wrap.dataset.visitTime || '-';
                var pregnancies = [];
                try {
                    var rawPregnancies = String(wrap.dataset.pregnancies || '[]');
                    var parsedPregnancies = JSON.parse(rawPregnancies);
                    if (Array.isArray(parsedPregnancies)) pregnancies = parsedPregnancies;
                } catch (_error) {}
                return {
                    patientName: patientName,
                    patientAge: patientAge,
                    patientJob: patientJob,
                    hpl: hpl,
                    avatar: avatar,
                    visitDay: visitDay,
                    visitDate: visitDate,
                    visitTime: visitTime,
                    registrationId: wrap.dataset.registrationId || '',
                    patientId: String(wrap.dataset.patientId || '').trim(),
                    patientHistoryUrl: String(wrap.dataset.patientHistoryUrl || '').trim(),
                    patientRef: String(wrap.dataset.patientRef || '').trim(),
                    pregnancyId: String(wrap.dataset.pregnancyId || '').trim(),
                    initialComplaint: String(wrap.dataset.initialComplaint || '').trim(),
                    pregnancies: pregnancies
                };
            };
            var setDetailText = function (id, value) {
                var node = document.getElementById(id);
                if (node) node.textContent = String(value || '-');
            };
            var splitBirthInfo = function (value) {
                var text = String(value || '-').trim();
                if (!text || text === '-') return { place: '-', date: '-' };
                var parts = text.split(',');
                if (parts.length < 2) return { place: text, date: '-' };
                return {
                    place: parts.shift().trim() || '-',
                    date: parts.join(',').trim() || '-',
                };
            };
            var waHref = function (phone) {
                var number = String(phone || '').replace(/\D+/g, '');
                if (!number) return '#';
                if (number.startsWith('0')) number = '62' + number.slice(1);
                if (!number.startsWith('62')) number = '62' + number;
                return 'https://wa.me/' + number;
            };
            var closePatientDetail = function () {
                var modal = getModals().patientDetailModal;
                hide(modal);
                if (modal) modal.setAttribute('aria-hidden', 'true');
                body.classList.remove('cb-detail-open');
            };
            var openPatientDetail = function (button) {
                if (!button) return;
                var modal = getModals().patientDetailModal;
                if (!modal) return;
                var ds = button.dataset || {};
                var birth = splitBirthInfo(ds.detailBirth);
                var spouseBirth = splitBirthInfo(ds.detailSpouseBirth);
                var avatar = String(ds.detailAvatar || '').trim();
                var photo = document.getElementById('patientDetailPhoto');
                if (photo && avatar) photo.src = avatar;

                setDetailText('patientDetailName', ds.detailName);
                setDetailText('patientDetailAddress', ds.detailAddress);
                setDetailText('patientDetailAgeMini', ds.detailAge);
                setDetailText('patientDetailJobMini', ds.detailJobOnly || ds.detailJob);
                setDetailText('patientDetailMaritalMini', ds.detailMarital);
                setDetailText('patientDetailNik', ds.detailNik);
                setDetailText('patientDetailKk', ds.detailKk);
                setDetailText('patientDetailBlood', ds.detailBlood);
                setDetailText('patientDetailBirthPlace', birth.place);
                setDetailText('patientDetailBirthDate', birth.date);
                setDetailText('patientDetailAgeInline', ds.detailAge);
                setDetailText('patientDetailEducation', ds.detailEducation);
                setDetailText('patientDetailJobInline', ds.detailJobOnly || ds.detailJob);
                setDetailText('patientDetailMarital', ds.detailMarital);
                setDetailText('patientDetailAddressInline', ds.detailAddress);
                setDetailText('patientDetailSpouseName', ds.detailSpouseName);
                setDetailText('patientDetailSpousePhone', ds.detailSpousePhone);
                setDetailText('patientDetailSpouseBirthPlace', spouseBirth.place);
                setDetailText('patientDetailSpouseBirthDate', spouseBirth.date);
                setDetailText('patientDetailSpouseEducation', ds.detailSpouseEducation);
                setDetailText('patientDetailSpouseJob', ds.detailSpouseJob);

                var contact = document.getElementById('patientDetailContact');
                if (contact) {
                    var href = waHref(ds.detailPhone || ds.detailSpousePhone || '');
                    contact.href = href;
                    contact.style.pointerEvents = href === '#' ? 'none' : '';
                    contact.style.opacity = href === '#' ? '.55' : '';
                }

                modal.hidden = false;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                body.classList.add('cb-detail-open');
            };
            var onPatientDetailBackdropClick = function (event) {
                if (event.target && event.target.id === 'patientDetailModal') {
                    closePatientDetail();
                }
            };
            var renderPathPregnancyList = function (pregnancies) {
                var listNode = q('[data-path-pregnancy-list]');
                var countNode = q('[data-path-pregnancy-count]');
                if (!listNode) return;
                var items = Array.isArray(pregnancies) ? pregnancies : [];
                if (countNode) countNode.textContent = items.length + ' data';
                if (!items.length) {
                    listNode.innerHTML = '<p class="siria-path-pregnancy-empty">Belum ada riwayat kehamilan.</p>';
                    return;
                }
                var item = items.find(function (row) { return String(row?.status || '').toLowerCase() === 'aktif'; }) || items[0];
                if (!item) {
                    listNode.innerHTML = '<p class="siria-path-pregnancy-empty">Belum ada riwayat kehamilan.</p>';
                    return;
                }
                var progress = Number.parseInt(item?.progress, 10);
                if (!Number.isFinite(progress)) progress = 0;
                progress = Math.max(0, Math.min(100, progress));
                var remaining = Math.max(0, 100 - progress);
                listNode.innerHTML = (function () {
                    var gpa = String(item?.label || '-');
                    var hpl = String(item?.hpl || '-');
                    var status = String(item?.status || 'Aktif');
                    if (status.toLowerCase() === 'aktif') status = 'Kehamilan Aktif';
                    var risk = String(item?.risk || 'Belum dinilai');
                    var weeks = Number.parseInt(item?.weeks, 10);
                    var days = Number.parseInt(item?.days, 10);
                    var trimester = String(item?.trimester || '-');
                    var weeksText = Number.isFinite(weeks) && weeks >= 0 ? String(weeks) : '-';
                    var daysText = Number.isFinite(days) && days >= 0 ? String(days) : '0';
                    return '' +
                        '<article class="siria-path-pregnancy-item">' +
                            '<div class="siria-path-pregnancy-body">' +
                                '<div class="siria-path-pregnancy-topline">' +
                                    '<div class="siria-path-pregnancy-topline-left">' +
                                        '<div class="siria-path-pregnancy-hero">' +
                                            '<span class="num">' + weeksText + '</span><span class="unit">Minggu</span>' +
                                            '<span class="num">' + daysText + '</span><span class="unit">Hari</span>' +
                                        '</div>' +
                                        '<span class="siria-path-trimester-pill">' + trimester + '</span>' +
                                    '</div>' +
                                    '<p class="siria-path-pregnancy-status">' + status + '</p>' +
                                '</div>' +
                                '<div class="siria-path-pregnancy-grid">' +
                                    '<div class="siria-path-pregnancy-kv"><i class="fa-solid fa-baby" aria-hidden="true"></i><div><small>GPA</small><b>' + gpa + '</b></div></div>' +
                                    '<div class="siria-path-pregnancy-kv"><i class="fa-regular fa-calendar" aria-hidden="true"></i><div><small>HPL</small><b>' + hpl + '</b></div></div>' +
                                    '<div class="siria-path-pregnancy-kv"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i><div><small>Risiko</small><b>' + risk + '</b></div></div>' +
                                '</div>' +
                                '<div class="siria-path-progress">' +
                                    '<div class="siria-path-progress-meta"><span></span><span></span></div>' +
                                    '<div class="siria-path-progress-track"><div class="siria-path-progress-fill" style="width:' + progress + '%"></div></div>' +
                                    '<p class="siria-path-pregnancy-meta-line">' + remaining + '% menuju hari persalinan</p>' +
                                '</div>' +
                                '<div class="siria-path-pregnancy-actions">' +
                                    '<button type="button" class="siria-path-history-btn" data-path-history-btn>' +
                                        '<i class="fa-regular fa-clock" aria-hidden="true"></i> Lihat History' +
                                    '</button>' +
                                '</div>' +
                            '</div>' +
                        '</article>';
                })();
            };

            var applyContextToPath = function (ctx) {
                if (!ctx) return;
                if ((!ctx.patientId || !ctx.patientRef) && activeRegActionsWrap) {
                    ctx = Object.assign({}, ctx, {
                        patientId: String(activeRegActionsWrap.dataset.patientId || '').trim(),
                        patientRef: String(activeRegActionsWrap.dataset.patientRef || '').trim(),
                        pregnancyId: String(activeRegActionsWrap.dataset.pregnancyId || '').trim(),
                    });
                }
                currentScreeningContext = Object.assign({}, ctx);
                var patientIdHidden = q('[data-screening-patient-id]');
                var patientRefHidden = q('[data-screening-patient-ref]');
                var pregnancyIdHidden = q('[data-screening-pregnancy-id]');
                if (patientIdHidden) patientIdHidden.value = String(ctx.patientId || '').trim();
                if (patientRefHidden) patientRefHidden.value = String(ctx.patientRef || '').trim();
                if (pregnancyIdHidden) pregnancyIdHidden.value = String(ctx.pregnancyId || '').trim();
                var contextNameNode = q('[data-screening-context-patient-name]');
                var contextMetaNode = q('[data-screening-context-patient-meta]');
                var contextAvatarNode = q('[data-screening-context-patient-avatar]');
                var contextPregNode = q('[data-screening-context-pregnancy-age]');
                var contextHplNode = q('[data-screening-context-hpl]');
                if (contextNameNode) contextNameNode.textContent = String(ctx.patientName || '-');
                if (contextMetaNode) contextMetaNode.textContent = [ctx.patientAge, ctx.patientJob].filter(Boolean).join(' • ') || '-';
                if (contextAvatarNode && ctx.avatar) contextAvatarNode.src = ctx.avatar;
                if (contextPregNode) contextPregNode.textContent = '-';
                if (contextHplNode) contextHplNode.textContent = String(ctx.hpl || '-');
                renderPathPregnancyList(ctx.pregnancies || []);
                var historyBtn = q('[data-path-history-btn]');
                if (historyBtn) {
                    historyBtn.onclick = function () {
                        var historyUrl = String(ctx.patientHistoryUrl || '').trim();
                        if (historyUrl !== '') {
                            window.location.href = historyUrl;
                        }
                    };
                }
            };
            var applyLatestResultToPath = function (payload) {
                var wrap = q('[data-screening-last-result]');
                var pill = q('[data-screening-last-result-pill]');
                var date = q('[data-screening-last-result-date]');
                var note = q('[data-screening-last-result-note]');
                if (!wrap || !pill || !date || !note) return;
                if (!payload || payload.exists !== true) {
                    wrap.hidden = true;
                    return;
                }
                var riskLevel = String(payload.riskLevel || 'low').toLowerCase();
                pill.classList.remove('is-high', 'is-medium', 'is-low');
                pill.classList.add(riskLevel === 'high' ? 'is-high' : (riskLevel === 'medium' ? 'is-medium' : 'is-low'));
                pill.textContent = String(payload.riskLabel || 'Skrining tersimpan');
                date.textContent = String(payload.savedAtLabel || '-');
                note.textContent = String(payload.riskNote || 'Data skrining pasien sudah tersimpan.');
                wrap.hidden = false;
                if (activeRegActionsWrap) {
                    activeRegActionsWrap.dataset.screeningRiskLabel = String(payload.riskLabel || '-');
                    activeRegActionsWrap.dataset.screeningDate = String(payload.savedAtLabel || '-');
                    activeRegActionsWrap.dataset.screeningNote = String(payload.riskNote || '-');
                }
            };
            var refreshPathModalData = async function () {
                var patientId = String(q('[data-screening-patient-id]')?.value || currentScreeningContext?.patientId || '').trim();
                var patientRef = String(q('[data-screening-patient-ref]')?.value || currentScreeningContext?.patientRef || '').trim();
                if (!patientId && !patientRef) return;
                try {
                    var response = await fetch(screeningLatestEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            patient_id: patientId || null,
                            patient_ref: patientRef || null,
                        }),
                    });
                    var payload = await response.json().catch(function () { return {}; });
                    if (!response.ok || payload.ok !== true) return;
                    applyLatestResultToPath(payload);
                } catch (_error) {}
            };

            var applyContextToAccept = function (ctx) {
                if (!ctx) return;
                var acceptPatientNameNode = q('[data-accept-patient-name]');
                var acceptPatientAvatarNode = q('[data-accept-patient-avatar]');
                var acceptPatientInlineMetaNode = q('[data-accept-patient-inline-meta]');
                var pickedDayNode = q('[data-accept-picked-day]');
                var pickedDateNode = q('[data-accept-picked-date]');
                var pickedTimeNode = q('[data-accept-picked-time]');
                var hiddenDayNode = q('[data-accept-schedule-day]');
                var hiddenDateNode = q('[data-accept-schedule-date]');
                var hiddenTimeNode = q('[data-accept-schedule-time]');
                var dayCards = Array.from(document.querySelectorAll('[data-accept-day-option]'));
                var hourValueNode = q('[data-time-hour-value]');
                var minuteValueNode = q('[data-time-minute-value]');
                if (acceptPatientNameNode) acceptPatientNameNode.textContent = String(ctx.patientName || '-');
                if (acceptPatientAvatarNode && ctx.avatar) acceptPatientAvatarNode.src = ctx.avatar;
                if (acceptPatientInlineMetaNode) acceptPatientInlineMetaNode.textContent = [ctx.patientAge, ctx.patientJob].filter(Boolean).join(' • ') || '-';

                var dateObj = null;
                if (ctx.visitDate) {
                    var parsed = new Date(ctx.visitDate + 'T00:00:00');
                    if (!Number.isNaN(parsed.getTime())) {
                        dateObj = parsed;
                    }
                }
                var dateLabel = dateObj
                    ? dateObj.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
                    : '-';
                var dayLabel = String(ctx.visitDay || '-');
                var timeRaw = String(ctx.visitTime || '').trim();
                var timeValue = resolveVisitTime(timeRaw);
                var timeLabel = resolveVisitTimeLabel(timeRaw);

                var now = new Date();
                var todayOnly = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                var tomorrowOnly = new Date(todayOnly);
                tomorrowOnly.setDate(todayOnly.getDate() + 1);
                var visitOnly = dateObj ? new Date(dateObj.getFullYear(), dateObj.getMonth(), dateObj.getDate()) : null;
                if (visitOnly && visitOnly.getTime() === todayOnly.getTime()) {
                    dayLabel = 'Hari Ini';
                } else if (visitOnly && visitOnly.getTime() === tomorrowOnly.getTime()) {
                    dayLabel = 'Besok';
                }

                if (pickedDayNode) pickedDayNode.textContent = dayLabel;
                if (pickedDateNode) pickedDateNode.textContent = dateLabel;
                if (pickedTimeNode) pickedTimeNode.textContent = timeLabel;
                if (hiddenDayNode) hiddenDayNode.value = dayLabel;
                if (hiddenDateNode) hiddenDateNode.value = ctx.visitDate || '';
                if (hiddenTimeNode) hiddenTimeNode.value = timeValue;

                var timeParts = timeValue.split(':');
                var hh = Number.parseInt(timeParts[0] || '21', 10);
                var mm = Number.parseInt(timeParts[1] || '30', 10);
                if (hourValueNode) hourValueNode.textContent = String(Number.isFinite(hh) ? Math.max(0, Math.min(23, hh)) : 21).padStart(2, '0');
                if (minuteValueNode) minuteValueNode.textContent = String(Number.isFinite(mm) ? Math.max(0, Math.min(59, mm)) : 30).padStart(2, '0');
                updateAcceptTimeHiddenAndPreview();

                dayCards.forEach(function (card) {
                    var value = String(card.getAttribute('data-day-value') || '');
                    card.classList.toggle('is-active', value.toLowerCase() === dayLabel.toLowerCase());
                });
            };

            var pad2 = function (val) {
                return String(val).padStart(2, '0');
            };
            var resolveVisitTime = function (raw) {
                var source = String(raw || '').trim().toLowerCase();
                if (!source || source === '-') return '18:00';
                if (source.includes(':')) {
                    var parts = source.split(':');
                    var hh = Math.max(0, Math.min(23, Number.parseInt(parts[0] || '18', 10) || 18));
                    var mm = Math.max(0, Math.min(59, Number.parseInt(parts[1] || '0', 10) || 0));
                    return pad2(hh) + ':' + pad2(mm);
                }
                if (source.includes('pagi')) return '00:00';
                if (source.includes('siang')) return '12:00';
                if (source.includes('sore')) return '18:00';
                if (source.includes('malam')) return '18:00';
                return '18:00';
            };
            var resolveVisitTimeLabel = function (raw) {
                var source = String(raw || '').trim().toLowerCase();
                if (!source || source === '-') return 'Malam';
                if (source.includes('pagi')) return 'Pagi';
                if (source.includes('siang')) return 'Siang';
                if (source.includes('sore')) return 'Sore';
                if (source.includes('malam')) return 'Malam';
                if (source.includes(':')) {
                    var hh = Number.parseInt(source.split(':')[0] || '18', 10) || 18;
                    if (hh === 0) return 'Pagi';
                    if (hh === 12) return 'Siang';
                    if (hh === 18) return 'Sore';
                }
                return 'Malam';
            };
            var normalizeMinute = function (minute) {
                var clamped = Math.max(0, Math.min(59, Number(minute) || 0));
                return Math.round(clamped / 5) * 5 % 60;
            };
            var updateAcceptTimeHiddenAndPreview = function () {
                var hourValueNode = q('[data-time-hour-value]');
                var minuteValueNode = q('[data-time-minute-value]');
                var hiddenTimeNode = q('[data-accept-schedule-time]');
                if (!hourValueNode || !minuteValueNode) return;
                var hh = pad2(hourValueNode.textContent || '21');
                var mm = pad2(minuteValueNode.textContent || '30');
                var full = hh + ':' + mm;
                if (hiddenTimeNode) hiddenTimeNode.value = full;
            };

            var refreshDayCaptions = function () {
                var todayNode = q('[data-day-caption-today]');
                var tomorrowNode = q('[data-day-caption-tomorrow]');
                var now = new Date();
                var tomorrow = new Date(now);
                tomorrow.setDate(now.getDate() + 1);
                var toIso = function (d) {
                    var m = String(d.getMonth() + 1).padStart(2, '0');
                    var day = String(d.getDate()).padStart(2, '0');
                    return d.getFullYear() + '-' + m + '-' + day;
                };
                var fmt = function (d) {
                    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                };
                if (todayNode) todayNode.textContent = fmt(now);
                if (tomorrowNode) tomorrowNode.textContent = fmt(tomorrow);
                var todayCard = document.querySelector('[data-accept-day-option][data-day-value="Hari Ini"]');
                var tomorrowCard = document.querySelector('[data-accept-day-option][data-day-value="Besok"]');
                if (todayCard) todayCard.dataset.dayIso = toIso(now);
                if (tomorrowCard) tomorrowCard.dataset.dayIso = toIso(tomorrow);
            };

            var openReject = function (ctx, cancelMode) {
                var rejectTitleNode = q('[data-reject-title]');
                var rejectSubtitleNode = q('[data-reject-subtitle]');
                var rejectPatientNameNode = q('[data-reject-patient-name]');
                var rejectPatientAvatarNode = q('[data-reject-patient-avatar]');
                var modals = getModals();
                if (rejectTitleNode) rejectTitleNode.textContent = cancelMode ? 'Batalkan Jadwal' : 'Tolak Permintaan';
                if (rejectSubtitleNode) rejectSubtitleNode.textContent = cancelMode ? 'Tuliskan alasan pembatalan jadwal untuk pasien.' : 'Tuliskan penjelasan singkat untuk pasien.';
                if (rejectPatientNameNode) rejectPatientNameNode.textContent = String(ctx?.patientName || '-');
                if (rejectPatientAvatarNode && ctx?.avatar) rejectPatientAvatarNode.src = ctx.avatar;
                openSingle(modals.rejectModal);
            };
            var ensureOpen = function (modal, key) {
                if (!modal || !lockedOpen[key]) return;
                if (modal.hidden || !modal.classList.contains('is-open')) {
                    modal.hidden = false;
                    modal.classList.add('is-open');
                }
            };
            var syncForcePathBodyState = function () {
                if (lockedOpen.screeningPathModal) {
                    body.classList.add('siria-force-path-open');
                }
            };
            var modalObserver = new MutationObserver(function () {
                var modals = getModals();
                ensureOpen(modals.acceptScheduleModal, 'acceptScheduleModal');
                ensureOpen(modals.rejectModal, 'rejectModal');
                ensureOpen(modals.screeningPathModal, 'screeningPathModal');
                syncForcePathBodyState();
            });
            [q('[data-accept-schedule-modal]'), q('[data-reject-modal]'), q('[data-screening-path-modal]')].forEach(function (modal) {
                if (modal) {
                    modalObserver.observe(modal, { attributes: true, attributeFilter: ['hidden', 'class', 'style'] });
                }
            });

            var openAncModal = function () {
                var ancModal = q('[data-anc-modal]');
                if (!ancModal) return;
                ancModal.querySelectorAll('[data-anc-service-panel]').forEach(function (panel) {
                    panel.classList.remove('is-hidden');
                });
                ancModal.hidden = false;
                ancModal.classList.add('is-open');
                body.classList.add('siria-anc-modal-open');
                ancModal.dataset.soapInitialized = '0';
                ancModal.querySelectorAll('[data-anc-soap-subjective], [data-anc-soap-objective], [data-anc-soap-assessment], [data-anc-soap-plan]').forEach(function (field) {
                    field.dataset.soapEdited = '0';
                });
                setAncTab('keluhan');
            };
            var ancTabs = ['keluhan', 'tanda-bahaya', 'pemeriksaan', 'catatan', 'resep-tindakan', 'soap'];
            var collectAncPrescriptionRows = function () {
                return Array.from(document.querySelectorAll('[data-anc-prescription-row]'))
                    .map(function (row) {
                        var name = String(row.querySelector('[data-anc-rx-name]')?.value || '').trim();
                        var qty = String(row.querySelector('[data-anc-rx-qty]')?.value || '').trim();
                        var dose = String(row.querySelector('[data-anc-rx-dose]')?.value || '').trim();
                        if (!name && !qty && !dose) return null;
                        var chunks = [name || 'Obat'];
                        if (qty) chunks.push('jml ' + qty);
                        if (dose) chunks.push('dosis ' + dose);
                        return chunks.join(', ');
                    })
                    .filter(Boolean);
            };
            var bindAncPrescriptionForm = function () {
                var list = q('[data-anc-prescription-list]');
                var addBtn = q('[data-anc-rx-add]');
                if (!list || !addBtn) return;
                var doseOverlay = q('[data-anc-dose-overlay]');
                var dosePopupTitle = q('[data-anc-dose-popup-title]');
                var dosePopupList = q('[data-anc-dose-popup-list]');
                var activeDoseRow = null;
                var doseOptionsHtml = ''
                    + '<button type="button" class="anc-dose-option" data-dose-value=""><i class="anc-dose-dot" aria-hidden="true"></i><span>Pilih dosis</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="1x1 sebelum makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>1x1 sebelum makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="1x1 sesudah makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>1x1 sesudah makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="2x1 sebelum makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>2x1 sebelum makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="2x1 sesudah makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>2x1 sesudah makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="3x1 sebelum makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>3x1 sebelum makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="3x1 sesudah makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>3x1 sesudah makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="1x2 sebelum makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>1x2 sebelum makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="1x2 sesudah makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>1x2 sesudah makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="3x2 sesudah makan"><i class="anc-dose-dot" aria-hidden="true"></i><span>3x2 sesudah makan</span></button>'
                    + '<button type="button" class="anc-dose-option" data-dose-value="Sesuai kebutuhan"><i class="anc-dose-dot" aria-hidden="true"></i><span>Sesuai kebutuhan</span></button>';
                var syncDoseState = function (row) {
                    var valueInput = row?.querySelector('[data-anc-rx-dose]');
                    var labelNode = row?.querySelector('[data-anc-dose-label]');
                    if (!valueInput || !labelNode) return;
                    var currentValue = String(valueInput.value || '').trim();
                    labelNode.textContent = currentValue !== '' ? currentValue : 'Pilih dosis';
                };
                var closeDosePopup = function () {
                    activeDoseRow = null;
                    if (!doseOverlay) return;
                    doseOverlay.classList.remove('is-open');
                    doseOverlay.hidden = true;
                };
                var openDosePopup = function (row) {
                    if (!doseOverlay || !dosePopupList || !dosePopupTitle) return;
                    activeDoseRow = row;
                    var drugName = String(row.querySelector('[data-anc-rx-name]')?.value || '').trim();
                    dosePopupTitle.textContent = 'Pilih dosis untuk obat: ' + (drugName !== '' ? drugName : 'Obat belum diisi');
                    dosePopupList.innerHTML = doseOptionsHtml;
                    var currentValue = String(row.querySelector('[data-anc-rx-dose]')?.value || '').trim();
                    dosePopupList.querySelectorAll('.anc-dose-option').forEach(function (option) {
                        var optionValue = String(option.getAttribute('data-dose-value') || '');
                        option.classList.toggle('is-active', optionValue === currentValue);
                        option.addEventListener('click', function () {
                            var valueInput = activeDoseRow?.querySelector('[data-anc-rx-dose]');
                            if (valueInput) valueInput.value = optionValue;
                            syncDoseState(activeDoseRow);
                            closeDosePopup();
                        });
                    });
                    doseOverlay.hidden = false;
                    doseOverlay.classList.add('is-open');
                };
                if (doseOverlay && doseOverlay.dataset.boundClose !== '1') {
                    doseOverlay.dataset.boundClose = '1';
                    doseOverlay.addEventListener('click', function (event) {
                        if (event.target === doseOverlay) closeDosePopup();
                    });
                }
                var bindDosePicker = function (row) {
                    var picker = row?.querySelector('[data-anc-dose-picker]');
                    var trigger = picker?.querySelector('[data-anc-dose-trigger]');
                    var nameInput = row?.querySelector('[data-anc-rx-name]');
                    if (!picker || !trigger || !nameInput || picker.dataset.boundDosePicker === '1') return;
                    picker.dataset.boundDosePicker = '1';
                    var syncDoseTriggerState = function () {
                        var drugName = String(nameInput.value || '').trim();
                        var disabled = drugName === '';
                        trigger.disabled = disabled;
                        trigger.setAttribute('aria-disabled', disabled ? 'true' : 'false');
                    };
                    trigger.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                        if (trigger.disabled) return;
                        openDosePopup(row);
                    });
                    nameInput.addEventListener('input', syncDoseTriggerState);
                    nameInput.addEventListener('change', syncDoseTriggerState);
                    syncDoseTriggerState();
                    syncDoseState(row);
                };

                var bindRemove = function (row) {
                    var btn = row?.querySelector('[data-anc-rx-remove]');
                    if (!btn || btn.dataset.boundRxRemove === '1') return;
                    btn.dataset.boundRxRemove = '1';
                    btn.addEventListener('click', function () {
                        var rows = Array.from(list.querySelectorAll('[data-anc-prescription-row]'));
                        if (rows.length <= 1) {
                            row.querySelectorAll('input, select').forEach(function (field) { field.value = ''; });
                            syncDoseState(row);
                            return;
                        }
                        row.remove();
                    });
                };
                var bindQtyNumeric = function (row) {
                    var qtyInput = row?.querySelector('[data-anc-rx-qty]');
                    if (!qtyInput || qtyInput.dataset.boundQtyNumeric === '1') return;
                    qtyInput.dataset.boundQtyNumeric = '1';
                    var sanitizeQty = function () {
                        qtyInput.value = String(qtyInput.value || '').replace(/\D+/g, '').slice(0, 3);
                    };
                    qtyInput.addEventListener('keydown', function (event) {
                        var allowedKeys = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
                        if (allowedKeys.includes(event.key) || event.ctrlKey || event.metaKey) return;
                        if (!/^[0-9]$/.test(event.key)) event.preventDefault();
                    });
                    qtyInput.addEventListener('beforeinput', function (event) {
                        if (event.inputType && event.inputType.indexOf('delete') === 0) return;
                        var next = String(event.data || '');
                        if (next !== '' && /\D/.test(next)) event.preventDefault();
                    });
                    qtyInput.addEventListener('input', sanitizeQty);
                    qtyInput.addEventListener('change', sanitizeQty);
                    qtyInput.addEventListener('paste', function () {
                        setTimeout(sanitizeQty, 0);
                    });
                    sanitizeQty();
                };

                list.querySelectorAll('[data-anc-prescription-row]').forEach(function (row) {
                    bindRemove(row);
                    bindQtyNumeric(row);
                    bindDosePicker(row);
                });

                if (addBtn.dataset.boundRxAdd !== '1') {
                    addBtn.dataset.boundRxAdd = '1';
                    addBtn.addEventListener('click', function () {
                        var row = document.createElement('div');
                        row.className = 'anc-rx-row';
                        row.setAttribute('data-anc-prescription-row', '');
                        row.innerHTML = ''
                            + '<div class="siria-screening-input-wrap"><input type="text" placeholder="cnth: Fe" data-anc-rx-name></div>'
                            + '<div class="siria-screening-input-wrap"><input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="3" placeholder="cnth: 30" data-anc-rx-qty></div>'
                            + '<div class="anc-rx-dose-wrap" data-anc-dose-picker>'
                            + '<input type="hidden" value="" data-anc-rx-dose>'
                            + '<button type="button" class="anc-dose-trigger" data-anc-dose-trigger aria-haspopup="listbox" aria-expanded="false"><span class="anc-dose-trigger-label"><i class="anc-dose-dot" aria-hidden="true"></i><span data-anc-dose-label>Pilih dosis</span></span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>'
                            + '</div>'
                            + '<button type="button" class="siria-screening-stepper-btn anc-rx-remove" data-anc-rx-remove aria-label="Hapus baris">×</button>';
                        list.appendChild(row);
                        bindRemove(row);
                        bindQtyNumeric(row);
                        bindDosePicker(row);
                    });
                }
            };
            var bindAncSoapEditable = function () {
                document.querySelectorAll('[data-anc-soap-subjective], [data-anc-soap-objective], [data-anc-soap-assessment], [data-anc-soap-plan]').forEach(function (field) {
                    if (field.dataset.boundSoapEdit === '1') return;
                    field.dataset.boundSoapEdit = '1';
                    field.addEventListener('input', function () {
                        field.dataset.soapEdited = '1';
                    });
                });
            };
            var buildAncSoapSummary = function () {
                var text = function (selector, fallback) {
                    var el = q(selector);
                    var value = String(el?.value || el?.textContent || '').trim();
                    return value !== '' ? value : (fallback || '-');
                };
                var checkedComplaints = Array.from(document.querySelectorAll('[data-anc-complaint-option]:checked'))
                    .map(function (el) { return String(el.value || '').trim(); })
                    .filter(Boolean);
                var complaintText = checkedComplaints.length > 0 ? checkedComplaints.join(', ') : text('[data-anc-complaint-input]', '-');
                var dangerSigns = Array.from(document.querySelectorAll('[data-anc-tab-panel="tanda-bahaya"] input[type="checkbox"]:checked'))
                    .map(function (el) { return String(el.closest('label')?.textContent || '').trim(); })
                    .filter(Boolean);
                var dangerText = dangerSigns.length > 0 ? dangerSigns.join(', ') : 'Tidak ada tanda bahaya yang dicentang';
                var ttLabel = text('[data-anc-immunization-tt-display]', 'TT0 - Belum imunisasi TT/Td');

                var subjective = 'Keluhan: ' + complaintText + '. Tanda bahaya: ' + dangerText + '.';
                var objective = [
                    'BB ' + text('[data-anc-weight-input]', '-'),
                    'TB ' + text('[data-anc-height-input]', '-'),
                    'TD ' + text('[data-anc-systolic-input]', '-') + '/' + text('[data-anc-diastolic-input]', '-'),
                    'LiLA ' + text('[data-anc-lila-input]', '-'),
                    'TFU ' + text('[data-anc-tfu-input]', '-'),
                    'DJJ ' + text('[data-anc-djj-input]', '-'),
                    'TT ' + ttLabel,
                    'Fe ' + text('[data-anc-tablet-fe-input]', '-')
                ].join(' | ');
                var assessment = text('[data-anc-case-note-input]', 'Ibu hamil dengan kondisi umum stabil, lanjut pemantauan ANC berkala.');
                var temuWicara = text('[data-anc-temu-wicara-input]', '-');
                var prescriptionLines = collectAncPrescriptionRows();
                var prescriptionNote = text('[data-anc-prescription-note]', '');
                var prescriptionText = prescriptionLines.length > 0 ? prescriptionLines.join(' | ') : '-';
                if (prescriptionNote) {
                    prescriptionText += ' (Catatan: ' + prescriptionNote + ')';
                }

                var plan = [
                    'Resep: ' + prescriptionText,
                    'Temu wicara: ' + temuWicara
                ].join('\n');

                return {
                    subjective: subjective,
                    objective: objective,
                    assessment: assessment,
                    plan: plan,
                };
            };
            var renderAncSoapSummary = function () {
                var soap = buildAncSoapSummary();
                var subj = q('[data-anc-soap-subjective]');
                var obj = q('[data-anc-soap-objective]');
                var ass = q('[data-anc-soap-assessment]');
                var plan = q('[data-anc-soap-plan]');
                if (subj && subj.dataset.soapEdited !== '1') subj.value = soap.subjective;
                if (obj && obj.dataset.soapEdited !== '1') obj.value = soap.objective;
                if (ass && ass.dataset.soapEdited !== '1') ass.value = soap.assessment;
                if (plan && plan.dataset.soapEdited !== '1') plan.value = soap.plan;
            };
            var setAncTab = function (tabKey) {
                var key = ancTabs.includes(tabKey) ? tabKey : ancTabs[0];
                var index = ancTabs.indexOf(key);
                document.querySelectorAll('[data-anc-tab-panel]').forEach(function (panel) {
                    panel.classList.toggle('is-active', panel.getAttribute('data-anc-tab-panel') === key);
                });
                document.querySelectorAll('[data-anc-tab-target]').forEach(function (button) {
                    var active = button.getAttribute('data-anc-tab-target') === key;
                    button.classList.toggle('is-active', active);
                    button.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                var labels = {
                    'keluhan': 'Keluhan Hari Ini',
                    'tanda-bahaya': 'Pemeriksaan ANC',
                    'pemeriksaan': 'Pemeriksaan ANC 10T',
                    'catatan': 'Tatalaksana Kasus dan Temu Wicara',
                    'resep-tindakan': 'Resep Obat dan Tindakan',
                    'soap': 'Ringkasan SOAP',
                };
                var prevBtn = q('[data-anc-tab-prev]');
                var nextBtn = q('[data-anc-tab-next]');
                if (prevBtn) prevBtn.disabled = index <= 0;
                if (nextBtn) nextBtn.textContent = index >= ancTabs.length - 1 ? 'Simpan Pemeriksaan ANC' : 'Berikutnya';
                if (key === 'soap') {
                    var ancModal = q('[data-anc-modal]');
                    if (ancModal && ancModal.dataset.soapInitialized !== '1') {
                        ancModal.dataset.soapInitialized = '1';
                    }
                    renderAncSoapSummary();
                }
            };
            var applyContextToAncModal = function (ctx) {
                if (!ctx) return;
                var nameNode = q('[data-anc-context-name]');
                var ukNode = q('[data-anc-context-uk]');
                var visitNode = q('[data-anc-context-visit]');
                var riskNode = q('[data-anc-context-risk]');
                var avatarNode = q('[data-anc-context-avatar]');
                var complaintNode = q('[data-anc-complaint-input]');
                if (nameNode) nameNode.textContent = String(ctx.patientName || 'Ny. S');
                if (avatarNode && ctx.avatar) avatarNode.src = String(ctx.avatar);
                var pregnancies = Array.isArray(ctx.pregnancies) ? ctx.pregnancies : [];
                var active = pregnancies.find(function (row) { return String(row?.status || '').toLowerCase() === 'aktif'; }) || pregnancies[0] || null;
                var weeks = Number.parseInt(active?.weeks, 10);
                var ukLabel = Number.isFinite(weeks) && weeks >= 0 ? String(weeks) + ' Minggu' : '-';
                if (ukNode) ukNode.textContent = ukLabel;
                var visitCount = pregnancies.length > 0 ? pregnancies.length : 1;
                if (visitNode) visitNode.textContent = 'Ke-' + String(visitCount);
                if (riskNode) riskNode.textContent = String(active?.risk || currentScreeningContext?.riskLabel || 'Rendah');
                if (complaintNode) complaintNode.value = String(ctx.initialComplaint || '');
                var normalizedComplaint = String(ctx.initialComplaint || '').toLowerCase();
                document.querySelectorAll('[data-anc-complaint-option]').forEach(function (checkbox) {
                    if (!(checkbox instanceof HTMLInputElement)) return;
                    var value = String(checkbox.value || '').toLowerCase();
                    var aliases = [value];
                    if (value === 'mual / muntah') aliases.push('mual/muntah', 'mual muntah', 'mual', 'muntah');
                    if (value === 'kaki bengkak') aliases.push('bengkak kaki');
                    checkbox.checked = aliases.some(function (alias) {
                        return alias !== '' && normalizedComplaint.includes(alias);
                    });
                    checkbox.closest('[data-anc-complaint-pill]')?.classList.toggle('is-active', checkbox.checked);
                });
                syncAncComplaintTextarea();
            };
            var syncAncComplaintTextarea = function () {
                var complaintNode = q('[data-anc-complaint-input]');
                if (!complaintNode) return;
                var options = Array.from(document.querySelectorAll('[data-anc-complaint-option]'));
                if (options.length === 0) return;
                var selected = options.filter(function (checkbox) { return checkbox.checked; })
                    .map(function (checkbox) { return String(checkbox.value || '').trim(); })
                    .filter(Boolean);
                complaintNode.value = selected.join(' / ');
            };
            var bindAncComplaintPills = function () {
                document.querySelectorAll('[data-anc-complaint-option]').forEach(function (checkbox) {
                    if (!(checkbox instanceof HTMLInputElement)) return;
                    if (checkbox.dataset.boundAncComplaint === '1') return;
                    checkbox.dataset.boundAncComplaint = '1';
                    checkbox.addEventListener('change', function () {
                        checkbox.closest('[data-anc-complaint-pill]')?.classList.toggle('is-active', checkbox.checked);
                        syncAncComplaintTextarea();
                    });
                    checkbox.closest('[data-anc-complaint-pill]')?.classList.toggle('is-active', checkbox.checked);
                });
                syncAncComplaintTextarea();
            };
            var bindAncImmunizationDisplay = function () {
                var ttValueInput = q('[data-anc-immunization-tt][data-stepper-value]');
                var ttDisplayInput = q('[data-anc-immunization-tt-display]');
                if (!ttValueInput || !ttDisplayInput) return;
                var labels = {
                    0: 'TT0 - Belum imunisasi TT/Td',
                    1: 'TT1 - Belum proteksi optimal',
                    2: 'TT2 - Proteksi 3 tahun',
                    3: 'TT3 - Proteksi 5 tahun',
                    4: 'TT4 - Proteksi 10 tahun',
                    5: 'TT5 - Proteksi >25 tahun',
                };
                var sync = function () {
                    var n = Number.parseInt(String(ttValueInput.value || '0'), 10);
                    if (!Number.isFinite(n)) n = 0;
                    n = Math.max(0, Math.min(5, n));
                    ttValueInput.value = String(n);
                    ttDisplayInput.value = labels[n] || labels[0];
                };
                if (ttValueInput.dataset.boundTtLabel !== '1') {
                    ttValueInput.dataset.boundTtLabel = '1';
                    ttValueInput.addEventListener('input', sync);
                    ttValueInput.addEventListener('change', sync);
                }
                sync();
            };
            var closeAncModal = function () {
                var ancModal = q('[data-anc-modal]');
                if (!ancModal) return;
                ancModal.classList.remove('is-open');
                ancModal.hidden = true;
                body.classList.remove('siria-anc-modal-open');
            };
            var openPregnancyModal = function () {
                var pregnancyModal = q('[data-pregnancy-modal]');
                if (!pregnancyModal) return;
                pregnancyModal.hidden = false;
                pregnancyModal.classList.add('is-open');
                body.classList.add('siria-pregnancy-modal-open');
            };
            var closePregnancyModal = function () {
                var pregnancyModal = q('[data-pregnancy-modal]');
                if (!pregnancyModal) return;
                pregnancyModal.classList.remove('is-open');
                pregnancyModal.hidden = true;
                body.classList.remove('siria-pregnancy-modal-open');
            };

            var onClick = function (event) {
                var target = event.target;
                if (!(target instanceof Element)) return;
                var openAncBtn = target.closest('[data-open-anc-modal]');
                if (openAncBtn) {
                    event.preventDefault();
                    event.stopPropagation();
                    closeAccepted();
                    openAncModal();
                    return;
                }
                var openScreeningBtn = target.closest('[data-open-screening-modal]');
                if (openScreeningBtn) {
                    event.preventDefault();
                    event.stopPropagation();
                    closeAccepted();
                    openScreeningModal();
                    return;
                }
                var openPregnancyBtn = target.closest('[data-open-pregnancy-modal]');
                if (openPregnancyBtn) {
                    event.preventDefault();
                    event.stopPropagation();
                    closeAccepted();
                    openPregnancyModal();
                    return;
                }
                var detailBtn = target.closest('[data-open-patient-detail]');
                if (detailBtn) {
                    event.preventDefault();
                    event.stopPropagation();
                    openPatientDetail(detailBtn);
                    return;
                }
                var actionBtn = target.closest('[data-reg-actions] .pasien-btn[data-reg-action]');
                if (actionBtn) {
                    event.preventDefault();
                    event.stopPropagation();
                    var action = String(actionBtn.dataset.regAction || '').trim();
                    var ctx = buildContext(actionBtn);
                    var modals = getModals();
                    if (action === 'accept-with-schedule') {
                        activeRegActionsWrap = actionBtn.closest('[data-reg-actions]');
                        applyContextToAccept(ctx);
                        lockedOpen.acceptScheduleModal = true;
                        lockedOpen.rejectModal = false;
                        lockedOpen.screeningPathModal = false;
                        saveModalState({ type: 'accept', ctx: ctx });
                        openSingle(modals.acceptScheduleModal);
                        return;
                    }
                    if (action === 'open-reject-modal') {
                        lockedOpen.acceptScheduleModal = false;
                        lockedOpen.rejectModal = true;
                        lockedOpen.screeningPathModal = false;
                        saveModalState({ type: 'reject', cancelMode: false, ctx: ctx });
                        openReject(ctx, false);
                        return;
                    }
                    if (action === 'open-cancel-modal') {
                        lockedOpen.acceptScheduleModal = false;
                        lockedOpen.rejectModal = true;
                        lockedOpen.screeningPathModal = false;
                        saveModalState({ type: 'reject', cancelMode: true, ctx: ctx });
                        openReject(ctx, true);
                        return;
                    }
                    if (action === 'mark-completed') {
                        activeRegActionsWrap = actionBtn.closest('[data-reg-actions]');
                        applyContextToPath(ctx);
                        body.classList.add('siria-force-path-open');
                        lockedOpen.acceptScheduleModal = false;
                        lockedOpen.rejectModal = false;
                        lockedOpen.screeningPathModal = true;
                        saveModalState({ type: 'screening', ctx: ctx });
                        openSingle(modals.screeningPathModal);
                        return;
                    }
                    return;
                }
            };
            var sanitizeStepperInput = function (input, min, max) {
                if (!input) return 0;
                var raw = String(input.value || '');
                var digits = raw.replace(/\D+/g, '');
                var next = digits === '' ? 0 : Number.parseInt(digits, 10);
                if (!Number.isFinite(next)) next = 0;
                if (Number.isFinite(min)) next = Math.max(min, next);
                if (Number.isFinite(max)) next = Math.min(max, next);
                input.value = String(next);
                return next;
            };
            var handleScreeningStepperClick = function (target) {
                var btn = target.closest('[data-stepper-action]');
                if (!btn) return false;
                var stepper = btn.closest('[data-screening-stepper]');
                if (!stepper) return false;
                var input = stepper.querySelector('[data-stepper-value]');
                if (!input) return false;
                var min = Number.parseInt(stepper.getAttribute('data-stepper-min') || '0', 10);
                var max = Number.parseInt(stepper.getAttribute('data-stepper-max') || '', 10);
                var current = sanitizeStepperInput(input, Number.isFinite(min) ? min : 0, Number.isFinite(max) ? max : undefined);
                var action = String(btn.getAttribute('data-stepper-action') || '');
                var next = action === 'increase' ? current + 1 : current - 1;
                if (Number.isFinite(min)) next = Math.max(min, next);
                if (Number.isFinite(max)) next = Math.min(max, next);
                if (next < 0) next = 0;
                input.value = String(next);
                input.dispatchEvent(new Event('input', { bubbles: true }));
                return true;
            };
            var bindScreeningStepperInputs = function () {
                document.querySelectorAll('[data-screening-stepper] [data-stepper-value]').forEach(function (input) {
                    if (input.dataset.stepperBound === '1') return;
                    input.dataset.stepperBound = '1';
                    var stepper = input.closest('[data-screening-stepper]');
                    var min = Number.parseInt(stepper?.getAttribute('data-stepper-min') || '0', 10);
                    var max = Number.parseInt(stepper?.getAttribute('data-stepper-max') || '', 10);
                    input.addEventListener('input', function () {
                        sanitizeStepperInput(input, Number.isFinite(min) ? min : 0, Number.isFinite(max) ? max : undefined);
                    });
                    input.addEventListener('blur', function () {
                        sanitizeStepperInput(input, Number.isFinite(min) ? min : 0, Number.isFinite(max) ? max : undefined);
                    });
                    input.addEventListener('keydown', function (event) {
                        var allowed = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Home', 'End'];
                        if (allowed.includes(event.key)) return;
                        if (!/^\d$/.test(event.key)) {
                            event.preventDefault();
                        }
                    });
                });
            };
            var normalizeBmiNumber = function (raw) {
                var cleaned = String(raw || '').replace(/[^0-9.]/g, '');
                var firstDot = cleaned.indexOf('.');
                if (firstDot !== -1) {
                    cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
                }
                if (cleaned === '' || cleaned === '.') return 0;
                var value = Number.parseFloat(cleaned);
                return Number.isFinite(value) ? value : 0;
            };
            var setBmiInputValue = function (input, value) {
                var fixed = (Math.round((value + Number.EPSILON) * 10) / 10).toFixed(1);
                input.value = fixed;
            };
            var refreshBmiSummary = function () {
                var weightInput = q('[data-bmi-stepper="weight"] [data-bmi-stepper-value]');
                var heightInput = q('[data-bmi-stepper="height"] [data-bmi-stepper-value]');
                var weightHidden = q('[data-screening-number="weight"]');
                var heightHidden = q('[data-screening-number="height"]');
                var bmiNode = q('[data-screening-bmi]');
                var statusNode = q('[data-screening-bmi-status]');
                var w = normalizeBmiNumber(weightInput ? weightInput.value : 0);
                var hCm = normalizeBmiNumber(heightInput ? heightInput.value : 0);
                if (weightHidden) weightHidden.value = String(w);
                if (heightHidden) heightHidden.value = String(hCm);
                var bmi = 0;
                if (w > 0 && hCm > 0) {
                    var hM = hCm / 100;
                    bmi = w / (hM * hM);
                }
                var bmiText = (Math.round((bmi + Number.EPSILON) * 10) / 10).toFixed(1);
                if (bmiNode) bmiNode.textContent = bmiText;
                if (statusNode) {
                    if (bmi <= 0) statusNode.textContent = 'Belum dinilai';
                    else if (bmi < 18.5) statusNode.textContent = 'Kurus';
                    else if (bmi < 25) statusNode.textContent = 'Normal';
                    else if (bmi < 30) statusNode.textContent = 'Overweight';
                    else statusNode.textContent = 'Obesitas';
                }
            };
            var bindBmiSteppers = function () {
                document.querySelectorAll('[data-bmi-stepper]').forEach(function (stepper) {
                    if (stepper.dataset.bmiBound === '1') return;
                    stepper.dataset.bmiBound = '1';
                    var input = stepper.querySelector('[data-bmi-stepper-value]');
                    if (!input) return;
                    var min = Number.parseFloat(stepper.getAttribute('data-bmi-min') || '0');
                    var step = Number.parseFloat(stepper.getAttribute('data-bmi-step') || '0.1');

                    input.addEventListener('input', function () {
                        // Keep typing natural: allow digits + one dot while user types.
                        var cleaned = String(input.value || '').replace(/[^0-9.]/g, '');
                        var firstDot = cleaned.indexOf('.');
                        if (firstDot !== -1) {
                            cleaned = cleaned.slice(0, firstDot + 1) + cleaned.slice(firstDot + 1).replace(/\./g, '');
                        }
                        input.value = cleaned;
                        refreshBmiSummary();
                    });
                    input.addEventListener('blur', function () {
                        var next = normalizeBmiNumber(input.value);
                        if (Number.isFinite(min)) next = Math.max(min, next);
                        setBmiInputValue(input, next);
                        refreshBmiSummary();
                    });
                    input.addEventListener('keydown', function (event) {
                        var allowed = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Home', 'End'];
                        if (allowed.includes(event.key)) return;
                        if (event.key === '.' && !String(input.value || '').includes('.')) return;
                        if (!/^\d$/.test(event.key)) {
                            event.preventDefault();
                        }
                    });

                    stepper.querySelectorAll('[data-bmi-action]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            var current = normalizeBmiNumber(input.value);
                            var action = btn.getAttribute('data-bmi-action');
                            var next = action === 'increase' ? current + step : current - step;
                            if (Number.isFinite(min)) next = Math.max(min, next);
                            setBmiInputValue(input, next);
                            refreshBmiSummary();
                        });
                    });

                    setBmiInputValue(input, normalizeBmiNumber(input.value));
                });
                refreshBmiSummary();
            };

            var closeAccepted = function () {
                var modals = getModals();
                hide(modals.acceptedModal);
            };
            var closeSchedule = function () {
                var modals = getModals();
                lockedOpen.acceptScheduleModal = false;
                clearModalState();
                hide(modals.acceptScheduleModal);
            };
            var closeReject = function () {
                var modals = getModals();
                lockedOpen.rejectModal = false;
                clearModalState();
                hide(modals.rejectModal);
            };
            var closeScreening = function () {
                var modals = getModals();
                lockedOpen.screeningPathModal = false;
                clearModalState();
                hide(modals.screeningPathModal);
                body.classList.remove('siria-force-path-open');
            };
            var syncScreeningModalContext = function () {
                var srcName = q('[data-screening-context-patient-name]');
                var srcMeta = q('[data-screening-context-patient-meta]');
                var srcAvatar = q('[data-screening-context-patient-avatar]');
                var destName = q('[data-screening-modal-context-name]');
                var destMeta = q('[data-screening-modal-context-meta]');
                var destAvatar = q('[data-screening-modal-context-avatar]');
                if (destName && srcName) destName.textContent = String(srcName.textContent || '-').trim() || '-';
                if (destMeta && srcMeta) destMeta.textContent = String(srcMeta.textContent || '-').trim() || '-';
                if (destAvatar && srcAvatar && srcAvatar.getAttribute('src')) {
                    destAvatar.setAttribute('src', String(srcAvatar.getAttribute('src')));
                }
            };
            var initScreeningHphtDatepicker = function () {
                var hphtInput = q('[data-screening-hpht]');
                if (!hphtInput || hphtInput.dataset.datepickerReady === '1') return;
                if (!window.flatpickr) return;
                var hplInput = q('[data-screening-hpl]');
                var usiaInput = q('[data-screening-usia]');
                var formatDateId = function (date) {
                    if (!(date instanceof Date) || Number.isNaN(date.getTime())) return '';
                    var monthNames = ['januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember'];
                    var d = String(date.getDate()).padStart(2, '0');
                    var m = monthNames[date.getMonth()] || '';
                    var y = date.getFullYear();
                    return d + ' ' + m + ' ' + y;
                };
                var updateDerivedFromHpht = function (hphtDate) {
                    if (!(hphtDate instanceof Date) || Number.isNaN(hphtDate.getTime())) {
                        if (hplInput) hplInput.value = '';
                        if (usiaInput) usiaInput.value = '';
                        return;
                    }
                    var hplDate = new Date(hphtDate);
                    hplDate.setDate(hplDate.getDate() + 280);
                    if (hplInput) hplInput.value = formatDateId(hplDate);

                    var today = new Date();
                    today.setHours(0, 0, 0, 0);
                    var hphtOnly = new Date(hphtDate);
                    hphtOnly.setHours(0, 0, 0, 0);
                    var diffMs = today.getTime() - hphtOnly.getTime();
                    var diffDays = Math.floor(diffMs / 86400000);
                    if (diffDays < 0) diffDays = 0;
                    var weeks = Math.floor(diffDays / 7);
                    var days = diffDays % 7;
                    if (usiaInput) usiaInput.value = weeks + ' minggu ' + days + ' hari';
                };
                if (window.flatpickr) {
                    var picker = window.flatpickr(hphtInput, {
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd F Y',
                        altInputClass: 'siria-screening-input-pill siria-screening-input-pill-auto',
                        allowInput: false,
                        disableMobile: true,
                        monthSelectorType: 'dropdown',
                        yearSelectorType: 'dropdown',
                        minDate: '1930-01-01',
                        maxDate: new Date(),
                        locale: window.flatpickr?.l10ns?.id || 'default',
                        onReady: function (_selectedDates, _dateStr, fp) {
                            if (window.SiriaDatepicker && typeof window.SiriaDatepicker.buildYearDropdown === 'function') {
                                window.SiriaDatepicker.buildYearDropdown(fp);
                            }
                            if (fp.selectedDates && fp.selectedDates.length) {
                                updateDerivedFromHpht(fp.selectedDates[0]);
                            }
                        },
                        onChange: function (selectedDates) {
                            updateDerivedFromHpht(selectedDates && selectedDates.length ? selectedDates[0] : null);
                        }
                    });
                    if (picker && typeof picker.open === 'function') {
                        screeningHphtPicker = picker;
                        var openPicker = function () { picker.open(); };
                        hphtInput.addEventListener('focus', openPicker);
                        hphtInput.addEventListener('click', openPicker);
                        hphtInput.addEventListener('touchstart', openPicker, { passive: true });
                        if (picker.altInput) {
                            picker.altInput.addEventListener('focus', openPicker);
                            picker.altInput.addEventListener('click', openPicker);
                            picker.altInput.addEventListener('touchstart', openPicker, { passive: true });
                        }
                        hphtInput.dataset.datepickerReady = '1';
                    }
                }
            };
                var screeningPanelKeys = Array.from(document.querySelectorAll('[data-screening-panel]')).map(function (panel) {
                    return String(panel.getAttribute('data-screening-panel') || '').trim();
                }).filter(Boolean);
                var getCheckedTexts = function (panelKey) {
                    var panel = document.querySelector('[data-screening-panel="' + panelKey + '"]');
                    if (!panel) return [];
                    return Array.from(panel.querySelectorAll('.siria-screening-check input[type="checkbox"]:checked'))
                        .map(function (input) {
                            var label = input.closest('label');
                            var text = label ? String((label.querySelector('span')?.textContent || '')).trim() : '';
                            return text;
                        })
                        .filter(Boolean);
                };
                var buildScreeningPayload = function () {
                    var patientId = String(q('[data-screening-patient-id]')?.value || activeRegActionsWrap?.dataset?.patientId || currentScreeningContext?.patientId || '').trim();
                    var patientRef = String(q('[data-screening-patient-ref]')?.value || activeRegActionsWrap?.dataset?.patientRef || currentScreeningContext?.patientRef || '').trim();
                    var pregnancyId = String(q('[data-screening-pregnancy-id]')?.value || activeRegActionsWrap?.dataset?.pregnancyId || currentScreeningContext?.pregnancyId || '').trim();
                    var planned = String(q('[data-planned-pregnancy-value]')?.value || 'ya').toLowerCase();
                    var riskFactors = Array.from(document.querySelectorAll('[data-risk-factor]:checked'))
                        .map(function (item) { return String(item.getAttribute('data-risk-key') || '').trim(); })
                        .filter(Boolean);
                    var parseIntSafe = function (value, fallback) {
                        var n = Number.parseInt(String(value || ''), 10);
                        return Number.isFinite(n) ? n : fallback;
                    };
                    var parseFloatSafe = function (value, fallback) {
                        var n = Number.parseFloat(String(value || '').replace(',', '.'));
                        return Number.isFinite(n) ? n : fallback;
                    };
                    var isoDate = function (date) {
                        if (!(date instanceof Date) || Number.isNaN(date.getTime())) return null;
                        var y = date.getFullYear();
                        var m = String(date.getMonth() + 1).padStart(2, '0');
                        var d = String(date.getDate()).padStart(2, '0');
                        return y + '-' + m + '-' + d;
                    };
                    var hphtRaw = String(q('[data-screening-hpht]')?.value || '').trim();
                    var hphtDate = /^\d{4}-\d{2}-\d{2}$/.test(hphtRaw) ? new Date(hphtRaw + 'T00:00:00') : null;
                    var hplDate = hphtDate ? new Date(hphtDate) : null;
                    if (hplDate) hplDate.setDate(hplDate.getDate() + 280);
                    return {
                        patient_id: patientId || null,
                        patient_ref: patientRef || null,
                        pregnancy_id: pregnancyId || null,
                        hpht: isoDate(hphtDate),
                        hpl: isoDate(hplDate),
                        kehamilan_direncanakan: planned === 'ya',
                        jarak_kehamilan_tahun: parseIntSafe(q('[data-jarak-stepper] [data-stepper-value]')?.value, 0),
                        gravida: parseIntSafe(q('[data-gpa-stepper="g"] [data-stepper-value]')?.value, 1),
                        para: parseIntSafe(q('[data-gpa-stepper="p"] [data-stepper-value]')?.value, 0),
                        abortus: parseIntSafe(q('[data-gpa-stepper="a"] [data-stepper-value]')?.value, 0),
                        berat_badan: parseFloatSafe(q('[data-bmi-stepper="weight"] [data-bmi-stepper-value]')?.value, 0),
                        tinggi_badan: parseFloatSafe(q('[data-bmi-stepper="height"] [data-bmi-stepper-value]')?.value, 0),
                        imt: parseFloatSafe(q('[data-screening-bmi]')?.textContent, 0),
                        riwayat_obstetri: getCheckedTexts('obstetri'),
                        riwayat_penyakit_ibu: getCheckedTexts('penyakit-ibu'),
                        riwayat_penyakit_keluarga: getCheckedTexts('penyakit-keluarga'),
                        riwayat_operasi: getCheckedTexts('operasi'),
                        riwayat_alergi: getCheckedTexts('alergi'),
                        riwayat_sosial_kebiasaan: getCheckedTexts('sosial'),
                        faktor_risiko: riskFactors,
                        jumlah_faktor_risiko: riskFactors.length,
                    };
                };
                var saveScreeningData = async function () {
                    if (isSavingScreening) return false;
                    var nextBtn = q('[data-screening-next]');
                    var prevBtn = q('[data-screening-prev]');
                    isSavingScreening = true;
                    if (nextBtn) {
                        nextBtn.disabled = true;
                        nextBtn.textContent = 'Menyimpan....';
                    }
                    if (prevBtn) prevBtn.disabled = true;
                    try {
                        var response = await fetch(screeningStoreEndpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(buildScreeningPayload()),
                        });
                        var payload = await response.json().catch(function () { return {}; });
                        if (!response.ok || payload.ok !== true) {
                            throw new Error(payload.message || 'Hasil skrining gagal disimpan.');
                        }
                        var toInt = function (value, fallback) {
                            var n = Number.parseInt(String(value || ''), 10);
                            return Number.isFinite(n) ? n : fallback;
                        };
                        var newPregnancySummary = {
                            id: String(payload.pregnancy_id || ''),
                            label: 'G' + String(toInt(q('[data-gpa-stepper="g"] [data-stepper-value]')?.value, 1)) + ' P' + String(toInt(q('[data-gpa-stepper="p"] [data-stepper-value]')?.value, 0)) + ' A' + String(toInt(q('[data-gpa-stepper="a"] [data-stepper-value]')?.value, 0)),
                            usia: String(q('[data-screening-usia]')?.value || '-'),
                            trimester: '-',
                            hpl: String(q('[data-screening-hpl]')?.value || '-'),
                            status: 'Aktif'
                        };
                        if (currentScreeningContext) {
                            var list = Array.isArray(currentScreeningContext.pregnancies) ? currentScreeningContext.pregnancies.slice() : [];
                            var idx = list.findIndex(function (item) { return String(item?.id || '') === String(newPregnancySummary.id || ''); });
                            if (idx >= 0) list[idx] = Object.assign({}, list[idx], newPregnancySummary);
                            else list.push(newPregnancySummary);
                            currentScreeningContext.pregnancies = list;
                            renderPathPregnancyList(list);
                        }
                        closeScreeningModal();
                        var result = await showPinkAlert('success', 'Skrining Tersimpan', 'Hasil skrining berhasil disimpan.', 'Lanjutkan Pemeriksaan');
                        if (result && result.isConfirmed) {
                            var modals = getModals();
                            lockedOpen.screeningPathModal = true;
                            openSingle(modals.screeningPathModal);
                            body.classList.add('siria-force-path-open');
                            await refreshPathModalData();
                        }
                        return true;
                    } catch (error) {
                        showPinkAlert('error', 'Gagal', error?.message || 'Hasil skrining gagal disimpan.');
                        return false;
                    } finally {
                        isSavingScreening = false;
                        if (nextBtn) {
                            nextBtn.disabled = false;
                            var activeAfterSave = getActiveScreeningStep();
                            nextBtn.textContent = activeAfterSave >= (screeningPanelKeys.length - 1) ? 'Simpan' : 'Berikutnya';
                        }
                        if (prevBtn) prevBtn.disabled = false;
                    }
                };
                var setScreeningStep = function (index) {
                if (!screeningPanelKeys.length) return;
                var safeIndex = Math.max(0, Math.min(screeningPanelKeys.length - 1, index));
                var activeKey = screeningPanelKeys[safeIndex];

                document.querySelectorAll('[data-screening-panel]').forEach(function (panel) {
                    panel.classList.toggle('is-active', panel.getAttribute('data-screening-panel') === activeKey);
                });
                document.querySelectorAll('[data-screening-tab-target]').forEach(function (tab) {
                    var isActive = tab.getAttribute('data-screening-tab-target') === activeKey;
                    tab.classList.toggle('is-active', isActive);
                    tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                var prevBtn = q('[data-screening-prev]');
                var nextBtn = q('[data-screening-next]');
                if (prevBtn) prevBtn.disabled = safeIndex === 0;
                if (nextBtn) nextBtn.textContent = safeIndex === screeningPanelKeys.length - 1 ? 'Simpan' : 'Berikutnya';
                updateScreeningResultSummary();
            };
            var getActiveScreeningStep = function () {
                var activePanel = document.querySelector('[data-screening-panel].is-active');
                if (!activePanel) return 0;
                var key = String(activePanel.getAttribute('data-screening-panel') || '').trim();
                var idx = screeningPanelKeys.indexOf(key);
                return idx < 0 ? 0 : idx;
            };
            var updateScreeningResultSummary = function () {
                var output = q('[data-risk-output-text]');
                var summaryCard = q('[data-risk-summary-card]');
                if (!output) return;
                var activePanel = document.querySelector('[data-screening-panel].is-active');
                var nextBtn = q('[data-screening-next]');
                if (activePanel && nextBtn) {
                    var isHasilPanel = String(activePanel.getAttribute('data-screening-panel') || '') === 'hasil';
                    if (isHasilPanel) nextBtn.textContent = 'Simpan';
                }
                var score = 0;
                document.querySelectorAll('[data-risk-factor]:checked').forEach(function (item) {
                    var weight = Number.parseInt(item.getAttribute('data-risk-weight') || '0', 10);
                    if (Number.isFinite(weight)) score += weight;
                });
                var bmi = Number.parseFloat(String(q('[data-screening-bmi]')?.textContent || '0').replace(',', '.')) || 0;
                if (bmi > 0 && (bmi < 18.5 || bmi >= 30)) score += 1;
                var planned = String(q('[data-planned-pregnancy-value]')?.value || '').toLowerCase();
                if (planned === 'tidak') score += 1;

                var level = 'Rendah';
                var advice = 'Lanjut ANC rutin, edukasi nutrisi, dan kontrol sesuai jadwal.';
                var toneClass = 'risk-low';
                var icon = 'fa-shield-heart';
                if (score >= 4) {
                    level = 'Tinggi';
                    advice = 'Perlu pemantauan ketat, evaluasi dokter, dan pertimbangan rujukan.';
                    toneClass = 'risk-high';
                    icon = 'fa-triangle-exclamation';
                } else if (score >= 2) {
                    level = 'Sedang';
                    advice = 'Perlu kontrol lebih sering dan evaluasi berkala.';
                    toneClass = 'risk-medium';
                    icon = 'fa-stethoscope';
                }
                if (summaryCard) {
                    summaryCard.classList.remove('risk-low', 'risk-medium', 'risk-high');
                    summaryCard.classList.add(toneClass);
                }
                var formatHumanDate = function (raw) {
                    var value = String(raw || '').trim();
                    if (!value) return '-';
                    var parsed = null;
                    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                        parsed = new Date(value + 'T00:00:00');
                    } else {
                        var parts = value.split('/');
                        if (parts.length === 3) {
                            parsed = new Date(parts[2] + '-' + parts[1] + '-' + parts[0] + 'T00:00:00');
                        }
                    }
                    if (!(parsed instanceof Date) || Number.isNaN(parsed.getTime())) return value;
                    var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    var d = String(parsed.getDate()).padStart(2, '0');
                    var m = months[parsed.getMonth()] || '';
                    var y = parsed.getFullYear();
                    return d + ' ' + m + ' ' + y;
                };
                var hphtVal = formatHumanDate(String(q('[data-screening-hpht]')?.value || ''));
                var hplVal = formatHumanDate(String(q('[data-screening-hpl]')?.value || ''));
                output.innerHTML =
                    '<div class="siria-risk-layout">' +
                        '<section class="siria-risk-pane">' +
                            '<div class="siria-risk-summary">' +
                                '<span class="siria-risk-summary-icon"><i class="fa-solid ' + icon + '"></i></span>' +
                                '<span class="siria-risk-summary-pill">Risiko ' + level + '</span>' +
                                '<h4 class="siria-risk-summary-title">Skor ' + score + ' • ' + level + '</h4>' +
                                '<p class="siria-risk-summary-meta">Ringkasan otomatis skrining kehamilan awal</p>' +
                                '<p class="siria-risk-summary-note">' + advice + '</p>' +
                            '</div>' +
                        '</section>' +
                        '<section class="siria-risk-kpi">' +
                            '<article class="siria-risk-kpi-item"><span class="siria-risk-kpi-label">HPHT</span><span class="siria-risk-kpi-value">' + hphtVal + '</span></article>' +
                            '<article class="siria-risk-kpi-item"><span class="siria-risk-kpi-label">HPL</span><span class="siria-risk-kpi-value">' + hplVal + '</span></article>' +
                            '<article class="siria-risk-kpi-item"><span class="siria-risk-kpi-label">IMT</span><span class="siria-risk-kpi-value">' + (q('[data-screening-bmi]')?.textContent || '0.0') + '</span></article>' +
                            '<article class="siria-risk-kpi-item"><span class="siria-risk-kpi-label">Kehamilan</span><span class="siria-risk-kpi-value">' + (planned === 'tidak' ? 'Tidak direncanakan' : 'Direncanakan') + '</span></article>' +
                        '</section>' +
                    '</div>' +
                    '<p class="siria-screening-result-detail">Saran: lanjutkan ANC sesuai tingkat risiko dan evaluasi ulang bila ada keluhan baru.</p>';
            };
            var bindPlannedPregnancyAndWizard = function () {
                document.querySelectorAll('[data-planned-pregnancy-option]').forEach(function (btn) {
                    if (btn.dataset.boundPlanned === '1') return;
                    btn.dataset.boundPlanned = '1';
                    btn.addEventListener('click', function () {
                        var value = String(btn.getAttribute('data-planned-pregnancy-option') || 'ya').toLowerCase();
                        var row = btn.closest('.siria-screening-toggle-row');
                        if (!row) return;
                        row.querySelectorAll('[data-planned-pregnancy-option]').forEach(function (opt) {
                            var active = opt === btn;
                            opt.classList.toggle('is-active', active);
                            opt.setAttribute('aria-pressed', active ? 'true' : 'false');
                        });
                        var hidden = row.querySelector('[data-planned-pregnancy-value]');
                        if (hidden) hidden.value = value;
                        updateScreeningResultSummary();
                    });
                });

                document.querySelectorAll('[data-screening-tab-target]').forEach(function (tab) {
                    if (tab.dataset.boundTab === '1') return;
                    tab.dataset.boundTab = '1';
                    tab.addEventListener('click', function () {
                        var key = String(tab.getAttribute('data-screening-tab-target') || '');
                        var idx = screeningPanelKeys.indexOf(key);
                        if (idx >= 0) setScreeningStep(idx);
                    });
                });

                var prevBtn = q('[data-screening-prev]');
                if (prevBtn && prevBtn.dataset.boundPrev !== '1') {
                    prevBtn.dataset.boundPrev = '1';
                    prevBtn.addEventListener('click', function () {
                        setScreeningStep(getActiveScreeningStep() - 1);
                    });
                }
                var nextBtn = q('[data-screening-next]');
                if (nextBtn && nextBtn.dataset.boundNext !== '1') {
                    nextBtn.dataset.boundNext = '1';
                    nextBtn.addEventListener('click', function () {
                        var current = getActiveScreeningStep();
                        var activeKey = screeningPanelKeys[current] || '';
                        if (activeKey === 'kehamilan') {
                            var hphtInput = q('[data-screening-hpht]');
                            var hphtError = q('[data-hpht-inline-error]');
                            var hphtValue = String(hphtInput?.value || '').trim();
                            var invalidHpht = hphtValue === '';
                            if (hphtError) hphtError.style.display = invalidHpht ? 'block' : 'none';
                            if (invalidHpht) {
                                if (screeningHphtPicker && typeof screeningHphtPicker.open === 'function') {
                                    screeningHphtPicker.open();
                                } else if (hphtInput) {
                                    hphtInput.focus();
                                }
                                return;
                            }
                        }
                        if (activeKey === 'imt') {
                            var weightInput = q('[data-bmi-stepper="weight"] [data-bmi-stepper-value]');
                            var heightInput = q('[data-bmi-stepper="height"] [data-bmi-stepper-value]');
                            var weightError = q('[data-imt-weight-inline-error]');
                            var heightError = q('[data-imt-height-inline-error]');
                            var weight = normalizeBmiNumber(weightInput ? weightInput.value : 0);
                            var height = normalizeBmiNumber(heightInput ? heightInput.value : 0);
                            var invalidWeight = !(weight > 0);
                            var invalidHeight = !(height > 0);

                            if (weightError) weightError.style.display = invalidWeight ? 'block' : 'none';
                            if (heightError) heightError.style.display = invalidHeight ? 'block' : 'none';

                            if (invalidWeight || invalidHeight) {
                                if (invalidWeight && weightInput) weightInput.focus();
                                else if (invalidHeight && heightInput) heightInput.focus();
                                return;
                            }
                        }
                        if (current >= screeningPanelKeys.length - 1) {
                            if (nextBtn) nextBtn.textContent = 'Simpan';
                            saveScreeningData();
                            return;
                        }
                        setScreeningStep(current + 1);
                    });
                }

                setScreeningStep(getActiveScreeningStep());
                document.querySelectorAll('[data-risk-factor]').forEach(function (item) {
                    if (item.dataset.boundRisk === '1') return;
                    item.dataset.boundRisk = '1';
                    item.addEventListener('change', updateScreeningResultSummary);
                });
            };
            var openScreeningModal = function () {
                var screeningModal = q('[data-screening-modal]');
                if (!screeningModal) return;
                syncScreeningModalContext();
                screeningModal.hidden = false;
                screeningModal.classList.add('is-open');
                body.classList.add('siria-screening-modal-open');
                window.setTimeout(initScreeningHphtDatepicker, 0);
                window.setTimeout(initScreeningHphtDatepicker, 120);
                window.setTimeout(initScreeningHphtDatepicker, 350);
                window.setTimeout(function () {
                    bindPlannedPregnancyAndWizard();
                    var current = getActiveScreeningStep();
                    setScreeningStep(current);
                    var nextBtn = q('[data-screening-next]');
                    if (nextBtn && current >= Math.max(0, screeningPanelKeys.length - 1)) {
                        nextBtn.textContent = 'Simpan';
                    }
                }, 0);
            };
            var closeScreeningModal = function () {
                var screeningModal = q('[data-screening-modal]');
                if (!screeningModal) return;
                screeningModal.classList.remove('is-open');
                screeningModal.hidden = true;
                body.classList.remove('siria-screening-modal-open');
            };
            var onScreeningNowClick = function (event) {
                event.preventDefault();
                if (activeRegActionsWrap) {
                    currentScreeningContext = Object.assign({}, currentScreeningContext || {}, {
                        patientId: String(activeRegActionsWrap.dataset.patientId || '').trim(),
                        patientRef: String(activeRegActionsWrap.dataset.patientRef || '').trim(),
                        pregnancyId: String(activeRegActionsWrap.dataset.pregnancyId || '').trim(),
                    });
                }
                closeScreening();
                openScreeningModal();
            };
            var onScreeningPathLanjutanClick = function (event) {
                event.preventDefault();
                closeScreening();
                var modals = getModals();
                lockedOpen.acceptScheduleModal = false;
                lockedOpen.rejectModal = false;
                lockedOpen.screeningPathModal = false;
                openSingle(modals.acceptedModal);
            };
            var onScreeningModalCloseClick = function (event) {
                event.preventDefault();
                closeScreeningModal();
                var modals = getModals();
                lockedOpen.screeningPathModal = true;
                openSingle(modals.screeningPathModal);
                body.classList.add('siria-force-path-open');
            };
            var onScreeningModalBackClick = function (event) {
                event.preventDefault();
                closeScreeningModal();
                var modals = getModals();
                lockedOpen.screeningPathModal = true;
                openSingle(modals.screeningPathModal);
                body.classList.add('siria-force-path-open');
            };
            var onOpenAncModalClick = function (event) {
                event.preventDefault();
                event.stopPropagation();
                applyContextToAncModal(currentScreeningContext || null);
                closeScreening();
                body.classList.remove('siria-force-path-open');
                closeAccepted();
                openAncModal();
            };
            var onAncTabClick = function (event) {
                var button = event.currentTarget;
                if (!(button instanceof Element)) return;
                setAncTab(String(button.getAttribute('data-anc-tab-target') || ''));
            };
            var onAncPrevClick = function () {
                var active = document.querySelector('[data-anc-tab-panel].is-active');
                var current = String(active?.getAttribute('data-anc-tab-panel') || ancTabs[0]);
                var idx = ancTabs.indexOf(current);
                setAncTab(ancTabs[Math.max(0, idx - 1)]);
            };
            var onAncNextClick = function () {
                var active = document.querySelector('[data-anc-tab-panel].is-active');
                var current = String(active?.getAttribute('data-anc-tab-panel') || ancTabs[0]);
                var idx = ancTabs.indexOf(current);
                if (idx >= ancTabs.length - 1) {
                    closeAncModal();
                    return;
                }
                setAncTab(ancTabs[idx + 1]);
            };
            var onOpenScreeningModalClick = function (event) {
                event.preventDefault();
                event.stopPropagation();
                closeAccepted();
                openScreeningModal();
            };
            var onOpenPregnancyModalClick = function (event) {
                event.preventDefault();
                event.stopPropagation();
                closeAccepted();
                openPregnancyModal();
            };
            var restoreOpenModal = function () {
                var saved = readModalState();
                if (!saved || !saved.type) return;
                var modals = getModals();
                var ctx = saved.ctx || null;
                if (saved.type === 'accept') {
                    if (modals.acceptScheduleModal && !modals.acceptScheduleModal.hidden && modals.acceptScheduleModal.classList.contains('is-open')) {
                        return;
                    }
                    lockedOpen.acceptScheduleModal = true;
                    lockedOpen.rejectModal = false;
                    lockedOpen.screeningPathModal = false;
                    applyContextToAccept(ctx);
                    openSingle(modals.acceptScheduleModal);
                    return;
                }
                if (saved.type === 'reject') {
                    if (modals.rejectModal && !modals.rejectModal.hidden && modals.rejectModal.classList.contains('is-open')) {
                        return;
                    }
                    lockedOpen.acceptScheduleModal = false;
                    lockedOpen.rejectModal = true;
                    lockedOpen.screeningPathModal = false;
                    openReject(ctx, !!saved.cancelMode);
                    return;
                }
                if (saved.type === 'screening') {
                    if (modals.screeningPathModal && !modals.screeningPathModal.hidden && modals.screeningPathModal.classList.contains('is-open')) {
                        return;
                    }
                    lockedOpen.acceptScheduleModal = false;
                    lockedOpen.rejectModal = false;
                    lockedOpen.screeningPathModal = true;
                    applyContextToPath(ctx);
                    body.classList.add('siria-force-path-open');
                    openSingle(modals.screeningPathModal);
                }
            };

            if (pageRoot) {
                pageRoot.addEventListener('click', onClick, false);
                pageRoot.addEventListener('click', function (event) {
                    var target = event.target;
                    if (!(target instanceof Element)) return;
                    if (handleScreeningStepperClick(target)) {
                        event.preventDefault();
                    }
                }, false);
            }
            document.querySelectorAll('[data-accept-day-option]').forEach(function (button) {
                button.addEventListener('click', function () {
                    document.querySelectorAll('[data-accept-day-option]').forEach(function (card) {
                        card.classList.remove('is-active');
                    });
                    button.classList.add('is-active');
                    var hiddenDateNode = q('[data-accept-schedule-date]');
                    var hiddenDayNode = q('[data-accept-schedule-day]');
                    var day = String(button.getAttribute('data-day-value') || '-');
                    if (hiddenDayNode) hiddenDayNode.value = day;
                    if (hiddenDateNode) hiddenDateNode.value = String(button.dataset.dayIso || '');
                });
            });
            document.querySelectorAll('[data-time-hour-step]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var hourNode = q('[data-time-hour-value]');
                    if (!hourNode) return;
                    var current = Number.parseInt(hourNode.textContent || '21', 10);
                    var next = button.getAttribute('data-time-hour-step') === 'up' ? current + 1 : current - 1;
                    if (next > 23) next = 0;
                    if (next < 0) next = 23;
                    hourNode.textContent = pad2(next);
                    updateAcceptTimeHiddenAndPreview();
                });
            });
            document.querySelectorAll('[data-time-minute-step]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var minuteNode = q('[data-time-minute-value]');
                    if (!minuteNode) return;
                    var current = Number.parseInt(minuteNode.textContent || '30', 10);
                    var next = button.getAttribute('data-time-minute-step') === 'up' ? current + 5 : current - 5;
                    if (next >= 60) next = 0;
                    if (next < 0) next = 55;
                    minuteNode.textContent = pad2(normalizeMinute(next));
                    updateAcceptTimeHiddenAndPreview();
                });
            });
            var acceptSubmitButton = q('[data-accept-schedule-submit]');
            if (acceptSubmitButton) {
                acceptSubmitButton.addEventListener('click', async function () {
                    if (!activeRegActionsWrap) {
                        showPinkAlert('error', 'Gagal', 'Data pendaftaran tidak ditemukan.');
                        return;
                    }
                    var registrationId = String(activeRegActionsWrap.dataset.registrationId || '').trim();
                    if (!registrationId) {
                        showPinkAlert('error', 'Gagal', 'ID pendaftaran tidak valid.');
                        return;
                    }
                    var visitDay = String(q('[data-accept-schedule-day]')?.value || '').trim();
                    var visitDate = String(q('[data-accept-schedule-date]')?.value || '').trim();
                    var visitTime = String(q('[data-accept-schedule-time]')?.value || '').trim();
                    var note = String(q('[data-accept-schedule-change-note]')?.value || '').trim();
                    if (!visitDay || !visitDate || !visitTime) {
                        showPinkAlert('error', 'Gagal', 'Pilih tanggal dan jam kunjungan terlebih dahulu.');
                        return;
                    }

                    var originalText = acceptSubmitButton.textContent;
                    acceptSubmitButton.disabled = true;
                    acceptSubmitButton.textContent = 'Mengirim...';
                    try {
                        var endpoint = registrationUpdateEndpointTemplate.replace('__REG__', encodeURIComponent(registrationId));
                        var response = await fetch(endpoint, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                status: 'accepted',
                                visit_date: visitDate,
                                visit_day: visitDay,
                                visit_time: visitTime,
                                midwife_note: note,
                            }),
                        });
                        var payload = await response.json().catch(function () { return {}; });
                        if (!response.ok || payload.ok !== true) {
                            throw new Error(payload.message || 'Gagal menyimpan jadwal.');
                        }

                        var statusMain = activeRegActionsWrap.closest('[data-reg-item]')?.querySelector('[data-reg-status-main]');
                        var statusWrap = activeRegActionsWrap.closest('[data-reg-item]')?.querySelector('[data-reg-status-main-wrap]');
                        if (statusMain) statusMain.textContent = 'Dijadwalkan';
                        if (statusWrap) {
                            statusWrap.classList.remove('is-pending', 'is-rejected', 'is-completed');
                            statusWrap.classList.add('is-accepted');
                        }
                        var visitDisplay = activeRegActionsWrap.closest('[data-reg-item]')?.querySelector('[data-reg-visit-display]');
                        if (visitDisplay) {
                            var localizedDate = new Date(visitDate + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                            visitDisplay.innerHTML = '<i class="fa-solid fa-calendar-days" aria-hidden="true"></i>' + localizedDate + ' | ' + visitTime;
                        }
                        activeRegActionsWrap.dataset.currentStatus = 'accepted';
                        activeRegActionsWrap.dataset.visitDay = visitDay;
                        activeRegActionsWrap.dataset.visitDate = visitDate;
                        activeRegActionsWrap.dataset.visitTime = visitTime;
                        showPinkAlert('success', 'Berhasil Disimpan', 'Jadwal kunjungan berhasil diatur.');
                        closeSchedule();
                    } catch (error) {
                        showPinkAlert('error', 'Gagal', error?.message || 'Jadwal tidak berhasil disimpan.');
                    } finally {
                        acceptSubmitButton.disabled = false;
                        acceptSubmitButton.textContent = originalText || 'Atur Jadwal';
                    }
                });
            }
            document.querySelectorAll('.siria-time-wheel').forEach(function (wheel) {
                wheel.addEventListener('wheel', function (event) {
                    event.preventDefault();
                    var isHourWheel = !!wheel.querySelector('[data-time-hour-step]');
                    var isMinuteWheel = !!wheel.querySelector('[data-time-minute-step]');
                    if (!isHourWheel && !isMinuteWheel) return;
                    if (isHourWheel) {
                        var hourNode = q('[data-time-hour-value]');
                        if (!hourNode) return;
                        var currentHour = Number.parseInt(hourNode.textContent || '18', 10);
                        var nextHour = event.deltaY > 0 ? currentHour - 1 : currentHour + 1;
                        if (nextHour > 23) nextHour = 0;
                        if (nextHour < 0) nextHour = 23;
                        hourNode.textContent = pad2(nextHour);
                        updateAcceptTimeHiddenAndPreview();
                        return;
                    }
                    var minuteNode = q('[data-time-minute-value]');
                    if (!minuteNode) return;
                    var currentMinute = Number.parseInt(minuteNode.textContent || '0', 10);
                    var nextMinute = event.deltaY > 0 ? currentMinute - 5 : currentMinute + 5;
                    if (nextMinute >= 60) nextMinute = 0;
                    if (nextMinute < 0) nextMinute = 55;
                    minuteNode.textContent = pad2(normalizeMinute(nextMinute));
                    updateAcceptTimeHiddenAndPreview();
                }, { passive: false });
            });
            document.querySelectorAll('[data-accepted-close]').forEach(function (button) { button.addEventListener('click', closeAccepted); });
            document.querySelectorAll('[data-open-anc-modal]').forEach(function (button) { button.addEventListener('click', onOpenAncModalClick); });
            document.querySelectorAll('[data-open-screening-modal]').forEach(function (button) { button.addEventListener('click', onOpenScreeningModalClick); });
            document.querySelectorAll('[data-open-pregnancy-modal]').forEach(function (button) { button.addEventListener('click', onOpenPregnancyModalClick); });
            document.querySelectorAll('[data-anc-modal-close]').forEach(function (button) { button.addEventListener('click', closeAncModal); });
            document.querySelectorAll('[data-anc-tab-target]').forEach(function (button) { button.addEventListener('click', onAncTabClick); });
            if (q('[data-anc-tab-prev]')) q('[data-anc-tab-prev]').addEventListener('click', onAncPrevClick);
            if (q('[data-anc-tab-next]')) q('[data-anc-tab-next]').addEventListener('click', onAncNextClick);
            document.querySelectorAll('[data-pregnancy-modal-close]').forEach(function (button) { button.addEventListener('click', closePregnancyModal); });
            document.querySelectorAll('[data-accept-schedule-cancel],[data-accept-schedule-close],[data-accept-schedule-back]').forEach(function (button) { button.addEventListener('click', closeSchedule); });
            document.querySelectorAll('[data-reject-cancel],[data-reject-close]').forEach(function (button) { button.addEventListener('click', closeReject); });
            document.querySelectorAll('[data-patient-detail-close]').forEach(function (button) { button.addEventListener('click', closePatientDetail); });
            if (getModals().patientDetailModal) {
                getModals().patientDetailModal.addEventListener('click', onPatientDetailBackdropClick);
            }
            document.querySelectorAll('[data-screening-path-close]').forEach(function (button) { button.addEventListener('click', closeScreening); });
            document.querySelectorAll('[data-screening-now-cta]').forEach(function (button) { button.addEventListener('click', onScreeningNowClick); });
            document.querySelectorAll('[data-screening-path="lanjutan"]').forEach(function (button) { button.addEventListener('click', onScreeningPathLanjutanClick); });
            document.querySelectorAll('[data-screening-modal-close]').forEach(function (button) { button.addEventListener('click', onScreeningModalCloseClick); });
            document.querySelectorAll('[data-screening-topbar-back]').forEach(function (button) { button.addEventListener('click', onScreeningModalBackClick); });
            // Init once at mount so input is ready even before modal animation completes.
            initScreeningHphtDatepicker();
            bindScreeningStepperInputs();
            bindBmiSteppers();
            bindPlannedPregnancyAndWizard();
            bindAncComplaintPills();
            bindAncImmunizationDisplay();
            bindAncPrescriptionForm();
            bindAncSoapEditable();
            document.addEventListener('focusin', function (event) {
                var target = event.target;
                if (!(target instanceof Element)) return;
                if (!target.closest('[data-screening-modal]')) return;
                if (!target.matches('[data-screening-hpht], .js-screening-hpht-datepicker')) return;
                if (screeningHphtPicker && typeof screeningHphtPicker.open === 'function') {
                    screeningHphtPicker.open();
                }
            });
            document.addEventListener('click', function (event) {
                var target = event.target;
                if (!(target instanceof Element)) return;
                if (!target.closest('[data-screening-modal]')) return;
                if (!target.matches('[data-screening-hpht], .js-screening-hpht-datepicker, .flatpickr-input')) return;
                if (screeningHphtPicker && typeof screeningHphtPicker.open === 'function') {
                    screeningHphtPicker.open();
                }
            });
            refreshDayCaptions();

            window.__pelayananCleanV1Unmount = function () {
                if (pageRoot) {
                    pageRoot.removeEventListener('click', onClick, false);
                }
                document.querySelectorAll('[data-accepted-close]').forEach(function (button) { button.removeEventListener('click', closeAccepted); });
                document.querySelectorAll('[data-open-anc-modal]').forEach(function (button) { button.removeEventListener('click', onOpenAncModalClick); });
                document.querySelectorAll('[data-open-screening-modal]').forEach(function (button) { button.removeEventListener('click', onOpenScreeningModalClick); });
                document.querySelectorAll('[data-open-pregnancy-modal]').forEach(function (button) { button.removeEventListener('click', onOpenPregnancyModalClick); });
                document.querySelectorAll('[data-anc-modal-close]').forEach(function (button) { button.removeEventListener('click', closeAncModal); });
                document.querySelectorAll('[data-anc-tab-target]').forEach(function (button) { button.removeEventListener('click', onAncTabClick); });
                if (q('[data-anc-tab-prev]')) q('[data-anc-tab-prev]').removeEventListener('click', onAncPrevClick);
                if (q('[data-anc-tab-next]')) q('[data-anc-tab-next]').removeEventListener('click', onAncNextClick);
                document.querySelectorAll('[data-pregnancy-modal-close]').forEach(function (button) { button.removeEventListener('click', closePregnancyModal); });
                document.querySelectorAll('[data-accept-schedule-cancel],[data-accept-schedule-close],[data-accept-schedule-back]').forEach(function (button) { button.removeEventListener('click', closeSchedule); });
                document.querySelectorAll('[data-reject-cancel],[data-reject-close]').forEach(function (button) { button.removeEventListener('click', closeReject); });
                document.querySelectorAll('[data-patient-detail-close]').forEach(function (button) { button.removeEventListener('click', closePatientDetail); });
                if (getModals().patientDetailModal) {
                    getModals().patientDetailModal.removeEventListener('click', onPatientDetailBackdropClick);
                }
                document.querySelectorAll('[data-screening-path-close]').forEach(function (button) { button.removeEventListener('click', closeScreening); });
                document.querySelectorAll('[data-screening-now-cta]').forEach(function (button) { button.removeEventListener('click', onScreeningNowClick); });
                document.querySelectorAll('[data-screening-path="lanjutan"]').forEach(function (button) { button.removeEventListener('click', onScreeningPathLanjutanClick); });
                document.querySelectorAll('[data-screening-modal-close]').forEach(function (button) { button.removeEventListener('click', onScreeningModalCloseClick); });
                document.querySelectorAll('[data-screening-topbar-back]').forEach(function (button) { button.removeEventListener('click', onScreeningModalBackClick); });
                modalObserver.disconnect();
            };
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', mountPelayananHandlers, { once: true });
            } else {
                mountPelayananHandlers();
            }
            document.addEventListener('hb:soft-nav:loaded', function () {
                mountPelayananHandlers();
            });
        })();
    </script>
</x-layouts.staff>
