<x-layouts.staff
    :title="$section['title']"
    heading="Pengaturan"
    :description="$section['description']"
    :show-topbar="false"
>
    <style>
        .siria-settings-page {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .siria-settings-card {
            border-radius: 1.4rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .siria-settings-grid {
            display: grid;
            gap: .85rem;
        }

        .siria-settings-panel {
            padding: 1.15rem;
        }

        .siria-settings-detail-panel.is-hidden {
            display: none;
        }
        .siria-settings-section-panel[hidden] {
            display: none !important;
        }

        .siria-settings-alert {
            margin-top: .85rem;
            border-radius: .95rem;
            background: #f0fdf4;
            color: #166534;
            padding: .75rem .85rem;
            font-size: .82rem;
            font-weight: 900;
        }

        .siria-settings-error {
            margin-top: .35rem;
            color: #be123c;
            font-size: .76rem;
            font-weight: 800;
        }

        .siria-settings-panel-title {
            color: #0f172a;
            font-size: 1rem;
            font-weight: 900;
        }

        .siria-settings-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-top: .85rem;
            padding-top: .85rem;
            border-top: 1px solid #eef2f7;
        }

        .siria-settings-row-button {
            width: 100%;
            border-right: 0;
            border-bottom: 0;
            border-left: 0;
            border-radius: .95rem;
            background: transparent;
            cursor: pointer;
            font: inherit;
            text-align: left;
            transition: background-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .siria-settings-row-button:hover,
        .siria-settings-row-button.is-active,
        .siria-settings-row-button.is-editing {
            background: transparent;
            box-shadow: none;
            transform: none;
        }

        .siria-settings-label {
            color: #475569;
            font-size: .84rem;
            font-weight: 800;
        }

        .siria-settings-row-end {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: .65rem;
            margin-left: auto;
        }

        .siria-settings-value {
            color: #0f172a;
            font-size: .9rem;
            font-weight: 900;
            text-align: right;
        }

        .siria-settings-row-arrow {
            color: #ff1493;
            font-size: 1.1rem;
            font-weight: 900;
            line-height: 1;
            opacity: .65;
            transition: transform .18s ease, opacity .18s ease;
        }

        .siria-settings-row-button:hover .siria-settings-row-arrow,
        .siria-settings-row-button.is-active .siria-settings-row-arrow {
            opacity: .65;
            transform: none;
        }

        .siria-settings-edit-button,
        .siria-settings-save-button,
        .siria-settings-cancel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #475569;
            padding: .45rem .8rem;
            font-size: .76rem;
            font-weight: 900;
            cursor: pointer;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease, box-shadow .18s ease;
        }

        .siria-settings-edit-button {
            display: none;
        }

        .siria-settings-row-button.is-active .siria-settings-edit-button,
        .siria-settings-row-button.is-editing .siria-settings-edit-button {
            display: inline-flex;
        }

        .siria-settings-edit-button:hover,
        .siria-settings-save-button {
            border-color: #ff1493;
            background: #ff1493;
            color: #fff;
            box-shadow: 0 10px 22px rgba(255, 20, 147, 0.16);
        }

        .siria-settings-cancel-button:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            color: #0f172a;
        }

        .siria-settings-edit-form {
            display: none;
            width: 100%;
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: .55rem;
            margin-top: .65rem;
        }

        .siria-settings-edit-form.is-open {
            display: grid;
        }
        .siria-settings-inline-edit {
            display: grid !important;
            width: min(82%, 28rem);
            margin-top: 0;
            margin-left: auto;
            grid-template-columns: minmax(0, 1fr);
            gap: .3rem;
        }

        .siria-settings-input {
            width: 100%;
            border-radius: 0;
            border: 0;
            background: transparent;
            color: #0f172a;
            padding: .42rem 0 .46rem;
            font-size: .85rem;
            font-weight: 800;
            outline: none;
            text-align: right;
        }

        .siria-settings-input:focus {
            box-shadow: none;
        }

        .siria-settings-avatar {
            width: 3.25rem;
            height: 3.25rem;
            overflow: hidden;
            border-radius: 999px;
            background: #fff7fb;
            border: 1px solid #fbcfe8;
            position: relative;
        }

        .siria-settings-avatar img,
        .siria-settings-avatar svg {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .siria-settings-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #fdf2f8;
            color: #be185d;
            padding: .45rem .8rem;
            font-size: .78rem;
            font-weight: 900;
        }

        .siria-settings-menu-section {
            display: flex;
            flex-direction: column;
            gap: .85rem;
        }

        .siria-settings-menu-grid {
            display: grid;
            gap: .85rem;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        }
        .siria-settings-accordion-item {
            border: 1px solid #e5eaf2;
            border-radius: 1rem;
            background: #fff;
            overflow: hidden;
        }

        .siria-settings-menu-card {
            position: relative;
            display: flex;
            min-height: 7.25rem;
            flex-direction: column;
            justify-content: flex-start;
            gap: .85rem;
            border-radius: 1.2rem;
            border: 1px solid #dbe1ea;
            background: #fff;
            padding: 1.1rem 4.25rem 1rem 1rem;
            color: #0f172a;
            text-decoration: none;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }
        .siria-settings-menu-card:focus,
        .siria-settings-menu-card:focus-visible,
        .siria-settings-accordion-item:focus,
        .siria-settings-accordion-item:focus-visible {
            outline: none !important;
            box-shadow: none !important;
        }
        .siria-settings-menu-card::-webkit-details-marker {
            display: none;
        }

        .siria-settings-menu-card:hover {
            transform: translateY(-4px);
            border-color: #ff1493;
            box-shadow: 0 18px 36px rgba(255, 20, 147, 0.12);
        }

        .siria-settings-menu-card.is-active {
            border-color: #ff1493;
            background: linear-gradient(135deg, #fff, #fff7fb);
            box-shadow: 0 18px 36px rgba(255, 20, 147, 0.12);
        }

        .siria-settings-menu-icon {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.45rem;
            height: 2.45rem;
            border-radius: .9rem;
            background: #fdf2f8;
            color: #ff1493;
            transition: transform .18s ease, background-color .18s ease, color .18s ease;
        }

        .siria-settings-menu-icon i {
            font-size: 1.2rem;
            line-height: 1;
        }
        .siria-settings-menu-icon svg {
            width: 1.2rem;
            height: 1.2rem;
            display: block;
        }

        .siria-settings-menu-card:hover .siria-settings-menu-icon,
        .siria-settings-menu-card.is-active .siria-settings-menu-icon {
            background: #ff1493;
            color: #fff;
            transform: scale(1.06);
        }

        .siria-settings-menu-card-title {
            color: #0f172a;
            font-size: .95rem;
            font-weight: 950;
        }
        .siria-settings-menu-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .65rem;
            width: 100%;
        }
        .siria-settings-menu-row-left {
            display: inline-flex;
            align-items: center;
            gap: .62rem;
            min-width: 0;
        }
        .siria-settings-menu-row-labels {
            min-width: 0;
        }
        .siria-settings-menu-arrow {
            color: #64748b;
            font-size: 1.1rem;
            font-weight: 900;
            line-height: 1;
            transition: transform .18s ease;
        }
        details[open] > .siria-settings-menu-card .siria-settings-menu-arrow {
            transform: rotate(90deg);
        }

        .siria-settings-menu-card-text {
            margin-top: .3rem;
            color: #64748b;
            font-size: .78rem;
            font-weight: 700;
            line-height: 1.5;
        }
        .siria-settings-progress {
            margin-top: .6rem;
            display: grid;
            gap: .35rem;
        }
        .siria-settings-progress-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .4rem;
            color: #64748b;
            font-size: .72rem;
            font-weight: 800;
        }
        .siria-settings-progress-track {
            width: 100%;
            height: .42rem;
            border-radius: 999px;
            background: #e7edf5;
            overflow: hidden;
        }
        .siria-settings-progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(135deg, #ff4fa5, #ff1493);
            transition: width .22s ease;
        }
        .siria-settings-toggle-form {
            display: inline-flex;
            align-items: center;
            margin-left: auto;
        }
        .siria-settings-toggle-input {
            appearance: none;
            -webkit-appearance: none;
            width: 2.4rem;
            height: 1.35rem;
            border-radius: 999px;
            border: 1px solid #c7d2e3;
            background: #e2e8f0;
            position: relative;
            cursor: pointer;
            transition: background-color .18s ease, border-color .18s ease;
            outline: none;
        }
        .siria-settings-toggle-input::after {
            content: "";
            position: absolute;
            top: .08rem;
            left: .12rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 4px rgba(15, 23, 42, .18);
            transition: transform .18s ease;
        }
        .siria-settings-toggle-input:checked {
            background: #ff2f85;
            border-color: #ff2f85;
        }
        .siria-settings-toggle-input:checked::after {
            transform: translateX(1rem);
        }

        .siria-settings-menu-card .siria-settings-pill {
            display: none;
        }
        .siria-settings-mobile-nav {
            display: none;
        }
        .siria-settings-mobile-hero {
            display: none;
        }
        .siria-settings-mobile-hero-fallback {
            display: none;
        }

        @media (min-width: 900px) {
            .siria-settings-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 700px) {
            .siria-topbar--global {
                display: none !important;
            }
            .siria-settings-mobile-nav {
                position: fixed;
                top: 0;
                left: .78rem;
                right: .78rem;
                z-index: 90;
                height: 3.15rem;
                display: grid;
                grid-template-columns: 1fr auto 1fr;
                align-items: center;
                background: transparent;
                border: 0;
                box-shadow: none;
            }
            .siria-settings-mobile-back {
                justify-self: start;
                color: #475569;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: .86rem;
                font-weight: 600;
                line-height: 1;
                min-height: 2rem;
            }
            .siria-settings-mobile-title {
                margin: 0;
                justify-self: center;
                color: #111827;
                font-size: 1.02rem;
                font-weight: 700;
                letter-spacing: .01em;
            }
            .siria-settings-mobile-save {
                justify-self: end;
                border: 1px solid #f7a6cd;
                border-radius: 999px;
                background: #fff4f9;
                color: #d61f75;
                min-height: 1.95rem;
                padding: 0 .9rem;
                font-size: .76rem;
                font-weight: 700;
                line-height: 1;
                display: inline-flex;
                align-items: center;
                gap: .25rem;
                cursor: pointer;
            }
            .siria-settings-mobile-hero {
                display: grid;
                justify-items: center;
                padding-top: 2.05rem;
                margin-bottom: .15rem;
            }
            .siria-settings-mobile-hero-avatar {
                width: 5.8rem;
                height: 5.8rem;
                border-radius: 999px;
                border: 0;
                overflow: hidden;
                background: #fce7f3;
                box-shadow: 0 10px 22px rgba(255, 47, 133, .18);
                display: grid;
                place-items: center;
                position: relative;
                cursor: pointer;
            }
            .siria-settings-mobile-hero-hint {
                margin-top: .5rem;
                font-size: .82rem;
                line-height: 1.2;
                color: #64748b;
                font-weight: 700;
                text-align: center;
            }
            .siria-settings-mobile-hero-avatar img,
            .siria-settings-mobile-hero-avatar svg {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }
            .siria-settings-mobile-hero-fallback {
                display: grid;
                place-items: center;
                width: 100%;
                height: 100%;
                color: #be185d;
                font-size: 1rem;
                font-weight: 900;
                background: linear-gradient(135deg, #fce7f3, #fbcfe8);
            }
            .siria-settings-avatar-progress-ring {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                transform: rotate(-90deg);
                pointer-events: none;
                opacity: 0;
                visibility: hidden;
                z-index: 2;
            }
            .is-uploading .siria-settings-avatar-progress-ring {
                opacity: 1;
                visibility: visible;
                animation: siria-avatar-ring-pulse 1.1s ease-in-out infinite;
            }
            .siria-settings-avatar-progress-ring .ring-track {
                fill: none;
                stroke: rgba(255, 20, 147, .2);
                stroke-width: 4;
            }
            .siria-settings-avatar-progress-ring .ring-progress {
                fill: none;
                stroke: #ff2f85;
                stroke-width: 4;
                stroke-linecap: round;
                stroke-dasharray: 289.03;
                stroke-dashoffset: 289.03;
                transition: stroke-dashoffset .2s ease;
            }
            @keyframes siria-avatar-ring-pulse {
                0%, 100% { transform: rotate(-90deg) scale(1); opacity: 1; }
                50% { transform: rotate(-90deg) scale(1.02); opacity: .9; }
            }
            .patient-identity-page,
            .patient-identity-page * {
                font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", sans-serif;
            }
            .patient-identity-page {
                --pi-text: #172033;
                --pi-muted: #5f7088;
                --pi-soft: #eef2f8;
                --pi-line: #d9e2ef;
                --pi-accent: #ff2f85;
                color: var(--pi-text);
            }
            .siria-content-wrap {
                padding: 3.65rem .78rem 5.6rem;
                background: linear-gradient(180deg, #edf1f8 0%, #e8edf5 100%);
            }
            .siria-settings-page {
                gap: .6rem;
            }
            .siria-settings-grid {
                gap: .9rem;
            }
            .siria-settings-menu-grid {
                grid-template-columns: 1fr;
                gap: 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                overflow: visible;
                box-shadow: none;
            }
            .siria-settings-menu-section {
                padding: 0;
            }
            .siria-settings-menu-section.siria-settings-card {
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }
            .siria-settings-accordion-item {
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
                margin-bottom: 0;
                border-bottom: 1px solid #e5eaf2;
            }
            .siria-settings-accordion-item:last-child {
                border-bottom: 0;
            }
            .siria-settings-menu-card {
                min-height: 0;
                border-radius: 0;
                border: 0;
                border-bottom: 0;
                background: transparent;
                padding: .66rem 0;
                gap: .2rem;
                box-shadow: none;
            }
            .siria-settings-menu-card:hover {
                transform: none;
                box-shadow: none;
            }
            .siria-settings-menu-card.is-active {
                border-color: transparent;
                background: transparent;
                box-shadow: inset 3px 0 0 #ff2f85;
            }
            .siria-settings-menu-icon {
                position: static;
                width: 1.9rem;
                height: 1.9rem;
                margin-left: 0;
                border-radius: 999px;
                background: #ffe8f3;
                color: #e31b76;
                border: 1px solid #f8bfd8;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .siria-settings-menu-icon i {
                font-size: 1.02rem;
                line-height: 1;
            }
            .siria-settings-menu-icon svg {
                width: 1.02rem;
                height: 1.02rem;
            }
            .siria-settings-menu-card.is-active .siria-settings-menu-icon {
                background: #ff2f85;
                color: #fff;
                border-color: #ff2f85;
            }
            .siria-settings-menu-row {
                gap: .56rem;
            }
            .siria-settings-menu-row-left {
                gap: .56rem;
            }
            .siria-settings-menu-card-title {
                color: #111827;
                display: block;
                font-size: .84rem;
                line-height: 1.2;
                letter-spacing: -.01em;
                font-weight: 600;
            }
            .siria-settings-menu-card-text {
                display: none;
                margin-top: .12rem;
                color: var(--pi-muted);
                font-size: .68rem;
                line-height: 1.45;
                min-height: 0;
                font-weight: 800;
            }
            .siria-settings-progress {
                display: none;
            }
            .siria-settings-progress-meta {
                color: #64748b;
                font-size: .72rem;
                font-weight: 800;
            }
            .siria-settings-progress-track {
                height: .45rem;
                background: #e5ebf4;
            }
            .siria-settings-progress-fill {
                background: linear-gradient(90deg, #4b6bff, #2f54eb);
            }
            .siria-settings-card {
                border-radius: 1.2rem;
                border-color: #d9e1ec;
                background: #fff;
                box-shadow: 0 8px 18px rgba(15, 23, 42, .05);
            }
            .siria-settings-panel {
                padding: 1rem;
            }
            .siria-settings-panel-title {
                color: #111827;
                font-size: 1.08rem;
                line-height: 1.1;
                text-align: left;
            }
            .siria-settings-row {
                margin-top: .5rem;
                padding-top: .5rem;
                gap: .4rem;
            }
            .siria-settings-row-profile {
                margin-top: .24rem;
                padding-top: .24rem;
                gap: .18rem;
            }
            .siria-settings-accordion-item .siria-settings-row:first-of-type {
                margin-top: .45rem;
                padding-top: .45rem;
            }
            .siria-settings-label {
                color: #374151;
                font-size: .8rem;
                font-weight: 600;
            }
            .siria-settings-value {
                color: #334155;
                font-size: .78rem;
                font-weight: 500;
            }
            .siria-settings-row-end {
                gap: .58rem;
                min-width: 0;
                flex: 1 1 auto;
            }
            .siria-settings-avatar {
                width: 2.95rem;
                height: 2.95rem;
            }
            .siria-settings-pill {
                background: #e9efff;
                color: #2f54eb;
                padding: .34rem .66rem;
                font-size: .72rem;
            }
            .siria-settings-edit-form {
                grid-template-columns: 1fr;
                gap: .5rem;
            }
            .siria-settings-inline-edit {
                width: min(86%, 20rem);
            }
            .siria-settings-input {
                border: 0;
                background: transparent;
                color: #243247;
                font-size: .77rem;
                font-weight: 500;
                padding: .36rem 0 .44rem;
                border-radius: 0;
                text-align: right;
            }
            .siria-settings-input:focus {
                box-shadow: none;
            }
            .siria-settings-save-button,
            .siria-settings-cancel-button,
            .siria-settings-edit-button {
                min-height: 2.2rem;
                padding: .5rem .82rem;
                font-size: .8rem;
            }
            .siria-settings-save-button {
                border-color: #3f63f1;
                background: #3f63f1;
                color: #fff;
                box-shadow: 0 10px 20px rgba(63, 99, 241, .2);
            }
            .siria-settings-cancel-button,
            .siria-settings-edit-button {
                border-color: #d4ddea;
                background: #fff;
                color: #4b5d78;
            }
        }

        @media (max-width: 420px) {
            .siria-settings-menu-grid {
                grid-template-columns: 1fr;
            }
            .siria-settings-panel-title {
                font-size: 1rem;
            }
            .siria-settings-menu-card-title {
                font-size: .96rem;
            }
        }
    </style>

    @php
        $user = auth()->user();
        $bidanAvatarUrl = asset('assets/img/logo.png');
        if ($user && filled($user->foto_profil_data ?? null)) {
            $bidanAvatarUrl = (string) $user->foto_profil_data;
        } elseif ($user) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
                $candidateAvatarPath = public_path('assets/img/bidan/profile-'.$user->id.'.'.$extension);
                if (file_exists($candidateAvatarPath)) {
                    $bidanAvatarUrl = asset('assets/img/bidan/'.basename($candidateAvatarPath));
                    break;
                }
            }
        }
        $bidanAvatarSvg = null;
        $settingValue = fn (string $section, string $key, string $default): string => (string) data_get($storedSettings ?? [], $section.'.'.$key, $default);
        $sectionRows = [
            'profile' => [
                ['label' => 'Nama bidan', 'value' => $user?->name ?? '-', 'raw' => $user?->name ?? '', 'field' => 'name', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Foto profil', 'type' => 'avatar', 'photoEditable' => true],
                ['label' => 'NIP / STR', 'value' => $user?->username ?? '-', 'raw' => $user?->username ?? '', 'field' => 'username', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Nomor HP', 'value' => $user?->no_hp ?? '-', 'raw' => $user?->no_hp ?? '', 'field' => 'no_hp', 'inputType' => 'tel', 'editable' => true],
                ['label' => 'Email', 'value' => $user?->email ?? '-', 'raw' => $user?->email ?? '', 'field' => 'email', 'inputType' => 'email', 'editable' => true],
            ],
            'security' => [
                ['label' => 'Ganti password', 'value' => $settingValue('security', 'password', 'Siap diatur'), 'raw' => $settingValue('security', 'password', 'Siap diatur'), 'settingsSection' => 'security', 'settingsKey' => 'password', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Logout semua perangkat', 'value' => $settingValue('security', 'logout_devices', 'Siap dijalankan'), 'raw' => $settingValue('security', 'logout_devices', 'Siap dijalankan'), 'settingsSection' => 'security', 'settingsKey' => 'logout_devices', 'inputType' => 'text', 'editable' => true],
            ],
            'facility' => [
                ['label' => 'Nama puskesmas / klinik', 'value' => $settingValue('facility', 'facility_name', config('app.name', 'SIRIA')), 'raw' => $settingValue('facility', 'facility_name', config('app.name', 'SIRIA')), 'settingsSection' => 'facility', 'settingsKey' => 'facility_name', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Alamat', 'value' => $settingValue('facility', 'address', '-'), 'raw' => $settingValue('facility', 'address', '-'), 'settingsSection' => 'facility', 'settingsKey' => 'address', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Logo', 'value' => $settingValue('facility', 'logo', 'Tersedia'), 'raw' => $settingValue('facility', 'logo', 'Tersedia'), 'settingsSection' => 'facility', 'settingsKey' => 'logo', 'inputType' => 'text', 'editable' => true, 'editLabel' => 'Ganti'],
                ['label' => 'Kontak', 'value' => $settingValue('facility', 'contact', '-'), 'raw' => $settingValue('facility', 'contact', '-'), 'settingsSection' => 'facility', 'settingsKey' => 'contact', 'inputType' => 'text', 'editable' => true],
            ],
            'notifications' => [
                ['label' => 'Pengingat Jadwal ANC', 'value' => $settingValue('notifications', 'anc_reminder', 'Aktif'), 'raw' => $settingValue('notifications', 'anc_reminder', 'Aktif'), 'settingsSection' => 'notifications', 'settingsKey' => 'anc_reminder', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Peringatan Risiko Tinggi', 'value' => $settingValue('notifications', 'high_risk_alert', 'Aktif'), 'raw' => $settingValue('notifications', 'high_risk_alert', 'Aktif'), 'settingsSection' => 'notifications', 'settingsKey' => 'high_risk_alert', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Ringkasan Harian', 'value' => $settingValue('notifications', 'daily_summary', 'Aktif'), 'raw' => $settingValue('notifications', 'daily_summary', 'Aktif'), 'settingsSection' => 'notifications', 'settingsKey' => 'daily_summary', 'inputType' => 'text', 'editable' => true],
                ['label' => 'WhatsApp', 'value' => $settingValue('notifications', 'whatsapp', 'Aktif / Tidak aktif'), 'raw' => $settingValue('notifications', 'whatsapp', 'Aktif / Tidak aktif'), 'settingsSection' => 'notifications', 'settingsKey' => 'whatsapp', 'inputType' => 'text', 'editable' => true],
            ],
            'appearance' => [
                ['label' => 'Tema Warna', 'value' => $settingValue('appearance', 'theme_color', 'Hot Pink'), 'raw' => $settingValue('appearance', 'theme_color', 'Hot Pink'), 'settingsSection' => 'appearance', 'settingsKey' => 'theme_color', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Mode Tampilan', 'value' => $settingValue('appearance', 'display_mode', 'Terang'), 'raw' => $settingValue('appearance', 'display_mode', 'Terang'), 'settingsSection' => 'appearance', 'settingsKey' => 'display_mode', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Ukuran font', 'value' => $settingValue('appearance', 'font_size', 'Normal'), 'raw' => $settingValue('appearance', 'font_size', 'Normal'), 'settingsSection' => 'appearance', 'settingsKey' => 'font_size', 'inputType' => 'text', 'editable' => true],
                ['label' => 'Sidebar', 'value' => $settingValue('appearance', 'sidebar', 'Aktif'), 'raw' => $settingValue('appearance', 'sidebar', 'Aktif'), 'settingsSection' => 'appearance', 'settingsKey' => 'sidebar', 'inputType' => 'text', 'editable' => true],
            ],
        ];
        $settingsIcons = [
            'profile' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="2"/><path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
            'security' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 5 6v6c0 4.2 2.9 8 7 9 4.1-1 7-4.8 7-9V6l-7-3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>',
            'facility' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 21V5a2 2 0 0 1 2-2h8v18M14 7h6v14M8 7h2M8 11h2M8 15h2M17 11h1M17 15h1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
            'notifications' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 18H5l2-2v-5a5 5 0 0 1 10 0v5l2 2h-4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 21a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
            'appearance' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 5h18v12H3zM8 19h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        ];
        $isFilledValue = static function ($value): bool {
            $normalized = trim((string) $value);
            return $normalized !== '' && $normalized !== '-' && $normalized !== 'Aktif / Tidak aktif';
        };
        $bidanInitial = strtoupper(substr((string) ($user?->name ?? 'B'), 0, 1));
        $sectionProgress = [];
        foreach ($sectionRows as $sectionKey => $rows) {
            $total = 0;
            $filled = 0;
            foreach ($rows as $row) {
                $total++;
                if (($row['type'] ?? null) === 'avatar') {
                    if ($bidanAvatarUrl) {
                        $filled++;
                    }
                    continue;
                }
                if ($isFilledValue($row['raw'] ?? $row['value'] ?? '')) {
                    $filled++;
                }
            }
            $sectionProgress[$sectionKey] = [
                'filled' => $filled,
                'total' => max($total, 1),
                'percent' => (int) round(($filled / max($total, 1)) * 100),
            ];
        }
        $initialSection = old('section')
            ?? (old('field') ? 'profile' : ($activeSection ?: 'profile'));
        $shouldShowDetailPanel = true;
    @endphp

    <div class="siria-settings-page patient-identity-page">
        <div class="siria-settings-mobile-nav" aria-label="Navigasi pengaturan">
            <a href="{{ url()->previous() }}" class="siria-settings-mobile-back" aria-label="Kembali">← Kembali</a>
            <h2 class="siria-settings-mobile-title">Pengaturan</h2>
            <button type="button" class="siria-settings-mobile-save" data-settings-mobile-save>Simpan</button>
        </div>
        <div class="siria-settings-mobile-hero" aria-label="Foto profil bidan">
            <div class="siria-settings-mobile-hero-avatar" data-staff-avatar-trigger tabindex="0" role="button" aria-label="Ganti foto profil">
                <svg class="siria-settings-avatar-progress-ring" viewBox="0 0 100 100" aria-hidden="true">
                    <circle class="ring-track" cx="50" cy="50" r="46"></circle>
                    <circle class="ring-progress" cx="50" cy="50" r="46"></circle>
                </svg>
                @if ($bidanAvatarUrl)
                    <img src="{{ $bidanAvatarUrl }}" alt="Foto profil bidan" data-staff-avatar-image>
                @elseif ($bidanAvatarSvg)
                    {!! $bidanAvatarSvg !!}
                @else
                    <span class="siria-settings-mobile-hero-fallback">{{ $bidanInitial }}</span>
                @endif
            </div>
            <div class="siria-settings-mobile-hero-hint">Klik foto untuk ganti</div>
        </div>
        <form method="POST" action="{{ route('staff.settings.profile.photo.update') }}" enctype="multipart/form-data" hidden data-staff-photo-form>
            @csrf
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-staff-photo-input>
        </form>

        @if (session('status'))
            <div class="siria-settings-alert">{{ session('status') }}</div>
        @endif

        <section class="siria-settings-menu-section siria-settings-card siria-settings-panel">
            @foreach ($sectionRows['profile'] as $row)
                @continue(($row['type'] ?? null) === 'avatar')
                @php
                    $field = $row['field'] ?? null;
                    $hasProfileValueError = $field && $errors->has('value') && old('field') === $field;
                    $hasPhotoError = ($row['photoEditable'] ?? false) && $errors->has('photo');
                    $hasError = $hasProfileValueError || $hasPhotoError;
                @endphp
                <div class="siria-settings-row siria-settings-row-button siria-settings-row-profile is-editing {{ $hasError ? 'is-editing' : '' }}" data-settings-row>
                    <div class="siria-settings-label">{{ $row['label'] }}</div>
                    <span class="siria-settings-row-end">
                        @if (($row['type'] ?? null) === 'avatar')
                            <span class="siria-settings-avatar" aria-label="Foto profil bidan">
                                <svg class="siria-settings-avatar-progress-ring" viewBox="0 0 100 100" aria-hidden="true">
                                    <circle class="ring-track" cx="50" cy="50" r="46"></circle>
                                    <circle class="ring-progress" cx="50" cy="50" r="46"></circle>
                                </svg>
                                <img src="{{ $bidanAvatarUrl }}" alt="Foto profil bidan" data-staff-avatar-image>
                            </span>
                        @elseif ($row['editable'] ?? false)
                            <form method="POST" action="{{ route('staff.settings.profile.update') }}" class="siria-settings-edit-form siria-settings-inline-edit is-open {{ $hasError ? 'is-open' : '' }}" data-settings-edit-form data-inline-form>
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="field" value="{{ $field }}">
                                <input
                                    type="{{ $row['inputType'] ?? 'text' }}"
                                    name="value"
                                    value="{{ old('field') === $field ? old('value') : ($row['raw'] ?? '') }}"
                                    class="siria-settings-input"
                                    aria-label="Edit {{ $row['label'] }}"
                                >
                                @if ($hasError)
                                    <div class="siria-settings-error">{{ $errors->first('value') }}</div>
                                @endif
                            </form>
                        @else
                            <span class="siria-settings-value">{{ $row['value'] }}</span>
                        @endif
                    </span>

                    @if ($row['photoEditable'] ?? false)
                        <form method="POST" action="{{ route('staff.settings.profile.photo.update') }}" enctype="multipart/form-data" class="siria-settings-edit-form {{ $hasPhotoError ? 'is-open' : '' }}" data-settings-edit-form>
                            @csrf
                            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="siria-settings-input" aria-label="Ganti foto profil">
                            @if ($hasPhotoError)
                                <div class="siria-settings-error">{{ $errors->first('photo') }}</div>
                            @endif
                        </form>
                    @endif
                </div>
            @endforeach

            <div class="siria-settings-menu-grid patient-profile-focus-list">
                @foreach ($sections as $sectionKey => $sectionItem)
                @continue($sectionKey === 'profile' || $sectionKey === 'appearance')
                <details class="siria-settings-accordion-item" data-settings-accordion @if($sectionKey === $initialSection) open @endif>
                    <summary class="siria-settings-menu-card patient-profile-focus-field">
                        <span class="siria-settings-menu-row">
                            <span class="siria-settings-menu-row-left">
                                <span class="siria-settings-menu-icon" aria-hidden="true">
                                    {!! $settingsIcons[$sectionKey] ?? '' !!}
                                </span>
                                <span class="siria-settings-menu-row-labels">
                                    <span class="siria-settings-menu-card-title">{{ $sectionItem['title'] }}</span>
                                    <span class="siria-settings-menu-card-text">{{ $sectionItem['description'] }}</span>
                                </span>
                            </span>
                            <span class="siria-settings-menu-arrow" aria-hidden="true">›</span>
                        </span>
                    </summary>

                    <div class="siria-settings-progress">
                        <div class="siria-settings-progress-meta">
                            <span>Progress</span>
                            <span>{{ $sectionProgress[$sectionKey]['filled'] }}/{{ $sectionProgress[$sectionKey]['total'] }} terisi</span>
                        </div>
                        <div class="siria-settings-progress-track" aria-hidden="true">
                            <div class="siria-settings-progress-fill" style="width: {{ $sectionProgress[$sectionKey]['percent'] }}%;"></div>
                        </div>
                    </div>

                    @foreach ($sectionRows[$sectionKey] as $row)
                    @php
                        $field = $row['field'] ?? null;
                        $settingsSection = $row['settingsSection'] ?? null;
                        $settingsKey = $row['settingsKey'] ?? null;
                        $isNotificationToggle = $settingsSection === 'notifications';
                        $rawValue = strtolower(trim((string) ($row['raw'] ?? $row['value'] ?? '')));
                        $toggleChecked = $rawValue === 'aktif';
                        $hasProfileValueError = $field && $errors->has('value') && old('field') === $field;
                        $hasSettingValueError = $settingsSection && $settingsKey && $errors->has('value') && old('section') === $settingsSection && old('key') === $settingsKey;
                        $hasPhotoError = ($row['photoEditable'] ?? false) && $errors->has('photo');
                        $hasError = $hasProfileValueError || $hasSettingValueError || $hasPhotoError;
                    @endphp
                    <div class="siria-settings-row siria-settings-row-button {{ $hasError ? 'is-editing' : '' }}" data-settings-row>
                        <div class="siria-settings-label">{{ $row['label'] }}</div>
                        <span class="siria-settings-row-end">
                            @if (($row['type'] ?? null) === 'avatar')
                                <span class="siria-settings-avatar" aria-label="Foto profil bidan">
                                    <svg class="siria-settings-avatar-progress-ring" viewBox="0 0 100 100" aria-hidden="true">
                                        <circle class="ring-track" cx="50" cy="50" r="46"></circle>
                                        <circle class="ring-progress" cx="50" cy="50" r="46"></circle>
                                    </svg>
                                    <img src="{{ $bidanAvatarUrl }}" alt="Foto profil bidan" data-staff-avatar-image>
                                </span>
                            @else
                                @if ($isNotificationToggle)
                                    <form method="POST" action="{{ route('staff.settings.item.update') }}" class="siria-settings-toggle-form" data-settings-edit-form data-settings-toggle-form>
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="section" value="{{ $settingsSection }}">
                                        <input type="hidden" name="key" value="{{ $settingsKey }}">
                                        <input type="hidden" name="value" value="{{ $toggleChecked ? 'Aktif' : 'Tidak aktif' }}" data-settings-toggle-value>
                                        <input type="checkbox" class="siria-settings-toggle-input" @checked($toggleChecked) data-settings-toggle-input aria-label="{{ $row['label'] }}">
                                    </form>
                                @else
                                    <span class="siria-settings-value">{{ $row['value'] }}</span>
                                @endif
                            @endif
                            @if ((($row['editable'] ?? false) || ($row['photoEditable'] ?? false)) && !$isNotificationToggle)
                                <button type="button" class="siria-settings-edit-button" data-settings-edit-toggle>{{ $row['editLabel'] ?? (($row['photoEditable'] ?? false) ? 'Ganti' : 'Edit') }}</button>
                            @elseif (! $isNotificationToggle)
                                <span class="siria-settings-row-arrow" aria-hidden="true">›</span>
                            @endif
                        </span>

                        @if ($row['photoEditable'] ?? false)
                            <form method="POST" action="{{ route('staff.settings.profile.photo.update') }}" enctype="multipart/form-data" class="siria-settings-edit-form {{ $hasPhotoError ? 'is-open' : '' }}" data-settings-edit-form>
                                @csrf
                                <input
                                    type="file"
                                    name="photo"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="siria-settings-input"
                                    aria-label="Ganti foto profil"
                                >
                                @if ($hasPhotoError)
                                    <div class="siria-settings-error">{{ $errors->first('photo') }}</div>
                                @endif
                            </form>
                        @elseif ($row['editable'] ?? false)
                            <form method="POST" action="{{ $settingsSection ? route('staff.settings.item.update') : route('staff.settings.profile.update') }}" class="siria-settings-edit-form {{ $hasError ? 'is-open' : '' }}" data-settings-edit-form>
                                @csrf
                                @method('PUT')
                                @if ($settingsSection)
                                    <input type="hidden" name="section" value="{{ $settingsSection }}">
                                    <input type="hidden" name="key" value="{{ $settingsKey }}">
                                @else
                                    <input type="hidden" name="field" value="{{ $field }}">
                                @endif
                                <input
                                    type="{{ $row['inputType'] ?? 'text' }}"
                                    name="value"
                                    value="{{ ($settingsSection ? (old('section') === $settingsSection && old('key') === $settingsKey) : old('field') === $field) ? old('value') : ($row['raw'] ?? '') }}"
                                    class="siria-settings-input"
                                    aria-label="Edit {{ $row['label'] }}"
                                >
                                @if ($hasError)
                                    <div class="siria-settings-error">{{ $errors->first('value') }}</div>
                                @endif
                            </form>
                        @endif
                    </div>
                @endforeach
                </details>
                @endforeach
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var staffPhotoForm = document.querySelector('[data-staff-photo-form]');
            var staffPhotoInput = document.querySelector('[data-staff-photo-input]');
            var staffAvatarTriggers = Array.from(document.querySelectorAll('[data-staff-avatar-trigger], .siria-settings-avatar'));
            var staffAvatarImages = Array.from(document.querySelectorAll('[data-staff-avatar-image], .siria-settings-mobile-hero-avatar img, .siria-settings-avatar img'));
            var staffAvatarProgressRings = Array.from(document.querySelectorAll('.siria-settings-avatar-progress-ring .ring-progress'));
            var staffAvatarContainers = Array.from(document.querySelectorAll('.siria-settings-mobile-hero-avatar, .siria-settings-avatar'));
            var staffAvatarRingLength = 289.03;
            var isUploadingStaffAvatar = false;
            var lastStaffAvatarObjectUrl = null;
            var accordions = Array.from(document.querySelectorAll('[data-settings-accordion]'));
            var menuCards = Array.from(document.querySelectorAll('[data-settings-menu-card]'));
            var settingRows = Array.from(document.querySelectorAll('[data-settings-row]'));
            var editToggleButtons = Array.from(document.querySelectorAll('[data-settings-edit-toggle]'));
            var editCancelButtons = Array.from(document.querySelectorAll('[data-settings-edit-cancel]'));
            var editForms = Array.from(document.querySelectorAll('[data-settings-edit-form]'));
            var toggleInputs = Array.from(document.querySelectorAll('[data-settings-toggle-input]'));
            var mobileSaveButton = document.querySelector('[data-settings-mobile-save]');

            var setStaffAvatarProgress = function (percent) {
                var clamped = Math.max(0, Math.min(100, Number(percent) || 0));
                var offset = staffAvatarRingLength - ((clamped / 100) * staffAvatarRingLength);
                staffAvatarProgressRings.forEach(function (ring) {
                    ring.style.strokeDasharray = String(staffAvatarRingLength);
                    ring.style.strokeDashoffset = String(offset);
                });
            };

            var syncStaffAvatarImages = function (url) {
                if (!url) return;
                staffAvatarImages.forEach(function (img) {
                    img.src = url;
                });
            };

            var setStaffAvatarUploadingState = function (isUploading) {
                staffAvatarContainers.forEach(function (el) {
                    el.classList.toggle('is-uploading', isUploading);
                });
                if (!isUploading) {
                    setStaffAvatarProgress(0);
                }
            };

            var uploadStaffAvatar = function (file) {
                if (!staffPhotoForm || !file || isUploadingStaffAvatar) return;
                isUploadingStaffAvatar = true;
                setStaffAvatarUploadingState(true);
                setStaffAvatarProgress(0);

                if (lastStaffAvatarObjectUrl) {
                    URL.revokeObjectURL(lastStaffAvatarObjectUrl);
                    lastStaffAvatarObjectUrl = null;
                }
                var objectUrl = URL.createObjectURL(file);
                lastStaffAvatarObjectUrl = objectUrl;
                syncStaffAvatarImages(objectUrl);

                var formData = new FormData();
                var tokenInput = staffPhotoForm.querySelector('input[name="_token"]');
                if (tokenInput) formData.append('_token', tokenInput.value || '');
                formData.append('photo', file);

                var xhr = new XMLHttpRequest();
                xhr.open('POST', staffPhotoForm.action, true);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                xhr.upload.onprogress = function (event) {
                    if (!event.lengthComputable) return;
                    var percent = Math.round((event.loaded / event.total) * 100);
                    setStaffAvatarProgress(percent);
                };

                xhr.onload = function () {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        var avatarUrl = '';
                        var message = 'Foto profil berhasil diperbarui.';
                        try {
                            var data = JSON.parse(xhr.responseText || '{}');
                            avatarUrl = data.avatar_url || '';
                            message = data.message || message;
                        } catch (error) {}
                        if (avatarUrl) {
                            var nextAvatarUrl = String(avatarUrl);
                            if (!nextAvatarUrl.startsWith('data:')) {
                                nextAvatarUrl += '?v=' + Date.now();
                            }
                            syncStaffAvatarImages(nextAvatarUrl);
                        }
                        showFlash(message);
                        setStaffAvatarProgress(100);
                    } else {
                        var failMessage = 'Upload foto gagal. Coba lagi.';
                        try {
                            var errData = JSON.parse(xhr.responseText || '{}');
                            var firstKey = errData && errData.errors ? Object.keys(errData.errors)[0] : null;
                            if (firstKey && errData.errors[firstKey] && errData.errors[firstKey][0]) {
                                failMessage = errData.errors[firstKey][0];
                            } else if (errData && errData.message) {
                                failMessage = errData.message;
                            }
                        } catch (error) {}
                        showFlash(failMessage);
                    }
                    window.setTimeout(function () {
                        isUploadingStaffAvatar = false;
                        setStaffAvatarUploadingState(false);
                    }, 700);
                };

                xhr.onerror = function () {
                    showFlash('Upload foto gagal. Periksa koneksi lalu coba lagi.');
                    window.setTimeout(function () {
                        isUploadingStaffAvatar = false;
                        setStaffAvatarUploadingState(false);
                    }, 700);
                };

                xhr.send(formData);
            };

            staffAvatarTriggers.forEach(function (trigger) {
                trigger.addEventListener('click', function (event) {
                    if (event.target && event.target.closest && event.target.closest('[data-settings-edit-toggle]')) return;
                    if (isUploadingStaffAvatar) return;
                    staffPhotoInput && staffPhotoInput.click();
                });
                trigger.addEventListener('keydown', function (event) {
                    if (event.key !== 'Enter' && event.key !== ' ') return;
                    event.preventDefault();
                    if (isUploadingStaffAvatar) return;
                    staffPhotoInput && staffPhotoInput.click();
                });
            });

            staffPhotoInput && staffPhotoInput.addEventListener('change', function (event) {
                var input = event.target;
                var file = input && input.files ? input.files[0] : null;
                if (!file) return;
                var validType = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'].includes(String(file.type || '').toLowerCase());
                if (!validType) {
                    showFlash('Format tidak didukung. Gunakan JPG, PNG, atau WEBP.');
                    input.value = '';
                    return;
                }
                if (file.size > (2 * 1024 * 1024)) {
                    showFlash('Ukuran foto maksimal 2MB.');
                    input.value = '';
                    return;
                }
                uploadStaffAvatar(file);
                input.value = '';
            });

            if (!accordions.length) {
                return;
            }

            var showFlash = function (message) {
                if (!message) return;
                var oldFlash = document.querySelector('.siria-settings-alert[data-ajax-flash]');
                if (oldFlash) {
                    oldFlash.remove();
                }
                var container = document.querySelector('.siria-settings-page');
                if (!container) return;
                var flash = document.createElement('div');
                flash.className = 'siria-settings-alert';
                flash.setAttribute('data-ajax-flash', '1');
                flash.textContent = message;
                container.insertBefore(flash, container.children[2] || null);
                window.setTimeout(function () {
                    flash.remove();
                }, 2800);
            };

            var clearFormError = function (form) {
                var err = form.querySelector('.siria-settings-error[data-ajax-error]');
                if (err) err.remove();
            };

            var showFormError = function (form, message) {
                clearFormError(form);
                var err = document.createElement('div');
                err.className = 'siria-settings-error';
                err.setAttribute('data-ajax-error', '1');
                err.textContent = message;
                form.appendChild(err);
            };

            var syncActiveCards = function () {
                menuCards.forEach(function (card) {
                    var accordion = card.closest('[data-settings-accordion]');
                    var isOpen = accordion && accordion.open;
                    card.classList.toggle('is-active', !!isOpen);
                });
            };

            accordions.forEach(function (accordion) {
                accordion.addEventListener('toggle', function () {
                    if (!accordion.open) {
                        syncActiveCards();
                        return;
                    }
                    accordions.forEach(function (other) {
                        if (other !== accordion) {
                            other.open = false;
                        }
                    });
                    syncActiveCards();
                });
            });

            settingRows.forEach(function (row) {
                row.addEventListener('click', function (event) {
                    if (event.target.closest('button, input, form')) {
                        return;
                    }

                    settingRows.forEach(function (item) {
                        item.classList.remove('is-active');

                        if (item !== row) {
                            closeEditForm(item);
                        }
                    });

                    row.classList.add('is-active');
                });
            });

            var closeEditForm = function (row) {
                var form = row.querySelector('[data-settings-edit-form]');

                if (!form) {
                    return;
                }

                clearFormError(form);
                form.classList.remove('is-open');
                row.classList.remove('is-editing');
            };

            editToggleButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    var row = button.closest('[data-settings-row]');
                    var form = row ? row.querySelector('[data-settings-edit-form]') : null;
                    var input = form ? form.querySelector('.siria-settings-input') : null;

                    if (!row || !form) {
                        return;
                    }

                    settingRows.forEach(function (item) {
                        if (item !== row) {
                            item.classList.remove('is-active');
                            closeEditForm(item);
                        }
                    });

                    row.classList.add('is-active', 'is-editing');
                    form.classList.add('is-open');

                    if (input) {
                        input.focus();

                        if (input.type !== 'file') {
                            input.select();
                        }
                    }
                });
            });

            editCancelButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    var row = button.closest('[data-settings-row]');

                    if (row) {
                        closeEditForm(row);
                    }
                });
            });

            toggleInputs.forEach(function (toggleInput) {
                toggleInput.addEventListener('change', function () {
                    var form = toggleInput.closest('[data-settings-toggle-form]');
                    if (!form) return;
                    var valueInput = form.querySelector('[data-settings-toggle-value]');
                    if (valueInput) {
                        valueInput.value = toggleInput.checked ? 'Aktif' : 'Tidak aktif';
                    }
                    form.requestSubmit();
                });
            });

            if (mobileSaveButton) {
                mobileSaveButton.addEventListener('click', function () {
                    var inlineFormsAll = Array.from(document.querySelectorAll('[data-inline-form]'));
                    if (inlineFormsAll.length > 1) {
                        inlineFormsAll.forEach(function (inlineForm) {
                            inlineForm.requestSubmit();
                        });
                        return;
                    }
                    var openedForm = document.querySelector('.siria-settings-edit-form.is-open');
                    if (!openedForm) {
                        var focusedInput = document.activeElement && document.activeElement.closest
                            ? document.activeElement.closest('[data-settings-edit-form]')
                            : null;
                        if (focusedInput) {
                            focusedInput.requestSubmit();
                            return;
                        }
                        var inlineForms = Array.from(document.querySelectorAll('[data-inline-form]'));
                        if (inlineForms.length) {
                            inlineForms.forEach(function (inlineForm) {
                                inlineForm.requestSubmit();
                            });
                        }
                        return;
                    }
                    openedForm.requestSubmit();
                });
            }

            editForms.forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    clearFormError(form);

                    var row = form.closest('[data-settings-row]');
                    var formData = new FormData(form);

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    })
                        .then(function (response) {
                            return response.json().then(function (data) {
                                return { ok: response.ok, status: response.status, data: data };
                            });
                        })
                        .then(function (payload) {
                            if (!payload.ok) {
                                var message = payload.data && payload.data.message ? payload.data.message : 'Gagal menyimpan data.';
                                if (payload.status === 422 && payload.data && payload.data.errors) {
                                    var firstKey = Object.keys(payload.data.errors)[0];
                                    if (firstKey && payload.data.errors[firstKey] && payload.data.errors[firstKey][0]) {
                                        message = payload.data.errors[firstKey][0];
                                    }
                                }
                                showFormError(form, message);
                                return;
                            }

                            var data = payload.data || {};
                            showFlash(data.message || 'Berhasil disimpan.');

                            if (row && data.value !== undefined) {
                                var valueEl = row.querySelector('.siria-settings-value');
                                if (valueEl) {
                                    valueEl.textContent = data.value || '-';
                                }
                            }

                            if (data.avatar_url) {
                                document.querySelectorAll('.siria-settings-avatar img, .siria-settings-mobile-hero-avatar img').forEach(function (img) {
                                    var nextAvatarUrl = String(data.avatar_url || '');
                                    if (!nextAvatarUrl.startsWith('data:')) {
                                        nextAvatarUrl += '?v=' + Date.now();
                                    }
                                    img.src = nextAvatarUrl;
                                });
                            }

                            if (row) {
                                closeEditForm(row);
                                row.classList.remove('is-active');
                            }
                        })
                        .catch(function () {
                            showFormError(form, 'Terjadi kendala jaringan. Coba lagi.');
                        });
                });
            });

            syncActiveCards();
        });
    </script>
</x-layouts.staff>
