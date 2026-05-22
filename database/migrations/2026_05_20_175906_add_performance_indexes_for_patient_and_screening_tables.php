<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pasien', function (Blueprint $table) {
            $table->index('nama_lengkap', 'pasien_nama_lengkap_idx');
        });

        Schema::table('kehamilan', function (Blueprint $table) {
            $table->index(
                ['patient_id', 'screened_at', 'updated_at', 'created_at'],
                'skrining_latest_by_patient_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kehamilan', function (Blueprint $table) {
            $table->dropIndex('skrining_latest_by_patient_idx');
        });

        Schema::table('pasien', function (Blueprint $table) {
            $table->dropIndex('pasien_nama_lengkap_idx');
        });
    }
};
