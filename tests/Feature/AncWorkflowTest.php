<?php

namespace Tests\Feature;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AncWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_staff_can_open_anc_menu_patient_picker(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('staff.anc.index', absolute: false))
            ->assertOk()
            ->assertSee('Daftar pasien ditutup.')
            ->assertDontSee('Isi ANC');

        $this->actingAs($user)
            ->get(route('staff.anc.index', ['q' => 'Nur'], false))
            ->assertOk()
            ->assertSee('Nur Aisyah')
            ->assertSee('Isi ANC');

        $this->actingAs($user)
            ->get(route('staff.anc.index', ['show' => 'all'], false))
            ->assertOk()
            ->assertSee('Isi ANC');
    }

    public function test_staff_can_open_delivery_calendar_menu(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('staff.delivery-calendar.index', absolute: false))
            ->assertOk()
            ->assertSee('Kalender Persalinan')
            ->assertSee('Jadwal ANC');

        $this->actingAs($user)
            ->get(route('staff.delivery-calendar.index', ['ringkasan' => 'total'], false))
            ->assertOk()
            ->assertSee('Semua HPL Aktif')
            ->assertSee('Nur Aisyah')
            ->assertSee('Fitriani')
            ->assertSee('Siti Marlina');

        $this->actingAs($user)
            ->get(route('staff.delivery-calendar.index', ['reset' => 1], false))
            ->assertOk()
            ->assertSee('siria-delivery-btn-secondary is-active', false);
    }

    public function test_staff_can_store_complete_anc_and_update_risk_and_schedule(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();
        $patient = Patient::query()->where('nama_lengkap', 'Nur Aisyah')->firstOrFail();

        $response = $this->actingAs($user)->post(route('staff.visits.store', $patient, absolute: false), [
            'tanggal_kunjungan' => now()->toDateString(),
            'trimester' => 2,
            'keluhan_utama' => 'Sakit kepala berat',
            'riwayat_penyakit_dahulu' => 'Tidak ada',
            'riwayat_obstetri' => 'G2P1A0',
            'tekanan_darah_sistolik' => 150,
            'tekanan_darah_diastolik' => 95,
            'berat_badan' => 62,
            'lila' => 24,
            'tinggi_fundus' => 25,
            'djj' => 170,
            'hemoglobin' => 10.6,
            'edukasi_diberikan' => 'Edukasi tanda bahaya dan kepatuhan tablet Fe.',
            'jadwal_kunjungan_berikutnya' => now()->addWeek()->toDateString(),
            'rujukan' => 'Rujuk ke puskesmas untuk evaluasi tekanan darah.',
        ]);

        $visit = AntenatalVisit::query()->latest('id')->firstOrFail();

        $response->assertRedirect(route('staff.visits.show', $visit, absolute: false));

        $this->assertSame('G2P1A0 usia kehamilan 24 minggu dengan anemia ringan, hipertensi, dan DJJ tidak normal', $visit->assessment_otomatis);
        $this->assertStringContainsString('Tata laksana anemia', $visit->tata_laksana_kasus);
        $this->assertStringContainsString('TD 150/95 mmHg', $visit->tata_laksana_kasus);
        $this->assertStringContainsString('Pantau tanda vital ibu', $visit->tindakan);
        $this->assertStringContainsString('Pemeriksaan subjektif, objektif, assessment otomatis', $visit->terapi);
        $this->assertStringContainsString('Evaluasi ulang pada', $visit->rencana_tindak_lanjut);
        $this->assertSame('tinggi', $visit->kategori_risiko);
        $schedule = Schedule::query()->where('antenatal_visit_id', $visit->id)->firstOrFail();

        $this->assertSame($patient->id, $schedule->patient_id);
        $this->assertSame(now()->addWeek()->toDateString(), $schedule->tanggal_kunjungan->toDateString());
        $this->assertSame('menunggu', $schedule->status);
        $this->assertSame(1, Schedule::query()->where('antenatal_visit_id', $visit->id)->count());
    }
}
