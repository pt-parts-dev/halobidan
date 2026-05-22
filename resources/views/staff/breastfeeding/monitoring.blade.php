<x-layouts.staff
    title="Monitoring ASI"
    heading="Monitoring ASI"
    description="Pilih area monitoring, materi edukasi, atau kesiapan menyusui"
    :show-topbar="false"
>
    @include('staff.breastfeeding._styles')

    <style>
        .siria-asi-monitoring-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .siria-asi-monitoring-card {
            position: relative;
            display: grid;
            min-height: 15rem;
            overflow: hidden;
            border-radius: 1.35rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .95);
            color: inherit;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .siria-asi-monitoring-card:hover,
        .siria-asi-monitoring-card:focus-visible {
            transform: translateY(-4px);
            border-color: rgba(255, 20, 147, .35);
            box-shadow: 0 20px 44px rgba(15, 23, 42, .12);
            outline: none;
        }

        .siria-asi-monitoring-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 20, 147, .12), rgba(20, 184, 166, .1));
            opacity: .9;
            pointer-events: none;
        }

        .siria-asi-monitoring-card.is-readiness::before {
            background: linear-gradient(135deg, rgba(59, 130, 246, .12), rgba(255, 79, 139, .11));
        }

        .siria-asi-monitoring-card.is-material::before {
            background: linear-gradient(135deg, rgba(20, 184, 166, .14), rgba(255, 20, 147, .08));
        }

        .siria-asi-monitoring-card-body {
            position: relative;
            display: flex;
            min-height: 100%;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.15rem;
            padding: 1.25rem;
        }

        .siria-asi-monitoring-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.4rem;
            height: 3.4rem;
            border-radius: 1rem;
            background: #ff1493;
            color: #fff;
            font-size: 1.35rem;
            box-shadow: 0 14px 28px rgba(255, 20, 147, .22);
        }

        .siria-asi-monitoring-card.is-readiness .siria-asi-monitoring-icon {
            background: #2563eb;
            box-shadow: 0 14px 28px rgba(37, 99, 235, .18);
        }

        .siria-asi-monitoring-card.is-material .siria-asi-monitoring-icon {
            background: #0f766e;
            box-shadow: 0 14px 28px rgba(15, 118, 110, .18);
        }

        .siria-asi-monitoring-title {
            margin: 0;
            color: #0f172a;
            font-size: clamp(1.2rem, 1.6vw, 1.55rem);
            font-weight: 900;
            line-height: 1.16;
        }

        .siria-asi-monitoring-text {
            margin-top: .45rem;
            max-width: 34rem;
            color: #64748b;
            font-size: .9rem;
            line-height: 1.58;
        }

        .siria-asi-monitoring-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .8rem;
            color: #0f172a;
            font-size: .82rem;
            font-weight: 900;
        }

        .siria-asi-monitoring-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.35rem;
            height: 2.35rem;
            flex: 0 0 2.35rem;
            border-radius: 999px;
            background: #fff;
            color: #ff1493;
            border: 1px solid rgba(226, 232, 240, .95);
        }

        .siria-asi-monitoring-card.is-readiness .siria-asi-monitoring-arrow {
            color: #2563eb;
        }

        .siria-asi-monitoring-card.is-material .siria-asi-monitoring-arrow {
            color: #0f766e;
        }

        @media (max-width: 1080px) {
            .siria-asi-monitoring-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 780px) {
            .siria-asi-monitoring-grid {
                grid-template-columns: 1fr;
            }

            .siria-asi-monitoring-card {
                min-height: 13rem;
            }
        }
    </style>

    <div class="siria-asi-page">
        <section class="siria-asi-intro">
            <h2 class="siria-asi-title">Monitoring ASI</h2>
            <p class="siria-asi-subtitle">
                Pilih monitoring edukasi untuk melihat aktivitas belajar, materi edukasi untuk membuka topik ASI, atau monitoring kesiapan untuk memantau kesiapan ibu menjelang persalinan.
            </p>
        </section>

        <section class="siria-asi-monitoring-grid" aria-label="Pilihan monitoring ASI">
            <a href="{{ route('staff.breastfeeding.education') }}" class="siria-asi-monitoring-card">
                <div class="siria-asi-monitoring-card-body">
                    <div class="siria-asi-monitoring-icon" aria-hidden="true">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>

                    <div>
                        <h3 class="siria-asi-monitoring-title">Monitoring Edukasi ASI</h3>
                        <p class="siria-asi-monitoring-text">
                            Pantau topik edukasi, panduan cepat, dan materi ASI eksklusif yang diberikan kepada ibu hamil.
                        </p>
                    </div>

                    <div class="siria-asi-monitoring-footer">
                        <span>Buka monitoring edukasi</span>
                        <span class="siria-asi-monitoring-arrow" aria-hidden="true">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </a>

            <a href="{{ route('staff.breastfeeding.materials') }}" class="siria-asi-monitoring-card is-material">
                <div class="siria-asi-monitoring-card-body">
                    <div class="siria-asi-monitoring-icon" aria-hidden="true">
                        <i class="fa-solid fa-book-medical"></i>
                    </div>

                    <div>
                        <h3 class="siria-asi-monitoring-title">Materi Edukasi ASI</h3>
                        <p class="siria-asi-monitoring-text">
                            Buka kumpulan materi ASI eksklusif, IMD, perlekatan, tanda cukup ASI, nutrisi, dan dukungan keluarga.
                        </p>
                    </div>

                    <div class="siria-asi-monitoring-footer">
                        <span>Buka materi edukasi</span>
                        <span class="siria-asi-monitoring-arrow" aria-hidden="true">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </a>

            <a href="{{ route('staff.breastfeeding.readiness') }}" class="siria-asi-monitoring-card is-readiness">
                <div class="siria-asi-monitoring-card-body">
                    <div class="siria-asi-monitoring-icon" aria-hidden="true">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    <div>
                        <h3 class="siria-asi-monitoring-title">Monitoring Kesiapan Menyusui</h3>
                        <p class="siria-asi-monitoring-text">
                            Lihat status kesiapan ibu, indikator pendampingan, dan grafik perkembangan kesiapan menyusui.
                        </p>
                    </div>

                    <div class="siria-asi-monitoring-footer">
                        <span>Buka monitoring kesiapan</span>
                        <span class="siria-asi-monitoring-arrow" aria-hidden="true">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </a>
        </section>
    </div>
</x-layouts.staff>
