<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['jadwal', 'jadwal_kunjungan'] as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'layanan_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->foreignUuid('layanan_id')->nullable()->after('patient_id')->constrained('layanan')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['jadwal', 'jadwal_kunjungan'] as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'layanan_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropConstrainedForeignId('layanan_id');
            });
        }
    }
};
