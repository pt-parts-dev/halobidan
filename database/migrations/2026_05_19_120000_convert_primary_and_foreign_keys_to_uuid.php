<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION app_uuid_v4() RETURNS uuid AS $$
                SELECT (
                    substr(md5(random()::text || clock_timestamp()::text), 1, 8) || '-' ||
                    substr(md5(random()::text || clock_timestamp()::text), 1, 4) || '-' ||
                    '4' || substr(md5(random()::text || clock_timestamp()::text), 1, 3) || '-' ||
                    substr('89ab', (floor(random() * 4)::int + 1), 1) || substr(md5(random()::text || clock_timestamp()::text), 1, 3) || '-' ||
                    substr(md5(random()::text || clock_timestamp()::text), 1, 12)
                )::uuid;
            $$ LANGUAGE SQL VOLATILE;
        SQL);

        $this->addUuidPrimary('pengguna');
        $this->addUuidPrimary('pasien');
        $this->addUuidPrimary('kehamilan');
        $this->addUuidPrimary('faktor_risiko');
        $this->addUuidPrimary('kunjungan_anc');
        $this->addUuidPrimary('kunjungan_faktor');
        $this->addUuidPrimary('jadwal');
        $this->addUuidPrimary('edukasi');
        $this->addUuidPrimary('notifikasi_internal');
        $this->addUuidPrimary('daftar_layanan');
        $this->addUuidPrimary('skrining_kehamilan');

        $this->addAndFillUuidForeign('pasien', 'user_id', 'pengguna');
        $this->addAndFillUuidForeign('kehamilan', 'patient_id', 'pasien');
        $this->addAndFillUuidForeign('kunjungan_anc', 'patient_id', 'pasien');
        $this->addAndFillUuidForeign('kunjungan_anc', 'pregnancy_id', 'kehamilan');
        $this->addAndFillUuidForeign('kunjungan_anc', 'bidan_id', 'pengguna');
        $this->addAndFillUuidForeign('kunjungan_faktor', 'antenatal_visit_id', 'kunjungan_anc');
        $this->addAndFillUuidForeign('kunjungan_faktor', 'master_risk_factor_id', 'faktor_risiko');
        $this->addAndFillUuidForeign('jadwal', 'patient_id', 'pasien');
        $this->addAndFillUuidForeign('jadwal', 'bidan_id', 'pengguna');
        $this->addAndFillUuidForeign('jadwal', 'antenatal_visit_id', 'kunjungan_anc');
        $this->addAndFillUuidForeign('edukasi', 'bidan_id', 'pengguna');
        $this->addAndFillUuidForeign('notifikasi_internal', 'user_id', 'pengguna');
        $this->addAndFillUuidForeign('daftar_layanan', 'patient_id', 'pasien');
        $this->addAndFillUuidForeign('daftar_layanan', 'midwife_id', 'pengguna');
        $this->addAndFillUuidForeign('skrining_kehamilan', 'patient_id', 'pasien');
        $this->addAndFillUuidForeign('skrining_kehamilan', 'pregnancy_id', 'kehamilan');

        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'user_id')) {
            DB::statement('ALTER TABLE sessions ADD COLUMN IF NOT EXISTS user_id_uuid uuid NULL');
            DB::statement('UPDATE sessions s SET user_id_uuid = p.id_uuid FROM pengguna p WHERE s.user_id IS NOT NULL AND s.user_id = p.id');
            DB::statement('ALTER TABLE sessions DROP COLUMN user_id');
            DB::statement('ALTER TABLE sessions RENAME COLUMN user_id_uuid TO user_id');
        }

        $this->dropAllForeignConstraints('pasien', 'user_id');
        $this->dropAllForeignConstraints('kehamilan', 'patient_id');
        $this->dropAllForeignConstraints('kunjungan_anc', 'patient_id');
        $this->dropAllForeignConstraints('kunjungan_anc', 'pregnancy_id');
        $this->dropAllForeignConstraints('kunjungan_anc', 'bidan_id');
        $this->dropAllForeignConstraints('kunjungan_faktor', 'antenatal_visit_id');
        $this->dropAllForeignConstraints('kunjungan_faktor', 'master_risk_factor_id');
        $this->dropAllForeignConstraints('jadwal', 'patient_id');
        $this->dropAllForeignConstraints('jadwal', 'bidan_id');
        $this->dropAllForeignConstraints('jadwal', 'antenatal_visit_id');
        $this->dropAllForeignConstraints('edukasi', 'bidan_id');
        $this->dropAllForeignConstraints('notifikasi_internal', 'user_id');
        $this->dropAllForeignConstraints('daftar_layanan', 'patient_id');
        $this->dropAllForeignConstraints('daftar_layanan', 'midwife_id');
        $this->dropAllForeignConstraints('skrining_kehamilan', 'patient_id');
        $this->dropAllForeignConstraints('skrining_kehamilan', 'pregnancy_id');

        $this->swapPrimary('pengguna');
        $this->swapPrimary('pasien');
        $this->swapPrimary('kehamilan');
        $this->swapPrimary('faktor_risiko');
        $this->swapPrimary('kunjungan_anc');
        $this->swapPrimary('kunjungan_faktor');
        $this->swapPrimary('jadwal');
        $this->swapPrimary('edukasi');
        $this->swapPrimary('notifikasi_internal');
        $this->swapPrimary('daftar_layanan');
        $this->swapPrimary('skrining_kehamilan');

        $this->swapForeign('pasien', 'user_id', 'pengguna', true, 'SET NULL');
        $this->swapForeign('kehamilan', 'patient_id', 'pasien', false, 'CASCADE');
        $this->swapForeign('kunjungan_anc', 'patient_id', 'pasien', false, 'CASCADE');
        $this->swapForeign('kunjungan_anc', 'pregnancy_id', 'kehamilan', false, 'CASCADE');
        $this->swapForeign('kunjungan_anc', 'bidan_id', 'pengguna', false, 'CASCADE');
        $this->swapForeign('kunjungan_faktor', 'antenatal_visit_id', 'kunjungan_anc', false, 'CASCADE');
        $this->swapForeign('kunjungan_faktor', 'master_risk_factor_id', 'faktor_risiko', false, 'CASCADE');
        $this->swapForeign('jadwal', 'patient_id', 'pasien', false, 'CASCADE');
        $this->swapForeign('jadwal', 'bidan_id', 'pengguna', false, 'CASCADE');
        $this->swapForeign('jadwal', 'antenatal_visit_id', 'kunjungan_anc', true, 'SET NULL');
        $this->swapForeign('edukasi', 'bidan_id', 'pengguna', false, 'CASCADE');
        $this->swapForeign('notifikasi_internal', 'user_id', 'pengguna', false, 'CASCADE');
        $this->swapForeign('daftar_layanan', 'patient_id', 'pasien', false, 'CASCADE');
        $this->swapForeign('daftar_layanan', 'midwife_id', 'pengguna', false, 'CASCADE');
        $this->swapForeign('skrining_kehamilan', 'patient_id', 'pasien', false, 'CASCADE');
        $this->swapForeign('skrining_kehamilan', 'pregnancy_id', 'kehamilan', false, 'CASCADE');

        if (Schema::hasTable('notifikasi_internal') && Schema::hasColumn('notifikasi_internal', 'related_id')) {
            DB::statement('ALTER TABLE notifikasi_internal DROP COLUMN related_id');
            DB::statement('ALTER TABLE notifikasi_internal ADD COLUMN related_id uuid NULL');
        }
    }

    public function down(): void
    {
        // Irreversible migration.
    }

    private function addUuidPrimary(string $table): void
    {
        DB::statement("ALTER TABLE {$table} ADD COLUMN IF NOT EXISTS id_uuid uuid");
        DB::statement("UPDATE {$table} SET id_uuid = COALESCE(id_uuid, app_uuid_v4())");
        DB::statement("ALTER TABLE {$table} ALTER COLUMN id_uuid SET NOT NULL");
        DB::statement("ALTER TABLE {$table} ALTER COLUMN id_uuid SET DEFAULT app_uuid_v4()");
    }

    private function addAndFillUuidForeign(string $table, string $column, string $refTable): void
    {
        $uuidCol = $column.'_uuid';
        DB::statement("ALTER TABLE {$table} ADD COLUMN IF NOT EXISTS {$uuidCol} uuid NULL");
        DB::statement("UPDATE {$table} t SET {$uuidCol} = r.id_uuid FROM {$refTable} r WHERE t.{$column} IS NOT NULL AND t.{$column} = r.id");
    }

    private function swapPrimary(string $table): void
    {
        foreach ($this->findConstraints($table, 'p') as $constraint) {
            DB::statement("ALTER TABLE {$table} DROP CONSTRAINT {$constraint}");
        }

        DB::statement("ALTER TABLE {$table} DROP COLUMN id");
        DB::statement("ALTER TABLE {$table} RENAME COLUMN id_uuid TO id");
        DB::statement("ALTER TABLE {$table} ADD PRIMARY KEY (id)");
    }

    private function swapForeign(string $table, string $column, string $refTable, bool $nullable, string $onDelete): void
    {
        foreach ($this->findForeignConstraints($table, $column) as $constraint) {
            DB::statement("ALTER TABLE {$table} DROP CONSTRAINT {$constraint}");
        }

        DB::statement("ALTER TABLE {$table} DROP COLUMN {$column}");
        DB::statement("ALTER TABLE {$table} RENAME COLUMN {$column}_uuid TO {$column}");

        if (! $nullable) {
            DB::statement("ALTER TABLE {$table} ALTER COLUMN {$column} SET NOT NULL");
        }

        DB::statement(
            "ALTER TABLE {$table} ADD CONSTRAINT {$table}_{$column}_foreign FOREIGN KEY ({$column}) REFERENCES {$refTable}(id) ON DELETE {$onDelete}"
        );
    }

    private function findConstraints(string $table, string $contype): array
    {
        return DB::table('pg_constraint as c')
            ->join('pg_class as t', 't.oid', '=', 'c.conrelid')
            ->where('t.relname', $table)
            ->where('c.contype', $contype)
            ->pluck('c.conname')
            ->all();
    }

    private function findForeignConstraints(string $table, string $column): array
    {
        return DB::table('pg_constraint as c')
            ->join('pg_class as t', 't.oid', '=', 'c.conrelid')
            ->join('pg_attribute as a', function ($join) {
                $join->on('a.attrelid', '=', 't.oid');
            })
            ->where('t.relname', $table)
            ->where('c.contype', 'f')
            ->whereRaw('a.attnum = ANY(c.conkey)')
            ->where('a.attname', $column)
            ->pluck('c.conname')
            ->unique()
            ->values()
            ->all();
    }

    private function dropAllForeignConstraints(string $table, string $column): void
    {
        foreach ($this->findForeignConstraints($table, $column) as $constraint) {
            DB::statement("ALTER TABLE {$table} DROP CONSTRAINT {$constraint}");
        }
    }
};
