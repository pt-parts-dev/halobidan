<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkriningKehamilan extends Model
{
    use HasFactory, UsesUuidPrimaryKey;

    protected $table = 'kehamilan';

    protected $fillable = [
        'patient_id',
        'bidan_id',
        'kehamilan_id',
        'hpht',
        'hpl',
        'kehamilan_direncanakan',
        'jarak_kehamilan_tahun',
        'gravida',
        'para',
        'abortus',
        'berat_badan',
        'tinggi_badan',
        'imt',
        'riwayat_obstetri',
        'riwayat_penyakit_ibu',
        'riwayat_penyakit_keluarga',
        'riwayat_operasi',
        'riwayat_alergi',
        'riwayat_sosial_kebiasaan',
        'faktor_risiko',
        'jumlah_faktor_risiko',
        'skor_risiko',
        'kategori_risiko',
        'kesimpulan_risiko',
        'screened_at',
    ];

    protected function casts(): array
    {
        return [
            'hpht' => 'date',
            'hpl' => 'date',
            'kehamilan_direncanakan' => 'boolean',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
            'imt' => 'decimal:2',
            'riwayat_obstetri' => 'array',
            'riwayat_penyakit_ibu' => 'array',
            'riwayat_penyakit_keluarga' => 'array',
            'riwayat_operasi' => 'array',
            'riwayat_alergi' => 'array',
            'riwayat_sosial_kebiasaan' => 'array',
            'faktor_risiko' => 'array',
            'screened_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class, 'kehamilan_id', 'id');
    }
}
