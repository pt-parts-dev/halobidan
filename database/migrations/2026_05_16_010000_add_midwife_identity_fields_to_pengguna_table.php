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
            if (! Schema::hasColumn('pengguna', 'kota_kabupaten')) {
                $table->string('kota_kabupaten')->nullable()->after('no_hp');
            }
            if (! Schema::hasColumn('pengguna', 'no_str_bidan')) {
                $table->string('no_str_bidan', 60)->nullable()->unique()->after('kota_kabupaten');
            }
            if (! Schema::hasColumn('pengguna', 'nipb')) {
                $table->string('nipb', 60)->nullable()->unique()->after('no_str_bidan');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('pengguna')) {
            return;
        }

        Schema::table('pengguna', function (Blueprint $table): void {
            if (Schema::hasColumn('pengguna', 'nipb')) {
                $table->dropUnique('pengguna_nipb_unique');
                $table->dropColumn('nipb');
            }
            if (Schema::hasColumn('pengguna', 'no_str_bidan')) {
                $table->dropUnique('pengguna_no_str_bidan_unique');
                $table->dropColumn('no_str_bidan');
            }
            if (Schema::hasColumn('pengguna', 'kota_kabupaten')) {
                $table->dropColumn('kota_kabupaten');
            }
        });
    }
};

