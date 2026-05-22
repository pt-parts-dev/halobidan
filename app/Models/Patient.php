<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class Patient extends Authenticatable
{
    use HasFactory, Notifiable, UsesUuidPrimaryKey;
    protected $table = 'pasien';

    protected $hidden = [
        'remember_token',
    ];

    protected $fillable = [
        'user_id',
        'google_sub',
        'google_email',
        'foto_profil',
        'foto_profil_data',
        'email_verified_at',
        'remember_token',
        'no_rekam_medis',
        'nama_lengkap',
        'nik',
        'nomor_kk',
        'tempat_lahir',
        'tanggal_lahir',
        'umur',
        'alamat',
        'no_hp',
        'nama_suami',
        'no_hp_suami',
        'tempat_lahir_suami',
        'tanggal_lahir_suami',
        'golongan_darah',
        'pekerjaan',
        'pendidikan',
        'pekerjaan_suami',
        'pendidikan_suami',
        'status_pernikahan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_lahir_suami' => 'date',
            'email_verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Patient $patient): void {
            if (blank($patient->no_rekam_medis)) {
                $patient->forceFill([
                    'no_rekam_medis' => self::makeMedicalRecordNumber($patient->id, $patient->created_at),
                ])->saveQuietly();
            }
        });
    }

    public static function makeMedicalRecordNumber(string $id, mixed $createdAt = null): string
    {
        $date = $createdAt ? Carbon::parse($createdAt) : now();

        return 'RM-'.$date->format('Ymd').'-'.strtoupper(substr(str_replace('-', '', $id), 0, 8));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pregnancies(): HasMany
    {
        return $this->hasMany(Pregnancy::class);
    }

    public function antenatalVisits(): HasMany
    {
        return $this->hasMany(AntenatalVisit::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function serviceRegistrations(): HasMany
    {
        return $this->hasMany(MidwifeServiceRegistration::class);
    }

    public function skriningKehamilan(): HasMany
    {
        return $this->hasMany(SkriningKehamilan::class);
    }

    public function latestSkriningKehamilan(): HasOne
    {
        return $this->hasOne(SkriningKehamilan::class)->latest('created_at');
    }

    public function activePregnancy(): HasOne
    {
        return $this->hasOne(Pregnancy::class)->where('status_kehamilan', 'aktif');
    }

    public function latestVisit(): HasOne
    {
        return $this->hasOne(AntenatalVisit::class)->latest('tanggal_kunjungan');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    protected function displayIdentity(): Attribute
    {
        return Attribute::get(function (): string {
            $identity = $this->nik ?: $this->no_rekam_medis ?: 'Identitas belum lengkap';

            return $this->nama_lengkap.' - '.$identity;
        });
    }
}
