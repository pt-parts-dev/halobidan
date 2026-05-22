<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('patients', 'status')) {
            Schema::table('patients', function (Blueprint $table): void {
                $table->string('status')->default('aktif')->after('status_pernikahan')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('patients', 'status')) {
            Schema::table('patients', function (Blueprint $table): void {
                $table->dropColumn('status');
            });
        }
    }
};
