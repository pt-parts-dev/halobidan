<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = collect(DB::select(<<<'SQL'
            SELECT table_name
            FROM information_schema.columns
            WHERE table_schema = 'public' AND column_name = 'id_ref'
        SQL))->pluck('table_name')->all();

        foreach ($tables as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'id_ref')) {
                continue;
            }

            DB::statement("ALTER TABLE {$table} ALTER COLUMN id_ref DROP DEFAULT");
            DB::statement("DROP INDEX IF EXISTS {$table}_id_ref_unique");
            DB::statement("ALTER TABLE {$table} DROP COLUMN id_ref");
            DB::statement("DROP SEQUENCE IF EXISTS {$table}_id_ref_seq");
        }
    }

    public function down(): void
    {
        // id_ref dipensiunkan permanen.
    }
};
