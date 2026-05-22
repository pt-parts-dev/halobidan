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
                <h3 class="siria-schedule-title">Atur Jadwal Kunjungan</h3>
                <p class="siria-schedule-subtitle">Tentukan hari dan jam kunjungan sebelum menerima permintaan pasien.</p>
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
