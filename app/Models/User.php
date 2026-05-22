<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;

class User extends Authenticatable implements FilamentUser, MustVerifyEmailContract
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, MustVerifyEmail, Notifiable, UsesUuidPrimaryKey;

    protected $table = 'public.bidan';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'no_hp',
        'kota_kabupaten',
        'no_str_bidan',
        'nipb',
        'foto_profil',
        'foto_profil_data',
        'password',
        'role',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isStaff();
    }

    public function patientProfile(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    public function antenatalVisits(): HasMany
    {
        return $this->hasMany(AntenatalVisit::class, 'bidan_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'bidan_id');
    }

    public function educationArticles(): HasMany
    {
        return $this->hasMany(EducationArticle::class, 'bidan_id');
    }

    public function internalNotifications(): HasMany
    {
        return $this->hasMany(InternalNotification::class);
    }

    public function serviceRegistrations(): HasMany
    {
        return $this->hasMany(MidwifeServiceRegistration::class, 'midwife_id');
    }

    public function scopeMidwives(Builder $query): Builder
    {
        return $query->where('role', 'bidan');
    }

    public function scopeStaff(Builder $query): Builder
    {
        return $query->whereIn('role', ['superadmin', 'admin', 'bidan']);
    }

    public function scopePatients(Builder $query): Builder
    {
        return $query->where('role', 'pasien');
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'bidan'], true);
    }

    public function roleLabel(): string
    {
        return Arr::get([
            'superadmin' => 'Superadmin',
            'admin' => 'Administrator',
            'bidan' => 'Bidan',
            'pasien' => 'Pasien',
        ], $this->role, ucfirst((string) $this->role));
    }
}
