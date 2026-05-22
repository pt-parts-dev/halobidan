<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('bidan_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('antenatal_visit_id')->nullable()->constrained()->nullOnDelete();
            $table->date('tanggal_kunjungan');
            $table->time('jam_kunjungan')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['menunggu', 'hadir', 'tidak_hadir', 'selesai', 'dibatalkan'])->default('menunggu')->index();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
