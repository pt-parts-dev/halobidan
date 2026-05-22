<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_data_versions', function (Blueprint $table): void {
            $table->id();
            $table->string('key_name', 120)->unique();
            $table->unsignedInteger('total_items')->default(0);
            $table->timestampTz('latest_source_updated_at')->nullable();
            $table->string('version_hash', 64);
            $table->timestampTz('refreshed_at');
            $table->index('refreshed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_data_versions');
    }
};

