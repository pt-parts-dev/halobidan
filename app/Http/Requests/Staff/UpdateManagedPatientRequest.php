<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManagedPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        $patient = $this->route('patient');

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits_between:16,18', Rule::unique('pasien', 'nik')->ignore($patient)],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:30'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'nama_suami' => ['nullable', 'string', 'max:255'],
            'no_hp_suami' => ['nullable', 'string', 'max:30'],
            'tempat_lahir_suami' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir_suami' => ['nullable', 'date', 'before:today'],
            'pendidikan_suami' => ['nullable', 'string', 'max:100'],
            'pekerjaan_suami' => ['nullable', 'string', 'max:100'],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
            'hpht' => ['required', 'date', 'before_or_equal:today'],
            'gravida' => ['required', 'integer', 'min:1', 'max:20'],
            'para' => ['required', 'integer', 'min:0', 'max:20'],
            'abortus' => ['required', 'integer', 'min:0', 'max:20'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'riwayat_obstetri' => ['nullable', 'string'],
            'riwayat_penyakit_dahulu' => ['nullable', 'string'],
        ];
    }
}
