<?php

namespace App\Http\Requests\AntenatalVisit;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAntenatalVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'layanan_id' => ['nullable', 'uuid', 'exists:layanan,id'],
            'patient_id' => ['required', 'uuid', 'exists:pasien,id'],
            'pregnancy_id' => ['required', 'uuid', 'exists:kehamilan,id'],
            'bidan_id' => ['required', 'uuid', 'exists:public.bidan,id'],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'kunjungan_ke' => ['required', 'integer', 'min:1', 'max:20'],
            'jenis_kunjungan' => ['nullable', 'string', 'max:100'],
            'keluhan_utama' => ['nullable', 'string'],
            'riwayat_kehamilan_sekarang' => ['nullable', 'string'],
            'keluhan_lain' => ['nullable', 'string'],
            'gerakan_janin_dirasakan' => ['nullable', 'boolean'],
            'kepatuhan_tablet_fe' => ['nullable', 'string', 'max:100'],
            'pola_makan' => ['nullable', 'string', 'max:100'],
            'pola_istirahat' => ['nullable', 'string', 'max:100'],
            'tanda_bahaya' => ['nullable', 'string'],
            'subjektif_lainnya' => ['nullable', 'string'],
            'tekanan_darah' => ['nullable', 'string', 'max:20'],
            'tekanan_darah_sistolik' => ['nullable', 'integer', 'min:60', 'max:260'],
            'tekanan_darah_diastolik' => ['nullable', 'integer', 'min:40', 'max:160'],
            'nadi' => ['nullable', 'integer', 'min:30', 'max:220'],
            'suhu' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'respirasi' => ['nullable', 'integer', 'min:5', 'max:60'],
            'berat_badan' => ['nullable', 'numeric', 'min:20', 'max:300'],
            'tinggi_badan' => ['nullable', 'numeric', 'min:50', 'max:250'],
            'lila' => ['nullable', 'numeric', 'min:10', 'max:70'],
            'status_gizi' => ['nullable', 'string', 'max:100'],
            'edema' => ['nullable', 'boolean'],
            'anemia_klinis' => ['nullable', 'boolean'],
            'kondisi_umum' => ['nullable', 'string', 'max:100'],
            'kesadaran' => ['nullable', 'string', 'max:100'],
            'tinggi_fundus' => ['nullable', 'numeric', 'min:0', 'max:60'],
            'letak_janin' => ['nullable', 'string', 'max:100'],
            'presentasi' => ['nullable', 'string', 'max:100'],
            'djj' => ['nullable', 'integer', 'min:0', 'max:250'],
            'gerakan_janin' => ['nullable', 'string', 'max:100'],
            'tafsiran_berat_janin' => ['nullable', 'numeric', 'min:0', 'max:7000'],
            'jumlah_janin' => ['nullable', 'integer', 'min:1', 'max:5'],
            'catatan_kebidanan' => ['nullable', 'string'],
            'usg' => ['nullable', 'string'],
            'hemoglobin' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
            'protein_urin' => ['nullable', 'string', 'max:100'],
            'gula_darah' => ['nullable', 'string', 'max:100'],
            'ppia' => ['nullable', 'string'],
            'ppia_konseling_hiv' => ['nullable', 'boolean'],
            'ppia_tes_hiv' => ['nullable', 'boolean'],
            'ppia_hasil_hiv' => ['nullable', Rule::in(array_keys(config('anc.ppia_hasil_hiv_options', [])))],
            'ppia_tanggal_tes' => ['nullable', 'date', 'before_or_equal:today'],
            'ppia_tindak_lanjut' => ['nullable', 'string'],
            'tata_laksana_kasus' => ['nullable', 'string'],
            'gula_urin' => ['nullable', 'string', 'max:100'],
            'hasil_lab_lain' => ['nullable', 'string'],
            'tablet_fe' => ['nullable', 'string', 'max:100'],
            'vitamin_suplemen' => ['nullable', 'string', 'max:100'],
            'diagnosis' => ['nullable', 'string'],
            'masalah' => ['nullable', 'string'],
            'kebutuhan' => ['nullable', 'string'],
            'assessment_otomatis' => ['nullable', 'string'],
            'faktor_risiko_ringkas' => ['nullable', 'string'],
            'total_skor_risiko' => ['nullable', 'integer', 'min:0'],
            'kategori_risiko' => ['nullable', Rule::in(['rendah', 'sedang', 'tinggi', 'tidak_terdeteksi'])],
            'tindakan' => ['nullable', 'string'],
            'terapi' => ['nullable', 'string'],
            'konseling' => ['nullable', 'string'],
            'edukasi_diberikan' => ['nullable', 'string'],
            'rencana_tindak_lanjut' => ['nullable', 'string'],
            'jadwal_kunjungan_berikutnya' => ['nullable', 'date', 'after_or_equal:tanggal_kunjungan'],
            'rujukan' => ['nullable', 'string'],
            'pesan_untuk_ibu' => ['nullable', 'string'],
            'catatan_tambahan' => ['nullable', 'string'],
            'soap_subjective' => ['nullable', 'string'],
            'soap_objective' => ['nullable', 'string'],
            'soap_assessment' => ['nullable', 'string'],
            'soap_plan' => ['nullable', 'string'],
        ];
    }
}
