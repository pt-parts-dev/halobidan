<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (! Schema::hasColumn('antenatal_visits', 'trimester')) {
                $table->unsignedTinyInteger('trimester')->nullable()->after('tanggal_kunjungan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('antenatal_visits', function (Blueprint $table): void {
            if (Schema::hasColumn('antenatal_visits', 'trimester')) {
                $table->dropColumn('trimester');
            }
        });
    }
};
