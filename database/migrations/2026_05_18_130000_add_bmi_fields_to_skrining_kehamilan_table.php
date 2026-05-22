<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skrining_kehamilan', function (Blueprint $table): void {
            $table->decimal('berat_badan', 5, 2)->nullable()->after('abortus');
            $table->decimal('tinggi_badan', 5, 2)->nullable()->after('berat_badan');
            $table->decimal('imt', 5, 2)->nullable()->after('tinggi_badan');
        });
    }

    public function down(): void
    {
        Schema::table('skrining_kehamilan', function (Blueprint $table): void {
            $table->dropColumn(['berat_badan', 'tinggi_badan', 'imt']);
        });
    }
};
