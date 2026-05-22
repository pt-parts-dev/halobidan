<?php

namespace App\Services;

class SoapGenerationService
{
    public function generate(array $data): array
    {
        $subjective = collect([
            ! empty($data['keluhan_utama']) ? 'Keluhan utama: '.$data['keluhan_utama'] : null,
            ! empty($data['riwayat_kehamilan_sekarang']) ? 'Riwayat kehamilan sekarang: '.$data['riwayat_kehamilan_sekarang'] : null,
            ! empty($data['keluhan_lain']) ? 'Keluhan tambahan: '.$data['keluhan_lain'] : null,
            array_key_exists('gerakan_janin_dirasakan', $data)
                ? 'Gerakan janin: '.($data['gerakan_janin_dirasakan'] ? 'dirasakan' : 'belum dirasakan')
                : null,
            ! empty($data['tanda_bahaya']) ? 'Tanda bahaya: '.$data['tanda_bahaya'] : null,
            ! empty($data['subjektif_lainnya']) ? 'Subjektif lain: '.$data['subjektif_lainnya'] : null,
        ])->filter()->implode(PHP_EOL);

        $objective = collect([
            'TD: '.($data['tekanan_darah'] ?? '-'),
            'Nadi: '.($data['nadi'] ?? '-'),
            'Suhu: '.($data['suhu'] ?? '-').' C',
            'Respirasi: '.($data['respirasi'] ?? '-').' x/menit',
            'BB: '.($data['berat_badan'] ?? '-').' kg',
            'LILA: '.($data['lila'] ?? '-').' cm',
            'Status gizi: '.($data['status_gizi'] ?? '-'),
            'Kondisi umum: '.($data['kondisi_umum'] ?? '-'),
            'Kesadaran: '.($data['kesadaran'] ?? '-'),
            'TFU: '.($data['tinggi_fundus'] ?? '-').' cm',
            'DJJ: '.($data['djj'] ?? '-'),
            'Letak janin: '.($data['letak_janin'] ?? '-'),
            'Presentasi: '.($data['presentasi'] ?? '-'),
            'Gerakan janin: '.($data['gerakan_janin'] ?? '-'),
            'Tablet tambah darah: '.($data['tablet_fe'] ?? '-'),
            'USG: '.($data['usg'] ?? '-'),
            'Hb: '.($data['hemoglobin'] ?? '-'),
            'Golongan darah: '.($data['golongan_darah'] ?? '-'),
            'Protein urin: '.($data['protein_urin'] ?? '-'),
            'Gula darah: '.($data['gula_darah'] ?? '-'),
            'PPIA: '.($data['ppia'] ?? '-'),
        ])->implode(PHP_EOL);

        $assessment = collect([
            ! empty($data['assessment_otomatis']) ? 'Assessment otomatis: '.$data['assessment_otomatis'] : null,
            ! empty($data['diagnosis']) ? 'Diagnosis: '.$data['diagnosis'] : null,
            ! empty($data['masalah']) ? 'Masalah: '.$data['masalah'] : null,
            ! empty($data['kebutuhan']) ? 'Kebutuhan: '.$data['kebutuhan'] : null,
            ! empty($data['kategori_risiko']) ? 'Kategori risiko: '.$data['kategori_risiko'] : null,
            ! empty($data['faktor_risiko_ringkas']) ? 'Faktor risiko: '.$data['faktor_risiko_ringkas'] : null,
        ])->filter()->implode(PHP_EOL);

        $plan = collect([
            ! empty($data['tindakan']) ? 'Intervensi: '.$data['tindakan'] : null,
            ! empty($data['terapi']) ? 'Implementasi: '.$data['terapi'] : null,
            ! empty($data['tata_laksana_kasus']) ? 'Tata laksana kasus: '.$data['tata_laksana_kasus'] : null,
            ! empty($data['konseling']) ? 'Konseling: '.$data['konseling'] : null,
            ! empty($data['edukasi_diberikan']) ? 'Edukasi: '.$data['edukasi_diberikan'] : null,
            ! empty($data['rencana_tindak_lanjut']) ? 'Evaluasi: '.$data['rencana_tindak_lanjut'] : null,
            ! empty($data['jadwal_kunjungan_berikutnya']) ? 'Jadwal kontrol berikutnya: '.$data['jadwal_kunjungan_berikutnya'] : null,
            ! empty($data['rujukan']) ? 'Rujukan: '.$data['rujukan'] : null,
            ! empty($data['pesan_untuk_ibu']) ? 'Pesan untuk ibu: '.$data['pesan_untuk_ibu'] : null,
        ])->filter()->implode(PHP_EOL);

        return [
            'soap_subjective' => $subjective,
            'soap_objective' => $objective,
            'soap_assessment' => $assessment,
            'soap_plan' => $plan,
        ];
    }
}
