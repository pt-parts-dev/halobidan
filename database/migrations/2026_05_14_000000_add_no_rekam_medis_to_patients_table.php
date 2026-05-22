<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->string('no_rekam_medis')->nullable()->unique()->after('id');
        });

        DB::table('patients')
            ->orderBy('id')
            ->get(['id', 'created_at'])
            ->each(function (object $patient): void {
                DB::table('patients')
                    ->where('id', $patient->id)
                    ->update([
                        'no_rekam_medis' => $this->medicalRecordNumber((int) $patient->id, $patient->created_at),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->dropUnique(['no_rekam_medis']);
            $table->dropColumn('no_rekam_medis');
        });
    }

    private function medicalRecordNumber(int $id, mixed $createdAt): string
    {
        $date = $createdAt ? Carbon::parse($createdAt) : now();

        return 'RM-'.$date->format('Ymd').'-'.str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }
};
