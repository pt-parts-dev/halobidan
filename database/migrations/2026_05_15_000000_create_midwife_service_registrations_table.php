<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('midwife_service_registrations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignUuid('midwife_id')->constrained('users')->cascadeOnDelete();
            $table->string('service_code', 10);
            $table->string('status', 20)->default('pending');
            $table->timestamp('registered_at');
            $table->timestamps();

            $table->unique(['patient_id', 'midwife_id', 'service_code'], 'midwife_service_unique_patient_midwife_service');
            $table->index(['midwife_id', 'service_code', 'registered_at'], 'midwife_service_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('midwife_service_registrations');
    }
};
