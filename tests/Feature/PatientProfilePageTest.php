<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PatientProfilePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_patient_profile_uses_identity_form_layout(): void
    {
        $user = User::query()->where('email', 'pasien1@example.com')->firstOrFail();
        $patient = $user->patientProfile;

        $this->actingAs($user)
            ->get(route('patient.profile.show', absolute: false))
            ->assertOk()
            ->assertSee('Identitas Ibu Hamil')
            ->assertSee('Data Istri')
            ->assertSee('Data Suami')
            ->assertSee('No. Rekam Medis')
            ->assertSee($patient->no_rekam_medis);
    }
}
