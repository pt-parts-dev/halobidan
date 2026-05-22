<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notifikasi_internal') && ! Schema::hasTable('notifikasi')) {
            Schema::rename('notifikasi_internal', 'notifikasi');
        }

        if (Schema::hasTable('daftar_layanan') && ! Schema::hasTable('layanan')) {
            Schema::rename('daftar_layanan', 'layanan');
        }

        if (! Schema::hasTable('kehamilan') || ! Schema::hasTable('skrining_kehamilan')) {
            return;
        }

        DB::transaction(function (): void {
            $this->dropForeignByColumn('kunjungan_anc', 'pregnancy_id');
            $this->dropForeignByColumn('skrining_kehamilan', 'pregnancy_id');

            DB::statement("ALTER TABLE skrining_kehamilan ADD COLUMN IF NOT EXISTS usia_kehamilan SMALLINT NULL");
            DB::statement("ALTER TABLE skrining_kehamilan ADD COLUMN IF NOT EXISTS status_kehamilan VARCHAR(20) NOT NULL DEFAULT 'aktif'");
            DB::statement("ALTER TABLE skrining_kehamilan ADD COLUMN IF NOT EXISTS catatan_kehamilan TEXT NULL");
            DB::statement("ALTER TABLE skrining_kehamilan ADD COLUMN IF NOT EXISTS riwayat_penyakit_dahulu TEXT NULL");

            DB::statement("UPDATE skrining_kehamilan SET riwayat_penyakit_dahulu = COALESCE(riwayat_penyakit_dahulu, riwayat_penyakit_ibu::text)");

            DB::statement(<<<'SQL'
                INSERT INTO skrining_kehamilan (
                    id, patient_id, pregnancy_id, hpht, hpl,
                    gravida, para, abortus, usia_kehamilan, riwayat_obstetri,
                    riwayat_penyakit_dahulu, riwayat_penyakit_keluarga, riwayat_alergi,
                    status_kehamilan, catatan_kehamilan,
                    jumlah_faktor_risiko, skor_risiko, screened_at, created_at, updated_at
                )
                SELECT
                    k.id, k.patient_id, k.id, k.hpht, k.hpl,
                    k.gravida, k.para, k.abortus, k.usia_kehamilan, to_jsonb(k.riwayat_obstetri),
                    k.riwayat_penyakit_dahulu, to_jsonb(k.riwayat_penyakit_keluarga), to_jsonb(k.riwayat_alergi),
                    COALESCE(k.status_kehamilan, 'aktif'), k.catatan_kehamilan,
                    0, 0, now(), k.created_at, k.updated_at
                FROM kehamilan k
                WHERE NOT EXISTS (
                    SELECT 1 FROM skrining_kehamilan s WHERE s.pregnancy_id = k.id
                )
            SQL);

            DB::statement("ALTER TABLE skrining_kehamilan ADD COLUMN IF NOT EXISTS id_new uuid NULL");
            DB::statement("UPDATE skrining_kehamilan SET id_new = COALESCE(pregnancy_id, id)");

            $pk = $this->findPrimaryConstraint('skrining_kehamilan');
            if ($pk) {
                DB::statement("ALTER TABLE skrining_kehamilan DROP CONSTRAINT {$pk}");
            }

            foreach ($this->findUniqueConstraintsContaining('skrining_kehamilan', 'pregnancy_id') as $uq) {
                DB::statement("ALTER TABLE skrining_kehamilan DROP CONSTRAINT {$uq}");
            }

            DB::statement("ALTER TABLE skrining_kehamilan DROP COLUMN id");
            DB::statement("ALTER TABLE skrining_kehamilan RENAME COLUMN id_new TO id");
            DB::statement("ALTER TABLE skrining_kehamilan ALTER COLUMN id SET NOT NULL");
            DB::statement("ALTER TABLE skrining_kehamilan ADD PRIMARY KEY (id)");

            DB::statement("ALTER TABLE skrining_kehamilan DROP COLUMN IF EXISTS pregnancy_id");

            DB::statement("DROP TABLE kehamilan CASCADE");
            DB::statement("ALTER TABLE skrining_kehamilan RENAME TO kehamilan");

            DB::statement("ALTER TABLE kunjungan_anc ADD CONSTRAINT kunjungan_anc_pregnancy_id_foreign FOREIGN KEY (pregnancy_id) REFERENCES kehamilan(id) ON DELETE CASCADE");
        });
    }

    public function down(): void
    {
        // irreversible
    }

    private function dropForeignByColumn(string $table, string $column): void
    {
        $constraints = DB::table('pg_constraint as c')
            ->join('pg_class as t', 't.oid', '=', 'c.conrelid')
            ->join('pg_attribute as a', 'a.attrelid', '=', 't.oid')
            ->where('t.relname', $table)
            ->where('c.contype', 'f')
            ->whereRaw('a.attnum = ANY(c.conkey)')
            ->where('a.attname', $column)
            ->pluck('c.conname')
            ->unique()
            ->values();

        foreach ($constraints as $constraint) {
            DB::statement("ALTER TABLE {$table} DROP CONSTRAINT {$constraint}");
        }
    }

    private function findPrimaryConstraint(string $table): ?string
    {
        return DB::table('pg_constraint as c')
            ->join('pg_class as t', 't.oid', '=', 'c.conrelid')
            ->where('t.relname', $table)
            ->where('c.contype', 'p')
            ->value('c.conname');
    }

    private function findUniqueConstraintsContaining(string $table, string $column): array
    {
        return DB::table('pg_constraint as c')
            ->join('pg_class as t', 't.oid', '=', 'c.conrelid')
            ->join('pg_attribute as a', 'a.attrelid', '=', 't.oid')
            ->where('t.relname', $table)
            ->where('c.contype', 'u')
            ->whereRaw('a.attnum = ANY(c.conkey)')
            ->where('a.attname', $column)
            ->pluck('c.conname')
            ->unique()
            ->values()
            ->all();
    }
};
