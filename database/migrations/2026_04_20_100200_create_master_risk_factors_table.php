<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_risk_factors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_faktor');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('skor')->default(0);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_risk_factors');
    }
};
