<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antenatal_visits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('pregnancy_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('bidan_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_kunjungan');
            $table->unsignedTinyInteger('kunjungan_ke')->default(1);
            $table->string('jenis_kunjungan')->nullable();
            $table->text('keluhan_utama')->nullable();
            $table->longText('riwayat_kehamilan_sekarang')->nullable();
            $table->text('keluhan_lain')->nullable();
            $table->boolean('gerakan_janin_dirasakan')->nullable();
            $table->string('kepatuhan_tablet_fe')->nullable();
            $table->string('pola_makan')->nullable();
            $table->string('pola_istirahat')->nullable();
            $table->text('tanda_bahaya')->nullable();
            $table->text('subjektif_lainnya')->nullable();
            $table->string('tekanan_darah')->nullable();
            $table->unsignedSmallInteger('nadi')->nullable();
            $table->decimal('suhu', 4, 1)->nullable();
            $table->unsignedSmallInteger('respirasi')->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->decimal('lila', 5, 2)->nullable();
            $table->string('status_gizi')->nullable();
            $table->boolean('edema')->nullable();
            $table->boolean('anemia_klinis')->nullable();
            $table->string('kondisi_umum')->nullable();
            $table->string('kesadaran')->nullable();
            $table->decimal('tinggi_fundus', 5, 2)->nullable();
            $table->string('letak_janin')->nullable();
            $table->string('presentasi')->nullable();
            $table->unsignedSmallInteger('djj')->nullable();
            $table->string('gerakan_janin')->nullable();
            $table->decimal('tafsiran_berat_janin', 7, 2)->nullable();
            $table->unsignedTinyInteger('jumlah_janin')->nullable();
            $table->text('catatan_kebidanan')->nullable();
            $table->decimal('hemoglobin', 5, 2)->nullable();
            $table->string('protein_urin')->nullable();
            $table->string('gula_darah')->nullable();
            $table->string('gula_urin')->nullable();
            $table->text('hasil_lab_lain')->nullable();
            $table->string('status_imunisasi_tt')->nullable();
            $table->string('tablet_fe')->nullable();
            $table->string('vitamin_suplemen')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('masalah')->nullable();
            $table->text('kebutuhan')->nullable();
            $table->text('faktor_risiko_ringkas')->nullable();
            $table->unsignedInteger('total_skor_risiko')->default(0);
            $table->enum('kategori_risiko', ['rendah', 'sedang', 'tinggi', 'tidak_terdeteksi'])->default('tidak_terdeteksi')->index();
            $table->text('tindakan')->nullable();
            $table->text('terapi')->nullable();
            $table->text('konseling')->nullable();
            $table->text('edukasi_diberikan')->nullable();
            $table->text('rencana_tindak_lanjut')->nullable();
            $table->date('jadwal_kunjungan_berikutnya')->nullable();
            $table->text('rujukan')->nullable();
            $table->text('pesan_untuk_ibu')->nullable();
            $table->text('catatan_tambahan')->nullable();
            $table->longText('soap_subjective')->nullable();
            $table->longText('soap_objective')->nullable();
            $table->longText('soap_assessment')->nullable();
            $table->longText('soap_plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antenatal_visits');
    }
};
