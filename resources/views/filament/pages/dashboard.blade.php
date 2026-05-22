<x-filament-panels::page>
    @php
        $roleLabel = method_exists($user, 'roleLabel') ? $user->roleLabel() : ucfirst((string) $user?->role);
        $quickLinks = [
            ['label' => 'Data Pasien', 'href' => url('admin/patients'), 'tone' => 'blue'],
            ['label' => 'Pelayanan ANC', 'href' => url('admin/antenatal-visits/create'), 'tone' => 'emerald'],
            ['label' => 'Kehamilan Aktif', 'href' => url('admin/pregnancies'), 'tone' => 'amber'],
            ['label' => 'Jadwal Kunjungan', 'href' => route('staff.schedules.index'), 'tone' => 'violet'],
        ];
    @endphp

    <style>
        .siria-admin-page {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            color: #0f172a;
        }

        .siria-admin-hero,
        .siria-admin-panel,
        .siria-admin-actions {
            border-radius: 1.75rem;
            border: 1px solid rgba(226, 232, 240, 0.95);
            background: #fff;
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
        }

        .siria-admin-hero {
            position: relative;
            overflow: hidden;
            padding: 1.6rem;
            background: linear-gradient(135deg, #fff6fb 0%, #ffffff 52%, #eff6ff 100%);
        }

        .siria-admin-hero::after {
            content: "";
            position: absolute;
            right: -70px;
            top: -70px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(244, 63, 155, 0.1);
        }

        .siria-admin-eyebrow {
            position: relative;
            z-index: 1;
            color: #f43f9b;
            font-size: .76rem;
            font-weight: 800;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .siria-admin-title {
            position: relative;
            z-index: 1;
            margin-top: .7rem;
            font-size: clamp(2rem, 3vw, 2.75rem);
            font-weight: 900;
            letter-spacing: -.05em;
            color: #0f172a;
        }

        .siria-admin-text {
            position: relative;
            z-index: 1;
            margin-top: .85rem;
            max-width: 48rem;
            color: #64748b;
            font-size: 1rem;
            line-height: 1.8;
        }

        .siria-admin-meta {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-top: 1.15rem;
        }

        .siria-admin-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: .6rem .9rem;
            font-size: .82rem;
            font-weight: 800;
        }

        .siria-admin-badge-user {
            background: #111827;
            color: #fff;
        }

        .siria-admin-badge-role {
            background: #fce7f3;
            color: #be185d;
        }

        .siria-admin-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .siria-admin-stat {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            padding: 1.2rem 1.25rem;
            border: 1px solid rgba(255,255,255,.45);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.07);
        }

        .siria-admin-stat::after {
            content: "";
            position: absolute;
            right: -18px;
            bottom: -30px;
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: rgba(255,255,255,.22);
        }

        .siria-admin-stat-label,
        .siria-admin-stat-value,
        .siria-admin-stat-note {
            position: relative;
            z-index: 1;
        }

        .siria-admin-stat-label {
            color: rgba(15, 23, 42, 0.72);
            font-size: .82rem;
            font-weight: 800;
        }

        .siria-admin-stat-value {
            margin-top: .55rem;
            color: #0f172a;
            font-size: 2rem;
            font-weight: 900;
            letter-spacing: -.05em;
        }

        .siria-admin-stat-note {
            margin-top: .2rem;
            color: rgba(15, 23, 42, 0.64);
            font-size: .78rem;
        }

        .siria-admin-stat-blue { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
        .siria-admin-stat-green { background: linear-gradient(135deg, #dcfce7, #bbf7d0); }
        .siria-admin-stat-cyan { background: linear-gradient(135deg, #cffafe, #a5f3fc); }
        .siria-admin-stat-rose { background: linear-gradient(135deg, #ffe4e6, #fecdd3); }
        .siria-admin-stat-violet { background: linear-gradient(135deg, #ede9fe, #ddd6fe); }

        .siria-admin-actions {
            padding: 1.35rem;
        }

        .siria-admin-panel {
            padding: 1.45rem;
        }

        .siria-admin-section-title {
            color: #0f172a;
            font-size: 1.08rem;
            font-weight: 800;
        }

        .siria-admin-section-text {
            margin-top: .35rem;
            color: #64748b;
            font-size: .92rem;
            line-height: 1.7;
        }

        .siria-admin-links {
            display: grid;
            gap: .9rem;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            margin-top: 1.2rem;
        }

        .siria-admin-link {
            display: flex;
            flex-direction: column;
            gap: .4rem;
            min-height: 128px;
            padding: 1rem;
            border-radius: 1.3rem;
            text-decoration: none;
            border: 1px solid rgba(226, 232, 240, 0.95);
            background: #fff;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .siria-admin-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .siria-admin-link-title {
            font-size: .96rem;
            font-weight: 800;
        }

        .siria-admin-link-text {
            color: #64748b;
            font-size: .84rem;
            line-height: 1.6;
        }

        .siria-admin-link-blue { background: linear-gradient(135deg, #eff6ff, #ffffff); color: #1d4ed8; }
        .siria-admin-link-emerald { background: linear-gradient(135deg, #ecfdf5, #ffffff); color: #059669; }
        .siria-admin-link-amber { background: linear-gradient(135deg, #fffbeb, #ffffff); color: #d97706; }
        .siria-admin-link-violet { background: linear-gradient(135deg, #f5f3ff, #ffffff); color: #7c3aed; }

        .siria-admin-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-top: 1.1rem;
        }

        .siria-admin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            padding: .82rem 1.1rem;
            font-size: .86rem;
            font-weight: 800;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .siria-admin-btn-primary {
            background: #0f172a;
            color: #fff;
        }

        .siria-admin-btn-secondary {
            background: #fff;
            color: #475569;
            border-color: #dbe1ea;
        }

        .siria-admin-logout-form {
            display: inline-flex;
        }

        .siria-admin-note {
            margin-top: 1rem;
            border-radius: 1.15rem;
            background: #f8fafc;
            padding: 1rem 1.05rem;
            color: #475569;
            font-size: .88rem;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            .siria-admin-hero,
            .siria-admin-actions,
            .siria-admin-panel {
                padding: 1rem;
            }

            .siria-admin-toolbar,
            .siria-admin-meta {
                flex-direction: column;
                align-items: stretch;
            }

            .siria-admin-btn,
            .siria-admin-logout-form {
                width: 100%;
            }
        }
    </style>

    <div class="siria-admin-page">
        <section class="siria-admin-hero">
            <div class="siria-admin-eyebrow">{{ $user?->name ?? 'Bidan' }} / Admin</div>
            <h1 class="siria-admin-title">Dasbor Administrator</h1>
            <p class="siria-admin-text">
                Selamat datang, {{ $user?->name }}. Halaman ini merangkum data utama layanan ANC dan memberi akses cepat ke pengelolaan pasien, pemeriksaan, kehamilan aktif, dan jadwal kunjungan.
            </p>
            <div class="siria-admin-meta">
                <span class="siria-admin-badge siria-admin-badge-user">{{ $user?->name }}</span>
                <span class="siria-admin-badge siria-admin-badge-role">{{ $roleLabel }}</span>
            </div>
        </section>

        <section class="siria-admin-grid">
            <article class="siria-admin-stat siria-admin-stat-blue">
                <div class="siria-admin-stat-label">Jumlah pasien</div>
                <div class="siria-admin-stat-value">{{ $stats['patients'] }}</div>
                <div class="siria-admin-stat-note">Seluruh pasien terdaftar</div>
            </article>
            <article class="siria-admin-stat siria-admin-stat-green">
                <div class="siria-admin-stat-label">Ibu hamil aktif</div>
                <div class="siria-admin-stat-value">{{ $stats['activePregnancies'] }}</div>
                <div class="siria-admin-stat-note">Kehamilan aktif yang dipantau</div>
            </article>
            <article class="siria-admin-stat siria-admin-stat-cyan">
                <div class="siria-admin-stat-label">ANC bulan ini</div>
                <div class="siria-admin-stat-value">{{ $stats['ancThisMonth'] }}</div>
                <div class="siria-admin-stat-note">Kunjungan pada bulan berjalan</div>
            </article>
            <article class="siria-admin-stat siria-admin-stat-rose">
                <div class="siria-admin-stat-label">Risiko tinggi</div>
                <div class="siria-admin-stat-value">{{ $stats['highRisk'] }}</div>
                <div class="siria-admin-stat-note">Perlu pemantauan intensif</div>
            </article>
            <article class="siria-admin-stat siria-admin-stat-violet">
                <div class="siria-admin-stat-label">Kontrol hari ini</div>
                <div class="siria-admin-stat-value">{{ $stats['controlsToday'] }}</div>
                <div class="siria-admin-stat-note">Jadwal yang jatuh hari ini</div>
            </article>
        </section>

        <section class="siria-admin-actions">
            <h2 class="siria-admin-section-title">Akses Cepat</h2>
            <p class="siria-admin-section-text">
                Buka modul utama tanpa perlu mencari dari menu lain. Semua link di bawah tetap menuju halaman admin yang sudah ada.
            </p>
            <div class="siria-admin-links">
                @foreach ($quickLinks as $link)
                    <a href="{{ $link['href'] }}" class="siria-admin-link siria-admin-link-{{ $link['tone'] }}">
                        <span class="siria-admin-link-title">{{ $link['label'] }}</span>
                        <span class="siria-admin-link-text">Buka modul {{ strtolower($link['label']) }} untuk melihat, menambah, atau memperbarui data.</span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="siria-admin-panel">
            <h2 class="siria-admin-section-title">Tindakan Cepat</h2>
            <p class="siria-admin-section-text">
                Tetap gunakan panel admin ini untuk operasional, atau kembali ke dashboard utama bila ingin melihat tampilan ringkasan yang lebih lengkap.
            </p>
            <div class="siria-admin-toolbar">
                <a href="{{ route('bidan.dashboard') }}" class="siria-admin-btn siria-admin-btn-primary">Buka Dashboard</a>
                <a href="{{ url('admin/patients/create') }}" class="siria-admin-btn siria-admin-btn-secondary">Tambah Pasien</a>
                <a href="{{ url('admin/antenatal-visits/create') }}" class="siria-admin-btn siria-admin-btn-secondary">Tambah ANC</a>
                <form action="{{ route('logout') }}" method="POST" class="siria-admin-logout-form">
                    @csrf
                    <button type="submit" class="siria-admin-btn siria-admin-btn-secondary">Keluar</button>
                </form>
            </div>
            <div class="siria-admin-note">
                Jika halaman admin sebelumnya terlihat seperti teks polos, tampilan ini sengaja dibuat mandiri agar tetap rapi dan mudah dipakai tanpa mengubah modul admin lainnya.
            </div>
        </section>
    </div>
</x-filament-panels::page>
