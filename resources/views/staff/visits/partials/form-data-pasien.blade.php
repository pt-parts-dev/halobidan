        <div class="cb-detail-modal" id="patientDetailModal" aria-hidden="true">
            <div class="cb-detail-dialog" role="dialog" aria-modal="true" aria-label="Data pasien lengkap">
                <div class="cb-detail-body">
                    <button type="button" class="cb-detail-close" data-patient-detail-close aria-label="Tutup detail">&times;</button>
                    <div class="cb-detail-head">
                        <div class="cb-detail-photo-wrap">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Foto pasien" id="patientDetailPhoto" class="cb-detail-photo">
                        </div>
                        <div class="cb-detail-head-text">
                            <h4 class="cb-detail-name" id="patientDetailName">-</h4>
                            <p class="cb-detail-address" id="patientDetailAddress">-</p>
                        </div>
                    </div>
                    <div class="cb-detail-meta">
                        <div class="cb-detail-stat">
                            <strong id="patientDetailAgeMini">-</strong>
                            <span>Umur</span>
                        </div>
                        <div class="cb-detail-stat">
                            <strong id="patientDetailJobMini">-</strong>
                            <span>Pekerjaan</span>
                        </div>
                        <div class="cb-detail-stat">
                            <strong id="patientDetailMaritalMini">-</strong>
                            <span>Status</span>
                        </div>
                    </div>
                    <div class="cb-detail-scroll">
                        <div class="cb-detail-info">
                            <div class="cb-detail-item">
                                <strong>NIK</strong>
                                <span id="patientDetailNik">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Nomor KK</strong>
                                <span id="patientDetailKk">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Golongan Darah</strong>
                                <span id="patientDetailBlood">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Tempat Lahir</strong>
                                <span id="patientDetailBirthPlace">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Tanggal Lahir</strong>
                                <span id="patientDetailBirthDate">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Umur</strong>
                                <span id="patientDetailAgeInline">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Pendidikan</strong>
                                <span id="patientDetailEducation">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Pekerjaan</strong>
                                <span id="patientDetailJobInline">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Status Pernikahan</strong>
                                <span id="patientDetailMarital">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Alamat</strong>
                                <span id="patientDetailAddressInline">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Nama Suami</strong>
                                <span id="patientDetailSpouseName">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Phone Number Suami</strong>
                                <span id="patientDetailSpousePhone">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Tempat Lahir Suami</strong>
                                <span id="patientDetailSpouseBirthPlace">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Tanggal Lahir Suami</strong>
                                <span id="patientDetailSpouseBirthDate">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Pendidikan Suami</strong>
                                <span id="patientDetailSpouseEducation">-</span>
                            </div>
                            <div class="cb-detail-item">
                                <strong>Pekerjaan Suami</strong>
                                <span id="patientDetailSpouseJob">-</span>
                            </div>
                        </div>
                        <div class="cb-detail-foot">
                            <a href="#" target="_blank" rel="noopener" id="patientDetailContact" class="cb-detail-btn cb-detail-btn-contact"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i>Hubungi</a>
                            <button type="button" class="cb-detail-btn cb-detail-btn-primary" data-patient-detail-close>Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

