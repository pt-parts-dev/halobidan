<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kehamilan') || ! Schema::hasColumn('kehamilan', 'usia_kehamilan')) {
            return;
        }

        Schema::table('kehamilan', function (Blueprint $table): void {
            $table->dropColumn('usia_kehamilan');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('kehamilan') || Schema::hasColumn('kehamilan', 'usia_kehamilan')) {
            return;
        }

        Schema::table('kehamilan', function (Blueprint $table): void {
            $table->unsignedSmallInteger('usia_kehamilan')->nullable()->after('hpl');
        });
    }
};
