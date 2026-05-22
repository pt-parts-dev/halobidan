<?php

namespace Tests\Unit;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Services\RiskScoringService;
use Tests\TestCase;

class RiskScoringServiceTest extends TestCase
{
    public function test_automated_assessment_flags_anc_findings(): void
    {
        $assessment = (new RiskScoringService)->automatedAssessment([
            'tekanan_darah_sistolik' => 150,
            'tekanan_darah_diastolik' => 95,
            'hemoglobin' => 10.8,
            'djj' => 170,
        ]);

        $this->assertSame([
            'anemia ringan',
            'hipertensi',
            'DJJ tidak normal',
        ], $assessment);
    }

    public function test_automated_assessment_text_uses_gpa_gestational_age_and_condition_severity(): void
    {
        $service = new RiskScoringService;

        $this->assertSame(
            'G1P0A0 usia kehamilan 20 minggu dengan anemia ringan',
            $service->automatedAssessmentText([
                'gravida' => 1,
                'para' => 0,
                'abortus' => 0,
                'usia_kehamilan' => 20,
                'tekanan_darah_sistolik' => 110,
                'tekanan_darah_diastolik' => 70,
                'hemoglobin' => 10.5,
                'djj' => 145,
            ]),
        );

        $this->assertSame(
            'G2P1A0 usia kehamilan 28 minggu dengan anemia sedang dan hipertensi',
            $service->automatedAssessmentText([
                'gravida' => 2,
                'para' => 1,
                'abortus' => 0,
                'usia_kehamilan' => 28,
                'tekanan_darah_sistolik' => 150,
                'tekanan_darah_diastolik' => 100,
                'hemoglobin' => 8,
                'djj' => 140,
            ]),
        );

        $this->assertSame(
            'Kehamilan normal',
            $service->automatedAssessmentText([
                'gravida' => 2,
                'para' => 1,
                'abortus' => 0,
                'usia_kehamilan' => 28,
                'tekanan_darah_sistolik' => 110,
                'tekanan_darah_diastolik' => 70,
                'hemoglobin' => 11,
                'djj' => 140,
            ]),
        );
    }

    public function test_automated_assessment_text_uses_supporting_lab_and_usg_results(): void
    {
        $service = new RiskScoringService;

        $this->assertSame(
            'G2P1A0 usia kehamilan 30 minggu dengan suspek preeklamsia',
            $service->automatedAssessmentText([
                'gravida' => 2,
                'para' => 1,
                'abortus' => 0,
                'usia_kehamilan' => 30,
                'tekanan_darah_sistolik' => 150,
                'tekanan_darah_diastolik' => 95,
                'hemoglobin' => 11.5,
                'djj' => 145,
                'protein_urin' => '++',
            ]),
        );

        $this->assertSame(
            'G1P0A0 usia kehamilan 34 minggu dengan gula darah tinggi, HIV reaktif, dan letak sungsang',
            $service->automatedAssessmentText([
                'gravida' => 1,
                'para' => 0,
                'abortus' => 0,
                'usia_kehamilan' => 34,
                'tekanan_darah_sistolik' => 110,
                'tekanan_darah_diastolik' => 70,
                'hemoglobin' => 11.3,
                'djj' => 140,
                'gula_darah' => '220',
                'ppia_hasil_hiv' => 'reaktif',
                'usg' => 'Janin tunggal hidup, letak sungsang.',
            ]),
        );
    }

    public function test_visit_risk_uses_automatic_anc_findings(): void
    {
        $visit = new AntenatalVisit([
            'tanggal_kunjungan' => '2026-05-05',
            'tekanan_darah_sistolik' => 150,
            'tekanan_darah_diastolik' => 95,
            'hemoglobin' => 10.8,
            'djj' => 170,
            'lila' => 24,
        ]);
        $patient = new Patient(['tanggal_lahir' => '1995-01-01']);
        $pregnancy = new Pregnancy(['gravida' => 2, 'abortus' => 0]);

        $result = (new RiskScoringService)->assessVisit($visit, $patient, $pregnancy);

        $this->assertSame('tinggi', $result['kategori_risiko']);
        $this->assertStringContainsString('Anemia (Hb < 11)', $result['faktor_risiko_ringkas']);
        $this->assertStringContainsString('Hipertensi (TD >= 140/90)', $result['faktor_risiko_ringkas']);
        $this->assertStringContainsString('DJJ tidak normal', $result['faktor_risiko_ringkas']);
    }
}
