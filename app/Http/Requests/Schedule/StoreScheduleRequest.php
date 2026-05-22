<?php

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'uuid', 'exists:pasien,id'],
            'bidan_id' => ['required', 'uuid', 'exists:public.bidan,id'],
            'antenatal_visit_id' => ['nullable', 'uuid', 'exists:anc,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'jam_kunjungan' => ['nullable', 'date_format:H:i'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['menunggu', 'hadir', 'tidak_hadir', 'selesai', 'dibatalkan'])],
        ];
    }
}
