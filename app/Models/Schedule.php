<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class Schedule extends Model
{
    use HasFactory, UsesUuidPrimaryKey;
    protected $table = 'jadwal';

    protected $fillable = [
        'patient_id',
        'layanan_id',
        'bidan_id',
        'antenatal_visit_id',
        'tanggal_kunjungan',
        'jam_kunjungan',
        'keterangan',
        'status',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'jam_kunjungan' => 'string',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function getTable()
    {
        $preferredTable = 'jadwal_kunjungan';
        $fallbackTable = 'jadwal';

        try {
            return Schema::hasTable($preferredTable) ? $preferredTable : $fallbackTable;
        } catch (\Throwable $exception) {
            return $fallbackTable;
        }
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidan_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(MidwifeServiceRegistration::class, 'layanan_id');
    }

    public function antenatalVisit(): BelongsTo
    {
        return $this->belongsTo(AntenatalVisit::class);
    }
}
