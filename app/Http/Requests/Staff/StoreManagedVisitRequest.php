<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreManagedVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        $checklistItemKeys = array_keys(config('anc.pelayanan_anc_items', []));
        $trimesterOptions = array_keys(config('anc.trimester_options', []));

        return [
            'layanan_id' => ['nullable', 'uuid', 'exists:layanan,id'],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'trimester' => ['required', 'integer', Rule::in($trimesterOptions)],
            'berat_badan' => ['nullable', 'numeric', 'min:20', 'max:300'],
            'tinggi_badan' => ['nullable', 'numeric', 'min:50', 'max:250'],
            'tekanan_darah' => ['nullable', 'string', 'max:20'],
            'tekanan_darah_sistolik' => ['required', 'integer', 'min:60', 'max:260'],
            'tekanan_darah_diastolik' => ['required', 'integer', 'min:40', 'max:160'],
            'lila' => ['required', 'numeric', 'min:10', 'max:70'],
            'tinggi_fundus' => ['nullable', 'numeric', 'min:0', 'max:60'],
            'djj' => ['nullable', 'integer', 'min:0', 'max:250'],
            'letak_janin' => ['nullable', 'string', 'max:100'],
            'keluhan_utama' => ['required', 'string'],
            'riwayat_penyakit_dahulu' => ['nullable', 'string'],
            'riwayat_obstetri' => ['nullable', 'string'],
            'catatan_kebidanan' => ['nullable', 'string'],
            'tablet_fe' => ['nullable', 'string', 'max:100'],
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
            'tindakan' => ['nullable', 'string'],
            'konseling' => ['nullable', 'string'],
            'edukasi_diberikan' => ['nullable', 'string'],
            'terapi' => ['nullable', 'string'],
            'rencana_tindak_lanjut' => ['nullable', 'string'],
            'jadwal_kunjungan_berikutnya' => ['nullable', 'date', 'after_or_equal:tanggal_kunjungan'],
            'rujukan' => ['nullable', 'string'],
            'catatan_tambahan' => ['nullable', 'string'],
            'pelayanan_trimester' => ['nullable', 'array'],
            'pelayanan_trimester.*' => ['array'],
            'pelayanan_trimester.*.*' => ['string', Rule::in($checklistItemKeys)],
            'hasil_pelayanan_trimester' => ['nullable', 'array'],
            'hasil_pelayanan_trimester.*' => ['array'],
            'hasil_pelayanan_trimester.*.*' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $submittedTrimesterKeys = array_keys((array) $this->input('pelayanan_trimester', []));
            $submittedResultTrimesterKeys = array_keys((array) $this->input('hasil_pelayanan_trimester', []));
            $validTrimesterKeys = array_keys(config('anc.trimester_checklist', []));
            $validItemKeys = array_keys(config('anc.pelayanan_anc_items', []));

            if (
                array_diff($submittedTrimesterKeys, $validTrimesterKeys) !== [] ||
                array_diff($submittedResultTrimesterKeys, $validTrimesterKeys) !== []
            ) {
                $validator->errors()->add('pelayanan_trimester', 'Pilihan trimester tidak sesuai.');
            }

            foreach ((array) $this->input('hasil_pelayanan_trimester', []) as $submittedResults) {
                if (array_diff(array_keys((array) $submittedResults), $validItemKeys) !== []) {
                    $validator->errors()->add('hasil_pelayanan_trimester', 'Pilihan layanan trimester tidak sesuai.');

                    return;
                }
            }
        });
    }
}
