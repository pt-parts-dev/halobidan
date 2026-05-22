<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        Schema::table('kehamilan', function (Blueprint $table): void {
            if (! Schema::hasColumn('kehamilan', 'kehamilan_id')) {
                $table->foreignUuid('kehamilan_id')->nullable()->after('bidan_id');
            }
        });

        Schema::table('kehamilan', function (Blueprint $table): void {
            if (Schema::hasColumn('kehamilan', 'kehamilan_id')) {
                $table->foreign('kehamilan_id')->references('id')->on('kehamilan')->nullOnDelete();
                $table->index(['patient_id', 'kehamilan_id'], 'kehamilan_patient_kehamilan_idx');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        Schema::table('kehamilan', function (Blueprint $table): void {
            if (Schema::hasColumn('kehamilan', 'kehamilan_id')) {
                $table->dropForeign(['kehamilan_id']);
                $table->dropIndex('kehamilan_patient_kehamilan_idx');
                $table->dropColumn('kehamilan_id');
            }
        });
    }
};
