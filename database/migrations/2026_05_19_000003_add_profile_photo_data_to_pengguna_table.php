<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengguna')) {
            return;
        }

        Schema::table('pengguna', function (Blueprint $table): void {
            if (! Schema::hasColumn('pengguna', 'foto_profil')) {
                $table->string('foto_profil')->nullable()->after('remember_token');
            }
            if (! Schema::hasColumn('pengguna', 'foto_profil_data')) {
                $table->longText('foto_profil_data')->nullable()->after('foto_profil');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('pengguna')) {
            return;
        }

        Schema::table('pengguna', function (Blueprint $table): void {
            if (Schema::hasColumn('pengguna', 'foto_profil_data')) {
                $table->dropColumn('foto_profil_data');
            }
            if (Schema::hasColumn('pengguna', 'foto_profil')) {
                $table->dropColumn('foto_profil');
            }
        });
    }
};
