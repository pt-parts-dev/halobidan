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

        if (! Schema::hasColumn('pasien', 'foto_profil')) {
            Schema::table('pasien', function (Blueprint $table): void {
                $table->string('foto_profil')->nullable()->after('remember_token');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('pasien')) {
            return;
        }

        if (Schema::hasColumn('pasien', 'foto_profil')) {
            Schema::table('pasien', function (Blueprint $table): void {
                $table->dropColumn('foto_profil');
            });
        }
    }
};
