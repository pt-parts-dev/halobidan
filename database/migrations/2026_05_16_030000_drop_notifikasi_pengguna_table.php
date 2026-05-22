<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('notifikasi_pengguna');
    }

    public function down(): void
    {
        // Tabel notifikasi_pengguna sudah dipensiunkan permanen.
    }
};
