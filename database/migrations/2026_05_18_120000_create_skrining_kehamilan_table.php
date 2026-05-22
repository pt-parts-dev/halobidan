<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skrining_kehamilan', function (Blueprint $table): void {
            $table->uuid('id')->primary();

            // 1 pasien bisa punya banyak kehamilan, tapi skrining awal ini 1 data per 1 kehamilan
            $table->foreignUuid('patient_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignUuid('pregnancy_id')->constrained('kehamilan')->cascadeOnDelete();

            // Data kehamilan sekarang
            $table->date('hpht')->nullable();
            $table->date('hpl')->nullable();
            $table->boolean('kehamilan_direncanakan')->nullable();
            $table->unsignedSmallInteger('jarak_kehamilan_tahun')->default(0);

            // GPA
            $table->unsignedTinyInteger('gravida')->default(1);
            $table->unsignedTinyInteger('para')->default(0);
            $table->unsignedTinyInteger('abortus')->default(0);

            // Riwayat skrining per bagian (fleksibel untuk checklist/opsi)
            $table->json('riwayat_obstetri')->nullable();
            $table->json('riwayat_penyakit_ibu')->nullable();
            $table->json('riwayat_penyakit_keluarga')->nullable();
            $table->json('riwayat_operasi')->nullable();
            $table->json('riwayat_alergi')->nullable();
            $table->string('riwayat_imunisasi_tt', 10)->nullable(); // TT0..TT5
            $table->json('riwayat_sosial_kebiasaan')->nullable();

            // Skrining risiko
            $table->json('faktor_risiko')->nullable();
            $table->unsignedSmallInteger('jumlah_faktor_risiko')->default(0);
            $table->unsignedSmallInteger('skor_risiko')->default(0);
            $table->enum('kategori_risiko', ['rendah', 'sedang', 'tinggi'])->nullable()->index();
            $table->text('kesimpulan_risiko')->nullable();

            $table->timestamp('screened_at')->nullable();
            $table->timestamps();

            // Kunci utama kebutuhan user: 1 data skrining untuk 1 siklus kehamilan
            $table->unique('pregnancy_id', 'skrining_kehamilan_unique_per_pregnancy');
            $table->index(['patient_id', 'pregnancy_id'], 'skrining_kehamilan_patient_pregnancy_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skrining_kehamilan');
    }
};
