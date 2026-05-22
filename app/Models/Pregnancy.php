<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;

class Pregnancy extends Model
{
    use HasFactory, UsesUuidPrimaryKey;
    protected $table = 'kehamilan';

    protected $fillable = [
        'patient_id',
        'bidan_id',
        'gravida',
        'para',
        'abortus',
        'hpht',
        'hpl',
        'riwayat_obstetri',
        'riwayat_penyakit_dahulu',
        'riwayat_penyakit_keluarga',
        'riwayat_alergi',
        'status_kehamilan',
        'catatan_kehamilan',
    ];

    protected function casts(): array
    {
        return [
            'hpht' => 'date',
            'hpl' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidan_id');
    }

    public function antenatalVisits(): HasMany
    {
        return $this->hasMany(AntenatalVisit::class);
    }

    public function skriningAwal(): HasOne
    {
        return $this->hasOne(SkriningKehamilan::class, 'id', 'id');
    }

    protected function summaryLabel(): Attribute
    {
        return Attribute::get(function (): string {
            $status = ucfirst($this->status_kehamilan);
            $gpa = sprintf('G%sP%sA%s', $this->gravida, $this->para, $this->abortus);

            return trim($gpa.' - '.$status);
        });
    }

    protected function usiaKehamilan(): Attribute
    {
        return Attribute::get(function (): ?int {
            if (! $this->hpht) {
                return null;
            }

            $days = Carbon::parse($this->hpht)->diffInDays(now(), false);
            if ($days < 0) {
                return null;
            }

            return (int) floor($days / 7);
        });
    }
}
