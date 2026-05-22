<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anc', function (Blueprint $table): void {
            if (! Schema::hasColumn('anc', 'layanan_id')) {
                $table->foreignUuid('layanan_id')->nullable()->after('id')->constrained('layanan')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('anc', function (Blueprint $table): void {
            if (Schema::hasColumn('anc', 'layanan_id')) {
                $table->dropConstrainedForeignId('layanan_id');
            }
        });
    }
};
