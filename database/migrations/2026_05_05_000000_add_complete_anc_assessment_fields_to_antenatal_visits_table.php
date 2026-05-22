<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (! Schema::hasColumn('antenatal_visits', 'tekanan_darah_sistolik')) {
                $table->unsignedSmallInteger('tekanan_darah_sistolik')->nullable()->after('tekanan_darah');
            }

            if (! Schema::hasColumn('antenatal_visits', 'tekanan_darah_diastolik')) {
                $table->unsignedSmallInteger('tekanan_darah_diastolik')->nullable()->after('tekanan_darah_sistolik');
            }

            if (! Schema::hasColumn('antenatal_visits', 'assessment_otomatis')) {
                $table->text('assessment_otomatis')->nullable()->after('kebutuhan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            foreach (['assessment_otomatis', 'tekanan_darah_diastolik', 'tekanan_darah_sistolik'] as $column) {
                if (Schema::hasColumn('antenatal_visits', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
