<?php

namespace App\Http\Requests\Patient;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        $patient = $this->route('record') ?? $this->route('patient');

        return [
            'user_id' => ['nullable', 'uuid', 'exists:public.bidan,id'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits_between:16,18', Rule::unique('pasien', 'nik')->ignore($patient)],
            'nomor_kk' => ['nullable', 'digits_between:16,18'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'umur' => ['nullable', 'integer', 'min:10', 'max:70'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'nama_suami' => ['nullable', 'string', 'max:255'],
            'no_hp_suami' => ['nullable', 'string', 'max:30'],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'status_pernikahan' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}
