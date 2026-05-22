<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $renameMap = [
        'users' => 'pengguna',
        'patients' => 'pasien',
        'pregnancies' => 'kehamilan',
        'antenatal_visits' => 'kunjungan_anc',
        'master_risk_factors' => 'faktor_risiko',
        'antenatal_visit_risk_factor' => 'kunjungan_faktor',
        'schedules' => 'jadwal',
        'education_articles' => 'edukasi',
        'internal_notifications' => 'notifikasi_internal',
        'midwife_service_registrations' => 'daftar_layanan',
    ];

    public function up(): void
    {
        foreach ($this->renameMap as $from => $to) {
            if (Schema::hasTable($from) && ! Schema::hasTable($to)) {
                Schema::rename($from, $to);
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->renameMap, true) as $from => $to) {
            if (Schema::hasTable($to) && ! Schema::hasTable($from)) {
                Schema::rename($to, $from);
            }
        }
    }
};

