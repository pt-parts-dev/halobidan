<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (! Schema::hasColumn('antenatal_visits', 'ppia_konseling_hiv')) {
                $table->boolean('ppia_konseling_hiv')->default(false)->after('ppia');
            }

            if (! Schema::hasColumn('antenatal_visits', 'ppia_tes_hiv')) {
                $table->boolean('ppia_tes_hiv')->default(false)->after('ppia_konseling_hiv');
            }

            if (! Schema::hasColumn('antenatal_visits', 'ppia_hasil_hiv')) {
                $table->string('ppia_hasil_hiv')->nullable()->after('ppia_tes_hiv');
            }

            if (! Schema::hasColumn('antenatal_visits', 'ppia_tanggal_tes')) {
                $table->date('ppia_tanggal_tes')->nullable()->after('ppia_hasil_hiv');
            }

            if (! Schema::hasColumn('antenatal_visits', 'ppia_tindak_lanjut')) {
                $table->text('ppia_tindak_lanjut')->nullable()->after('ppia_tanggal_tes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            foreach (['ppia_konseling_hiv', 'ppia_tes_hiv', 'ppia_hasil_hiv', 'ppia_tanggal_tes', 'ppia_tindak_lanjut'] as $column) {
                if (Schema::hasColumn('antenatal_visits', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
