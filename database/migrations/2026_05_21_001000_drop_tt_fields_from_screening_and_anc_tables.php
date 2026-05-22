<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kehamilan')) {
            DB::statement('ALTER TABLE kehamilan DROP CONSTRAINT IF EXISTS kehamilan_screening_required_fields_chk');

            Schema::table('kehamilan', function (Blueprint $table): void {
                if (Schema::hasColumn('kehamilan', 'riwayat_imunisasi_tt')) {
                    $table->dropColumn('riwayat_imunisasi_tt');
                }
            });

            DB::statement(<<<'SQL'
                DO $$
                BEGIN
                    IF NOT EXISTS (
                        SELECT 1 FROM pg_constraint WHERE conname = 'kehamilan_screening_required_fields_chk'
                    ) THEN
                        ALTER TABLE kehamilan
                        ADD CONSTRAINT kehamilan_screening_required_fields_chk
                        CHECK (
                            screened_at IS NULL
                            OR (
                                hpht IS NOT NULL
                                AND berat_badan IS NOT NULL AND berat_badan > 0
                                AND tinggi_badan IS NOT NULL AND tinggi_badan > 0
                                AND bidan_id IS NOT NULL
                                AND kehamilan_id IS NOT NULL
                            )
                        ) NOT VALID;
                    END IF;
                END
                $$;
            SQL);
        }

        if (Schema::hasTable('anc')) {
            Schema::table('anc', function (Blueprint $table): void {
                if (Schema::hasColumn('anc', 'status_imunisasi_tt')) {
                    $table->dropColumn('status_imunisasi_tt');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kehamilan')) {
            DB::statement('ALTER TABLE kehamilan DROP CONSTRAINT IF EXISTS kehamilan_screening_required_fields_chk');

            Schema::table('kehamilan', function (Blueprint $table): void {
                if (! Schema::hasColumn('kehamilan', 'riwayat_imunisasi_tt')) {
                    $table->string('riwayat_imunisasi_tt', 10)->nullable()->after('riwayat_alergi');
                }
            });

            DB::statement(<<<'SQL'
                DO $$
                BEGIN
                    IF NOT EXISTS (
                        SELECT 1 FROM pg_constraint WHERE conname = 'kehamilan_screening_required_fields_chk'
                    ) THEN
                        ALTER TABLE kehamilan
                        ADD CONSTRAINT kehamilan_screening_required_fields_chk
                        CHECK (
                            screened_at IS NULL
                            OR (
                                hpht IS NOT NULL
                                AND berat_badan IS NOT NULL AND berat_badan > 0
                                AND tinggi_badan IS NOT NULL AND tinggi_badan > 0
                                AND riwayat_imunisasi_tt IN ('TT0', 'TT1', 'TT2', 'TT3', 'TT4', 'TT5')
                                AND bidan_id IS NOT NULL
                                AND kehamilan_id IS NOT NULL
                            )
                        ) NOT VALID;
                    END IF;
                END
                $$;
            SQL);
        }

        if (Schema::hasTable('anc')) {
            Schema::table('anc', function (Blueprint $table): void {
                if (! Schema::hasColumn('anc', 'status_imunisasi_tt')) {
                    $table->string('status_imunisasi_tt')->nullable()->after('hasil_lab_lain');
                }
            });
        }
    }
};
