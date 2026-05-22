<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        if (Schema::hasColumn('kehamilan', 'id_bidan') && ! Schema::hasColumn('kehamilan', 'bidan_id')) {
            try {
                DB::statement('ALTER TABLE kehamilan DROP CONSTRAINT IF EXISTS kehamilan_id_bidan_foreign');
            } catch (\Throwable $e) {
            }

            DB::statement('ALTER TABLE kehamilan RENAME COLUMN id_bidan TO bidan_id');
            DB::statement('ALTER TABLE kehamilan ADD CONSTRAINT kehamilan_bidan_id_foreign FOREIGN KEY (bidan_id) REFERENCES bidan(id) ON DELETE SET NULL');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('kehamilan')) {
            return;
        }

        if (Schema::hasColumn('kehamilan', 'bidan_id') && ! Schema::hasColumn('kehamilan', 'id_bidan')) {
            try {
                DB::statement('ALTER TABLE kehamilan DROP CONSTRAINT IF EXISTS kehamilan_bidan_id_foreign');
            } catch (\Throwable $e) {
            }

            DB::statement('ALTER TABLE kehamilan RENAME COLUMN bidan_id TO id_bidan');
            DB::statement('ALTER TABLE kehamilan ADD CONSTRAINT kehamilan_id_bidan_foreign FOREIGN KEY (id_bidan) REFERENCES bidan(id) ON DELETE SET NULL');
        }
    }
};

