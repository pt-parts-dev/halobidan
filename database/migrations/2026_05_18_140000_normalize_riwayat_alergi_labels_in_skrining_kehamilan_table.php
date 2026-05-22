<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $map = [
            'obat' => 'Alergi obat',
            'alergi obat' => 'Alergi obat',
            'makanan' => 'Alergi makanan',
            'alergi makanan' => 'Alergi makanan',
            'lateks' => 'Alergi lateks',
            'alergi lateks' => 'Alergi lateks',
            'lingkungan' => 'Alergi lingkungan',
            'alergi lingkungan' => 'Alergi lingkungan',
            'tidak ada alergi' => 'Tidak ada alergi',
        ];

        DB::table('skrining_kehamilan')
            ->select(['id', 'riwayat_alergi'])
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($map): void {
                foreach ($rows as $row) {
                    if ($row->riwayat_alergi === null) {
                        continue;
                    }

                    $decoded = json_decode((string) $row->riwayat_alergi, true);
                    if (! is_array($decoded)) {
                        continue;
                    }

                    $normalized = [];
                    foreach ($decoded as $item) {
                        if (! is_string($item)) {
                            continue;
                        }
                        $key = strtolower(trim($item));
                        $label = $map[$key] ?? trim($item);
                        if ($label === '') {
                            continue;
                        }
                        if (! in_array($label, $normalized, true)) {
                            $normalized[] = $label;
                        }
                    }

                    DB::table('skrining_kehamilan')
                        ->where('id', $row->id)
                        ->update([
                            'riwayat_alergi' => json_encode($normalized, JSON_UNESCAPED_UNICODE),
                        ]);
                }
            });
    }

    public function down(): void
    {
        // Irreversible data-normalization migration.
    }
};
