<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->string('tempat_lahir_suami')->nullable()->after('no_hp_suami');
            $table->date('tanggal_lahir_suami')->nullable()->after('tempat_lahir_suami');
            $table->string('pekerjaan_suami')->nullable()->after('pendidikan');
            $table->string('pendidikan_suami')->nullable()->after('pekerjaan_suami');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->dropColumn([
                'tempat_lahir_suami',
                'tanggal_lahir_suami',
                'pekerjaan_suami',
                'pendidikan_suami',
            ]);
        });
    }
};
