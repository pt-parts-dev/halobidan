<?php

namespace Database\Seeders;

use App\Models\AntenatalVisit;
use App\Models\EducationArticle;
use App\Models\InternalNotification;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\Schedule;
use App\Models\User;
use App\Services\GestationalAgeService;
use App\Services\RiskScoringService;
use App\Services\SoapGenerationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            User::query()->create([
                'name' => 'Superadmin SIRIA',
                'username' => 'superadmin.siria',
                'email' => 'superadmin@kiacare.test',
                'no_hp' => '081244440099',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]);

            User::query()->create([
                'name' => 'Administrator SIRIA',
                'username' => 'admin.siria',
                'email' => 'admin@kiacare.test',
                'no_hp' => '081244440098',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            $midwife = User::query()->create([
                'name' => 'Bidan Siti Rahmawati',
                'username' => 'bidan.siti',
                'email' => 'bidan@kiacare.test',
                'no_hp' => '081244440000',
                'password' => Hash::make('password'),
                'role' => 'bidan',
                'email_verified_at' => now(),
            ]);

            $patientSeeds = [
                [
                    'user' => ['name' => 'Nur Aisyah', 'email' => 'pasien1@example.com'],
                    'patient' => [
                        'nama_lengkap' => 'Nur Aisyah',
                        'nik' => '7201010101011001',
                        'nomor_kk' => '7201010101012001',
                        'tempat_lahir' => 'Makassar',
                        'tanggal_lahir' => '1998-01-10',
                        'umur' => 28,
                        'alamat' => 'Jl. KIA No. 11, Makassar',
                        'no_hp' => '081244440001',
                        'nama_suami' => 'Ahmad Zain',
                        'no_hp_suami' => '081244440901',
                        'golongan_darah' => 'O',
                        'pekerjaan' => 'Ibu Rumah Tangga',
                        'pendidikan' => 'SMA',
                        'status_pernikahan' => 'Menikah',
                    ],
                    'pregnancy' => [
                        'gravida' => 2,
                        'para' => 1,
                        'abortus' => 0,
                        'hpht' => now()->subWeeks(24)->toDateString(),
                        'riwayat_obstetri' => 'Persalinan pertama spontan, bayi lahir sehat.',
                        'riwayat_penyakit_dahulu' => 'Tidak ada.',
                        'riwayat_penyakit_keluarga' => 'Hipertensi pada ibu kandung.',
                        'riwayat_alergi' => 'Tidak ada.',
                        'status_kehamilan' => 'aktif',
                        'catatan_kehamilan' => 'Kehamilan berjalan baik.',
                    ],
                    'visits' => [
                        [
                            'tanggal_kunjungan' => now()->subWeeks(8)->toDateString(),
                            'kunjungan_ke' => 1,
                            'jenis_kunjungan' => 'ANC awal',
                            'keluhan_utama' => 'Mual ringan pada pagi hari.',
                            'tekanan_darah' => '110/70',
                            'berat_badan' => 52.5,
                            'lila' => 25.4,
                            'tinggi_fundus' => 18,
                            'djj' => 144,
                            'hemoglobin' => 11.2,
                            'diagnosis' => 'Kehamilan intrauterin normal trimester II',
                            'masalah' => 'Mual ringan',
                            'kebutuhan' => 'Edukasi nutrisi dan istirahat',
                            'tindakan' => 'Pemeriksaan ANC lengkap',
                            'terapi' => 'Tablet Fe 30 butir',
                            'konseling' => 'Nutrisi ibu hamil dan tanda bahaya',
                            'edukasi_diberikan' => 'Pola makan seimbang, istirahat cukup',
                            'rencana_tindak_lanjut' => 'Kontrol ulang 4 minggu',
                            'jadwal_kunjungan_berikutnya' => now()->subWeeks(4)->toDateString(),
                            'pesan_untuk_ibu' => 'Lanjutkan tablet Fe setiap malam.',
                            'risk_factors' => [],
                        ],
                        [
                            'tanggal_kunjungan' => now()->subWeeks(4)->toDateString(),
                            'kunjungan_ke' => 2,
                            'jenis_kunjungan' => 'ANC rutin',
                            'keluhan_utama' => 'Cepat lelah.',
                            'tekanan_darah' => '110/70',
                            'berat_badan' => 55.0,
                            'lila' => 25.7,
                            'tinggi_fundus' => 23,
                            'djj' => 148,
                            'hemoglobin' => 10.4,
                            'diagnosis' => 'Anemia ringan pada kehamilan trimester II',
                            'masalah' => 'Hemoglobin rendah',
                            'kebutuhan' => 'Kepatuhan Fe dan monitoring Hb',
                            'tindakan' => 'Evaluasi laboratorium sederhana',
                            'terapi' => 'Tablet Fe 60 butir',
                            'konseling' => 'Konsumsi makanan tinggi zat besi',
                            'edukasi_diberikan' => 'Konsumsi Fe setelah makan malam',
                            'rencana_tindak_lanjut' => 'Kontrol ulang 2 minggu',
                            'jadwal_kunjungan_berikutnya' => now()->addDays(6)->toDateString(),
                            'pesan_untuk_ibu' => 'Perhatikan pusing dan lemas bila bertambah berat.',
                            'risk_factors' => ['Anemia'],
                        ],
                    ],
                ],
                [
                    'user' => ['name' => 'Fitriani', 'email' => 'pasien2@example.com'],
                    'patient' => [
                        'nama_lengkap' => 'Fitriani',
                        'nik' => '7201010101011002',
                        'nomor_kk' => '7201010101012002',
                        'tempat_lahir' => 'Gowa',
                        'tanggal_lahir' => '1987-05-20',
                        'umur' => 39,
                        'alamat' => 'Jl. Melati No. 22, Gowa',
                        'no_hp' => '081244440002',
                        'nama_suami' => 'Syamsul Bahri',
                        'no_hp_suami' => '081244440902',
                        'golongan_darah' => 'A',
                        'pekerjaan' => 'Guru',
                        'pendidikan' => 'S1',
                        'status_pernikahan' => 'Menikah',
                    ],
                    'pregnancy' => [
                        'gravida' => 4,
                        'para' => 2,
                        'abortus' => 1,
                        'hpht' => now()->subWeeks(30)->toDateString(),
                        'riwayat_obstetri' => 'Riwayat SC satu kali pada kehamilan kedua.',
                        'riwayat_penyakit_dahulu' => 'Hipertensi kronis.',
                        'riwayat_penyakit_keluarga' => 'Diabetes pada ayah.',
                        'riwayat_alergi' => 'Alergi makanan laut.',
                        'status_kehamilan' => 'aktif',
                        'catatan_kehamilan' => 'Perlu pemantauan risiko tinggi.',
                    ],
                    'visits' => [
                        [
                            'tanggal_kunjungan' => now()->subWeeks(6)->toDateString(),
                            'kunjungan_ke' => 1,
                            'jenis_kunjungan' => 'ANC risiko tinggi',
                            'keluhan_utama' => 'Sakit kepala dan mudah bengkak.',
                            'tekanan_darah' => '150/100',
                            'berat_badan' => 62.0,
                            'lila' => 26.1,
                            'tinggi_fundus' => 27,
                            'djj' => 142,
                            'hemoglobin' => 11.0,
                            'diagnosis' => 'Kehamilan trimester III dengan hipertensi',
                            'masalah' => 'Hipertensi dan riwayat SC',
                            'kebutuhan' => 'Pemantauan intensif dan rujukan bila memburuk',
                            'tindakan' => 'Pemeriksaan ANC lengkap dan konseling',
                            'terapi' => 'Terapi sesuai advis dokter kolaborasi',
                            'konseling' => 'Tanda bahaya dan istirahat',
                            'edukasi_diberikan' => 'Kurangi aktivitas berat',
                            'rencana_tindak_lanjut' => 'Kontrol mingguan',
                            'jadwal_kunjungan_berikutnya' => now()->subWeeks(1)->toDateString(),
                            'pesan_untuk_ibu' => 'Segera ke fasilitas bila nyeri kepala bertambah.',
                            'risk_factors' => ['Usia ibu terlalu tua', 'Hipertensi', 'Riwayat SC'],
                        ],
                        [
                            'tanggal_kunjungan' => now()->subWeeks(1)->toDateString(),
                            'kunjungan_ke' => 2,
                            'jenis_kunjungan' => 'ANC evaluasi',
                            'keluhan_utama' => 'Pusing berkurang, kaki masih bengkak.',
                            'tekanan_darah' => '145/95',
                            'berat_badan' => 63.2,
                            'lila' => 26.1,
                            'tinggi_fundus' => 31,
                            'djj' => 146,
                            'hemoglobin' => 10.8,
                            'diagnosis' => 'Kehamilan risiko tinggi dengan hipertensi terkontrol',
                            'masalah' => 'Edema dan risiko tinggi',
                            'kebutuhan' => 'Monitoring rutin',
                            'tindakan' => 'Evaluasi tekanan darah',
                            'terapi' => 'Lanjut terapi kolaborasi',
                            'konseling' => 'Pembatasan aktivitas dan observasi gejala',
                            'edukasi_diberikan' => 'Pola istirahat miring kiri',
                            'rencana_tindak_lanjut' => 'Kontrol ulang 1 minggu',
                            'jadwal_kunjungan_berikutnya' => now()->addDay()->toDateString(),
                            'pesan_untuk_ibu' => 'Pantau tekanan darah dan gerak janin.',
                            'risk_factors' => ['Usia ibu terlalu tua', 'Hipertensi', 'Riwayat SC'],
                        ],
                    ],
                ],
                [
                    'user' => ['name' => 'Siti Marlina', 'email' => 'pasien3@example.com'],
                    'patient' => [
                        'nama_lengkap' => 'Siti Marlina',
                        'nik' => '7201010101011003',
                        'nomor_kk' => '7201010101012003',
                        'tempat_lahir' => 'Maros',
                        'tanggal_lahir' => '2004-11-12',
                        'umur' => 21,
                        'alamat' => 'Jl. Puskesmas No. 5, Maros',
                        'no_hp' => '081244440003',
                        'nama_suami' => 'Fikram',
                        'no_hp_suami' => '081244440903',
                        'golongan_darah' => 'B',
                        'pekerjaan' => 'Mahasiswi',
                        'pendidikan' => 'D3',
                        'status_pernikahan' => 'Menikah',
                    ],
                    'pregnancy' => [
                        'gravida' => 1,
                        'para' => 0,
                        'abortus' => 0,
                        'hpht' => now()->subWeeks(14)->toDateString(),
                        'riwayat_obstetri' => 'Kehamilan pertama.',
                        'riwayat_penyakit_dahulu' => 'Tidak ada.',
                        'riwayat_penyakit_keluarga' => 'Tidak ada.',
                        'riwayat_alergi' => 'Tidak ada.',
                        'status_kehamilan' => 'aktif',
                        'catatan_kehamilan' => 'Perlu edukasi ANC rutin.',
                    ],
                    'visits' => [
                        [
                            'tanggal_kunjungan' => now()->subWeeks(2)->toDateString(),
                            'kunjungan_ke' => 1,
                            'jenis_kunjungan' => 'ANC awal',
                            'keluhan_utama' => 'Mual muntah ringan.',
                            'tekanan_darah' => '100/70',
                            'berat_badan' => 48.5,
                            'lila' => 24.8,
                            'tinggi_fundus' => 12,
                            'djj' => 150,
                            'hemoglobin' => 11.8,
                            'diagnosis' => 'Kehamilan normal trimester I',
                            'masalah' => 'Mual ringan',
                            'kebutuhan' => 'Edukasi ANC teratur',
                            'tindakan' => 'Pemeriksaan ANC dasar',
                            'terapi' => 'Vitamin dan tablet Fe',
                            'konseling' => 'Mual muntah trimester I',
                            'edukasi_diberikan' => 'Makan sedikit tapi sering',
                            'rencana_tindak_lanjut' => 'Kontrol ulang 4 minggu',
                            'jadwal_kunjungan_berikutnya' => now()->addWeeks(2)->toDateString(),
                            'pesan_untuk_ibu' => 'Segera konsultasi bila muntah berlebihan.',
                            'risk_factors' => [],
                        ],
                    ],
                ],
            ];

            $gestationalAgeService = app(GestationalAgeService::class);
            $riskScoringService = app(RiskScoringService::class);
            $soapGenerationService = app(SoapGenerationService::class);

            foreach ($patientSeeds as $seed) {
                $user = User::query()->create([
                    'name' => $seed['user']['name'],
                    'username' => Str::slug($seed['user']['name'], '.'),
                    'email' => $seed['user']['email'],
                    'no_hp' => $seed['patient']['no_hp'],
                    'password' => Hash::make('password'),
                    'role' => 'pasien',
                    'email_verified_at' => now(),
                ]);

                $patient = Patient::query()->create(array_merge($seed['patient'], [
                    'user_id' => $user->id,
                    'status' => 'aktif',
                ]));

                $pregnancy = Pregnancy::query()->create(array_merge($seed['pregnancy'], [
                    'patient_id' => $patient->id,
                    'hpl' => $gestationalAgeService->calculateHpl($seed['pregnancy']['hpht'])?->toDateString(),
                ]));

                foreach ($seed['visits'] as $visitData) {
                    $visitPayload = $visitData;
                    unset($visitPayload['risk_factors']);

                    $riskResult = [
                        'total_skor_risiko' => 0,
                        'kategori_risiko' => 'tidak_terdeteksi',
                        'faktor_risiko_ringkas' => 'Normal',
                    ];
                    $soap = $soapGenerationService->generate(array_merge($visitPayload, $riskResult));

                    $visit = AntenatalVisit::query()->create(array_merge($visitPayload, $riskResult, $soap, [
                        'patient_id' => $patient->id,
                        'pregnancy_id' => $pregnancy->id,
                        'bidan_id' => $midwife->id,
                        'riwayat_kehamilan_sekarang' => $visitData['keluhan_utama'],
                        'keluhan_lain' => null,
                        'gerakan_janin_dirasakan' => true,
                        'kepatuhan_tablet_fe' => 'cukup',
                        'pola_makan' => 'cukup',
                        'pola_istirahat' => 'cukup',
                        'tanda_bahaya' => null,
                        'subjektif_lainnya' => null,
                        'nadi' => 84,
                        'suhu' => 36.8,
                        'respirasi' => 20,
                        'tinggi_badan' => 156,
                        'status_gizi' => 'baik',
                        'edema' => Str::contains(strtolower($visitData['keluhan_utama']), 'bengkak'),
                        'anemia_klinis' => ($visitData['hemoglobin'] ?? 99) < 11,
                        'kondisi_umum' => 'Baik',
                        'kesadaran' => 'Compos mentis',
                        'letak_janin' => 'Intrauterin',
                        'presentasi' => 'Kepala',
                        'gerakan_janin' => 'Aktif',
                        'tafsiran_berat_janin' => 1800,
                        'jumlah_janin' => 1,
                        'catatan_kebidanan' => 'Pemeriksaan sesuai standar ANC.',
                        'protein_urin' => '-',
                        'gula_darah' => 'Normal',
                        'gula_urin' => '-',
                        'hasil_lab_lain' => 'Dalam batas normal',
                        'tablet_fe' => 'Diberikan',
                        'vitamin_suplemen' => 'Asam folat',
                        'rujukan' => $riskResult['kategori_risiko'] === 'tinggi' ? 'Rujuk bila kondisi memburuk' : null,
                        'catatan_tambahan' => 'Data contoh seeder',
                    ]));

                    Schedule::query()->create([
                        'patient_id' => $patient->id,
                        'bidan_id' => $midwife->id,
                        'antenatal_visit_id' => $visit->id,
                        'tanggal_kunjungan' => $visit->jadwal_kunjungan_berikutnya ?? Carbon::parse($visit->tanggal_kunjungan)->addWeeks(4)->toDateString(),
                        'jam_kunjungan' => '09:00',
                        'keterangan' => 'Kontrol kehamilan terjadwal dari hasil ANC.',
                        'status' => Carbon::parse($visit->jadwal_kunjungan_berikutnya)->isPast() ? 'menunggu' : 'menunggu',
                    ]);
                }

                InternalNotification::query()->create([
                    'user_id' => $user->id,
                    'title' => 'Selamat datang di portal pasien',
                    'message' => 'Dashboard pasien siap dipakai untuk memantau kehamilan, hasil ANC, jadwal, dan edukasi.',
                    'type' => 'info',
                ]);
            }

            foreach ([
                ['judul' => 'Nutrisi Ibu Hamil Trimester II', 'kategori' => 'nutrisi ibu hamil'],
                ['judul' => 'Tanda Bahaya Kehamilan yang Wajib Diwaspadai', 'kategori' => 'tanda bahaya kehamilan'],
                ['judul' => 'Persiapan Persalinan Sejak Trimester Ketiga', 'kategori' => 'persiapan persalinan'],
                ['judul' => 'Pentingnya Tablet Fe untuk Ibu Hamil', 'kategori' => 'tablet Fe'],
            ] as $index => $article) {
                EducationArticle::query()->create([
                    'bidan_id' => $midwife->id,
                    'judul' => $article['judul'],
                    'slug' => Str::slug($article['judul']),
                    'kategori' => $article['kategori'],
                    'ringkasan' => 'Artikel edukasi kehamilan untuk mendukung pelayanan kebidanan berbasis Buku KIA.',
                    'isi' => "Konten edukasi {$article['judul']} disiapkan untuk pasien agar memahami kondisi kehamilan, pencegahan risiko, dan tindak lanjut yang perlu dilakukan.",
                    'status' => 'published',
                    'published_at' => now()->subDays($index + 1),
                ]);
            }

            InternalNotification::query()->create([
                'user_id' => $midwife->id,
                'title' => 'Dashboard bidan siap dipakai',
                'message' => 'Data dummy pasien, kehamilan, ANC, risiko, jadwal, dan edukasi sudah tersedia untuk eksplorasi panel.',
                'type' => 'success',
            ]);
        });
    }
}
