<x-layouts.staff
    title="Konsultasi"
    heading="Konsultasi"
    description="Bantu bidan menyiapkan konseling ASI, mencatat keluhan, dan membuat ringkasan tindak lanjut untuk pasien."
    :show-topbar="false"
>
    @include('staff.breastfeeding._styles')

    <div class="siria-asi-page">
        <section class="siria-asi-intro">
            <div class="siria-asi-eyebrow">Laktasi</div>
            <h2 class="siria-asi-title">Konsultasi</h2>
            <p class="siria-asi-subtitle">
                Pilih pasien, tentukan topik konseling, lalu susun ringkasan praktis untuk edukasi dan tindak lanjut menyusui.
            </p>
        </section>

        <section class="siria-asi-panel">
            <form action="{{ route('staff.breastfeeding.counseling') }}" method="GET" class="siria-asi-form-grid is-filter">
                <label class="siria-asi-field">
                    <span class="siria-asi-label">Cari Pasien</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="siria-asi-input" placeholder="Nama, NIK, atau nomor HP">
                </label>
                <div class="siria-asi-actions">
                    <button type="submit" class="siria-asi-btn">Cari</button>
                    <a href="{{ route('staff.breastfeeding.counseling') }}" class="siria-asi-btn siria-asi-btn-secondary">Reset</a>
                </div>
            </form>
        </section>

        <section class="siria-asi-tool-grid">
            <div class="siria-asi-page">
                <div class="siria-asi-section-head">
                    <div>
                        <h3 class="siria-asi-section-title">Pasien Konsultasi</h3>
                        <p class="siria-asi-section-caption">Klik gunakan data untuk mengisi lembar konsultasi.</p>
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
                                    data-counseling-use-patient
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
                            <h3 class="siria-asi-section-title">Lembar Konsultasi</h3>
                            <p class="siria-asi-section-caption">Catatan ini diproses di browser dan belum disimpan ke database.</p>
                        </div>
                    </div>

                    <div class="siria-asi-form-grid" style="margin-top:.85rem;">
                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Pasien</span>
                            <select class="siria-asi-select" data-counseling-patient>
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
                            <span class="siria-asi-label">Topik Konsultasi</span>
                            <select class="siria-asi-select" data-counseling-topic>
                                @foreach ($topics as $topic)
                                    <option>{{ $topic }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Keluhan / Pertanyaan</span>
                            <textarea class="siria-asi-textarea" data-counseling-issue placeholder="Contoh: Ibu khawatir ASI belum cukup dan bayi sering menangis."></textarea>
                        </label>

                        <label class="siria-asi-field">
                            <span class="siria-asi-label">Saran / Tindak Lanjut</span>
                            <textarea class="siria-asi-textarea" data-counseling-plan placeholder="Contoh: Evaluasi perlekatan, tambah frekuensi menyusu, dan kontrol ulang 3 hari lagi."></textarea>
                        </label>
                    </div>
                </section>

                <section class="siria-asi-panel">
                    <div class="siria-asi-section-head">
                        <div>
                            <h3 class="siria-asi-section-title">Ringkasan Konsultasi</h3>
                            <p class="siria-asi-section-caption">Ringkasan berubah otomatis mengikuti isian di atas.</p>
                        </div>
                    </div>
                    <textarea class="siria-asi-textarea" data-counseling-preview readonly style="margin-top:.85rem;"></textarea>
                    <div class="siria-asi-actions" style="margin-top:.75rem;">
                        <button type="button" class="siria-asi-btn" data-counseling-copy>Salin Ringkasan</button>
                        <span class="siria-asi-muted" data-counseling-copy-status></span>
                    </div>
                </section>
            </div>
        </section>

        <div class="siria-asi-section-head">
            <div>
                <h3 class="siria-asi-section-title">Template Konsultasi</h3>
                <p class="siria-asi-section-caption">Gunakan template sebagai awal catatan, lalu sesuaikan dengan kondisi pasien.</p>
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
                            data-counseling-template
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
            var patientSelect = document.querySelector('[data-counseling-patient]');
            var topicInput = document.querySelector('[data-counseling-topic]');
            var issueInput = document.querySelector('[data-counseling-issue]');
            var planInput = document.querySelector('[data-counseling-plan]');
            var preview = document.querySelector('[data-counseling-preview]');
            var copyButton = document.querySelector('[data-counseling-copy]');
            var copyStatus = document.querySelector('[data-counseling-copy-status]');
            var patientButtons = Array.from(document.querySelectorAll('[data-counseling-use-patient]'));
            var templateButtons = Array.from(document.querySelectorAll('[data-counseling-template]'));

            var selectedOption = function () {
                return patientSelect.options[patientSelect.selectedIndex];
            };

            var updatePreview = function () {
                var option = selectedOption();
                var patientName = option && option.value ? option.textContent : 'Belum memilih pasien';
                var phone = option ? option.dataset.phone : '-';
                var summary = option ? option.dataset.summary : '-';
                var lines = [
                    'Ringkasan Konsultasi ASI',
                    'Pasien: ' + patientName,
                    'Kontak: ' + (phone || '-'),
                    'Kehamilan: ' + (summary || '-'),
                    'Topik: ' + (topicInput.value || '-'),
                    'Keluhan/Pertanyaan: ' + (issueInput.value.trim() || '-'),
                    'Saran/Tindak Lanjut: ' + (planInput.value.trim() || '-'),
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

            [patientSelect, topicInput, issueInput, planInput].forEach(function (input) {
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
