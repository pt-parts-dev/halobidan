<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_layanan', function (Blueprint $table): void {
            if (! Schema::hasColumn('daftar_layanan', 'midwife_note')) {
                $table->text('midwife_note')->nullable()->after('additional_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('daftar_layanan', function (Blueprint $table): void {
            if (Schema::hasColumn('daftar_layanan', 'midwife_note')) {
                $table->dropColumn('midwife_note');
            }
        });
    }
};
