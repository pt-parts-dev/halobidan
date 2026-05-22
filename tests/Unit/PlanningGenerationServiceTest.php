<?php

namespace Tests\Unit;

use App\Services\PlanningGenerationService;
use Tests\TestCase;

class PlanningGenerationServiceTest extends TestCase
{
    public function test_generates_planning_from_assessment_conditions(): void
    {
        $planning = (new PlanningGenerationService)->generate([
            'assessment_otomatis' => 'G2P1A0 usia kehamilan 30 minggu dengan suspek preeklamsia dan DJJ tidak normal',
            'tekanan_darah_sistolik' => 150,
            'tekanan_darah_diastolik' => 95,
            'protein_urin' => '++',
            'djj' => 170,
            'jadwal_kunjungan_berikutnya' => '2026-05-12',
        ]);

        $this->assertStringContainsString('Pantau tekanan darah', $planning['tindakan']);
        $this->assertStringContainsString('Lakukan pemantauan janin', $planning['terapi']);
        $this->assertStringContainsString('Tata laksana hipertensi', $planning['tata_laksana_kasus']);
        $this->assertStringContainsString('TD 150/95 mmHg', $planning['tata_laksana_kasus']);
        $this->assertStringContainsString('Evaluasi ulang pada', $planning['rencana_tindak_lanjut']);
        $this->assertStringContainsString('Rujuk', $planning['rujukan']);
    }
}
