<?php

$pelayananAncItems = [
    'timbang' => 'Timbang',
    'ukur_lingkar_lengan_atas' => 'Ukur Lingkar Lengan Atas',
    'tekanan_darah' => 'Tekanan Darah',
    'periksa_tinggi_rahim' => 'Periksa Tinggi Rahim',
    'periksa_letak_djj' => 'Periksa Letak dan Denyut Jantung Janin',
    'status_imunisasi_tetanus' => 'Status dan Imunisasi Tetanus',
    'konseling' => 'Konseling',
    'skrining_dokter' => 'Skrining Dokter',
    'tablet_tambah_darah' => 'Tablet Tambah Darah',
    'test_lab_hemoglobin' => 'Test Lab Hemoglobin (Hb)',
    'test_golongan_darah' => 'Test Golongan Darah',
    'test_lab_protein_urine' => 'Test Lab Protein Urine',
    'test_lab_gula_darah' => 'Test Lab Gula Darah',
    'ppia' => 'PPIA',
    'tata_laksana_kasus' => 'Tata Laksana Kasus',
];

return [
    'pelayanan_anc_items' => $pelayananAncItems,
    'trimester_options' => [
        1 => 'Trimester 1',
        2 => 'Trimester 2',
        3 => 'Trimester 3',
    ],
    'ppia_hasil_hiv_options' => [
        'non_reaktif' => 'Non-Reaktif (Negatif)',
        'reaktif' => 'Reaktif (Positif)',
    ],
    'pelayanan_anc_result_sources' => [
        'timbang' => [
            'label' => 'Berat Badan',
            'fields' => ['berat_badan' => 'Berat Badan'],
            'suffixes' => ['berat_badan' => 'kg'],
        ],
        'ukur_lingkar_lengan_atas' => [
            'label' => 'LILA',
            'fields' => ['lila' => 'LILA'],
            'suffixes' => ['lila' => 'cm'],
        ],
        'tekanan_darah' => [
            'label' => 'Tekanan Darah',
            'fields' => ['tekanan_darah' => 'Tekanan Darah'],
        ],
        'periksa_tinggi_rahim' => [
            'label' => 'Tinggi Fundus Uteri',
            'fields' => ['tinggi_fundus' => 'TFU'],
            'suffixes' => ['tinggi_fundus' => 'cm'],
        ],
        'periksa_letak_djj' => [
            'label' => 'Letak Janin dan DJJ',
            'fields' => ['letak_janin' => 'Letak Janin', 'djj' => 'DJJ'],
        ],
        'konseling' => [
            'label' => 'Edukasi / Konseling',
            'fields' => ['konseling' => 'Konseling'],
        ],
        'status_imunisasi_tetanus' => [
            'label' => 'Status dan Imunisasi Tetanus',
            'fields' => ['status_imunisasi_tt' => 'Status TT'],
        ],
        'skrining_dokter' => [
            'label' => 'Skrining Dokter',
            'fields' => [
                'usg' => 'USG',
                'hemoglobin' => 'Hb',
                'golongan_darah' => 'Golongan Darah',
                'protein_urin' => 'Protein Urine',
                'gula_darah' => 'Gula Darah',
                'ppia' => 'Status PPIA',
                'tata_laksana_kasus' => 'Tata Laksana Kasus',
            ],
        ],
        'tablet_tambah_darah' => [
            'label' => 'Tablet Tambah Darah',
            'fields' => ['tablet_fe' => 'Tablet Tambah Darah'],
        ],
        'test_lab_hemoglobin' => [
            'label' => 'Test Lab Hemoglobin (Hb)',
            'fields' => ['hemoglobin' => 'Hb'],
        ],
        'test_golongan_darah' => [
            'label' => 'Test Golongan Darah',
            'fields' => ['golongan_darah' => 'Golongan Darah'],
        ],
        'test_lab_protein_urine' => [
            'label' => 'Test Lab Protein Urine',
            'fields' => ['protein_urin' => 'Protein Urine'],
        ],
        'test_lab_gula_darah' => [
            'label' => 'Test Lab Gula Darah',
            'fields' => ['gula_darah' => 'Gula Darah'],
        ],
        'ppia' => [
            'label' => 'PPIA',
            'fields' => ['ppia' => 'Status PPIA'],
        ],
        'tata_laksana_kasus' => [
            'label' => 'Tata Laksana Kasus',
            'fields' => ['tata_laksana_kasus' => 'Tata Laksana Kasus'],
        ],
    ],
    'trimester_checklist' => [
        'trimester_1' => [
            'label' => 'Trimester 1',
            'items' => $pelayananAncItems,
        ],
        'trimester_2' => [
            'label' => 'Trimester 2',
            'items' => $pelayananAncItems,
        ],
        'trimester_3' => [
            'label' => 'Trimester 3',
            'items' => $pelayananAncItems,
        ],
    ],
];
