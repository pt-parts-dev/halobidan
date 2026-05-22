<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->string('nik')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('patients')
            ->whereNull('nik')
            ->orderBy('id')
            ->select('id')
            ->cursor()
            ->each(function (object $patient): void {
                DB::table('patients')
                    ->where('id', $patient->id)
                    ->update([
                        'nik' => '99'.str_pad((string) $patient->id, 14, '0', STR_PAD_LEFT),
                    ]);
            });

        Schema::table('patients', function (Blueprint $table): void {
            $table->string('nik')->nullable(false)->change();
        });
    }
};
