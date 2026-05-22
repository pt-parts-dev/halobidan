@php
    $isEdit = $patient->exists;
    $activePregnancy = $pregnancy->exists ? $pregnancy : null;
@endphp

<style>
    .siria-patient-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 3.25rem;
        border-radius: 1.25rem;
        padding: 0.75rem 1.6rem;
        font-size: 0.95rem;
        font-weight: 800;
        text-decoration: none;
        border: 1px solid #dbe1ea;
        background: #fff;
        color: #0f172a;
        box-shadow: none;
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, color 0.18s ease, transform 0.18s ease;
    }

    .siria-patient-action-btn:hover {
        transform: translateY(-1px);
    }

    .siria-patient-action-active {
        border-color: #ff1493;
        background: #ff1493;
        color: #fff;
        box-shadow: 0 14px 28px rgba(255, 20, 147, 0.22);
    }
</style>

<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.5fr)_minmax(320px,0.9fr)]">
        <section class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Identitas Ibu Hamil</h2>
            <div class="mt-5" style="display:grid; gap:16px;">
                <div style="display:grid; gap:12px; align-items:start; grid-template-columns:repeat(2, minmax(0, 1fr));">
                    <div style="border:1px solid #e2e8f0; border-radius:20px; background:#f8fafc; padding:20px;">
                        <h3 style="margin:0; font-size:1.125rem; font-weight:700; color:#0f172a;">Data Istri</h3>
                        <div style="margin-top:16px; display:grid; gap:16px;">
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Nama Ibu
                                <input name="nama_lengkap" value="{{ old('nama_lengkap', $patient->nama_lengkap) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                No. Rekam Medis
                                <input value="{{ $patient->no_rekam_medis ?: 'Dibuat otomatis setelah data disimpan' }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#f1f5f9; padding:12px 16px; font-size:14px; color:#64748b;" disabled>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                NIK
                                <input name="nik" value="{{ old('nik', $patient->nik) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Golongan Darah
                                <select name="golongan_darah" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                                    <option value="">Pilih golongan darah</option>
                                    @foreach (['A', 'B', 'AB', 'O'] as $gol)
                                        <option value="{{ $gol }}" @selected(old('golongan_darah', $patient->golongan_darah) === $gol)>{{ $gol }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Tempat Lahir
                                <input name="tempat_lahir" value="{{ old('tempat_lahir', $patient->tempat_lahir) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Tanggal Lahir
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($patient->tanggal_lahir)->format('Y-m-d')) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Pendidikan Ibu Hamil
                                <input name="pendidikan" value="{{ old('pendidikan', $patient->pendidikan) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Pekerjaan Ibu Hamil
                                <input name="pekerjaan" value="{{ old('pekerjaan', $patient->pekerjaan) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Alamat
                                <textarea name="alamat" rows="3" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>{{ old('alamat', $patient->alamat) }}</textarea>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Nomor HP
                                <input name="no_hp" value="{{ old('no_hp', $patient->no_hp) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                            </label>
                        </div>
                    </div>

                    <div style="border:1px solid #e2e8f0; border-radius:20px; background:#f8fafc; padding:20px;">
                        <h3 style="margin:0; font-size:1.125rem; font-weight:700; color:#0f172a;">Data Suami</h3>
                        <div style="margin-top:16px; display:grid; gap:16px;">
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Nama Suami
                                <input name="nama_suami" value="{{ old('nama_suami', $patient->nama_suami) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                NIK Suami
                                <input value="-" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#f1f5f9; padding:12px 16px; font-size:14px; color:#94a3b8;" disabled>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Golongan Darah Suami
                                <input value="-" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#f1f5f9; padding:12px 16px; font-size:14px; color:#94a3b8;" disabled>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Tempat Lahir Suami
                                <input name="tempat_lahir_suami" value="{{ old('tempat_lahir_suami', $patient->tempat_lahir_suami) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Tanggal Lahir Suami
                                <input type="date" name="tanggal_lahir_suami" value="{{ old('tanggal_lahir_suami', optional($patient->tanggal_lahir_suami)->format('Y-m-d')) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Pendidikan Suami
                                <input name="pendidikan_suami" value="{{ old('pendidikan_suami', $patient->pendidikan_suami) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Pekerjaan Suami
                                <input name="pekerjaan_suami" value="{{ old('pekerjaan_suami', $patient->pekerjaan_suami) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Alamat Suami
                                <input value="Sama dengan alamat istri" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#f1f5f9; padding:12px 16px; font-size:14px; color:#64748b;" disabled>
                            </label>
                            <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                                Nomor HP Suami
                                <input name="no_hp_suami" value="{{ old('no_hp_suami', $patient->no_hp_suami) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">
                            </label>
                        </div>
                    </div>
                </div>

                <div style="display:grid; gap:12px; align-items:end; grid-template-columns:minmax(220px, 320px) minmax(0, 1fr);">
                    <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                        Status Pasien
                        <select name="status" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                            <option value="aktif" @selected(old('status', $patient->status ?: 'aktif') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(old('status', $patient->status) === 'nonaktif')>Nonaktif</option>
                        </select>
                    </label>
                </div>
            </div>
        </section>

        <section class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Data Kehamilan Aktif</h2>
            <div class="mt-5" style="display:grid; gap:16px;">
                <label style="display:block; max-width:320px; font-size:14px; font-weight:600; color:#334155;">
                    HPHT
                    <input type="date" name="hpht" value="{{ old('hpht', optional($activePregnancy?->hpht)->format('Y-m-d')) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" required>
                </label>
                <div style="display:grid; gap:12px; grid-template-columns:repeat(3, minmax(0, 1fr));">
                    <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                        Gravida
                        <input type="number" name="gravida" value="{{ old('gravida', $activePregnancy?->gravida ?: 1) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" min="1" required>
                    </label>
                    <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                        Para
                        <input type="number" name="para" value="{{ old('para', $activePregnancy?->para ?: 0) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" min="0" required>
                    </label>
                    <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                        Abortus
                        <input type="number" name="abortus" value="{{ old('abortus', $activePregnancy?->abortus ?: 0) }}" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;" min="0" required>
                    </label>
                </div>
                <div style="display:grid; gap:12px; grid-template-columns:repeat(2, minmax(0, 1fr));">
                    <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                        Riwayat Obstetri
                        <textarea name="riwayat_obstetri" rows="4" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">{{ old('riwayat_obstetri', $activePregnancy?->riwayat_obstetri) }}</textarea>
                    </label>
                    <label style="display:block; font-size:14px; font-weight:600; color:#334155;">
                        Riwayat Penyakit
                        <textarea name="riwayat_penyakit_dahulu" rows="4" style="display:block; width:100%; margin-top:8px; border:1px solid #cbd5e1; border-radius:14px; background:#fff; padding:12px 16px; font-size:14px;">{{ old('riwayat_penyakit_dahulu', $activePregnancy?->riwayat_penyakit_dahulu) }}</textarea>
                    </label>
                </div>

                <div style="border:1px solid #e2e8f0; border-radius:18px; background:#f8fafc; padding:16px;">
                    <p><span class="font-semibold text-slate-900">HTP Otomatis:</span> {{ $derived['hpl'] }}</p>
                    <p class="mt-2"><span class="font-semibold text-slate-900">Usia Kehamilan:</span> {{ $derived['usia_kehamilan'] !== null ? $derived['usia_kehamilan'].' minggu' : '-' }}</p>
                    @if ($isEdit)
                        <p class="mt-2"><span class="font-semibold text-slate-900">Umur Ibu:</span> {{ $patient->umur ?: optional($patient->tanggal_lahir)->age }} tahun</p>
                    @endif
                </div>

                <div style="display:flex; flex-wrap:wrap; gap:12px;">
                    <button type="submit" class="siria-patient-action-btn siria-patient-action-active" data-patient-action-button>Simpan Data</button>
                    <a href="{{ $cancelRoute }}" class="siria-patient-action-btn" data-patient-action-button>Batal</a>
                </div>
            </div>
        </section>
    </div>
</form>

<script>
    document.querySelectorAll('[data-patient-action-button]').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('[data-patient-action-button]').forEach(function (item) {
                item.classList.remove('siria-patient-action-active');
            });

            button.classList.add('siria-patient-action-active');
        });
    });
</script>
