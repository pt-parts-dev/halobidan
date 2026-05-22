<?php

namespace App\Http\Requests\Pregnancy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePregnancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'uuid', 'exists:pasien,id'],
            'gravida' => ['required', 'integer', 'min:1', 'max:20'],
            'para' => ['required', 'integer', 'min:0', 'max:20'],
            'abortus' => ['required', 'integer', 'min:0', 'max:20'],
            'hpht' => ['nullable', 'date'],
            'hpl' => ['nullable', 'date'],
            'riwayat_obstetri' => ['nullable', 'string'],
            'riwayat_penyakit_dahulu' => ['nullable', 'string'],
            'riwayat_penyakit_keluarga' => ['nullable', 'string'],
            'riwayat_alergi' => ['nullable', 'string'],
            'status_kehamilan' => ['required', Rule::in(['aktif', 'selesai', 'rujuk'])],
            'catatan_kehamilan' => ['nullable', 'string'],
        ];
    }
}
