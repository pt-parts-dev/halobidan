<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengguna') && ! Schema::hasTable('bidan')) {
            Schema::rename('pengguna', 'bidan');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bidan') && ! Schema::hasTable('pengguna')) {
            Schema::rename('bidan', 'pengguna');
        }
    }
};
