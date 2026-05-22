<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MidwifeServiceRegistration extends Model
{
    use HasFactory, UsesUuidPrimaryKey;
    protected $table = 'layanan';

    protected $fillable = [
        'patient_id',
        'pregnancy_id',
        'midwife_id',
        'service_code',
        'visit_type',
        'jenis_kunjungan',
        'complaint',
        'keluhan',
        'visit_date',
        'visit_day',
        'visit_time',
        'additional_note',
        'midwife_note',
        'symptoms',
        'status',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'visit_date' => 'date',
            'symptoms' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function midwife(): BelongsTo
    {
        return $this->belongsTo(User::class, 'midwife_id');
    }

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class, 'pregnancy_id');
    }
}
