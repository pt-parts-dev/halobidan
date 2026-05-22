<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (! Schema::hasColumn('antenatal_visits', 'usg')) {
                $table->text('usg')->nullable()->after('catatan_kebidanan');
            }

            if (! Schema::hasColumn('antenatal_visits', 'golongan_darah')) {
                $table->string('golongan_darah', 5)->nullable()->after('hemoglobin');
            }

            if (! Schema::hasColumn('antenatal_visits', 'ppia')) {
                $table->text('ppia')->nullable()->after('gula_darah');
            }

            if (! Schema::hasColumn('antenatal_visits', 'tata_laksana_kasus')) {
                $table->text('tata_laksana_kasus')->nullable()->after('ppia');
            }
        });
    }

    public function down(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            foreach (['usg', 'golongan_darah', 'ppia', 'tata_laksana_kasus'] as $column) {
                if (Schema::hasColumn('antenatal_visits', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
