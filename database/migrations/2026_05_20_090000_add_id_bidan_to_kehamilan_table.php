<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        Schema::table('kehamilan', function (Blueprint $table): void {
            if (! Schema::hasColumn('kehamilan', 'id_bidan')) {
                $table->foreignUuid('id_bidan')->nullable()->after('patient_id');
            }
        });

        Schema::table('kehamilan', function (Blueprint $table): void {
            if (Schema::hasColumn('kehamilan', 'id_bidan')) {
                $table->foreign('id_bidan')->references('id')->on('bidan')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        Schema::table('kehamilan', function (Blueprint $table): void {
            if (Schema::hasColumn('kehamilan', 'id_bidan')) {
                $table->dropForeign(['id_bidan']);
                $table->dropColumn('id_bidan');
            }
        });
    }
};

