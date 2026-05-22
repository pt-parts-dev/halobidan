<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        DB::statement('ALTER TABLE kehamilan DROP CONSTRAINT IF EXISTS kehamilan_screening_required_fields_chk');
    }
};
