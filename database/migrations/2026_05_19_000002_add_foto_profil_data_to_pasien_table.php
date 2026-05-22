<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pasien')) {
            return;
        }

        if (! Schema::hasColumn('pasien', 'foto_profil_data')) {
            Schema::table('pasien', function (Blueprint $table): void {
                $table->longText('foto_profil_data')->nullable()->after('foto_profil');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('pasien')) {
            return;
        }

        if (Schema::hasColumn('pasien', 'foto_profil_data')) {
            Schema::table('pasien', function (Blueprint $table): void {
                $table->dropColumn('foto_profil_data');
            });
        }
    }
};
