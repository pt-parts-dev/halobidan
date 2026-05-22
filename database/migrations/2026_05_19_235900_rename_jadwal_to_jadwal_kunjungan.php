<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('jadwal') && ! Schema::hasTable('jadwal_kunjungan')) {
            Schema::rename('jadwal', 'jadwal_kunjungan');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('jadwal_kunjungan') && ! Schema::hasTable('jadwal')) {
            Schema::rename('jadwal_kunjungan', 'jadwal');
        }
    }
};

