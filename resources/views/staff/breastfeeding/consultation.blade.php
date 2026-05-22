<x-layouts.staff
    title="Analitik Penelitian"
    heading="Analitik Penelitian"
    description="Lembar bantu analitik untuk memilih data pasien, mencatat fokus penelitian, dan menyusun ringkasan tindak lanjut ASI."
    :show-topbar="false"
>
    @include('staff.breastfeeding._styles')

    <div class="siria-asi-page">
        <section class="siria-asi-intro">
            <div class="siria-asi-eyebrow">Analitik</div>
            <h2 class="siria-asi-title">Analitik Penelitian</h2>
            <p class="siria-asi-subtitle">
                Pilih data pasien, catat fokus analisis, lalu susun ringkasan penelitian yang bisa dipakai sebagai pegangan edukasi atau tindak lanjut.
            </p>
        </section>

        <section class="siria-asi-panel">
            <form action="{{ route('staff.breastfeeding.consultation') }}" method="GET" class="siria-asi-form-grid is-filter">
                <label class="siria-asi-field">
                    <span class="siria-asi-label">Cari Pasien</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="siria-asi-input" placeholder="Nama, NIK, atau nomor HP">
                </label>
                <div class="siria-asi-actions">
                    <button type="submit" class="siria-asi-btn">Cari</button>
                    <a href="{{ route('staff.breastfeeding.consultation') }}" class="siria-asi-btn siria-asi-btn-secondary">Reset</a>
                </div>
            </form>
        </section>

        <section class="siria-asi-tool-grid">
            <div class="siria-asi-page">
                <div class="siria-asi-section-head">
                    <div>
                        <h3 class="siria-asi-section-title">Data Pasien Aktif</h3>
                        <p class="siria-asi-section-caption">Klik gunakan data untuk mengisi lembar analitik di kanan.</p>
                    </div>
                </div>

                <div class="siria-asi-patient-list">
                    @forelse ($patients as $patient)
                        @php
                            $pregnancy = $patient->activePregnancy;
                            $risk = $patient->latestVisit?->kategori_risiko ? str($patient->latestVisit->kategori_risiko)->replace('_', ' ')->title() : 'Risiko belum tersedia';
                            $patientMeta = 'NIK '.($patient->nik ?: '-').' - '.($patient->no_hp ?: 'Nomor HP belum diisi');
                            $pregnancyMeta = 'HPL '.($pregnancy?->hpl?->translatedFormat('d M Y') ?? 'belum tersedia').' - '.$risk;
                        @endphp
                        <article class="siria-asi-patient-card">
                            <div>
                                <div class="siria-asi-patient-name">{{ $patient->nama_lengkap }}</div>
                                <div class="siria-asi-muted">{{ $patientMeta }}</div>
                                <div class="siria-asi-muted">{{ $pregnancyMeta }}</div>
                            </div>
                            <div class="siria-asi-actions">
                                <button
                                    type="button"
                                    class="siria-asi-btn"
                                    data-consultation-use-patient
                                    data-patient-id="{{ $patient->id }}"
                                    data-patient-name="{{ $patient->nama_lengkap }}"
                                    data-patient-phone="{{ $patient->no_hp ?: 'Nomor HP belum diisi' }}"
                                    data-patient-summary="{{ $pregnancyMeta }}"
                                >Gunakan Data</button>
                                <a href="{{ route('staff.patients.show', $patient) }}" class="siria-asi-btn siria-asi-btn-secondary">Detail</a>
                            </div>
                        </article>
                    @empty
                        <div class="siria-asi-panel">
                            <div class="siria-asi-card-title">Pasien tidak ditemukan.</div>
                            <p class="siria-asi-card-text">Coba gunakan kata kunci lain atau reset pencarian.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="siria-asi-page">
                <section class="siria-asi-panel">
                    <div class="siria-asi-section-head">
                        <div>
                            <h3 class="siria-asi-section-title">Lembar Analitik</h3>
                            <p class="siria-asi-section-caption">Data ini diproses di browser untuk membantu menyusun ringkasan, belum disimpan ke database.</p>
                        </div>
                    </div>

                    <div class="siria-asi-form-grid" style="margin-top:.85rem;">
                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Pasien</span>
                            <select class="siria-asi-select" data-consultation-patient>
                                <option value="" data-phone="-" data-summary="-">Pilih pasien</option>
                                @foreach ($patientOptions as $patient)
                                    @php
                                        $pregnancy = $patient->activePregnancy;
                                        $summary = 'HPL '.($pregnancy?->hpl?->translatedFormat('d M Y') ?? 'belum tersedia');
                                    @endphp
                                    <option value="{{ $patient->id }}" data-phone="{{ $patient->no_hp ?: 'Nomor HP belum diisi' }}" data-summary="{{ $summary }}">{{ $patient->nama_lengkap }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Fokus Analisis</span>
                            <select class="siria-asi-select" data-consultation-type>
                                <option>Persiapan menyusui</option>
                                <option>Perlekatan dan posisi</option>
                                <option>Produksi ASI</option>
                                <option>Masalah payudara atau puting</option>
                                <option>Dukungan keluarga dan pekerjaan</option>
                                <option>Lainnya</option>
                            </select>
                        </label>

                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Pertanyaan Penelitian / Tujuan</span>
                            <textarea class="siria-asi-textarea" data-consultation-issue placeholder="Contoh: Memetakan ibu yang perlu pendampingan produksi ASI."></textarea>
                        </label>

                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Catatan Analisis / Rencana Tindak Lanjut</span>
                            <textarea class="siria-asi-textarea" data-consultation-plan placeholder="Contoh: Kelompokkan pasien berdasarkan HPL, risiko, dan kebutuhan edukasi ASI."></textarea>
                        </label>
                    </div>
                </section>

                <section class="siria-asi-panel">
                    <div class="siria-asi-section-head">
                        <div>
                            <h3 class="siria-asi-section-title">Ringkasan</h3>
                            <p class="siria-asi-section-caption">Ringkasan akan berubah mengikuti isian konsultasi.</p>
                        </div>
                    </div>
                    <textarea class="siria-asi-textarea" data-consultation-preview readonly style="margin-top:.85rem;"></textarea>
                    <div class="siria-asi-actions" style="margin-top:.75rem;">
                        <button type="button" class="siria-asi-btn" data-consultation-copy>Salin Ringkasan</button>
                        <span class="siria-asi-muted" data-consultation-copy-status></span>
                    </div>
                </section>
            </div>
        </section>

        <div class="siria-asi-section-head">
            <div>
                <h3 class="siria-asi-section-title">Template Analisis</h3>
                <p class="siria-asi-section-caption">Gunakan template sebagai titik awal, lalu sesuaikan dengan kebutuhan data dan tujuan penelitian.</p>
            </div>
        </div>

        <section class="siria-asi-grid">
            @foreach ($templates as $template)
                <article class="siria-asi-card">
                    <h4 class="siria-asi-card-title">{{ $template['title'] }}</h4>
                    <p class="siria-asi-card-text">{{ $template['issue'] }}</p>
                    <div class="siria-asi-actions" style="margin-top:.75rem;">
                        <button
                            type="button"
                            class="siria-asi-btn siria-asi-btn-secondary"
                            data-consultation-template
                            data-template-issue="{{ $template['issue'] }}"
                            data-template-plan="{{ $template['plan'] }}"
                        >Gunakan Template</button>
                    </div>
                </article>
            @endforeach
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var patientSelect = document.querySelector('[data-consultation-patient]');
            var typeInput = document.querySelector('[data-consultation-type]');
            var issueInput = document.querySelector('[data-consultation-issue]');
            var planInput = document.querySelector('[data-consultation-plan]');
            var preview = document.querySelector('[data-consultation-preview]');
            var copyButton = document.querySelector('[data-consultation-copy]');
            var copyStatus = document.querySelector('[data-consultation-copy-status]');
            var patientButtons = Array.from(document.querySelectorAll('[data-consultation-use-patient]'));
            var templateButtons = Array.from(document.querySelectorAll('[data-consultation-template]'));

            var selectedOption = function () {
                return patientSelect.options[patientSelect.selectedIndex];
            };

            var updatePreview = function () {
                var option = selectedOption();
                var patientName = option && option.value ? option.textContent : 'Belum memilih pasien';
                var phone = option ? option.dataset.phone : '-';
                var summary = option ? option.dataset.summary : '-';
                var lines = [
                    'Ringkasan Analitik Penelitian',
                    'Pasien: ' + patientName,
                    'Kontak: ' + (phone || '-'),
                    'Kehamilan: ' + (summary || '-'),
                    'Fokus: ' + (typeInput.value || '-'),
                    'Pertanyaan/Tujuan: ' + (issueInput.value.trim() || '-'),
                    'Analisis/Tindak Lanjut: ' + (planInput.value.trim() || '-'),
                ];

                preview.value = lines.join('\n');
            };

            patientButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    patientSelect.value = button.dataset.patientId;
                    updatePreview();
                    patientSelect.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });

            templateButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    issueInput.value = button.dataset.templateIssue || '';
                    planInput.value = button.dataset.templatePlan || '';
                    updatePreview();
                    issueInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });

            [patientSelect, typeInput, issueInput, planInput].forEach(function (input) {
                input.addEventListener('input', updatePreview);
                input.addEventListener('change', updatePreview);
            });

            if (copyButton) {
                copyButton.addEventListener('click', function () {
                    preview.select();

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(preview.value).then(function () {
                            copyStatus.textContent = 'Ringkasan disalin.';
                        });
                        return;
                    }

                    document.execCommand('copy');
                    copyStatus.textContent = 'Ringkasan disalin.';
                });
            }

            updatePreview();
        });
    </script>
</x-layouts.staff>
