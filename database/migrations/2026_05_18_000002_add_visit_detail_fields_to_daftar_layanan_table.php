<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_layanan', function (Blueprint $table): void {
            if (! Schema::hasColumn('daftar_layanan', 'visit_type')) {
                $table->string('visit_type', 50)->nullable()->after('service_code');
            }
            if (! Schema::hasColumn('daftar_layanan', 'jenis_kunjungan')) {
                $table->string('jenis_kunjungan', 50)->nullable()->after('visit_type');
            }
            if (! Schema::hasColumn('daftar_layanan', 'complaint')) {
                $table->text('complaint')->nullable()->after('jenis_kunjungan');
            }
            if (! Schema::hasColumn('daftar_layanan', 'keluhan')) {
                $table->text('keluhan')->nullable()->after('complaint');
            }
            if (! Schema::hasColumn('daftar_layanan', 'visit_date')) {
                $table->date('visit_date')->nullable()->after('keluhan');
            }
            if (! Schema::hasColumn('daftar_layanan', 'visit_day')) {
                $table->string('visit_day', 20)->nullable()->after('visit_date');
            }
            if (! Schema::hasColumn('daftar_layanan', 'visit_time')) {
                $table->string('visit_time', 30)->nullable()->after('visit_day');
            }
            if (! Schema::hasColumn('daftar_layanan', 'additional_note')) {
                $table->text('additional_note')->nullable()->after('visit_time');
            }
            if (! Schema::hasColumn('daftar_layanan', 'symptoms')) {
                $table->json('symptoms')->nullable()->after('additional_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('daftar_layanan', function (Blueprint $table): void {
            $columns = [
                'visit_type',
                'jenis_kunjungan',
                'complaint',
                'keluhan',
                'visit_date',
                'visit_day',
                'visit_time',
                'additional_note',
                'symptoms',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('daftar_layanan', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
