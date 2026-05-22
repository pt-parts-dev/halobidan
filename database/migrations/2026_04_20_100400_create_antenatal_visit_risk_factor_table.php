<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antenatal_visit_risk_factor', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('antenatal_visit_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('master_risk_factor_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('skor')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antenatal_visit_risk_factor');
    }
};
