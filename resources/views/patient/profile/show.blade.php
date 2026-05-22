<x-layouts.app title="Profil Saya" heading="Profil Saya" eyebrow="" description="Data identitas ibu dan keluarga yang dipakai dalam pelayanan kebidanan." :showHeader="true">
    @php
        $bloodTypes = ['A', 'B', 'AB', 'O'];
        $statusLabel = $patient->status === 'aktif' ? 'Aktif' : 'Tidak Aktif';
        $dateValue = fn ($date) => $date ? $date->format('Y-m-d') : '';
        $displayDate = fn ($date) => $date ? $date->translatedFormat('d F Y') : '-';
        $patientInitials = collect(explode(' ', trim((string) $patient->nama_lengkap)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
        $patientInitials = $patientInitials !== '' ? $patientInitials : 'P';
        $profileUsername = $patient->google_email
            ? '@'.strtolower(str_replace(' ', '', strtok($patient->google_email, '@')))
            : '@pasien';
        $profileAvatarUrl = asset('assets/img/logo.png');
        if (filled($patient->foto_profil ?? null)) {
            $profileAvatarUrl = route('patient.profile.photo.show', ['v' => $patient->updated_at?->timestamp ?: time()]);
        }
        if ($profileAvatarUrl === asset('assets/img/logo.png')) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
                $storageAvatarPath = storage_path('app/public/pasien/profile-'.$patient->id.'.'.$extension);
                if (file_exists($storageAvatarPath)) {
                    $profileAvatarUrl = asset('storage/pasien/profile-'.$patient->id.'.'.$extension);
                    break;
                }
                $candidateAvatarPath = public_path('assets/img/pasien/profile-'.$patient->id.'.'.$extension);
                if (file_exists($candidateAvatarPath)) {
                    $profileAvatarUrl = asset('assets/img/pasien/'.basename($candidateAvatarPath));
                    break;
                }
            }
        }
        $profileDisplayFields = [
            ['label' => 'Name', 'value' => $patient->nama_lengkap],
            ['label' => 'Email Address', 'value' => $patient->google_email ?: 'yourmail@gmail.com'],
            ['label' => 'Username', 'value' => $profileUsername],
            ['label' => 'Phone Number', 'value' => $patient->no_hp],
            ['label' => 'NIK', 'value' => $patient->nik],
            ['label' => 'Nomor KK', 'value' => $patient->nomor_kk],
            ['label' => 'Golongan Darah', 'value' => $patient->golongan_darah],
            ['label' => 'Tempat Lahir', 'value' => $patient->tempat_lahir],
            ['label' => 'Tanggal Lahir', 'value' => $displayDate($patient->tanggal_lahir)],
            ['label' => 'Umur', 'value' => $patient->umur ? $patient->umur.' tahun' : ($patient->tanggal_lahir ? $patient->tanggal_lahir->age.' tahun' : null)],
            ['label' => 'Pendidikan', 'value' => $patient->pendidikan],
            ['label' => 'Pekerjaan', 'value' => $patient->pekerjaan],
            ['label' => 'Status Pernikahan', 'value' => $patient->status_pernikahan],
            ['label' => 'Alamat', 'value' => $patient->alamat],
            ['label' => 'Nama Suami', 'value' => $patient->nama_suami],
            ['label' => 'Phone Number Suami', 'value' => $patient->no_hp_suami],
            ['label' => 'Tempat Lahir Suami', 'value' => $patient->tempat_lahir_suami],
            ['label' => 'Tanggal Lahir Suami', 'value' => $displayDate($patient->tanggal_lahir_suami)],
            ['label' => 'Pendidikan Suami', 'value' => $patient->pendidikan_suami],
            ['label' => 'Pekerjaan Suami', 'value' => $patient->pekerjaan_suami],
        ];
        $completionFields = [
            $patient->nama_lengkap,
            $patient->nik,
            $patient->nomor_kk,
            $patient->golongan_darah,
            $patient->tempat_lahir,
            $patient->tanggal_lahir,
            $patient->pendidikan,
            $patient->pekerjaan,
            $patient->status_pernikahan,
            $patient->alamat,
            $patient->no_hp,
            $patient->nama_suami,
            $patient->no_hp_suami,
            $patient->tempat_lahir_suami,
            $patient->tanggal_lahir_suami,
            $patient->pendidikan_suami,
            $patient->pekerjaan_suami,
        ];
        $completionTotal = count($completionFields);
        $completedFields = collect($completionFields)->filter(fn ($value) => filled($value))->count();
        $completionPercent = $completionTotal > 0 ? (int) round(($completedFields / $completionTotal) * 100) : 0;
        $missingFields = max(0, $completionTotal - $completedFields);
    @endphp

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        .patient-identity-page,
        .patient-identity-page * {
            box-sizing: border-box;
        }

        .patient-identity-page {
            --pi-bg-soft: #fff8fc;
            --pi-border: #f7c7de;
            --pi-border-strong: #f28fbd;
            --pi-text: #172033;
            --pi-muted: #5f7088;
            --pi-accent: #ff2f85;
            --pi-accent-strong: #ff1466;
            display: grid;
            gap: 1.25rem;
            color: var(--pi-text);
            padding-top: 0;
        }

        .patient-profile-shell {
            max-width: 520px;
            margin: 0 auto;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            padding: 0;
        }

        .patient-profile-title {
            margin: 0 0 .9rem;
            text-align: center;
            letter-spacing: .06em;
            text-transform: uppercase;
            font-size: .84rem;
            font-weight: 900;
            color: #111827;
        }

        .patient-profile-user {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            gap: .72rem;
            align-items: center;
            border-radius: .9rem;
            background: #fff;
            border: 1px solid #eceff4;
            padding: .75rem;
            margin-bottom: .9rem;
        }

        .patient-profile-avatar {
            width: 2.7rem;
            height: 2.7rem;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #dbeafe, #fce7f3);
            color: #1f2937;
            font-size: .88rem;
            font-weight: 900;
        }

        .patient-profile-user-name {
            font-size: .82rem;
            font-weight: 850;
            color: #111827;
            line-height: 1.2;
        }

        .patient-profile-user-sub {
            margin-top: .18rem;
            font-size: .68rem;
            color: #6b7280;
            line-height: 1.25;
        }

        .patient-profile-section {
            margin-top: .8rem;
            border-radius: 0;
            background: transparent;
            border: 0;
            padding: 0;
        }

        .patient-profile-section-title {
            margin: 0 0 .52rem;
            color: #9ca3af;
            font-size: .76rem;
            font-weight: 800;
        }

        .patient-profile-item {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: .52rem;
            align-items: center;
            border: 0;
            border-radius: .72rem;
            background: transparent;
            padding: .56rem .08rem;
            text-align: left;
        }

        .patient-profile-item + .patient-profile-item {
            border-top: 1px solid #f1f5f9;
        }

        .patient-profile-section-title + .patient-profile-item {
            border-top: 1px solid #f1f5f9;
        }

        .patient-profile-item-main strong {
            display: block;
            font-size: .8rem;
            font-weight: 820;
            color: #111827;
            line-height: 1.2;
        }

        .patient-profile-item-main span {
            display: block;
            margin-top: .18rem;
            font-size: .66rem;
            color: #9ca3af;
            line-height: 1.25;
        }

        .patient-profile-item-arrow {
            color: #9ca3af;
            font-size: .95rem;
            font-weight: 900;
        }

        .patient-profile-item.is-danger strong,
        .patient-profile-item.is-danger .patient-profile-item-arrow {
            color: #e11d48;
        }

        .patient-profile-item-switch {
            width: 2.1rem;
            height: 1.26rem;
            border-radius: 999px;
            background: #dbeafe;
            position: relative;
        }

        .patient-profile-item-switch::after {
            content: "";
            position: absolute;
            top: .16rem;
            right: .16rem;
            width: .94rem;
            height: .94rem;
            border-radius: 999px;
            background: #2563eb;
        }

        .patient-profile-focus {
            max-width: none;
            width: 100%;
            margin: 0 auto;
            padding: 0 .1rem 0;
        }

        .patient-profile-focus-title {
            margin: .15rem 0 0;
            text-align: center;
            color: #111827;
            font-size: 1rem;
            font-weight: 900;
        }

        .patient-profile-focus-avatar-wrap {
            display: grid;
            place-items: center;
            margin-top: 0;
        }

        .patient-profile-focus-avatar {
            width: 4.65rem;
            height: 4.65rem;
            border-radius: 999px;
            border: 0;
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
            background: #e2e8f0;
            box-shadow: none;
        }
        .patient-profile-focus-avatar.is-clickable {
            cursor: pointer;
        }
        .patient-profile-focus-avatar.is-clickable:focus-visible {
            outline: 2px solid #ff2f85;
            outline-offset: 3px;
        }
        .patient-profile-focus-avatar-upload-ring {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            transform: rotate(-90deg);
            z-index: 3;
            opacity: 0;
            visibility: hidden;
        }
        .patient-profile-focus-avatar-upload-ring .ring-track {
            fill: none;
            stroke: rgba(255, 20, 102, 0.18);
            stroke-width: 4;
        }
        .patient-profile-focus-avatar-upload-ring .ring-progress {
            fill: none;
            stroke: #ff2f85;
            stroke-width: 4;
            stroke-linecap: round;
            stroke-dasharray: 289.03;
            stroke-dashoffset: 289.03;
            transition: stroke-dashoffset .2s ease;
        }
        .patient-profile-focus-avatar.is-uploading .patient-profile-focus-avatar-upload-ring {
            opacity: 1;
            visibility: visible;
            animation: patient-avatar-ring-pulse 1.2s ease-in-out infinite;
        }
        .patient-profile-focus-avatar.is-uploading img {
            filter: saturate(1.05) contrast(1.04);
        }
        @keyframes patient-avatar-ring-pulse {
            0%, 100% { transform: rotate(-90deg) scale(1); opacity: 1; }
            50% { transform: rotate(-90deg) scale(1.02); opacity: .92; }
        }
        .patient-profile-focus-avatar-upload-label {
            margin-top: .42rem;
            font-size: .68rem;
            line-height: 1.2;
            color: #64748b;
            text-align: center;
            font-weight: 700;
        }
        .patient-profile-focus-avatar-upload-label.is-error {
            color: #be123c;
        }

        .patient-profile-focus-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .patient-profile-focus-avatar-fallback {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            color: #1f2937;
            font-size: 1.3rem;
            font-weight: 900;
            background: linear-gradient(135deg, #dbeafe, #fce7f3);
        }

        .patient-profile-focus-avatar-badge {
            position: absolute;
            right: -.1rem;
            bottom: -.1rem;
            width: 1.38rem;
            height: 1.38rem;
            border-radius: 999px;
            border: 2px solid #fff;
            background: #ff2f85;
            color: #fff;
            display: none;
            place-items: center;
        }

        .patient-profile-focus-avatar-badge svg {
            width: .72rem;
            height: .72rem;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .patient-profile-focus-list {
            display: grid;
            gap: .52rem;
            margin-top: .56rem;
        }

        #patient-edit-form {
            max-width: none;
            width: 100%;
            margin: 0;
        }

        .patient-profile-focus-avatar-field {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: .2rem;
        }

        .patient-profile-focus-field label,
        .patient-profile-focus-field > span {
            display: block;
            margin-bottom: .16rem;
            color: #374151;
            font-size: .77rem;
            font-weight: 800;
            letter-spacing: .01em;
        }

        .patient-profile-focus-field {
            --profile-field-height: 2.12rem;
            --profile-field-radius: .95rem;
            --profile-field-padding-x: .86rem;
            --profile-field-font-size: .77rem;
            position: relative;
        }

        .patient-profile-focus-value {
            height: var(--profile-field-height);
            min-height: var(--profile-field-height);
            max-height: var(--profile-field-height);
            border-radius: var(--profile-field-radius);
            background: linear-gradient(180deg, #f8fbff 0%, #f1f5fb 100%);
            color: #4b5563;
            display: flex;
            width: 100%;
            align-items: center;
            padding: 0 var(--profile-field-padding-x);
            font-size: var(--profile-field-font-size);
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
            box-sizing: border-box;
            border: 1px solid #e6edf7;
            margin: 0;
            font-family: inherit;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .85);
        }

        .patient-profile-focus-input {
            width: 100%;
            height: var(--profile-field-height);
            min-height: var(--profile-field-height);
            max-height: var(--profile-field-height);
            border-radius: var(--profile-field-radius);
            border: 1px solid #e6edf7;
            background: linear-gradient(180deg, #f8fbff 0%, #f1f5fb 100%);
            color: #334155;
            padding: 0 var(--profile-field-padding-x);
            font-size: var(--profile-field-font-size);
            font-weight: 700;
            line-height: 1.3;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            box-sizing: border-box;
            margin: 0;
            vertical-align: middle;
            font-family: inherit;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .patient-profile-focus-input:focus {
            border-color: #d9e2ef;
            box-shadow: 0 0 0 2px rgba(217, 226, 239, .35);
        }

        select.patient-profile-focus-input,
        input[type="date"].patient-profile-focus-input {
            line-height: 1.3 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        textarea.patient-profile-focus-input {
            height: var(--profile-field-height);
            min-height: var(--profile-field-height);
            max-height: var(--profile-field-height);
            padding-top: .45rem;
            padding-bottom: .45rem;
            resize: none;
            overflow: hidden;
        }

        input[type="date"].patient-profile-focus-input::-webkit-date-and-time-value {
            text-align: left;
        }

        input[type="date"].patient-profile-focus-input::-webkit-calendar-picker-indicator {
            margin: 0;
            opacity: .85;
        }
        .flatpickr-input.patient-profile-focus-input[readonly] {
            background: linear-gradient(180deg, #f8fbff 0%, #f1f5fb 100%);
            color: #334155;
            cursor: pointer;
        }
        .flatpickr-calendar {
            border: 1px solid #f2c8dc;
            border-radius: .9rem;
            box-shadow: 0 18px 36px rgba(255, 47, 133, .18);
        }
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #ff2f85;
            border-color: #ff2f85;
        }
        .flatpickr-months .flatpickr-month {
            height: 40px;
            overflow: visible;
        }
        .flatpickr-months {
            overflow: visible;
        }
        .flatpickr-current-month {
            overflow: visible;
            position: relative;
            z-index: 5;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months,
        .flatpickr-current-month input.cur-year,
        .flatpickr-current-month .flatpickr-year-trigger {
            border: 1px solid #f3bfd8;
            border-radius: .55rem;
            background: #fff;
            height: 32px;
            font-weight: 600;
            font-size: .95rem;
            color: #1f2937;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months {
            padding: 0 .35rem;
        }
        .flatpickr-current-month input.cur-year,
        .flatpickr-current-month .flatpickr-year-trigger {
            padding: 0 .35rem;
            width: 92px;
        }
        .flatpickr-current-month .numInputWrapper {
            width: 92px;
            position: relative;
        }
        .flatpickr-current-month .flatpickr-year-trigger {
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
        .flatpickr-year-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 108px;
            max-height: 320px;
            overflow-y: auto;
            border: 1px solid #f3bfd8;
            border-radius: .7rem;
            background: #fff;
            box-shadow: 0 14px 28px rgba(15, 23, 42, .16);
            z-index: 999;
            display: none;
            padding: .25rem;
        }
        .flatpickr-year-menu.is-open {
            display: block;
        }
        .flatpickr-year-option {
            height: 31px;
            padding: 0 .55rem;
            display: flex;
            align-items: center;
            border-radius: .5rem;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1;
            letter-spacing: .01em;
            color: #334155;
            cursor: pointer;
        }
        .flatpickr-year-option:hover {
            background: #fdf2f8;
            color: #be185d;
        }
        .flatpickr-year-option.is-active {
            background: #ff2f85;
            color: #fff;
            font-weight: 700;
        }

        .patient-profile-focus-field.is-saving .patient-profile-focus-input {
            border-color: #f59ecb;
            box-shadow: 0 0 0 2px rgba(255, 47, 133, .12);
        }

        .patient-profile-focus-field.is-saved::after {
            content: "✓";
            position: absolute;
            right: .74rem;
            bottom: .66rem;
            width: 1.05rem;
            height: 1.05rem;
            border-radius: 999px;
            background: #22c55e;
            color: #fff;
            font-size: .72rem;
            font-weight: 900;
            display: grid;
            place-items: center;
            animation: patientSavedPop .26s ease-out;
        }

        @keyframes patientSavedPop {
            0% { transform: scale(.72); opacity: .2; }
            70% { transform: scale(1.08); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        .patient-profile-focus-action {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
        }

        .patient-profile-nav {
            position: relative;
            top: auto;
            left: auto;
            right: auto;
            z-index: 25;
            width: 100%;
            max-width: none;
            margin: 0 0 .18rem;
            height: 2.8rem;
            padding: 0 .1rem;
            display: grid;
            grid-template-columns: minmax(120px, 1fr) 1fr auto;
            gap: .5rem;
            align-items: center;
            background: transparent;
            border-bottom: 0;
        }

        @media (min-width: 1024px) {
            .patient-main {
                padding-top: .35rem !important;
            }

            .patient-identity-page {
                gap: .9rem;
                max-width: none;
                margin: 0 auto;
                padding: .35rem .1rem 1rem;
            }

            .patient-profile-nav {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                height: auto;
                padding: 0 .1rem;
                margin: 0 0 .55rem;
            }

            .patient-profile-back,
            .patient-profile-nav-title {
                display: none;
            }

            .patient-profile-focus {
                max-width: none;
                padding: .2rem 0 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }

            #patient-edit-form {
                max-width: none;
                margin: 0;
                padding: .2rem 0 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }

            .patient-profile-focus-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                column-gap: 1rem;
                row-gap: .8rem;
            }

            .patient-profile-focus-avatar-field {
                grid-row: span 3;
                align-self: start;
                padding-top: .25rem;
                padding-left: .2rem;
                padding-right: .2rem;
                padding-bottom: 0;
            }

            .patient-profile-focus-avatar {
                width: 10.8rem;
                height: 10.8rem;
                border-radius: 1.1rem;
            }

            .patient-profile-focus-avatar-badge {
                width: 2.1rem;
                height: 2.1rem;
            }

            .patient-profile-focus-avatar-badge svg {
                width: 1rem;
                height: 1rem;
            }

        }

        @media (min-width: 768px) {
            .patient-profile-back,
            .patient-profile-nav-title {
                display: none !important;
            }
        }

        @media (max-width: 1023px) {
            .patient-topbar {
                display: none !important;
            }

            .patient-identity-page {
                padding-top: 3.65rem;
            }

            .patient-profile-focus-avatar {
                width: 5.2rem;
                height: 5.2rem;
                border-radius: 999px;
                box-shadow: 0 14px 28px rgba(15, 23, 42, .14);
            }

            .patient-profile-focus-avatar-badge {
                display: none;
            }

            .patient-profile-nav {
                position: fixed;
                top: 0;
                left: .85rem;
                right: .85rem;
                z-index: 85;
                width: auto;
                margin: 0;
                padding: .55rem .2rem .35rem;
                background: rgba(243, 245, 250, .75);
                backdrop-filter: blur(8px);
                border-bottom: 0;
            }

            .patient-profile-nav-edit {
                min-width: 6.7rem;
                height: 2.2rem;
                border-radius: 999px;
                border: 1px solid #f6b3d3;
                background: linear-gradient(180deg, #ffffff 0%, #fff4fa 100%);
                color: #d61f75;
                box-shadow: 0 10px 22px rgba(214, 31, 117, .16);
                font-size: .8rem;
                font-weight: 900;
                letter-spacing: .01em;
                padding: 0 .9rem;
                gap: .38rem;
            }

            .patient-profile-nav-edit:active {
                transform: translateY(1px) scale(.99);
            }
        }

        .patient-profile-back {
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            gap: .34rem;
            text-decoration: none;
            font-size: .86rem;
            font-weight: 800;
            line-height: 1.2;
            height: 2.2rem;
            padding: 0;
            justify-self: start;
        }

        .patient-profile-back-icon {
            width: auto;
            height: auto;
            display: inline-flex;
            color: currentColor;
            font-size: .95rem;
            line-height: 1;
        }

        .patient-profile-back-icon svg {
            display: none;
        }

        .patient-profile-back:hover,
        .patient-profile-back:focus-visible {
            color: #d61f75;
            text-decoration: none;
            outline: none;
            box-shadow: none;
        }

        .patient-profile-back:active {
            opacity: .8;
        }

        .patient-profile-back:focus,
        .patient-profile-nav-edit:focus,
        .patient-profile-nav-edit:focus-visible {
            outline: none !important;
            box-shadow: none !important;
        }

        .patient-profile-nav-title {
            margin: 0;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            height: 2.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #111827;
            font-size: 1.02rem;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: .01em;
            justify-self: center;
            pointer-events: none;
        }

        .patient-profile-nav-edit {
            height: 2.2rem;
            min-width: 6.9rem;
            width: auto;
            border: 1px solid #f7a6cd;
            border-radius: 999px;
            background: #fff4f9;
            color: #d61f75;
            padding: 0 .82rem;
            font-size: .78rem;
            font-weight: 900;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            gap: .34rem;
            justify-content: center;
            justify-self: end;
            margin-left: auto;
        }

        .patient-profile-nav-edit-icon {
            width: .82rem;
            height: .82rem;
            display: inline-flex;
        }

        .patient-profile-nav-edit-icon svg {
            width: 100%;
            height: 100%;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .patient-identity-summary {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(15rem, .34fr);
            gap: .48rem .7rem;
            align-items: stretch;
            border: 1px solid #ffd0e3;
            border-radius: 1rem;
            background: rgba(255, 255, 255, .92);
            padding: .7rem;
            box-shadow: 0 16px 38px rgba(15, 23, 42, .06);
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease, background-color .18s ease;
        }

        .patient-identity-summary:hover {
            border-color: var(--pi-border-strong);
            background: rgba(255, 255, 255, .98);
            box-shadow: 0 22px 48px rgba(255, 20, 100, .12), 0 0 0 3px rgba(255, 20, 147, .08);
            transform: translateY(-1px);
        }

        .patient-identity-summary-head {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: .65rem;
            align-items: center;
        }

        .patient-identity-title {
            margin: 0;
            color: #0f172a;
            font-size: .96rem;
            font-weight: 900;
            line-height: 1.25;
        }

        .patient-identity-summary-text {
            margin: .12rem 0 0;
            color: var(--pi-muted);
            font-size: .76rem;
            font-weight: 780;
            line-height: 1.35;
        }

        .patient-identity-progress {
            border: 1px solid var(--pi-border);
            border-radius: .9rem;
            background: linear-gradient(180deg, #fff, var(--pi-bg-soft));
            padding: .56rem .62rem;
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease, background-color .18s ease;
        }

        .patient-identity-progress:hover {
            border-color: var(--pi-border-strong);
            background: #fff4fa;
            box-shadow: 0 14px 30px rgba(255, 20, 100, .12), 0 0 0 3px rgba(255, 20, 147, .08);
            transform: translateY(-1px);
        }

        .patient-identity-progress-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            color: #334155;
            font-size: .68rem;
            font-weight: 900;
        }

        .patient-identity-progress-percent {
            color: var(--pi-accent);
            font-size: .84rem;
            font-weight: 950;
        }

        .patient-identity-progress-track {
            height: .38rem;
            overflow: hidden;
            border-radius: 999px;
            background: #ffd9ea;
            margin-top: .32rem;
        }

        .patient-identity-progress-bar {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--pi-accent), var(--pi-accent-strong));
            box-shadow: 0 8px 18px rgba(255, 20, 147, .24);
        }

        .patient-identity-progress-note {
            margin: .28rem 0 0;
            color: var(--pi-muted);
            font-size: .66rem;
            font-weight: 750;
            line-height: 1.35;
        }

        .patient-identity-group {
            display: grid;
            grid-column: 1 / -1;
            gap: .42rem;
        }

        .patient-identity-group-title {
            margin: 0;
            color: #0f172a;
            font-size: .84rem;
            font-weight: 950;
        }

        .patient-identity-data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(8rem, 1fr));
            gap: .42rem;
            align-items: start;
        }

        .patient-identity-data-item {
            min-width: 0;
            border: 1px solid #dce7f4;
            border-radius: .72rem;
            background: linear-gradient(180deg, #fff, #f8fbff);
            min-height: 3.05rem;
            padding: .45rem .56rem;
            transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .patient-identity-data-item:hover {
            border-color: var(--pi-border-strong);
            background: #fff5fa;
            box-shadow: 0 12px 24px rgba(255, 20, 100, .1), 0 0 0 2px rgba(255, 20, 147, .08);
            transform: translateY(-1px);
        }

        .patient-identity-data-item.is-wide {
            grid-column: span 2;
        }

        .patient-identity-data-label {
            display: block;
            color: #5e6f86;
            font-size: .62rem;
            font-weight: 900;
            line-height: 1.18;
            letter-spacing: .01em;
        }

        .patient-identity-data-value {
            display: block;
            min-width: 0;
            overflow-wrap: anywhere;
            margin-top: .14rem;
            color: #0f172a;
            font-size: .74rem;
            font-weight: 850;
            line-height: 1.3;
        }

        .patient-identity-modal {
            position: static;
            inset: auto;
            z-index: auto;
            display: block;
            padding: 0;
            margin-top: 1rem;
        }

        .patient-identity-modal[hidden] {
            display: none;
        }

        .patient-identity-backdrop {
            display: none;
        }

        .patient-identity-dialog {
            position: static;
            display: grid;
            gap: 1rem;
            width: 100%;
            max-height: none;
            overflow: visible;
            border: 1px solid #ffd0e3;
            border-radius: 1.35rem;
            background:
                radial-gradient(circle at 92% 0%, rgba(255, 20, 147, .13), transparent 20rem),
                #fff;
            box-shadow: 0 12px 26px rgba(15, 23, 42, .08);
        }

        .patient-identity-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border-bottom: 1px solid #ffd0e3;
            padding: 1.15rem 1.25rem;
        }

        .patient-identity-modal-kicker {
            margin: 0;
            color: #ff2f85;
            font-size: .72rem;
            font-weight: 950;
            letter-spacing: .16em;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .patient-identity-modal-title {
            margin: .2rem 0 0;
            color: #0f172a;
            font-size: 1.22rem;
            font-weight: 950;
            line-height: 1.15;
        }

        .patient-identity-close {
            width: 2.65rem;
            height: 2.65rem;
            flex: 0 0 2.65rem;
            border-radius: .9rem;
            padding: 0;
            font-size: 1.25rem;
        }

        .patient-identity-modal-body {
            overflow: visible;
            padding: 0 1.25rem 1.25rem;
        }

        .patient-identity-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: .75rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .patient-identity-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            align-items: start;
        }

        .patient-identity-card {
            min-width: 0;
            border: 1px solid #dbe5f2;
            border-radius: 1.25rem;
            background: #f8fafc;
            padding: 1.25rem;
        }

        .patient-identity-card-title {
            margin: 0;
            color: #0f172a;
            font-size: 1rem;
            font-weight: 900;
            line-height: 1.25;
        }

        .patient-identity-fields {
            display: grid;
            gap: .92rem;
            margin-top: 1.05rem;
        }

        .patient-identity-field {
            display: grid;
            gap: .48rem;
            min-width: 0;
        }

        .patient-identity-label {
            color: #334155;
            font-size: .82rem;
            font-weight: 900;
            line-height: 1.25;
        }

        .patient-identity-help {
            margin-top: -.16rem;
            color: #64748b;
            font-size: .72rem;
            font-weight: 650;
            line-height: 1.35;
        }

        .patient-identity-control {
            width: 100%;
            min-height: 3rem;
            border: 1px solid #cbd8e8;
            border-radius: .92rem;
            background: #fff;
            color: #1e293b;
            padding: .78rem 1rem;
            font-size: .9rem;
            font-weight: 800;
            line-height: 1.35;
            outline: none;
            box-shadow: none;
            appearance: none;
        }

        .patient-identity-control.is-muted,
        .patient-identity-control:disabled {
            background: #f1f5f9;
            color: #64748b;
            opacity: 1;
            -webkit-text-fill-color: #64748b;
        }

        .patient-identity-select-wrap {
            position: relative;
        }

        .patient-identity-select-wrap::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 1rem;
            width: .62rem;
            height: .62rem;
            border-right: 2px solid #334155;
            border-bottom: 2px solid #334155;
            pointer-events: none;
            transform: translateY(-65%) rotate(45deg);
        }

        .patient-identity-select-wrap .patient-identity-control {
            padding-right: 2.75rem;
        }

        textarea.patient-identity-control {
            min-height: 5.6rem;
            resize: vertical;
        }

        .patient-identity-footer {
            display: grid;
            grid-template-columns: minmax(180px, 320px) minmax(0, 1fr);
            gap: .85rem;
            align-items: end;
        }

        @media (max-width: 1024px) {
            .patient-identity-summary {
                grid-template-columns: 1fr;
            }

            .patient-identity-summary-head {
                grid-template-columns: 1fr;
            }

            .patient-identity-grid,
            .patient-identity-footer {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .patient-identity-page {
                gap: .9rem;
            }

            .patient-main {
                background:
                    radial-gradient(120% 90% at 100% -10%, rgba(255, 47, 133, .12) 0%, rgba(255, 47, 133, 0) 55%),
                    #f3f5fa !important;
            }

            .patient-profile-focus {
                background: #fff;
                border: 1px solid #f0d4e2;
                border-radius: 1.2rem;
                padding: .9rem;
                box-shadow: 0 16px 30px rgba(15, 23, 42, .07);
            }

            #patient-edit-form {
                background: #fff;
                border: 1px solid #f0d4e2;
                border-radius: 1.2rem;
                padding: .9rem;
                box-shadow: 0 16px 30px rgba(15, 23, 42, .07);
            }

            .patient-profile-focus-list {
                gap: .58rem;
                margin-top: .4rem;
            }

            .patient-profile-focus-field label,
            .patient-profile-focus-field > span {
                color: #334155;
                font-size: .79rem;
                margin-bottom: .2rem;
            }

            .patient-profile-nav-title {
                font-size: 1.1rem;
                letter-spacing: .01em;
            }

            .patient-identity-summary {
                border-radius: 1.15rem;
                padding: .78rem;
                background:
                    radial-gradient(120% 100% at 100% -15%, rgba(255, 47, 133, .12) 0%, rgba(255, 47, 133, 0) 55%),
                    #fff;
                box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
            }

            .patient-identity-title {
                font-size: 1.02rem;
            }

            .patient-identity-summary-text {
                font-size: .8rem;
            }

            .patient-identity-summary-head .patient-action-btn.is-solid {
                width: 100%;
                justify-content: center;
                min-height: 2.85rem;
                border-radius: .9rem;
                font-size: .82rem;
            }

            .patient-identity-group-title {
                font-size: .9rem;
            }

            .patient-identity-data-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: .42rem;
            }

            .patient-identity-data-item {
                border-radius: .76rem;
                padding: .48rem .5rem;
            }

            .patient-identity-data-label {
                font-size: .62rem;
            }

            .patient-identity-data-value {
                font-size: .76rem;
            }

            .patient-identity-modal {
                align-items: end;
                padding: .75rem;
            }

            .patient-identity-dialog {
                max-height: 92vh;
                border-radius: 1.05rem;
            }

            .patient-identity-modal-head {
                padding: 1rem;
            }

            .patient-identity-modal-body {
                padding: 0 1rem 1rem;
            }

            .patient-identity-card {
                border-radius: 1rem;
                padding: 1rem;
            }

            .patient-identity-control {
                min-height: 2.85rem;
                font-size: .84rem;
            }

            .patient-identity-data-item.is-wide {
                grid-column: span 1;
            }
        }
    </style>

    <section class="patient-identity-page" aria-labelledby="patient-identity-title">
        <input
            type="file"
            id="patient-avatar-upload-input"
            accept="image/png,image/jpeg,image/webp"
            hidden
        >
        <div class="patient-profile-nav">
            <a href="{{ url()->previous() }}" class="patient-profile-back" aria-label="Kembali">
                <span class="patient-profile-back-icon" aria-hidden="true">
                    ←
                </span>
                <span>Kembali</span>
            </a>
            <h3 id="patient-identity-title" class="patient-profile-nav-title">Profil</h3>
            <button type="button" class="patient-profile-nav-edit" data-patient-edit-toggle>
                <span class="patient-profile-nav-edit-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                </span>
                <span>Edit</span>
            </button>
        </div>
        <div class="patient-profile-focus">
            <div class="patient-profile-focus-list" data-profile-readonly>
                <div class="patient-profile-focus-field patient-profile-focus-avatar-field">
                    <div class="patient-profile-focus-avatar-wrap">
                        <div class="patient-profile-focus-avatar is-clickable" data-avatar-trigger tabindex="0" role="button" aria-label="Ubah foto profil">
                            <svg class="patient-profile-focus-avatar-upload-ring" viewBox="0 0 100 100" aria-hidden="true">
                                <circle class="ring-track" cx="50" cy="50" r="46"></circle>
                                <circle class="ring-progress" cx="50" cy="50" r="46"></circle>
                            </svg>
                            <img src="{{ $profileAvatarUrl }}" alt="Foto profil pasien" data-profile-avatar-image loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                            <span class="patient-profile-focus-avatar-fallback" style="display:none;">{{ $patientInitials }}</span>
                            <span class="patient-profile-focus-avatar-badge" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M4 8h4l1.4-2h5.2L16 8h4v10H4z"/>
                                    <circle cx="12" cy="13" r="3"/>
                                </svg>
                            </span>
                        </div>
                        <div class="patient-profile-focus-avatar-upload-label" data-avatar-upload-label>Klik foto untuk ganti</div>
                    </div>
                </div>
                @foreach ($profileDisplayFields as $field)
                    <div class="patient-profile-focus-field">
                        <label>{{ $field['label'] }}</label>
                        <div class="patient-profile-focus-value">{{ filled($field['value']) ? $field['value'] : '-' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        <form method="POST" action="{{ route('patient.profile.update') }}" class="patient-profile-focus-list" id="patient-edit-form" data-profile-edit-form @if (! $errors->any()) hidden @endif>
            @csrf
            @method('PUT')

            <div class="patient-profile-focus-field patient-profile-focus-avatar-field">
                <div class="patient-profile-focus-avatar-wrap">
                    <div class="patient-profile-focus-avatar is-clickable" data-avatar-trigger tabindex="0" role="button" aria-label="Ubah foto profil">
                        <svg class="patient-profile-focus-avatar-upload-ring" viewBox="0 0 100 100" aria-hidden="true">
                            <circle class="ring-track" cx="50" cy="50" r="46"></circle>
                            <circle class="ring-progress" cx="50" cy="50" r="46"></circle>
                        </svg>
                        <img src="{{ $profileAvatarUrl }}" alt="Foto profil pasien" data-profile-avatar-image loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                        <span class="patient-profile-focus-avatar-fallback" style="display:none;">{{ $patientInitials }}</span>
                        <span class="patient-profile-focus-avatar-badge" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 8h4l1.4-2h5.2L16 8h4v10H4z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                        </span>
                    </div>
                    <div class="patient-profile-focus-avatar-upload-label" data-avatar-upload-label>Klik foto untuk ganti</div>
                </div>
            </div>

            <label class="patient-profile-focus-field">
                <span>Name</span>
                <input name="nama_lengkap" class="patient-profile-focus-input" value="{{ old('nama_lengkap', $patient->nama_lengkap) }}" required>
            </label>
            <label class="patient-profile-focus-field">
                <span>Email Address</span>
                <input class="patient-profile-focus-input" value="{{ $patient->google_email ?: 'yourmail@gmail.com' }}" disabled>
            </label>
            <label class="patient-profile-focus-field">
                <span>Username</span>
                <input class="patient-profile-focus-input" value="{{ $profileUsername }}" disabled>
            </label>
            <label class="patient-profile-focus-field">
                <span>Phone Number</span>
                <input name="no_hp" class="patient-profile-focus-input" value="{{ old('no_hp', $patient->no_hp) }}" inputmode="tel" maxlength="15" data-mask="phone" placeholder="08xxxxxxxxxx">
            </label>
            <label class="patient-profile-focus-field">
                <span>NIK</span>
                <input name="nik" class="patient-profile-focus-input" value="{{ old('nik', $patient->nik) }}" inputmode="numeric" maxlength="16" data-mask="digits" data-maxlength="16">
            </label>
            <label class="patient-profile-focus-field">
                <span>Nomor KK</span>
                <input name="nomor_kk" class="patient-profile-focus-input" value="{{ old('nomor_kk', $patient->nomor_kk) }}" inputmode="numeric" maxlength="16" data-mask="digits" data-maxlength="16">
            </label>
            <label class="patient-profile-focus-field">
                <span>Golongan Darah</span>
                <select name="golongan_darah" class="patient-profile-focus-input">
                    <option value="">-</option>
                    @foreach ($bloodTypes as $bloodType)
                        <option value="{{ $bloodType }}" @selected(old('golongan_darah', $patient->golongan_darah) === $bloodType)>{{ $bloodType }}</option>
                    @endforeach
                </select>
            </label>
            <label class="patient-profile-focus-field">
                <span>Tempat Lahir</span>
                <input name="tempat_lahir" class="patient-profile-focus-input" value="{{ old('tempat_lahir', $patient->tempat_lahir) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Tanggal Lahir</span>
                <input
                    type="date"
                    name="tanggal_lahir"
                    class="patient-profile-focus-input js-modern-datepicker"
                    value="{{ old('tanggal_lahir', $dateValue($patient->tanggal_lahir)) }}"
                    max="{{ now()->subDay()->format('Y-m-d') }}"
                >
            </label>
            <label class="patient-profile-focus-field">
                <span>Umur</span>
                <input class="patient-profile-focus-input" value="{{ $patient->umur ? $patient->umur.' tahun' : ($patient->tanggal_lahir ? $patient->tanggal_lahir->age.' tahun' : '-') }}" disabled>
            </label>
            <label class="patient-profile-focus-field">
                <span>Pendidikan</span>
                <input name="pendidikan" class="patient-profile-focus-input" value="{{ old('pendidikan', $patient->pendidikan) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Pekerjaan</span>
                <input name="pekerjaan" class="patient-profile-focus-input" value="{{ old('pekerjaan', $patient->pekerjaan) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Status Pernikahan</span>
                <input name="status_pernikahan" class="patient-profile-focus-input" value="{{ old('status_pernikahan', $patient->status_pernikahan) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Alamat</span>
                <textarea name="alamat" class="patient-profile-focus-input">{{ old('alamat', $patient->alamat) }}</textarea>
            </label>
            <label class="patient-profile-focus-field">
                <span>Nama Suami</span>
                <input name="nama_suami" class="patient-profile-focus-input" value="{{ old('nama_suami', $patient->nama_suami) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Phone Number Suami</span>
                <input name="no_hp_suami" class="patient-profile-focus-input" value="{{ old('no_hp_suami', $patient->no_hp_suami) }}" inputmode="tel" maxlength="15" data-mask="phone" placeholder="08xxxxxxxxxx">
            </label>
            <label class="patient-profile-focus-field">
                <span>Tempat Lahir Suami</span>
                <input name="tempat_lahir_suami" class="patient-profile-focus-input" value="{{ old('tempat_lahir_suami', $patient->tempat_lahir_suami) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Tanggal Lahir Suami</span>
                <input
                    type="date"
                    name="tanggal_lahir_suami"
                    class="patient-profile-focus-input js-modern-datepicker"
                    value="{{ old('tanggal_lahir_suami', $dateValue($patient->tanggal_lahir_suami)) }}"
                    max="{{ now()->subDay()->format('Y-m-d') }}"
                >
            </label>
            <label class="patient-profile-focus-field">
                <span>Pendidikan Suami</span>
                <input name="pendidikan_suami" class="patient-profile-focus-input" value="{{ old('pendidikan_suami', $patient->pendidikan_suami) }}">
            </label>
            <label class="patient-profile-focus-field">
                <span>Pekerjaan Suami</span>
                <input name="pekerjaan_suami" class="patient-profile-focus-input" value="{{ old('pekerjaan_suami', $patient->pekerjaan_suami) }}">
            </label>

        </form>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        (function () {
            function showProfileNotice(message) {
                var text = (message || '').toString().trim();
                if (!text) return;

                var existing = document.querySelector('[data-profile-inline-notice]');
                if (existing) existing.remove();

                var notice = document.createElement('div');
                notice.setAttribute('data-profile-inline-notice', '1');
                notice.style.position = 'fixed';
                notice.style.top = '1rem';
                notice.style.right = '1rem';
                notice.style.zIndex = '2200';
                notice.style.maxWidth = '420px';
                notice.style.padding = '.75rem .9rem';
                notice.style.borderRadius = '.75rem';
                notice.style.background = '#fff1f2';
                notice.style.color = '#9f1239';
                notice.style.border = '1px solid #fecdd3';
                notice.style.boxShadow = '0 10px 24px rgba(15,23,42,.12)';
                notice.style.fontSize = '.9rem';
                notice.style.fontWeight = '600';
                notice.textContent = text;
                document.body.appendChild(notice);

                window.setTimeout(function () {
                    notice.remove();
                }, 3200);
            }

            const formSection = document.querySelector('[data-profile-edit-form]');
            const readOnlySection = document.querySelector('[data-profile-readonly]');
            const viewShell = document.querySelector('.patient-profile-focus');
            const editToggleButtons = document.querySelectorAll('[data-patient-edit-toggle]');
            const saveTimers = new Map();
            let isSavingForm = false;
            let hasPendingChanges = false;
            let autosaveIntervalId = null;
            const AUTOSAVE_INTERVAL_MS = 2000;
            const avatarUploadInput = document.getElementById('patient-avatar-upload-input');
            const avatarTriggers = Array.from(document.querySelectorAll('[data-avatar-trigger]'));
            const avatarImages = Array.from(document.querySelectorAll('[data-profile-avatar-image]'));
            const avatarUploadLabels = Array.from(document.querySelectorAll('[data-avatar-upload-label]'));
            const topbarAvatarImages = Array.from(document.querySelectorAll('.patient-topbar-photo, .patient-topbar-avatar img'));
            const avatarProgressRings = Array.from(document.querySelectorAll('.patient-profile-focus-avatar-upload-ring .ring-progress'));
            const avatarRingLength = 289.03;
            const avatarUploadEndpoint = @json(route('patient.profile.photo.update'));
            let isUploadingAvatar = false;
            let lastAvatarObjectUrl = null;
            const csrfMetaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            function setAvatarUploadLabel(text, isError = false) {
                avatarUploadLabels.forEach(function (label) {
                    label.textContent = text;
                    label.classList.toggle('is-error', isError);
                });
            }

            function setAvatarUploadProgress(percent) {
                const clamped = Math.max(0, Math.min(100, Number(percent) || 0));
                const offset = avatarRingLength - ((clamped / 100) * avatarRingLength);
                avatarProgressRings.forEach(function (ring) {
                    ring.style.strokeDasharray = String(avatarRingLength);
                    ring.style.strokeDashoffset = String(offset);
                });
            }

            function syncAvatarPreview(url) {
                if (!url) return;
                avatarImages.forEach(function (img) {
                    img.src = url;
                    img.style.display = 'block';
                    const fallback = img.nextElementSibling;
                    if (fallback instanceof HTMLElement) {
                        fallback.style.display = 'none';
                    }
                });
                topbarAvatarImages.forEach(function (img) {
                    img.src = url;
                });
            }

            function resetAvatarUploadState() {
                setAvatarUploadProgress(0);
                avatarTriggers.forEach(function (el) {
                    el.setAttribute('aria-busy', 'false');
                    el.classList.remove('is-uploading');
                });
                isUploadingAvatar = false;
            }

            function uploadAvatar(file) {
                if (!file || isUploadingAvatar) return;

                isUploadingAvatar = true;
                avatarTriggers.forEach(function (el) {
                    el.setAttribute('aria-busy', 'true');
                    el.classList.add('is-uploading');
                });
                setAvatarUploadLabel('Mengunggah foto... 0%', false);
                setAvatarUploadProgress(0);

                if (lastAvatarObjectUrl) {
                    URL.revokeObjectURL(lastAvatarObjectUrl);
                    lastAvatarObjectUrl = null;
                }
                const objectUrl = URL.createObjectURL(file);
                lastAvatarObjectUrl = objectUrl;
                syncAvatarPreview(objectUrl);

                const payload = new FormData();
                payload.append('_token', formSection?.querySelector('input[name=\"_token\"]')?.value || csrfMetaToken);
                payload.append('photo', file);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', avatarUploadEndpoint, true);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                if (csrfMetaToken) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfMetaToken);
                }

                xhr.upload.onprogress = function (event) {
                    if (!event.lengthComputable) return;
                    const percent = Math.round((event.loaded / event.total) * 100);
                    setAvatarUploadProgress(percent);
                    setAvatarUploadLabel(`Mengunggah foto... ${percent}%`, false);
                };

                xhr.onload = function () {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        let photoUrl = '';
                        try {
                            const res = JSON.parse(xhr.responseText || '{}');
                            photoUrl = res.photo_url || '';
                        } catch (error) {}
                        if (photoUrl) {
                            syncAvatarPreview(photoUrl);
                        }
                        setAvatarUploadProgress(100);
                        setAvatarUploadLabel('Foto profil berhasil diperbarui.', false);
                    } else {
                        let failMessage = 'Upload gagal. Gunakan JPG/PNG/WEBP maks 2MB.';
                        try {
                            const payloadError = JSON.parse(xhr.responseText || '{}');
                            const firstError = payloadError?.errors ? Object.values(payloadError.errors).flat()[0] : '';
                            if (typeof firstError === 'string' && firstError.trim()) {
                                failMessage = firstError.trim();
                            } else if (typeof payloadError?.message === 'string' && payloadError.message.trim()) {
                                failMessage = payloadError.message.trim();
                            }
                        } catch (error) {}
                        setAvatarUploadLabel('Upload gagal. Coba lagi dengan foto lain.', true);
                        showProfileNotice(failMessage);
                    }
                    window.setTimeout(function () {
                        resetAvatarUploadState();
                    }, 700);
                };

                xhr.onerror = function () {
                    setAvatarUploadLabel('Upload gagal. Periksa koneksi lalu coba lagi.', true);
                    showProfileNotice('Upload foto gagal. Periksa koneksi internet Anda.');
                    window.setTimeout(function () {
                        resetAvatarUploadState();
                    }, 700);
                };

                xhr.send(payload);
            }

            function formatDisplayDate(isoDate) {
                if (!isoDate) {
                    return '-';
                }
                const parts = String(isoDate).split('-');
                if (parts.length !== 3) {
                    return isoDate;
                }
                const year = Number(parts[0]);
                const month = Number(parts[1]);
                const day = Number(parts[2]);
                const date = new Date(year, month - 1, day);
                if (Number.isNaN(date.getTime())) {
                    return isoDate;
                }
                return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }).format(date);
            }


            function syncReadonlyValuesFromForm() {
                if (!formSection || !readOnlySection) {
                    return;
                }

                const valuesByLabel = new Map();
                const fields = Array.from(formSection.querySelectorAll('.patient-profile-focus-field'));
                fields.forEach(function (field) {
                    const labelEl = field.querySelector('span');
                    if (!labelEl) {
                        return;
                    }
                    const label = labelEl.textContent.trim();
                    const input = field.querySelector('input, select, textarea');
                    if (!input) {
                        return;
                    }

                    let value = input.value ?? '';
                    if (input instanceof HTMLInputElement && (input.type === 'date' || input.dataset.dateStorage === 'true')) {
                        value = formatDisplayDate(value);
                    }
                    if (!value) {
                        value = '-';
                    }
                    valuesByLabel.set(label, value);
                });

                const readonlyFields = Array.from(readOnlySection.querySelectorAll('.patient-profile-focus-field'));
                readonlyFields.forEach(function (field) {
                    const labelEl = field.querySelector('label');
                    const valueEl = field.querySelector('.patient-profile-focus-value');
                    if (!labelEl || !valueEl) {
                        return;
                    }
                    const label = labelEl.textContent.trim();
                    const mappedValue = valuesByLabel.get(label);
                    if (mappedValue !== undefined) {
                        valueEl.textContent = mappedValue;
                    }
                });
            }

            function setEditMode(isEdit) {
                if (formSection) {
                    formSection.hidden = !isEdit;
                }
                if (readOnlySection) {
                    readOnlySection.hidden = isEdit;
                }
                if (viewShell) {
                    viewShell.hidden = isEdit;
                }
                editToggleButtons.forEach(function (toggleButton) {
                    const labelEl = toggleButton.querySelector('span:last-child');
                    const iconPath = toggleButton.querySelector('svg path');
                    const iconPath2 = toggleButton.querySelectorAll('svg path')[1];
                    if (labelEl) {
                        labelEl.textContent = isEdit ? 'Simpan' : 'Edit';
                    }
                    if (iconPath && iconPath2) {
                        if (isEdit) {
                            iconPath.setAttribute('d', 'M5 13l4 4L19 7');
                            iconPath2.setAttribute('d', '');
                        } else {
                            iconPath.setAttribute('d', 'M12 5v14');
                            iconPath2.setAttribute('d', 'M5 12h14');
                        }
                    }
                });
            }

            const startInEditMode = formSection ? !formSection.hidden : false;
            setEditMode(startInEditMode);
            if (startInEditMode) {
                startAutosaveInterval();
            }

            function getEditableInputs() {
                if (!formSection) {
                    return [];
                }

                return Array.from(formSection.querySelectorAll('input[name], select[name], textarea[name]'))
                    .filter(function (input) {
                        return !input.disabled && !input.readOnly;
                    });
            }

            function normalizeInputValue(input) {
                let value = input.value ?? '';
                if (input.dataset.mask === 'digits') {
                    return value.replace(/\D+/g, '');
                }
                if (input.dataset.mask === 'phone') {
                    value = value.replace(/\D+/g, '');
                    if (value.startsWith('62')) {
                        value = `0${value.slice(2)}`;
                    }
                    if (value.startsWith('8')) {
                        value = `0${value}`;
                    }
                    return value;
                }
                return value;
            }

            const lastSavedValues = new Map();
            getEditableInputs().forEach(function (input) {
                const key = input.name;
                lastSavedValues.set(key, normalizeInputValue(input));
            });


            function getFieldContainer(input) {
                return input.closest('.patient-profile-focus-field');
            }

            function markFieldSaved(input) {
                const field = getFieldContainer(input);
                if (!field) {
                    return;
                }

                field.classList.remove('is-saving');
                field.classList.add('is-saved');
                window.clearTimeout(saveTimers.get(input.name));
                const timerId = window.setTimeout(function () {
                    field.classList.remove('is-saved');
                }, 1100);
                saveTimers.set(input.name, timerId);
            }

            function markFormDirty() {
                hasPendingChanges = true;
            }

            if (window.flatpickr) {
                const buildYearDropdown = function (picker) {
                    const yearInput = picker.currentYearElement;
                    if (!yearInput || yearInput.dataset.enhancedYear === 'true') {
                        return;
                    }

                    const wrapper = yearInput.parentElement;
                    if (!wrapper) {
                        return;
                    }

                    yearInput.style.display = 'none';
                    const up = wrapper.querySelector('.arrowUp');
                    const down = wrapper.querySelector('.arrowDown');
                    if (up) up.style.display = 'none';
                    if (down) down.style.display = 'none';

                    const minYear = picker.config.minDate ? picker.config.minDate.getFullYear() : 1930;
                    const maxYear = picker.config.maxDate ? picker.config.maxDate.getFullYear() : new Date().getFullYear();

                    const yearTrigger = document.createElement('button');
                    yearTrigger.type = 'button';
                    yearTrigger.className = 'flatpickr-year-trigger';
                    yearTrigger.setAttribute('aria-label', 'Pilih tahun');
                    yearTrigger.textContent = String(picker.currentYear);

                    const yearMenu = document.createElement('div');
                    yearMenu.className = 'flatpickr-year-menu';
                    for (let y = maxYear; y >= minYear; y -= 1) {
                        const option = document.createElement('button');
                        option.type = 'button';
                        option.className = 'flatpickr-year-option';
                        option.dataset.year = String(y);
                        option.textContent = String(y);
                        option.addEventListener('click', function () {
                            const nextYear = Number(option.dataset.year);
                            const baseDate = picker.selectedDates[0] || picker.latestSelectedDateObj || new Date();
                            const nextDate = new Date(baseDate);
                            nextDate.setFullYear(nextYear);
                            picker.setDate(nextDate, true);
                            picker.changeYear(nextYear);
                            yearMenu.classList.remove('is-open');
                        });
                        yearMenu.appendChild(option);
                    }

                    yearTrigger.addEventListener('click', function () {
                        yearMenu.classList.toggle('is-open');
                    });
                    document.addEventListener('click', function (event) {
                        if (!wrapper.contains(event.target)) {
                            yearMenu.classList.remove('is-open');
                        }
                    });

                    wrapper.appendChild(yearTrigger);
                    wrapper.appendChild(yearMenu);
                    yearInput.dataset.enhancedYear = 'true';

                    const syncYear = function () {
                        const currentYear = String(picker.currentYear);
                        yearTrigger.textContent = currentYear;
                        yearMenu.querySelectorAll('.flatpickr-year-option').forEach(function (opt) {
                            opt.classList.toggle('is-active', opt.dataset.year === currentYear);
                        });
                    };
                    picker.config.onMonthChange.push(syncYear);
                    picker.config.onYearChange.push(syncYear);
                    picker.config.onValueUpdate.push(syncYear);
                    syncYear();
                };

                formSection?.querySelectorAll('.js-modern-datepicker').forEach(function (input) {
                    window.flatpickr(input, {
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd/m/Y',
                        altInputClass: 'patient-profile-focus-input',
                        allowInput: false,
                        disableMobile: true,
                        monthSelectorType: 'dropdown',
                        yearSelectorType: 'dropdown',
                        minDate: '1930-01-01',
                        maxDate: '{{ now()->subDay()->format('Y-m-d') }}',
                        locale: window.flatpickr?.l10ns?.id || 'default',
                        onReady: function (_, __, picker) {
                            buildYearDropdown(picker);
                        },
                        onChange: function (_, __, picker) {
                            markFormDirty();
                            saveFormIfChanged(picker.input);
                        },
                        onClose: function (_, __, picker) {
                            if (hasPendingChanges) {
                                saveFormIfChanged(picker.input);
                            }
                        },
                    });
                });
            }

            function buildFormPayload() {
                const formData = new FormData();
                formData.set('_token', formSection.querySelector('input[name="_token"]')?.value || '');
                formData.set('_method', 'PUT');

                getEditableInputs().forEach(function (input) {
                    formData.set(input.name, normalizeInputValue(input));
                });

                return formData;
            }

            function buildSnapshot() {
                return getEditableInputs()
                    .map(function (input) {
                        return `${input.name}:${normalizeInputValue(input)}`;
                    })
                    .join('|');
            }

            async function saveFormIfChanged(focusInput = null) {
                if (!formSection || isSavingForm) {
                    return { ok: false, skipped: true };
                }

                const currentSnapshot = buildSnapshot();
                const previousSnapshot = Array.from(lastSavedValues.entries())
                    .map(function ([key, value]) {
                        return `${key}:${value}`;
                    })
                    .join('|');

                if (currentSnapshot === previousSnapshot) {
                    hasPendingChanges = false;
                    return { ok: true, skipped: true };
                }

                const targetField = focusInput ? getFieldContainer(focusInput) : null;
                if (targetField) {
                    targetField.classList.add('is-saving');
                    targetField.classList.remove('is-saved');
                }

                isSavingForm = true;

                const response = await fetch(formSection.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: buildFormPayload(),
                });

                if (response.ok) {
                    getEditableInputs().forEach(function (input) {
                        lastSavedValues.set(input.name, normalizeInputValue(input));
                    });
                    hasPendingChanges = false;
                    if (focusInput) {
                        markFieldSaved(focusInput);
                    }
                    isSavingForm = false;
                    return { ok: true, skipped: false };
                } else if (targetField) {
                    targetField.classList.remove('is-saving');
                }

                try {
                    const payload = await response.json();
                    const firstError = payload?.errors
                        ? Object.values(payload.errors).flat()[0]
                        : null;
                    if (firstError) {
                        showProfileNotice(firstError);
                    } else {
                        showProfileNotice('Data gagal disimpan. Cek kembali nilai NIK/No KK.');
                    }
                } catch (error) {
                    showProfileNotice('Data gagal disimpan. Cek kembali nilai NIK/No KK.');
                }

                isSavingForm = false;
                return { ok: false, skipped: false };
            }

            function startAutosaveInterval() {
                if (autosaveIntervalId) {
                    return;
                }

                autosaveIntervalId = window.setInterval(function () {
                    if (!formSection || formSection.hidden || !hasPendingChanges) {
                        return;
                    }
                    saveFormIfChanged();
                }, AUTOSAVE_INTERVAL_MS);
            }

            function stopAutosaveInterval() {
                if (!autosaveIntervalId) {
                    return;
                }

                window.clearInterval(autosaveIntervalId);
                autosaveIntervalId = null;
            }

            if (editToggleButtons.length > 0 && formSection) {
                editToggleButtons.forEach(function (button) {
                    button.addEventListener('click', async function () {
                        if (formSection.hidden) {
                            setEditMode(true);
                            startAutosaveInterval();
                            return;
                        }

                        if (document.activeElement instanceof HTMLElement) {
                            document.activeElement.blur();
                        }

                        const result = await saveFormIfChanged();

                        if (result.ok) {
                            syncReadonlyValuesFromForm();
                        }
                        setEditMode(false);
                        stopAutosaveInterval();
                    });
                });
            }

            if (formSection) {
                formSection.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    if (document.activeElement instanceof HTMLElement) {
                        document.activeElement.blur();
                    }
                    const result = await saveFormIfChanged();
                    if (result.ok) {
                        syncReadonlyValuesFromForm();
                    }
                    setEditMode(false);
                    stopAutosaveInterval();
                });
            }

            const maskedInputs = document.querySelectorAll('#patient-edit-form [data-mask]');
            maskedInputs.forEach(function (input) {
                input.addEventListener('input', function () {
                    const maskType = input.dataset.mask;
                    if (maskType === 'digits') {
                        const maxLength = Number(input.dataset.maxlength || input.maxLength || 16);
                        input.value = (input.value || '').replace(/\D+/g, '').slice(0, maxLength);
                    } else if (maskType === 'phone') {
                        let value = (input.value || '').replace(/\D+/g, '');
                        if (value.startsWith('62')) {
                            value = `0${value.slice(2)}`;
                        }
                        if (value.startsWith('8')) {
                            value = `0${value}`;
                        }
                        input.value = value.slice(0, 15);
                    }

                    if (maskType === 'digits' || maskType === 'phone') {
                        markFormDirty();
                    }
                });

                input.addEventListener('blur', function () {
                    markFormDirty();
                });

                input.addEventListener('change', function () {
                    markFormDirty();
                });
            });

            getEditableInputs().forEach(function (input) {
                if (input.dataset.mask) {
                    return;
                }

                input.addEventListener('blur', function () {
                    markFormDirty();
                });

                if (input.tagName === 'SELECT') {
                    input.addEventListener('change', function () {
                        markFormDirty();
                    });
                }
            });

            if (formSection) {
                formSection.addEventListener('focusout', function (event) {
                    const target = event.target;
                    if (!(target instanceof HTMLInputElement || target instanceof HTMLSelectElement || target instanceof HTMLTextAreaElement)) {
                        return;
                    }

                    if (!target.name || target.disabled || target.readOnly) {
                        return;
                    }

                    markFormDirty();
                }, true);
            }

            avatarTriggers.forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    if (isUploadingAvatar) return;
                    avatarUploadInput?.click();
                });
                trigger.addEventListener('keydown', function (event) {
                    if (event.key !== 'Enter' && event.key !== ' ') return;
                    event.preventDefault();
                    if (isUploadingAvatar) return;
                    avatarUploadInput?.click();
                });
            });

            avatarUploadInput?.addEventListener('change', function (event) {
                const input = event.target;
                const file = input?.files?.[0];
                if (!file) return;

                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                const fileName = String(file.name || '').toLowerCase();
                const hasAllowedExtension = ['.jpg', '.jpeg', '.png', '.webp'].some(function (ext) {
                    return fileName.endsWith(ext);
                });
                const maxBytes = 2 * 1024 * 1024;
                if (!(allowedTypes.includes((file.type || '').toLowerCase()) || hasAllowedExtension)) {
                    setAvatarUploadLabel('Format tidak didukung. Pakai JPG, PNG, atau WEBP.', true);
                    showProfileNotice('Format foto tidak didukung. Pakai JPG, PNG, atau WEBP.');
                    input.value = '';
                    return;
                }
                if (file.size > maxBytes) {
                    setAvatarUploadLabel('Ukuran terlalu besar. Maksimal 2MB.', true);
                    showProfileNotice('Ukuran foto terlalu besar. Maksimal 2MB.');
                    input.value = '';
                    return;
                }

                uploadAvatar(file);
                input.value = '';
            });
        })();
    </script>
</x-layouts.app>
