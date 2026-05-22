<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table): void {
            if (! Schema::hasColumn('layanan', 'pregnancy_id')) {
                $table->foreignUuid('pregnancy_id')->nullable()->after('patient_id')->constrained('kehamilan')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table): void {
            if (Schema::hasColumn('layanan', 'pregnancy_id')) {
                $table->dropConstrainedForeignId('pregnancy_id');
            }
        });
    }
};
