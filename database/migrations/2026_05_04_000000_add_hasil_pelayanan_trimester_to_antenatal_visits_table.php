<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (! Schema::hasColumn('antenatal_visits', 'hasil_pelayanan_trimester')) {
                $table->json('hasil_pelayanan_trimester')->nullable()->after('pelayanan_trimester');
            }
        });
    }

    public function down(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (Schema::hasColumn('antenatal_visits', 'hasil_pelayanan_trimester')) {
                $table->dropColumn('hasil_pelayanan_trimester');
            }
        });
    }
};
