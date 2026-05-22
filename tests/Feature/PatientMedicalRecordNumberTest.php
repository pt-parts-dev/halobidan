<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PatientMedicalRecordNumberTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_staff_created_patient_gets_automatic_medical_record_number(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $response = $this->actingAs($user)->post(route('staff.patients.store', absolute: false), [
            'nama_lengkap' => 'Aulia Rahman',
            'nik' => '7201010101011999',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => now()->subYears(27)->toDateString(),
            'alamat' => 'Jl. Mawar No. 9',
            'no_hp' => '081255551999',
            'pendidikan' => 'SMA',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'nama_suami' => 'Rahman',
            'no_hp_suami' => '081255551998',
            'golongan_darah' => 'O',
            'hpht' => now()->subWeeks(12)->toDateString(),
            'gravida' => 1,
            'para' => 0,
            'abortus' => 0,
            'status' => 'aktif',
        ]);

        $patient = Patient::query()->where('nik', '7201010101011999')->firstOrFail();

        $response->assertRedirect(route('staff.patients.show', $patient, absolute: false));
        $this->assertSame(Patient::makeMedicalRecordNumber($patient->id, $patient->created_at), $patient->no_rekam_medis);

        $this->actingAs($user)
            ->get(route('staff.patients.index', ['q' => $patient->no_rekam_medis], false))
            ->assertOk()
            ->assertSee($patient->no_rekam_medis)
            ->assertSee('Aulia Rahman');
    }
}
