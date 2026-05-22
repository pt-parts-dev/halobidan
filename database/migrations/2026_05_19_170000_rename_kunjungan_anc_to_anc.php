<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kunjungan_anc') && ! Schema::hasTable('anc')) {
            Schema::rename('kunjungan_anc', 'anc');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('anc') && ! Schema::hasTable('kunjungan_anc')) {
            Schema::rename('anc', 'kunjungan_anc');
        }
    }
};
