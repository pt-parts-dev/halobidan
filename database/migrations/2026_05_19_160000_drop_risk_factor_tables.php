<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('kunjungan_faktor');
        Schema::dropIfExists('faktor_risiko');
    }

    public function down(): void
    {
        // intentionally left blank
    }
};
